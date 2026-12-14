<?php
/**
 * Template Name: Chính Sách Quyền Riêng Tư
 * @package Miwako_Vietnam
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>
<main>
	<section class="page-hero page-hero--blue">
		<div class="container">
			<nav class="breadcrumb" aria-label="Điều hướng đường dẫn">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>">Trang chủ</a>
				<span aria-hidden="true">/</span>
				<span>Chính sách quyền riêng tư</span>
			</nav>
			<div class="hero-badge" style="margin-bottom:14px;">
				<span>BẢO VỆ DỮ LIỆU CÁ NHÂN • NGHỊ ĐỊNH 13/2023/NĐ-CP</span>
			</div>
			<h1>Chính sách quyền riêng tư &amp; Bảo mật thông tin</h1>
			<p>
				Cam kết minh bạch của <strong>Miwako Việt Nam</strong> trong việc thu thập, sử dụng, lưu trữ và bảo vệ dữ liệu cá nhân của Quý phụ huynh và khách hàng khi truy cập website chính thức.
			</p>
			<p style="font-size:0.9rem; color:var(--color-text-secondary); margin-top:10px;">
				Cập nhật lần cuối: <strong>14/12/2026</strong> • Áp dụng tại: <strong><?php echo esc_html( home_url( '/' ) ); ?></strong>
			</p>
		</div>
	</section>

	<section class="section">
		<div class="container">
			<div class="card" style="padding:28px 32px; margin-bottom:28px; background:var(--color-bg-soft, #f7fbff);">
				<h2 style="margin-top:0; font-size:1.15rem;">Mục lục nội dung</h2>
				<ul style="margin:12px 0 0; padding-left:20px; line-height:1.9;">
					<li><a href="#muc-1">1. Mục đích và phạm vi thu thập thông tin</a></li>
					<li><a href="#muc-2">2. Loại dữ liệu cá nhân được xử lý</a></li>
					<li><a href="#muc-3">3. Cookie, Google Analytics 4 và Google reCAPTCHA v3</a></li>
					<li><a href="#muc-4">4. Phạm vi sử dụng &amp; Chia sẻ dữ liệu với bên thứ ba</a></li>
					<li><a href="#muc-5">5. Thời gian lưu trữ và biện pháp bảo mật</a></li>
					<li><a href="#muc-6">6. Quyền và nghĩa vụ của chủ thể dữ liệu</a></li>
					<li><a href="#muc-7">7. Thông tin liên hệ giải quyết &amp; rút lại sự đồng ý</a></li>
				</ul>
			</div>

			<div class="card" style="padding:32px; line-height:1.8;">
				<h2 id="muc-1" style="margin-top:0;">1. Mục đích và phạm vi thu thập thông tin</h2>
				<p>
					Website chính thức của <strong>Miwako Việt Nam</strong> thu thập thông tin cá nhân trên cơ sở tự nguyện và đồng ý rõ ràng của Quý khách hàng nhằm phục vụ các mục đích chính đáng sau:
				</p>
				<ul style="padding-left:20px; margin-bottom:20px;">
					<li>Tiếp nhận và phản hồi yêu cầu tư vấn dinh dưỡng 1:1, giải đáp thắc mắc về sản phẩm <strong>Miwako</strong> &amp; <strong>Miwako A+</strong>.</li>
					<li>Tiếp nhận đánh giá, phản hồi chất lượng sản phẩm và dịch vụ chăm sóc khách hàng.</li>
					<li>Hỗ trợ tra cứu thông tin công bố sản phẩm, chứng nhận và hướng dẫn sử dụng phù hợp độ tuổi của bé.</li>
					<li>Đo lường hiệu năng website, ngăn chặn spam/tấn công tự động để đảm bảo trải nghiệm truy cập an toàn.</li>
				</ul>

				<h2 id="muc-2">2. Loại dữ liệu cá nhân được xử lý</h2>
				<p>Tùy theo biểu mẫu Quý khách sử dụng trên website (Trang Liên hệ / Tư vấn hoặc Trang Đánh giá khách hàng), chúng tôi có thể thu thập:</p>
				<ul style="padding-left:20px; margin-bottom:20px;">
					<li><strong>Thông tin liên hệ:</strong> Họ và tên, số điện thoại, địa chỉ email.</li>
					<li><strong>Thông tin tư vấn / phản hồi:</strong> Dòng sản phẩm quan tâm, kênh mua hàng, nội dung câu hỏi hoặc đánh giá, hình ảnh/tệp đính kèm do Quý khách chủ động tải lên.</li>
					<li><strong>Dữ liệu kỹ thuật tự động:</strong> Địa chỉ IP (dùng tạm thời để chống spam/rate-limit), loại trình duyệt, thiết bị, thời gian truy cập và trang đã xem.</li>
				</ul>

				<h2 id="muc-3">3. Cookie, Google Analytics 4 và Google reCAPTCHA v3</h2>
				<p>
					Website sử dụng một số dịch vụ phân tích và bảo mật tiêu chuẩn của Google để vận hành ổn định:
				</p>
				<ul style="padding-left:20px; margin-bottom:20px;">
					<li><strong>Google Analytics 4 (GA4):</strong> Thống kê lưu lượng truy cập ẩn danh nhằm cải thiện nội dung cẩm nang dinh dưỡng và trải nghiệm người dùng. Quý khách có thể tắt Cookie trong cài đặt trình duyệt bất kỳ lúc nào.</li>
					<li><strong>Google reCAPTCHA v3:</strong> Bảo vệ các biểu mẫu gửi thông tin khỏi bot và thư rác tự động. Việc sử dụng reCAPTCHA tuân thủ <a href="https://policies.google.com/privacy" target="_blank" rel="noopener noreferrer">Chính sách quyền riêng tư</a> và <a href="https://policies.google.com/terms" target="_blank" rel="noopener noreferrer">Điều khoản dịch vụ</a> của Google.</li>
					<li><strong>Lưu trữ cục bộ (LocalStorage):</strong> Ghi nhớ trạng thái tương tác giao diện trên trình duyệt của Quý khách (ví dụ bản nháp phản hồi), không tự ý truyền dữ liệu nhạy cảm ra bên ngoài khi chưa bấm gửi.</li>
				</ul>

				<h2 id="muc-4">4. Phạm vi sử dụng &amp; Chia sẻ dữ liệu với bên thứ ba</h2>
				<p>
					<strong>Miwako Việt Nam</strong> cam kết <strong>không bán, cho thuê hoặc trao đổi</strong> dữ liệu cá nhân của khách hàng cho bất kỳ bên thứ ba nào vì mục đích thương mại trái phép. Thông tin chỉ được tiếp cận bởi:
				</p>
				<ul style="padding-left:20px; margin-bottom:20px;">
					<li>Bộ phận Chăm sóc khách hàng &amp; Chuyên viên tư vấn dinh dưỡng của Miwako Việt Nam để hỗ trợ trực tiếp theo yêu cầu của Quý khách.</li>
					<li>Đơn vị cung cấp hạ tầng lưu trữ máy chủ (Hosting/Email SMTP) và dịch vụ phân tích/bảo mật (Google) trong phạm vi kỹ thuật tối thiểu để vận hành website.</li>
					<li>Cơ quan nhà nước có thẩm quyền khi có yêu cầu hợp pháp theo quy định pháp luật Việt Nam.</li>
				</ul>

				<h2 id="muc-5">5. Thời gian lưu trữ và biện pháp bảo mật</h2>
				<ul style="padding-left:20px; margin-bottom:20px;">
					<li><strong>Thời gian lưu trữ:</strong> Dữ liệu được lưu trữ trong suốt thời gian cần thiết để hoàn thành mục đích tư vấn/chăm sóc khách hàng hoặc cho đến khi Quý khách có yêu cầu hủy bỏ/xóa dữ liệu, trừ trường hợp pháp luật có quy định khác.</li>
					<li><strong>Biện pháp bảo mật:</strong> Toàn bộ kết nối website được mã hóa qua giao thức <strong>HTTPS (SSL/TLS)</strong>; dữ liệu gửi qua biểu mẫu được lọc mã độc, giới hạn tần suất truy cập (rate-limit) và xác thực chống spam.</li>
				</ul>

				<h2 id="muc-6">6. Quyền và nghĩa vụ của chủ thể dữ liệu</h2>
				<p>Theo Nghị định 13/2023/NĐ-CP về bảo vệ dữ liệu cá nhân, Quý khách hàng có các quyền sau đối với dữ liệu của mình:</p>
				<ul style="padding-left:20px; margin-bottom:20px;">
					<li>Quyền được biết về hoạt động xử lý dữ liệu cá nhân của mình.</li>
					<li>Quyền đồng ý, không đồng ý hoặc <strong>rút lại sự đồng ý</strong> đã cấp trước đó.</li>
					<li>Quyền yêu cầu xem, chỉnh sửa, cập nhật hoặc <strong>yêu cầu xóa</strong> dữ liệu cá nhân đang được lưu trữ.</li>
					<li>Quyền khiếu nại, tố cáo hoặc yêu cầu bồi thường thiệt hại theo quy định của pháp luật nếu phát hiện dữ liệu bị sử dụng sai mục đích.</li>
				</ul>

				<h2 id="muc-7">7. Thông tin liên hệ giải quyết &amp; rút lại sự đồng ý</h2>
				<p>
					Mọi thắc mắc về Chính sách quyền riêng tư hoặc yêu cầu chỉnh sửa, xóa dữ liệu cá nhân, Quý khách vui lòng liên hệ trực tiếp với <strong>Miwako Việt Nam</strong> qua các kênh chính thức:
				</p>
				<div style="padding:18px 22px; border-radius:14px; background:#f2f8fd; border:1px solid #d5e6f2; margin-top:12px;">
					<p style="margin:0 0 8px;"><strong>Đơn vị quản lý thông tin:</strong> Miwako Việt Nam</p>
					<p style="margin:0 0 8px;"><strong>Hotline tư vấn &amp; CSKH:</strong> <a href="tel:0987761161">0987 761 161</a></p>
					<p style="margin:0 0 8px;"><strong>Email tiếp nhận yêu cầu dữ liệu:</strong> <a href="mailto:Cskh.miwako@gmail.com">Cskh.miwako@gmail.com</a></p>
					<p style="margin:0;"><strong>Trang liên hệ trực tuyến:</strong> <a href="<?php echo esc_url( miwako_page_url( 'dat-lich' ) ); ?>">Liên hệ &amp; Hồ sơ công bố →</a></p>
				</div>
			</div>
		</div>
	</section>
</main>
<?php
get_footer();
