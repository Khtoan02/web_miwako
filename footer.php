<?php
/**
 * Footer template for Miwako Vietnam Theme
 *
 * @package Miwako_Vietnam
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div id="site-footer-mount">
	<footer class="site-footer" role="contentinfo">
		<div class="container">
			<div class="site-footer__grid">
				<div class="site-footer__brand">
					<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="site-footer__wordmark" aria-label="Miwako Việt Nam">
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
					<a href="<?php echo esc_url( miwako_page_url( 'chinh-sach-quyen-rieng-tu' ) ); ?>" class="site-footer__privacy-link">Chính sách quyền riêng tư →</a>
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
				<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> MIWAKO Việt Nam. Chuyên trang thông tin thương hiệu chính thức.</p>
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
</div>

<?php wp_footer(); ?>
</body>
</html>
