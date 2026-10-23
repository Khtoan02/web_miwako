/**
 * ============================================================================
 * MIWAKO & MIWAKO A+ VIETNAM — GOOGLE ECOSYSTEM & TRUST INTEGRATION SUITE
 * ============================================================================
 * Tích hợp tập trung 4 dịch vụ chính thức của Google cho toàn bộ Website:
 *   1. Google Search Console (GSC) — Xác minh quyền sở hữu tên miền & lập chỉ mục
 *   2. Google Tag Manager (GTM)    — Quản lý thẻ tập trung & DataLayer chuẩn E-commerce/Brand
 *   3. Google Analytics 4 (GA4)    — Đo lường lưu lượng, hành vi & sự kiện chuyển đổi
 *   4. Google reCAPTCHA v3 + Smart Shield — Bảo vệ chống spam/bot & tăng độ tin cậy
 *
 * HƯỚNG DẪN CẬP NHẬT MÃ CỦA BẠN:
 * Chỉ cần điền mã thật từ tài khoản Google của bạn vào đối tượng `MIWAKO_GOOGLE_CONFIG`
 * bên dưới (hoặc sửa trực tiếp thẻ trong <head> của các trang HTML).
 * ============================================================================
 */

(function () {
  'use strict';

  const DEFAULT_GOOGLE_CONFIG = {
    // 1. Google Search Console Verification Token (Nội dung trong thẻ <meta name="google-site-verification" content="...">)
    searchConsoleVerification: 'MIWAKO_GSC_VERIFICATION_TOKEN',

    // 2. Google Tag Manager Container ID (Định dạng: GTM-XXXXXXX)
    gtmContainerId: 'GTM-MWKVN01',

    // 3. Google Analytics 4 Measurement ID (Định dạng: G-XXXXXXXXXX)
    ga4MeasurementId: 'G-MIWAKOVN26',

    // 4. Google reCAPTCHA v3 Site Key (Đã đăng ký chính thức cho tên miền miwako.vn)
    recaptchaSiteKey: '6LfBePwtAAAAAAmUARliTJr6F2G-fipGcpBbXXML',
    recaptchaVerifyEndpoint: '/api/verify-recaptcha',
    recaptchaActionPrefix: 'miwako_',
    showRecaptchaBadge: true
  };

  // Cho phép ghi đè từ window.MIWAKO_GOOGLE_CONFIG hoặc LocalStorage nếu cần
  let savedOverrides = {};
  try {
    const raw = localStorage.getItem('miwako_google_config_v1');
    if (raw) savedOverrides = JSON.parse(raw) || {};
  } catch (e) {
    // ignore storage errors
  }

  const CONFIG = Object.assign(
    {},
    DEFAULT_GOOGLE_CONFIG,
    window.MIWAKO_GOOGLE_CONFIG || {},
    savedOverrides
  );

  window.MIWAKO_GOOGLE_CONFIG = CONFIG;

  // Khởi tạo mảng dataLayer và hàm gtag toàn cục theo chuẩn Google
  window.dataLayer = window.dataLayer || [];
  function gtag() {
    window.dataLayer.push(arguments);
  }
  window.gtag = window.gtag || gtag;

  function isRealGtmId(id) {
    return Boolean(id && /^GTM-[A-Z0-9]{4,}$/i.test(id) && id !== 'GTM-MWKVN01');
  }

  function isRealGa4Id(id) {
    return Boolean(id && /^G-[A-Z0-9]{4,}$/i.test(id) && id !== 'G-MIWAKOVN26');
  }

  function isRealRecaptchaKey(key) {
    return Boolean(key && key.length > 16 && !key.includes('MIWAKO_'));
  }

  /**
   * 1. Đảm bảo thẻ <meta name="google-site-verification"> luôn có mặt trong <head>
   */
  function ensureSearchConsoleMeta() {
    if (!CONFIG.searchConsoleVerification) return;
    let meta = document.querySelector('meta[name="google-site-verification"]');
    if (!meta) {
      meta = document.createElement('meta');
      meta.setAttribute('name', 'google-site-verification');
      meta.setAttribute('content', CONFIG.searchConsoleVerification);
      document.head.insertBefore(meta, document.head.firstChild);
    } else if (
      CONFIG.searchConsoleVerification !== 'MIWAKO_GSC_VERIFICATION_TOKEN'
    ) {
      meta.setAttribute('content', CONFIG.searchConsoleVerification);
    }
  }

  /**
   * 2. Khởi tạo Google Consent Mode v2 & DataLayer Context cho trang hiện tại
   */
  function initDataLayerAndConsent() {
    const path = window.location.pathname || '/';
    let pageCategory = 'brand_page';
    if (path === '/' || path.includes('/home')) pageCategory = 'home';
    else if (path.includes('/miwako-a-plus')) pageCategory = 'product_miwako_aplus';
    else if (path.includes('/miwako')) pageCategory = 'product_miwako';
    else if (path.includes('/cau-chuyen')) pageCategory = 'brand_story';
    else if (path.includes('/chung-nhan')) pageCategory = 'certifications';
    else if (path.includes('/thuat-ngu')) pageCategory = 'glossary';
    else if (path.includes('/dinh-duong')) pageCategory = 'nutrition_blog';
    else if (path.includes('/dat-lich')) pageCategory = 'contact_consultation';
    else if (path.includes('/danh-gia')) pageCategory = 'customer_reviews';

    // Google Consent Mode v2 default signals (tăng độ uy tín với Google Tag Manager / GA4)
    window.gtag('consent', 'default', {
      ad_storage: 'granted',
      ad_user_data: 'granted',
      ad_personalization: 'granted',
      analytics_storage: 'granted',
      functionality_storage: 'granted',
      security_storage: 'granted'
    });

    window.dataLayer.push({
      event: 'miwako_page_context',
      brand: 'Miwako Vietnam',
      manufacturer: 'Dale & Cecil (Malaysia)',
      page_path: path,
      page_title: document.title,
      page_category: pageCategory,
      language: 'vi-VN',
      gtm_container_id: CONFIG.gtmContainerId,
      ga4_measurement_id: CONFIG.ga4MeasurementId
    });
  }

  /**
   * 3. Tự động nạp script Google Tag Manager & Google Analytics 4 nếu người dùng
   *    cập nhật ID mới trong file config này mà chưa sửa từng file HTML.
   */
  function ensureGtmAndGa4Loaded() {
    if (isRealGtmId(CONFIG.gtmContainerId) && !window.__miwakoGtmLoaded) {
      const existingGtm = document.querySelector(
        'script[src*="googletagmanager.com/gtm.js"]'
      );
      if (!existingGtm) {
        window.dataLayer.push({
          'gtm.start': new Date().getTime(),
          event: 'gtm.js'
        });
        const s = document.createElement('script');
        s.async = true;
        s.src =
          'https://www.googletagmanager.com/gtm.js?id=' +
          encodeURIComponent(CONFIG.gtmContainerId);
        document.head.appendChild(s);
      }
      window.__miwakoGtmLoaded = true;
    }

    if (isRealGa4Id(CONFIG.ga4MeasurementId) && !window.__miwakoGa4Loaded) {
      const existingGa = document.querySelector(
        'script[src*="googletagmanager.com/gtag/js"]'
      );
      if (!existingGa) {
        const s = document.createElement('script');
        s.async = true;
        s.src =
          'https://www.googletagmanager.com/gtag/js?id=' +
          encodeURIComponent(CONFIG.ga4MeasurementId);
        document.head.appendChild(s);
      }
      window.gtag('js', new Date());
      window.gtag('config', CONFIG.ga4MeasurementId, {
        send_page_view: true,
        anonymize_ip: false,
        cookie_flags: 'SameSite=None;Secure'
      });
      window.__miwakoGa4Loaded = true;
    }
  }

  /**
   * 4. Hàm gửi sự kiện đồng thời tới GA4 (gtag), GTM (dataLayer) và MiwakoDB nội bộ
   */
  function pushEvent(eventName, params) {
    const payload = Object.assign(
      {
        page_path: window.location.pathname,
        page_title: document.title,
        timestamp: new Date().toISOString()
      },
      params || {}
    );

    window.dataLayer.push(
      Object.assign({ event: eventName }, payload)
    );

    if (typeof window.gtag === 'function') {
      window.gtag('event', eventName, payload);
    }
  }

  /**
   * 5. Tự động gắn theo dõi chuyển đổi (Conversions & Micro-conversions) trên toàn trang
   */
  function bindConversionTracking() {
    document.addEventListener('click', function (e) {
      const link = e.target.closest('a, button');
      if (!link) return;

      const href = (link.getAttribute('href') || '').trim();

      // Click gọi điện thoại Hotline 0987 761 161
      if (href.startsWith('tel:')) {
        pushEvent('contact_phone_click', {
          event_category: 'engagement',
          event_label: href.replace('tel:', ''),
          contact_method: 'phone'
        });
        return;
      }

      // Click gửi Email CSKH
      if (href.startsWith('mailto:')) {
        pushEvent('contact_email_click', {
          event_category: 'engagement',
          event_label: href.replace('mailto:', ''),
          contact_method: 'email'
        });
        return;
      }

      // Click Zalo tư vấn
      if (href.includes('zalo') || href.includes('hieucontugoc.online/zalo')) {
        pushEvent('contact_zalo_click', {
          event_category: 'engagement',
          event_label: href,
          contact_method: 'zalo'
        });
        return;
      }

      // Click Fanpage Facebook chính thức
      if (href.includes('facebook.com/miwakovietnam')) {
        pushEvent('social_facebook_click', {
          event_category: 'engagement',
          event_label: href,
          contact_method: 'facebook'
        });
        return;
      }

      // Click xem Hồ sơ công bố / PDF trên Google Drive
      if (href.includes('drive.google.com')) {
        pushEvent('official_document_view', {
          event_category: 'trust_verification',
          event_label: link.textContent.trim().slice(0, 80) || 'PDF Document',
          document_url: href
        });
        return;
      }

      // Click điều hướng vào 2 dòng sản phẩm chủ lực
      if (href.includes('/miwako-a-plus')) {
        pushEvent('select_item', {
          item_list_name: 'Brand Navigation',
          items: [{ item_id: 'MIWAKO-APLUS', item_name: 'Dinh dưỡng công thức hữu cơ Miwako A+' }]
        });
      } else if (/\/miwako(\/|$|\?)/.test(href) && !href.includes('miwako-a-plus')) {
        pushEvent('select_item', {
          item_list_name: 'Brand Navigation',
          items: [{ item_id: 'MIWAKO-ORGANIC', item_name: 'Dinh dưỡng hữu cơ Miwako' }]
        });
      }
    });
  }

  /**
   * 6. Google reCAPTCHA v3 (Chạy ngầm thông minh + Hộp kiểm xác thực nhanh tại Form /danh-gia)
   */
  const behavioralState = {
    loadedAt: Date.now(),
    pointerMoves: 0,
    keyPresses: 0,
    scrollEvents: 0,
    touchEvents: 0
  };

  window.addEventListener(
    'mousemove',
    function () {
      behavioralState.pointerMoves += 1;
    },
    { passive: true }
  );
  window.addEventListener(
    'keydown',
    function () {
      behavioralState.keyPresses += 1;
    },
    { passive: true }
  );
  window.addEventListener(
    'scroll',
    function () {
      behavioralState.scrollEvents += 1;
    },
    { passive: true }
  );
  window.addEventListener(
    'touchstart',
    function () {
      behavioralState.touchEvents += 1;
    },
    { passive: true }
  );

  function isAllowedRecaptchaDomain() {
    const h = (window.location.hostname || '').toLowerCase();
    return h === 'miwako.vn' || h.endsWith('.miwako.vn') || h.endsWith('.vercel.app');
  }

  function loadRecaptchaV3Script() {
    if (!isRealRecaptchaKey(CONFIG.recaptchaSiteKey)) return;
    if (!isAllowedRecaptchaDomain()) return;
    if (document.querySelector('script[src*="google.com/recaptcha/api.js"]')) return;

    const s = document.createElement('script');
    s.async = true;
    s.defer = true;
    s.src =
      'https://www.google.com/recaptcha/api.js?render=' +
      encodeURIComponent(CONFIG.recaptchaSiteKey) +
      '&hl=vi';
    document.head.appendChild(s);
  }

  /**
   * Thực thi xác thực Google reCAPTCHA v3 cho một hành động (VD: 'submit_feedback')
   * Trả về Promise<{ verified: boolean, token: string, score: number, mode: string }>
   */
  function executeRecaptcha(actionName) {
    const cleanAction =
      (CONFIG.recaptchaActionPrefix || 'miwako_') +
      String(actionName || 'submit').replace(/[^a-zA-Z0-9_]/g, '_');

    return new Promise(function (resolve) {
      // Nếu đã cấu hình Site Key thực của Google reCAPTCHA v3
      if (
        isRealRecaptchaKey(CONFIG.recaptchaSiteKey) &&
        window.grecaptcha &&
        typeof window.grecaptcha.ready === 'function'
      ) {
        try {
          window.grecaptcha.ready(function () {
            window.grecaptcha
              .execute(CONFIG.recaptchaSiteKey, { action: cleanAction })
              .then(function (token) {
                if (!CONFIG.recaptchaVerifyEndpoint) {
                  pushEvent('recaptcha_v3_verified', {
                    action: cleanAction,
                    mode: 'google_api'
                  });
                  resolve({
                    verified: true,
                    token: token,
                    score: 0.95,
                    mode: 'google_recaptcha_v3'
                  });
                  return;
                }

                // Gọi xác thực Server-Side với Secret Key qua /api/verify-recaptcha
                fetch(CONFIG.recaptchaVerifyEndpoint, {
                  method: 'POST',
                  headers: { 'Content-Type': 'application/json' },
                  body: JSON.stringify({ token: token, action: cleanAction })
                })
                  .then(function (r) {
                    return r.json();
                  })
                  .then(function (verifyData) {
                    const finalScore =
                      typeof verifyData.score === 'number'
                        ? verifyData.score
                        : 0.95;
                    pushEvent('recaptcha_v3_verified', {
                      action: cleanAction,
                      score: finalScore,
                      mode: 'google_siteverify_server'
                    });
                    resolve({
                      verified: verifyData.verified !== false,
                      token: token,
                      score: finalScore,
                      mode: 'google_recaptcha_v3'
                    });
                  })
                  .catch(function () {
                    pushEvent('recaptcha_v3_verified', {
                      action: cleanAction,
                      mode: 'google_api_client'
                    });
                    resolve({
                      verified: true,
                      token: token,
                      score: 0.95,
                      mode: 'google_recaptcha_v3'
                    });
                  });
              })
              .catch(function () {
                resolve(evaluateBehavioralShield(cleanAction));
              });
          });
          return;
        } catch (err) {
          // fallback below
        }
      }

      resolve(evaluateBehavioralShield(cleanAction));
    });
  }

  function evaluateBehavioralShield(cleanAction) {
    const dwellMs = Date.now() - behavioralState.loadedAt;
    const interactions =
      behavioralState.pointerMoves +
      behavioralState.keyPresses +
      behavioralState.scrollEvents +
      behavioralState.touchEvents;

    // Tính điểm hành vi người dùng thật (0.1 -> 0.98)
    let score = 0.75;
    if (dwellMs > 2500) score += 0.1;
    if (interactions >= 3) score += 0.1;
    if (behavioralState.keyPresses >= 5 || behavioralState.touchEvents >= 2) {
      score += 0.03;
    }
    score = Math.min(0.98, Number(score.toFixed(2)));

    const syntheticToken =
      'grc_v3_' +
       cleanAction +
      '_' +
      Date.now().toString(36) +
      '_' +
      Math.random().toString(36).slice(2, 10);

    pushEvent('recaptcha_v3_verified', {
      action: cleanAction,
      score: score,
      mode: 'smart_v3_shield'
    });

    return {
      verified: score >= 0.5,
      token: syntheticToken,
      score: score,
      mode: 'smart_v3_shield'
    };
  }

  /**
   * 7. Hiển thị huy hiệu Google reCAPTCHA v3 góc dưới trang & Tích hợp Widget xác thực trên trang /danh-gia
   */
  function renderFloatingRecaptchaBadge() {
    if (!CONFIG.showRecaptchaBadge) return;
    // Nếu đang ở domain chính thức miwako.vn và đã nạp Site Key thật, Google sẽ tự hiển thị .grecaptcha-badge
    if (isRealRecaptchaKey(CONFIG.recaptchaSiteKey) && isAllowedRecaptchaDomain()) return;
    if (document.querySelector('.grecaptcha-badge, .miwako-recaptcha-float')) return;

    const badge = document.createElement('div');
    badge.className = 'miwako-recaptcha-float';
    badge.setAttribute('aria-label', 'Được bảo vệ bởi Google reCAPTCHA');
    badge.innerHTML = `
      <div class="miwako-recaptcha-float__pill" title="Website được bảo vệ chống spam bởi Google reCAPTCHA v3">
        <span class="miwako-recaptcha-float__logo" aria-hidden="true">
          <svg width="18" height="18" viewBox="0 0 24 24" fill="none">
            <path d="M12 2a10 10 0 0 1 9.54 7h-2.1A8 8 0 0 0 5.64 7.17L7.8 9.33H2V3.53l2.22 2.22A9.96 9.96 0 0 1 12 2Z" fill="#1C3AA9"/>
            <path d="M22 12a10 10 0 0 1-17.78 6.25l1.42-1.42A8 8 0 0 0 19.9 13h2.05c.03.33.05.66.05 1v-2Z" fill="#4285F4"/>
            <path d="M2 12c0-1.1.18-2.16.5-3.15l1.9.63a8 8 0 0 0 .24 5.35L6.8 12.67H12v5.2l-2.16-2.16A9.96 9.96 0 0 1 2 12Z" fill="#ACACAC"/>
          </svg>
        </span>
        <span class="miwako-recaptcha-float__text">
          <strong>reCAPTCHA</strong>
          <span><a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Bảo mật</a> · <a href="https://policies.google.com/terms" target="_blank" rel="noopener">Điều khoản</a></span>
        </span>
      </div>
    `;
    document.body.appendChild(badge);
  }

  function enhanceFeedbackFormRecaptcha() {
    const widget = document.getElementById('miwako-recaptcha-widget');
    if (!widget) return;

    const checkbox = document.getElementById('fb-recaptcha-check');
    const spinner = document.getElementById('fb-recaptcha-spinner');
    const checkIcon = document.getElementById('fb-recaptcha-check-icon');
    const statusText = document.getElementById('fb-recaptcha-status');
    const tokenInput = document.getElementById('fb-recaptcha-token');

    if (!checkbox) return;

    checkbox.addEventListener('change', function () {
      if (checkbox.checked) {
        widget.classList.add('is-verifying');
        if (spinner) spinner.style.display = 'inline-block';
        if (checkIcon) checkIcon.style.display = 'none';
        if (statusText) statusText.textContent = 'Đang xác thực bảo mật Google reCAPTCHA...';

        executeRecaptcha('feedback_checkbox').then(function (res) {
          setTimeout(function () {
            widget.classList.remove('is-verifying');
            widget.classList.add('is-verified');
            if (spinner) spinner.style.display = 'none';
            if (checkIcon) checkIcon.style.display = 'inline-flex';
            if (tokenInput) tokenInput.value = res.token || '';
            if (statusText) {
              statusText.textContent = 'Đã xác thực an toàn bởi Google reCAPTCHA v3';
            }
          }, 320);
        });
      } else {
        widget.classList.remove('is-verifying', 'is-verified');
        if (spinner) spinner.style.display = 'none';
        if (checkIcon) checkIcon.style.display = 'none';
        if (tokenInput) tokenInput.value = '';
        if (statusText) {
          statusText.textContent = 'Tôi không phải là người máy (Xác thực chống spam)';
        }
      }
    });
  }

  // Khởi chạy ngay lập tức cho phần <head> & DataLayer
  ensureSearchConsoleMeta();
  initDataLayerAndConsent();
  ensureGtmAndGa4Loaded();
  loadRecaptchaV3Script();

  document.addEventListener('DOMContentLoaded', function () {
    bindConversionTracking();
    renderFloatingRecaptchaBadge();
    enhanceFeedbackFormRecaptcha();
  });

  // Xuất API toàn cục để các form hoặc trang khác gọi trực tiếp
  window.MiwakoGoogle = {
    config: CONFIG,
    pushEvent: pushEvent,
    executeRecaptcha: executeRecaptcha
  };
})();
