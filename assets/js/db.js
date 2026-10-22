/**
 * Miwako Vietnam Official Brand - Client-Side Database & Analytics Engine
 * Simulates a persistent backend using LocalStorage with cross-tab sync,
 * real-time heartbeat tracking, marketing attribution, and email dispatch.
 */

const DB_KEYS = {
    BOOKINGS: 'miwako_bookings_v3',
    LEADS: 'miwako_leads_v3',
    ANALYTICS: 'miwako_analytics_v3',
    LIVE_HEARTBEATS: 'miwako_live_heartbeats_v3',
    SETTINGS: 'miwako_settings_v3',
    ADMIN_CRED: 'miwako_admin_cred_v3',
    INIT_FLAG: 'miwako_db_initialized_v3'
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
                zalo: 'https://hieucontugoc.online/zalo',
                facebook: 'https://www.facebook.com/miwakovietnam.official/',
                messenger: 'https://hieucontugoc.online/zalo',
                email: 'Cskh.miwako@gmail.com',
                phone: '0987761161',
                address: 'Trung Tâm Thông Tin Dinh Dưỡng Miwako Việt Nam'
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
                name: 'Liên Hệ Tư Vấn & Thông Tin Công Bố Chính Hãng',
                path: '/dat-lich',
                status: 'active',
                message: 'Cổng thông tin đang nâng cấp. Quý phụ huynh vui lòng kết nối qua SĐT 0987 761 161 hoặc Zalo: hieucontugoc.online/zalo.'
            },
            'danh-gia': {
                name: 'Đánh Giá & Feedback Khách Hàng Miwako',
                path: '/danh-gia',
                status: 'active',
                message: 'Trang đánh giá & phản hồi khách hàng đang được nâng cấp.'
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
                email: 'minhhanh.nguyen@gmail.com',
                childAge: '28 tháng tuổi',
                productInterest: 'Miwako A+ (Lon 700g - Tăng cường Choline, GABA & 22 Vi chất)',
                concern: 'Bé dị ứng đạm sữa bò (CMPA), muốn nhận tài liệu khoa học về lộ trình bổ sung dinh dưỡng hạt Miwako A+.',
                status: 'new',
                notes: '',
                source: 'Trang Miwako A+',
                createdAt: d1
            },
            {
                id: 'MWK-9038',
                parentName: 'Anh Trần Quốc Bảo',
                email: 'quocbao.tran@gmail.com',
                childAge: '18 tháng tuổi',
                productInterest: 'Miwako Hữu Cơ (Lon 700g - Dành cho bé từ 1 tuổi)',
                concern: 'Bé hay đầy bụng, bất dung nạp Lactose. Muốn nhận cẩm nang hướng dẫn pha và chuyển đổi sang dinh dưỡng hữu cơ Miwako.',
                status: 'contacted',
                notes: 'Đã gửi cẩm nang pha ấm 40-45 độ C và bảng thành phần chi tiết qua Email.',
                source: 'Trang Miwako',
                createdAt: d2
            },
            {
                id: 'MWK-9032',
                parentName: 'Chị Lê Thu Trang',
                email: 'thutrang.le@outlook.com',
                childAge: '3 tuổi',
                productInterest: 'Cẩm nang tổng hợp Miwako & Miwako A+',
                concern: 'Muốn tìm hiểu sự khác nhau giữa dòng Miwako lon xanh và Miwako A+ lon vàng cho bé mẫu giáo.',
                status: 'completed',
                notes: 'Đã gửi bộ tài liệu so sánh chuyên môn qua Email.',
                source: 'Trang Liên Hệ',
                createdAt: d3
            },
            {
                id: 'MWK-9025',
                parentName: 'Chị Phạm Hoàng Yến',
                email: 'hoangyen.pham@gmail.com',
                childAge: '4 tuổi',
                productInterest: 'Cẩm nang dinh dưỡng thực vật GFCF (Không Gluten - Không Casein)',
                concern: 'Bé theo chế độ ăn GFCF, cần tham khảo bảng vi chất và hướng dẫn khẩu phần hàng ngày.',
                status: 'completed',
                notes: 'Đã gửi hồ sơ tự công bố kèm thực đơn bữa phụ qua Email.',
                source: 'Trang Chủ',
                createdAt: d4
            },
            {
                id: 'MWK-9019',
                parentName: 'Chị Vũ Ngọc Lan',
                email: 'ngoclan.vu@gmail.com',
                childAge: '15 tháng tuổi',
                productInterest: 'Miwako Hữu Cơ (Lon 400g & 700g)',
                concern: 'Bé có hệ tiêu hóa nhạy cảm, muốn nhận thực đơn 5 món bữa phụ kết hợp cùng bột hạt Miwako.',
                status: 'contacted',
                notes: 'Đã gửi cẩm nang bữa phụ qua Email.',
                source: 'Trang Dinh Dưỡng',
                createdAt: d5
            }
        ];

        const demoLeads = [
            {
                id: 'LEAD-4012',
                name: 'Chị Hoàng Mai Anh',
                contact: 'maianh.hoang@gmail.com',
                productDoc: 'Hồ sơ Công Bố Miwako A+ & Cẩm Nang GFCF',
                source: 'Trang Chủ',
                createdAt: d1
            },
            {
                id: 'LEAD-4009',
                name: 'BS. Nguyễn Thanh Tùng',
                contact: 'bstrung.nhi@gmail.com',
                productDoc: 'Bảng Chỉ Tiêu Dinh Dưỡng Miwako A+ & Chứng Nhận USDA/GMP',
                source: 'Trang Miwako A+',
                createdAt: d2
            },
            {
                id: 'LEAD-4004',
                name: 'Chị Đỗ Bích Ngọc',
                contact: 'bichngoc.do@gmail.com',
                productDoc: 'Bản Tự Công Bố Sản Phẩm Miwako',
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
                recipientEmail: 'Cskh.miwako@gmail.com',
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
                zalo: 'https://hieucontugoc.online/zalo',
                facebook: 'https://www.facebook.com/miwakovietnam.official/',
                messenger: 'https://hieucontugoc.online/zalo',
                email: 'Cskh.miwako@gmail.com',
                phone: '0987761161',
                address: 'Trung Tâm Thông Tin Dinh Dưỡng Miwako Việt Nam'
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
        const emailVal = (bookingData.email || '').trim();
        const newBooking = {
            id: 'MWK-' + Math.floor(1000 + Math.random() * 9000),
            parentName: (bookingData.parentName || '').trim(),
            email: emailVal,
            childAge: (bookingData.childAge || 'Chưa rõ').trim(),
            productInterest: bookingData.productInterest || 'Cẩm nang dinh dưỡng Miwako & Miwako A+',
            concern: (bookingData.concern || '').trim(),
            status: 'new',
            notes: '',
            source: bookingData.source || window.location.pathname,
            createdAt: new Date().toISOString()
        };

        bookings.unshift(newBooking);
        localStorage.setItem(DB_KEYS.BOOKINGS, JSON.stringify(bookings));

        this.recordConversion('bookings', `Đăng ký nhận thông tin: ${newBooking.productInterest} (${newBooking.parentName})`);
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
                    recipientEmail: emailCfg.recipientEmail || 'Cskh.miwako@gmail.com',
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

// Editorial Nutrition & Health CMS & Compatibility Bridge
const DEFAULT_EDITORIAL_POSTS = [
    {
        id: 'gaba-giac-ngu-va-tri-nao',
        title: 'Gạo lứt nảy mầm giàu GABA: Bí quyết giúp bé ngủ sâu giấc và phát triển trí não tự nhiên',
        category: 'Dinh dưỡng hạt hữu cơ',
        readTime: '5 phút đọc',
        publishedAt: '2026-10-20',
        featured: true,
        status: 'published',
        author: 'Chuyên gia Dinh dưỡng Miwako',
        image: 'assets/images/gallery/miwako/miwako-16.webp',
        excerpt: 'Công nghệ ủ nảy mầm sinh học giúp đánh thức hàm lượng GABA tự nhiên cao gấp 10 lần gạo trắng và gấp 2 lần gạo lứt thường, hỗ trợ bé dịu thần kinh và ngủ ngon.',
        content: `
            <p>Quá trình ủ nảy mầm sinh học của gạo lứt hữu cơ trong <strong>Miwako</strong> và <strong>Miwako A+</strong> kích hoạt các enzyme nội sinh, giải phóng hàm lượng cao <strong>GABA (Gamma-Aminobutyric Acid)</strong> tự nhiên.</p>
            <h3>1. Vai trò của GABA đối với hệ thần kinh trẻ nhỏ</h3>
            <p>GABA là chất dẫn truyền thần kinh ức chế quan trọng giúp làm dịu sự hưng phấn quá mức của tế bào thần kinh, hỗ trợ trẻ đi vào giấc ngủ sâu tự nhiên, giảm tình trạng trằn trọc hay giật mình ban đêm.</p>
            <h3>2. Tăng cường khả năng tập trung và ngôn ngữ</h3>
            <p>Khi trẻ có giấc ngủ chất lượng và hệ thần kinh cân bằng, não bộ sẽ ghi nhớ từ vựng và xử lý thông tin nhanh nhạy hơn trong giai đoạn học nói và khám phá thế giới.</p>
            <p>Kết hợp cùng hạt diêm mạch (Quinoa) và hạt kê hữu cơ (Millet), công thức dinh dưỡng thực vật mang lại nguồn năng lượng bền vững và êm dịu cho hệ tiêu hóa của bé.</p>
        `
    },
    {
        id: 'dinh-duong-thuc-vat-di-ung-dam-bo',
        title: 'Dinh dưỡng hạt hữu cơ cho trẻ dị ứng đạm bò (CMPA) và bất dung nạp Lactose',
        category: 'Sức khỏe & Tiêu hóa',
        readTime: '6 phút đọc',
        publishedAt: '2026-10-18',
        featured: false,
        status: 'published',
        author: 'Ban Nghiên cứu Dale & Cecil',
        image: 'assets/images/gallery/miwako/miwako-05.webp',
        excerpt: 'Giải pháp bổ sung đạm thực vật hoàn chỉnh từ đậu Hà Lan và hạt diêm mạch hữu cơ với tiêu chuẩn 6 KHÔNG an toàn tuyệt đối cho hệ tiêu hóa nhạy cảm của trẻ.',
        content: `
            <p>Trẻ gặp tình trạng dị ứng đạm bò (CMPA) hoặc bất dung nạp Lactose thường gặp khó khăn trong việc hấp thu dưỡng chất. Công thức thực vật hữu cơ từ <strong>Miwako</strong> loại bỏ hoàn toàn các tác nhân gây kích ứng thường gặp:</p>
            <ul>
                <li><strong>Không thành phần từ sữa động vật (Dairy-free) &amp; Không Lactose:</strong> Ngăn ngừa nổi mẩn chàm, khò khè và tiêu chảy phân chua.</li>
                <li><strong>Không đậu nành (Soy-free) &amp; Không Gluten:</strong> Tránh dị ứng chéo giữa đạm bò và đạm đậu nành, đồng thời an toàn cho trẻ thiếu men G6PD.</li>
                <li><strong>Không đường tinh luyện &amp; Không chất bảo quản nhân tạo:</strong> Bảo vệ men răng và hệ tiêu hóa non nớt.</li>
            </ul>
            <p>Nguồn đạm phân lập từ đậu Hà Lan kết hợp hạt diêm mạch cung cấp đầy đủ 9 axit amin thiết yếu giúp bé phát triển thể chất vững vàng mà không gây đầy hơi, nôn trớ.</p>
        `
    },
    {
        id: 'choline-omega3-phat-trien-nhan-thuc',
        title: 'Sự kết hợp giữa Choline, Omega-3 thực vật và 22 vi chất trong giai đoạn vàng 1–6 tuổi',
        category: 'Trí não & Chiều cao',
        readTime: '5 phút đọc',
        publishedAt: '2026-10-15',
        featured: false,
        status: 'published',
        author: 'Chuyên gia Dinh dưỡng Miwako',
        image: 'assets/images/gallery/miwako-a/miwako-a-07.webp',
        excerpt: 'Giai đoạn 1–6 tuổi là thời kỳ não bộ trẻ hoàn thiện tới 80–90% cấu trúc. Tìm hiểu cách Miwako A+ cung cấp 22 vitamin, khoáng chất cùng Choline và ALA từ hạt lanh.',
        content: `
            <p>Ở giai đoạn từ 1 đến 6 tuổi, nhu cầu vi chất của trẻ tăng cao để đáp ứng tốc độ phát triển vượt trội về chiều cao, thị giác và nhận thức.</p>
            <h3>Điểm sáng dinh dưỡng trong Miwako A+</h3>
            <p><strong>Miwako A+</strong> bổ sung hệ 22 vitamin và khoáng chất thiết yếu (Canxi, Vitamin D3, Sắt, Kẽm, Selen, Vitamin nhóm B, A, C, E...) cùng <strong>Choline</strong> và <strong>Omega-3 thực vật (ALA từ hạt lanh)</strong> giúp hoàn thiện màng tế bào thần kinh, tăng cường thị lực và khả năng ghi nhớ.</p>
        `
    },
    {
        id: 'sieu-hat-quinoa-va-hat-ke-huu-co',
        title: 'Hạt Diêm Mạch (Quinoa) & Hạt Kê Hữu Cơ: Bộ đôi "siêu hạt" cung cấp đủ 9 axit amin thiết yếu',
        category: 'Dinh dưỡng hạt hữu cơ',
        readTime: '5 phút đọc',
        publishedAt: '2026-10-12',
        featured: false,
        status: 'published',
        author: 'Chuyên gia Dinh dưỡng Miwako',
        image: 'assets/images/gallery/miwako-a/miwako-a-04.webp',
        excerpt: 'Khám phá lý do Tổ chức Lương thực và Nông nghiệp Liên Hợp Quốc (FAO) vinh danh Hạt Diêm Mạch là siêu hạt vàng cho sự phát triển thể chất của trẻ nhỏ.',
        content: `
            <p>Khác với các loại ngũ cốc thông thường vốn thiếu hụt Lysine hoặc Methionine, <strong>Hạt Diêm Mạch hữu cơ (Organic Quinoa)</strong> là nguồn đạm thực vật hoàn chỉnh hiếm hoi chứa đủ 9 axit amin thiết yếu.</p>
            <h3>Sự kết hợp hoàn hảo cùng Hạt Kê Vàng (Organic Millet)</h3>
            <p>Hạt kê vàng có tính kiềm tự nhiên, giàu Lecithin và khoáng chất, giúp làm dịu niêm mạc dạ dày và hỗ trợ quá trình chuyển hóa năng lượng diễn ra êm ái, giúp bé hấp thu tối đa mà không bị nóng trong.</p>
        `
    },
    {
        id: 'chat-xo-fos-va-he-mien-dich-duong-ruot',
        title: 'Chất xơ hòa tan FOS (Prebiotic) và vai trò bảo vệ 70% hệ miễn dịch đường ruột của trẻ',
        category: 'Sức khỏe & Tiêu hóa',
        readTime: '4 phút đọc',
        publishedAt: '2026-10-09',
        featured: false,
        status: 'published',
        author: 'Ban Nghiên cứu Dale & Cecil',
        image: 'assets/images/gallery/miwako/miwako-13.webp',
        excerpt: 'Hơn 70% tế bào miễn dịch của trẻ nằm tại đường ruột. Bổ sung chất xơ hòa tan FOS mỗi ngày giúp nuôi dưỡng hệ lợi khuẩn và đẩy lùi tình trạng táo bón.',
        content: `
            <p>Hệ vi sinh đường ruột cân bằng là chìa khóa để trẻ hấp thu tốt và ít ốm vặt. Chất xơ hòa tan <strong>FOS (Fructo-Oligosaccharides)</strong> trong <strong>Miwako</strong> và <strong>Miwako A+</strong> hoạt động như một Prebiotic tự nhiên.</p>
            <h3>Cơ chế tác động kép của FOS</h3>
            <ul>
                <li>Làm thức ăn nuôi dưỡng lợi khuẩn <em>Bifidobacteria</em> và <em>Lactobacillus</em> sinh sôi mạnh mẽ.</li>
                <li>Giữ nước làm mềm khuôn phân tự nhiên, đồng thời tạo môi trường pH thuận lợi để tăng khả năng hấp thu Canxi và Magie tại ruột già.</li>
            </ul>
        `
    },
    {
        id: 'dam-dau-ha-lan-pea-protein-cho-be',
        title: 'Vì sao Đạm Đậu Hà Lan phân lập (Pea Protein) là nguồn đạm thực vật lý tưởng cho trẻ nhỏ?',
        category: 'Dinh dưỡng hạt hữu cơ',
        readTime: '5 phút đọc',
        publishedAt: '2026-10-06',
        featured: false,
        status: 'published',
        author: 'Chuyên gia Dinh dưỡng Miwako',
        image: 'assets/images/gallery/miwako/miwako-21.webp',
        excerpt: 'Đạm đậu Hà Lan phân lập sở hữu tỷ lệ tiêu hóa lên tới hơn 90%, giàu BCAA và Arginine giúp phát triển hệ cơ xương mà không gây đầy hơi hay dị ứng.',
        content: `
            <p>Đạm Đậu Hà Lan phân lập (<strong>Pea Protein Isolates</strong>) được chiết xuất từ hạt đậu Hà Lan vàng không biến đổi gen thông qua quy trình tách lọc tự nhiên, giữ lại hàm lượng protein tinh khiết cao và loại bỏ các oligosaccharide gây đầy bụng.</p>
            <p>Đây là nguồn đạm giàu <strong>Arginine</strong> (hỗ trợ giải phóng hormone tăng trưởng) và <strong>Lysine</strong> (hỗ trợ hấp thu Canxi và kích thích cảm giác thèm ăn tự nhiên ở trẻ).</p>
        `
    },
    {
        id: 'giac-ngu-sau-va-chieu-cao-ngon-ngu',
        title: 'Giấc ngủ sâu ban đêm ảnh hưởng thế nào đến tăng trưởng chiều cao và ngôn ngữ của bé?',
        category: 'Trí não & Chiều cao',
        readTime: '5 phút đọc',
        publishedAt: '2026-10-04',
        featured: false,
        status: 'published',
        author: 'Chuyên gia Dinh dưỡng Miwako',
        image: 'assets/images/gallery/miwako/miwako-18.webp',
        excerpt: 'Khoảng thời gian từ 22h đêm đến 2h sáng là lúc hormone tăng trưởng (GH) tiết ra mạnh nhất nếu bé đạt trạng thái ngủ sâu giấc.',
        content: `
            <p>Nghiên cứu nhi khoa chỉ ra rằng hormone tăng trưởng chiều cao (Growth Hormone) được tuyến yên tiết ra nhiều gấp 3 lần trong giai đoạn ngủ sâu ban đêm so với khi thức.</p>
            <p>Một ly <strong>Miwako</strong> hoặc <strong>Miwako A+</strong> ấm (40–45°C) trước giờ đi ngủ khoảng 60 phút cung cấp nguồn <strong>GABA tự nhiên từ gạo lứt nảy mầm</strong> cùng Canxi thực vật, giúp bé thư giãn, dễ đi vào giấc ngủ sâu và phát triển chiều cao tối ưu.</p>
        `
    },
    {
        id: 'cham-soc-tre-tieu-hoa-nhay-cam',
        title: 'Cách nhận biết và chăm sóc trẻ có hệ tiêu hóa nhạy cảm, hay đầy bụng hoặc kém hấp thu',
        category: 'Sức khỏe & Tiêu hóa',
        readTime: '6 phút đọc',
        publishedAt: '2026-10-02',
        featured: false,
        status: 'published',
        author: 'Cộng đồng Mẹ Thông Thái Miwako',
        image: 'assets/images/gallery/miwako/miwako-06.webp',
        excerpt: 'Hướng dẫn cha mẹ nguyên tắc chuyển đổi dinh dưỡng hạt hữu cơ êm ái và cách theo dõi biểu hiện tiêu hóa của con trong 7–14 ngày đầu tiên.',
        content: `
            <p>Với những em bé có hệ tiêu hóa nhạy cảm, việc lựa chọn nguồn dinh dưỡng hữu cơ không chứa đạm bò, không Lactose và không Gluten giúp giảm tải đáng kể cho đường ruột.</p>
            <h3>Nguyên tắc pha và làm quen cho bé</h3>
            <p>Ba/Mẹ nên bắt đầu với lượng nhỏ trong 2–3 ngày đầu để vị giác và hệ enzyme của bé làm quen với hương vị thanh nhẹ của hạt hữu cơ, đồng thời luôn pha với nước ấm 40–45°C để bảo toàn dưỡng chất.</p>
        `
    },
    {
        id: 'bua-phu-sua-hat-cung-me',
        title: 'Gợi ý 5 công thức bữa phụ thơm ngon cùng dinh dưỡng hạt hữu cơ Miwako cho bé biếng ăn',
        category: 'Thực đơn & Mẹo cùng Mẹ',
        readTime: '4 phút đọc',
        publishedAt: '2026-09-28',
        featured: false,
        status: 'published',
        author: 'Cộng đồng Mẹ Thông Thái Miwako',
        image: 'assets/images/gallery/miwako/miwako-17.webp',
        excerpt: 'Biến tấu bữa phụ của con với sinh tố bơ Miwako, bánh pancake hạt hữu cơ hay cháo yến mạch Miwako thơm lừng, giàu năng lượng.',
        content: `
            <p>Nhờ vị ngọt thanh tự nhiên từ các loại hạt hữu cơ nảy mầm và hương vani dịu nhẹ, mẹ có thể sáng tạo nhiều món bữa phụ bổ dưỡng:</p>
            <ul>
                <li><strong>1. Sinh tố Bơ – Chuối – Miwako:</strong> Xay nhuyễn 1/4 quả bơ sáp, 1/2 quả chuối chín cùng 120ml Miwako đã pha ấm.</li>
                <li><strong>2. Pudding Hạt Chia – Xoài – Miwako A+:</strong> Ngâm hạt chia trong Miwako A+ ấm 15 phút, thêm xoài chín cắt hạt lựu.</li>
                <li><strong>3. Súp Bí Đỏ Hạt Hữu Cơ:</strong> Bí đỏ hấp chín nghiền mịn hòa cùng 2 muỗng bột Miwako tạo độ sánh béo tự nhiên không cần kem tươi động vật.</li>
            </ul>
        `
    }
];

window.MiwakoDB = {
    getPosts() {
        try {
            const raw = localStorage.getItem('miwako_editorial_posts_v5');
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed) && parsed.length) return parsed;
            }
        } catch (e) {}
        localStorage.setItem('miwako_editorial_posts_v5', JSON.stringify(DEFAULT_EDITORIAL_POSTS));
        return DEFAULT_EDITORIAL_POSTS;
    },
    getPublishedPosts() {
        return this.getPosts().filter(p => p.status === 'published');
    },
    savePost(postData) {
        const posts = this.getPosts();
        const id = postData.id || ('post-' + Date.now());
        const idx = posts.findIndex(p => p.id === id);
        const normalized = {
            id,
            title: (postData.title || '').trim(),
            category: postData.category || 'Dinh dưỡng hạt hữu cơ',
            readTime: postData.readTime || '5 phút đọc',
            publishedAt: postData.publishedAt || new Date().toISOString().split('T')[0],
            featured: Boolean(postData.featured),
            status: postData.status || 'published',
            author: postData.author || 'Chuyên gia Dinh dưỡng Miwako',
            image: postData.image || 'assets/images/gallery/miwako/miwako-16.webp',
            excerpt: (postData.excerpt || '').trim(),
            content: postData.content || `<p>${(postData.excerpt || '').trim()}</p>`
        };
        if (idx >= 0) {
            posts[idx] = { ...posts[idx], ...normalized };
        } else {
            posts.unshift(normalized);
        }
        localStorage.setItem('miwako_editorial_posts_v5', JSON.stringify(posts));
        return normalized;
    },
    deletePost(id) {
        const posts = this.getPosts().filter(p => p.id !== id);
        localStorage.setItem('miwako_editorial_posts_v5', JSON.stringify(posts));
        return posts;
    },
    addLead(payload) {
        return window.miwakoDB.addBooking({
            parentName: payload.parentName,
            email: payload.email,
            childAge: payload.childAge,
            productInterest: payload.productInterest,
            concern: payload.concern,
            source: payload.sourcePage || window.location.pathname
        });
    },
    getFeedbacks() {
        try {
            const raw = localStorage.getItem('miwako_customer_feedbacks_v1');
            if (raw) {
                const parsed = JSON.parse(raw);
                if (Array.isArray(parsed)) return parsed;
            }
        } catch (e) {}
        return [];
    },
    async submitFeedback(payload) {
        const record = {
            id: 'FB-' + Math.floor(1000 + Math.random() * 9000),
            createdAt: new Date().toISOString(),
            category: payload.category || 'san-pham',
            categoryLabel: payload.categoryLabel || 'Đánh giá sản phẩm',
            product: payload.product || 'Dinh dưỡng hữu cơ Miwako & Miwako A+',
            rating: Number(payload.rating) || 5,
            customerName: (payload.customerName || '').trim(),
            phone: (payload.phone || '').trim(),
            email: (payload.email || '').trim(),
            purchaseChannel: (payload.purchaseChannel || '').trim(),
            tags: Array.isArray(payload.tags) ? payload.tags : [],
            message: (payload.message || '').trim(),
            attachments: Array.isArray(payload.attachments) ? payload.attachments : []
        };

        try {
            const list = this.getFeedbacks();
            list.unshift({
                ...record,
                // Keep only lightweight metadata + small thumbnails in localStorage to avoid quota overflow
                attachments: record.attachments.map(a => ({
                    name: a.name,
                    size: a.size,
                    type: a.type,
                    isImage: a.isImage,
                    thumbUrl: a.isImage ? a.dataUrl : ''
                }))
            });
            localStorage.setItem('miwako_customer_feedbacks_v1', JSON.stringify(list.slice(0, 30)));
        } catch (e) {}

        try {
            window.miwakoDB.addBooking({
                parentName: `${record.customerName} (${record.phone || record.email})`,
                email: record.email || record.phone,
                childAge: `${record.rating}★ - ${record.categoryLabel}`,
                productInterest: record.product,
                concern: `[${record.categoryLabel}] ${record.message} ${record.attachments.length ? `(${record.attachments.length} tệp đính kèm)` : ''}`,
                source: '/danh-gia'
            });
        } catch (e) {}

        try {
            await fetch('/api/send-email', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({
                    type: 'feedback',
                    recipientEmail: 'Cskh.miwako@gmail.com',
                    data: record
                })
            });
        } catch (e) {}

        return record;
    }
};

document.addEventListener('DOMContentLoaded', () => {
    try {
        window.miwakoDB.trackPageView();
    } catch (e) {}
});
