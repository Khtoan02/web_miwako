/**
 * Miwako Vietnam Official Brand - Client-Side Database & Analytics Engine
 * Simulates a persistent backend using LocalStorage with cross-tab sync,
 * real-time heartbeat tracking, marketing attribution, and email dispatch.
 */

const DB_KEYS = {
    BOOKINGS: 'miwako_bookings_v2',
    LEADS: 'miwako_leads_v2',
    ANALYTICS: 'miwako_analytics_v2',
    LIVE_HEARTBEATS: 'miwako_live_heartbeats_v2',
    SETTINGS: 'miwako_settings_v2',
    ADMIN_CRED: 'miwako_admin_cred_v2',
    INIT_FLAG: 'miwako_db_initialized_v2'
};

const DB_SESSION = {
    SESSION_ID: 'miwako_session_id',
    VISITOR_ID: 'miwako_visitor_id'
};

class MiwakoDatabase {
    constructor() {
        this.init();
    }

    init() {
        const isInitialized = localStorage.getItem(DB_KEYS.INIT_FLAG);

        if (!isInitialized) {
            this.seedDemoData();
            localStorage.setItem(DB_KEYS.INIT_FLAG, 'true');
        } else {
            this.ensureSettingsIntegrity();
        }
    }

    ensureSettingsIntegrity() {
        const settings = this.getSettings();
        let changed = false;

        if (!settings.pageConfigs) {
            settings.pageConfigs = this.getDefaultPageConfigs();
            changed = true;
        } else {
            const defaults = this.getDefaultPageConfigs();
            Object.keys(defaults).forEach(key => {
                if (!settings.pageConfigs[key]) {
                    settings.pageConfigs[key] = defaults[key];
                    changed = true;
                }
            });
        }

        if (!settings.ebook) {
            settings.ebook = {
                title: 'Hồ Sơ Công Bố & Cẩm Nang Dinh Dưỡng Thực Vật Miwako - Miwako A+',
                miwakoPdfUrl: 'https://drive.google.com/file/d/1uQc18biNd6Yfw6cq32k9QAtRF247rU5k/view',
                miwakoAPlusPdfUrl: 'https://drive.google.com/file/d/1IiShj06_KwHANPHp41j4aC8J0YSSTDN3/view',
                guideUrl: 'https://drive.google.com/file/d/1IiShj06_KwHANPHp41j4aC8J0YSSTDN3/view',
                autoRedirect: true
            };
            changed = true;
        }

        if (!settings.social) {
            settings.social = {
                phone: '0869.858.268',
                zalo: 'https://zalo.me/0869858268',
                facebook: 'https://www.facebook.com/miwakovietnam',
                messenger: 'https://m.me/miwakovietnam',
                email: 'contact@miwako.vn',
                address: 'Trung Tâm Tư Vấn Dinh Dưỡng Miwako Việt Nam - Hà Nội & TP. Hồ Chí Minh'
            };
            changed = true;
        }

        if (changed) {
            localStorage.setItem(DB_KEYS.SETTINGS, JSON.stringify(settings));
        }
    }

    getDefaultPageConfigs() {
        return {
            'home': {
                name: 'Trang Chủ Thương Hiệu Miwako',
                path: '/',
                status: 'active',
                message: 'Trang đang được nâng cấp nội dung dinh dưỡng. Vui lòng quay lại sau ít phút.'
            },
            'miwako': {
                name: 'Sản Phẩm Miwako (Vani Truyền Thống)',
                path: '/miwako',
                status: 'active',
                message: 'Trang thông tin sản phẩm Miwako đang được cập nhật.'
            },
            'miwako-a-plus': {
                name: 'Sản Phẩm Miwako A+ (Công Thức Chuyên Biệt)',
                path: '/miwako-a-plus',
                status: 'active',
                message: 'Trang thông tin sản phẩm Miwako A+ đang được cập nhật.'
            },
            'cau-chuyen': {
                name: 'Câu Chuyện Thương Hiệu & Tiêu Chuẩn Quốc Tế',
                path: '/cau-chuyen-thuong-hieu',
                status: 'active',
                message: 'Trang câu chuyện thương hiệu đang bảo trì định kỳ.'
            },
            'chung-nhan': {
                name: 'Giải Mã Chứng Nhận Quốc Tế & Biểu Tượng',
                path: '/chung-nhan',
                status: 'active',
                message: 'Trang giải mã chứng nhận đang được cập nhật.'
            },
            'thuat-ngu': {
                name: 'Từ Điển Thuật Ngữ Dinh Dưỡng & Hạt Mầm',
                path: '/thuat-ngu',
                status: 'active',
                message: 'Trang từ điển thuật ngữ đang được cập nhật.'
            },
            'dinh-duong': {
                name: 'Cẩm Nang Dinh Dưỡng Thực Vật Hữu Cơ',
                path: '/dinh-duong',
                status: 'active',
                message: 'Chuyên mục Cẩm nang Dinh dưỡng đang cập nhật bài viết mới.'
            },
            'dat-lich': {
                name: 'Đăng Ký Tư Vấn & Đặt Hàng Chính Hãng',
                path: '/dat-lich',
                status: 'active',
                message: 'Cổng đăng ký tư vấn đang nâng cấp. Quý khách vui lòng liên hệ Hotline 0869.858.268.'
            }
        };
    }

    seedDemoData() {
        const now = new Date();
        const d1 = new Date(now.getTime() - 2 * 3600 * 1000).toISOString();
        const d2 = new Date(now.getTime() - 9 * 3600 * 1000).toISOString();
        const d3 = new Date(now.getTime() - 22 * 3600 * 1000).toISOString();
        const d4 = new Date(now.getTime() - 46 * 3600 * 1000).toISOString();
        const d5 = new Date(now.getTime() - 70 * 3600 * 1000).toISOString();

        const demoBookings = [
            {
                id: 'MWK-9041',
                parentName: 'Chị Nguyễn Minh Hạnh',
                phone: '0912485920',
                childAge: '28 tháng tuổi',
                productInterest: 'Miwako A+ (Lon 700g - Tăng cường Choline, GABA & Lợi khuẩn)',
                concern: 'Bé dị ứng đạm sữa bò (CMPA) và đang can thiệp chậm nói, muốn tìm hiểu lộ trình dùng Miwako A+ thay thế sữa công thức thông thường.',
                status: 'new',
                notes: '',
                source: 'Trang Miwako A+',
                createdAt: d1
            },
            {
                id: 'MWK-9038',
                parentName: 'Anh Trần Quốc Bảo',
                phone: '0987612340',
                childAge: '18 tháng tuổi',
                productInterest: 'Miwako Vani Hữu Cơ (Lon 700g - Dành cho bé từ 1 tuổi)',
                concern: 'Bé hay đầy bụng, bất dung nạp Lactose khi uống sữa động vật. Cần tư vấn cách chuyển đổi sang sữa hạt hữu cơ Miwako.',
                status: 'contacted',
                notes: 'Chuyên viên Dinh dưỡng Miwako đã gọi tư vấn cách pha ấm 40-45 độ C, gửi bảng thành phần qua Zalo.',
                source: 'Trang Miwako',
                createdAt: d2
            },
            {
                id: 'MWK-9032',
                parentName: 'Chị Lê Thu Trang (Hệ thống Mẹ & Bé)',
                phone: '0904511288',
                childAge: 'Đối tác Đại lý / Nhà thuốc',
                productInterest: 'Đăng ký Đối tác / Đại lý Miwako & Miwako A+',
                concern: 'Muốn nhận chính sách hợp tác đại lý chính hãng và bộ tài liệu chuyên môn sản phẩm Miwako & Miwako A+.',
                status: 'completed',
                notes: 'Đã bàn giao cho bộ phận Phát triển Đối tác Thương hiệu Miwako Việt Nam.',
                source: 'Trang Đặt Lịch',
                createdAt: d3
            },
            {
                id: 'MWK-9025',
                parentName: 'Chị Phạm Hoàng Yến',
                phone: '0938192837',
                childAge: '4 tuổi',
                productInterest: 'Combo Dùng Thử Miwako & Miwako A+',
                concern: 'Bé theo chế độ ăn GFCF (Không Gluten - Không Casein), cần tư vấn hàm lượng vi chất 36 mục trong Miwako A+.',
                status: 'completed',
                notes: 'Đã gửi hồ sơ công bố kèm hướng dẫn khẩu phần 3 muỗng/lần.',
                source: 'Trang Chủ',
                createdAt: d4
            },
            {
                id: 'MWK-9019',
                parentName: 'Chị Vũ Ngọc Lan',
                phone: '0973849201',
                childAge: '15 tháng tuổi',
                productInterest: 'Miwako Vani Hữu Cơ (Hộp 400g)',
                concern: 'Bé nhẹ cân, tiêu hóa kém, muốn dùng thử hộp 400g trước khi chuyển sang lon 700g.',
                status: 'contacted',
                notes: 'Đã hướng dẫn đặt hàng chính hãng tại khu vực TP.HCM.',
                source: 'Trang Dinh Dưỡng',
                createdAt: d5
            }
        ];

        const demoLeads = [
            {
                id: 'LEAD-4012',
                name: 'Chị Hoàng Mai Anh',
                contact: '0918273645',
                productDoc: 'Hồ sơ Công Bố Miwako A+ & Cẩm Nang GFCF',
                source: 'Modal Tải Hồ Sơ - Trang Chủ',
                createdAt: d1
            },
            {
                id: 'LEAD-4009',
                name: 'BS. Nguyễn Thanh Tùng',
                contact: 'bstrung.nhi@gmail.com',
                productDoc: 'Bảng 36 Chỉ Tiêu Dinh Dưỡng Miwako A+ & Chứng Nhận USDA/GMP',
                source: 'Trang Miwako A+',
                createdAt: d2
            },
            {
                id: 'LEAD-4004',
                name: 'Chị Đỗ Bích Ngọc',
                contact: '0983112233',
                productDoc: 'Hồ sơ Công Bố Sản Phẩm Miwako (Vani)',
                source: 'Trang Miwako',
                createdAt: d3
            }
        ];

        const dailyStats = {};
        const pageViewsByPath = {
            '/': 642,
            '/miwako': 485,
            '/miwako-a-plus': 590,
            '/cau-chuyen-thuong-hieu': 215,
            '/dinh-duong': 268,
            '/dat-lich': 194
        };

        for (let i = 13; i >= 0; i--) {
            const date = new Date(now.getTime() - i * 86400000);
            const key = date.toISOString().split('T')[0];
            const baseViews = 135 + Math.floor(Math.sin(i) * 35 + (14 - i) * 6);
            const visitors = Math.floor(baseViews * 0.68);
            dailyStats[key] = {
                views: baseViews,
                visitors: visitors,
                bookings: i % 3 === 0 ? 2 : 1,
                leads: i % 2 === 0 ? 3 : 1
            };
        }

        const analytics = {
            totalViews: 2394,
            uniqueVisitors: 1620,
            dailyStats,
            pageViewsByPath,
            devices: { mobile: 1680, desktop: 614, tablet: 100 },
            sources: {
                'Google Search (Organic)': 940,
                'Facebook / Cộng đồng Mẹ & Bé': 720,
                'Zalo Official / Trực tiếp (Direct)': 490,
                'Giới thiệu từ Bác sĩ / Chuyên gia': 244
            },
            ctaClicks: {
                'Xem chi tiết Miwako A+': 312,
                'Xem chi tiết Miwako': 264,
                'Tải Hồ Sơ Công Bố': 198,
                'Mở khóa Bảng Dinh Dưỡng 36 Chỉ Tiêu': 276,
                'Đăng ký Tư vấn Dinh dưỡng': 164,
                'Liên hệ Zalo Miwako Official': 142
            },
            recentEvents: [
                {
                    id: 'EVT-101',
                    type: 'booking',
                    label: 'Đăng ký tư vấn Miwako A+ (Chị Nguyễn Minh Hạnh)',
                    path: '/miwako-a-plus',
                    device: 'Mobile',
                    source: 'Google Search (Organic)',
                    timestamp: d1
                },
                {
                    id: 'EVT-102',
                    type: 'cta_click',
                    label: 'Mở khóa Bảng Dinh Dưỡng 36 Chỉ Tiêu Miwako A+',
                    path: '/miwako-a-plus',
                    device: 'Mobile',
                    source: 'Facebook / Cộng đồng Mẹ & Bé',
                    timestamp: d1
                },
                {
                    id: 'EVT-103',
                    type: 'lead',
                    label: 'Tải Hồ Sơ Công Bố Miwako A+ (Chị Hoàng Mai Anh)',
                    path: '/',
                    device: 'Desktop',
                    source: 'Google Search (Organic)',
                    timestamp: d2
                },
                {
                    id: 'EVT-104',
                    type: 'pageview',
                    label: 'Xem trang Câu Chuyện Thương Hiệu Dale & Cecil',
                    path: '/cau-chuyen-thuong-hieu',
                    device: 'Mobile',
                    source: 'Zalo Official / Trực tiếp (Direct)',
                    timestamp: d2
                }
            ]
        };

        const defaultSettings = {
            brandName: 'MIWAKO VIỆT NAM - OFFICIAL BRAND',
            companyName: 'THƯƠNG HIỆU MIWAKO VIỆT NAM (DALE & CECIL)',
            pageConfigs: this.getDefaultPageConfigs(),
            emailNotification: {
                enabled: true,
                recipientEmail: 'contact@miwako.vn',
                notifyOnBooking: true,
                notifyOnLead: true
            },
            ebook: {
                title: 'Hồ Sơ Công Bố & Cẩm Nang Dinh Dưỡng Thực Vật Miwako - Miwako A+',
                miwakoPdfUrl: 'https://drive.google.com/file/d/1uQc18biNd6Yfw6cq32k9QAtRF247rU5k/view',
                miwakoAPlusPdfUrl: 'https://drive.google.com/file/d/1IiShj06_KwHANPHp41j4aC8J0YSSTDN3/view',
                guideUrl: 'https://drive.google.com/file/d/1IiShj06_KwHANPHp41j4aC8J0YSSTDN3/view',
                autoRedirect: true
            },
            social: {
                phone: '0869.858.268',
                zalo: 'https://zalo.me/0869858268',
                facebook: 'https://www.facebook.com/miwakovietnam',
                messenger: 'https://m.me/miwakovietnam',
                email: 'contact@miwako.vn',
                address: 'Trung Tâm Tư Vấn Dinh Dưỡng Miwako Việt Nam - Hà Nội & TP. Hồ Chí Minh'
            },
            tracking: {
                ga4Id: '',
                fbPixelId: '',
                tiktokPixelId: '',
                customHeadScript: ''
            }
        };

        localStorage.setItem(DB_KEYS.BOOKINGS, JSON.stringify(demoBookings));
        localStorage.setItem(DB_KEYS.LEADS, JSON.stringify(demoLeads));
        localStorage.setItem(DB_KEYS.ANALYTICS, JSON.stringify(analytics));
        localStorage.setItem(DB_KEYS.SETTINGS, JSON.stringify(defaultSettings));
    }

    getBookings() {
        try {
            return JSON.parse(localStorage.getItem(DB_KEYS.BOOKINGS)) || [];
        } catch (e) {
            return [];
        }
    }

    addBooking(bookingData) {
        const bookings = this.getBookings();
        const newBooking = {
            id: 'MWK-' + Math.floor(1000 + Math.random() * 9000),
            parentName: (bookingData.parentName || '').trim(),
            phone: (bookingData.phone || '').trim(),
            childAge: (bookingData.childAge || 'Chưa rõ').trim(),
            productInterest: bookingData.productInterest || 'Tư vấn chung Miwako & Miwako A+',
            concern: (bookingData.concern || '').trim(),
            status: 'new',
            notes: '',
            source: bookingData.source || window.location.pathname,
            createdAt: new Date().toISOString()
        };

        bookings.unshift(newBooking);
        localStorage.setItem(DB_KEYS.BOOKINGS, JSON.stringify(bookings));

        this.recordConversion('bookings', `Đăng ký tư vấn: ${newBooking.productInterest} (${newBooking.parentName})`);
        this.sendEmailNotification('booking', newBooking);

        return newBooking;
    }

    updateBookingStatus(id, status, notes) {
        const bookings = this.getBookings();
        const idx = bookings.findIndex(b => b.id === id);
        if (idx !== -1) {
            if (status) bookings[idx].status = status;
            if (typeof notes === 'string') bookings[idx].notes = notes;
            bookings[idx].updatedAt = new Date().toISOString();
            localStorage.setItem(DB_KEYS.BOOKINGS, JSON.stringify(bookings));
            return bookings[idx];
        }
        return null;
    }

    deleteBooking(id) {
        const bookings = this.getBookings().filter(b => b.id !== id);
        localStorage.setItem(DB_KEYS.BOOKINGS, JSON.stringify(bookings));
    }

    getLeads() {
        try {
            return JSON.parse(localStorage.getItem(DB_KEYS.LEADS)) || [];
        } catch (e) {
            return [];
        }
    }

    addLead(leadData) {
        const leads = this.getLeads();
        const newLead = {
            id: 'LEAD-' + Math.floor(1000 + Math.random() * 9000),
            name: (leadData.name || 'Phụ huynh quan tâm').trim(),
            contact: (leadData.contact || '').trim(),
            productDoc: leadData.productDoc || 'Hồ Sơ Công Bố & Cẩm Nang Miwako',
            source: leadData.source || window.location.pathname,
            createdAt: new Date().toISOString()
        };

        leads.unshift(newLead);
        localStorage.setItem(DB_KEYS.LEADS, JSON.stringify(leads));

        this.recordConversion('leads', `Tải hồ sơ: ${newLead.productDoc} (${newLead.name})`);
        this.sendEmailNotification('lead', newLead);

        return newLead;
    }

    deleteLead(id) {
        const leads = this.getLeads().filter(l => l.id !== id);
        localStorage.setItem(DB_KEYS.LEADS, JSON.stringify(leads));
    }

    getAnalytics() {
        try {
            return JSON.parse(localStorage.getItem(DB_KEYS.ANALYTICS)) || {};
        } catch (e) {
            return {};
        }
    }

    normalizePath(rawPath) {
        if (!rawPath || rawPath === '/' || rawPath.includes('/home')) return '/';
        if (rawPath.includes('miwako-a-plus')) return '/miwako-a-plus';
        if (rawPath.includes('miwako')) return '/miwako';
        if (rawPath.includes('cau-chuyen')) return '/cau-chuyen-thuong-hieu';
        if (rawPath.includes('dinh-duong')) return '/dinh-duong';
        if (rawPath.includes('dat-lich')) return '/dat-lich';
        return rawPath;
    }

    detectDeviceType() {
        const ua = navigator.userAgent || '';
        if (/tablet|ipad|playbook|silk/i.test(ua)) return 'tablet';
        if (/Mobile|Android|iP(hone|od)|IEMobile|BlackBerry|Kindle|Silk-Accelerated/i.test(ua)) return 'mobile';
        return 'desktop';
    }

    detectTrafficSource() {
        const params = new URLSearchParams(window.location.search);
        const utmSource = (params.get('utm_source') || '').toLowerCase();
        const ref = (document.referrer || '').toLowerCase();

        if (utmSource.includes('zalo') || ref.includes('zalo')) return 'Zalo Official / Trực tiếp (Direct)';
        if (utmSource.includes('fb') || utmSource.includes('facebook') || ref.includes('facebook')) return 'Facebook / Cộng đồng Mẹ & Bé';
        if (utmSource.includes('google') || ref.includes('google')) return 'Google Search (Organic)';
        if (utmSource.includes('doctor') || utmSource.includes('expert')) return 'Giới thiệu từ Bác sĩ / Chuyên gia';
        return 'Zalo Official / Trực tiếp (Direct)';
    }

    trackPageView(customPath) {
        if (window.location.pathname.includes('/admin')) return;

        const analytics = this.getAnalytics();
        const today = new Date().toISOString().split('T')[0];
        const normPath = this.normalizePath(customPath || window.location.pathname);

        analytics.totalViews = (analytics.totalViews || 0) + 1;

        let visitorId = localStorage.getItem(DB_SESSION.VISITOR_ID);
        let isNewVisitor = false;
        if (!visitorId) {
            visitorId = 'VIS-' + Math.random().toString(36).substring(2, 10).toUpperCase();
            localStorage.setItem(DB_SESSION.VISITOR_ID, visitorId);
            isNewVisitor = true;
            analytics.uniqueVisitors = (analytics.uniqueVisitors || 0) + 1;
        }

        if (!analytics.dailyStats) analytics.dailyStats = {};
        if (!analytics.dailyStats[today]) {
            analytics.dailyStats[today] = { views: 0, visitors: 0, bookings: 0, leads: 0 };
        }
        analytics.dailyStats[today].views += 1;
        if (isNewVisitor) analytics.dailyStats[today].visitors += 1;

        if (!analytics.pageViewsByPath) analytics.pageViewsByPath = {};
        analytics.pageViewsByPath[normPath] = (analytics.pageViewsByPath[normPath] || 0) + 1;

        const device = this.detectDeviceType();
        if (!analytics.devices) analytics.devices = { mobile: 0, desktop: 0, tablet: 0 };
        analytics.devices[device] = (analytics.devices[device] || 0) + 1;

        const source = this.detectTrafficSource();
        if (!analytics.sources) analytics.sources = {};
        analytics.sources[source] = (analytics.sources[source] || 0) + 1;

        if (!analytics.recentEvents) analytics.recentEvents = [];
        analytics.recentEvents.unshift({
            id: 'EVT-' + Math.floor(1000 + Math.random() * 9000),
            type: 'pageview',
            label: `Xem trang ${normPath}`,
            path: normPath,
            device: device === 'mobile' ? 'Mobile' : device === 'tablet' ? 'Tablet' : 'Desktop',
            source,
            timestamp: new Date().toISOString()
        });
        analytics.recentEvents = analytics.recentEvents.slice(0, 40);

        localStorage.setItem(DB_KEYS.ANALYTICS, JSON.stringify(analytics));
        this.sendHeartbeat(normPath);
    }

    trackCTAClick(ctaLabel) {
        const analytics = this.getAnalytics();
        if (!analytics.ctaClicks) analytics.ctaClicks = {};
        analytics.ctaClicks[ctaLabel] = (analytics.ctaClicks[ctaLabel] || 0) + 1;

        const normPath = this.normalizePath(window.location.pathname);
        const device = this.detectDeviceType();
        const source = this.detectTrafficSource();

        if (!analytics.recentEvents) analytics.recentEvents = [];
        analytics.recentEvents.unshift({
            id: 'EVT-' + Math.floor(1000 + Math.random() * 9000),
            type: 'cta_click',
            label: `Click: ${ctaLabel}`,
            path: normPath,
            device: device === 'mobile' ? 'Mobile' : 'Desktop',
            source,
            timestamp: new Date().toISOString()
        });
        analytics.recentEvents = analytics.recentEvents.slice(0, 40);

        localStorage.setItem(DB_KEYS.ANALYTICS, JSON.stringify(analytics));
    }

    recordConversion(type, label) {
        const analytics = this.getAnalytics();
        const today = new Date().toISOString().split('T')[0];
        if (!analytics.dailyStats) analytics.dailyStats = {};
        if (!analytics.dailyStats[today]) {
            analytics.dailyStats[today] = { views: 1, visitors: 1, bookings: 0, leads: 0 };
        }
        if (type === 'bookings') analytics.dailyStats[today].bookings += 1;
        if (type === 'leads') analytics.dailyStats[today].leads += 1;

        const normPath = this.normalizePath(window.location.pathname);
        const device = this.detectDeviceType();
        const source = this.detectTrafficSource();

        if (!analytics.recentEvents) analytics.recentEvents = [];
        analytics.recentEvents.unshift({
            id: 'EVT-' + Math.floor(1000 + Math.random() * 9000),
            type: type === 'bookings' ? 'booking' : 'lead',
            label,
            path: normPath,
            device: device === 'mobile' ? 'Mobile' : 'Desktop',
            source,
            timestamp: new Date().toISOString()
        });
        analytics.recentEvents = analytics.recentEvents.slice(0, 40);

        localStorage.setItem(DB_KEYS.ANALYTICS, JSON.stringify(analytics));
    }

    sendHeartbeat(currentPath) {
        let sessionId = sessionStorage.getItem(DB_SESSION.SESSION_ID);
        if (!sessionId) {
            sessionId = 'SES-' + Math.random().toString(36).substring(2, 9).toUpperCase();
            sessionStorage.setItem(DB_SESSION.SESSION_ID, sessionId);
        }

        let heartbeats = {};
        try {
            heartbeats = JSON.parse(localStorage.getItem(DB_KEYS.LIVE_HEARTBEATS)) || {};
        } catch (e) {
            heartbeats = {};
        }

        const now = Date.now();
        Object.keys(heartbeats).forEach(id => {
            if (now - heartbeats[id].lastSeen > 60000) {
                delete heartbeats[id];
            }
        });

        heartbeats[sessionId] = {
            path: currentPath || this.normalizePath(window.location.pathname),
            device: this.detectDeviceType(),
            lastSeen: now
        };

        localStorage.setItem(DB_KEYS.LIVE_HEARTBEATS, JSON.stringify(heartbeats));
    }

    getActiveVisitors() {
        let heartbeats = {};
        try {
            heartbeats = JSON.parse(localStorage.getItem(DB_KEYS.LIVE_HEARTBEATS)) || {};
        } catch (e) {
            heartbeats = {};
        }
        const now = Date.now();
        const active = Object.values(heartbeats).filter(h => now - h.lastSeen <= 60000);
        return {
            count: Math.max(active.length, 1),
            sessions: active
        };
    }

    getSettings() {
        try {
            return JSON.parse(localStorage.getItem(DB_KEYS.SETTINGS)) || {};
        } catch (e) {
            return {};
        }
    }

    saveSettings(newSettings) {
        const current = this.getSettings();
        const merged = { ...current, ...newSettings };
        localStorage.setItem(DB_KEYS.SETTINGS, JSON.stringify(merged));
        return merged;
    }

    updatePageStatus(pageKey, status, message) {
        const settings = this.getSettings();
        if (!settings.pageConfigs) settings.pageConfigs = this.getDefaultPageConfigs();
        if (settings.pageConfigs[pageKey]) {
            settings.pageConfigs[pageKey].status = status;
            if (typeof message === 'string') {
                settings.pageConfigs[pageKey].message = message;
            }
            this.saveSettings(settings);
            return settings.pageConfigs[pageKey];
        }
        return null;
    }

    getPageConfigByPathname(pathname) {
        const settings = this.getSettings();
        const configs = settings.pageConfigs || this.getDefaultPageConfigs();
        const norm = this.normalizePath(pathname);

        if (norm === '/') return { key: 'home', ...configs['home'] };
        if (norm === '/miwako-a-plus') return { key: 'miwako-a-plus', ...configs['miwako-a-plus'] };
        if (norm === '/miwako') return { key: 'miwako', ...configs['miwako'] };
        if (norm === '/cau-chuyen-thuong-hieu') return { key: 'cau-chuyen', ...configs['cau-chuyen'] };
        if (norm === '/dinh-duong') return { key: 'dinh-duong', ...configs['dinh-duong'] };
        if (norm === '/dat-lich') return { key: 'dat-lich', ...configs['dat-lich'] };
        return null;
    }

    async sendEmailNotification(type, payload) {
        const settings = this.getSettings();
        const emailCfg = settings.emailNotification || {};
        if (!emailCfg.enabled) return;

        try {
            await fetch('/api/send-email', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    type,
                    recipientEmail: emailCfg.recipientEmail || 'contact@miwako.vn',
                    data: payload
                })
            });
        } catch (err) {
            // Silent fallback when running strictly offline/local static server
        }
    }

    verifyAdmin(username, password) {
        const saved = localStorage.getItem(DB_KEYS.ADMIN_CRED);
        if (saved) {
            try {
                const cred = JSON.parse(saved);
                return cred.username === username && cred.password === password;
            } catch (e) {}
        }
        return username === 'admin' && (password === 'miwako2026' || password === 'thuhien2026');
    }

    updateAdminPassword(username, newPassword) {
        localStorage.setItem(DB_KEYS.ADMIN_CRED, JSON.stringify({ username, password: newPassword }));
    }

    exportAllData() {
        return {
            exportedAt: new Date().toISOString(),
            brand: 'Miwako Vietnam Official (Dale & Cecil)',
            bookings: this.getBookings(),
            leads: this.getLeads(),
            analytics: this.getAnalytics(),
            settings: this.getSettings()
        };
    }

    importAllData(jsonData) {
        if (jsonData.bookings) localStorage.setItem(DB_KEYS.BOOKINGS, JSON.stringify(jsonData.bookings));
        if (jsonData.leads) localStorage.setItem(DB_KEYS.LEADS, JSON.stringify(jsonData.leads));
        if (jsonData.analytics) localStorage.setItem(DB_KEYS.ANALYTICS, JSON.stringify(jsonData.analytics));
        if (jsonData.settings) localStorage.setItem(DB_KEYS.SETTINGS, JSON.stringify(jsonData.settings));
        localStorage.setItem(DB_KEYS.INIT_FLAG, 'true');
    }

    resetToDemoData() {
        Object.values(DB_KEYS).forEach(k => localStorage.removeItem(k));
        this.init();
    }
}

window.miwakoDB = new MiwakoDatabase();
window.thuhienDB = window.miwakoDB;

// Editorial Nutrition CMS & Compatibility Bridge for Visual Art Frontend
const DEFAULT_EDITORIAL_POSTS = [
    {
        id: 'gaba-giac-ngu-va-tri-nao',
        title: 'Gạo lứt nảy mầm giàu GABA: Bí quyết giúp bé ngủ sâu giấc và phát triển trí não tự nhiên',
        category: 'Khoa học hạt nảy mầm',
        readTime: '5 phút đọc',
        publishedAt: '2026-10-15',
        status: 'published',
        author: 'Chuyên gia Dinh dưỡng Miwako',
        image: 'assets/images/gallery/miwako/miwako-16.webp',
        excerpt: 'Công nghệ ủ nảy mầm sinh học giúp đánh thức hàm lượng GABA tự nhiên cao gấp 10 lần gạo trắng và gấp 2 lần gạo lứt thường, hỗ trợ bé dịu thần kinh và ngủ ngon.',
        content: `
            <p>Quá trình ủ nảy mầm sinh học của gạo lứt hữu cơ trong <strong>Miwako</strong> và <strong>Miwako A+</strong> kích hoạt các enzyme nội sinh, giải phóng hàm lượng cao <strong>GABA (Gamma-Aminobutyric Acid)</strong> tự nhiên.</p>
            <h3>Vai trò của GABA đối với trẻ nhỏ</h3>
            <p>GABA là chất dẫn truyền thần kinh giúp làm dịu sự căng thẳng, hỗ trợ trẻ đi vào giấc ngủ sâu tự nhiên, tăng khả năng tập trung và tiếp thu ngôn ngữ trong giai đoạn đầu đời.</p>
            <p>Kết hợp cùng hạt diêm mạch (Quinoa) và hạt kê hữu cơ (Millet), công thức dinh dưỡng thực vật mang lại nguồn năng lượng bền vững và êm dịu cho hệ tiêu hóa của bé.</p>
        `
    },
    {
        id: 'dinh-duong-thuc-vat-di-ung-dam-bo',
        title: 'Dinh dưỡng hạt hữu cơ cho trẻ dị ứng đạm bò (CMPA) và bất dung nạp Lactose',
        category: 'Tiêu hóa & Dị ứng',
        readTime: '6 phút đọc',
        publishedAt: '2026-10-12',
        status: 'published',
        author: 'Ban Nghiên cứu Dale & Cecil',
        image: 'assets/images/gallery/miwako/miwako-05.webp',
        excerpt: 'Giải pháp bổ sung đạm thực vật hoàn chỉnh từ đậu Hà Lan và hạt diêm mạch hữu cơ với tiêu chuẩn 6 KHÔNG an toàn tuyệt đối cho hệ tiêu hóa nhạy cảm của trẻ.',
        content: `
            <p>Trẻ gặp tình trạng dị ứng đạm bò (CMPA) hoặc bất dung nạp Lactose thường gặp khó khăn trong việc hấp thu dưỡng chất. Công thức thực vật hữu cơ từ <strong>Miwako</strong> loại bỏ hoàn toàn các tác nhân gây kích ứng thường gặp:</p>
            <ul>
                <li>Không thành phần từ bò (Dairy-free) &amp; Không Lactose</li>
                <li>Không đậu nành (Soy-free) &amp; Không Gluten</li>
                <li>Không đường tinh luyện &amp; Không chất bảo quản nhân tạo</li>
            </ul>
            <p>Nguồn đạm phân lập từ đậu Hà Lan kết hợp hạt diêm mạch cung cấp đầy đủ 9 axit amin thiết yếu giúp bé phát triển thể chất vững vàng mà không gây đầy hơi, nôn trớ.</p>
        `
    },
    {
        id: 'choline-omega3-phat-trien-nhan-thuc',
        title: 'Sự kết hợp giữa Choline, Omega-3 thực vật và 22 vi chất trong giai đoạn vàng 1–6 tuổi',
        category: 'Phát triển toàn diện',
        readTime: '5 phút đọc',
        publishedAt: '2026-10-08',
        status: 'published',
        author: 'Chuyên gia Dinh dưỡng Miwako',
        image: 'assets/images/gallery/miwako-a/miwako-a-07.webp',
        excerpt: 'Giai đoạn 1–6 tuổi là thời kỳ não bộ trẻ hoàn thiện mạnh mẽ nhất. Tìm hiểu cách Miwako A+ cung cấp 22 vitamin, khoáng chất cùng Choline và ALA từ hạt lanh.',
        content: `
            <p>Ở giai đoạn từ 1 đến 6 tuổi, nhu cầu vi chất của trẻ tăng cao để đáp ứng tốc độ phát triển vượt trội về chiều cao, thị giác và nhận thức.</p>
            <h3>Điểm sáng dinh dưỡng trong Miwako A+</h3>
            <p><strong>Miwako A+</strong> bổ sung hệ 22 vitamin và khoáng chất thiết yếu cùng Choline, Selen và chất xơ hòa tan FOS giúp cân bằng hệ vi sinh đường ruột, tăng cường đề kháng tự nhiên và phát triển tư duy.</p>
        `
    },
    {
        id: 'bua-phu-sua-hat-cung-me',
        title: 'Gợi ý thực đơn bữa phụ thơm ngon cùng dinh dưỡng hạt hữu cơ Miwako cho bé biếng ăn',
        category: 'Thực đơn cùng Mẹ',
        readTime: '4 phút đọc',
        publishedAt: '2026-10-02',
        status: 'published',
        author: 'Cộng đồng Mẹ Thông Thái Miwako',
        image: 'assets/images/gallery/miwako/miwako-18.webp',
        excerpt: 'Hương vị thanh mát tự nhiên từ bột vani nguyên chất và các loại hạt hữu cơ giúp bé dễ dàng hợp tác trong từng cữ uống mỗi ngày.',
        content: `
            <p>Nhờ vị ngọt thanh tự nhiên từ các loại hạt hữu cơ nảy mầm và hương vani dịu nhẹ, mẹ có thể pha <strong>Miwako</strong> cùng nước ấm 40–45°C hoặc kết hợp làm sinh tố bơ, chuối, yến mạch cho bữa phụ của bé thêm phong phú.</p>
        `
    }
];

window.MiwakoDB = {
    getPublishedPosts() {
        try {
            const raw = localStorage.getItem('miwako_editorial_posts_v3');
            if (raw) return JSON.parse(raw).filter(p => p.status === 'published');
        } catch (e) {}
        return DEFAULT_EDITORIAL_POSTS;
    },
    addLead(payload) {
        return window.miwakoDB.addBooking({
            parentName: payload.parentName,
            phone: payload.phone,
            childAge: payload.childAge,
            productInterest: payload.productInterest,
            concern: payload.concern,
            source: payload.sourcePage || window.location.pathname
        });
    }
};

document.addEventListener('DOMContentLoaded', () => {
    try {
        window.miwakoDB.trackPageView();
    } catch (e) {}
});
