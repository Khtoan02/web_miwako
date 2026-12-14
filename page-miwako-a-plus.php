<?php
/**
 * Template Name: Miwako A+ Product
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
          <span class="seo-breadcrumb__current" aria-current="page">Dinh dưỡng công thức hữu cơ Miwako A+</span>
        </li>
      </ol>
    </nav>
    <!-- PRODUCT HERO WITH INTERACTIVE 5-PHOTO STUDIO & VISUAL ART SWITCHER -->
    <section class="hero" aria-labelledby="aplus-title">
      <div class="container hero__grid">
        <div class="hero__content reveal is-visible">
          <span class="eyebrow eyebrow--yellow">CHUYÊN BIỆT CHO TRẺ 1 – 6 TUỔI</span>
          <h1 id="aplus-title" class="hero__title">DINH DƯỠNG CÔNG THỨC HỮU CƠ <span class="hero__title-highlight">MIWAKO A+</span></h1>
          <p class="hero__desc">
            Nền tảng hạt hữu cơ nảy mầm giàu GABA kết hợp 22 vitamin, khoáng chất, Choline, Selen &amp; chất xơ FOS.
          </p>

          <div class="hero__actions">
            <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="btn btn--sunny">
              <span>Tư vấn online</span>
              <span class="btn__icon-circle" aria-hidden="true">↗</span>
            </a>
            <a href="https://drive.google.com/file/d/1IiShj06_KwHANPHp41j4aC8J0YSSTDN3/view" target="_blank" rel="noopener" class="btn btn--outline">
              <span>📄 Bản công bố sản phẩm (PDF)</span>
            </a>
          </div>

          <div class="hero__badge-strip">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako-a-plus-symbol.webp' ) ); ?>" alt="A+ Symbol" width="42" height="42">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-usda-organic.webp?v=20261023v22' ) ); ?>" alt="USDA Organic" width="42" height="42">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-dairy.webp?v=20261023v22' ) ); ?>" alt="Không đạm bò" width="42" height="42">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-lactose.webp?v=20261023v22' ) ); ?>" alt="Không Lactose" width="42" height="42">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-gluten.webp?v=20261023v22' ) ); ?>" alt="Không Gluten" width="42" height="42">
          </div>
        </div>

        <!-- Interactive Studio + Visual Art Switcher (Uncropped contain) -->
        <div class="reveal is-visible" data-product-gallery>
          <div class="product-gallery-stage">
            <div class="product-gallery-stage__main">
              <img
                data-gallery-main
                src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako-a-plus.webp' ) ); ?>"
                alt="Lon sản phẩm Miwako A+ chính hãng"
                width="920"
                height="960"
                fetchpriority="high"
                decoding="async"
                style="object-fit: contain;"
              >
            </div>
            <div class="product-gallery-stage__thumbs" aria-label="Chọn góc nhìn sản phẩm và nghệ thuật hạt Miwako A+">
              <button type="button" class="product-gallery-thumb is-active" data-gallery-thumb="<?php echo esc_url( miwako_asset_url( 'images/products/miwako-a-plus.webp' ) ); ?>" data-gallery-fit="contain" aria-label="Ảnh lon studio Miwako A+">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako-a-plus.webp' ) ); ?>" alt="Lon Miwako A+ studio" style="object-fit:contain;">
              </button>
              <button type="button" class="product-gallery-thumb" data-gallery-thumb="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-07.webp' ) ); ?>" data-gallery-fit="contain" aria-label="Nghệ thuật hạt hữu cơ tạo hình chữ A+">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-07.webp' ) ); ?>" alt="Nghệ thuật hạt A+">
              </button>
              <button type="button" class="product-gallery-thumb" data-gallery-thumb="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-04.webp' ) ); ?>" data-gallery-fit="contain" aria-label="Đôi tay nâng lon Miwako A+ và bát hạt hữu cơ">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-04.webp' ) ); ?>" alt="Flatlay hạt hữu cơ">
              </button>
              <button type="button" class="product-gallery-thumb" data-gallery-thumb="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-06.webp' ) ); ?>" data-gallery-fit="contain" aria-label="Ly dinh dưỡng Miwako A+ trên nền vàng nắng">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-06.webp' ) ); ?>" alt="Concept vàng nắng">
              </button>
              <button type="button" class="product-gallery-thumb" data-gallery-thumb="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-03.webp' ) ); ?>" data-gallery-fit="contain" aria-label="Góc học tập sáng tạo của bé cùng Miwako A+">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-03.webp' ) ); ?>" alt="Góc học tập của bé">
              </button>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- VISUAL MACRO INGREDIENTS & A+ NUTRIENT PILLARS -->
    <section class="section section--natural">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--yellow">HỆ DƯỠNG CHẤT VÀNG A+</span>
          <h2>NỀN TẢNG VỮNG CHẮC CHO TRÍ TUỆ, CHIỀU CAO &amp; TIÊU HÓA</h2>
          <p class="text-body-lg">
            Kết hợp tinh hoa hạt hữu cơ nảy mầm cùng phức hợp 22 vi chất thiết yếu cho giai đoạn vàng 1–6 tuổi.
          </p>
        </div>

        <div class="macro-grain-grid reveal" style="grid-template-columns: repeat(auto-fit, minmax(260px, 1fr));">
          <article class="macro-grain-card">
            <div class="macro-grain-card__inner">
              <div class="macro-grain-card__img">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-07.webp' ) ); ?>" alt="Choline, GABA và Omega-3 phát triển trí não" width="1024" height="1536" loading="lazy">
              </div>
              <div class="macro-grain-card__body">
                <h3>CHOLINE, GABA &amp; OMEGA-3</h3>
                <p>Hỗ trợ dẫn truyền thần kinh, tăng cường trí nhớ, sự tập trung và khả năng ngôn ngữ.</p>
              </div>
            </div>
          </article>

          <article class="macro-grain-card">
            <div class="macro-grain-card__inner">
              <div class="macro-grain-card__img">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-quinoa.webp?v=20261023v22' ) ); ?>" alt="22 vitamin và khoáng chất" width="600" height="600" loading="lazy">
              </div>
              <div class="macro-grain-card__body">
                <h3>22 VITAMIN &amp; KHOÁNG CHẤT</h3>
                <p>Cung cấp Canxi, Vitamin D3, Sắt, Kẽm, Selen giúp bé phát triển chiều cao và miễn dịch.</p>
              </div>
            </div>
          </article>

          <article class="macro-grain-card">
            <div class="macro-grain-card__inner">
              <div class="macro-grain-card__img">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-brown-rice.webp?v=20261023v22' ) ); ?>" alt="Gạo lứt nảy mầm và hạt kê" width="600" height="600" loading="lazy">
              </div>
              <div class="macro-grain-card__body">
                <h3>GẠO LỨT NẢY MẦM &amp; HẠT KÊ</h3>
                <p>Giàu enzyme tự nhiên và chất xơ FOS nuôi dưỡng hệ vi sinh đường ruột khỏe mạnh.</p>
              </div>
            </div>
          </article>

          <article class="macro-grain-card">
            <div class="macro-grain-card__inner">
              <div class="macro-grain-card__img">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-06.webp' ) ); ?>" alt="Ly Miwako A+ thơm ngon sánh mịn" width="1121" height="1403" loading="lazy">
              </div>
              <div class="macro-grain-card__body">
                <h3>VỊ THANH NGỌT BÉ THÍCH MÊ</h3>
                <p>Không đạm bò, không Lactose, không đường tinh luyện — an lành cho chiếc bụng nhỏ.</p>
              </div>
            </div>
          </article>
        </div>
      </div>
    </section>

    <!-- MIWAKO A+ COMPLETE FULL-WIDTH UNCROPPED GALLERY (ALL 8 PHOTOS) -->
    <section class="section section--white">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--yellow">KHÔNG GIAN NGHỆ THUẬT MIWAKO A+</span>
          <h2>SẮC VÀNG NẮNG ẤM CHO TRÍ TUỆ TỎA SÁNG</h2>
          <p class="text-body-lg">Trọn bộ sưu tập hình ảnh nghệ thuật của Miwako A+ hiển thị nguyên bản không cắt xén.</p>
        </div>

        <div class="bento-gallery reveal">
          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-01.webp' ) ); ?>" data-lightbox-title="Góc bàn nhỏ ấm áp với đồ chơi gỗ và ly Miwako A+ thơm dịu" data-lightbox-tag="KHÔNG GIAN CỦA BÉ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-01.webp' ) ); ?>" alt="Miwako A+ cùng đồ chơi gỗ 01" width="1024" height="1536" loading="lazy">
            </div>
          </div>

          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-02.webp' ) ); ?>" data-lightbox-title="Bàn bếp sáng trong cùng các loại hạt nguyên bản tạo nên Miwako A+" data-lightbox-tag="GIAN BẾP CỦA MẸ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-02.webp' ) ); ?>" alt="Bàn bếp sáng cùng Miwako A+ 02" width="1024" height="1536" loading="lazy">
            </div>
          </div>

          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-03.webp' ) ); ?>" data-lightbox-title="Đồng hành cùng bé trong những nét vẽ và bài học đầu đời" data-lightbox-tag="KHƠI NGUỒN TRÍ TUỆ">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-03.webp' ) ); ?>" alt="Bàn học của bé cùng Miwako A+ 03" width="1024" height="1536" loading="lazy">
            </div>
          </div>

          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-04.webp' ) ); ?>" data-lightbox-title="Đôi bàn tay nâng niu lon Miwako A+ giữa những bát hạt hữu cơ thuần khiết" data-lightbox-tag="TINH HOA HẠT MẦM">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-04.webp' ) ); ?>" alt="Flatlay Miwako A+ và hạt hữu cơ 04" width="1024" height="1536" loading="lazy">
            </div>
          </div>

          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-05.webp' ) ); ?>" data-lightbox-title="Sắc màu ấm áp của những muỗng hạt dinh dưỡng Miwako A+" data-lightbox-tag="SÁNH MỊN ẤM ÁP">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-05.webp' ) ); ?>" alt="Muỗng hạt hữu cơ Miwako A+ 05" width="1024" height="1536" loading="lazy">
            </div>
          </div>

          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-06.webp' ) ); ?>" data-lightbox-title="Sắc nắng ấm áp của Miwako A+" data-lightbox-tag="KHÔNG GIAN STUDIO">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-06.webp' ) ); ?>" alt="Concept nghệ thuật Miwako A+ 06" width="1121" height="1403" loading="lazy">
            </div>
          </div>

          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-07.webp' ) ); ?>" data-lightbox-title="Nghệ thuật sắp đặt hạt hữu cơ Miwako A+" data-lightbox-tag="NGHỆ THUẬT HẠT A+">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-07.webp' ) ); ?>" alt="Nghệ thuật hạt hữu cơ A+ 07" width="1024" height="1536" loading="lazy">
            </div>
          </div>

          <div class="bento-item" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-nutrition-showcase.webp' ) ); ?>" data-lightbox-title="Tổng quan hệ dưỡng chất vàng trong Miwako A+" data-lightbox-tag="HỆ DƯỠNG CHẤT A+">
            <div class="bento-item__inner">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-nutrition-showcase.webp' ) ); ?>" alt="Hệ dưỡng chất Miwako A+" width="1024" height="1200" loading="lazy">
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- CONSULTATION & COMPARISON -->
    <section id="tu-van-aplus" class="section section--sunny-soft">
      <div class="container">
        <div class="authenticity-grid">
          <div class="authenticity-card reveal">
            <span class="eyebrow eyebrow--yellow">SO SÁNH NHANH CÙNG MẸ</span>
            <h2 style="margin-bottom:14px;">KHI NÀO MẸ NÊN CHỌN MIWAKO A+?</h2>
            <p style="color:var(--color-text-secondary); margin-bottom:20px;">
              Cả hai dòng <strong>Miwako</strong> và <strong>Miwako A+</strong> đều giữ trọn tiêu chuẩn hữu cơ 6 KHÔNG. Trong đó, <strong>Miwako A+</strong> được thiết kế chuyên biệt cho trẻ từ <strong>1 – 6 tuổi</strong> đang trong giai đoạn phát triển mạnh về trí não, ngôn ngữ và chiều cao:
            </p>
            <div style="display:grid; gap:12px; margin-bottom:24px;">
              <div style="padding:14px 18px; border-radius:18px; background:#FFFDF7;">
                <strong>✨ Bổ sung phức hợp 22 vitamin &amp; khoáng chất</strong>
                <p style="font-size:0.9rem; color:var(--color-text-secondary);">Hỗ trợ bé biếng ăn hoặc cần bù đắp khoảng trống vi chất hàng ngày.</p>
              </div>
              <div style="padding:14px 18px; border-radius:18px; background:#FFFDF7;">
                <strong>🧠 Giàu Choline, Selen &amp; GABA tự nhiên</strong>
                <p style="font-size:0.9rem; color:var(--color-text-secondary);">Hỗ trợ bé tăng khả năng tập trung, nhận thức và ngủ sâu giấc hơn.</p>
              </div>
            </div>

            <div style="padding:18px 20px; border-radius:22px; background:var(--grad-sky-world); display:flex; align-items:center; justify-content:space-between; gap:16px; flex-wrap:wrap;">
              <div>
                <span class="caption">Tìm dòng dinh dưỡng hạt thanh nhẹ hàng ngày cho cả gia đình?</span>
                <h3 style="font-size:1.15rem;">KHÁM PHÁ DÒNG DINH DƯỠNG HỮU CƠ MIWAKO</h3>
              </div>
              <a href="<?php echo esc_url( miwako_page_url( 'miwako' ) ); ?>" class="btn btn--primary">
                <span>Xem Miwako</span>
                <span class="btn__icon-circle" aria-hidden="true">→</span>
              </a>
            </div>
          </div>

          <div class="authenticity-card reveal" style="display:flex; flex-direction:column; justify-content:space-between;">
            <div>
              <span class="eyebrow eyebrow--green">BẢO CHỨNG CHÍNH HÃNG</span>
              <h3 style="font-size:1.5rem; margin-bottom:10px;">CHỨNG NHẬN QUỐC TẾ &amp; HỒ SƠ CÔNG BỐ</h3>
              <p style="color:var(--color-text-secondary); margin-bottom:20px;">
                <strong>Dinh dưỡng công thức hữu cơ Miwako A+</strong> được nghiên cứu bởi Dale &amp; Cecil (Malaysia), đạt chứng nhận hữu cơ USDA Hoa Kỳ, chuẩn sản xuất tốt GMP và giải thưởng <em>Asia Pacific Super Health Brand</em>.
              </p>

              <div style="display:grid; grid-template-columns:repeat(3, 1fr); gap:12px; margin-bottom:20px; text-align:center;">
                <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#usda-organic' ); ?>" style="background:#FFFDF7; border-radius:20px; padding:16px 10px;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-usda-organic.webp?v=20261023v22' ) ); ?>" alt="USDA Organic" width="72" height="72" style="height:68px; width:auto; margin:0 auto 8px;">
                  <strong style="font-size:0.84rem; display:block;">USDA Organic</strong>
                  <span style="font-size:0.75rem; color:var(--color-text-secondary);">Hoa Kỳ</span>
                </a>
                <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#gmp-certified' ); ?>" style="background:#FFFDF7; border-radius:20px; padding:16px 10px;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-gmp-certified.webp?v=20261023v22' ) ); ?>" alt="GMP Certified" width="72" height="72" style="height:68px; width:auto; margin:0 auto 8px;">
                  <strong style="font-size:0.84rem; display:block;">GMP Certified</strong>
                  <span style="font-size:0.75rem; color:var(--color-text-secondary);">Bộ Y Tế Malaysia</span>
                </a>
                <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) . '#super-health-brand' ); ?>" style="background:#FFFDF7; border-radius:20px; padding:16px 10px;">
                  <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-health-brand.webp?v=20261023v22' ) ); ?>" alt="Super Health Brand" width="72" height="72" style="height:68px; width:auto; margin:0 auto 8px;">
                  <strong style="font-size:0.84rem; display:block;">Health Brand</strong>
                  <span style="font-size:0.75rem; color:var(--color-text-secondary);">Châu Á – TBD</span>
                </a>
              </div>
            </div>

            <div style="display:flex; flex-wrap:wrap; gap:12px;">
              <a href="https://drive.google.com/file/d/1IiShj06_KwHANPHp41j4aC8J0YSSTDN3/view" target="_blank" rel="noopener" class="btn btn--outline" style="flex:1;">
                <span>📄 Bản công bố Miwako A+</span>
              </a>
              <a href="https://hieucontugoc.online/zalo" target="_blank" rel="noopener" class="btn btn--primary" style="flex:1;">
                <span>💬 Tư vấn online (Zalo)</span>
                <span class="btn__icon-circle" aria-hidden="true">↗</span>
              </a>
            </div>
          </div>
        </div>
      </div>
    </section>
  </main>
<?php
get_footer();
