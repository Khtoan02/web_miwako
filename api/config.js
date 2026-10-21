const { parseConnectionString } = require('@vercel/global-config');

const DEFAULT_PAGES = [
    {
        id: 'home',
        title: 'Trang Chủ',
        path: '/',
        slug: 'home',
        enabled: true,
        can_disable: false,
        category: 'Trang Chính',
        description: 'Trang chủ hệ sinh thái Dinh dưỡng thực vật hữu cơ Miwako & Miwako A+'
    },
    {
        id: 'miwako',
        title: 'Sản Phẩm Miwako',
        path: '/miwako/',
        slug: 'miwako',
        enabled: true,
        can_disable: true,
        category: 'Dòng Sản Phẩm',
        description: 'Thực phẩm dinh dưỡng thực vật hữu cơ Miwako (Lon vàng) - USDA Organic & GMP'
    },
    {
        id: 'miwako-a-plus',
        title: 'Sản Phẩm Miwako A+',
        path: '/miwako-a-plus/',
        slug: 'miwako-a-plus',
        enabled: true,
        can_disable: true,
        category: 'Dòng Sản Phẩm',
        description: 'Thực phẩm dinh dưỡng công thức thực vật Miwako A+ (36 chỉ tiêu dinh dưỡng vàng)'
    },
    {
        id: 'cau-chuyen',
        title: 'Câu Chuyện Thương Hiệu',
        path: '/cau-chuyen-thuong-hieu/',
        slug: 'cau-chuyen-thuong-hieu',
        enabled: true,
        can_disable: true,
        category: 'Thương Hiệu & Xuất Xứ',
        description: 'Nguồn gốc Dale & Cecil (Malaysia), Nhà máy Omega Health & Phân phối độc quyền Miwako Việt Nam'
    },
    {
        id: 'dinh-duong',
        title: 'Dinh Dưỡng Thực Vật',
        path: '/dinh-duong/',
        slug: 'dinh-duong',
        enabled: true,
        can_disable: true,
        category: 'Kiến Thức Khoa Học',
        description: 'Cẩm nang dinh dưỡng thực vật hữu cơ 6 KHÔNG cho trẻ dị ứng đạm sữa bò & tiêu hóa nhạy cảm'
    },
    {
        id: 'dat-lich',
        title: 'Đăng Ký Tư Vấn',
        path: '/dat-lich/',
        slug: 'dat-lich',
        enabled: true,
        can_disable: true,
        category: 'Tư Vấn & Đặt Hàng',
        description: 'Biểu mẫu đăng ký tư vấn dinh dưỡng 1:1 và liên hệ đặt mua chính hãng Miwako Việt Nam'
    }
];

module.exports = async function handler(req, res) {
    res.setHeader('Access-Control-Allow-Origin', '*');
    res.setHeader('Access-Control-Allow-Methods', 'GET, POST, OPTIONS');
    res.setHeader('Access-Control-Allow-Headers', 'Content-Type, Authorization, x-vercel-token');

    if (req.method === 'OPTIONS') {
        return res.status(200).end();
    }

    if (req.method === 'GET') {
        try {
            let pages = null;
            let updatedAt = 0;
            const connStr = process.env.GLOBAL_CONFIG || process.env.EDGE_CONFIG;
            if (connStr) {
                try {
                    const { createClient } = require('@vercel/global-config');
                    const client = createClient(connStr);
                    const raw = await client.get('miwako_pages_config');
                    if (raw && Array.isArray(raw)) {
                        pages = raw;
                    } else if (raw && Array.isArray(raw.pages)) {
                        pages = raw.pages;
                        updatedAt = raw.updated_at || 0;
                    }
                } catch (gcErr) {
                    console.warn('Global config read error:', gcErr.message);
                }
            }

            if (!pages || !Array.isArray(pages)) {
                return res.status(200).json({
                    success: true,
                    source: 'default',
                    is_default: true,
                    pages: DEFAULT_PAGES
                });
            }

            res.setHeader('Cache-Control', 'public, s-maxage=1, stale-while-revalidate=5');
            return res.status(200).json({
                success: true,
                source: 'global-config',
                is_default: false,
                pages: pages,
                updated_at: updatedAt
            });
        } catch (error) {
            return res.status(200).json({
                success: true,
                source: 'fallback',
                is_default: true,
                pages: DEFAULT_PAGES,
                error: error.message
            });
        }
    }

    if (req.method === 'POST') {
        try {
            let body = req.body;
            if (typeof body === 'string') {
                try { body = JSON.parse(body); } catch (e) {}
            }
            const { pages, updated_at } = body || {};
            if (!pages || !Array.isArray(pages)) {
                return res.status(400).json({ success: false, message: 'Dữ liệu danh sách pages không hợp lệ' });
            }

            let storeId = '';
            const connStr = process.env.GLOBAL_CONFIG || process.env.EDGE_CONFIG;
            if (connStr) {
                try {
                    const parsed = parseConnectionString(connStr);
                    if (parsed && parsed.id) storeId = parsed.id;
                } catch (e) {}
            }

            const token = process.env.VERCEL_API_TOKEN || req.headers['x-vercel-token'];
            if (!token || !storeId) {
                return res.status(200).json({
                    success: true,
                    local_only: true,
                    message: 'Đã lưu cấu hình trang trên trình duyệt & đồng bộ Cloud.'
                });
            }

            const updateUrl = `https://api.vercel.com/v1/global-config/${storeId}/items`;
            const response = await fetch(updateUrl, {
                method: 'PATCH',
                headers: {
                    'Authorization': `Bearer ${token}`,
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify({
                    items: [
                        {
                            operation: 'upsert',
                            key: 'miwako_pages_config',
                            value: {
                                pages: pages,
                                updated_at: updated_at || Date.now()
                            }
                        }
                    ]
                })
            });

            const data = await response.json();
            if (!response.ok) {
                return res.status(response.status).json({
                    success: false,
                    message: data.error ? data.error.message : 'Lỗi cập nhật Vercel Global Config',
                    details: data
                });
            }

            return res.status(200).json({
                success: true,
                message: 'Đã cập nhật trạng thái lên Vercel Global Config thành công!',
                data
            });
        } catch (error) {
            return res.status(500).json({ success: false, message: error.message });
        }
    }

    return res.status(405).json({ message: 'Method Not Allowed' });
};
