/**
 * MIWAKO & MIWAKO A+ VIETNAM — SHARED HEADER & FOOTER LAYOUT
 * Signature Architecture:
 * - Left: List Menu & Rich Mega Menu (Products + Brand Knowledge Hub)
 * - Center: Official 3-Color MIWAKO Brand Logo (Enlarged & High-Contrast)
 * - Right: Visual Social Channel Icons (Facebook, Zalo, Email) + Online Consultation CTA
 * - SEO Sitelinks Ready: Uses canonical clean URLs & Schema.org SiteNavigationElement
 */

(function () {
  function getRootPrefix() {
    if (window.MIWAKO_WP_CONFIG && window.MIWAKO_WP_CONFIG.themeUrl) {
      return window.MIWAKO_WP_CONFIG.themeUrl.replace(/\/+$/, '') + '/';
    }
    const path = window.location.pathname;
    const subdirPattern = /\/(home|miwako|miwako-a-plus|cau-chuyen-thuong-hieu|chung-nhan|thuat-ngu|dinh-duong|dat-lich|danh-gia)(\/|$)/;
    if (subdirPattern.test(path)) {
      return '../';
    }
    return './';
  }

  function getPageUrl(slug) {
    if (window.MIWAKO_WP_CONFIG && window.MIWAKO_WP_CONFIG.homeUrl) {
      const base = window.MIWAKO_WP_CONFIG.homeUrl.replace(/\/+$/, '') + '/';
      if (!slug || slug === '/') return base;
      return base + slug.replace(/^\/+|\/+$/g, '') + '/';
    }
    const isLocalHost =
      window.location.hostname === 'localhost' ||
      window.location.hostname === '127.0.0.1';
    const prefix = getRootPrefix();
    if (!slug || slug === '/') {
      return isLocalHost ? `${prefix}index.html` : '/';
    }
    const clean = slug.replace(/^\/+|\/+$/g, '');
    return isLocalHost ? `${prefix}${clean}/index.html` : `/${clean}`;
  }

  function renderHeader() {
    const headerPlaceholder = document.getElementById('site-header-mount');
    if (!headerPlaceholder) return;

    const prefix = getRootPrefix();
    const path = window.location.pathname;

    const isHome =
      path === '/' ||
      (path.endsWith('/index.html') &&
        !path.includes('/miwako') &&
        !path.includes('/cau-chuyen') &&
        !path.includes('/chung-nhan') &&
        !path.includes('/thuat-ngu') &&
        !path.includes('/dinh-duong') &&
        !path.includes('/dat-lich') &&
        !path.includes('/danh-gia')) ||
      /\/home(\/|$)/.test(path);
    const isMiwako = /\/miwako(\/|$)/.test(path) && !path.includes('/miwako-a-plus');
    const isMiwakoAPlus = /\/miwako-a-plus(\/|$)/.test(path);
    const isProductGroup = isMiwako || isMiwakoAPlus;

    const isStory = /\/cau-chuyen-thuong-hieu(\/|$)/.test(path);
    const isCert = /\/chung-nhan(\/|$)/.test(path);
    const isGlossary = /\/thuat-ngu(\/|$)/.test(path);
    const isFeedback = /\/danh-gia(\/|$)/.test(path);
    const isKnowledgeGroup = isCert || isGlossary || isFeedback;

    const isNutrition = /\/dinh-duong(\/|$)/.test(path);
    const isContact = /\/dat-lich(\/|$)/.test(path);

    if (!headerPlaceholder.querySelector('.site-header')) {
      headerPlaceholder.innerHTML = `
      <header class="site-header" id="site-header" role="banner">
        <div class="site-header__shell">
          <div class="site-header__inner">
            <!-- 1. LEFT ZONE: Mobile Hamburger + Desktop List Menu & Mega Menu -->
            <div class="site-header__left">
              <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Mở menu điều hướng" aria-expanded="false">
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
              </button>

              <nav class="site-nav" id="site-nav" aria-label="Chuyên mục chính" itemscope itemtype="https://schema.org/SiteNavigationElement">
                <!-- Mega Menu Trigger: Sản phẩm & Hệ sinh thái -->
                <div class="nav-dropdown" data-nav-dropdown>
                  <button type="button" class="site-nav__link site-nav__trigger site-nav__trigger--mega ${isProductGroup ? 'is-active' : ''}" aria-expanded="false" data-nav-trigger>
                    <svg class="nav-grid-icon" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                      <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                      <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                      <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                    </svg>
                    <span>Sản phẩm</span>
                    <svg class="nav-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                  </button>

                  <!-- Left-Anchored Signature Mega Menu -->
                  <div class="nav-dropdown__panel nav-dropdown__panel--mega" data-nav-panel>
                    <div class="mega-menu__layout">
                      <!-- Column 1: Visual Product Studio Cards -->
                      <div class="mega-menu__products">
                        <div class="mega-menu__heading">BỘ ĐÔI DINH DƯỠNG HẠT MẦM HỮU CƠ</div>
                        <div class="nav-product-grid">
                          <a href="${getPageUrl('miwako')}" itemprop="url" class="nav-product-card nav-product-card--sky ${isMiwako ? 'is-current' : ''}">
                            <div class="nav-product-card__thumb">
                              <img src="${prefix}assets/images/products/miwako.webp" alt="Dinh dưỡng hữu cơ Miwako" width="92" height="96" loading="lazy">
                            </div>
                            <div class="nav-product-card__info">
                              <span class="nav-product-card__badge">TỪ 12 THÁNG &amp; GIA ĐÌNH</span>
                              <strong itemprop="name">Dinh dưỡng hữu cơ Miwako</strong>
                              <p>Dinh dưỡng hạt mầm hữu cơ thanh mát mỗi ngày</p>
                            </div>
                          </a>

                          <a href="${getPageUrl('miwako-a-plus')}" itemprop="url" class="nav-product-card nav-product-card--sunny ${isMiwakoAPlus ? 'is-current' : ''}">
                            <div class="nav-product-card__thumb">
                              <img src="${prefix}assets/images/products/miwako-a-plus.webp" alt="Dinh dưỡng công thức hữu cơ Miwako A+" width="92" height="96" loading="lazy">
                            </div>
                            <div class="nav-product-card__info">
                              <span class="nav-product-card__badge nav-product-card__badge--sunny">CHUYÊN BIỆT 1 – 6 TUỔI</span>
                              <strong itemprop="name">Dinh dưỡng công thức hữu cơ Miwako A+</strong>
                              <p>Tăng cường 22 vitamin, khoáng chất &amp; Choline</p>
                            </div>
                          </a>
                        </div>
                      </div>

                      <!-- Column 2: Quick Ecosystem & Knowledge Directory -->
                      <div class="mega-menu__directory">
                        <div class="mega-menu__heading">CHUYÊN MỤC THƯƠNG HIỆU</div>
                        <div class="mega-menu__links">
                          <a href="${getPageUrl('cau-chuyen-thuong-hieu')}" itemprop="url" class="nav-menu-item ${isStory ? 'is-current' : ''}">
                            <span class="nav-menu-item__dot nav-menu-item__dot--green"></span>
                            <div>
                              <strong itemprop="name">Câu chuyện sản phẩm &amp; Hạt hữu cơ</strong>
                              <p>Diêm mạch, hạt kê &amp; gạo lứt nảy mầm GABA</p>
                            </div>
                          </a>
                          <a href="${getPageUrl('chung-nhan')}" itemprop="url" class="nav-menu-item ${isCert ? 'is-current' : ''}">
                            <span class="nav-menu-item__dot nav-menu-item__dot--sky"></span>
                            <div>
                              <strong itemprop="name">Chứng nhận Quốc tế &amp; Giải thưởng</strong>
                              <p>USDA Organic, GMP &amp; chuẩn 6 không</p>
                            </div>
                          </a>
                          <a href="${getPageUrl('thuat-ngu')}" itemprop="url" class="nav-menu-item ${isGlossary ? 'is-current' : ''}">
                            <span class="nav-menu-item__dot nav-menu-item__dot--sunny"></span>
                            <div>
                              <strong itemprop="name">Từ điển thuật ngữ dinh dưỡng</strong>
                              <p>Giải mã GABA, Choline, FOS, CMPA, Lactose</p>
                            </div>
                          </a>
                          <a href="${getPageUrl('danh-gia')}" itemprop="url" class="nav-menu-item ${isFeedback ? 'is-current' : ''}">
                            <span class="nav-menu-item__dot nav-menu-item__dot--sunny"></span>
                            <div>
                              <strong itemprop="name">Đánh giá &amp; Feedback khách hàng</strong>
                              <p>Đánh giá sản phẩm, dịch vụ mua hàng &amp; gửi ảnh/tệp</p>
                            </div>
                          </a>
                          <a href="${getPageUrl('dat-lich')}" itemprop="url" class="nav-menu-item ${isContact ? 'is-current' : ''}">
                            <span class="nav-menu-item__dot nav-menu-item__dot--green"></span>
                            <div>
                              <strong itemprop="name">Liên hệ &amp; Thông tin công bố</strong>
                              <p>SĐT: 0869 858 268 • Email, Fanpage &amp; bản công bố</p>
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Direct List Links -->
                <a href="${getPageUrl('cau-chuyen-thuong-hieu')}" itemprop="url" class="site-nav__link ${isStory ? 'is-active' : ''}"><span itemprop="name">Câu chuyện sản phẩm</span></a>

                <!-- Dropdown 2: Chứng nhận & Thuật ngữ -->
                <div class="nav-dropdown" data-nav-dropdown>
                  <button type="button" class="site-nav__link site-nav__trigger ${isKnowledgeGroup ? 'is-active' : ''}" aria-expanded="false" data-nav-trigger>
                    <span>Chứng nhận</span>
                    <svg class="nav-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                  </button>
                  <div class="nav-dropdown__panel nav-dropdown__panel--links" data-nav-panel>
                    <a href="${getPageUrl('chung-nhan')}" class="nav-menu-item ${isCert ? 'is-current' : ''}">
                      <span class="nav-menu-item__dot nav-menu-item__dot--green"></span>
                      <div>
                        <strong>Chứng nhận &amp; 6 biểu tượng</strong>
                        <p>USDA Organic, GMP &amp; chuẩn 6 không</p>
                      </div>
                    </a>
                    <a href="${getPageUrl('thuat-ngu')}" class="nav-menu-item ${isGlossary ? 'is-current' : ''}">
                      <span class="nav-menu-item__dot nav-menu-item__dot--sky"></span>
                      <div>
                        <strong>Từ điển thuật ngữ</strong>
                        <p>Giải mã GABA, Choline, FOS, Lactose</p>
                      </div>
                    </a>
                    <a href="${getPageUrl('danh-gia')}" class="nav-menu-item ${isFeedback ? 'is-current' : ''}">
                      <span class="nav-menu-item__dot nav-menu-item__dot--sunny"></span>
                      <div>
                        <strong>Đánh giá &amp; Feedback khách hàng</strong>
                        <p>Đánh giá sản phẩm, mua hàng &amp; gửi phản hồi</p>
                      </div>
                    </a>
                    <a href="${getPageUrl('dat-lich')}" class="nav-menu-item ${isContact ? 'is-current' : ''}">
                      <span class="nav-menu-item__dot nav-menu-item__dot--green"></span>
                      <div>
                        <strong>Liên hệ &amp; Thông tin công bố</strong>
                        <p>SĐT: 0869 858 268 • Email, Fanpage &amp; bản công bố</p>
                      </div>
                    </a>
                  </div>
                </div>

                <a href="${getPageUrl('dinh-duong')}" itemprop="url" class="site-nav__link ${isNutrition ? 'is-active' : ''}"><span itemprop="name">Dinh dưỡng</span></a>
              </nav>
            </div>

            <!-- 2. CENTER ZONE: Official 3-Color MIWAKO Brand Logo -->
            <div class="site-header__center">
              <a href="${getPageUrl('/')}" class="site-logo ${isHome ? 'is-home' : ''}" aria-label="Trang chủ Miwako Việt Nam">
                <img src="${prefix}assets/images/logos/logo-miwako-pastel.webp?v=20261022v10" alt="MIWAKO Việt Nam" width="192" height="54" fetchpriority="high" decoding="async">
              </a>
            </div>

            <!-- 3. RIGHT ZONE: Visual Social Channel Icons + Contact & Consultation Pill -->
            <div class="site-header__actions">
              <div class="header-socials" aria-label="Kênh kết nối mạng xã hội Miwako">
                <a href="https://www.facebook.com/miwakovietnam.official/" target="_blank" rel="noopener" class="header-social-link" aria-label="Facebook Miwako Việt Nam" title="Facebook Miwako Việt Nam">
                  <img src="${prefix}assets/images/icons/social-facebook.webp?v=20261022v10" alt="Facebook Miwako Việt Nam" width="30" height="30" decoding="async">
                </a>
                <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="header-social-link" aria-label="Cộng đồng Zalo tư vấn dinh dưỡng" title="Zalo Miwako Việt Nam">
                  <img src="${prefix}assets/images/icons/social-zalo.webp?v=20261022v10" alt="Zalo Miwako Việt Nam" width="30" height="30" decoding="async">
                </a>
                <a href="mailto:Cskh.miwako@gmail.com" class="header-social-link" aria-label="Gửi email cho Miwako Việt Nam" title="Email: Cskh.miwako@gmail.com">
                  <img src="${prefix}assets/images/icons/social-email.webp?v=20261022v10" alt="Email Miwako Việt Nam" width="30" height="30" decoding="async">
                </a>
              </div>

              <a href="${getPageUrl('dat-lich')}" class="header-cta-pill">
                <span>Liên hệ tư vấn</span>
                <span class="header-cta-pill__icon" aria-hidden="true">
                  <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                    <line x1="7" y1="17" x2="17" y2="7"></line>
                    <polyline points="7 7 17 7 17 17"></polyline>
                  </svg>
                </span>
              </a>
            </div>
          </div>

          <!-- 4. Mobile Structured Drawer -->
          <div class="mobile-drawer" id="mobile-drawer" aria-hidden="true">
            <div class="mobile-drawer__products">
              <a href="${getPageUrl('miwako')}" class="mobile-product-pill mobile-product-pill--sky">
                <img src="${prefix}assets/images/products/miwako.webp" alt="Dinh dưỡng hữu cơ Miwako" width="52" height="56" loading="lazy">
                <div>
                  <strong>MIWAKO</strong>
                  <span>Dinh dưỡng hữu cơ</span>
                </div>
              </a>
              <a href="${getPageUrl('miwako-a-plus')}" class="mobile-product-pill mobile-product-pill--sunny">
                <img src="${prefix}assets/images/products/miwako-a-plus.webp" alt="Dinh dưỡng công thức hữu cơ Miwako A+" width="52" height="56" loading="lazy">
                <div>
                  <strong>MIWAKO A+</strong>
                  <span>Dinh dưỡng công thức hữu cơ</span>
                </div>
              </a>
            </div>

            <div class="mobile-drawer__links">
              <a href="${getPageUrl('/')}" class="mobile-drawer__link ${isHome ? 'is-active' : ''}">Trang chủ</a>
              <a href="${getPageUrl('cau-chuyen-thuong-hieu')}" class="mobile-drawer__link ${isStory ? 'is-active' : ''}">Câu chuyện sản phẩm &amp; Hạt hữu cơ</a>
              <a href="${getPageUrl('chung-nhan')}" class="mobile-drawer__link ${isCert ? 'is-active' : ''}">Chứng nhận Quốc tế &amp; Giải thưởng</a>
              <a href="${getPageUrl('thuat-ngu')}" class="mobile-drawer__link ${isGlossary ? 'is-active' : ''}">Từ điển thuật ngữ dinh dưỡng</a>
              <a href="${getPageUrl('dinh-duong')}" class="mobile-drawer__link ${isNutrition ? 'is-active' : ''}">Chuyên mục bài viết dinh dưỡng</a>
              <a href="${getPageUrl('danh-gia')}" class="mobile-drawer__link ${isFeedback ? 'is-active' : ''}">Đánh giá &amp; Feedback khách hàng</a>
              <a href="${getPageUrl('dat-lich')}" class="mobile-drawer__link ${isContact ? 'is-active' : ''}">Liên hệ tư vấn &amp; Thông tin công bố</a>
            </div>

            <div class="mobile-drawer__footer">
              <a href="tel:0869858268" class="btn btn--sunny" style="width:100%; margin-bottom:10px;">
                <span>📞 SĐT tư vấn mua hàng: 0869 858 268</span>
              </a>
              <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="btn btn--primary" style="width:100%;">
                <span>Tư vấn online trực tiếp (Zalo)</span>
                <span class="btn__icon-circle" aria-hidden="true">↗</span>
              </a>
            </div>
          </div>
        </div>
      </header>
    `;
    }

    const headerEl = document.getElementById('site-header');
    const toggleBtn = document.getElementById('nav-toggle');
    const mobileDrawer = document.getElementById('mobile-drawer');
    const dropdowns = headerPlaceholder.querySelectorAll('[data-nav-dropdown]');

    window.addEventListener('scroll', function () {
      if (window.scrollY > 16) {
        headerEl.classList.add('is-scrolled');
      } else {
        headerEl.classList.remove('is-scrolled');
      }
    }, { passive: true });

    dropdowns.forEach(function (dd) {
      const trigger = dd.querySelector('[data-nav-trigger]');
      if (!trigger) return;

      trigger.addEventListener('click', function (e) {
        e.stopPropagation();
        const isOpen = dd.classList.contains('is-open');
        dropdowns.forEach(function (other) {
          other.classList.remove('is-open');
          const t = other.querySelector('[data-nav-trigger]');
          if (t) t.setAttribute('aria-expanded', 'false');
        });
        if (!isOpen) {
          dd.classList.add('is-open');
          trigger.setAttribute('aria-expanded', 'true');
        }
      });
    });

    document.addEventListener('click', function (e) {
      if (!headerPlaceholder.contains(e.target)) {
        dropdowns.forEach(function (dd) {
          dd.classList.remove('is-open');
          const t = dd.querySelector('[data-nav-trigger]');
          if (t) t.setAttribute('aria-expanded', 'false');
        });
      }
    });

    document.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        dropdowns.forEach(function (dd) {
          dd.classList.remove('is-open');
          const t = dd.querySelector('[data-nav-trigger]');
          if (t) t.setAttribute('aria-expanded', 'false');
        });
        if (mobileDrawer && mobileDrawer.classList.contains('is-open')) {
          mobileDrawer.classList.remove('is-open');
          toggleBtn.classList.remove('is-active');
          toggleBtn.setAttribute('aria-expanded', 'false');
        }
      }
    });

    if (toggleBtn && mobileDrawer) {
      toggleBtn.addEventListener('click', function () {
        const expanded = mobileDrawer.classList.toggle('is-open');
        toggleBtn.classList.toggle('is-active', expanded);
        toggleBtn.setAttribute('aria-expanded', expanded ? 'true' : 'false');
        mobileDrawer.setAttribute('aria-hidden', expanded ? 'false' : 'true');
      });
    }
  }

  function renderFooter() {
    const footerPlaceholder = document.getElementById('site-footer-mount');
    if (!footerPlaceholder) return;
    if (footerPlaceholder.querySelector('.site-footer')) return;

    const prefix = getRootPrefix();

    footerPlaceholder.innerHTML = `
      <footer class="site-footer" role="contentinfo">
        <div class="container">
          <div class="site-footer__grid">
            <div class="site-footer__brand">
              <a href="${getPageUrl('/')}" class="site-footer__wordmark" aria-label="Miwako Việt Nam">
                <span class="site-footer__wordmark-main"><span class="m-white">MI</span><span class="m-green">WA</span><span class="m-yellow">KO</span><sup class="m-reg">®</sup></span>
                <span class="site-footer__wordmark-sub">VIỆT NAM</span>
              </a>
              <p class="site-footer__desc">
                <strong>Miwako Việt Nam</strong> — Chuyên trang thông tin thương hiệu chính thức của Miwako tại Việt Nam.
              </p>
              <div class="site-footer__socials" aria-label="Kênh mạng xã hội Miwako Việt Nam">
                <a href="https://www.facebook.com/miwakovietnam.official" target="_blank" rel="noopener noreferrer" aria-label="Facebook Miwako Việt Nam" title="Facebook">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M18 2h-3a5 5 0 0 0-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 0 1 1-1h3z"></path>
                  </svg>
                </a>
                <a href="https://www.instagram.com/miwako_official_vn" target="_blank" rel="noopener noreferrer" aria-label="Instagram Miwako Việt Nam" title="Instagram">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="2" y="2" width="20" height="20" rx="5" ry="5"></rect>
                    <path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37z"></path>
                    <line x1="17.5" y1="6.5" x2="17.51" y2="6.5"></line>
                  </svg>
                </a>
                <a href="https://www.youtube.com/@miwakovietnam.official" target="_blank" rel="noopener noreferrer" aria-label="YouTube Miwako Việt Nam" title="YouTube">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M22.54 6.42a2.78 2.78 0 0 0-1.94-2C18.88 4 12 4 12 4s-6.88 0-8.6.46a2.78 2.78 0 0 0-1.94 2A29 29 0 0 0 1 11.75a29 29 0 0 0 .46 5.33A2.78 2.78 0 0 0 3.4 19c1.72.46 8.6.46 8.6.46s6.88 0 8.6-.46a2.78 2.78 0 0 0 1.94-2 29 29 0 0 0 .46-5.25 29 29 0 0 0-.46-5.33z"></path>
                    <polygon points="9.75 15.02 15.5 11.75 9.75 8.48 9.75 15.02"></polygon>
                  </svg>
                </a>
                <a href="https://www.tiktok.com/@miwakovietnam.official" target="_blank" rel="noopener noreferrer" aria-label="TikTok Miwako Việt Nam" title="TikTok">
                  <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M9 12a4 4 0 1 0 4 4V4a5 5 0 0 0 5 5"></path>
                  </svg>
                </a>
              </div>
              <a href="${getPageUrl('chinh-sach-quyen-rieng-tu')}" class="site-footer__privacy-link">Chính sách quyền riêng tư →</a>
            </div>

            <div class="site-footer__col">
              <h3 class="site-footer__title">THÔNG TIN ĐƠN VỊ</h3>
              <div class="site-footer__info-list">
                <div class="site-footer__info-item">
                  <strong>Đơn vị nhập khẩu</strong>
                  <span>Công ty TNHH Thực phẩm NP (NP FOOD COMPANY LIMITED)</span>
                </div>
                <div class="site-footer__info-item">
                  <strong>Đơn vị sản xuất</strong>
                  <span>OMEGA HEALTH PRODUCTS SDN BHD (Malaysia)</span>
                </div>
                <div class="site-footer__info-item">
                  <strong>Marketed by</strong>
                  <span>NUTRISCIENCE GLOBAL SDN BHD</span>
                </div>
              </div>
            </div>

            <nav aria-label="Liên hệ">
              <h3 class="site-footer__title">LIÊN HỆ</h3>
              <div class="site-footer__contact">
                <a href="tel:0869858268" class="site-footer__phone">0869 858 268</a>
                <a href="mailto:Cskh.miwako@gmail.com" class="site-footer__email">Cskh.miwako@gmail.com</a>
                <div class="site-footer__info-item">
                  <strong>Địa chỉ</strong>
                  <span>489 Hoàng Quốc Việt, phường Nghĩa Đô, TP Hà Nội, Việt Nam</span>
                </div>
              </div>
            </nav>
          </div>

          <div class="site-footer__bottom">
            <p>© 2026 MIWAKO Việt Nam. Chuyên trang thông tin thương hiệu chính thức.</p>
            <p>Dinh dưỡng hữu cơ &amp; dinh dưỡng công thức hữu cơ từ Dale &amp; Cecil (Malaysia).</p>
          </div>
        </div>
        <div class="site-footer__watermark" aria-hidden="true">
          <span>MIWAKO VIET NAM</span>
        </div>
        <div class="site-footer__note">
          <div class="container">
            <p>
              <strong>Lưu ý:</strong> Sữa mẹ là thức ăn tốt nhất cho sức khỏe và sự phát triển toàn diện của trẻ nhỏ. Các sản phẩm dinh dưỡng thực vật Miwako &amp; Miwako A+ là thức ăn bổ sung và được ăn thêm cùng với sữa mẹ dùng cho trẻ từ 12 tháng tuổi trở lên.
            </p>
          </div>
        </div>
      </footer>
    `;
  }

  document.addEventListener('DOMContentLoaded', function () {
    renderHeader();
    renderFooter();
  });
})();
