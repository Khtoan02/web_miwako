<?php
/**
 * Template Name: Thuật Ngữ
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
          <span class="seo-breadcrumb__current" aria-current="page">Từ điển thuật ngữ dinh dưỡng</span>
        </li>
      </ol>
    </nav>
    <!-- HERO SECTION — TERMINOLOGY ENCYCLOPEDIA -->
    <section class="hero" aria-labelledby="glossary-hero-title">
      <div class="container hero__grid">
        <div class="hero__content reveal is-visible">
          <span class="eyebrow eyebrow--sky">CẨM NANG TRA CỨU NHANH CHO CHA MẸ</span>
          <h1 id="glossary-hero-title" class="hero__title">
            TỪ ĐIỂN <span class="hero__title-highlight">THUẬT NGỮ DINH DƯỠNG</span> TRÊN LON MIWAKO
          </h1>
          <p class="hero__desc">
            Giúp cha/mẹ hiểu rõ ý nghĩa khoa học của từng dưỡng chất như <strong>GABA</strong>, <strong>Choline</strong>, <strong>FOS</strong>, <strong>ALA Omega-3</strong> và các thuật ngữ dị ứng (<strong>CMPA</strong>, <strong>Lactose</strong>, <strong>G6PD</strong>) để tự tin đồng hành cùng con.
          </p>

          <div class="hero__actions">
            <a href="#tra-cuu-thuat-ngu" class="btn btn--primary">
              <span>Tra cứu thuật ngữ ngay</span>
              <span class="btn__icon-circle" aria-hidden="true">↓</span>
            </a>
            <a href="<?php echo esc_url( miwako_page_url( 'chung-nhan' ) ); ?>" class="btn btn--sunny">
              <span>Xem giải mã chứng nhận</span>
              <span class="btn__icon-circle" aria-hidden="true">→</span>
            </a>
          </div>
        </div>

        <div class="reveal is-visible">
          <div class="art-bezel">
            <div class="art-bezel__inner" style="padding:18px; background:var(--grad-lookbook-dream);">
              <div style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-brown-rice.webp?v=20261023v22' ) ); ?>" alt="Gạo lứt nảy mầm giàu GABA" width="600" height="600" fetchpriority="high" decoding="async" style="border-radius:18px; width:100%; height:auto;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-quinoa.webp?v=20261023v22' ) ); ?>" alt="Hạt diêm mạch hữu cơ" width="600" height="600" decoding="async" style="border-radius:18px; width:100%; height:auto;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-millet.webp?v=20261023v22' ) ); ?>" alt="Hạt kê vàng hữu cơ" width="600" height="600" decoding="async" style="border-radius:18px; width:100%; height:auto;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-creamy-pour.webp?v=20261023v22' ) ); ?>" alt="Dinh dưỡng hạt sánh mịn" width="600" height="600" decoding="async" style="border-radius:18px; width:100%; height:auto;">
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- INTERACTIVE SEARCH & GLOSSARY CARDS -->
    <section id="tra-cuu-thuat-ngu" class="section section--white" aria-labelledby="glossary-list-heading">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--green">12 THUẬT NGỮ CỐT LÕI</span>
          <h2 id="glossary-list-heading">HIỂU ĐÚNG TỪNG DƯỠNG CHẤT TRONG MỖI LY MIWAKO CỦA CON</h2>
          <p class="text-body-lg">
            Gõ từ khóa (ví dụ: <em>GABA, Choline, FOS, đạm bò, Quinoa...</em>) hoặc chọn nhóm chủ đề bên dưới để lọc nhanh:
          </p>
        </div>

        <!-- Search Input -->
        <div class="glossary-search-bar reveal">
          <svg class="glossary-search-icon" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
            <circle cx="11" cy="11" r="8"></circle>
            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
          </svg>
          <input
            type="search"
            id="glossary-search-input"
            class="glossary-search-input"
            placeholder="Tìm thuật ngữ: GABA, Choline, FOS, Quinoa, CMPA, Lactose..."
            aria-label="Tìm kiếm thuật ngữ dinh dưỡng"
          >
        </div>

        <!-- Category Filters -->
        <div class="lookbook-filters reveal" role="tablist" aria-label="Bộ lọc nhóm thuật ngữ">
          <button type="button" class="lookbook-filter-btn is-active" data-glossary-filter="all">Tất cả thuật ngữ (12)</button>
          <button type="button" class="lookbook-filter-btn" data-glossary-filter="grains">Khoa học hạt nảy mầm</button>
          <button type="button" class="lookbook-filter-btn" data-glossary-filter="nutrients">Vi chất trí não &amp; tiêu hóa</button>
          <button type="button" class="lookbook-filter-btn" data-glossary-filter="allergy">Cơ địa &amp; dị ứng ở trẻ</button>
        </div>

        <!-- Glossary Grid -->
        <div class="glossary-grid" id="glossary-cards-grid">
          <!-- Term 1: GABA -->
          <article class="glossary-card reveal" data-glossary-cat="grains">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--green" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Hoạt chất Vàng từ Hạt Mầm</span>
                <h3 class="glossary-card__term">GABA (Gamma-Aminobutyric Acid)</h3>
                <p class="glossary-card__en">Có trong cả Miwako &amp; Miwako A+</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-brown-rice.webp?v=20261023v22' ) ); ?>" alt="GABA từ gạo lứt nảy mầm" width="64" height="64" loading="lazy" style="width:64px;height:64px;border-radius:16px;object-fit:cover;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>GABA là gì?</strong> GABA là một axit amin tự nhiên đóng vai trò như chất dẫn truyền thần kinh ức chế trong não bộ, được sản sinh mạnh mẽ khi gạo lứt hữu cơ được ủ nảy mầm sinh học.
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-organic-green-soft); padding:12px 16px; border-radius:16px;">
              <strong>Lợi ích cho bé:</strong> Giúp làm dịu sự căng thẳng thần kinh, hỗ trợ trẻ ngủ sâu giấc hơn vào ban đêm, giảm giật mình quấy khóc và tăng khả năng tập trung, ghi nhớ ban ngày.
            </p>
          </article>

          <!-- Term 2: Germinated Brown Rice -->
          <article class="glossary-card reveal" data-glossary-cat="grains">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--green" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Công Nghệ Sinh Học</span>
                <h3 class="glossary-card__term">Germinated Brown Rice (Gạo Lứt Nảy Mầm)</h3>
                <p class="glossary-card__en">Organic Germinated Brown Rice</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-brown-rice.webp?v=20261023v22' ) ); ?>" alt="Gạo lứt hữu cơ nảy mầm" width="64" height="64" loading="lazy" style="width:64px;height:64px;border-radius:16px;object-fit:cover;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>Gạo lứt nảy mầm là gì?</strong> Là hạt gạo lứt hữu cơ còn nguyên lớp cám và phôi được ngâm ủ trong điều kiện nhiệt độ và độ ẩm kiểm soát nghiêm ngặt để kích hoạt mầm sống.
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-organic-green-soft); padding:12px 16px; border-radius:16px;">
              <strong>Lợi ích cho bé:</strong> Quá trình nảy mầm giúp phá vỡ axit Phytic (chất cản trở hấp thu khoáng chất), làm mềm cấu trúc tinh bột và tăng hàm lượng GABA cao gấp <strong>10 lần so với gạo trắng</strong> và gấp <strong>2 lần gạo lứt thường</strong>.
            </p>
          </article>

          <!-- Term 3: Organic Quinoa -->
          <article class="glossary-card reveal" data-glossary-cat="grains">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--green" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Siêu Hạt Cổ Đại</span>
                <h3 class="glossary-card__term">Organic Quinoa (Hạt Diêm Mạch Hữu Cơ)</h3>
                <p class="glossary-card__en">"Mẹ của các loại hạt" (Mother of All Grains)</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-quinoa.webp?v=20261023v22' ) ); ?>" alt="Hạt diêm mạch hữu cơ" width="64" height="64" loading="lazy" style="width:64px;height:64px;border-radius:16px;object-fit:cover;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>Hạt Diêm Mạch là gì?</strong> Là một loại hạt giả ngũ cốc (pseudo-cereal) quý giá có nguồn gốc từ vùng núi Andes, nổi tiếng là một trong số rất ít thực vật có chứa <strong>Đạm hoàn chỉnh (Complete Protein)</strong>.
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-organic-green-soft); padding:12px 16px; border-radius:16px;">
              <strong>Lợi ích cho bé:</strong> Cung cấp đầy đủ <strong>9 loại axit amin thiết yếu</strong> mà cơ thể bé không tự tổng hợp được, giàu Canxi, Sắt, Magie và hoàn toàn không chứa Gluten.
            </p>
          </article>

          <!-- Term 4: Organic Millet -->
          <article class="glossary-card reveal" data-glossary-cat="grains">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--green" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Hạt Vàng Dịu Bụng</span>
                <h3 class="glossary-card__term">Organic Millet (Hạt Kê Vàng Hữu Cơ)</h3>
                <p class="glossary-card__en">Dinh dưỡng kiềm tính dễ tiêu hóa</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-millet.webp?v=20261023v22' ) ); ?>" alt="Hạt kê vàng hữu cơ" width="64" height="64" loading="lazy" style="width:64px;height:64px;border-radius:16px;object-fit:cover;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>Hạt Kê Hữu Cơ là gì?</strong> Là loại hạt nhỏ màu vàng óng có tính kiềm tự nhiên, giàu Lecithin, Choline tự nhiên và các vitamin nhóm B.
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-organic-green-soft); padding:12px 16px; border-radius:16px;">
              <strong>Lợi ích cho bé:</strong> Cực kỳ thân thiện với dạ dày non nớt của trẻ nhỏ, giúp trung hòa axit dư thừa, giảm nôn trớ và nuôi dưỡng niêm mạc đường ruột khỏe mạnh.
            </p>
          </article>

          <!-- Term 5: Pea Protein Isolates -->
          <article class="glossary-card reveal" data-glossary-cat="grains">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--sky" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Đạm Thực Vật Tinh Khiết</span>
                <h3 class="glossary-card__term">Pea Protein Isolates (Đạm Đậu Hà Lan)</h3>
                <p class="glossary-card__en">Đạm phân lập từ Đậu Hà Lan vàng</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-creamy-pour.webp?v=20261023v22' ) ); ?>" alt="Đạm đậu Hà Lan" width="64" height="64" loading="lazy" style="width:64px;height:64px;border-radius:16px;object-fit:cover;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>Pea Protein Isolates là gì?</strong> Là nguồn protein tinh khiết được tách chiết từ hạt đậu Hà Lan không biến đổi gen, đã loại bỏ phần lớn tinh bột và xơ thô gây đầy bụng.
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-sky-blue-soft); padding:12px 16px; border-radius:16px;">
              <strong>Lợi ích cho bé:</strong> Giàu axit amin chuỗi nhánh (BCAA) và Arginine giúp phát triển cơ bắp, chiều cao với tỷ lệ hấp thu lên tới hơn 90% mà không gây dị ứng như đạm sữa bò hay đạm đậu nành.
            </p>
          </article>

          <!-- Term 6: Choline -->
          <article class="glossary-card reveal" data-glossary-cat="nutrients">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--yellow" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Vi Chất Trí Não A+</span>
                <h3 class="glossary-card__term">Choline</h3>
                <p class="glossary-card__en">Dưỡng chất phát triển trí nhớ &amp; ngôn ngữ</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako-a-plus-symbol.webp' ) ); ?>" alt="Choline trong Miwako A+" width="64" height="64" loading="lazy" style="width:64px;height:64px;object-fit:contain;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>Choline là gì?</strong> Là dưỡng chất thiết yếu đóng vai trò cấu tạo màng tế bào não và là tiền chất trực tiếp tổng hợp <strong>Acetylcholine</strong> — chất dẫn truyền thần kinh quan trọng nhất cho trí nhớ.
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-sunny-yellow-soft); padding:12px 16px; border-radius:16px;">
              <strong>Lợi ích cho bé:</strong> Trong giai đoạn 1–6 tuổi, bổ sung đầy đủ Choline từ <strong>Miwako A+</strong> giúp bé tăng tốc độ xử lý thông tin, học nói nhanh và phát triển tư duy logic.
            </p>
          </article>

          <!-- Term 7: ALA / Flaxseed Omega-3 -->
          <article class="glossary-card reveal" data-glossary-cat="nutrients">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--sky" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Axit Béo Thiết Yếu</span>
                <h3 class="glossary-card__term">ALA / Flaxseed Omega-3</h3>
                <p class="glossary-card__en">Alpha-Linolenic Acid từ Hạt Lanh Hữu Cơ</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/gallery/miwako-a/miwako-a-07.webp' ) ); ?>" alt="ALA Omega-3 từ hạt lanh" width="64" height="64" loading="lazy" style="width:64px;height:64px;border-radius:16px;object-fit:cover;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>ALA (Omega-3 thực vật) là gì?</strong> Là axit béo Omega-3 thiết yếu chiết xuất từ hạt lanh hữu cơ (Flaxseed) và dầu hướng dương, đóng vai trò là tiền chất tự nhiên để cơ thể chuyển hóa thành DHA và EPA.
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-sky-blue-soft); padding:12px 16px; border-radius:16px;">
              <strong>Lợi ích cho bé:</strong> Nuôi dưỡng võng mạc mắt sáng khỏe, hoàn thiện cấu trúc chất xám não bộ mà hoàn toàn không có mùi tanh như dầu cá động vật.
            </p>
          </article>

          <!-- Term 8: FOS Prebiotic -->
          <article class="glossary-card reveal" data-glossary-cat="nutrients">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--green" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Hệ Tiêu Hóa Khỏe Mạnh</span>
                <h3 class="glossary-card__term">FOS (Fructo-Oligosaccharides)</h3>
                <p class="glossary-card__en">Chất xơ hòa tan Prebiotic tự nhiên</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-vegan.webp?v=20261023v22' ) ); ?>" alt="Chất xơ FOS thực vật" width="60" height="60" style="width:60px;height:60px;object-fit:contain;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>FOS là gì?</strong> Là chất xơ hòa tan có nguồn gốc thực vật (Prebiotic), đóng vai trò là "nguồn thức ăn chọn lọc" cho các lợi khuẩn <em>Bifidobacteria</em> và <em>Lactobacillus</em> trong đường ruột của trẻ.
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-organic-green-soft); padding:12px 16px; border-radius:16px;">
              <strong>Lợi ích cho bé:</strong> Giúp làm mềm phân tự nhiên, ngăn ngừa táo bón, đồng thời gia tăng hấp thu Canxi và củng cố hàng rào miễn dịch đường ruột (nơi chứa 70% tế bào miễn dịch của cơ thể).
            </p>
          </article>

          <!-- Term 9: Selenium & 22 Vitamins -->
          <article class="glossary-card reveal" data-glossary-cat="nutrients">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--yellow" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Miễn Dịch &amp; Chiều Cao</span>
                <h3 class="glossary-card__term">Selenium (Selen) &amp; 22 Vi Chất</h3>
                <p class="glossary-card__en">Phức hợp Vitamin &amp; Khoáng chất trong Miwako A+</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/products/miwako-a-plus-symbol.webp' ) ); ?>" alt="22 Vitamin và Khoáng chất" width="60" height="60" loading="lazy" style="width:60px;height:60px;object-fit:contain;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>Selen &amp; 22 Vi chất là gì?</strong> Là tổ hợp gồm Selen, Kẽm, Sắt, Canxi, Magie, Phốt pho, I-ốt cùng các Vitamin A, D3, E, C, B1, B2, B3, B5, B6, B7 (Biotin), B9 (Folic Acid), B12.
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-sunny-yellow-soft); padding:12px 16px; border-radius:16px;">
              <strong>Lợi ích cho bé:</strong> Selen và Kẽm kích hoạt enzyme chống oxy hóa bảo vệ tế bào miễn dịch, giúp bé giảm ốm vặt, ăn ngon miệng và phát triển hệ xương răng vững chắc.
            </p>
          </article>

          <!-- Term 10: CMPA -->
          <article class="glossary-card reveal" data-glossary-cat="allergy">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--sky" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Thuật Ngữ Dị Ứng</span>
                <h3 class="glossary-card__term">CMPA (Dị ứng đạm sữa bò)</h3>
                <p class="glossary-card__en">Cow's Milk Protein Allergy</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-dairy.webp?v=20261023v22' ) ); ?>" alt="No Added Dairy" width="60" height="60" style="width:60px;height:60px;object-fit:contain;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>CMPA là gì?</strong> Là phản ứng miễn dịch bất thường của cơ thể trẻ đối với các protein trong sữa bò (chủ yếu là Casein và Whey), gây ra triệu chứng trên da (nổi mề đay, chàm), hô hấp (khò khè) hoặc tiêu hóa (nôn trớ, đi ngoài phân nhầy máu).
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-sky-blue-soft); padding:12px 16px; border-radius:16px;">
              <strong>Vì sao chọn Miwako?</strong> 100% không chứa đạm sữa bò (Dairy-free) và không chứa đậu nành (tránh dị ứng chéo Soy-CMPA), cung cấp nguồn đạm thực vật an toàn thay thế cho bé.
            </p>
          </article>

          <!-- Term 11: Lactose Intolerance -->
          <article class="glossary-card reveal" data-glossary-cat="allergy">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--sky" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Thuật Ngữ Tiêu Hóa</span>
                <h3 class="glossary-card__term">Bất Dung Nạp Lactose</h3>
                <p class="glossary-card__en">Lactose Intolerance</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-lactose.webp?v=20261023v22' ) ); ?>" alt="No Added Lactose" width="60" height="60" style="width:60px;height:60px;object-fit:contain;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>Bất dung nạp Lactose là gì?</strong> Khác với dị ứng đạm bò (do hệ miễn dịch), bất dung nạp Lactose xảy ra khi ruột non của bé thiếu hụt enzyme <em>Lactase</em> để phân giải đường Lactose có trong sữa động vật.
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-sky-blue-soft); padding:12px 16px; border-radius:16px;">
              <strong>Vì sao chọn Miwako?</strong> Hoàn toàn không chứa đường Lactose (Lactose-Free), giúp bé hấp thu dưỡng chất dễ dàng mà không bị đầy bụng, sôi ruột hay tiêu chảy.
            </p>
          </article>

          <!-- Term 12: G6PD Deficiency & Soy-Free -->
          <article class="glossary-card reveal" data-glossary-cat="allergy">
            <div class="glossary-card__header">
              <div>
                <span class="eyebrow eyebrow--yellow" style="margin-bottom:6px; padding:4px 12px; font-size:0.74rem;">Thuật Ngữ Cơ Địa Đặc Biệt</span>
                <h3 class="glossary-card__term">Thiếu Men G6PD &amp; Chuẩn Soy-Free</h3>
                <p class="glossary-card__en">G6PD Deficiency Safe Nutrition</p>
              </div>
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-soy.webp?v=20261023v22' ) ); ?>" alt="No Added Soy" width="60" height="60" style="width:60px;height:60px;object-fit:contain;">
            </div>
            <p style="color:var(--color-text-secondary); font-size:0.95rem;">
              <strong>Thiếu men G6PD là gì?</strong> Là tình trạng di truyền khiến màng tế bào hồng cầu của trẻ nhạy cảm với các chất oxy hóa mạnh có trong đậuằm (Fava beans) và một số chế phẩm từ đậu nành đậm đặc.
            </p>
            <p style="color:var(--color-text-primary); font-size:0.93rem; background:var(--color-sunny-yellow-soft); padding:12px 16px; border-radius:16px;">
              <strong>Vì sao chọn Miwako?</strong> Công thức <strong>No Added Soy (Không đậu nành)</strong> sử dụng hạt diêm mạch, hạt kê, gạo lứt nảy mầm và đạm đậu Hà Lan lành tính, phù hợp cho trẻ có cơ địa nhạy cảm.
            </p>
          </article>
        </div>
      </div>
    </section>

    <!-- MUTUALLY EXCLUSIVE <details> ACCORDION FAQ FOR PARENTS -->
    <section class="section section--natural" aria-labelledby="faq-heading">
      <div class="container">
        <div class="section-header section-header--center reveal">
          <span class="eyebrow eyebrow--yellow">GIẢI ĐÁP THẮC MẮC THƯỜNG GẶP</span>
          <h2 id="faq-heading">CÂU HỎI CỦA CHA MẸ VỀ THUẬT NGỮ &amp; CHỨNG NHẬN</h2>
          <p class="text-body-lg">
            Chạm vào từng câu hỏi để xem giải thích chi tiết từ đội ngũ chuyên gia dinh dưỡng Miwako Việt Nam.
          </p>
        </div>

        <div class="glossary-accordion-group reveal">
          <details class="glossary-disclosure" name="miwako-glossary-faq" open>
            <summary>
              <span>1. Sự khác nhau giữa "Dị ứng đạm sữa bò (CMPA)" và "Bất dung nạp Lactose" là gì?</span>
              <span class="glossary-disclosure__icon" aria-hidden="true">+</span>
            </summary>
            <div class="glossary-disclosure__content">
              <p>
                <strong>Dị ứng đạm sữa bò (CMPA)</strong> là phản ứng của <em>hệ miễn dịch</em> chống lại protein trong sữa bò (Casein/Whey), có thể gây mẩn ngứa, chàm, nôn trớ hoặc đi ngoài ra máu. Trong khi đó, <strong>Bất dung nạp Lactose</strong> là vấn đề của <em>hệ tiêu hóa</em> do thiếu enzyme Lactase để tiêu hóa đường Lactose, gây đầy hơi, sôi bụng, phân chua. Cả <strong>Miwako</strong> và <strong>Miwako A+</strong> đều đạt chuẩn <em>No Added Dairy</em> và <em>No Added Lactose</em> nên dùng tốt cho cả hai trường hợp.
              </p>
            </div>
          </details>

          <details class="glossary-disclosure" name="miwako-glossary-faq">
            <summary>
              <span>2. Ý nghĩa của dòng chữ "Formula Dietary Food" trên lon Miwako A+ là gì?</span>
              <span class="glossary-disclosure__icon" aria-hidden="true">+</span>
            </summary>
            <div class="glossary-disclosure__content">
              <p>
                Thuật ngữ <strong>Formula Dietary Food (Dinh dưỡng công thức hữu cơ từ thực vật)</strong> thể hiện sản phẩm được nghiên cứu với tỷ lệ vi chất cân đối, khoa học từ các loại hạt hữu cơ nảy mầm, đáp ứng nhu cầu phát triển của trẻ nhỏ mà hoàn toàn không chứa thành phần từ sữa động vật.
              </p>
            </div>
          </details>

          <details class="glossary-disclosure" name="miwako-glossary-faq">
            <summary>
              <span>3. Chứng nhận USDA Organic trên nguyên liệu của Miwako có ý nghĩa gì đối với trẻ nhỏ?</span>
              <span class="glossary-disclosure__icon" aria-hidden="true">+</span>
            </summary>
            <div class="glossary-disclosure__content">
              <p>
                Hệ gan thận của trẻ nhỏ trong những năm đầu đời còn rất non nớt. Tiêu chuẩn <strong>USDA Organic</strong> của Bộ Nông nghiệp Hoa Kỳ đảm bảo các nguyên liệu hạt hữu cơ được canh tác trên vùng đất sạch, không thuốc trừ sâu hóa học, không phân bón tổng hợp và không biến đổi gen (Non-GMO), giúp bảo vệ cơ thể bé khỏi sự tích tụ độc tố.
              </p>
            </div>
          </details>

          <details class="glossary-disclosure" name="miwako-glossary-faq">
            <summary>
              <span>4. Khi nào Ba/Mẹ nên chọn Miwako (lon xanh) và khi nào nên chọn Miwako A+ (lon vàng)?</span>
              <span class="glossary-disclosure__icon" aria-hidden="true">+</span>
            </summary>
            <div class="glossary-disclosure__content">
              <p>
                <strong>Miwako (Lon xanh)</strong> phù hợp cho trẻ từ 12 tháng tuổi trở lên và cả gia đình muốn bổ sung dinh dưỡng thực vật hữu cơ thuần khiết hàng ngày. <strong>Miwako A+ (Lon vàng)</strong> được thiết kế chuyên biệt cho giai đoạn vàng <strong>1 – 6 tuổi</strong> với việc tăng cường thêm phức hợp <strong>22 Vitamin &amp; Khoáng chất, Choline, Selen và chất xơ FOS</strong> hỗ trợ tối đa cho phát triển trí não, chiều cao và đề kháng.
              </p>
            </div>
          </details>
        </div>
      </div>
    </section>
  </main>
<?php
get_footer();
