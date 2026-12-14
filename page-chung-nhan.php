<?php
/**
 * Template Name: Chứng Nhận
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
          <span class="seo-breadcrumb__current" aria-current="page">Chứng nhận Quốc tế & Giải thưởng</span>
        </li>
      </ol>
    </nav>
    <!-- HERO SECTION — CERTIFICATIONS & SYMBOLS OVERVIEW -->
    <section class="hero" aria-labelledby="cert-hero-title">
      <div class="container hero__grid">
        <div class="hero__content reveal is-visible">
          <span class="eyebrow eyebrow--green">BẢO CHỨNG CHẤT LƯỢNG TOÀN CẦU</span>
          <h1 id="cert-hero-title" class="hero__title">
            GIẢI MÃ CÁC <span class="hero__title-highlight">CHỨNG NHẬN &amp; BIỂU TƯỢNG</span> TRÊN MỖI LON MIWAKO
          </h1>
          <p class="hero__desc">
            Đằng sau mỗi biểu tượng in trên lon <strong>Miwako</strong> và <strong>Miwako A+</strong> là những tiêu chuẩn kiểm định khắt khe từ Hoa Kỳ, Malaysia và khu vực Châu Á – Thái Bình Dương nhằm bảo vệ sự an toàn tuyệt đối cho bé yêu.
          </p>

          <div class="hero__actions">
            <a href="#ba-chung-nhan-lon" class="btn btn--primary">
              <span>Xem 3 chứng nhận quốc tế</span>
              <span class="btn__icon-circle" aria-hidden="true">↓</span>
            </a>
            <a href="#bo-bieu-tuong-6-khong" class="btn btn--sunny">
              <span>Giải mã 6 biểu tượng an toàn</span>
              <span class="btn__icon-circle" aria-hidden="true">↓</span>
            </a>
          </div>

          <div class="hero__badge-strip">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-usda-organic.webp?v=20261023v22' ) ); ?>" alt="USDA Organic" width="46" height="46" fetchpriority="high" decoding="async">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-gmp-certified.webp?v=20261023v22' ) ); ?>" alt="GMP Certified" width="46" height="46" decoding="async">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-health-brand.webp?v=20261023v22' ) ); ?>" alt="Asia Pacific Super Health Brand" width="46" height="46" decoding="async">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-dairy.webp?v=20261023v22' ) ); ?>" alt="No Added Dairy" width="42" height="42" decoding="async">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-lactose.webp?v=20261023v22' ) ); ?>" alt="No Added Lactose" width="42" height="42" decoding="async">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-vegan.webp?v=20261023v22' ) ); ?>" alt="Vegan" width="42" height="42" decoding="async">
          </div>
        </div>

        <div class="reveal is-visible">
          <div class="art-bezel">
            <div class="art-bezel__inner" style="padding: clamp(22px, 3vw, 34px); background: var(--grad-lookbook-dream); text-align:center;">
              <div class="site-logo" style="margin:0 auto 12px;">
                <img
                  src="<?php echo esc_url( miwako_asset_url( 'images/logos/logo-miwako.webp' ) ); ?>"
                  alt="MIWAKO"
                  width="150"
                  height="40"
                  style="height:26px; width:auto;"
                >
              </div>
              <p class="caption" style="letter-spacing:0.08em; text-transform:uppercase; color:#1A5276; margin-bottom:18px;">
                DINH DƯỠNG HỮU CƠ CHUẨN USDA
              </p>
              <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:12px; margin-bottom:14px;">
                <div style="background:#FFFDF7; border-radius:18px; padding:16px 10px;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-usda-organic.webp?v=20261023v22' ) ); ?>" alt="USDA Organic" width="68" height="68" style="height:64px; width:auto; margin:0 auto 8px;">
                  <strong style="font-size:0.84rem; display:block;">USDA Organic</strong>
                  <span style="font-size:0.75rem; color:var(--color-text-secondary);">Hoa Kỳ</span>
                </div>
                <div style="background:#FFFDF7; border-radius:18px; padding:16px 10px;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-gmp-certified.webp?v=20261023v22' ) ); ?>" alt="GMP Certified" width="68" height="68" style="height:64px; width:auto; margin:0 auto 8px;">
                  <strong style="font-size:0.84rem; display:block;">GMP Certified</strong>
                  <span style="font-size:0.75rem; color:var(--color-text-secondary);">Bộ Y Tế Malaysia</span>
                </div>
                <div style="background:#FFFDF7; border-radius:18px; padding:16px 10px;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-health-brand.webp?v=20261023v22' ) ); ?>" alt="Super Health Brand" width="68" height="68" style="height:64px; width:auto; margin:0 auto 8px;">
                  <strong style="font-size:0.84rem; display:block;">Health Brand</strong>
                  <span style="font-size:0.75rem; color:var(--color-text-secondary);">Châu Á – TBD</span>
                </div>
              </div>
              <div class="freefrom-mini-strip" style="background:#FFFFFF; border-radius:20px; padding:16px 14px; display:grid; grid-template-columns:repeat(6, 1fr); gap:10px; align-items:center;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-dairy.webp?v=20261023v22' ) ); ?>" alt="No Added Dairy" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-lactose.webp?v=20261023v22' ) ); ?>" alt="No Added Lactose" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-gluten.webp?v=20261023v22' ) ); ?>" alt="No Added Gluten" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-soy.webp?v=20261023v22' ) ); ?>" alt="No Added Soy" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-vegan.webp?v=20261023v22' ) ); ?>" alt="100% Vegan" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-non-gmo.webp?v=20261023v22' ) ); ?>" alt="Non-GMO" width="56" height="56" style="width:100%; max-width:54px; height:auto; margin:0 auto;">
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- SECTION 1: 3 STORY-STYLE CERTIFICATION BOARDS (USDA, GMP, ASIA PACIFIC) -->
    <section id="ba-chung-nhan-lon" class="section section--white" aria-labelledby="three-certs-heading">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--sky">3 BẢO CHỨNG UY TÍN HÀNG ĐẦU</span>
          <h2 id="three-certs-heading">Ý NGHĨA CÁC CHỨNG NHẬN &amp; GIẢI THƯỞNG QUỐC TẾ</h2>
          <p class="text-body-lg">
            Mỗi chứng nhận là một cam kết minh bạch về nguồn nguyên liệu hữu cơ, dây chuyền sản xuất chuẩn y tế và sự tin dùng của hàng triệu gia đình.
          </p>
        </div>

        <div class="cert-boards-grid">
          <!-- BOARD 1: USDA ORGANIC -->
          <article class="cert-story-board reveal" id="usda-organic">
            <div class="cert-story-board__head">
              <div class="cert-story-board__badge">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-usda-organic.webp?v=20261023v22' ) ); ?>" alt="Chứng nhận Hữu cơ USDA Organic" width="92" height="92">
              </div>
              <div>
                <h3 class="cert-story-board__title">CHỨNG NHẬN HỮU CƠ USDA ORGANIC</h3>
                <p class="cert-story-board__subtitle">Chứng nhận do Bộ Nông nghiệp Hoa Kỳ (USDA) cấp</p>
              </div>
            </div>

            <div class="cert-story-board__body">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-usda-organic.webp?v=20261023v22' ) ); ?>" alt="" aria-hidden="true" class="cert-story-board__watermark">
              <p class="cert-story-board__intro">
                Xác nhận sản phẩm nông nghiệp được sản xuất và chế biến theo các tiêu chuẩn hữu cơ nghiêm ngặt:
              </p>

              <div class="cert-criteria-list">
                <div class="cert-criteria-item">
                  <strong>Tiêu chuẩn khắt khe:</strong>
                  <p>Chứng nhận uy tín và được công nhận rộng rãi trên toàn cầu.</p>
                </div>
                <div class="cert-criteria-item">
                  <strong>Yêu cầu về thành phần:</strong>
                  <p>Sản phẩm phải có ít nhất 95% thành phần hữu cơ mới được sử dụng logo USDA Organic.</p>
                </div>
                <div class="cert-criteria-item">
                  <strong>Nghiêm cấm hóa chất:</strong>
                  <p>Không được phép chứa các hóa chất độc hại, thuốc trừ sâu, phân bón hóa học, chất bảo quản tổng hợp và các chất phụ gia khác.</p>
                </div>
                <div class="cert-criteria-item">
                  <strong>Bảo vệ môi trường:</strong>
                  <p>Quá trình sản xuất hữu cơ phải đảm bảo bảo vệ tài nguyên thiên nhiên, bảo tồn đa dạng sinh học và tuân thủ các tiêu chuẩn về quản lý môi trường.</p>
                </div>
                <div class="cert-criteria-item">
                  <strong>Lợi ích cho người tiêu dùng:</strong>
                  <p>Chứng nhận USDA Organic mang lại sự an tâm cho cha mẹ về nguồn gốc, chất lượng và độ an toàn của sản phẩm cho bé.</p>
                </div>
              </div>
            </div>
          </article>

          <!-- BOARD 2: GMP CERTIFIED -->
          <article class="cert-story-board reveal" id="gmp-certified">
            <div class="cert-story-board__head">
              <div class="cert-story-board__badge">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-gmp-certified.webp?v=20261023v22' ) ); ?>" alt="Chứng nhận GMP" width="92" height="92">
              </div>
              <div>
                <h3 class="cert-story-board__title">CHỨNG NHẬN GMP</h3>
                <p class="cert-story-board__subtitle"><em>(Good Manufacturing Practice)</em> — Chứng nhận tiêu chuẩn thực hành sản xuất tốt</p>
              </div>
            </div>

            <div class="cert-story-board__body">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-gmp-certified.webp?v=20261023v22' ) ); ?>" alt="" aria-hidden="true" class="cert-story-board__watermark">
              <p class="cert-story-board__intro">
                Đảm bảo chất lượng, an toàn và hiệu quả của sản phẩm trong suốt quá trình sản xuất, chế biến:
              </p>

              <div class="cert-criteria-list">
                <div class="cert-criteria-item">
                  <strong>Đảm bảo chất lượng sản phẩm:</strong>
                  <p>Kiểm soát chất lượng sản phẩm một cách hiệu quả, từ khâu nguyên liệu đầu vào, quy trình sản xuất, đóng gói đến phân phối.</p>
                </div>
                <div class="cert-criteria-item">
                  <strong>Nâng cao uy tín doanh nghiệp:</strong>
                  <p>Việc đạt chứng nhận GMP chứng minh rằng nhà máy sản xuất tuân thủ các tiêu chuẩn quốc tế, tạo niềm tin vững chắc cho khách hàng và đối tác.</p>
                </div>
                <div class="cert-criteria-item">
                  <strong>Tuân thủ quy định pháp luật:</strong>
                  <p>Ở nhiều quốc gia, GMP là tiêu chuẩn bắt buộc đối với các ngành sản xuất trọng yếu, đặc biệt là trong lĩnh vực dược phẩm, thực phẩm dinh dưỡng và thiết bị y tế.</p>
                </div>
                <div class="cert-criteria-item">
                  <strong>Mục tiêu cốt lõi của GMP:</strong>
                  <p>Đảm bảo sản phẩm cuối cùng đạt tiêu chuẩn chất lượng, vệ sinh, an toàn và hiệu quả đồng nhất trên từng lô sản xuất, đồng thời giảm thiểu tối đa rủi ro nhiễm chéo.</p>
                </div>
              </div>
            </div>
          </article>

          <!-- BOARD 3: ASIA PACIFIC SUPER HEALTH BRAND -->
          <article class="cert-story-board reveal" id="super-health-brand">
            <div class="cert-story-board__head">
              <div class="cert-story-board__badge">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-health-brand.webp?v=20261023v22' ) ); ?>" alt="Asia Pacific Super Health Brand" width="92" height="92">
              </div>
              <div>
                <h3 class="cert-story-board__title">ASIA PACIFIC SUPER HEALTH BRAND</h3>
                <p class="cert-story-board__subtitle">Giải thưởng thương hiệu uy tín về chăm sóc sức khỏe tại Châu Á – Thái Bình Dương</p>
              </div>
            </div>

            <div class="cert-story-board__body">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-health-brand.webp?v=20261023v22' ) ); ?>" alt="" aria-hidden="true" class="cert-story-board__watermark">
              <p class="cert-story-board__intro">
                Giải thưởng này được trao cho những thương hiệu được khách hàng tin dùng, được giới chuyên gia đánh giá cao và có những sản phẩm chất lượng, góp phần nâng cao sức khỏe cộng đồng:
              </p>

              <div class="cert-criteria-list">
                <div class="cert-criteria-item">
                  <strong>Chất lượng sản phẩm/dịch vụ:</strong>
                  <p>Sản phẩm phải đáp ứng các tiêu chuẩn chất lượng cao, an toàn và hiệu quả rõ rệt.</p>
                </div>
                <div class="cert-criteria-item">
                  <strong>Độ tin cậy:</strong>
                  <p>Thương hiệu phải có uy tín lâu năm, được các bậc phụ huynh tin dùng và đánh giá cao.</p>
                </div>
                <div class="cert-criteria-item">
                  <strong>Sự đổi mới:</strong>
                  <p>Thương hiệu tiên phong áp dụng công nghệ mới (như công nghệ ủ nảy mầm hạt hữu cơ giàu GABA) để mang lại lợi ích tốt hơn cho trẻ nhỏ.</p>
                </div>
                <div class="cert-criteria-item">
                  <strong>Sự hài lòng của khách hàng:</strong>
                  <p>Khách hàng đánh giá cao chất lượng dinh dưỡng, hương vị tự nhiên và trải nghiệm sử dụng.</p>
                </div>
                <div class="cert-criteria-item">
                  <strong>Đóng góp cho cộng đồng:</strong>
                  <p>Thương hiệu có những đóng góp tích cực cho việc nâng cao sức khỏe thế hệ tương lai.</p>
                </div>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- SECTION 2: DECODING THE 6 FREE-FROM & VEGAN SYMBOLS ON PACKAGING -->
    <section id="bo-bieu-tuong-6-khong" class="section section--natural" aria-labelledby="symbols-heading">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--green">HỆ THỐNG BIỂU TƯỢNG TRÊN BAO BÌ</span>
          <h2 id="symbols-heading">GIẢI MÃ 6 BIỂU TƯỢNG "FREE-FROM &amp; THUẦN THỰC VẬT"</h2>
          <p class="text-body-lg">
            Trên mỗi lon <strong>Miwako</strong> và <strong>Miwako A+</strong>, cha/mẹ sẽ bắt gặp 6 biểu tượng màu sắc đặc trưng. Dưới đây là ý nghĩa cụ thể của từng biểu tượng đối với sức khỏe của con:
          </p>
        </div>

        <div class="symbol-decoder-grid">
          <!-- Symbol 1: No Added Dairy -->
          <article class="symbol-card reveal">
            <div class="symbol-card__top">
              <div class="symbol-card__icon">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-dairy.webp?v=20261023v22' ) ); ?>" alt="No Added Dairy" width="56" height="56">
              </div>
              <div>
                <span class="eyebrow eyebrow--sky" style="margin-bottom:4px; padding:3px 10px; font-size:0.72rem;">Biểu tượng Xanh Dương</span>
                <h3>NO ADDED DAIRY</h3>
                <p class="caption" style="color:var(--color-text-secondary);">Không chứa thành phần từ sữa động vật</p>
              </div>
            </div>
            <p style="font-size:0.94rem; color:var(--color-text-secondary);">
              Hoàn toàn không chứa Casein và Whey từ đạm sữa bò. Đây là giải pháp an toàn tuyệt đối cho trẻ bị <strong>dị ứng đạm sữa bò (CMPA)</strong>, giúp bé chấm dứt tình trạng nổi mẩn đỏ, chàm sữa, khò khè hoặc rối loạn tiêu hóa do đạm động vật.
            </p>
          </article>

          <!-- Symbol 2: No Added Lactose -->
          <article class="symbol-card reveal">
            <div class="symbol-card__top">
              <div class="symbol-card__icon">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-lactose.webp?v=20261023v22' ) ); ?>" alt="No Added Lactose" width="56" height="56">
              </div>
              <div>
                <span class="eyebrow eyebrow--sky" style="margin-bottom:4px; padding:3px 10px; font-size:0.72rem;">Biểu tượng Xanh Ngọc</span>
                <h3>NO ADDED LACTOSE</h3>
                <p class="caption" style="color:var(--color-text-secondary);">Không chứa đường Lactose</p>
              </div>
            </div>
            <p style="font-size:0.94rem; color:var(--color-text-secondary);">
              Trẻ thiếu hụt enzyme Lactase khi uống sữa thông thường rất dễ bị sôi bụng, đầy hơi, tiêu chảy phân chua. Nhờ 100% nguồn gốc từ hạt thực vật tự nhiên, Miwako không chứa Lactose, giúp chiếc bụng nhỏ luôn êm ái.
            </p>
          </article>

          <!-- Symbol 3: No Added Gluten -->
          <article class="symbol-card reveal">
            <div class="symbol-card__top">
              <div class="symbol-card__icon">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-gluten.webp?v=20261023v22' ) ); ?>" alt="No Added Gluten" width="56" height="56">
              </div>
              <div>
                <span class="eyebrow eyebrow--yellow" style="margin-bottom:4px; padding:3px 10px; font-size:0.72rem;">Biểu tượng Nâu Đất</span>
                <h3>NO ADDED GLUTEN</h3>
                <p class="caption" style="color:var(--color-text-secondary);">Không chứa protein Gluten</p>
              </div>
            </div>
            <p style="font-size:0.94rem; color:var(--color-text-secondary);">
              Gluten là loại protein có trong lúa mì, lúa mạch dễ gây kích ứng niêm mạc ruột ở trẻ nhỏ. Thay vì dùng ngũ cốc chứa Gluten, Miwako sử dụng <strong>Hạt Diêm Mạch</strong>, <strong>Hạt Kê</strong> và <strong>Gạo Lứt</strong> tự nhiên hoàn toàn không chứa Gluten.
            </p>
          </article>

          <!-- Symbol 4: No Added Soy -->
          <article class="symbol-card reveal">
            <div class="symbol-card__top">
              <div class="symbol-card__icon">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-soy.webp?v=20261023v22' ) ); ?>" alt="No Added Soy" width="56" height="56">
              </div>
              <div>
                <span class="eyebrow eyebrow--yellow" style="margin-bottom:4px; padding:3px 10px; font-size:0.72rem;">Biểu tượng Cam Ấm</span>
                <h3>NO ADDED SOY</h3>
                <p class="caption" style="color:var(--color-text-secondary);">Không chứa Đậu nành</p>
              </div>
            </div>
            <p style="font-size:0.94rem; color:var(--color-text-secondary);">
              Nhiều trẻ dị ứng đạm bò cũng đồng thời nhạy cảm chéo với đạm đậu nành hoặc mắc chứng <strong>thiếu men G6PD</strong>. Miwako thay thế hoàn toàn đậu nành bằng <strong>Đạm Đậu Hà Lan phân lập (Pea Protein Isolates)</strong> lành tính và giàu axit amin.
            </p>
          </article>

          <!-- Symbol 5: Non-GMO -->
          <article class="symbol-card reveal">
            <div class="symbol-card__top">
              <div class="symbol-card__icon">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-non-gmo.webp?v=20261023v22' ) ); ?>" alt="Non GMO" width="56" height="56">
              </div>
              <div>
                <span class="eyebrow eyebrow--green" style="margin-bottom:4px; padding:3px 10px; font-size:0.72rem;">Biểu tượng Xanh Lá</span>
                <h3>NON-GMO</h3>
                <p class="caption" style="color:var(--color-text-secondary);">Không biến đổi gen</p>
              </div>
            </div>
            <p style="font-size:0.94rem; color:var(--color-text-secondary);">
              Toàn bộ giống hạt diêm mạch, hạt kê, gạo lứt và đậu Hà Lan trong công thức Miwako đều là giống thuần tự nhiên, không can thiệp biến đổi gen (Non-GMO), giữ nguyên cấu trúc dinh dưỡng sinh học an toàn cho sự phát triển lâu dài của trẻ.
            </p>
          </article>

          <!-- Symbol 6: Vegan -->
          <article class="symbol-card reveal">
            <div class="symbol-card__top">
              <div class="symbol-card__icon">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-vegan.webp?v=20261023v22' ) ); ?>" alt="Vegan" width="56" height="56">
              </div>
              <div>
                <span class="eyebrow eyebrow--green" style="margin-bottom:4px; padding:3px 10px; font-size:0.72rem;">Biểu tượng Mầm Xanh</span>
                <h3>100% VEGAN</h3>
                <p class="caption" style="color:var(--color-text-secondary);">Thuần thực vật tự nhiên</p>
              </div>
            </div>
            <p style="font-size:0.94rem; color:var(--color-text-secondary);">
              Xác nhận sản phẩm có nguồn gốc 100% từ thực vật, thanh sạch, không chứa hormone tăng trưởng hay dư lượng kháng sinh từ chăn nuôi công nghiệp, mang đến nguồn dinh dưỡng xanh bền vững cho con.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- SECTION 3: A+ LIGHTBULB SYMBOL & PACKAGING GUIDE -->
    <section class="section section--sunny-soft" aria-labelledby="aplus-symbol-heading">
      <div class="container">
        <div class="authenticity-grid">
          <div class="authenticity-card reveal" style="display:flex; flex-direction:column; justify-content:center;">
            <span class="eyebrow eyebrow--yellow">BIỂU TƯỢNG ĐỘC QUYỀN TRÊN MIWAKO A+</span>
            <h2 id="aplus-symbol-heading" style="margin-bottom:14px;">Ý NGHĨA BIỂU TƯỢNG BÓNG ĐÈN SÁNG TẠO "A+"</h2>
            <p style="color:var(--color-text-secondary); margin-bottom:18px;">
              Trên vỏ lon <strong>Miwako A+</strong>, hình ảnh chữ <strong>A+</strong> nằm trong chiếc bóng đèn tỏa sáng cùng chú thỏ trắng thông thái đại diện cho 3 trụ cột phát triển vượt trội trong giai đoạn vàng <strong>1 – 6 tuổi</strong>:
            </p>
            <div style="display:grid; gap:12px; margin-bottom:22px;">
              <div style="padding:14px 18px; border-radius:18px; background:#FFFDF8;">
                <strong>💡 Bóng đèn tỏa sáng — trí não &amp; nhận thức:</strong>
                <p style="font-size:0.92rem; color:var(--color-text-secondary);">Sự kết hợp giữa <strong>GABA</strong> từ gạo lứt nảy mầm, <strong>Choline</strong> và <strong>Omega-3 (ALA)</strong> giúp kích hoạt khả năng tư duy, ghi nhớ và ngôn ngữ.</p>
              </div>
              <div style="padding:14px 18px; border-radius:18px; background:#FFFDF8;">
                <strong>🌟 Điểm A+ toàn diện — 22 vitamin &amp; khoáng chất:</strong>
                <p style="font-size:0.92rem; color:var(--color-text-secondary);">Cung cấp hệ vi chất đầy đủ (Canxi, D3, Sắt, Kẽm, Selen, Vitamin nhóm B, A, C, E) giúp bé cao lớn và vững vàng đề kháng.</p>
              </div>
            </div>
            <div style="display:flex; flex-wrap:wrap; gap:12px;">
              <a href="<?php echo esc_url( miwako_page_url( 'thuat-ngu' ) ); ?>" class="btn btn--primary">
                <span>Tra cứu từ điển thuật ngữ</span>
                <span class="btn__icon-circle" aria-hidden="true">→</span>
              </a>
              <a href="<?php echo esc_url( miwako_page_url( 'miwako-a-plus' ) ); ?>" class="btn btn--sunny">
                <span>Xem chi tiết Miwako A+</span>
                <span class="btn__icon-circle" aria-hidden="true">→</span>
              </a>
            </div>
          </div>

          <div class="art-bezel reveal">
            <div class="art-bezel__inner" style="padding:28px; background:var(--grad-sunny-world); display:flex; flex-direction:column; align-items:center; justify-content:center; text-align:center;">
              <img
                src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako-a-plus-symbol.webp' ) ); ?>"
                alt="Biểu tượng bóng đèn A+ trên lon Miwako A+"
                width="240"
                height="240"
                loading="lazy"
                style="max-width:210px; height:auto; margin-bottom:18px; filter:drop-shadow(0 18px 32px rgba(242,174,68,0.35));"
              >
              <h3 style="margin-bottom:6px;">BIỂU TƯỢNG TRÍ TUỆ &amp; NĂNG LƯỢNG XANH</h3>
              <p style="font-size:0.94rem; color:var(--color-text-secondary); max-width:420px;">
                Dấu hiệu nhận diện chính thức dòng sản phẩm <strong>Miwako A+ (Lon 700g)</strong> dành riêng cho trẻ từ 1 đến 6 tuổi.
              </p>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php
get_footer();
