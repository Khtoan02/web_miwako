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
