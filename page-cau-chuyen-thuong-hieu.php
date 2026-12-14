<?php
/**
 * Template Name: Câu Chuyện Thương Hiệu
 * @package Miwako_Vietnam
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main class="storybook-page">
    <!-- SEMANTIC BREADCRUMB NAVIGATION FOR GOOGLE SITELINKS & SERP PATH -->
    <nav class="seo-breadcrumb" aria-label="Breadcrumb">
      <ol class="seo-breadcrumb__list">
        <li class="seo-breadcrumb__item">
          <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="seo-breadcrumb__link">Trang chủ Miwako</a>
        </li>
        <li class="seo-breadcrumb__item">
          <span class="seo-breadcrumb__current" aria-current="page">Câu chuyện sản phẩm &amp; Thương hiệu Dale &amp; Cecil</span>
        </li>
      </ol>
    </nav>

    <!-- =====================================================================
         PROLOGUE: OPENING THE DALE & CECIL STORYBOOK (FOUNDED 2015)
         ===================================================================== -->
    <section class="story-prologue" aria-labelledby="story-title">
      <div class="container story-prologue__inner reveal is-visible">
        <div class="story-prologue__brand-pill">
          <img src="<?php echo esc_url( miwako_asset_url( 'images/logos/dale-cecil-logo.svg?v=20261023v22' ) ); ?>" alt="Dale &amp; Cecil Official Logo" width="128" height="64">
        </div>

        <h1 id="story-title" class="story-prologue__title">
          MỌI CÔNG THỨC CỦA CHÚNG TÔI ĐỀU BẮT ĐẦU TỪ TÌNH YÊU DÀNH CHO HAI CON <span class="hero__title-highlight">DALE &amp; CECIL</span>
        </h1>

        <p class="story-prologue__lead">
          Đằng sau mỗi lon <strong>Miwako</strong> không phải là một công thức công nghiệp vô hồn, mà là hành trình có thật của một người cha vào năm <strong>2015</strong> — người đã tự tay nghiên cứu nguồn dinh dưỡng thực vật dịu lành nhất khi cô con gái nhỏ <strong>Cecil</strong> không may bị dị ứng nghiêm trọng với đạm sữa bò, đậu nành và các loại hạt.
        </p>

        <div class="story-prologue__hero-stage" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/story/story-family-walk.webp?v=20261023v22' ) ); ?>" data-lightbox-title="Gia đình nhà sáng lập Dale &amp; Cecil — Cậu anh trai Daniel (Dale) trên vai cha và cô em gái nhỏ Cecil trong xe nôi" data-lightbox-tag="DALE &amp; CECIL" style="cursor:pointer;">
          <img
            src="<?php echo esc_url( miwako_asset_url( 'images/story/story-family-walk.webp?v=20261023v22' ) ); ?>"
            alt="Gia đình nhà sáng lập Dale &amp; Cecil hạnh phúc dạo bước dưới ánh nắng ban mai"
            width="1170"
            height="816"
            fetchpriority="high"
            decoding="async"
          >
          <p class="story-prologue__caption">
            “Hạnh phúc giản dị nhất của cha mẹ là nhìn thấy các con lớn lên khỏe mạnh, bình an trong từng bữa ăn mỗi ngày.”
          </p>
        </div>
      </div>
    </section>

    <!-- =====================================================================
         CONTINUOUS VERTICAL STORY STREAM
         ===================================================================== -->
    <div class="story-stream">

      <!-- PART 1: THE ORIGIN OF THE NAME "DALE & CECIL" (2015) -->
      <article class="story-spread reveal is-visible" aria-labelledby="chapter-1-title">
        <div class="story-spread__visual">
          <div class="story-duo-stage">
            <!-- Character: Dale (Daniel) -->
            <div class="story-duo-card story-duo-card--dale">
              <div class="story-duo-card__avatar" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/story/character-dale-hd.webp?v=20261023v22' ) ); ?>" data-lightbox-title="Dale (Daniel) — Người anh trai ấm áp, năng động trong câu chuyện thương hiệu Dale &amp; Cecil" data-lightbox-tag="DALE (DANIEL)" style="cursor:pointer;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/story/character-dale-hd.webp?v=20261023v22' ) ); ?>" alt="Nhân vật Dale (Daniel) nguyên bản trên bao bì Miwako" width="320" height="320" loading="lazy">
              </div>
              <h3 class="story-duo-card__name">DALE (DANIEL)</h3>
              <p class="story-duo-card__bio">
                Cậu anh trai đầu lòng hiếu động, tràn đầy năng lượng và luôn yêu thương, nhường nhịn em gái nhỏ.
              </p>
            </div>

            <!-- Character: Cecil -->
            <div class="story-duo-card story-duo-card--cecil">
              <div class="story-duo-card__avatar" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/story/character-cecil-hd.webp?v=20261023v22' ) ); ?>" data-lightbox-title="Cecil — Cô em gái nhỏ truyền cảm hứng cho người cha sáng lập nên công thức MIWAKO®" data-lightbox-tag="CECIL" style="cursor:pointer;">
                <img src="<?php echo esc_url( miwako_asset_url( 'images/story/character-cecil-hd.webp?v=20261023v22' ) ); ?>" alt="Nhân vật Cecil nguyên bản trên bao bì Miwako" width="320" height="320" loading="lazy">
              </div>
              <h3 class="story-duo-card__name">CECIL</h3>
              <p class="story-duo-card__bio">
                Cô em gái thông minh, lanh lợi nhưng có cơ địa nhạy cảm — nguồn cảm hứng trực tiếp khai sinh ra <strong>MIWAKO®</strong>.
              </p>
            </div>
          </div>
        </div>

        <div class="story-spread__narrative">
          <h2 id="chapter-1-title" class="story-spread__title">
            KHI TÊN CỦA HAI CON TRỞ THÀNH LỜI CAM KẾT TRỌN ĐỜI CỦA NGƯỜI CHA
          </h2>
          <p class="story-spread__prose">
            Vào năm <strong>2015</strong>, nhà sáng lập thương hiệu quyết định đặt tên cho tâm huyết của đời mình là <strong>“Dale &amp; Cecil”</strong> — được ghép từ chính tên thật của hai người con ruột trong gia đình: cậu anh trai <strong>Daniel (Dale)</strong> và cô em gái nhỏ <strong>Cecil</strong>.
          </p>
          <p class="story-spread__prose">
            Nếu từng cầm trên tay lon <strong>Miwako</strong>, cha mẹ sẽ bắt gặp nét vẽ mộc mạc, hồn nhiên của cậu bé mặc áo cam và cô bé mặc đầm xanh cài nơ vàng đang mỉm cười vẫy tay. Đó chính là hình bóng của <strong>Dale</strong> và <strong>Cecil</strong> ngoài đời thực.
          </p>
          <blockquote class="story-pullquote">
            “Đặt tên thương hiệu theo tên của hai con chính là lời tự nhắc nhở nghiêm khắc nhất: mọi sản phẩm trao đến tay các gia đình khác đều phải an toàn, tinh khiết và trọn vẹn yêu thương như chính phần ăn người cha dành cho con ruột của mình.”
          </blockquote>
        </div>
      </article>

      <!-- PART 2: LITTLE CECIL'S ALLERGY STRUGGLE & THE GLOBAL REALITY -->
      <article class="story-spread story-spread--reverse story-spread--sunny reveal is-visible" aria-labelledby="chapter-2-title">
        <div class="story-spread__narrative">
          <h2 id="chapter-2-title" class="story-spread__title">
            KHI CON GÁI NHỎ DỊ ỨNG VỚI CẢ ĐẠM SỮA BÒ, ĐẬU NÀNH LẪN CÁC LOẠI HẠT
          </h2>
          <p class="story-spread__prose">
            Niềm vui làm cha mẹ sớm đi kèm với những đêm dài lo lắng khi gia đình phát hiện cô bé <strong>Cecil</strong> thông minh, đáng yêu không may bị <strong>dị ứng thực phẩm nghiêm trọng với nhiều tác nhân phổ biến cùng lúc</strong>: từ <strong>đạm sữa bò (dairy), đậu nành (soy) cho đến các loại hạt cây (nuts)</strong>.
          </p>
          <p class="story-spread__prose">
            Mỗi lần dùng thử các loại sữa thông thường là một lần cơ thể nhỏ bé của Cecil phản ứng dữ dội, khó tiêu và quấy khóc. Khi đi sâu tìm hiểu các báo cáo y khoa quốc tế từ <strong>CDC và Viện Y tế Quốc gia Hoa Kỳ (NIH)</strong>, người cha nhận ra gia đình mình không hề đơn độc:
          </p>

          <div class="story-inline-facts">
            <div class="story-inline-fact story-inline-fact--sunny">
              <div class="story-inline-fact__num">+50%</div>
              <div class="story-inline-fact__text">
                Tỷ lệ trẻ dị ứng thực phẩm <strong>tăng tới 50%</strong> trong giai đoạn 1997 – 2011 theo báo cáo của CDC Hoa Kỳ (4).
              </div>
            </div>
            <div class="story-inline-fact">
              <div class="story-inline-fact__num">5,9 Triệu</div>
              <div class="story-inline-fact__text">
                Trẻ em dưới 18 tuổi (trong tổng số ~15 triệu người tại Mỹ) đang sống chung với dị ứng thực phẩm (1, 2, 3).
              </div>
            </div>
            <div class="story-inline-fact story-inline-fact--green">
              <div class="story-inline-fact__num">1 / 13 Bé</div>
              <div class="story-inline-fact__text">
                Tương đương <strong>~2 học sinh trong mỗi lớp học</strong> cần một chế độ dinh dưỡng an toàn riêng biệt (1, 2, 3).
              </div>
            </div>
            <div class="story-inline-fact story-inline-fact--sunny">
              <div class="story-inline-fact__num">~30%</div>
              <div class="story-inline-fact__text">
                Trẻ dị ứng phản ứng với <strong>nhiều nhóm thực phẩm cùng lúc</strong> — giống hệt trường hợp của bé Cecil (1, 2, 3).
              </div>
            </div>
          </div>
        </div>

        <div class="story-spread__visual">
          <div class="story-illustration-card" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/story/story-family-portrait.webp?v=20261023v22' ) ); ?>" data-lightbox-title="Người cha (nhà sáng lập Dale &amp; Cecil) và người mẹ luôn đồng hành bảo vệ con trước thử thách dị ứng thực phẩm" data-lightbox-tag="GIA ĐÌNH DALE &amp; CECIL" style="cursor:pointer;">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/story/story-family-portrait.webp?v=20261023v22' ) ); ?>" alt="Người cha đeo kính nhà sáng lập Dale &amp; Cecil và người mẹ bên con nhỏ" width="760" height="760" loading="lazy">
            <p class="story-illustration-card__caption">
              Chứng kiến con gái nhỏ chịu thiệt thòi vì dị ứng đa thực phẩm đã thôi thúc người cha tìm kiếm một lối đi hoàn toàn mới.
            </p>
          </div>
        </div>
      </article>

      <!-- PART 3: DAY & NIGHT RESEARCH -> THE BIRTH OF MIWAKO® -->
      <article class="story-spread story-spread--green reveal is-visible" aria-labelledby="chapter-3-title">
        <div class="story-spread__visual">
          <div class="story-illustration-card" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/story/story-family-reading.webp?v=20261023v22' ) ); ?>" data-lightbox-title="Hành trình nghiên cứu công thức hạt mầm hữu cơ MIWAKO® chăm sóc tiêu hóa ban ngày và giấc ngủ sâu ban đêm cho con" data-lightbox-tag="CÔNG THỨC MIWAKO®" style="cursor:pointer;">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/story/story-family-reading.webp?v=20261023v22' ) ); ?>" alt="Cha mẹ và con cùng đọc cuốn sách Mặt Trời và Mặt Trăng" width="900" height="570" loading="lazy">
            <p class="story-illustration-card__caption">
              Công thức thực vật nảy mầm giàu GABA tự nhiên giúp bé tiêu hóa êm dịu suốt ban ngày và ngủ ngon sâu giấc mỗi đêm.
            </p>
          </div>

          <div class="story-grain-pills">
            <div class="story-grain-pill">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-quinoa.webp?v=20261023v22' ) ); ?>" alt="Hạt diêm mạch hữu cơ" width="52" height="52" loading="lazy">
              <div>
                <strong>Diêm mạch hữu cơ (Quinoa)</strong>
                <span>Đủ 9 axit amin thiết yếu &amp; Canxi</span>
              </div>
            </div>
            <div class="story-grain-pill">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-brown-rice.webp?v=20261023v22' ) ); ?>" alt="Gạo lứt nảy mầm GABA" width="52" height="52" loading="lazy">
              <div>
                <strong>Gạo lứt nảy mầm (GABA)</strong>
                <span>Dịu thần kinh, giúp bé ngủ ngon</span>
              </div>
            </div>
            <div class="story-grain-pill">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-millet.webp?v=20261023v22' ) ); ?>" alt="Hạt kê vàng hữu cơ" width="52" height="52" loading="lazy">
              <div>
                <strong>Hạt kê vàng (Organic Millet)</strong>
                <span>Giàu chất xơ kiềm tính dễ tiêu</span>
              </div>
            </div>
            <div class="story-grain-pill">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/ingredients/grain-creamy-pour.webp?v=20261023v22' ) ); ?>" alt="Đạm đậu Hà Lan &amp; Hạt lanh" width="52" height="52" loading="lazy">
              <div>
                <strong>Đạm đậu vàng &amp; Hạt lanh</strong>
                <span>Giàu Omega-3 (ALA) &amp; chất xơ FOS</span>
              </div>
            </div>
          </div>
        </div>

        <div class="story-spread__narrative">
          <h2 id="chapter-3-title" class="story-spread__title">
            BÀO CHẾ THÀNH CÔNG CÔNG THỨC HẠT MẦM HỮU CƠ MIWAKO® CHO CON GÁI CECIL
          </h2>
          <p class="story-spread__prose">
            Với quyết tâm mang lại cho con gái nguồn dinh dưỡng vừa thơm ngon dễ uống vừa an toàn tuyệt đối cho hệ tiêu hóa nhạy cảm, cha của Cecil đã vận dụng toàn bộ tâm huyết và chuyên môn để tự tay bào chế nên công thức nguyên bản <strong>MIWAKO®</strong>.
          </p>
          <p class="story-spread__prose">
            Ông kỳ công tuyển chọn nguồn nguyên liệu thượng hạng được nhập khẩu từ nhiều quốc gia uy tín như <strong>Pháp (France)</strong> và <strong>Bỉ (Belgium)</strong>, ứng dụng công nghệ <strong>ủ nảy mầm sinh học (Organic Germinated Grains)</strong> để đánh thức nguồn dưỡng chất tự nhiên trong <strong>hạt diêm mạch (Quinoa), hạt kê vàng (Millet), gạo lứt nảy mầm giàu GABA và đạm đậu vàng</strong>.
          </p>
          <blockquote class="story-pullquote story-pullquote--green">
            Công thức <strong>MIWAKO®</strong> ra đời hoàn toàn tự nhiên, thơm mát vị thực vật và tuân thủ nghiêm ngặt nguyên tắc: <strong>Không bổ sung Lactose • Không đạm sữa bò (Dairy) • Không đậu nành (Soy) • Không Gluten • Không biến đổi gen (Non-GMO)</strong>.
          </blockquote>
        </div>
      </article>

      <!-- PART 4: FROM CECIL'S CUP TO MILLIONS OF FAMILIES IN MALAYSIA & VIETNAM -->
      <article class="story-spread story-spread--reverse reveal is-visible" aria-labelledby="chapter-4-title">
        <div class="story-spread__narrative">
          <h2 id="chapter-4-title" class="story-spread__title">
            TỪ LY SỮA HẠT CỦA BÉ CECIL ĐẾN BỘ ĐÔI DINH DƯỠNG ĐƯỢC HÀNG TRIỆU CHA MẸ TIN YÊU
          </h2>
          <p class="story-spread__prose">
            Điều kỳ diệu đã đến khi cô bé <strong>Cecil</strong> đón nhận từng ly <strong>MIWAKO®</strong> một cách ngon miệng, hệ tiêu hóa êm bụng và phát triển khỏe mạnh mỗi ngày. Tiếng lành đồn xa, những người bạn và các bậc phụ huynh có con gặp tình trạng dị ứng đạm bò, bất dung nạp Lactose cũng bắt đầu tìm đến công thức của người cha.
          </p>
          <p class="story-spread__prose">
            Chỉ trong thời gian ngắn, <strong>MIWAKO®</strong> đã trở thành thương hiệu được yêu mến rộng khắp tại Malaysia và hiện diện tại hàng loạt chuỗi <strong>Cửa hàng Sức khỏe Hữu cơ (Organic Health Stores), Nhà thuốc (Pharmacies), Cửa hàng Mẹ &amp; Bé (Baby Shops) và Đại siêu thị (Hypermarkets)</strong>.
          </p>
          <p class="story-spread__prose">
            Tiếp nối thành công đó, <strong>Dale &amp; Cecil</strong> phát triển hoàn thiện hai dòng sản phẩm chuyên biệt để đồng hành cùng các gia đình Việt Nam:
          </p>

          <div class="story-cta-group" style="display:flex; flex-wrap:wrap; gap:12px; margin-top:4px;">
            <a href="<?php echo esc_url( miwako_page_url( 'miwako' ) ); ?>" class="btn btn--primary">
              <span>Khám phá Dinh dưỡng hữu cơ Miwako</span>
              <span class="btn__icon-circle" aria-hidden="true">→</span>
            </a>
            <a href="<?php echo esc_url( miwako_page_url( 'miwako-a-plus' ) ); ?>" class="btn btn--sunny">
              <span>Dinh dưỡng công thức hữu cơ Miwako A+</span>
              <span class="btn__icon-circle" aria-hidden="true">→</span>
            </a>
          </div>
        </div>

        <div class="story-spread__visual">
          <div class="story-illustration-card" data-lightbox-src="<?php echo esc_url( miwako_asset_url( 'images/story/dale-and-cecil-together.webp?v=20261023v22' ) ); ?>" data-lightbox-title="Gia đình Dale &amp; Cecil cùng hai nhân vật Dale (Daniel) và Cecil" data-lightbox-tag="DALE &amp; CECIL" style="cursor:pointer;">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/story/dale-and-cecil-together.webp?v=20261023v22' ) ); ?>" alt="Gia đình Dale &amp; Cecil và hai nhân vật Dale, Cecil" width="1000" height="580" loading="lazy">
            <p class="story-illustration-card__caption">
              Hai anh em <strong>Dale (Daniel)</strong> &amp; <strong>Cecil</strong> trở thành biểu tượng của nguồn dinh dưỡng thực vật hữu cơ dịu lành cho mọi gia đình.
            </p>
          </div>

          <div class="story-cert-strip" style="display:grid; grid-template-columns:repeat(4, 1fr); align-items:center; gap:16px; padding:14px 0 0; border-top:1px dashed rgba(43, 82, 104, 0.18); text-align:center;">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/logos/dale-cecil-logo.svg?v=20261023v22' ) ); ?>" alt="Dale &amp; Cecil" width="110" height="54" loading="lazy" style="height:44px; width:auto; margin:0 auto; object-fit:contain;">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-usda-organic.webp?v=20261023v22' ) ); ?>" alt="USDA Organic" width="60" height="60" loading="lazy" style="height:56px; width:auto; margin:0 auto; object-fit:contain;">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-gmp-certified.webp?v=20261023v22' ) ); ?>" alt="GMP Certified" width="60" height="60" loading="lazy" style="height:56px; width:auto; margin:0 auto; object-fit:contain;">
            <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-health-brand.webp?v=20261023v22' ) ); ?>" alt="Asia Pacific Super Health Brand" width="60" height="60" loading="lazy" style="height:56px; width:auto; margin:0 auto; object-fit:contain;">
          </div>
        </div>
      </article>

      <!-- PART 5 (EPILOGUE): OUR VISION & MISSION FROM THE HEART -->
      <section class="story-epilogue reveal is-visible" aria-labelledby="epilogue-title">
        <h2 id="epilogue-title" style="font-size:clamp(1.75rem, 3vw, 2.45rem); margin:0 auto 14px; max-width:760px;">
          TẦM NHÌN &amp; SỨ MỆNH NGUYÊN BẢN CỦA <span class="hero__title-highlight">DALE &amp; CECIL</span>
        </h2>
        <p style="max-width:720px; margin:0 auto 28px; color:var(--color-text-secondary); font-size:1.05rem; line-height:1.78;">
          Dù phát triển qua bao nhiêu cột mốc mới, <strong>Dale &amp; Cecil</strong> vẫn luôn giữ trọn vẹn lời hứa ban đầu của người cha năm 2015: lấy tình yêu gia đình làm gốc rễ cho mọi nghiên cứu khoa học.
        </p>

        <div class="story-vision-grid" style="text-align:left; margin-top:0;">
          <div class="story-vision-card story-vision-card--mission">
            <h3 style="font-family:var(--font-display); font-size:1.25rem; color:#2D6A22; margin:0 0 6px;">Sứ mệnh của chúng tôi (Our Mission)</h3>
            <p class="story-vision-quote">
              “Chúng tôi hướng tới việc mang lại cho các gia đình một lối sống khỏe mạnh hơn và hạnh phúc hơn, đồng thời tạo dựng sợi dây gắn kết gia đình bền chặt hơn thông qua thương hiệu và cộng đồng Dale &amp; Cecil.”
            </p>
            <p class="story-vision-en">
              “We aim to provide families a healthier and happier way of life at the same time create a closer family bond through Dale &amp; Cecil’s brand and community”
            </p>
          </div>

          <div class="story-vision-card story-vision-card--vision">
            <h3 style="font-family:var(--font-display); font-size:1.25rem; color:#9A6506; margin:0 0 6px;">Tầm nhìn của chúng tôi (Our Vision)</h3>
            <p class="story-vision-quote">
              “Làm cho thế giới trở nên giàu tình yêu thương hơn, khỏe mạnh hơn, ấm áp hơn và toàn diện là một nơi tốt đẹp hơn.”
            </p>
            <p class="story-vision-en">
              “To make the world more loving, healthier, warmer, and overall a better place”
            </p>
          </div>
        </div>

        <!-- 6-Free Visual Ribbon inside Epilogue -->
        <div class="free-from-ribbon" style="margin-top:32px; text-align:left;">
          <div>
            <h3 style="font-size:1.25rem; margin:0;">DỊU LÀNH CHO TRẺ DỊ ỨNG ĐẠM BÒ &amp; BẤT DUNG NẠP LACTOSE</h3>
          </div>
          <div class="free-from-ribbon__badges">
            <div class="free-from-badge-item">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-dairy.webp?v=20261023v22' ) ); ?>" alt="Không đạm bò" width="38" height="38">
              <span>Không đạm bò</span>
            </div>
            <div class="free-from-badge-item">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-lactose.webp?v=20261023v22' ) ); ?>" alt="Không Lactose" width="38" height="38">
              <span>Không Lactose</span>
            </div>
            <div class="free-from-badge-item">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-gluten.webp?v=20261023v22' ) ); ?>" alt="Không Gluten" width="38" height="38">
              <span>Không Gluten</span>
            </div>
            <div class="free-from-badge-item">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-no-soy.webp?v=20261023v22' ) ); ?>" alt="Không đậu nành" width="38" height="38">
              <span>Không đậu nành</span>
            </div>
            <div class="free-from-badge-item">
              <img src="<?php echo esc_url( miwako_asset_url( 'images/badges/badge-non-gmo.webp?v=20261023v22' ) ); ?>" alt="Non GMO" width="38" height="38">
              <span>Không biến đổi gen</span>
            </div>
          </div>
        </div>

        <!-- Official Scientific References from daleandcecil.com.my/our-story/ -->
        <div class="story-references-box" style="text-align:left;">
          <strong style="display:block; font-size:0.92rem; color:var(--color-text-primary);">
            Tài liệu khoa học tham chiếu từ Dale &amp; Cecil (Scientific References):
          </strong>
          <ol class="story-references-list">
            <li>
              Jackson KD, Howie LD, Akinbami LJ. <em>Trends in allergic conditions among children: United States, 1997–2011.</em> NCHS data brief, no 121. Hyattsville, MD: National Center for Health Statistics. 2013. (<a href="https://www.cdc.gov/nchs/products/databriefs/db121.htm" target="_blank" rel="noopener" style="color:#1E6FA8; text-decoration:underline;">cdc.gov/nchs/products/databriefs/db121.htm</a>)
            </li>
            <li>
              National Institute of Allergy and Infectious Diseases, National Institutes of Health (NIH). <em>Report of the NIH Expert Panel on Food Allergy Research.</em> 2006.
            </li>
            <li>
              United States Census Bureau Quick Facts (2015 estimates).
            </li>
            <li>
              Gupta RS, Springston MR, Warrier BS, Rajesh K, Pongracic J, Holl JL. <em>The prevalence, severity, and distribution of childhood food allergy in the United States.</em> Pediatrics 2011; 128(1):e9–17.
            </li>
          </ol>
        </div>
      </section>

    </div>
  </main>
<?php
get_footer();
