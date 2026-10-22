/**
 * MIWAKO & MIWAKO A+ VIETNAM — SHARED HEADER & FOOTER LAYOUT
 * Signature Architecture:
 * - Left: List Menu & Rich Mega Menu (Products + Brand Knowledge Hub)
 * - Center: Official 3-Color MIWAKO Brand Logo
 * - Right: Social Channels (Facebook, Zalo, Email) + Online Consultation CTA
 */

(function () {
  function getRootPrefix() {
    const path = window.location.pathname;
    const subdirs = [
      '/home/',
      '/miwako/',
      '/miwako-a-plus/',
      '/cau-chuyen-thuong-hieu/',
      '/chung-nhan/',
      '/thuat-ngu/',
      '/dinh-duong/',
      '/dat-lich/',
      '/admin/'
    ];
    for (const dir of subdirs) {
      if (path.includes(dir)) {
        return '../';
      }
    }
    return './';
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
        !path.includes('/dat-lich')) ||
      path.includes('/home/');
    const isMiwako = path.includes('/miwako/') && !path.includes('/miwako-a-plus/');
    const isMiwakoAPlus = path.includes('/miwako-a-plus/');
    const isProductGroup = isMiwako || isMiwakoAPlus;

    const isStory = path.includes('/cau-chuyen-thuong-hieu/');
    const isCert = path.includes('/chung-nhan/');
    const isGlossary = path.includes('/thuat-ngu/');
    const isKnowledgeGroup = isCert || isGlossary;

    const isNutrition = path.includes('/dinh-duong/');

    headerPlaceholder.innerHTML = `
      <header class="site-header" id="site-header">
        <div class="site-header__shell">
          <div class="site-header__inner">
            <!-- 1. LEFT ZONE: Mobile Hamburger + Desktop List Menu & Mega Menu -->
            <div class="site-header__left">
              <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Mở menu điều hướng" aria-expanded="false">
                <span class="nav-toggle__bar"></span>
                <span class="nav-toggle__bar"></span>
              </button>

              <nav class="site-nav" id="site-nav" aria-label="Điều hướng chính">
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
                          <a href="${prefix}miwako/index.html" class="nav-product-card nav-product-card--sky ${isMiwako ? 'is-current' : ''}">
                            <div class="nav-product-card__thumb">
                              <img src="${prefix}assets/images/products/miwako.webp" alt="Lon Miwako" width="92" height="96" loading="lazy">
                            </div>
                            <div class="nav-product-card__info">
                              <span class="nav-product-card__badge">TỪ 12 THÁNG &amp; GIA ĐÌNH</span>
                              <strong>MIWAKO</strong>
                              <p>Sữa hạt hữu cơ nảy mầm thanh mát mỗi ngày</p>
                            </div>
                          </a>

                          <a href="${prefix}miwako-a-plus/index.html" class="nav-product-card nav-product-card--sunny ${isMiwakoAPlus ? 'is-current' : ''}">
                            <div class="nav-product-card__thumb">
                              <img src="${prefix}assets/images/products/miwako-a-plus.webp" alt="Lon Miwako A+" width="92" height="96" loading="lazy">
                            </div>
                            <div class="nav-product-card__info">
                              <span class="nav-product-card__badge nav-product-card__badge--sunny">CHUYÊN BIỆT 1 – 6 TUỔI</span>
                              <strong>MIWAKO A+</strong>
                              <p>Tăng cường 22 vitamin, khoáng chất &amp; Choline</p>
                            </div>
                          </a>
                        </div>
                      </div>

                      <!-- Column 2: Quick Ecosystem & Knowledge Directory -->
                      <div class="mega-menu__directory">
                        <div class="mega-menu__heading">KHÁM PHÁ THƯƠNG HIỆU</div>
                        <div class="mega-menu__links">
                          <a href="${prefix}cau-chuyen-thuong-hieu/index.html" class="nav-menu-item ${isStory ? 'is-current' : ''}">
                            <span class="nav-menu-item__dot nav-menu-item__dot--green"></span>
                            <div>
                              <strong>Nghệ thuật hạt hữu cơ</strong>
                              <p>Diêm mạch, hạt kê &amp; gạo lứt nảy mầm GABA</p>
                            </div>
                          </a>
                          <a href="${prefix}chung-nhan/index.html" class="nav-menu-item ${isCert ? 'is-current' : ''}">
                            <span class="nav-menu-item__dot nav-menu-item__dot--sky"></span>
                            <div>
                              <strong>Chứng nhận &amp; 6 biểu tượng</strong>
                              <p>USDA Organic, GMP &amp; chuẩn 6 không</p>
                            </div>
                          </a>
                          <a href="${prefix}thuat-ngu/index.html" class="nav-menu-item ${isGlossary ? 'is-current' : ''}">
                            <span class="nav-menu-item__dot nav-menu-item__dot--sunny"></span>
                            <div>
                              <strong>Từ điển thuật ngữ</strong>
                              <p>Giải mã GABA, Choline, FOS, CMPA, Lactose</p>
                            </div>
                          </a>
                          <a href="${prefix}dat-lich/index.html" class="nav-menu-item">
                            <span class="nav-menu-item__dot nav-menu-item__dot--green"></span>
                            <div>
                              <strong>Hồ sơ công bố &amp; xác thực</strong>
                              <p>Bản tự công bố PDF &amp; nhận diện chính hãng</p>
                            </div>
                          </a>
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

                <!-- Direct List Links -->
                <a href="${prefix}cau-chuyen-thuong-hieu/index.html" class="site-nav__link ${isStory ? 'is-active' : ''}">Hạt hữu cơ</a>

                <!-- Dropdown 2: Chứng nhận & Thuật ngữ -->
                <div class="nav-dropdown" data-nav-dropdown>
                  <button type="button" class="site-nav__link site-nav__trigger ${isKnowledgeGroup ? 'is-active' : ''}" aria-expanded="false" data-nav-trigger>
                    <span>Cẩm nang</span>
                    <svg class="nav-chevron" width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                      <polyline points="6 9 12 15 18 9"></polyline>
                    </svg>
                  </button>
                  <div class="nav-dropdown__panel nav-dropdown__panel--links" data-nav-panel>
                    <a href="${prefix}chung-nhan/index.html" class="nav-menu-item ${isCert ? 'is-current' : ''}">
                      <span class="nav-menu-item__dot nav-menu-item__dot--green"></span>
                      <div>
                        <strong>Chứng nhận &amp; 6 biểu tượng</strong>
                        <p>USDA Organic, GMP &amp; chuẩn 6 không</p>
                      </div>
                    </a>
                    <a href="${prefix}thuat-ngu/index.html" class="nav-menu-item ${isGlossary ? 'is-current' : ''}">
                      <span class="nav-menu-item__dot nav-menu-item__dot--sky"></span>
                      <div>
                        <strong>Từ điển thuật ngữ</strong>
                        <p>Giải mã GABA, Choline, FOS, Lactose</p>
                      </div>
                    </a>
                    <a href="${prefix}dat-lich/index.html" class="nav-menu-item">
                      <span class="nav-menu-item__dot nav-menu-item__dot--sunny"></span>
                      <div>
                        <strong>Hồ sơ công bố &amp; xác thực</strong>
                        <p>Bản tự công bố PDF &amp; nhận diện chính hãng</p>
                      </div>
                    </a>
                  </div>
                </div>

                <a href="${prefix}dinh-duong/index.html" class="site-nav__link ${isNutrition ? 'is-active' : ''}">Dinh dưỡng</a>
              </nav>
            </div>

            <!-- 2. CENTER ZONE: Official 3-Color MIWAKO Brand Logo -->
            <div class="site-header__center">
              <a href="${prefix}index.html" class="site-logo ${isHome ? 'is-home' : ''}" aria-label="Trang chủ Miwako Việt Nam">
                <img src="${prefix}assets/images/logos/logo-miwako-pastel.webp" alt="MIWAKO" width="164" height="48" fetchpriority="high" decoding="async">
              </a>
            </div>

            <!-- 3. RIGHT ZONE: Social Channels + Online Consultation Pill -->
            <div class="site-header__actions">
              <div class="header-socials" aria-label="Kênh kết nối mạng xã hội Miwako">
                <a href="https://www.facebook.com/miwakovietnam" target="_blank" rel="noopener" class="header-social-link" aria-label="Facebook Miwako Việt Nam" title="Facebook Miwako Việt Nam">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/>
                  </svg>
                </a>
                <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="header-social-link" aria-label="Cộng đồng Zalo tư vấn dinh dưỡng" title="Zalo Miwako Việt Nam">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/>
                  </svg>
                </a>
                <a href="mailto:hello@miwako.vn" class="header-social-link" aria-label="Gửi email cho Miwako Việt Nam" title="Email: hello@miwako.vn">
                  <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.1" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <rect x="2" y="4" width="20" height="16" rx="3"></rect>
                    <path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"></path>
                  </svg>
                </a>
              </div>

              <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="header-cta-pill">
                <span>Tư vấn online</span>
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
              <a href="${prefix}miwako/index.html" class="mobile-product-pill mobile-product-pill--sky">
                <img src="${prefix}assets/images/products/miwako.webp" alt="Miwako" width="52" height="56" loading="lazy">
                <div>
                  <strong>MIWAKO</strong>
                  <span>Từ 12 tháng &amp; gia đình</span>
                </div>
              </a>
              <a href="${prefix}miwako-a-plus/index.html" class="mobile-product-pill mobile-product-pill--sunny">
                <img src="${prefix}assets/images/products/miwako-a-plus.webp" alt="Miwako A+" width="52" height="56" loading="lazy">
                <div>
                  <strong>MIWAKO A+</strong>
                  <span>Chuyên biệt 1 – 6 tuổi</span>
                </div>
              </a>
            </div>

            <div class="mobile-drawer__links">
              <a href="${prefix}index.html" class="mobile-drawer__link ${isHome ? 'is-active' : ''}">Trang chủ</a>
              <a href="${prefix}cau-chuyen-thuong-hieu/index.html" class="mobile-drawer__link ${isStory ? 'is-active' : ''}">Nghệ thuật hạt hữu cơ</a>
              <a href="${prefix}chung-nhan/index.html" class="mobile-drawer__link ${isCert ? 'is-active' : ''}">Giải mã chứng nhận &amp; 6 biểu tượng</a>
              <a href="${prefix}thuat-ngu/index.html" class="mobile-drawer__link ${isGlossary ? 'is-active' : ''}">Từ điển thuật ngữ dinh dưỡng</a>
              <a href="${prefix}dinh-duong/index.html" class="mobile-drawer__link ${isNutrition ? 'is-active' : ''}">Chuyên mục bài viết dinh dưỡng</a>
              <a href="${prefix}dat-lich/index.html" class="mobile-drawer__link">Hồ sơ công bố &amp; nhận bản tin email</a>
            </div>

            <div class="mobile-drawer__footer">
              <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="btn btn--sunny" style="width:100%;">
                <span>Tư vấn online trực tiếp (Zalo)</span>
                <span class="btn__icon-circle" aria-hidden="true">↗</span>
              </a>
            </div>
          </div>
        </div>
      </header>
    `;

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

    // Interactive Desktop Dropdowns (Hover + Click + Outside Dismiss + Escape)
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

    const prefix = getRootPrefix();

    footerPlaceholder.innerHTML = `
      <footer class="site-footer">
        <div class="container">
          <div class="site-footer__grid">
            <div class="site-footer__brand">
              <a href="${prefix}index.html" class="site-logo" aria-label="Miwako Việt Nam">
                <img src="${prefix}assets/images/logos/logo-miwako-pastel.webp" alt="MIWAKO" width="150" height="44" loading="lazy" decoding="async">
              </a>
              <p>
                Dinh dưỡng thực vật hữu cơ từ hạt nảy mầm dịu lành cho bé yêu.
              </p>
              <div style="display:flex; gap:10px; margin-top:16px; align-items:center;">
                <a href="${prefix}chung-nhan/index.html#usda-organic" aria-label="Chứng nhận USDA Organic">
                  <img src="${prefix}assets/images/badges/badge-usda-organic.webp" alt="USDA Organic" width="40" height="40" loading="lazy">
                </a>
                <a href="${prefix}chung-nhan/index.html#gmp-certified" aria-label="Chứng nhận GMP">
                  <img src="${prefix}assets/images/badges/badge-gmp-certified.webp" alt="GMP Certified" width="40" height="40" loading="lazy">
                </a>
                <a href="${prefix}chung-nhan/index.html#super-health-brand" aria-label="Giải thưởng Asia Pacific Super Health Brand">
                  <img src="${prefix}assets/images/badges/badge-health-brand.webp" alt="Super Health Brand" width="40" height="40" loading="lazy">
                </a>
              </div>
            </div>

            <div>
              <h3 class="site-footer__title">SẢN PHẨM</h3>
              <div class="site-footer__links">
                <a href="${prefix}miwako/index.html">Miwako (từ 12 tháng &amp; gia đình)</a>
                <a href="${prefix}miwako-a-plus/index.html">Miwako A+ (chuyên biệt 1 – 6 tuổi)</a>
                <a href="${prefix}cau-chuyen-thuong-hieu/index.html">Hạt hữu cơ nảy mầm</a>
              </div>
            </div>

            <div>
              <h3 class="site-footer__title">CẨM NANG</h3>
              <div class="site-footer__links">
                <a href="${prefix}chung-nhan/index.html">Chứng nhận &amp; 6 biểu tượng</a>
                <a href="${prefix}thuat-ngu/index.html">Từ điển thuật ngữ</a>
                <a href="${prefix}dinh-duong/index.html">Góc dinh dưỡng</a>
              </div>
            </div>

            <div>
              <h3 class="site-footer__title">LIÊN HỆ</h3>
              <div class="site-footer__links">
                <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" style="color:var(--color-sky-blue-deep); font-weight:700;">Tư vấn online (Zalo) ↗</a>
                <a href="mailto:hello@miwako.vn">hello@miwako.vn</a>
                <a href="${prefix}dat-lich/index.html">Hồ sơ công bố &amp; bản tin</a>
                <a href="${prefix}admin/index.html">Quản trị</a>
              </div>
            </div>
          </div>

          <div class="site-footer__bottom">
            <p>© 2026 MIWAKO Việt Nam. Chuyên trang thông tin thương hiệu chính thức.</p>
            <p>Thực phẩm bổ sung dinh dưỡng thực vật hữu cơ.</p>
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
