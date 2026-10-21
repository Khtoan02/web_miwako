/**
 * Unified Layout Engine (Header, Footer, Lead Modal, Maintenance Gate, Tracking)
 * Brand: Miwako & Miwako A+ Vietnam Official (Fresh Natural Minimalism)
 */

function getBasePath() {
    const path = window.location.pathname;
    if (
        path.includes('/miwako-a-plus') ||
        path.includes('/miwako/') ||
        path.endsWith('/miwako') ||
        path.includes('/cau-chuyen-thuong-hieu') ||
        path.includes('/dinh-duong') ||
        path.includes('/dat-lich') ||
        path.includes('/home')
    ) {
        const segments = path.split('/').filter(Boolean);
        if (segments.length >= 1 && (path.endsWith('/') || path.endsWith('.html'))) {
            const subDirs = ['miwako', 'miwako-a-plus', 'cau-chuyen-thuong-hieu', 'dinh-duong', 'dat-lich', 'home'];
            if (subDirs.some(dir => segments.includes(dir))) {
                if (path.endsWith('/') || path.endsWith('.html')) {
                    return '..';
                }
            }
        }
    }
    return '.';
}

document.addEventListener('DOMContentLoaded', () => {
    checkGlobalPageStatus();
    renderHeader();
    renderFooter();
    renderLeadModal();
    renderFloatingQuickActions();
    initMobileMenu();
    highlightActiveNav();
    syncSocialSettings();
    injectTrackingCodes();

    if (window.miwakoDB) {
        window.miwakoDB.trackPageView();
        setInterval(() => {
            window.miwakoDB.sendHeartbeat();
        }, 25000);
    }
});

async function checkGlobalPageStatus() {
    if (window.location.pathname.includes('/admin')) return;
    if (!window.miwakoDB) return;

    try {
        const res = await fetch('/api/config', { cache: 'no-store' });
        if (res.ok) {
            const globalData = await res.json();
            if (globalData && globalData.pageConfigs) {
                const localSettings = window.miwakoDB.getSettings();
                localSettings.pageConfigs = {
                    ...localSettings.pageConfigs,
                    ...globalData.pageConfigs
                };
                window.miwakoDB.saveSettings(localSettings);
            }
        }
    } catch (e) {}

    const pageConfig = window.miwakoDB.getPageConfigByPathname(window.location.pathname);
    if (!pageConfig || pageConfig.status === 'active') return;

    const isMaintenance = pageConfig.status === 'maintenance';
    const title = isMaintenance ? 'Trang Đang Bảo Trì & Nâng Cấp' : 'Trang Tạm Thời Đóng';
    const badgeText = isMaintenance ? 'BẢO TRÌ HỆ THỐNG' : 'TẠM NGƯNG TRUY CẬP';

    document.body.innerHTML = `
        <div class="min-h-screen bg-[#F5F9F4] flex flex-col items-center justify-center p-6 text-center">
            <div class="max-w-lg w-full bg-white rounded-[24px] p-8 sm:p-12 shadow-sm border border-[#253D49]/10">
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full text-xs font-bold uppercase tracking-wider bg-[#FDC671]/30 text-[#253D49] mb-5">
                    ${badgeText}
                </span>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-[#253D49] mb-3">${title}</h1>
                <p class="text-[#253D49]/80 text-base leading-relaxed mb-8">${pageConfig.message || 'Trang đang được cập nhật nội dung mới.'}</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="/" class="btn-miwako-primary">
                        Về Trang Chủ Miwako
                    </a>
                    <a href="tel:0869858268" class="btn-miwako-secondary">
                        Hotline: 0869.858.268
                    </a>
                </div>
            </div>
        </div>
    `;
}

function renderHeader() {
    const headerPlaceholder = document.getElementById('global-header');
    if (!headerPlaceholder) return;
    const base = getBasePath();

    headerPlaceholder.innerHTML = `
        <header id="navbar" class="sticky top-0 left-0 right-0 z-50 bg-white/95 backdrop-blur-md border-b border-[#253D49]/10 transition-colors duration-200">
            <div class="miwako-container h-20 flex items-center justify-between gap-6">
                
                <!-- Left: Official Miwako Logo Asset -->
                <a href="${base === '.' ? '/' : '../'}" class="flex items-center gap-3 shrink-0 focus:outline-none" aria-label="Trang chủ Miwako Việt Nam">
                    <img src="${base}/assets/images/logos/logo-miwako.webp" alt="MIWAKO" class="h-8 sm:h-9 w-auto object-contain">
                </a>

                <!-- Right: Concise Navigation & CTA -->
                <div class="hidden lg:flex items-center gap-8">
                    <nav class="flex items-center gap-7" aria-label="Menu chính">
                        <a href="${base === '.' ? '/' : '../'}" data-nav="home" class="nav-link text-[15px] font-semibold text-[#253D49]/80 hover:text-[#253D49] transition-colors py-1">
                            Trang chủ
                        </a>
                        <a href="${base}/miwako/" data-nav="miwako" class="nav-link text-[15px] font-semibold text-[#253D49]/80 hover:text-[#253D49] transition-colors py-1">
                            Miwako
                        </a>
                        <a href="${base}/miwako-a-plus/" data-nav="miwako-a-plus" class="nav-link text-[15px] font-semibold text-[#253D49]/80 hover:text-[#253D49] transition-colors py-1">
                            Miwako A+
                        </a>
                        <a href="${base}/dinh-duong/" data-nav="dinh-duong" class="nav-link text-[15px] font-semibold text-[#253D49]/80 hover:text-[#253D49] transition-colors py-1">
                            Dinh dưỡng
                        </a>
                        <a href="${base}/cau-chuyen-thuong-hieu/" data-nav="cau-chuyen" class="nav-link text-[15px] font-semibold text-[#253D49]/80 hover:text-[#253D49] transition-colors py-1">
                            Câu chuyện
                        </a>
                        <a href="${base}/dat-lich/" data-nav="dat-lich" class="nav-link text-[15px] font-semibold text-[#253D49]/80 hover:text-[#253D49] transition-colors py-1">
                            Liên hệ
                        </a>
                    </nav>

                    <div class="flex items-center gap-3 pl-2 border-l border-[#253D49]/10">
                        <a href="${base}/dat-lich/" onclick="if(window.miwakoDB) window.miwakoDB.trackCTAClick('Header - Tư Vấn Dinh Dưỡng')" class="px-5 py-2.5 rounded-[14px] text-[15px] font-bold bg-[#FDC671] text-[#253D49] hover:bg-[#f7bc60] transition-colors">
                            Tư vấn dinh dưỡng
                        </a>
                    </div>
                </div>

                <!-- Mobile Menu Trigger -->
                <div class="flex items-center gap-2.5 lg:hidden">
                    <a href="${base}/dat-lich/" class="px-3.5 py-2 rounded-[12px] text-[14px] font-bold bg-[#FDC671] text-[#253D49]">
                        Liên hệ
                    </a>
                    <button id="mobile-menu-btn" type="button" class="w-10 h-10 rounded-[12px] bg-[#F5F9F4] text-[#253D49] border border-[#253D49]/10 flex items-center justify-center focus:outline-none" aria-label="Mở menu">
                        <svg id="menu-icon-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg id="menu-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer -->
            <div id="mobile-menu" class="hidden lg:hidden bg-white border-t border-[#253D49]/10 px-5 py-6 shadow-lg">
                <div class="grid grid-cols-2 gap-3 mb-5">
                    <a href="${base}/miwako/" class="bg-[#EBF5FB] rounded-[16px] p-3.5 flex items-center gap-3 border border-[#83C3E8]/30">
                        <img src="${base}/assets/images/products/miwako.webp" alt="Thực phẩm bổ sung Miwako" fetchpriority="low" class="w-12 h-12 object-contain shrink-0">
                        <div>
                            <div class="text-[15px] font-extrabold text-[#253D49]">Miwako</div>
                            <div class="text-[12px] text-[#253D49]/75">Dinh dưỡng nền tảng</div>
                        </div>
                    </a>
                    <a href="${base}/miwako-a-plus/" class="bg-[#FFF7E8] rounded-[16px] p-3.5 flex items-center gap-3 border border-[#FDC671]/40">
                        <img src="${base}/assets/images/products/miwako-a-plus.webp" alt="Thực phẩm bổ sung Miwako A+" fetchpriority="low" class="w-12 h-12 object-contain shrink-0">
                        <div>
                            <div class="text-[15px] font-extrabold text-[#253D49]">Miwako A+</div>
                            <div class="text-[12px] text-[#253D49]/75">Công thức 36 vi chất</div>
                        </div>
                    </a>
                </div>
                <nav class="flex flex-col space-y-1">
                    <a href="${base === '.' ? '/' : '../'}" class="px-3 py-2.5 rounded-[12px] text-[15px] font-semibold text-[#253D49] hover:bg-[#F5F9F4]">Trang chủ</a>
                    <a href="${base}/miwako/" class="px-3 py-2.5 rounded-[12px] text-[15px] font-semibold text-[#253D49] hover:bg-[#F5F9F4]">Sản phẩm Miwako</a>
                    <a href="${base}/miwako-a-plus/" class="px-3 py-2.5 rounded-[12px] text-[15px] font-semibold text-[#253D49] hover:bg-[#F5F9F4]">Sản phẩm Miwako A+</a>
                    <a href="${base}/dinh-duong/" class="px-3 py-2.5 rounded-[12px] text-[15px] font-semibold text-[#253D49] hover:bg-[#F5F9F4]">Kiến thức dinh dưỡng</a>
                    <a href="${base}/cau-chuyen-thuong-hieu/" class="px-3 py-2.5 rounded-[12px] text-[15px] font-semibold text-[#253D49] hover:bg-[#F5F9F4]">Câu chuyện thương hiệu</a>
                    <a href="${base}/dat-lich/" class="px-3 py-2.5 rounded-[12px] text-[15px] font-semibold text-[#253D49] hover:bg-[#F5F9F4]">Liên hệ & Tư vấn</a>
                </nav>
            </div>
        </header>
    `;
}

function renderFooter() {
    const footerPlaceholder = document.getElementById('global-footer');
    if (!footerPlaceholder) return;
    const base = getBasePath();

    footerPlaceholder.innerHTML = `
        <footer class="bg-[#253D49] text-white pt-16 pb-12 border-t border-[#253D49]">
            <div class="miwako-container">
                
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 pb-12 border-b border-white/12 items-start">
                    
                    <!-- Col 1: Official Logo & Brand Positioning -->
                    <div class="lg:col-span-5 space-y-4">
                        <a href="${base === '.' ? '/' : '../'}" class="inline-block">
                            <img src="${base}/assets/images/logos/logo-miwako-light.webp" alt="MIWAKO" loading="lazy" class="h-9 w-auto object-contain">
                        </a>
                        <p class="text-white/80 text-[15px] leading-relaxed max-w-md">
                            Thương hiệu thực phẩm bổ sung dinh dưỡng thực vật hữu cơ từ hạt Diêm Mạch (Quinoa), hạt Kê và Gạo lứt nảy mầm — nghiên cứu bởi Dale &amp; Cecil (Malaysia), đồng hành cùng sự phát triển tự nhiên của trẻ em Việt Nam.
                        </p>
                        <div class="flex flex-wrap items-center gap-3 pt-2">
                            <div class="bg-white rounded-[12px] px-3.5 py-2 flex items-center justify-center h-10">
                                <img src="${base}/assets/images/logos/logo-dalececil.svg" alt="Dale & Cecil Malaysia" loading="lazy" class="h-6 w-auto object-contain">
                            </div>
                            <div class="bg-white rounded-[12px] px-3.5 py-2 flex items-center justify-center h-10">
                                <img src="${base}/assets/images/logos/logo-omega.webp" alt="Omega Health Products" loading="lazy" class="h-6 w-auto object-contain">
                            </div>
                        </div>
                    </div>

                    <!-- Col 2: Sản Phẩm & Kiến Thức -->
                    <div class="lg:col-span-3 space-y-3">
                        <h3 class="text-[14px] font-bold uppercase tracking-wider text-[#FDC671]">Danh mục thông tin</h3>
                        <ul class="space-y-2.5 text-[15px] text-white/80">
                            <li><a href="${base}/miwako/" class="hover:text-white transition-colors">Thực phẩm bổ sung Miwako</a></li>
                            <li><a href="${base}/miwako-a-plus/" class="hover:text-white transition-colors">Thực phẩm bổ sung Miwako A+</a></li>
                            <li><a href="${base}/dinh-duong/" class="hover:text-white transition-colors">Kiến thức dinh dưỡng thực vật</a></li>
                            <li><a href="${base}/cau-chuyen-thuong-hieu/" class="hover:text-white transition-colors">Câu chuyện thương hiệu</a></li>
                            <li>
                                <a href="https://drive.google.com/file/d/1uQc18biNd6Yfw6cq32k9QAtRF247rU5k/view" target="_blank" rel="noopener" class="text-[#B9D39A] hover:underline">
                                    Hồ sơ công bố Miwako (PDF)
                                </a>
                            </li>
                            <li>
                                <a href="https://drive.google.com/file/d/1IiShj06_KwHANPHp41j4aC8J0YSSTDN3/view" target="_blank" rel="noopener" class="text-[#FDC671] hover:underline">
                                    Hồ sơ công bố Miwako A+ (PDF)
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Col 3: Liên Hệ Chính Thức -->
                    <div class="lg:col-span-4 space-y-3">
                        <h3 class="text-[14px] font-bold uppercase tracking-wider text-[#FDC671]">Miwako Việt Nam</h3>
                        <div class="bg-white/6 border border-white/12 rounded-[20px] p-5 space-y-2.5 text-[14px] text-white/85">
                            <p class="font-bold text-white text-[15px]">TRUNG TÂM TƯ VẤN DINH DƯỠNG MIWAKO VIỆT NAM</p>
                            <p>Xuất xứ: <span class="font-semibold text-[#B9D39A]">Dale &amp; Cecil • Omega Health (Malaysia)</span></p>
                            <p>Địa chỉ: <span data-social-address>Hà Nội &amp; TP. Hồ Chí Minh</span></p>
                            <p>Hotline tư vấn: <a href="tel:0869858268" data-social-phone class="font-bold text-[#FDC671] hover:underline">0869.858.268</a></p>
                            <p>Email: <a href="mailto:contact@miwako.vn" data-social-email class="hover:underline">contact@miwako.vn</a></p>
                        </div>
                    </div>
                </div>

                <!-- Mandatory Legal Notice -->
                <div class="mt-8 bg-white/5 border border-white/10 rounded-[18px] p-4 sm:p-5 text-[13px] text-white/75 leading-relaxed">
                    <p class="font-bold text-[#FDC671] mb-1">Khuyến cáo &amp; Lưu ý Pháp lý:</p>
                    <p>
                        Thực phẩm bổ sung <strong>Miwako</strong> và <strong>Miwako A+</strong> là sản phẩm dinh dưỡng từ thực vật hữu cơ nhập khẩu nguyên hộp từ Malaysia, <strong>không phải là thuốc và không có tác dụng thay thế thuốc chữa bệnh</strong>. Sữa mẹ là thức ăn tốt nhất cho sức khỏe và sự phát triển toàn diện của trẻ nhỏ.
                    </p>
                </div>

                <!-- Bottom Copyright -->
                <div class="mt-8 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-[13px] text-white/65">
                    <p>© 2026 Bản quyền thuộc Thương hiệu Miwako Việt Nam (Dale &amp; Cecil). Bảo lưu mọi quyền.</p>
                    <div class="flex items-center gap-6">
                        <a href="${base}/dat-lich/" class="hover:text-white transition-colors">Liên hệ đối tác</a>
                        <a href="${base}/admin/" class="hover:text-[#FDC671] transition-colors">Quản trị hệ thống</a>
                    </div>
                </div>

            </div>
        </footer>
    `;
}

function renderLeadModal() {
    if (document.getElementById('ebook-modal')) return;
    const base = getBasePath();

    const modalHTML = `
        <div id="ebook-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 bg-[#253D49]/60 backdrop-blur-sm">
            <div class="bg-white rounded-[24px] max-w-lg w-full p-6 sm:p-8 shadow-xl relative border border-[#253D49]/10">
                <button type="button" onclick="closeLeadModal()" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-[#F5F9F4] hover:bg-[#EBF5FB] text-[#253D49] flex items-center justify-center font-bold" aria-label="Đóng">
                    ✕
                </button>
                <div class="flex items-center gap-4 mb-4">
                    <div class="flex items-center -space-x-2 bg-[#F5F9F4] p-2 rounded-[16px] border border-[#253D49]/10 shrink-0">
                        <img src="${base}/assets/images/products/miwako.webp" alt="Miwako" fetchpriority="low" class="w-11 h-12 object-contain">
                        <img src="${base}/assets/images/products/miwako-a-plus.webp" alt="Miwako A+" fetchpriority="low" class="w-11 h-12 object-contain">
                    </div>
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[12px] font-bold bg-[#EBF5FB] text-[#253D49]">
                            Tài liệu xác thực chính thức
                        </span>
                        <h3 id="lead-modal-title" class="text-[20px] sm:text-[22px] font-bold text-[#253D49] mt-1">
                            Hồ Sơ Công Bố &amp; Cẩm Nang Miwako
                        </h3>
                    </div>
                </div>
                <p class="text-[#253D49]/80 text-[15px] leading-relaxed mb-5">
                    Nhập số điện thoại Zalo hoặc Email để xem ngay <strong>Bản Công Bố Sản Phẩm (PDF)</strong>, bảng phân tích <strong>36 chỉ tiêu dinh dưỡng Miwako A+</strong> và hướng dẫn sử dụng chuẩn.
                </p>
                <form id="global-lead-form" class="space-y-4">
                    <input type="hidden" id="lead-doc-name" value="Hồ Sơ Công Bố & Cẩm Nang Miwako">
                    <div>
                        <label class="block text-[13px] font-bold text-[#253D49] mb-1">Họ và tên *</label>
                        <input type="text" id="lead-name" required placeholder="VD: Chị Minh Anh" class="w-full px-4 py-3 rounded-[12px] border border-[#253D49]/20 text-[15px] text-[#253D49] focus:outline-none focus:border-[#83C3E8]">
                    </div>
                    <div>
                        <label class="block text-[13px] font-bold text-[#253D49] mb-1">Số điện thoại Zalo hoặc Email *</label>
                        <input type="text" id="lead-contact" required placeholder="VD: 0912 xxx xxx" class="w-full px-4 py-3 rounded-[12px] border border-[#253D49]/20 text-[15px] text-[#253D49] focus:outline-none focus:border-[#83C3E8]">
                    </div>
                    <div>
                        <label class="block text-[13px] font-bold text-[#253D49] mb-1">Tài liệu muốn xem</label>
                        <select id="lead-doc-select" class="w-full px-4 py-3 rounded-[12px] border border-[#253D49]/20 text-[15px] text-[#253D49] focus:outline-none focus:border-[#83C3E8] bg-white">
                            <option value="miwako-a-plus">Hồ sơ công bố Miwako A+ (Lon 700g - 36 chỉ tiêu)</option>
                            <option value="miwako">Hồ sơ công bố Miwako (Lon 700g &amp; Hộp 400g)</option>
                            <option value="both">Trọn bộ Hồ sơ công bố Miwako &amp; Miwako A+</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full btn-miwako-primary">
                        Mở Xem Tài Liệu PDF Ngay
                    </button>
                </form>
            </div>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', modalHTML);

    const form = document.getElementById('global-lead-form');
    if (form) {
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            const name = document.getElementById('lead-name').value;
            const contact = document.getElementById('lead-contact').value;
            const selected = document.getElementById('lead-doc-select').value;
            const docLabel = selected === 'miwako'
                ? 'Hồ Sơ Công Bố Miwako'
                : selected === 'miwako-a-plus'
                    ? 'Hồ Sơ Công Bố Miwako A+ (36 Vi Chất)'
                    : 'Trọn Bộ Hồ Sơ Công Bố Miwako & Miwako A+';

            if (window.miwakoDB) {
                window.miwakoDB.addLead({
                    name,
                    contact,
                    productDoc: docLabel,
                    source: window.location.pathname
                });
            }

            closeLeadModal();
            if (typeof window.showToast === 'function') {
                window.showToast('Đã lưu thông tin! Đang mở Hồ sơ Công Bố PDF...');
            }

            const settings = window.miwakoDB ? window.miwakoDB.getSettings() : {};
            const ebook = settings.ebook || {};
            const targetUrl = selected === 'miwako'
                ? (ebook.miwakoPdfUrl || 'https://drive.google.com/file/d/1uQc18biNd6Yfw6cq32k9QAtRF247rU5k/view')
                : (ebook.miwakoAPlusPdfUrl || 'https://drive.google.com/file/d/1IiShj06_KwHANPHp41j4aC8J0YSSTDN3/view');

            window.open(targetUrl, '_blank', 'noopener');
            form.reset();
        });
    }
}

window.openLeadModal = function(customTitle, defaultDocType) {
    const modal = document.getElementById('ebook-modal');
    if (!modal) return;
    const titleEl = document.getElementById('lead-modal-title');
    const selectEl = document.getElementById('lead-doc-select');
    if (customTitle && titleEl) titleEl.textContent = customTitle;
    if (defaultDocType && selectEl) selectEl.value = defaultDocType;
    modal.classList.remove('hidden');
    modal.classList.add('flex');
    if (window.miwakoDB) {
        window.miwakoDB.trackCTAClick('Mở Modal Hồ Sơ: ' + (customTitle || 'Hồ Sơ Công Bố'));
    }
};

window.closeLeadModal = function() {
    const modal = document.getElementById('ebook-modal');
    if (!modal) return;
    modal.classList.add('hidden');
    modal.classList.remove('flex');
};

function renderFloatingQuickActions() {
    if (window.location.pathname.includes('/admin')) return;
    if (document.getElementById('floating-quick-actions')) return;

    const html = `
        <div id="floating-quick-actions" class="fixed bottom-5 right-5 z-40 flex flex-col gap-2.5">
            <a href="https://zalo.me/0869858268" target="_blank" rel="noopener" data-social-zalo onclick="if(window.miwakoDB) window.miwakoDB.trackCTAClick('Floating Zalo Miwako Official')" class="flex items-center gap-2 bg-white text-[#253D49] border border-[#253D49]/15 px-4 py-2.5 rounded-[14px] shadow-md hover:-translate-y-0.5 transition-all text-[13px] font-bold">
                <span class="w-2 h-2 rounded-full bg-[#83C3E8]"></span>
                <span>Zalo Tư Vấn</span>
            </a>
            <a href="tel:0869858268" data-social-phone-href onclick="if(window.miwakoDB) window.miwakoDB.trackCTAClick('Floating Hotline 0869.858.268')" class="flex items-center gap-2 bg-[#253D49] text-white px-4 py-2.5 rounded-[14px] shadow-md hover:-translate-y-0.5 transition-all text-[13px] font-bold">
                <svg class="w-3.5 h-3.5 text-[#FDC671]" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                <span>0869.858.268</span>
            </a>
        </div>
    `;
    document.body.insertAdjacentHTML('beforeend', html);
}

function initMobileMenu() {
    const btn = document.getElementById('mobile-menu-btn');
    const menu = document.getElementById('mobile-menu');
    const openIcon = document.getElementById('menu-icon-open');
    const closeIcon = document.getElementById('menu-icon-close');

    if (btn && menu) {
        btn.addEventListener('click', () => {
            const isHidden = menu.classList.contains('hidden');
            if (isHidden) {
                menu.classList.remove('hidden');
                openIcon.classList.add('hidden');
                closeIcon.classList.remove('hidden');
            } else {
                menu.classList.add('hidden');
                openIcon.classList.remove('hidden');
                closeIcon.classList.add('hidden');
            }
        });
    }
}

function highlightActiveNav() {
    const path = window.location.pathname;
    let activeKey = 'home';
    if (path.includes('miwako-a-plus')) activeKey = 'miwako-a-plus';
    else if (path.includes('miwako')) activeKey = 'miwako';
    else if (path.includes('cau-chuyen')) activeKey = 'cau-chuyen';
    else if (path.includes('dinh-duong')) activeKey = 'dinh-duong';
    else if (path.includes('dat-lich')) activeKey = 'dat-lich';

    document.querySelectorAll('.nav-link').forEach(link => {
        if (link.getAttribute('data-nav') === activeKey) {
            link.classList.add('text-[#253D49]', 'font-extrabold', 'border-b-2', 'border-[#83C3E8]');
            link.classList.remove('text-[#253D49]/80');
        }
    });
}

function syncSocialSettings() {
    if (!window.miwakoDB) return;
    const settings = window.miwakoDB.getSettings();
    const social = settings.social || {};

    if (social.phone) {
        document.querySelectorAll('[data-social-phone]').forEach(el => {
            el.textContent = social.phone;
            if (el.tagName === 'A') el.href = 'tel:' + social.phone.replace(/\./g, '');
        });
        document.querySelectorAll('[data-social-phone-href]').forEach(el => {
            el.href = 'tel:' + social.phone.replace(/\./g, '');
        });
    }
    if (social.zalo) {
        document.querySelectorAll('[data-social-zalo]').forEach(el => {
            el.href = social.zalo;
        });
    }
    if (social.email) {
        document.querySelectorAll('[data-social-email]').forEach(el => {
            el.textContent = social.email;
            if (el.tagName === 'A') el.href = 'mailto:' + social.email;
        });
    }
    if (social.address) {
        document.querySelectorAll('[data-social-address]').forEach(el => {
            el.textContent = social.address;
        });
    }
}

function injectTrackingCodes() {
    if (!window.miwakoDB) return;
    const settings = window.miwakoDB.getSettings();
    const tracking = settings.tracking || {};
    if (tracking.customHeadScript) {
        const container = document.createElement('div');
        container.innerHTML = tracking.customHeadScript;
        Array.from(container.children).forEach(node => document.head.appendChild(node));
    }
}
