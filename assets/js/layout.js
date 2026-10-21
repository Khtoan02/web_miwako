/**
 * Unified Layout Engine (Header, Footer, Lead Modal, Maintenance Gate, Tracking)
 * Brand: Miwako & Miwako A+ Vietnam (NP FOOD)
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
        // Check if path has subdirectory depth
        const segments = path.split('/').filter(Boolean);
        // If served from root domain (e.g. /miwako/ or /miwako/index.html)
        if (segments.length >= 1 && (path.endsWith('/') || path.endsWith('.html'))) {
            // Determine if we are inside a subfolder
            const subDirs = ['miwako', 'miwako-a-plus', 'cau-chuyen-thuong-hieu', 'dinh-duong', 'dat-lich', 'home'];
            if (subDirs.some(dir => segments.includes(dir))) {
                // Only use '..' if the URL actually has a slash after the subdir or ends with index.html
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
    } catch (e) {
        // Fallback to LocalStorage config
    }

    const pageConfig = window.miwakoDB.getPageConfigByPathname(window.location.pathname);
    if (!pageConfig || pageConfig.status === 'active') return;

    const isMaintenance = pageConfig.status === 'maintenance';
    const title = isMaintenance ? 'Trang Đang Bảo Trì & Nâng Cấp' : 'Trang Tạm Thời Đóng';
    const badgeText = isMaintenance ? 'BẢO TRÌ HỆ THỐNG' : 'TẠM NGƯNG TRUY CẬP';

    document.body.innerHTML = `
        <div class="min-h-screen bg-[#0D3B2E] flex flex-col items-center justify-center p-6 text-center relative overflow-hidden">
            <div class="max-w-lg w-full bg-white rounded-[2rem] p-8 sm:p-12 shadow-2xl relative z-10">
                <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full text-xs font-bold uppercase tracking-widest bg-amber-100 text-amber-800 mb-6">
                    ${badgeText}
                </span>
                <h1 class="font-dom text-3xl sm:text-4xl text-[#0D3B2E] mb-4">${title}</h1>
                <p class="text-stone-600 text-base leading-relaxed mb-8">${pageConfig.message || 'Trang đang được cập nhật nội dung mới.'}</p>
                <div class="flex flex-col sm:flex-row gap-3 justify-center">
                    <a href="/" class="px-6 py-3.5 rounded-full bg-[#0D3B2E] text-white font-bold text-sm hover:bg-[#145744] transition-all">
                        Về Trang Chủ Miwako
                    </a>
                    <a href="tel:0869858268" class="px-6 py-3.5 rounded-full border border-stone-300 text-stone-700 font-bold text-sm hover:bg-stone-50 transition-all">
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
        <header id="navbar" class="fixed top-0 left-0 right-0 z-50 transition-all duration-300 px-3 sm:px-6 lg:px-10 pt-3 sm:pt-4">
            <div class="max-w-7xl mx-auto bg-[#0D3B2E]/95 backdrop-blur-xl border border-white/15 rounded-full px-4 sm:px-7 py-2.5 sm:py-3 shadow-[0_14px_38px_-10px_rgba(13,59,46,0.45)] flex items-center justify-between">
                
                <!-- Brand Lockup -->
                <a href="${base === '.' ? '/' : '../'}" class="flex items-center gap-3 group focus:outline-none" aria-label="Trang chủ Miwako Việt Nam">
                    <div class="flex items-center gap-2">
                        <span class="font-dom text-2xl sm:text-3xl tracking-wider leading-none select-none drop-shadow-sm">
                            <span style="color: #FFFFFF;">MI</span><span style="color: #C5E1C6;">WA</span><span style="color: #E8E286;">KO</span>
                        </span>
                        <span class="hidden xl:inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-widest bg-white/10 text-[#E8E286] border border-white/15">
                            Malaysia Organic
                        </span>
                    </div>
                </a>

                <!-- Desktop Navigation -->
                <nav class="hidden lg:flex items-center gap-1 xl:gap-2" aria-label="Menu chính">
                    <a href="${base === '.' ? '/' : '../'}" data-nav="home" class="nav-link px-3.5 py-2 rounded-full text-sm font-semibold text-white/85 hover:text-white hover:bg-white/10 transition-all">
                        Trang Chủ
                    </a>
                    <a href="${base}/miwako/" data-nav="miwako" class="nav-link px-3.5 py-2 rounded-full text-sm font-semibold text-white/85 hover:text-white hover:bg-white/10 transition-all flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#C5E1C6]"></span>
                        Miwako
                    </a>
                    <a href="${base}/miwako-a-plus/" data-nav="miwako-a-plus" class="nav-link px-3.5 py-2 rounded-full text-sm font-semibold text-white/85 hover:text-white hover:bg-white/10 transition-all flex items-center gap-1.5">
                        <span class="w-2 h-2 rounded-full bg-[#E8E286]"></span>
                        Miwako A+
                        <span class="px-1.5 py-0.5 text-[10px] font-extrabold rounded bg-[#E8E286] text-[#0D3B2E] leading-none">A+</span>
                    </a>
                    <a href="${base}/cau-chuyen-thuong-hieu/" data-nav="cau-chuyen" class="nav-link px-3.5 py-2 rounded-full text-sm font-semibold text-white/85 hover:text-white hover:bg-white/10 transition-all">
                        Câu Chuyện Thương Hiệu
                    </a>
                    <a href="${base}/dinh-duong/" data-nav="dinh-duong" class="nav-link px-3.5 py-2 rounded-full text-sm font-semibold text-white/85 hover:text-white hover:bg-white/10 transition-all">
                        Dinh Dưỡng Hữu Cơ
                    </a>
                </nav>

                <!-- Desktop Actions -->
                <div class="hidden lg:flex items-center gap-2.5">
                    <button type="button" onclick="openLeadModal('Hồ Sơ Tự Công Bố & Cẩm Nang Miwako')" class="px-4 py-2 rounded-full text-xs font-bold text-[#E8E286] border border-[#E8E286]/40 hover:bg-[#E8E286]/15 transition-all flex items-center gap-1.5">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        Hồ Sơ Công Bố
                    </button>
                    <a href="${base}/dat-lich/" data-nav="dat-lich" onclick="if(window.miwakoDB) window.miwakoDB.trackCTAClick('Header - Tư Vấn & Đặt Hàng')" class="px-5 py-2.5 rounded-full text-xs sm:text-sm font-bold bg-[#E8E286] text-[#0D3B2E] hover:bg-[#f3ee9c] transition-all shadow-md flex items-center gap-1.5">
                        <span>Tư Vấn & Đặt Hàng</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M17 8l4 4m0 0l-4 4m4-4H3"/></svg>
                    </a>
                </div>

                <!-- Mobile Menu Trigger -->
                <div class="flex items-center gap-2 lg:hidden">
                    <a href="${base}/dat-lich/" class="px-3.5 py-1.5 rounded-full text-xs font-bold bg-[#E8E286] text-[#0D3B2E]">
                        Tư vấn
                    </a>
                    <button id="mobile-menu-btn" type="button" class="w-10 h-10 rounded-full bg-white/10 text-white flex items-center justify-center focus:outline-none" aria-label="Mở menu">
                        <svg id="menu-icon-open" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"/></svg>
                        <svg id="menu-icon-close" class="w-5 h-5 hidden" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M6 18L18 6M6 6l12 12"/></svg>
                    </button>
                </div>
            </div>

            <!-- Mobile Drawer -->
            <div id="mobile-menu" class="hidden lg:hidden mt-2 max-w-7xl mx-auto bg-[#0D3B2E] border border-white/15 rounded-3xl p-5 shadow-2xl text-white">
                <div class="grid grid-cols-2 gap-3 mb-4">
                    <a href="${base}/miwako/" class="bg-white/10 hover:bg-white/15 rounded-2xl p-3 flex items-center gap-3 border border-white/10">
                        <img src="${base}/assets/images/products/miwako.webp" alt="Miwako" fetchpriority="low" class="w-12 h-12 object-contain shrink-0">
                        <div>
                            <div class="font-dom text-base text-[#C5E1C6]">MIWAKO</div>
                            <div class="text-[11px] text-white/75">Vani Hữu Cơ • 1+ tuổi</div>
                        </div>
                    </a>
                    <a href="${base}/miwako-a-plus/" class="bg-white/10 hover:bg-white/15 rounded-2xl p-3 flex items-center gap-3 border border-[#E8E286]/30">
                        <img src="${base}/assets/images/products/miwako-a-plus-hero.webp" alt="Miwako A+" fetchpriority="low" class="w-12 h-12 object-contain shrink-0">
                        <div>
                            <div class="font-dom text-base text-[#E8E286]">MIWAKO A+</div>
                            <div class="text-[11px] text-white/75">36 Vi chất • Chuyên biệt</div>
                        </div>
                    </a>
                </div>
                <div class="flex flex-col space-y-1 border-t border-white/10 pt-3">
                    <a href="${base === '.' ? '/' : '../'}" class="px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10">Trang Chủ Thương Hiệu</a>
                    <a href="${base}/miwako/" class="px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10">Sản Phẩm Miwako (Vani Tự Nhiên)</a>
                    <a href="${base}/miwako-a-plus/" class="px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10">Sản Phẩm Miwako A+ (Công Thức 36 Vi Chất)</a>
                    <a href="${base}/cau-chuyen-thuong-hieu/" class="px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10">Câu Chuyện Thương Hiệu Dale & Cecil</a>
                    <a href="${base}/dinh-duong/" class="px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10">Cẩm Nang Dinh Dưỡng Hữu Cơ</a>
                    <a href="${base}/dat-lich/" class="px-4 py-2.5 rounded-xl text-sm font-semibold hover:bg-white/10 text-[#E8E286]">Đăng Ký Tư Vấn & Đặt Hàng</a>
                </div>
                <div class="mt-4 pt-3 border-t border-white/10 flex flex-col sm:flex-row gap-2.5">
                    <button type="button" onclick="openLeadModal('Hồ Sơ Tự Công Bố & Cẩm Nang Miwako')" class="w-full py-3 rounded-xl text-xs font-bold bg-white/10 text-[#E8E286] border border-[#E8E286]/30">
                        Tải Hồ Sơ Tự Công Bố (PDF)
                    </button>
                    <a href="tel:0869858268" class="w-full py-3 rounded-xl text-xs font-bold bg-[#E8E286] text-[#0D3B2E] text-center">
                        Gọi Hotline: 0869.858.268
                    </a>
                </div>
            </div>
        </header>
    `;
}

function renderFooter() {
    const footerPlaceholder = document.getElementById('global-footer');
    if (!footerPlaceholder) return;
    const base = getBasePath();

    footerPlaceholder.innerHTML = `
        <footer class="bg-[#08271E] text-white pt-16 pb-12 border-t border-white/10 relative overflow-hidden">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
                
                <!-- Top Partner Banner -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 pb-12 border-b border-white/10 items-start">
                    
                    <!-- Col 1: Brand Lockup & Story -->
                    <div class="lg:col-span-5 space-y-4">
                        <div class="flex items-center gap-3">
                            <span class="font-dom text-3xl sm:text-4xl tracking-wider">
                                <span style="color: #FFFFFF;">MI</span><span style="color: #C5E1C6;">WA</span><span style="color: #E8E286;">KO</span>
                            </span>
                            <span class="px-3 py-1 rounded-full text-xs font-bold bg-white/10 text-[#C5E1C6] border border-white/15">
                                Dale & Cecil • Since 2012
                            </span>
                        </div>
                        <p class="text-white/80 text-sm leading-relaxed max-w-md">
                            Giải pháp dinh dưỡng thực vật hữu cơ từ hạt Quinoa, hạt Kê và Gạo lứt nảy mầm. Không Đạm Sữa Bò (Casein), Không Lactose, Không Đậu Nành, Không Gluten — êm dịu cho hệ tiêu hóa và sự phát triển toàn diện của trẻ.
                        </p>
                        <div class="flex flex-wrap items-center gap-4 pt-2">
                            <div class="bg-white rounded-xl px-3 py-2 flex items-center justify-center h-11">
                                <img src="${base}/assets/images/logos/logo-dalececil.svg" alt="Dale & Cecil" loading="lazy" class="h-7 w-auto object-contain">
                            </div>
                            <div class="bg-white rounded-xl px-3 py-2 flex items-center justify-center h-11">
                                <img src="${base}/assets/images/logos/logo-omega.webp" alt="Omega Health Products" loading="lazy" class="h-7 w-auto object-contain">
                            </div>
                            <div class="bg-white rounded-xl px-3 py-2 flex items-center justify-center h-11">
                                <img src="${base}/assets/images/logos/logo-npfood.webp" alt="NP FOOD Việt Nam" loading="lazy" class="h-7 w-auto object-contain">
                            </div>
                        </div>
                    </div>

                    <!-- Col 2: Dòng Sản Phẩm & Hồ Sơ Pháp Lý -->
                    <div class="lg:col-span-3 space-y-3">
                        <h3 class="text-xs font-bold uppercase tracking-widest text-[#E8E286]">Sản Phẩm & Hồ Sơ Công Bố</h3>
                        <ul class="space-y-2.5 text-sm text-white/80">
                            <li><a href="${base}/miwako/" class="hover:text-[#E8E286] transition-colors">Thực phẩm bổ sung Miwako (Vani)</a></li>
                            <li><a href="${base}/miwako-a-plus/" class="hover:text-[#E8E286] transition-colors">Thực phẩm bổ sung Miwako A+</a></li>
                            <li><a href="${base}/cau-chuyen-thuong-hieu/" class="hover:text-[#E8E286] transition-colors">Nhà máy Omega & Dale & Cecil</a></li>
                            <li><a href="${base}/dinh-duong/" class="hover:text-[#E8E286] transition-colors">Chế độ ăn GFCF & Dị ứng đạm sữa bò</a></li>
                            <li>
                                <a href="https://drive.google.com/file/d/1uQc18biNd6Yfw6cq32k9QAtRF247rU5k/view" target="_blank" rel="noopener" class="text-[#C5E1C6] hover:underline flex items-center gap-1.5">
                                    <span>📄 Bản Tự Công Bố Miwako (PDF)</span>
                                </a>
                            </li>
                            <li>
                                <a href="https://drive.google.com/file/d/1IiShj06_KwHANPHp41j4aC8J0YSSTDN3/view" target="_blank" rel="noopener" class="text-[#E8E286] hover:underline flex items-center gap-1.5">
                                    <span>📄 Bản Tự Công Bố Miwako A+ (PDF)</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <!-- Col 3: Đơn Vị Nhập Khẩu & Phân Phối Độc Quyền -->
                    <div class="lg:col-span-4 space-y-3">
                        <h3 class="text-xs font-bold uppercase tracking-widest text-[#E8E286]">Đơn Vị Nhập Khẩu & Phân Phối Chính Hãng</h3>
                        <div class="bg-white/5 border border-white/10 rounded-2xl p-4 space-y-2 text-xs sm:text-sm text-white/85">
                            <p class="font-bold text-white">CÔNG TY TNHH THỰC PHẨM NP (NP FOOD)</p>
                            <p>Mã số doanh nghiệp: <span class="font-semibold text-[#E8E286]">0109082378</span></p>
                            <p>Địa chỉ: <span data-social-address>489 Hoàng Quốc Việt, Cầu Giấy, Hà Nội</span></p>
                            <p>Hotline tư vấn: <a href="tel:0869858268" data-social-phone class="font-bold text-[#E8E286] hover:underline">0869.858.268</a></p>
                            <p>Email: <a href="mailto:npnutri1908@gmail.com" data-social-email class="hover:underline">npnutri1908@gmail.com</a></p>
                        </div>
                    </div>
                </div>

                <!-- Mandatory Food Safety & Medical Disclaimer -->
                <div class="mt-8 bg-white/5 border border-white/10 rounded-2xl p-4 sm:p-5 text-xs text-white/75 leading-relaxed">
                    <p class="font-bold text-[#E8E286] uppercase tracking-wider mb-1">Khuyến cáo & Lưu ý Pháp lý:</p>
                    <p>
                        Sản phẩm <strong>Miwako</strong> và <strong>Miwako A+</strong> là thực phẩm bổ sung dinh dưỡng từ thực vật hữu cơ nhập khẩu nguyên lon từ Malaysia, <strong>không phải là thuốc và không có tác dụng thay thế thuốc chữa bệnh</strong>. Sữa mẹ là thức ăn tốt nhất cho sức khỏe và sự phát triển toàn diện của trẻ nhỏ. Mọi thông tin dinh dưỡng trên website mang tính chất tham khảo khoa học, không thay thế chẩn đoán hay chỉ định y khoa cá nhân.
                    </p>
                </div>

                <!-- Bottom Copyright & Admin Link -->
                <div class="mt-8 pt-6 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-white/60">
                    <p>© 2026 Bản quyền thuộc Công ty TNHH Thực Phẩm NP (NP FOOD) - Đại diện phân phối Miwako & Miwako A+ tại Việt Nam.</p>
                    <div class="flex items-center gap-5">
                        <a href="${base}/dat-lich/" class="hover:text-white transition-colors">Đăng ký Đại lý</a>
                        <a href="${base}/admin/" class="hover:text-[#E8E286] transition-colors flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/></svg>
                            Quản trị hệ thống (Admin)
                        </a>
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
        <div id="ebook-modal" class="fixed inset-0 z-[9999] hidden items-center justify-center p-4 bg-black/75 backdrop-blur-sm">
            <div class="bg-white rounded-[2rem] max-w-lg w-full p-6 sm:p-8 shadow-2xl relative border border-stone-200 animate-fade-in">
                <button type="button" onclick="closeLeadModal()" class="absolute top-4 right-4 w-9 h-9 rounded-full bg-stone-100 hover:bg-stone-200 text-stone-700 flex items-center justify-center font-bold" aria-label="Đóng">
                    ✕
                </button>
                <div class="flex items-center gap-3 mb-4">
                    <img src="${base}/assets/images/products/miwako-group.webp" alt="Miwako & Miwako A+" fetchpriority="low" class="w-16 h-16 object-contain rounded-xl bg-[#F4F7F4] p-1.5 border border-stone-200">
                    <div>
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[10px] font-bold uppercase tracking-wider bg-[#0D3B2E] text-[#E8E286]">
                            Tài Liệu Chính Thức NP FOOD
                        </span>
                        <h3 id="lead-modal-title" class="font-dom text-xl sm:text-2xl text-[#0D3B2E] mt-1">
                            Hồ Sơ Tự Công Bố & Cẩm Nang Miwako
                        </h3>
                    </div>
                </div>
                <p class="text-stone-600 text-sm leading-relaxed mb-5">
                    Nhập số điện thoại Zalo hoặc Email để tải ngay <strong>Bản Tự Công Bố Sản Phẩm (PDF)</strong>, bảng phân tích <strong>36 chỉ tiêu dinh dưỡng Miwako A+</strong> và hướng dẫn pha chuẩn từ chuyên gia NP FOOD.
                </p>
                <form id="global-lead-form" class="space-y-3.5">
                    <input type="hidden" id="lead-doc-name" value="Hồ Sơ Tự Công Bố & Cẩm Nang Miwako">
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-1">Họ tên Phụ huynh / Đối tác *</label>
                        <input type="text" id="lead-name" required placeholder="VD: Chị Minh Anh" class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#0D3B2E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-1">Số điện thoại Zalo hoặc Email *</label>
                        <input type="text" id="lead-contact" required placeholder="VD: 0912 xxx xxx" class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#0D3B2E]">
                    </div>
                    <div>
                        <label class="block text-xs font-bold uppercase tracking-wider text-stone-700 mb-1">Tài liệu muốn xem ngay</label>
                        <select id="lead-doc-select" class="w-full px-4 py-3 rounded-xl border border-stone-300 text-sm focus:outline-none focus:border-[#0D3B2E] bg-white">
                            <option value="miwako-a-plus">Bản Tự Công Bố Miwako A+ (Lon 700g - 36 Chỉ tiêu)</option>
                            <option value="miwako">Bản Tự Công Bố Miwako Vani (Lon 700g & Hộp 400g)</option>
                            <option value="both">Trọn bộ Hồ Sơ Công Bố Miwako & Miwako A+</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full py-3.5 rounded-xl bg-[#0D3B2E] hover:bg-[#145744] text-[#E8E286] font-bold text-sm transition-all shadow-lg">
                        Mở Xem Hồ Sơ PDF Ngay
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
                ? 'Hồ Sơ Tự Công Bố Miwako (Vani)'
                : selected === 'miwako-a-plus'
                    ? 'Hồ Sơ Tự Công Bố Miwako A+ (36 Vi Chất)'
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
                window.showToast('Đã lưu thông tin! Đang mở Hồ sơ Tự Công Bố PDF...');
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
        <div id="floating-quick-actions" class="fixed bottom-5 right-4 sm:right-6 z-40 flex flex-col gap-2.5">
            <a href="https://zalo.me/0869858268" target="_blank" rel="noopener" data-social-zalo onclick="if(window.miwakoDB) window.miwakoDB.trackCTAClick('Floating Zalo NP FOOD')" class="group flex items-center gap-2 bg-[#0068FF] text-white px-4 py-2.5 rounded-full shadow-xl hover:scale-105 transition-all text-xs font-bold">
                <span class="w-2 h-2 rounded-full bg-emerald-300 animate-ping"></span>
                <span>Zalo NP FOOD</span>
            </a>
            <a href="tel:0869858268" data-social-phone-href onclick="if(window.miwakoDB) window.miwakoDB.trackCTAClick('Floating Hotline 0869.858.268')" class="flex items-center gap-2 bg-[#0D3B2E] text-[#E8E286] border border-[#E8E286]/40 px-4 py-2.5 rounded-full shadow-xl hover:scale-105 transition-all text-xs font-bold">
                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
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
            link.classList.add('bg-white/15', 'text-[#E8E286]', 'font-bold');
            link.classList.remove('text-white/85');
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
