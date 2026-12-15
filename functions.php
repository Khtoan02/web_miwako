<?php
/**
 * Miwako Vietnam WordPress Theme Functions
 *
 * @package Miwako_Vietnam
 * @version 2.0.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'MIWAKO_THEME_VERSION', '2.0.0' );

/**
 * Theme setup.
 */
function miwako_wp_setup() {
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script' )
	);
}
add_action( 'after_setup_theme', 'miwako_wp_setup' );

/**
 * Helper: get theme asset URL.
 */
function miwako_asset_url( $relative_path ) {
	return trailingslashit( get_template_directory_uri() ) . 'assets/' . ltrim( $relative_path, '/' );
}

/**
 * Helper: get canonical page URL by slug.
 */
function miwako_page_url( $slug = '' ) {
	$slug = trim( (string) $slug, '/' );
	if ( '' === $slug ) {
		return home_url( '/' );
	}
	return home_url( '/' . $slug . '/' );
}

/**
 * Enqueue styles and scripts.
 */
function miwako_wp_enqueue_assets() {
	$theme_dir = get_template_directory();
	$css_file  = $theme_dir . '/assets/css/style.css';
	$css_ver   = file_exists( $css_file ) ? (string) filemtime( $css_file ) : MIWAKO_THEME_VERSION;

	wp_enqueue_style(
		'miwako-google-font-alata',
		'https://fonts.googleapis.com/css2?family=Alata&display=swap',
		array(),
		null
	);

	wp_enqueue_style(
		'miwako-theme-style',
		get_stylesheet_uri(),
		array(),
		MIWAKO_THEME_VERSION
	);

	wp_enqueue_style(
		'miwako-main-style',
		miwako_asset_url( 'css/style.css' ),
		array( 'miwako-google-font-alata', 'miwako-theme-style' ),
		$css_ver
	);

	wp_enqueue_script(
		'miwako-google-services',
		miwako_asset_url( 'js/google-services.js' ),
		array(),
		MIWAKO_THEME_VERSION,
		false
	);

	wp_enqueue_script(
		'miwako-db',
		miwako_asset_url( 'js/db.js' ),
		array(),
		MIWAKO_THEME_VERSION,
		true
	);

	wp_enqueue_script(
		'miwako-layout',
		miwako_asset_url( 'js/layout.js' ),
		array(),
		MIWAKO_THEME_VERSION,
		true
	);

	wp_enqueue_script(
		'miwako-main',
		miwako_asset_url( 'js/main.js' ),
		array( 'miwako-db' ),
		MIWAKO_THEME_VERSION,
		true
	);

	wp_enqueue_script(
		'miwako-security',
		miwako_asset_url( 'js/security.js' ),
		array(),
		MIWAKO_THEME_VERSION,
		true
	);

	$wp_config = array(
		'themeUrl'           => get_template_directory_uri(),
		'assetsUrl'          => trailingslashit( get_template_directory_uri() ) . 'assets/',
		'homeUrl'            => home_url( '/' ),
		'sendEmailUrl'       => rest_url( 'miwako/v1/send-email' ),
		'verifyRecaptchaUrl' => rest_url( 'miwako/v1/verify-recaptcha' ),
		'nonce'              => wp_create_nonce( 'wp_rest' ),
	);

	wp_localize_script( 'miwako-google-services', 'MIWAKO_WP_CONFIG', $wp_config );
}
add_action( 'wp_enqueue_scripts', 'miwako_wp_enqueue_assets' );

/**
 * Defer theme scripts so they do not block first paint.
 */
function miwako_defer_theme_scripts( $tag, $handle ) {
	$defer_handles = array(
		'miwako-google-services',
		'miwako-db',
		'miwako-layout',
		'miwako-main',
		'miwako-security',
	);
	if ( in_array( $handle, $defer_handles, true ) && false === strpos( $tag, ' defer' ) ) {
		return str_replace( ' src=', ' defer src=', $tag );
	}
	return $tag;
}
add_filter( 'script_loader_tag', 'miwako_defer_theme_scripts', 10, 2 );

/**
 * Remove unused WordPress head bloat & emoji assets for faster page loads.
 */
function miwako_performance_cleanup() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'rsd_link' );
	remove_action( 'wp_head', 'wlwmanifest_link' );
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'miwako_performance_cleanup' );

/**
 * Preload LCP hero image on front page & output fallback Open Graph meta if no SEO plugin is active.
 */
function miwako_head_optimizations() {
	if ( is_front_page() ) {
		echo '<link rel="preload" as="image" href="' . esc_url( miwako_asset_url( 'images/home-v2/hero-stage.webp?v=20261023v22' ) ) . '" fetchpriority="high">' . "\n";
	}

	if ( defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) ) {
		return;
	}

	$desc = 'Miwako Việt Nam — Chuyên trang thông tin thương hiệu chính thức của Miwako & Miwako A+ tại Việt Nam. Dinh dưỡng thực vật hữu cơ từ hạt mầm giàu GABA của Dale & Cecil (Malaysia).';
	$og_img = miwako_asset_url( 'images/og/og-home.jpg' );
	echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:site_name" content="Miwako Việt Nam">' . "\n";
	echo '<meta property="og:type" content="website">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( wp_get_document_title() ) . '">' . "\n";
	echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	echo '<meta property="og:image" content="' . esc_url( $og_img ) . '">' . "\n";
}
add_action( 'wp_head', 'miwako_head_optimizations', 1 );

/**
 * Verify Google reCAPTCHA v3 token server-side.
 * Define MIWAKO_RECAPTCHA_SECRET in wp-config.php.
 */
function miwako_verify_recaptcha_token( $token, $remote_ip = '' ) {
	$secret = defined( 'MIWAKO_RECAPTCHA_SECRET' ) ? MIWAKO_RECAPTCHA_SECRET : '';
	if ( empty( $secret ) ) {
		return array(
			'verified' => true,
			'score'    => 0.9,
			'mode'     => 'secret_not_configured',
		);
	}

	if ( empty( $token ) ) {
		return array(
			'verified' => false,
			'score'    => 0.0,
			'mode'     => 'missing_token',
		);
	}

	$body = array(
		'secret'   => $secret,
		'response' => sanitize_text_field( (string) $token ),
	);
	if ( ! empty( $remote_ip ) ) {
		$body['remoteip'] = sanitize_text_field( (string) $remote_ip );
	}

	$response = wp_remote_post(
		'https://www.google.com/recaptcha/api/siteverify',
		array(
			'timeout' => 8,
			'body'    => $body,
		)
	);

	if ( is_wp_error( $response ) ) {
		return array(
			'verified' => false,
			'score'    => 0.0,
			'mode'     => 'request_error',
			'error'    => $response->get_error_message(),
		);
	}

	$data  = json_decode( wp_remote_retrieve_body( $response ), true );
	$score = isset( $data['score'] ) ? (float) $data['score'] : 0.0;
	$ok    = ! empty( $data['success'] ) && $score >= 0.3;

	return array(
		'verified'    => $ok,
		'score'       => $score,
		'action'      => isset( $data['action'] ) ? (string) $data['action'] : '',
		'hostname'    => isset( $data['hostname'] ) ? (string) $data['hostname'] : '',
		'error_codes' => isset( $data['error-codes'] ) ? $data['error-codes'] : array(),
		'mode'        => 'google_siteverify',
	);
}

/**
 * Simple IP rate limit using WordPress transients (max 20 requests / 60s).
 */
function miwako_is_rate_limited( $ip ) {
	$key   = 'miwako_rl_' . md5( (string) $ip );
	$count = (int) get_transient( $key );
	if ( $count >= 20 ) {
		return true;
	}
	set_transient( $key, $count + 1, MINUTE_IN_SECONDS );
	return false;
}

/**
 * Register REST API endpoints replacing Vercel /api/* functions.
 */
function miwako_register_rest_routes() {
	register_rest_route(
		'miwako/v1',
		'/verify-recaptcha',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => function ( WP_REST_Request $request ) {
				$params = $request->get_json_params();
				if ( ! is_array( $params ) ) {
					$params = $request->get_params();
				}
				$token = isset( $params['token'] ) ? $params['token'] : ( isset( $params['g-recaptcha-response'] ) ? $params['g-recaptcha-response'] : '' );
				if ( empty( $token ) ) {
					return new WP_REST_Response(
						array(
							'success'  => false,
							'verified' => false,
							'error'    => 'Missing reCAPTCHA token',
						),
						400
					);
				}

				$ip     = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '';
				$result = miwako_verify_recaptcha_token( $token, $ip );

				return new WP_REST_Response(
					array(
						'success'     => $result['verified'],
						'verified'    => $result['verified'],
						'score'       => $result['score'],
						'hostname'    => isset( $result['hostname'] ) ? $result['hostname'] : '',
						'error_codes' => isset( $result['error_codes'] ) ? $result['error_codes'] : array(),
					),
					200
				);
			},
		)
	);

	register_rest_route(
		'miwako/v1',
		'/send-email',
		array(
			'methods'             => 'POST',
			'permission_callback' => '__return_true',
			'callback'            => function ( WP_REST_Request $request ) {
				$ip = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : '127.0.0.1';
				if ( miwako_is_rate_limited( $ip ) ) {
					return new WP_REST_Response(
						array(
							'success' => false,
							'error'   => 'Quá nhiều yêu cầu gửi thư trong thời gian ngắn. Vui lòng thử lại sau 1 phút!',
							'code'    => 'RATE_LIMITED',
						),
						429
					);
				}

				$body = $request->get_json_params();
				if ( ! is_array( $body ) ) {
					$body = $request->get_params();
				}

				$type = isset( $body['type'] ) ? sanitize_text_field( $body['type'] ) : '';
				$data = isset( $body['data'] ) && is_array( $body['data'] ) ? $body['data'] : array();
				$to   = apply_filters( 'miwako_notify_email', get_option( 'admin_email', 'Cskh.miwako@gmail.com' ) );
				if ( empty( $to ) || ! is_email( $to ) ) {
					$to = 'Cskh.miwako@gmail.com';
				}

				$headers = array( 'Content-Type: text/html; charset=UTF-8' );
				$subject = isset( $body['subject'] ) ? sanitize_text_field( $body['subject'] ) : 'Thông báo từ Website Miwako Việt Nam';
				$html    = '';

				if ( 'feedback' === $type && ! empty( $data ) ) {
					if ( ! empty( $data['recaptchaToken'] ) ) {
						$rc = miwako_verify_recaptcha_token( $data['recaptchaToken'], $ip );
						if ( empty( $rc['verified'] ) ) {
							return new WP_REST_Response(
								array(
									'success' => false,
									'error'   => 'Xác thực chống spam Google reCAPTCHA không hợp lệ. Vui lòng thử lại.',
									'code'    => 'RECAPTCHA_FAILED',
								),
								403
							);
						}
					}

					$rating   = isset( $data['rating'] ) ? max( 1, min( 5, (int) $data['rating'] ) ) : 5;
					$stars    = str_repeat( '★', $rating ) . str_repeat( '☆', 5 - $rating );
					$cat      = isset( $data['categoryLabel'] ) ? sanitize_text_field( $data['categoryLabel'] ) : 'Đánh giá khách hàng';
					$product  = isset( $data['product'] ) ? sanitize_text_field( $data['product'] ) : 'Chung';
					$name     = isset( $data['customerName'] ) ? sanitize_text_field( $data['customerName'] ) : 'Khách hàng';
					$phone    = isset( $data['phone'] ) ? sanitize_text_field( $data['phone'] ) : 'Chưa cung cấp';
					$email    = isset( $data['email'] ) ? sanitize_email( $data['email'] ) : '';
					$channel  = isset( $data['purchaseChannel'] ) ? sanitize_text_field( $data['purchaseChannel'] ) : 'Chưa cung cấp';
					$tags     = ! empty( $data['tags'] ) && is_array( $data['tags'] ) ? implode( ', ', array_map( 'sanitize_text_field', $data['tags'] ) ) : 'Không chọn';
					$message  = isset( $data['message'] ) ? sanitize_textarea_field( $data['message'] ) : '';

					$subject = sprintf( '[Feedback Miwako] %s (%d★) - %s', $cat, $rating, $name );
					if ( ! empty( $email ) && is_email( $email ) ) {
						$headers[] = 'Reply-To: ' . $name . ' <' . $email . '>';
					}

					$html = '<div style="font-family:Arial,sans-serif;max-width:640px;margin:0 auto;padding:24px;border:1px solid #d5e6f2;border-radius:16px;background:#fafdff;color:#153a54;">'
						. '<h2 style="margin-top:0;color:#1e6fa8;">Đánh Giá &amp; Feedback Mới Từ Khách Hàng Miwako Việt Nam</h2>'
						. '<table style="width:100%;border-collapse:collapse;margin-bottom:16px;">'
						. '<tr><td style="padding:8px 0;font-weight:bold;width:170px;">Phân loại:</td><td style="padding:8px 0;">' . esc_html( $cat ) . '</td></tr>'
						. '<tr><td style="padding:8px 0;font-weight:bold;">Dòng sản phẩm:</td><td style="padding:8px 0;">' . esc_html( $product ) . '</td></tr>'
						. '<tr><td style="padding:8px 0;font-weight:bold;">Mức độ hài lòng:</td><td style="padding:8px 0;color:#d99000;font-weight:bold;">' . esc_html( $stars ) . ' (' . $rating . '/5 sao)</td></tr>'
						. '<tr><td style="padding:8px 0;font-weight:bold;">Họ và tên:</td><td style="padding:8px 0;">' . esc_html( $name ) . '</td></tr>'
						. '<tr><td style="padding:8px 0;font-weight:bold;">Số điện thoại:</td><td style="padding:8px 0;">' . esc_html( $phone ) . '</td></tr>'
						. '<tr><td style="padding:8px 0;font-weight:bold;">Email:</td><td style="padding:8px 0;">' . esc_html( $email ? $email : 'Chưa cung cấp' ) . '</td></tr>'
						. '<tr><td style="padding:8px 0;font-weight:bold;">Kênh mua / Mã đơn:</td><td style="padding:8px 0;">' . esc_html( $channel ) . '</td></tr>'
						. '<tr><td style="padding:8px 0;font-weight:bold;">Điểm hài lòng:</td><td style="padding:8px 0;">' . esc_html( $tags ) . '</td></tr>'
						. '</table>'
						. '<div style="padding:16px;background:#ffffff;border-radius:12px;border:1px solid #e1eef7;">'
						. '<strong style="display:block;margin-bottom:8px;">Nội dung chi tiết:</strong>'
						. '<p style="margin:0;white-space:pre-wrap;line-height:1.6;">' . nl2br( esc_html( $message ) ) . '</p>'
						. '</div></div>';
				} else {
					$raw_html = isset( $body['html'] ) ? wp_kses_post( $body['html'] ) : '';
					$raw_text = isset( $body['text'] ) ? nl2br( esc_html( sanitize_textarea_field( $body['text'] ) ) ) : '';
					$html     = $raw_html ? $raw_html : $raw_text;
					if ( ! empty( $body['reply_to'] ) && is_email( $body['reply_to'] ) ) {
						$headers[] = 'Reply-To: ' . sanitize_email( $body['reply_to'] );
					}
				}

				if ( empty( $html ) ) {
					return new WP_REST_Response(
						array(
							'success' => false,
							'error'   => 'Nội dung email trống.',
						),
						400
					);
				}

				$sent = wp_mail( $to, $subject, $html, $headers );
				if ( ! $sent ) {
					return new WP_REST_Response(
						array(
							'success' => false,
							'error'   => 'Không thể gửi email. Vui lòng kiểm tra cấu hình WP Mail SMTP trên hosting.',
						),
						500
					);
				}

				return new WP_REST_Response(
					array(
						'success' => true,
						'message' => 'Gửi email thành công!',
					),
					200
				);
			},
		)
	);
}
add_action( 'rest_api_init', 'miwako_register_rest_routes' );

/**
 * Canonical list of Miwako pages to auto-create / bulk-activate.
 */
function miwako_get_required_pages_config() {
	return array(
		array(
			'slug'     => 'trang-chu',
			'title'    => 'Trang chủ',
			'template' => 'default',
			'is_front' => true,
		),
		array(
			'slug'     => 'miwako',
			'title'    => 'Dinh dưỡng hữu cơ Miwako',
			'template' => 'page-miwako.php',
		),
		array(
			'slug'     => 'miwako-a-plus',
			'title'    => 'Dinh dưỡng công thức hữu cơ Miwako A+',
			'template' => 'page-miwako-a-plus.php',
		),
		array(
			'slug'     => 'cau-chuyen-thuong-hieu',
			'title'    => 'Câu chuyện thương hiệu',
			'template' => 'page-cau-chuyen-thuong-hieu.php',
		),
		array(
			'slug'     => 'dinh-duong',
			'title'    => 'Dinh dưỡng thực vật',
			'template' => 'page-dinh-duong.php',
		),
		array(
			'slug'     => 'chung-nhan',
			'title'    => 'Chứng nhận & Giải thưởng',
			'template' => 'page-chung-nhan.php',
		),
		array(
			'slug'     => 'thuat-ngu',
			'title'    => 'Từ điển thuật ngữ dinh dưỡng',
			'template' => 'page-thuat-ngu.php',
		),
		array(
			'slug'     => 'danh-gia',
			'title'    => 'Đánh giá khách hàng',
			'template' => 'page-danh-gia.php',
		),
		array(
			'slug'     => 'dat-lich',
			'title'    => 'Liên hệ & Tư vấn',
			'template' => 'page-dat-lich.php',
		),
		array(
			'slug'       => 'chinh-sach-quyen-rieng-tu',
			'title'      => 'Chính sách quyền riêng tư',
			'template'   => 'page-chinh-sach-quyen-rieng-tu.php',
			'is_privacy' => true,
		),
	);
}

/**
 * Find a page by slug, including draft/pending/private/trash statuses.
 */
function miwako_find_page_by_slug( $slug ) {
	$pages = get_posts(
		array(
			'name'        => $slug,
			'post_type'   => 'page',
			'post_status' => array( 'publish', 'draft', 'pending', 'private', 'future', 'trash' ),
			'numberposts' => 1,
		)
	);
	return ! empty( $pages ) ? $pages[0] : null;
}

/**
 * Bulk-activate / create all missing Miwako pages and configure homepage + permalinks.
 *
 * @return array Summary counts ('created', 'activated', 'already_ok', 'errors').
 */
function miwako_activate_all_pages() {
	$summary = array(
		'created'    => 0,
		'activated'  => 0,
		'already_ok' => 0,
		'errors'     => array(),
	);

	foreach ( miwako_get_required_pages_config() as $cfg ) {
		$slug     = $cfg['slug'];
		$existing = miwako_find_page_by_slug( $slug );
		$page_id  = 0;

		if ( ! $existing ) {
			$inserted = wp_insert_post(
				array(
					'post_title'   => $cfg['title'],
					'post_name'    => $slug,
					'post_status'  => 'publish',
					'post_type'    => 'page',
					'post_content' => '',
				),
				true
			);
			if ( is_wp_error( $inserted ) ) {
				$summary['errors'][] = $slug . ': ' . $inserted->get_error_message();
				continue;
			}
			$page_id = (int) $inserted;
			++$summary['created'];
		} else {
			$page_id = (int) $existing->ID;
			$changed = false;

			if ( 'trash' === $existing->post_status ) {
				wp_untrash_post( $page_id );
				$changed = true;
			}
			if ( 'publish' !== get_post_status( $page_id ) ) {
				wp_update_post(
					array(
						'ID'          => $page_id,
						'post_status' => 'publish',
					)
				);
				$changed = true;
			}

			if ( $changed ) {
				++$summary['activated'];
			} else {
				++$summary['already_ok'];
			}
		}

		if ( $page_id > 0 && 'default' !== $cfg['template'] ) {
			update_post_meta( $page_id, '_wp_page_template', $cfg['template'] );
		}

		if ( ! empty( $cfg['is_front'] ) && $page_id > 0 ) {
			update_option( 'show_on_front', 'page' );
			update_option( 'page_on_front', $page_id );
		}

		if ( ! empty( $cfg['is_privacy'] ) && $page_id > 0 ) {
			update_option( 'wp_page_for_privacy_policy', $page_id );
		}
	}

	if ( '' === get_option( 'permalink_structure' ) ) {
		update_option( 'permalink_structure', '/%postname%/' );
	}
	flush_rewrite_rules();

	return $summary;
}

/**
 * Auto-provision missing pages right when the theme is activated.
 */
add_action( 'after_switch_theme', 'miwako_activate_all_pages' );

/**
 * Register "Kích hoạt trang Miwako" submenu under Appearance.
 */
function miwako_register_pages_activator_menu() {
	add_theme_page(
		'Kích hoạt trang Miwako',
		'Kích hoạt trang Miwako',
		'manage_options',
		'miwako-pages-activator',
		'miwako_render_pages_activator_screen'
	);
}
add_action( 'admin_menu', 'miwako_register_pages_activator_menu' );

/**
 * Show admin notice if any required Miwako page is missing or not published.
 */
function miwako_missing_pages_admin_notice() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$screen = function_exists( 'get_current_screen' ) ? get_current_screen() : null;
	if ( $screen && 'appearance_page_miwako-pages-activator' === $screen->id ) {
		return;
	}

	$missing_count = 0;
	foreach ( miwako_get_required_pages_config() as $cfg ) {
		$page = miwako_find_page_by_slug( $cfg['slug'] );
		if ( ! $page || 'publish' !== $page->post_status ) {
			++$missing_count;
		}
	}

	if ( $missing_count > 0 ) {
		$url = admin_url( 'themes.php?page=miwako-pages-activator' );
		echo '<div class="notice notice-warning is-dismissible"><p>';
		echo '<strong>Miwako Theme:</strong> Hiện có <strong>' . (int) $missing_count . '</strong> trang chưa được tạo hoặc chưa kích hoạt. ';
		echo '<a href="' . esc_url( $url ) . '" class="button button-primary" style="margin-left:8px;">Kích hoạt hàng loạt ngay</a>';
		echo '</p></div>';
	}
}
add_action( 'admin_notices', 'miwako_missing_pages_admin_notice' );

/**
 * Render the Bulk Page Activator admin page.
 */
function miwako_render_pages_activator_screen() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}

	$result_notice = '';
	if ( isset( $_POST['miwako_bulk_activate_submit'] ) ) {
		check_admin_referer( 'miwako_bulk_activate_pages' );
		$summary       = miwako_activate_all_pages();
		$result_notice = sprintf(
			'<div class="notice notice-success is-dismissible"><p><strong>Hoàn tất đồng bộ!</strong> Tạo mới: <strong>%d</strong> trang | Kích hoạt lại: <strong>%d</strong> trang | Đã sẵn sàng: <strong>%d</strong> trang.</p></div>',
			(int) $summary['created'],
			(int) $summary['activated'],
			(int) $summary['already_ok']
		);
	}
	?>
	<div class="wrap">
		<h1>Kích hoạt hàng loạt trang Miwako Việt Nam</h1>
		<p>Công cụ tự động kiểm tra 10 trang chuẩn của website Miwako. Trang nào chưa có hoặc đang ở nháp/thùng rác sẽ được tạo mới, xuất bản và gắn đúng Template tự động.</p>
		<?php echo $result_notice; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>

		<form method="post" style="margin: 16px 0 24px;">
			<?php wp_nonce_field( 'miwako_bulk_activate_pages' ); ?>
			<button type="submit" name="miwako_bulk_activate_submit" class="button button-primary button-hero">
				Kích hoạt tất cả trang còn thiếu
			</button>
		</form>

		<table class="widefat fixed striped">
			<thead>
				<tr>
					<th style="width:22%;">Tên trang</th>
					<th style="width:20%;">Slug URL</th>
					<th style="width:24%;">Page Template</th>
					<th style="width:18%;">Trạng thái</th>
					<th style="width:16%;">Xem nhanh</th>
				</tr>
			</thead>
			<tbody>
				<?php foreach ( miwako_get_required_pages_config() as $cfg ) : ?>
					<?php
					$page       = miwako_find_page_by_slug( $cfg['slug'] );
					$status_txt = '<span style="color:#b32d2e;font-weight:600;">✖ Chưa tạo</span>';
					$link_html  = '—';
					if ( $page ) {
						if ( 'publish' === $page->post_status ) {
							$status_txt = '<span style="color:#007017;font-weight:600;">✔ Đang hoạt động</span>';
							$view_url   = ! empty( $cfg['is_front'] ) ? home_url( '/' ) : get_permalink( $page->ID );
							$link_html  = '<a href="' . esc_url( $view_url ) . '" target="_blank">Mở trang ↗</a>';
						} else {
							$status_txt = '<span style="color:#996800;font-weight:600;">⏸ ' . esc_html( $page->post_status ) . '</span>';
							$link_html  = '<a href="' . esc_url( get_edit_post_link( $page->ID ) ) . '">Chỉnh sửa</a>';
						}
					}
					?>
					<tr>
						<td><strong><?php echo esc_html( $cfg['title'] ); ?></strong></td>
						<td><code>/<?php echo esc_html( ! empty( $cfg['is_front'] ) ? '' : $cfg['slug'] ); ?></code></td>
						<td><code><?php echo esc_html( $cfg['template'] ); ?></code></td>
						<td><?php echo $status_txt; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
						<td><?php echo $link_html; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>
	<?php
}

