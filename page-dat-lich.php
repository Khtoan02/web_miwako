<?php
/**
 * Template Name: Đặt Lịch & Liên Hệ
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
          <span class="seo-breadcrumb__current" aria-current="page">Liên hệ tư vấn &amp; Thông tin công bố</span>
        </li>
      </ol>
    </nav>
    <section class="hero" aria-labelledby="contact-title">
      <div class="container">
        <div class="section-header section-header--center reveal is-visible" style="margin-bottom:32px;">
          <span class="eyebrow eyebrow--yellow">KÊNH LIÊN HỆ CHÍNH THỨC MIWAKO VIỆT NAM</span>
          <h1 id="contact-title" class="hero__title">LIÊN HỆ TƯ VẤN &amp; <span class="hero__title-highlight">CHĂM SÓC KHÁCH HÀNG</span></h1>
          <p class="hero__desc" style="margin-inline:auto;">
            Ba mẹ có thể kết nối trực tiếp với đội ngũ <strong>Miwako Việt Nam</strong> qua số điện thoại tư vấn mua hàng, Email chăm sóc khách hàng, Fanpage Facebook chính thức hoặc Zalo mà không cần điền bất kỳ biểu mẫu nào.
          </p>
        </div>

        <!-- 4 PROMINENT DIRECT CONTACT CARDS (ZERO FORMS) -->
        <div class="contact-channels-grid reveal is-visible" aria-label="Các kênh liên hệ chính thức Miwako Việt Nam">
          <!-- 1. SĐT Tư Vấn Mua Hàng -->
          <a href="tel:0869858268" class="contact-channel-card contact-channel-card--sunny">
            <div>
              <div class="contact-channel-card__head" style="margin-bottom:14px;">
                <span class="contact-channel-card__icon contact-channel-card__icon--sunny" aria-hidden="true">
                  <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"></path>
                  </svg>
                </span>
                <span class="contact-channel-card__badge contact-channel-card__badge--sunny">HOTLINE MUA HÀNG</span>
              </div>
              <h2 class="contact-channel-card__label">SĐT TƯ VẤN MUA HÀNG</h2>
              <div class="contact-channel-card__value">0869 858 268</div>
              <p class="contact-channel-card__desc">
                Tư vấn trực tiếp dòng sản phẩm phù hợp với độ tuổi, cơ địa của bé và hướng dẫn đặt mua chính hãng.
              </p>
            </div>
            <span class="contact-channel-card__cta">
              <span>Gọi ngay: 0869 858 268</span>
              <span aria-hidden="true">↗</span>
            </span>
          </a>

          <!-- 2. Email CSKH -->
          <a href="mailto:Cskh.miwako@gmail.com" class="contact-channel-card contact-channel-card--green">
            <div>
              <div class="contact-channel-card__head" style="margin-bottom:14px;">
                <span class="contact-channel-card__icon contact-channel-card__icon--green" aria-hidden="true">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/icons/social-email.webp?v=20261023v22' ) ); ?>" alt="" width="30" height="30">
                </span>
                <span class="contact-channel-card__badge contact-channel-card__badge--green">HỖ TRỢ EMAIL</span>
              </div>
              <h2 class="contact-channel-card__label">EMAIL CHĂM SÓC KHÁCH HÀNG</h2>
              <div class="contact-channel-card__value">Cskh.miwako@gmail.com</div>
              <p class="contact-channel-card__desc">
                Tiếp nhận câu hỏi chuyên sâu về dinh dưỡng hữu cơ, hồ sơ chất lượng và hỗ trợ khách hàng, đối tác.
              </p>
            </div>
            <span class="contact-channel-card__cta">
              <span>Gửi Email ngay</span>
              <span aria-hidden="true">↗</span>
            </span>
          </a>

          <!-- 3. Facebook Official -->
          <a href="https://www.facebook.com/miwakovietnam.official/" target="_blank" rel="noopener" class="contact-channel-card">
            <div>
              <div class="contact-channel-card__head" style="margin-bottom:14px;">
                <span class="contact-channel-card__icon" aria-hidden="true">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/icons/social-facebook.webp?v=20261023v22' ) ); ?>" alt="" width="30" height="30">
                </span>
                <span class="contact-channel-card__badge">FANPAGE CHÍNH THỨC</span>
              </div>
              <h2 class="contact-channel-card__label">FACEBOOK MIWAKO VIỆT NAM</h2>
              <div class="contact-channel-card__value">@miwakovietnam.official</div>
              <p class="contact-channel-card__desc">
                Fanpage chính thức: <strong>facebook.com/miwakovietnam.official</strong> — cập nhật kiến thức dinh dưỡng hạt mầm hữu cơ mỗi ngày.
              </p>
            </div>
            <span class="contact-channel-card__cta">
              <span>Mở Fanpage Facebook</span>
              <span aria-hidden="true">↗</span>
            </span>
          </a>

          <!-- 4. Zalo Tư Vấn -->
          <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="contact-channel-card">
            <div>
              <div class="contact-channel-card__head" style="margin-bottom:14px;">
                <span class="contact-channel-card__icon" aria-hidden="true">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/icons/social-zalo.webp?v=20261023v22' ) ); ?>" alt="" width="30" height="30">
                </span>
                <span class="contact-channel-card__badge">TƯ VẤN TRỰC TUYẾN</span>
              </div>
              <h2 class="contact-channel-card__label">KÊNH ZALO ĐỒNG HÀNH 1:1</h2>
              <div class="contact-channel-card__value">Zalo Miwako Việt Nam</div>
              <p class="contact-channel-card__desc">
                Đồng hành cùng ba mẹ xây dựng thực đơn hạt hữu cơ cho bé dị ứng đạm bò (CMPA), bất dung nạp Lactose.
              </p>
            </div>
            <span class="contact-channel-card__cta">
              <span>Nhắn tin qua Zalo</span>
              <span aria-hidden="true">↗</span>
            </span>
          </a>
        </div>

        <div class="authenticity-grid">
          <div class="authenticity-card reveal is-visible">
            <span class="eyebrow eyebrow--green">NHẬN BIẾT SẢN PHẨM CHÍNH HÃNG</span>
            <h2 style="font-size:1.65rem;margin-bottom:14px;">NGUỒN GỐC RÕ RÀNG &amp; MINH BẠCH THÔNG TIN</h2>
            <p style="color:var(--color-text-secondary);margin-bottom:18px;">
              Mỗi lon <strong>Dinh dưỡng hữu cơ Miwako</strong> (kèm <strong>Bản tự công bố sản phẩm</strong>) và <strong>Dinh dưỡng công thức hữu cơ Miwako A+</strong> (kèm <strong>Bản công bố sản phẩm</strong>) nhập khẩu chính ngạch tại Việt Nam đều có nhãn phụ tiếng Việt rõ ràng, giúp ba mẹ hoàn toàn an tâm khi đồng hành cùng con.
            </p>

            <div class="art-bezel" style="margin-bottom:20px;">
              <div class="art-bezel__inner" style="padding:18px; background:#FFFDF8;">
                <div style="display:flex; align-items:center; justify-content:space-around; gap:16px; flex-wrap:wrap;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako.webp' ) ); ?>" alt="Lon Miwako chính hãng" width="140" height="150" style="height:130px; width:auto; object-fit:contain;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako-a-plus.webp' ) ); ?>" alt="Lon Miwako A+ chính hãng" width="140" height="150" style="height:130px; width:auto; object-fit:contain;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-health-brand.webp?v=20261023v22' ) ); ?>" alt="Asia Pacific Super Health Brand" width="110" height="110" style="height:105px; width:auto; object-fit:contain;">
                </div>
              </div>
            </div>

            <div class="freefrom-mini-strip" style="display:grid; grid-template-columns:repeat(6, 1fr); gap:10px; padding:16px; border-radius:20px; background:#FFFFFF; margin-bottom:20px; align-items:center;">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-dairy.webp?v=20261023v22' ) ); ?>" alt="No Added Dairy" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-lactose.webp?v=20261023v22' ) ); ?>" alt="No Added Lactose" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-gluten.webp?v=20261023v22' ) ); ?>" alt="No Added Gluten" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-soy.webp?v=20261023v22' ) ); ?>" alt="No Added Soy" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-vegan.webp?v=20261023v22' ) ); ?>" alt="100% Vegan" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-non-gmo.webp?v=20261023v22' ) ); ?>" alt="Non-GMO" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
            </div>

            <div style="display:flex;flex-wrap:wrap;gap:12px;">
              <a href="https://drive.google.com/file/d/1uQc18biNd6Yfw6cq32k9QAtRF247rU5k/view" target="_blank" rel="noopener" class="btn btn--outline">
                📄 Bản tự công bố Miwako
              </a>
              <a href="https://drive.google.com/file/d/1IiShj06_KwHANPHp41j4aC8J0YSSTDN3/view" target="_blank" rel="noopener" class="btn btn--outline">
                📄 Bản công bố Miwako A+
              </a>
            </div>
          </div>

          <div class="authenticity-card reveal is-visible" style="display:flex; flex-direction:column; justify-content:space-between;">
            <div>
              <span class="eyebrow eyebrow--sky">THÔNG TIN LIÊN HỆ TRỰC TIẾP</span>
              <h2 style="font-size:1.65rem;margin-bottom:10px;">TỔNG HỢP KÊNH HỖ TRỢ CHÍNH THỨC</h2>
              <p style="color:var(--color-text-secondary);margin-bottom:20px;">
                Chuyên trang <strong>Miwako Việt Nam</strong> kết nối trực tiếp cùng ba mẹ qua các kênh chính thức dưới đây (không sử dụng biểu mẫu thu thập dữ liệu cá nhân):
              </p>

              <div style="display:grid; gap:12px; margin-bottom:24px;">
                <div style="padding:15px 18px; border-radius:18px; background:#FFFDF6; border:1px solid rgba(242,189,75,0.35);">
                  <strong style="display:block; margin-bottom:4px; color:#7A4F08;">📞 SĐT tư vấn mua hàng: <a href="tel:0869858268" style="color:#1E6FA8; text-decoration:underline;">0869 858 268</a></strong>
                  <p style="font-size:0.88rem; color:var(--color-text-secondary); margin:0;">Gọi trực tiếp để được tư vấn chọn sản phẩm phù hợp và hỗ trợ đặt hàng nhanh chóng.</p>
                </div>
                <div style="padding:15px 18px; border-radius:18px; background:#F5F9F4; border:1px solid rgba(117,172,102,0.3);">
                  <strong style="display:block; margin-bottom:4px; color:#25521A;">✉️ Email chăm sóc khách hàng: <a href="mailto:Cskh.miwako@gmail.com" style="color:#1E6FA8; text-decoration:underline;">Cskh.miwako@gmail.com</a></strong>
                  <p style="font-size:0.88rem; color:var(--color-text-secondary); margin:0;">Giải đáp thông tin chi tiết về sản phẩm, chứng nhận hữu cơ và hợp tác phân phối.</p>
                </div>
                <div style="padding:15px 18px; border-radius:18px; background:#F3F8FC; border:1px solid rgba(114,174,216,0.3);">
                  <strong style="display:block; margin-bottom:4px; color:#164F78;">🌐 Facebook chính thức: <a href="https://www.facebook.com/miwakovietnam.official/" target="_blank" rel="noopener" style="color:#1E6FA8; text-decoration:underline;">facebook.com/miwakovietnam.official</a></strong>
                  <p style="font-size:0.88rem; color:var(--color-text-secondary); margin:0;">Theo dõi hoạt động thương hiệu, cẩm nang chăm sóc bé và nhắn tin trực tiếp qua Fanpage.</p>
                </div>
              </div>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:12px;">
              <a href="tel:0869858268" class="btn btn--sunny" style="flex:1;">
                <span>📞 Gọi 0869 858 268</span>
                <span class="btn__icon-circle" aria-hidden="true">↗</span>
              </a>
              <a href="<?php echo esc_url( miwako_page_url( 'danh-gia' ) ); ?>" class="btn btn--primary" style="flex:1;">
                <span>⭐ Gửi đánh giá &amp; Feedback</span>
                <span class="btn__icon-circle" aria-hidden="true">→</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php
get_footer();
