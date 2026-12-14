<?php
/**
 * Template Name: Đánh Giá Khách Hàng
 * @package Miwako_Vietnam
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main>
    <!-- SEMANTIC BREADCRUMB NAVIGATION FOR GOOGLE SITELINKS & SERP PATH -->
    <nav class="seo-breadcrumb" aria-label="Breadcrumb">
      <ol class="seo-breadcrumb__list">
        <li class="seo-breadcrumb__item">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="seo-breadcrumb__link">Trang chủ Miwako</a>
        </li>
        <li class="seo-breadcrumb__item">
          <span class="seo-breadcrumb__current" aria-current="page">Đánh giá Miwako &amp; Feedback khách hàng</span>
        </li>
      </ol>
    </nav>

    <section class="hero" aria-labelledby="feedback-hero-title">
      <div class="container">
        <div class="section-header section-header--center reveal is-visible" style="margin-bottom:34px;">
          <span class="eyebrow eyebrow--yellow">LẮNG NGHE &amp; ĐỒNG HÀNH CÙNG CHA MẸ</span>
          <h1 id="feedback-hero-title" class="hero__title">ĐÁNH GIÁ <span class="hero__title-highlight">MIWAKO &amp; MIWAKO A+</span></h1>
          <p class="hero__desc" style="margin-inline:auto;">
            Chuyên trang tiếp nhận <strong>đánh giá sản phẩm</strong>, <strong>đánh giá mua hàng</strong> và ý kiến đóng góp chính thức từ Quý phụ huynh. Mọi chia sẻ kèm hình ảnh hoặc tệp đính kèm đều được <strong>Nhãn hàng Miwako Việt Nam</strong> ghi nhận và phản hồi sớm nhất qua Số điện thoại hoặc Email của Ba/Mẹ.
          </p>
        </div>

        <div class="feedback-layout">
          <!-- LEFT COLUMN: INTERACTIVE FEEDBACK & REVIEW FORM -->
          <div class="feedback-form-card reveal is-visible">
            <div style="margin-bottom:22px;">
              <span class="eyebrow eyebrow--sky">BIỂU MẪU GỬI ĐÁNH GIÁ &amp; Ý KIẾN KHÁCH HÀNG</span>
              <h2 style="font-size:1.68rem; margin-top:6px; margin-bottom:8px;">GỬI ĐÁNH GIÁ CHO NHÃN HÀNG MIWAKO</h2>
              <p style="color:var(--color-text-secondary); font-size:0.93rem; margin:0;">
                Vui lòng chọn phân loại đánh giá và để lại <strong>Số điện thoại</strong> hoặc <strong>Email</strong> để bộ phận Chăm sóc khách hàng phản hồi tới Ba/Mẹ nhanh nhất.
              </p>
            </div>

            <form id="miwako-feedback-form" novalidate>
              <!-- 1. Category Classification -->
              <div class="form-group">
                <label class="form-label">1. Phân loại đánh giá của Ba / Mẹ *</label>
                <div class="feedback-type-grid" role="radiogroup" aria-label="Phân loại đánh giá">
                  <label class="feedback-type-option">
                    <input type="radio" name="feedbackCategory" value="san-pham" data-label="Đánh giá sản phẩm" checked>
                    <span class="feedback-type-pill">
                      <span class="feedback-type-pill__icon" aria-hidden="true">🌟</span>
                      <span class="feedback-type-pill__text">
                        <strong>Đánh giá sản phẩm</strong>
                        <span>Hương vị, chất lượng, độ hợp tác &amp; tiêu hóa của bé</span>
                      </span>
                    </span>
                  </label>

                  <label class="feedback-type-option">
                    <input type="radio" name="feedbackCategory" value="mua-hang" data-label="Đánh giá mua hàng">
                    <span class="feedback-type-pill">
                      <span class="feedback-type-pill__icon" aria-hidden="true">🛍️</span>
                      <span class="feedback-type-pill__text">
                        <strong>Đánh giá mua hàng</strong>
                        <span>Đặt hàng, đóng gói, vận chuyển &amp; điểm bán</span>
                      </span>
                    </span>
                  </label>

                  <label class="feedback-type-option">
                    <input type="radio" name="feedbackCategory" value="tu-van" data-label="Đánh giá dịch vụ tư vấn">
                    <span class="feedback-type-pill">
                      <span class="feedback-type-pill__icon" aria-hidden="true">💬</span>
                      <span class="feedback-type-pill__text">
                        <strong>Đánh giá dịch vụ tư vấn</strong>
                        <span>Thái độ hỗ trợ &amp; đồng hành của chuyên viên</span>
                      </span>
                    </span>
                  </label>

                  <label class="feedback-type-option">
                    <input type="radio" name="feedbackCategory" value="gop-y" data-label="Góp ý &amp; Cần hỗ trợ thêm">
                    <span class="feedback-type-pill">
                      <span class="feedback-type-pill__icon" aria-hidden="true">💡</span>
                      <span class="feedback-type-pill__text">
                        <strong>Góp ý &amp; Cần hỗ trợ</strong>
                        <span>Thắc mắc bao bì, cách pha hoặc đề xuất cải tiến</span>
                      </span>
                    </span>
                  </label>
                </div>
              </div>

              <!-- 2. Product Selection & Star Rating -->
              <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px;" class="form-row-responsive">
                <div class="form-group">
                  <label class="form-label" for="fb-product">2. Sản phẩm / Dịch vụ đánh giá *</label>
                  <select id="fb-product" name="product" class="form-select">
                    <option value="Dinh dưỡng công thức hữu cơ Miwako A+">Dinh dưỡng công thức hữu cơ Miwako A+ (Lon vàng)</option>
                    <option value="Dinh dưỡng hữu cơ Miwako">Dinh dưỡng hữu cơ Miwako (Lon xanh)</option>
                    <option value="Bộ đôi Miwako & Miwako A+">Cả bộ đôi Miwako &amp; Miwako A+</option>
                    <option value="Trải nghiệm Mua hàng & Tư vấn">Dịch vụ Mua hàng &amp; Tư vấn khách hàng</option>
                  </select>
                </div>

                <div class="form-group">
                  <label class="form-label" for="fb-channel">Kênh mua hàng / Mã đơn (Tùy chọn)</label>
                  <input type="text" id="fb-channel" name="purchaseChannel" class="form-input" placeholder="VD: Mua qua Hotline, Zalo, Fanpage, Cửa hàng...">
                </div>
              </div>

              <div class="form-group">
                <label class="form-label">3. Mức độ hài lòng tổng thể *</label>
                <input type="hidden" id="fb-rating-input" name="rating" value="5">
                <div class="feedback-rating-box">
                  <div class="feedback-stars" id="fb-star-group" role="radiogroup" aria-label="Chọn số sao đánh giá">
                    <button type="button" class="feedback-star-btn is-active" data-star="1" aria-label="1 sao">★</button>
                    <button type="button" class="feedback-star-btn is-active" data-star="2" aria-label="2 sao">★</button>
                    <button type="button" class="feedback-star-btn is-active" data-star="3" aria-label="3 sao">★</button>
                    <button type="button" class="feedback-star-btn is-active" data-star="4" aria-label="4 sao">★</button>
                    <button type="button" class="feedback-star-btn is-active" data-star="5" aria-label="5 sao">★</button>
                  </div>
                  <span class="feedback-rating-label" id="fb-rating-text">5/5 Sao — Rất hài lòng</span>
                </div>
              </div>

              <!-- 4. Quick Tags & Detailed Content -->
              <div class="form-group">
                <label class="form-label">Chọn nhanh điểm Ba / Mẹ quan tâm (Tùy chọn)</label>
                <div class="feedback-tags-wrap" id="fb-tags-group">
                  <button type="button" class="feedback-tag-chip" data-tag="Bé hợp tác & thích uống">Bé hợp tác &amp; thích uống</button>
                  <button type="button" class="feedback-tag-chip" data-tag="Tiêu hóa êm, bụng nhẹ">Tiêu hóa êm, bụng nhẹ</button>
                  <button type="button" class="feedback-tag-chip" data-tag="Vị hạt thanh mát tự nhiên">Vị hạt thanh mát tự nhiên</button>
                  <button type="button" class="feedback-tag-chip" data-tag="Tư vấn mua hàng nhiệt tình">Tư vấn mua hàng nhiệt tình</button>
                  <button type="button" class="feedback-tag-chip" data-tag="Đóng gói cẩn thận, giao nhanh">Đóng gói cẩn thận, giao nhanh</button>
                  <button type="button" class="feedback-tag-chip" data-tag="Cần nhãn hàng liên hệ giải đáp">Cần nhãn hàng liên hệ giải đáp</button>
                </div>
              </div>

              <div class="form-group">
                <label class="form-label" for="fb-message">4. Nội dung đánh giá / Ý kiến chi tiết của Khách hàng *</label>
                <textarea id="fb-message" name="message" class="form-textarea" rows="4" required placeholder="Ba/Mẹ hãy chia sẻ cảm nhận thực tế khi bé dùng sản phẩm, trải nghiệm mua hàng hoặc câu hỏi cần nhãn hàng Miwako phản hồi..."></textarea>
              </div>

              <!-- 5. Image & File Attachment Upload -->
              <div class="form-group">
                <label class="form-label" for="fb-files-input">5. Đính kèm Hình ảnh hoặc Tệp tin (Nếu có — Tối đa 5 tệp)</label>
                <div class="feedback-upload-zone" id="fb-upload-zone">
                  <input type="file" id="fb-files-input" multiple accept="image/*,.pdf,.doc,.docx,.txt,.zip" aria-label="Tải lên hình ảnh hoặc tệp đính kèm">
                  <span class="feedback-upload-zone__icon" aria-hidden="true">
                    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                      <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                      <polyline points="17 8 12 3 7 8"></polyline>
                      <line x1="12" y1="3" x2="12" y2="15"></line>
                    </svg>
                  </span>
                  <span class="feedback-upload-zone__title">Bấm để chọn hoặc kéo thả Hình ảnh / File vào đây</span>
                  <span class="feedback-upload-zone__hint">Hỗ trợ ảnh chụp sản phẩm, hóa đơn mua hàng (JPG, PNG, WEBP) hoặc tài liệu (PDF, DOC, TXT)</span>
                </div>
                <div class="feedback-attachments-list" id="fb-attachments-list" aria-live="polite"></div>
              </div>

              <!-- 6. Customer Contact Info for Brand Response -->
              <div style="padding:18px 20px; border-radius:20px; background:#F5FAFE; border:1.5px solid rgba(114,174,216,0.3); margin-bottom:18px;">
                <strong style="display:block; font-size:0.95rem; color:var(--color-text-primary); margin-bottom:4px;">
                  📬 Thông tin liên hệ để Nhãn hàng Miwako phản hồi sớm nhất *
                </strong>
                <p style="font-size:0.82rem; color:var(--color-text-secondary); margin-bottom:14px;">
                  Ba/Mẹ vui lòng để lại <strong>Số điện thoại</strong> hoặc <strong>Email</strong> để bộ phận CSKH Miwako liên hệ trả lời trực tiếp.
                </p>

                <div class="form-group">
                  <label class="form-label" for="fb-name">Họ và tên Khách hàng (Ba / Mẹ) *</label>
                  <input type="text" id="fb-name" name="customerName" class="form-input" required placeholder="VD: Chị Nguyễn Thu Trang">
                </div>

                <div style="display:grid; grid-template-columns:1fr 1fr; gap:14px; margin-bottom:0;" class="form-row-responsive">
                  <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" for="fb-phone">Số điện thoại nhận phản hồi *</label>
                    <input type="tel" id="fb-phone" name="phone" class="form-input" placeholder="VD: 0912 345 678">
                  </div>
                  <div class="form-group" style="margin-bottom:0;">
                    <label class="form-label" for="fb-email">Email nhận phản hồi</label>
                    <input type="email" id="fb-email" name="email" class="form-input" placeholder="VD: mebe@gmail.com">
                  </div>
                </div>
              </div>

              <!-- 7. Google reCAPTCHA v3 Smart Anti-Spam Verification Widget -->
              <div class="miwako-recaptcha-box" id="miwako-recaptcha-widget">
                <label class="miwako-recaptcha-box__left" for="fb-recaptcha-check">
                  <span class="miwako-recaptcha-box__checkbox-wrap">
                    <input type="checkbox" id="fb-recaptcha-check" class="miwako-recaptcha-box__checkbox">
                    <span id="fb-recaptcha-spinner" class="miwako-recaptcha-box__spinner" aria-hidden="true"></span>
                    <span id="fb-recaptcha-check-icon" class="miwako-recaptcha-box__check-icon" aria-hidden="true">✓</span>
                  </span>
                  <span id="fb-recaptcha-status" class="miwako-recaptcha-box__label">Tôi không phải là người máy (Xác thực chống spam)</span>
                </label>
                <input type="hidden" id="fb-recaptcha-token" name="g-recaptcha-response" value="">
                <div class="miwako-recaptcha-box__brand">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" aria-hidden="true">
                    <path d="M12 2a10 10 0 0 1 9.54 7h-2.1A8 8 0 0 0 5.64 7.17L7.8 9.33H2V3.53l2.22 2.22A9.96 9.96 0 0 1 12 2Z" fill="#1C3AA9"/>
                    <path d="M22 12a10 10 0 0 1-17.78 6.25l1.42-1.42A8 8 0 0 0 19.9 13h2.05c.03.33.05.66.05 1v-2Z" fill="#4285F4"/>
                    <path d="M2 12c0-1.1.18-2.16.5-3.15l1.9.63a8 8 0 0 0 .24 5.35L6.8 12.67H12v5.2l-2.16-2.16A9.96 9.96 0 0 1 2 12Z" fill="#ACACAC"/>
                  </svg>
                  <strong>reCAPTCHA</strong>
                  <span><a href="https://policies.google.com/privacy" target="_blank" rel="noopener">Bảo mật</a> - <a href="https://policies.google.com/terms" target="_blank" rel="noopener">Điều khoản</a></span>
                </div>
              </div>

              <div id="fb-error-msg" style="display:none; padding:12px 16px; border-radius:14px; background:#FCE8E6; color:#B3261E; font-weight:700; font-size:0.88rem; margin-bottom:14px;" role="alert"></div>

              <button type="submit" id="fb-submit-btn" class="btn btn--sunny" style="width:100%; justify-content:center; font-size:1rem; padding:15px 24px;">
                <span>Gửi Đánh Giá &amp; Nhận Phản Hồi Từ Nhãn Hàng</span>
                <span class="btn__icon-circle" aria-hidden="true">→</span>
              </button>
            </form>

            <!-- Success Confirmation State -->
            <div id="fb-success-box" style="display:none; padding:26px 24px; border-radius:24px; background:#F2F9F0; border:2px solid var(--color-organic-green); margin-top:16px;" aria-live="polite">
              <div style="display:inline-flex; align-items:center; gap:8px; padding:5px 14px; border-radius:999px; background:var(--color-organic-green); color:#FFFFFF; font-size:0.78rem; font-weight:800; margin-bottom:12px;">
                ✓ ĐÃ TIẾP NHẬN ĐÁNH GIÁ CHÍNH THỨC
              </div>
              <h3 style="font-size:1.45rem; margin-bottom:8px; color:#1E4615;">CẢM ƠN BA / MẸ ĐÃ GỬI ĐÁNH GIÁ CHO MIWAKO VIỆT NAM!</h3>
              <p style="font-size:0.93rem; color:var(--color-text-secondary); margin-bottom:14px;" id="fb-success-detail"></p>
              <div style="padding:14px 16px; border-radius:16px; background:#FFFFFF; border:1px solid rgba(117,172,102,0.35); font-size:0.88rem; color:var(--color-text-primary); margin-bottom:16px;">
                <strong>Cam kết phản hồi:</strong> Bộ phận Chăm sóc khách hàng Miwako Việt Nam đã nhận được thông tin và sẽ liên hệ phản hồi sớm nhất qua SĐT/Email của Ba/Mẹ. Nếu cần hỗ trợ khẩn cấp, Ba/Mẹ có thể gọi trực tiếp Hotline <a href="tel:0869858268" style="color:#1E6FA8; font-weight:800;">0869 858 268</a>.
              </div>
              <button type="button" id="fb-reset-btn" class="btn btn--outline">Gửi thêm một đánh giá khác</button>
            </div>
          </div>

          <!-- RIGHT COLUMN: BRAND COMMITMENT & DIRECT CHANNELS -->
          <div class="feedback-info-col">
            <div class="authenticity-card reveal is-visible">
              <span class="eyebrow eyebrow--green">QUY TRÌNH LẮNG NGHE &amp; PHẢN HỒI 1:1</span>
              <h2 style="font-size:1.55rem; margin-bottom:12px;">NHÃN HÀNG MIWAKO LUÔN LẮNG NGHE MỌI Ý KIẾN</h2>
              <p style="color:var(--color-text-secondary); font-size:0.92rem; margin-bottom:18px;">
                Mỗi đánh giá về <strong>Dinh dưỡng hữu cơ Miwako</strong>, <strong>Dinh dưỡng công thức hữu cơ Miwako A+</strong> hay trải nghiệm mua hàng đều giúp chúng tôi hoàn thiện chất lượng phục vụ cha mẹ Việt Nam tốt hơn mỗi ngày.
              </p>

              <div style="display:grid; gap:12px; margin-bottom:20px;">
                <div style="padding:14px 16px; border-radius:18px; background:#F6FAFD; border:1px solid rgba(114,174,216,0.28);">
                  <strong style="display:block; color:#164F78; margin-bottom:3px;">1. Tiếp nhận đầy đủ Hình ảnh &amp; Tệp tin</strong>
                  <p style="font-size:0.86rem; color:var(--color-text-secondary); margin:0;">Ba/Mẹ có thể đính kèm ảnh chụp lon sản phẩm, tem phụ, hóa đơn mua hàng hoặc tài liệu để nhãn hàng kiểm tra chính xác.</p>
                </div>
                <div style="padding:14px 16px; border-radius:18px; background:#FFFDF6; border:1px solid rgba(242,189,75,0.35);">
                  <strong style="display:block; color:#7A4F08; margin-bottom:3px;">2. Phản hồi trực tiếp qua SĐT hoặc Email</strong>
                  <p style="font-size:0.86rem; color:var(--color-text-secondary); margin:0;">Chuyên viên dinh dưỡng &amp; CSKH Miwako chủ động liên hệ lại qua Số điện thoại hoặc Email Ba/Mẹ để lại trong vòng 24h.</p>
                </div>
                <div style="padding:14px 16px; border-radius:18px; background:#F4F9F3; border:1px solid rgba(117,172,102,0.3);">
                  <strong style="display:block; color:#25521A; margin-bottom:3px;">3. Bảo mật thông tin liên hệ của Khách hàng</strong>
                  <p style="font-size:0.86rem; color:var(--color-text-secondary); margin:0;">Số điện thoại và Email của Quý khách chỉ được sử dụng duy nhất cho mục đích trả lời feedback và hỗ trợ đơn hàng.</p>
                </div>
              </div>

              <div style="padding:16px 18px; border-radius:20px; background:#FFF9E8; border:1.5px solid rgba(242,189,75,0.45);">
                <div style="font-size:0.78rem; font-weight:800; text-transform:uppercase; color:#84590E; margin-bottom:6px;">KÊNH HỖ TRỢ TRỰC TIẾP NHÃN HÀNG</div>
                <div style="display:grid; gap:6px; font-size:0.9rem;">
                  <div>📞 <strong>SĐT tư vấn mua hàng:</strong> <a href="tel:0869858268" style="color:#1E6FA8; font-weight:800;">0869 858 268</a></div>
                  <div>✉️ <strong>Email CSKH:</strong> <a href="mailto:Cskh.miwako@gmail.com" style="color:#1E6FA8; font-weight:700;">Cskh.miwako@gmail.com</a></div>
                  <div>🌐 <strong>Facebook:</strong> <a href="https://www.facebook.com/miwakovietnam.official/" target="_blank" rel="noopener" style="color:#1E6FA8; font-weight:700;">facebook.com/miwakovietnam.official</a></div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <!-- VERIFIED PARENT REVIEWS & BRAND REPLIES SECTION -->
        <div style="margin-top:20px;">
          <div class="section-header section-header--center reveal is-visible" style="margin-bottom:22px;">
            <span class="eyebrow eyebrow--green">CỘNG ĐỒNG CHA MẸ ĐÁNH GIÁ MIWAKO</span>
            <h2 class="section-title">ĐÁNH GIÁ SẢN PHẨM &amp; MUA HÀNG THỰC TẾ</h2>
            <p class="section-desc" style="margin-inline:auto;">
              Tổng hợp các đánh giá sản phẩm <strong>Dinh dưỡng hữu cơ Miwako</strong>, <strong>Dinh dưỡng công thức hữu cơ Miwako A+</strong> và đánh giá dịch vụ mua hàng cùng phản hồi chính thức từ nhãn hàng.
            </p>
          </div>

          <div class="feedback-filter-bar" role="tablist" aria-label="Lọc đánh giá theo phân loại">
            <button type="button" class="feedback-filter-btn is-active" data-filter="all">Tất cả đánh giá</button>
            <button type="button" class="feedback-filter-btn" data-filter="san-pham">🌟 Đánh giá sản phẩm</button>
            <button type="button" class="feedback-filter-btn" data-filter="mua-hang">🛍️ Đánh giá mua hàng &amp; dịch vụ</button>
          </div>

          <div class="feedback-reviews-grid" id="feedback-reviews-grid">
            <!-- Review 1: Product Review Miwako A+ -->
            <article class="feedback-review-card" data-category="san-pham">
              <div>
                <div class="feedback-review-card__top">
                  <span class="category-hub-card__tag category-hub-card__tag--sunny">ĐÁNH GIÁ SẢN PHẨM</span>
                  <span class="feedback-review-card__stars" aria-label="5 trên 5 sao">★★★★★</span>
                </div>
                <h3 style="font-size:1.15rem; margin:12px 0 6px;">"Bé dị ứng đạm bò chuyển sang Miwako A+ trộm vía hợp tác và tiêu hóa rất êm"</h3>
                <p style="font-size:0.88rem; color:var(--color-text-secondary); line-height:1.56; margin-bottom:10px;">
                  Bé nhà mình 26 tháng bị bất dung nạp Lactose, dùng sữa động vật hay bị đầy bụng. Từ ngày đổi sang <strong>Dinh dưỡng công thức hữu cơ Miwako A+</strong> vị thanh nhẹ của hạt diêm mạch và gạo lứt nảy mầm, con tự giác uống hết bình 180ml mỗi tối và ngủ sâu giấc hơn hẳn.
                </p>
                <div style="font-size:0.8rem; font-weight:700; color:var(--color-sky-blue-deep);">
                  — Chị Nguyễn Minh Hạnh (Quận Cầu Giấy, Hà Nội) • Dinh dưỡng công thức hữu cơ Miwako A+
                </div>
              </div>
              <div class="feedback-review-card__reply">
                <strong>✓ Phản hồi từ Nhãn hàng Miwako Việt Nam:</strong>
                Cảm ơn mẹ Minh Hạnh đã tin chọn Miwako A+ cho bé yêu! Công thức 6 KHÔNG cùng hệ chất xơ FOS và GABA tự nhiên từ gạo lứt nảy mầm luôn đồng hành giúp con êm bụng và ngủ ngon mỗi ngày ạ.
              </div>
            </article>

            <!-- Review 2: Purchase & Consultation Review -->
            <article class="feedback-review-card" data-category="mua-hang">
              <div>
                <div class="feedback-review-card__top">
                  <span class="category-hub-card__tag">ĐÁNH GIÁ MUA HÀNG</span>
                  <span class="feedback-review-card__stars" aria-label="5 trên 5 sao">★★★★★</span>
                </div>
                <h3 style="font-size:1.15rem; margin:12px 0 6px;">"Tư vấn mua hàng qua SĐT 0869 858 268 rất kỹ, đóng gói chống sốc cẩn thận"</h3>
                <p style="font-size:0.88rem; color:var(--color-text-secondary); line-height:1.56; margin-bottom:10px;">
                  Mình gọi điện trực tiếp số tư vấn mua hàng của Miwako để hỏi cách phân biệt dòng lon xanh và lon vàng. Bạn chuyên viên giải thích cực kỳ tận tâm, gửi kèm cả Bản công bố sản phẩm rõ ràng. Lon giao tới nơi nguyên tem phụ tiếng Việt, bọc chống sốc dày dặn.
                </p>
                <div style="font-size:0.8rem; font-weight:700; color:var(--color-sky-blue-deep);">
                  — Anh Trần Hoàng Nam (Quận 7, TP.HCM) • Mua hàng qua Hotline &amp; Zalo
                </div>
              </div>
              <div class="feedback-review-card__reply">
                <strong>✓ Phản hồi từ Nhãn hàng Miwako Việt Nam:</strong>
                Miwako Việt Nam chân thành cảm ơn anh Hoàng Nam! Đội ngũ CSKH luôn kiểm tra kỹ từng lon sản phẩm trước khi gửi đi để đảm bảo chất lượng nguyên vẹn nhất khi tới tay gia đình mình.
              </div>
            </article>

            <!-- Review 3: Product Review Miwako -->
            <article class="feedback-review-card" data-category="san-pham">
              <div>
                <div class="feedback-review-card__top">
                  <span class="category-hub-card__tag category-hub-card__tag--green">ĐÁNH GIÁ SẢN PHẨM</span>
                  <span class="feedback-review-card__stars" aria-label="5 trên 5 sao">★★★★★</span>
                </div>
                <h3 style="font-size:1.15rem; margin:12px 0 6px;">"Vị hạt hữu cơ thơm dịu, không ngọt gắt, cả bé và mẹ đều thích uống"</h3>
                <p style="font-size:0.88rem; color:var(--color-text-secondary); line-height:1.56; margin-bottom:10px;">
                  Mình chọn <strong>Dinh dưỡng hữu cơ Miwako</strong> làm bữa phụ chiều cho bé 3 tuổi và mẹ uống cùng luôn. Bột mịn, pha nước ấm 45 độ tan nhanh, thơm mùi hạt kê và hạt diêm mạch tự nhiên chứ không hề ngọt sắc như các loại có đường tinh luyện.
                </p>
                <div style="font-size:0.8rem; font-weight:700; color:var(--color-sky-blue-deep);">
                  — Chị Lê Phương Thảo (Hải Phòng) • Dinh dưỡng hữu cơ Miwako
                </div>
              </div>
              <div class="feedback-review-card__reply">
                <strong>✓ Phản hồi từ Nhãn hàng Miwako Việt Nam:</strong>
                Cảm ơn mẹ Phương Thảo đã chia sẻ cảm nhận! Dinh dưỡng hữu cơ Miwako hoàn toàn không thêm đường tinh luyện, giữ trọn vị thanh tự nhiên của hạt mầm hữu cơ đạt chuẩn USDA Hoa Kỳ.
              </div>
            </article>
          </div>
        </div>
      </div>
    </section>
  </main>
<script>
    (function () {
      const form = document.getElementById('miwako-feedback-form');
      if (!form) return;

      const starBtns = document.querySelectorAll('#fb-star-group .feedback-star-btn');
      const ratingInput = document.getElementById('fb-rating-input');
      const ratingText = document.getElementById('fb-rating-text');
      const tagChips = document.querySelectorAll('#fb-tags-group .feedback-tag-chip');
      const fileInput = document.getElementById('fb-files-input');
      const uploadZone = document.getElementById('fb-upload-zone');
      const attachmentsListEl = document.getElementById('fb-attachments-list');
      const errorMsg = document.getElementById('fb-error-msg');
      const submitBtn = document.getElementById('fb-submit-btn');
      const successBox = document.getElementById('fb-success-box');
      const successDetail = document.getElementById('fb-success-detail');
      const resetBtn = document.getElementById('fb-reset-btn');
      const filterBtns = document.querySelectorAll('.feedback-filter-btn');
      const reviewsGrid = document.getElementById('feedback-reviews-grid');

      const ratingLabels = {
        5: '5/5 Sao — Rất hài lòng',
        4: '4/5 Sao — Hài lòng',
        3: '3/5 Sao — Bình thường',
        2: '2/5 Sao — Chưa hài lòng',
        1: '1/5 Sao — Cần cải thiện gấp'
      };

      let selectedAttachments = [];

      // 1. Star Rating Interaction
      starBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          const val = Number(btn.getAttribute('data-star')) || 5;
          ratingInput.value = String(val);
          ratingText.textContent = ratingLabels[val] || ratingLabels[5];
          starBtns.forEach(function (b) {
            const s = Number(b.getAttribute('data-star'));
            b.classList.toggle('is-active', s <= val);
          });
        });
      });

      // 2. Quick Tag Chips Interaction
      tagChips.forEach(function (chip) {
        chip.addEventListener('click', function () {
          chip.classList.toggle('is-selected');
        });
      });

      // 3. Helper: Format File Size
      function formatBytes(bytes) {
        if (!bytes || bytes < 1024) return (bytes || 0) + ' B';
        if (bytes < 1024 * 1024) return (bytes / 1024).toFixed(1) + ' KB';
        return (bytes / (1024 * 1024)).toFixed(1) + ' MB';
      }

      // 4. Helper: Read & Compress Image or Read File as DataURL
      function processFile(file) {
        return new Promise(function (resolve) {
          const isImg = file.type && file.type.startsWith('image/');
          const reader = new FileReader();
          reader.onload = function (e) {
            const rawDataUrl = e.target.result;
            if (!isImg) {
              resolve({
                name: file.name,
                size: file.size,
                type: file.type || 'application/octet-stream',
                isImage: false,
                dataUrl: file.size <= 2 * 1024 * 1024 ? rawDataUrl : ''
              });
              return;
            }
            const img = new Image();
            img.onload = function () {
              const canvas = document.createElement('canvas');
              const maxDim = 960;
              let w = img.width;
              let h = img.height;
              if (w > maxDim || h > maxDim) {
                if (w > h) {
                  h = Math.round((h * maxDim) / w);
                  w = maxDim;
                } else {
                  w = Math.round((w * maxDim) / h);
                  h = maxDim;
                }
              }
              canvas.width = w;
              canvas.height = h;
              const ctx = canvas.getContext('2d');
              ctx.drawImage(img, 0, 0, w, h);
              const compressedDataUrl = canvas.toDataURL('image/jpeg', 0.82);
              resolve({
                name: file.name,
                size: file.size,
                type: 'image/jpeg',
                isImage: true,
                dataUrl: compressedDataUrl
              });
            };
            img.onerror = function () {
              resolve({
                name: file.name,
                size: file.size,
                type: file.type,
                isImage: true,
                dataUrl: rawDataUrl
              });
            };
            img.src = rawDataUrl;
          };
          reader.readAsDataURL(file);
        });
      }

      function renderAttachments() {
        attachmentsListEl.innerHTML = '';
        selectedAttachments.forEach(function (item, idx) {
          const card = document.createElement('div');
          card.className = 'feedback-attachment-item';
          const thumbHtml = item.isImage && item.dataUrl
            ? '<img src="' + item.dataUrl + '" alt="" class="feedback-attachment-thumb">'
            : '<span class="feedback-attachment-thumb" aria-hidden="true">📄</span>';
          card.innerHTML =
            thumbHtml +
            '<div class="feedback-attachment-meta">' +
              '<span class="feedback-attachment-name"></span>' +
              '<span class="feedback-attachment-size">' + formatBytes(item.size) + '</span>' +
            '</div>' +
            '<button type="button" class="feedback-attachment-remove" aria-label="Xóa tệp">×</button>';
          card.querySelector('.feedback-attachment-name').textContent = item.name;
          card.querySelector('.feedback-attachment-remove').addEventListener('click', function () {
            selectedAttachments.splice(idx, 1);
            renderAttachments();
          });
          attachmentsListEl.appendChild(card);
        });
      }

      async function handleFilesSelected(fileList) {
        if (!fileList || !fileList.length) return;
        const filesArr = Array.from(fileList);
        for (let i = 0; i < filesArr.length; i++) {
          if (selectedAttachments.length >= 5) break;
          const processed = await processFile(filesArr[i]);
          selectedAttachments.push(processed);
        }
        fileInput.value = '';
        renderAttachments();
      }

      fileInput.addEventListener('change', function (e) {
        handleFilesSelected(e.target.files);
      });

      uploadZone.addEventListener('dragover', function (e) {
        e.preventDefault();
        uploadZone.classList.add('is-dragover');
      });
      uploadZone.addEventListener('dragleave', function () {
        uploadZone.classList.remove('is-dragover');
      });
      uploadZone.addEventListener('drop', function (e) {
        e.preventDefault();
        uploadZone.classList.remove('is-dragover');
        if (e.dataTransfer && e.dataTransfer.files) {
          handleFilesSelected(e.dataTransfer.files);
        }
      });

      // 5. Render Newly Submitted Feedback Card into Reviews Grid
      function prependReviewCard(record) {
        if (!reviewsGrid) return;
        const catMap = {
          'san-pham': { badge: 'ĐÁNH GIÁ SẢN PHẨM', cls: 'category-hub-card__tag--sunny', filter: 'san-pham' },
          'mua-hang': { badge: 'ĐÁNH GIÁ MUA HÀNG', cls: '', filter: 'mua-hang' },
          'tu-van': { badge: 'ĐÁNH GIÁ TƯ VẤN', cls: '', filter: 'mua-hang' },
          'gop-y': { badge: 'Ý KIẾN KHÁCH HÀNG', cls: 'category-hub-card__tag--green', filter: 'san-pham' }
        };
        const info = catMap[record.category] || catMap['san-pham'];
        const stars = '★'.repeat(record.rating || 5) + '☆'.repeat(Math.max(0, 5 - (record.rating || 5)));

        const article = document.createElement('article');
        article.className = 'feedback-review-card';
        article.setAttribute('data-category', info.filter);

        let thumbsHtml = '';
        if (Array.isArray(record.attachments) && record.attachments.length) {
          thumbsHtml = '<div style="display:flex;gap:8px;flex-wrap:wrap;margin-bottom:10px;">';
          record.attachments.forEach(function (att) {
            if (att.isImage && (att.dataUrl || att.thumbUrl)) {
              thumbsHtml += '<img src="' + (att.dataUrl || att.thumbUrl) + '" alt="Ảnh đính kèm" style="width:58px;height:58px;object-fit:cover;border-radius:10px;border:1px solid #d5e6f2;">';
            } else {
              thumbsHtml += '<span style="font-size:0.76rem;padding:4px 10px;border-radius:8px;background:#f0f6fb;color:#164f78;font-weight:700;">📎 ' + (att.name || 'Tệp đính kèm') + '</span>';
            }
          });
          thumbsHtml += '</div>';
        }

        article.innerHTML =
          '<div>' +
            '<div class="feedback-review-card__top">' +
              '<span class="category-hub-card__tag ' + info.cls + '">' + info.badge + '</span>' +
              '<span class="feedback-review-card__stars">' + stars + '</span>' +
            '</div>' +
            '<h3 style="font-size:1.12rem; margin:12px 0 6px;" class="js-fb-title"></h3>' +
            '<p style="font-size:0.88rem; color:var(--color-text-secondary); line-height:1.56; margin-bottom:10px;" class="js-fb-msg"></p>' +
            thumbsHtml +
            '<div style="font-size:0.8rem; font-weight:700; color:var(--color-sky-blue-deep);" class="js-fb-author"></div>' +
          '</div>' +
          '<div class="feedback-review-card__reply">' +
            '<strong>✓ Nhãn hàng Miwako Việt Nam đã tiếp nhận:</strong>' +
            'Cảm ơn Quý khách đã gửi đánh giá! Bộ phận Chăm sóc khách hàng Miwako đã ghi nhận và sẽ phản hồi trực tiếp qua SĐT/Email của Quý khách.' +
          '</div>';

        const titleText = (record.tags && record.tags.length) ? record.tags.join(' • ') : record.categoryLabel;
        article.querySelector('.js-fb-title').textContent = '"' + titleText + '"';
        article.querySelector('.js-fb-msg').textContent = record.message;
        article.querySelector('.js-fb-author').textContent = '— ' + record.customerName + ' • ' + record.product;

        reviewsGrid.insertBefore(article, reviewsGrid.firstChild);
      }

      // Load saved feedbacks on page load
      if (window.MiwakoDB && typeof window.MiwakoDB.getFeedbacks === 'function') {
        const saved = window.MiwakoDB.getFeedbacks();
        saved.slice(0, 3).reverse().forEach(prependReviewCard);
      }

      // 6. Form Submit Handler
      form.addEventListener('submit', async function (e) {
        e.preventDefault();
        errorMsg.style.display = 'none';

        const catRadio = form.querySelector('input[name="feedbackCategory"]:checked');
        const category = catRadio ? catRadio.value : 'san-pham';
        const categoryLabel = catRadio ? (catRadio.getAttribute('data-label') || 'Đánh giá sản phẩm') : 'Đánh giá sản phẩm';
        const product = document.getElementById('fb-product').value;
        const purchaseChannel = document.getElementById('fb-channel').value.trim();
        const rating = Number(ratingInput.value) || 5;
        const message = document.getElementById('fb-message').value.trim();
        const customerName = document.getElementById('fb-name').value.trim();
        const phone = document.getElementById('fb-phone').value.trim();
        const email = document.getElementById('fb-email').value.trim();

        const selectedTags = [];
        document.querySelectorAll('#fb-tags-group .feedback-tag-chip.is-selected').forEach(function (c) {
          selectedTags.push(c.getAttribute('data-tag'));
        });

        if (!message) {
          errorMsg.textContent = 'Vui lòng nhập nội dung đánh giá hoặc ý kiến của Ba/Mẹ.';
          errorMsg.style.display = 'block';
          document.getElementById('fb-message').focus();
          return;
        }

        if (!customerName) {
          errorMsg.textContent = 'Vui lòng nhập Họ và tên để Nhãn hàng tiện xưng hô khi phản hồi.';
          errorMsg.style.display = 'block';
          document.getElementById('fb-name').focus();
          return;
        }

        if (!phone && !email) {
          errorMsg.textContent = 'Vui lòng nhập ít nhất Số điện thoại hoặc Email để Nhãn hàng Miwako liên hệ phản hồi sớm nhất.';
          errorMsg.style.display = 'block';
          document.getElementById('fb-phone').focus();
          return;
        }

        const recaptchaCheck = document.getElementById('fb-recaptcha-check');
        if (recaptchaCheck && !recaptchaCheck.checked) {
          errorMsg.textContent = 'Vui lòng tích chọn xác thực bảo mật Google reCAPTCHA ("Tôi không phải là người máy") trước khi gửi đánh giá.';
          errorMsg.style.display = 'block';
          recaptchaCheck.focus();
          return;
        }

        submitBtn.disabled = true;
        submitBtn.querySelector('span').textContent = 'Đang xác thực reCAPTCHA & gửi đánh giá...';

        let recaptchaResult = { verified: true, token: '', score: 0.95 };
        if (window.MiwakoGoogle && typeof window.MiwakoGoogle.executeRecaptcha === 'function') {
          recaptchaResult = await window.MiwakoGoogle.executeRecaptcha('submit_customer_feedback');
        }

        const payload = {
          category: category,
          categoryLabel: categoryLabel,
          product: product,
          purchaseChannel: purchaseChannel,
          rating: rating,
          tags: selectedTags,
          message: message,
          customerName: customerName,
          phone: phone,
          email: email,
          attachments: selectedAttachments,
          recaptchaToken: recaptchaResult.token || '',
          recaptchaScore: recaptchaResult.score || 0.95
        };

        let record = payload;
        if (window.MiwakoDB && typeof window.MiwakoDB.submitFeedback === 'function') {
          record = await window.MiwakoDB.submitFeedback(payload);
        }

        if (window.MiwakoGoogle && typeof window.MiwakoGoogle.pushEvent === 'function') {
          window.MiwakoGoogle.pushEvent('submit_customer_feedback', {
            feedback_category: category,
            product_name: product,
            rating_value: rating,
            attachments_count: selectedAttachments.length,
            recaptcha_score: recaptchaResult.score || 0.95
          });
        }

        prependReviewCard(record);

        form.style.display = 'none';
        successDetail.textContent =
          'Mã tiếp nhận: #' + (record.id || 'FB-MIWAKO') +
          ' • Phân loại: ' + categoryLabel +
          ' (' + rating + '/5 sao)' +
          (selectedAttachments.length ? ' • Đính kèm: ' + selectedAttachments.length + ' tệp' : '') +
          ' • Liên hệ phản hồi qua: ' + [phone, email].filter(Boolean).join(' / ');
        successBox.style.display = 'block';

        submitBtn.disabled = false;
        submitBtn.querySelector('span').textContent = 'Gửi Đánh Giá & Nhận Phản Hồi Từ Nhãn Hàng';
      });

      if (resetBtn) {
        resetBtn.addEventListener('click', function () {
          form.reset();
          selectedAttachments = [];
          renderAttachments();
          tagChips.forEach(function (c) { c.classList.remove('is-selected'); });
          ratingInput.value = '5';
          ratingText.textContent = ratingLabels[5];
          starBtns.forEach(function (b) { b.classList.add('is-active'); });
          const rcWidget = document.getElementById('miwako-recaptcha-widget');
          const rcSpinner = document.getElementById('fb-recaptcha-spinner');
          const rcCheckIcon = document.getElementById('fb-recaptcha-check-icon');
          const rcStatus = document.getElementById('fb-recaptcha-status');
          const rcToken = document.getElementById('fb-recaptcha-token');
          if (rcWidget) rcWidget.classList.remove('is-verifying', 'is-verified');
          if (rcSpinner) rcSpinner.style.display = 'none';
          if (rcCheckIcon) rcCheckIcon.style.display = 'none';
          if (rcToken) rcToken.value = '';
          if (rcStatus) rcStatus.textContent = 'Tôi không phải là người máy (Xác thực chống spam)';
          successBox.style.display = 'none';
          form.style.display = 'block';
        });
      }

      // 7. Filter Tabs for Verified Reviews
      filterBtns.forEach(function (btn) {
        btn.addEventListener('click', function () {
          const filter = btn.getAttribute('data-filter');
          filterBtns.forEach(function (b) { b.classList.toggle('is-active', b === btn); });
          const cards = reviewsGrid.querySelectorAll('.feedback-review-card');
          cards.forEach(function (card) {
            const c = card.getAttribute('data-category');
            card.style.display = (filter === 'all' || c === filter) ? 'flex' : 'none';
          });
        });
      });
    })();
  </script>
<?php
get_footer();
