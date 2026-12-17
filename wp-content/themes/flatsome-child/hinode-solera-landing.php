<?php
/**
 * Ladi Page Triển Khai Dự Án: Chung cư Hinode Solera - 28A Phạm Hùng
 * Chuyên dụng chạy Google Ads (No-Index tuyệt đối, tối ưu tốc độ & tỷ lệ chuyển đổi lead).
 * Tích hợp đồng bộ lead về WordPress (Flamingo Inbound + Email CĐT/Sale + Admin Backup CSV).
 */

defined( 'ABSPATH' ) || exit;

define( 'HS_SOLERA_SLUG', 'hinode-solera' );
define( 'HS_SOLERA_OPTION_LEADS', 'hs_solera_leads_log' );
define( 'HS_SOLERA_HOTLINE_DISPLAY', '0855.220.000' );
define( 'HS_SOLERA_HOTLINE_TEL', '0855220000' );
define( 'HS_SOLERA_ZALO_URL', 'https://zalo.me/0855220000' );

/**
 * Kiểm tra đường dẫn request có khớp route /hinode-solera/ hay không.
 */
function hs_solera_is_landing_request() {
	if ( empty( $_SERVER['REQUEST_URI'] ) ) {
		return false;
	}
	$req_path  = wp_parse_url( $_SERVER['REQUEST_URI'], PHP_URL_PATH );
	$home_path = wp_parse_url( home_url( '/' ), PHP_URL_PATH );
	if ( $home_path && '/' !== $home_path && 0 === strpos( $req_path, $home_path ) ) {
		$req_path = substr( $req_path, strlen( $home_path ) );
	}
	$slug = trim( (string) $req_path, '/' );
	return in_array( $slug, array( HS_SOLERA_SLUG, 'hinode-solera-28a-pham-hung' ), true );
}

/**
 * Tắt redirect_canonical nếu là link Ladi Page Hinode Solera để tránh WP tự redirect nhầm.
 */
add_filter( 'redirect_canonical', function( $redirect_url ) {
	if ( hs_solera_is_landing_request() ) {
		return false;
	}
	return $redirect_url;
}, 1 );

/**
 * Ngăn cache trang chủ / theme Flatsome can thiệp và xuất thẳng Ladi Page độc lập.
 */
add_action( 'template_redirect', function() {
	if ( ! hs_solera_is_landing_request() ) {
		return;
	}

	global $wp_query;
	if ( $wp_query ) {
		$wp_query->is_404 = false;
	}

	status_header( 200 );
	header( 'Content-Type: text/html; charset=UTF-8' );
	// Đảm bảo Google Search tuyệt đối không index, trong khi AdsBot vẫn đọc trang bình thường.
	header( 'X-Robots-Tag: noindex, nofollow, noarchive, nosnippet', true );

	hs_solera_render_landing_page();
	exit;
}, -10 );

/**
 * Xử lý AJAX thu lead từ Ladi Page Hinode Solera (không dùng nonce dễ hết hạn khi cache).
 */
add_action( 'wp_ajax_nopriv_hs_submit_lead', 'hs_solera_handle_ajax_lead' );
add_action( 'wp_ajax_hs_submit_lead', 'hs_solera_handle_ajax_lead' );

function hs_solera_handle_ajax_lead() {
	// Honeypot chống spam bot
	if ( ! empty( $_POST['website_url'] ) ) {
		wp_send_json_success( array( 'message' => 'Đã tiếp nhận thông tin!' ) );
	}

	$name      = isset( $_POST['name'] ) ? sanitize_text_field( wp_unslash( $_POST['name'] ) ) : '';
	$phone_raw = isset( $_POST['phone'] ) ? sanitize_text_field( wp_unslash( $_POST['phone'] ) ) : '';
	$email     = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	$unit_type = isset( $_POST['unit_type'] ) ? sanitize_text_field( wp_unslash( $_POST['unit_type'] ) ) : 'Nhận bảng giá đầy đủ';
	$note      = isset( $_POST['note'] ) ? sanitize_textarea_field( wp_unslash( $_POST['note'] ) ) : '';
	$source    = isset( $_POST['source_btn'] ) ? sanitize_text_field( wp_unslash( $_POST['source_btn'] ) ) : 'Form chính';
	$page_url  = isset( $_POST['page_url'] ) ? esc_url_raw( wp_unslash( $_POST['page_url'] ) ) : '';
	$device    = isset( $_POST['device'] ) ? sanitize_text_field( wp_unslash( $_POST['device'] ) ) : ( wp_is_mobile() ? 'Mobile' : 'Desktop' );
	$utm       = isset( $_POST['utm'] ) ? sanitize_text_field( wp_unslash( $_POST['utm'] ) ) : '';

	if ( mb_strlen( $name ) < 2 ) {
		wp_send_json_error( array( 'message' => 'Vui lòng nhập Họ và tên của Quý khách.' ), 400 );
	}

	$phone_digits = preg_replace( '/\D+/', '', $phone_raw );
	if ( 0 === strpos( $phone_digits, '84' ) && strlen( $phone_digits ) >= 11 ) {
		$phone_digits = '0' . substr( $phone_digits, 2 );
	}
	if ( ! preg_match( '/^0[35789][0-9]{8}$/', $phone_digits ) && ! preg_match( '/^0[0-9]{9,10}$/', $phone_digits ) ) {
		wp_send_json_error( array( 'message' => 'Số điện thoại chưa hợp lệ (ví dụ: 09xx.xxx.xxx).' ), 400 );
	}

	// Giới hạn chống spam theo IP (tối đa 6 lần / 10 phút)
	$ip      = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$rl_key  = 'hs_rl_' . md5( $ip );
	$rl_hits = (int) get_transient( $rl_key );
	if ( $rl_hits >= 6 ) {
		wp_send_json_error( array( 'message' => 'Bạn vừa gửi yêu cầu. Vui lòng chờ ít phút hoặc gọi Hotline ' . HS_SOLERA_HOTLINE_DISPLAY . '.' ), 429 );
	}
	set_transient( $rl_key, $rl_hits + 1, 10 * MINUTE_IN_SECONDS );

	$created_at = current_time( 'mysql' );
	$message_summary = trim(
		"Quan tâm: {$unit_type}\n" .
		"Vị trí bấm: {$source}\n" .
		( $note ? "Ghi chú: {$note}\n" : '' ) .
		( $utm ? "Tracking ADS: {$utm}\n" : '' ) .
		"Thiết bị: {$device}"
	);

	// 1. Lưu trực tiếp vào Flamingo Inbound Messages (nếu plugin Flamingo đang kích hoạt)
	$flamingo_id = 0;
	if ( class_exists( 'Flamingo_Inbound_Message' ) ) {
		$inbound = Flamingo_Inbound_Message::add( array(
			'channel'    => 'hinode-solera-ads',
			'status'     => 'ok',
			'subject'    => '[Hinode Solera 28A Phạm Hùng] Khách ĐK: ' . $name . ' - ' . $phone_digits,
			'from'       => $name . ' <' . ( $email ?: $phone_digits . '@no-email.local' ) . '>',
			'from_name'  => $name,
			'from_email' => $email,
			'fields'     => array(
				'your-name'    => $name,
				'your-phone'   => $phone_digits,
				'your-email'   => $email,
				'your-message' => $message_summary,
				'du_an'        => 'Chung cư Hinode Solera - 28A Phạm Hùng',
				'nguon_trang'  => 'Ladi Page Google Ads Hinode Solera (' . $source . ')',
				'link_nguon'   => $page_url ?: home_url( '/' . HS_SOLERA_SLUG . '/' ),
				'thiet_bi'     => $device,
				'utm_ads'      => $utm,
			),
			'meta'       => array(
				'remote_ip' => $ip,
				'user_agent' => isset( $_SERVER['HTTP_USER_AGENT'] ) ? sanitize_text_field( wp_unslash( $_SERVER['HTTP_USER_AGENT'] ) ) : '',
			),
		) );
		if ( is_object( $inbound ) && method_exists( $inbound, 'id' ) ) {
			$flamingo_id = (int) $inbound->id();
		}
	}

	// 2. Lưu backup trong wp_options (giữ tối đa 500 lead gần nhất, không nặng DB)
	$backup = get_option( HS_SOLERA_OPTION_LEADS, array() );
	if ( ! is_array( $backup ) ) {
		$backup = array();
	}
	array_unshift( $backup, array(
		'time'       => $created_at,
		'name'       => $name,
		'phone'      => $phone_digits,
		'email'      => $email,
		'unit_type'  => $unit_type,
		'note'       => $note,
		'source_btn' => $source,
		'utm'        => $utm,
		'device'     => $device,
		'page_url'   => $page_url,
		'flamingo'   => $flamingo_id,
	) );
	if ( count( $backup ) > 500 ) {
		$backup = array_slice( $backup, 0, 500 );
	}
	update_option( HS_SOLERA_OPTION_LEADS, $backup, false );

	// 3. Gửi Email thông báo (ưu tiên email cấu hình trong CF7 Form ID 10, fallback admin_email)
	$recipient = get_option( 'admin_email' );
	$cf7_mail  = get_post_meta( 10, '_mail', true );
	if ( is_array( $cf7_mail ) && ! empty( $cf7_mail['recipient'] ) && false === strpos( $cf7_mail['recipient'], '[your-' ) ) {
		$recipient = $cf7_mail['recipient'];
	}
	if ( $recipient ) {
		$subject = '[LEAD ADS] Hinode Solera 28A Phạm Hùng - ' . $name . ' (' . $phone_digits . ')';
		$body    = "<h2>Khách hàng mới đăng ký từ Ladi Page Hinode Solera - 28A Phạm Hùng</h2>"
			. "<table border='1' cellpadding='8' cellspacing='0' style='border-collapse:collapse;font-family:Arial,sans-serif;font-size:14px;'>"
			. "<tr><td><strong>Họ và tên</strong></td><td>" . esc_html( $name ) . "</td></tr>"
			. "<tr><td><strong>Số điện thoại / Zalo</strong></td><td><a href='tel:" . esc_attr( $phone_digits ) . "'>" . esc_html( $phone_digits ) . "</a></td></tr>"
			. ( $email ? "<tr><td><strong>Email</strong></td><td>" . esc_html( $email ) . "</td></tr>" : '' )
			. "<tr><td><strong>Sản phẩm quan tâm</strong></td><td>" . esc_html( $unit_type ) . "</td></tr>"
			. ( $note ? "<tr><td><strong>Nhu cầu / Ghi chú</strong></td><td>" . nl2br( esc_html( $note ) ) . "</td></tr>" : '' )
			. "<tr><td><strong>Vị trí đăng ký</strong></td><td>" . esc_html( $source ) . "</td></tr>"
			. ( $utm ? "<tr><td><strong>Tracking Ads / UTM</strong></td><td>" . esc_html( $utm ) . "</td></tr>" : '' )
			. "<tr><td><strong>Thiết bị</strong></td><td>" . esc_html( $device ) . "</td></tr>"
			. "<tr><td><strong>Link nguồn</strong></td><td>" . esc_html( $page_url ) . "</td></tr>"
			. "<tr><td><strong>Thời gian</strong></td><td>" . esc_html( $created_at ) . "</td></tr>"
			. "</table>";
		$headers = array( 'Content-Type: text/html; charset=UTF-8' );
		wp_mail( $recipient, $subject, $body, $headers );
	}

	wp_send_json_success( array(
		'message' => 'Đăng ký thành công! Chuyên viên sẽ gửi Bảng giá & Mặt bằng chi tiết qua Zalo/SĐT ' . $phone_digits . ' trong ít phút.',
		'phone'   => $phone_digits,
	) );
}

/**
 * Trang quản trị xem & xuất CSV danh sách Lead Hinode Solera trong WP Admin.
 */
add_action( 'admin_menu', function() {
	add_menu_page(
		'Lead Hinode Solera',
		'Lead Hinode Solera',
		'manage_options',
		'hs-solera-leads',
		'hs_solera_render_admin_leads_page',
		'dashicons-megaphone',
		27
	);
} );

function hs_solera_render_admin_leads_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$leads    = get_option( HS_SOLERA_OPTION_LEADS, array() );
	$land_url = home_url( '/' . HS_SOLERA_SLUG . '/' );
	?>
	<div class="wrap">
		<h1>Danh Sách Khách Hàng Đăng Ký - Hinode Solera (28A Phạm Hùng)</h1>
		<p>
			<strong>Link Ladi Page chạy Google Ads (No-Index):</strong>
			<a href="<?php echo esc_url( $land_url ); ?>" target="_blank" rel="noopener"><?php echo esc_html( $land_url ); ?></a>
			&nbsp;|&nbsp; Dữ liệu đồng thời được đồng bộ vào mục <strong>Flamingo &rarr; Inbound Messages</strong>.
		</p>
		<table class="widefat striped" style="margin-top:14px;">
			<thead>
				<tr>
					<th>Thời gian</th>
					<th>Họ và tên</th>
					<th>Số điện thoại</th>
					<th>Sản phẩm quan tâm</th>
					<th>Ghi chú</th>
					<th>Nguồn nút / Form</th>
					<th>UTM / Thiết bị</th>
				</tr>
			</thead>
			<tbody>
				<?php if ( empty( $leads ) ) : ?>
					<tr><td colspan="7">Chưa có khách hàng nào đăng ký từ Ladi Page.</td></tr>
				<?php else : ?>
					<?php foreach ( $leads as $row ) : ?>
						<tr>
							<td><?php echo esc_html( $row['time'] ?? '' ); ?></td>
							<td><strong><?php echo esc_html( $row['name'] ?? '' ); ?></strong></td>
							<td><a href="tel:<?php echo esc_attr( $row['phone'] ?? '' ); ?>"><?php echo esc_html( $row['phone'] ?? '' ); ?></a></td>
							<td><?php echo esc_html( $row['unit_type'] ?? '' ); ?></td>
							<td><?php echo esc_html( $row['note'] ?? '' ); ?></td>
							<td><?php echo esc_html( $row['source_btn'] ?? '' ); ?></td>
							<td><?php echo esc_html( trim( ( $row['device'] ?? '' ) . ' ' . ( $row['utm'] ?? '' ) ) ); ?></td>
						</tr>
					<?php endforeach; ?>
				<?php endif; ?>
			</tbody>
		</table>
	</div>
	<?php
}

/**
 * Render toàn bộ giao diện Ladi Page độc lập (HTML5 chuẩn Ads, tối ưu Core Web Vitals).
 */
function hs_solera_render_landing_page() {
	$img_base = get_stylesheet_directory_uri() . '/assets/hinode-solera/';
	$ajax_url = admin_url( 'admin-ajax.php' );
	$page_url = home_url( '/' . HS_SOLERA_SLUG . '/' );

	$units_matrix = array(
		array( 'code' => 'S-01', 'type' => '1PN', 'type_label' => '1 Phòng Ngủ', 'area' => '57.1 m²', 'desc' => 'Thiết kế tối ưu, logia thoáng, lý tưởng cho chuyên gia & đầu tư cho thuê' ),
		array( 'code' => 'S-06', 'type' => '1PN', 'type_label' => '1 Phòng Ngủ', 'area' => '54.3 m²', 'desc' => 'Suất đầu tư tối ưu nhất tòa tháp, công năng trọn vẹn' ),
		array( 'code' => 'S-11', 'type' => '1PN', 'type_label' => '1 Phòng Ngủ', 'area' => '57.1 m²', 'desc' => 'Gần cụm thang máy, di chuyển thuận tiện, đón sáng tự nhiên' ),
		array( 'code' => 'S-12', 'type' => '1PN', 'type_label' => '1 Phòng Ngủ', 'area' => '57.1 m²', 'desc' => 'Không gian riêng tư yên tĩnh, logia giặt phơi tách biệt' ),
		array( 'code' => 'S-15', 'type' => '1PN', 'type_label' => '1 Phòng Ngủ', 'area' => '57.1 m²', 'desc' => 'Phòng khách liền bếp thoáng đãng, dễ cho chuyên gia thuê' ),
		array( 'code' => 'S-05', 'type' => '2PN', 'type_label' => '2 Phòng Ngủ', 'area' => '87.8 m²', 'desc' => '2PN – 2WC rộng rãi, có bồn tắm Master, bàn ăn 6 ghế' ),
		array( 'code' => 'S-07', 'type' => '2PN', 'type_label' => '2 Phòng Ngủ', 'area' => '87.8 m²', 'desc' => 'Bố trí vuông vắn, không gian sinh hoạt chung ấm cúng' ),
		array( 'code' => 'S-10', 'type' => '2PN', 'type_label' => '2 Phòng Ngủ', 'area' => '88.3 m²', 'desc' => 'Căn góc thoáng 2 chiều, diện tích lớn nhất dòng 2PN' ),
		array( 'code' => 'S-12A', 'type' => '2PN', 'type_label' => '2 Phòng Ngủ', 'area' => '87.7 m²', 'desc' => 'Tầm view rộng mở, tối ưu đón gió & ánh sáng tự nhiên' ),
		array( 'code' => 'S-12B', 'type' => '2PN', 'type_label' => '2 Phòng Ngủ', 'area' => '87.7 m²', 'desc' => 'Bếp thông minh kết nối logia, phù hợp gia đình trẻ' ),
		array( 'code' => 'S-08', 'type' => '3PN', 'type_label' => '3 Phòng Ngủ', 'area' => '122.7 m²', 'desc' => '3PN hạng sang, phòng khách rộng, 2WC (bồn tắm), 2 logia' ),
		array( 'code' => 'S-02', 'type' => 'DK11', 'type_label' => 'Dual Key 1+1', 'area' => '88.5 m²', 'desc' => 'Căn góc 2 không gian độc lập, vừa ở vừa cho thuê linh hoạt' ),
		array( 'code' => 'S-03A', 'type' => 'DK11', 'type_label' => 'Dual Key 1+1', 'area' => '122.2 m²', 'desc' => 'Dual Key 1+1 diện tích lớn, 2 lối vào riêng tư hoàn toàn' ),
		array( 'code' => 'S-03', 'type' => 'DK21', 'type_label' => 'Dual Key 2+1', 'area' => '159.4 m²', 'desc' => 'Phiên bản giới hạn mặt Phạm Hùng: 2 căn độc lập, ban công panorama' ),
		array( 'code' => 'S-09', 'type' => 'DK21', 'type_label' => 'Dual Key 2+1', 'area' => '159.4 m²', 'desc' => 'Căn góc siêu rộng 159.4 m², 2 bếp 2 phòng khách cho đại gia đình' ),
	);

	$handover_specs = array(
		array(
			'group_id' => 'san',
			'roman'    => 'I',
			'title'    => 'SÀN CĂN HỘ',
			'items'    => array(
				array( '1', 'Phòng khách', 'Sàn gỗ cốt HDF cao cấp nhập khẩu' ),
				array( '2', 'Tiền sảnh', 'Gạch Porcelain cao cấp' ),
				array( '3', 'Phòng ngủ', 'Sàn gỗ cốt HDF cao cấp nhập khẩu' ),
				array( '4', 'Phòng vệ sinh', 'Gạch Porcelain cao cấp' ),
				array( '5', 'Bếp', 'Gạch Porcelain cao cấp / Sàn gỗ cốt HDF cao cấp nhập khẩu' ),
				array( '6', 'Logia', 'Gạch Porcelain cao cấp' ),
				array( '7', 'Chân cửa', 'Đá Granite đen kim sa hạt trung' ),
			),
		),
		array(
			'group_id' => 'tuong',
			'roman'    => 'II',
			'title'    => 'TƯỜNG',
			'items'    => array(
				array( '8', 'Phòng khách, phòng ngủ, bếp, logia', 'Trát, hoàn thiện sơn bả Jotun' ),
				array( '9', 'Phòng vệ sinh', 'Gạch Porcelain cao cấp' ),
			),
		),
		array(
			'group_id' => 'tran',
			'roman'    => 'III',
			'title'    => 'TRẦN',
			'items'    => array(
				array( '10', 'Phòng khách, phòng ngủ, bếp', 'Tấm thạch cao Knauf • Xương Nanotech • Sơn bả Jotun' ),
				array( '11', 'Logia', 'Tấm thạch cao Knauf tiêu chuẩn chống ẩm • Xương Nanotech • Sơn bả Jotun' ),
				array( '12', 'Phòng vệ sinh', 'Tấm thạch cao Knauf tiêu chuẩn chống ẩm • Xương Nanotech • Sơn bả Jotun' ),
			),
		),
		array(
			'group_id' => 'cua',
			'roman'    => 'IV',
			'title'    => 'CỬA ĐI VÀ CỬA SỔ',
			'items'    => array(
				array( '13', 'Cửa sổ / cửa lùa / cửa mở quay (nhôm kính / vách kính)', 'Nhôm hệ Xingfa • Kính dán an toàn Việt Nhật • Phụ kiện KinLong' ),
				array( '14', 'Cửa chính', 'Cửa gỗ công nghiệp chống cháy, phủ Laminate' ),
				array( '15', 'Khóa từ vân tay cửa chính', 'Khóa điện tử Hafele' ),
				array( '16', 'Cửa thông phòng', 'Cửa gỗ công nghiệp phủ Laminate' ),
				array( '17', 'Cửa phòng vệ sinh', 'Cửa gỗ công nghiệp phủ Laminate' ),
				array( '18', 'Phụ kiện, tay nắm, khóa', 'Hoàn chỉnh đồng bộ KinLong' ),
			),
		),
		array(
			'group_id' => 'lancan',
			'roman'    => 'V',
			'title'    => 'LAN CAN LOGIA',
			'items'    => array(
				array( '19', 'Logia', 'Lan can kính trụ inox KinLong • Louver nhôm sơn tĩnh điện (Logia phòng khách)' ),
			),
		),
		array(
			'group_id' => 'bep',
			'roman'    => 'VI',
			'title'    => 'THIẾT BỊ BẾP',
			'items'    => array(
				array( '20', 'Bếp từ', 'Electrolux / Hafele hoặc tương đương' ),
				array( '21', 'Máy hút mùi', 'Electrolux / Hafele hoặc tương đương' ),
			),
		),
	);
	?>
<!DOCTYPE html>
<html lang="vi">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="robots" content="noindex, nofollow, noarchive, nosnippet">
<meta name="googlebot" content="noindex, nofollow, noarchive, nosnippet">
<title>Hinode Solera - 28A Phạm Hùng | Bảng Giá Gốc &amp; Mặt Bằng Mới Nhất</title>
<meta name="description" content="Hinode Solera 28A Phạm Hùng - Tổ hợp 300 căn hộ hạng sang đối diện Hồ điều hòa Cầu Giấy. Nhận bảng giá gốc CĐT, mặt bằng 1PN - 3PN - Dual Key và lịch xem nhà thực tế.">
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Be+Vietnam+Pro:wght@400;500;600;700;800&family=Cormorant+Garamond:wght@600;700&display=swap" rel="stylesheet">
<link rel="preload" as="image" href="<?php echo esc_url( $img_base . 'phoi-canh-thap-ve-dem.webp' ); ?>">
<style>
:root {
	--bg-dark: #0b111c;
	--bg-dark-2: #121a29;
	--bg-ivory: #faf7f2;
	--bg-white: #ffffff;
	--burgundy: #7e1c2f;
	--burgundy-dark: #5f1322;
	--gold: #d4af63;
	--gold-light: #edd394;
	--gold-dark: #b38a3b;
	--text-dark: #161e2e;
	--text-muted: #526075;
	--border-light: #e7dfd1;
	--radius: 14px;
	--shadow-lg: 0 20px 50px rgba(8, 15, 30, 0.16);
}
*, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
html { scroll-behavior: smooth; font-size: 16px; }
body {
	font-family: 'Be Vietnam Pro', -apple-system, BlinkMacSystemFont, sans-serif;
	color: var(--text-dark);
	background: var(--bg-white);
	line-height: 1.65;
	-webkit-font-smoothing: antialiased;
	overflow-x: hidden;
}
img { max-width: 100%; height: auto; display: block; }
a { color: inherit; text-decoration: none; }
button { font-family: inherit; cursor: pointer; }
.font-serif { font-family: 'Cormorant Garamond', Georgia, serif; }
.container { width: 100%; max-width: 1200px; margin: 0 auto; padding: 0 20px; }

/* Header */
.hs-header {
	position: sticky; top: 0; z-index: 90;
	background: rgba(11, 17, 28, 0.94);
	backdrop-filter: blur(10px);
	border-bottom: 1px solid rgba(212, 175, 99, 0.22);
}
.hs-header-inner {
	display: flex; align-items: center; justify-content: space-between; gap: 16px;
	height: 70px;
}
.hs-brand { display: flex; align-items: center; gap: 12px; color: #fff; }
.hs-brand-mark {
	width: 42px; height: 42px; border-radius: 10px;
	background: linear-gradient(135deg, var(--burgundy), #470d18);
	border: 1px solid var(--gold);
	display: grid; place-items: center;
	font-family: 'Cormorant Garamond', serif; font-weight: 700; font-size: 20px; color: var(--gold-light);
	letter-spacing: 0.5px;
}
.hs-brand-text strong { display: block; font-size: 16px; letter-spacing: 1px; color: var(--gold-light); line-height: 1.15; }
.hs-brand-text span { display: block; font-size: 11px; color: #cbd5e1; letter-spacing: 0.6px; }
.hs-nav { display: flex; align-items: center; gap: 22px; }
.hs-nav a { color: #e2e8f0; font-size: 13.5px; font-weight: 600; transition: color .2s; white-space: nowrap; }
.hs-nav a:hover { color: var(--gold-light); }
.hs-header-actions { display: flex; align-items: center; gap: 10px; }
.hs-hotline-pill {
	display: inline-flex; align-items: center; gap: 7px;
	padding: 9px 14px; border-radius: 999px;
	background: rgba(255, 255, 255, 0.08); border: 1px solid rgba(212, 175, 99, 0.4);
	color: #fff; font-size: 13.5px; font-weight: 700; transition: all .2s; white-space: nowrap;
}
.hs-hotline-pill:hover { background: rgba(212, 175, 99, 0.18); border-color: var(--gold); }
.btn-gold {
	display: inline-flex; align-items: center; justify-content: center; gap: 8px;
	background: linear-gradient(135deg, #e7c87e 0%, #c4983f 100%);
	color: #16120a; font-weight: 800; font-size: 14px;
	padding: 11px 20px; border-radius: 9px; border: none;
	box-shadow: 0 8px 24px rgba(212, 175, 99, 0.28);
	transition: transform .2s, box-shadow .2s;
	white-space: nowrap;
}
.btn-gold:hover { transform: translateY(-1px); box-shadow: 0 12px 28px rgba(212, 175, 99, 0.42); }
.btn-outline-light {
	display: inline-flex; align-items: center; justify-content: center; gap: 8px;
	background: rgba(255,255,255,0.08); color: #fff; font-weight: 700; font-size: 14px;
	padding: 12px 20px; border-radius: 9px; border: 1px solid rgba(255,255,255,0.35);
	transition: all .2s;
}
.btn-outline-light:hover { background: rgba(255,255,255,0.16); border-color: var(--gold); }
.btn-burgundy {
	display: inline-flex; align-items: center; justify-content: center; gap: 8px;
	background: linear-gradient(135deg, var(--burgundy) 0%, var(--burgundy-dark) 100%);
	color: #fff; font-weight: 700; font-size: 14px;
	padding: 11px 20px; border-radius: 9px; border: none;
	box-shadow: 0 8px 20px rgba(126, 28, 47, 0.25);
	transition: transform .2s, box-shadow .2s;
}
.btn-burgundy:hover { transform: translateY(-1px); box-shadow: 0 12px 26px rgba(126, 28, 47, 0.36); }

/* Hero */
.hs-hero {
	position: relative;
	min-height: 640px;
	display: flex; align-items: center;
	padding: 46px 0 56px;
	background: var(--bg-dark);
	color: #fff;
	overflow: hidden;
}
.hs-hero-bg {
	position: absolute; inset: 0;
	background-image: url('<?php echo esc_url( $img_base . 'phoi-canh-thap-ve-dem.webp' ); ?>');
	background-size: cover; background-position: center;
	opacity: 0.42; transform: scale(1.02);
}
.hs-hero-overlay {
	position: absolute; inset: 0;
	background: linear-gradient(105deg, rgba(8, 13, 23, 0.94) 0%, rgba(11, 17, 28, 0.82) 55%, rgba(11, 17, 28, 0.70) 100%);
}
.hs-hero-grid {
	position: relative; z-index: 2;
	display: grid; grid-template-columns: 1.18fr 0.82fr; gap: 36px; align-items: center;
}
.hs-badge-row { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 16px; }
.hs-pill-gold {
	display: inline-flex; align-items: center; gap: 6px;
	padding: 6px 14px; border-radius: 999px;
	background: rgba(212, 175, 99, 0.16); border: 1px solid rgba(212, 175, 99, 0.5);
	color: var(--gold-light); font-size: 12px; font-weight: 700; letter-spacing: 0.8px; text-transform: uppercase;
}
.hs-pill-burgundy {
	display: inline-flex; align-items: center; gap: 6px;
	padding: 6px 14px; border-radius: 999px;
	background: rgba(126, 28, 47, 0.85); border: 1px solid rgba(255, 255, 255, 0.2);
	color: #fff; font-size: 12px; font-weight: 700; letter-spacing: 0.5px;
}
.hs-hero h1 {
	font-family: 'Cormorant Garamond', Georgia, serif;
	font-size: clamp(38px, 5vw, 58px); font-weight: 700; line-height: 1.06;
	letter-spacing: 0.5px; color: #fff; margin-bottom: 10px;
}
.hs-hero h1 span { color: var(--gold-light); display: block; font-size: clamp(22px, 2.7vw, 31px); font-family: 'Be Vietnam Pro', sans-serif; font-weight: 700; margin-top: 6px; }
.hs-hero-sub { font-size: 16px; color: #dbe4f0; max-width: 590px; margin-bottom: 24px; }
.hs-hero-stats {
	display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 26px; max-width: 580px;
}
.hs-stat-box {
	background: rgba(255, 255, 255, 0.06);
	border: 1px solid rgba(212, 175, 99, 0.26);
	border-radius: 10px; padding: 12px 14px;
}
.hs-stat-box strong { display: block; color: var(--gold-light); font-size: 16px; font-weight: 800; }
.hs-stat-box span { font-size: 12.5px; color: #cbd5e1; }
.hs-hero-ctas { display: flex; flex-wrap: wrap; gap: 12px; }

/* Lead Card */
.hs-lead-card {
	background: rgba(15, 23, 38, 0.92);
	backdrop-filter: blur(12px);
	border: 1.5px solid rgba(212, 175, 99, 0.6);
	border-radius: 16px; padding: 26px 24px;
	box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
}
.hs-lead-card-head { text-align: center; margin-bottom: 18px; }
.hs-lead-card-head .tag { color: var(--gold-light); font-size: 11.5px; font-weight: 800; letter-spacing: 1.4px; text-transform: uppercase; }
.hs-lead-card-head h2 { color: #fff; font-size: 20px; font-weight: 800; line-height: 1.3; margin: 5px 0 6px; }
.hs-lead-card-head p { color: #cbd5e1; font-size: 13px; }
.hs-form-group { margin-bottom: 12px; }
.hs-input, .hs-select, .hs-textarea {
	width: 100%; padding: 12px 14px; border-radius: 9px;
	border: 1px solid #cbd5e1; background: #fff; color: var(--text-dark);
	font-family: inherit; font-size: 14px; outline: none; transition: border-color .2s, box-shadow .2s;
}
.hs-input:focus, .hs-select:focus, .hs-textarea:focus {
	border-color: var(--gold-dark); box-shadow: 0 0 0 3px rgba(212, 175, 99, 0.22);
}
.hs-form-dark .hs-input, .hs-form-dark .hs-select, .hs-form-dark .hs-textarea {
	background: rgba(255, 255, 255, 0.96); border-color: rgba(212, 175, 99, 0.35);
}
.hs-submit-full { width: 100%; padding: 14px 18px; font-size: 15px; border-radius: 9px; text-transform: uppercase; letter-spacing: 0.4px; }
.hs-form-trust { text-align: center; font-size: 11.5px; color: #94a3b8; margin-top: 10px; }
.hs-form-msg { display: none; margin-top: 12px; padding: 12px 14px; border-radius: 9px; font-size: 13.5px; font-weight: 600; }
.hs-form-msg.ok { display: block; background: #ecfdf5; color: #065f46; border: 1px solid #6ee7b7; }
.hs-form-msg.err { display: block; background: #fef2f2; color: #991b1b; border: 1px solid #fca5a5; }
.hs-hp { position: absolute; left: -9999px; opacity: 0; height: 0; width: 0; }

/* Sections */
.hs-section { padding: 72px 0; }
.hs-section-ivory { background: var(--bg-ivory); }
.hs-section-dark { background: var(--bg-dark); color: #fff; }
.hs-sec-head { text-align: center; max-width: 760px; margin: 0 auto 42px; }
.hs-sec-eyebrow {
	display: inline-block; color: var(--burgundy); font-size: 12px; font-weight: 800;
	letter-spacing: 1.8px; text-transform: uppercase; margin-bottom: 8px;
}
.hs-section-dark .hs-sec-eyebrow { color: var(--gold-light); }
.hs-sec-title {
	font-family: 'Cormorant Garamond', Georgia, serif;
	font-size: clamp(30px, 3.8vw, 42px); font-weight: 700; line-height: 1.15; margin-bottom: 12px;
}
.hs-sec-desc { color: var(--text-muted); font-size: 15.5px; }
.hs-section-dark .hs-sec-desc { color: #cbd5e1; }

/* Overview */
.hs-overview-grid { display: grid; grid-template-columns: 0.95fr 1.05fr; gap: 38px; align-items: center; }
.hs-overview-photo-wrap { position: relative; border-radius: var(--radius); overflow: hidden; box-shadow: var(--shadow-lg); border: 1px solid var(--border-light); }
.hs-overview-photo-wrap img { width: 100%; height: 540px; object-fit: cover; }
.hs-photo-caption {
	position: absolute; bottom: 16px; left: 16px; right: 16px;
	background: rgba(11, 17, 28, 0.86); backdrop-filter: blur(8px);
	border: 1px solid rgba(212, 175, 99, 0.45); border-radius: 10px;
	padding: 12px 16px; color: #fff; font-size: 13px;
}
.hs-photo-caption strong { color: var(--gold-light); display: block; font-size: 14px; }
.hs-spec-list { border: 1px solid var(--border-light); border-radius: var(--radius); background: #fff; overflow: hidden; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.05); }
.hs-spec-row { display: grid; grid-template-columns: 185px 1fr; gap: 14px; padding: 13px 18px; border-bottom: 1px solid #f0ebe1; font-size: 14.5px; }
.hs-spec-row:last-child { border-bottom: none; }
.hs-spec-row:nth-child(even) { background: #fcfaf6; }
.hs-spec-label { font-weight: 700; color: var(--burgundy); }
.hs-spec-val { color: var(--text-dark); font-weight: 500; }

/* Location & View */
.hs-view-grid { display: grid; grid-template-columns: 1.05fr 0.95fr; gap: 32px; align-items: center; margin-bottom: 36px; }
.hs-img-card {
	border-radius: var(--radius); overflow: hidden; border: 1px solid rgba(212, 175, 99, 0.35);
	box-shadow: var(--shadow-lg); position: relative; background: #141c2c;
}
.hs-img-card img { width: 100%; height: 100%; object-fit: cover; transition: transform .4s ease; }
.hs-img-card:hover img { transform: scale(1.03); }
.hs-loc-cards { display: grid; grid-template-columns: 1fr; gap: 14px; }
.hs-loc-item {
	background: rgba(255, 255, 255, 0.05); border: 1px solid rgba(212, 175, 99, 0.22);
	border-radius: 12px; padding: 16px 18px; display: flex; gap: 14px; align-items: flex-start;
}
.hs-loc-num {
	width: 34px; height: 34px; flex-shrink: 0; border-radius: 8px;
	background: linear-gradient(135deg, var(--gold), var(--gold-dark)); color: #16120a;
	display: grid; place-items: center; font-weight: 800; font-size: 14px;
}
.hs-loc-item h3 { font-size: 15.5px; color: var(--gold-light); margin-bottom: 4px; }
.hs-loc-item p { font-size: 13.5px; color: #cbd5e1; line-height: 1.55; }

/* Amenities Gallery (3 drop-off & lobby renders) */
.hs-gallery-3 { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 20px; margin-top: 28px; }
.hs-gal-card {
	background: #141d2e; border-radius: var(--radius); overflow: hidden;
	border: 1px solid rgba(212, 175, 99, 0.28);
}
.hs-gal-card img { width: 100%; height: 225px; object-fit: cover; cursor: zoom-in; }
.hs-gal-body { padding: 16px 18px; }
.hs-gal-body h3 { color: var(--gold-light); font-size: 15.5px; margin-bottom: 5px; }
.hs-gal-body p { color: #cbd5e1; font-size: 13px; }
.hs-amenity-pills { display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 26px; }
.hs-amenity-pill {
	padding: 8px 16px; border-radius: 999px;
	background: rgba(212, 175, 99, 0.12); border: 1px solid rgba(212, 175, 99, 0.35);
	color: #f8fafc; font-size: 13.5px; font-weight: 600;
}

/* Floorplan & Unit Matrix */
.hs-floorplan-frame {
	background: #fff; border: 1.5px solid var(--border-light); border-radius: 16px;
	padding: 18px; box-shadow: var(--shadow-lg); margin-bottom: 28px; text-align: center;
}
.hs-floorplan-frame img { margin: 0 auto; border-radius: 10px; cursor: zoom-in; }
.hs-zoom-hint { font-size: 12.5px; color: var(--text-muted); margin-top: 10px; }
.hs-filter-tabs { display: flex; flex-wrap: wrap; justify-content: center; gap: 8px; margin-bottom: 22px; }
.hs-tab-btn {
	padding: 9px 16px; border-radius: 999px; border: 1px solid #d6ccba;
	background: #fff; color: var(--text-dark); font-size: 13.5px; font-weight: 700; transition: all .2s;
}
.hs-tab-btn.active, .hs-tab-btn:hover {
	background: var(--burgundy); color: #fff; border-color: var(--burgundy);
}
.hs-unit-table-wrap {
	background: #fff; border-radius: 14px; border: 1px solid var(--border-light);
	overflow-x: auto; box-shadow: 0 10px 30px rgba(15, 23, 42, 0.06);
}
.hs-unit-table { width: 100%; border-collapse: collapse; min-width: 680px; font-size: 14px; }
.hs-unit-table th {
	background: var(--bg-dark); color: var(--gold-light); text-align: left;
	padding: 13px 16px; font-weight: 700; font-size: 13px; text-transform: uppercase; letter-spacing: 0.4px;
}
.hs-unit-table td { padding: 12px 16px; border-bottom: 1px solid #f1ece2; vertical-align: middle; }
.hs-unit-table tr:hover td { background: #fdfaf4; }
.hs-code-badge {
	display: inline-block; padding: 4px 10px; border-radius: 6px;
	background: #f5ebe0; color: var(--burgundy); font-weight: 800; font-size: 13px;
}
.hs-btn-mini {
	padding: 7px 13px; border-radius: 7px; border: 1px solid var(--burgundy);
	background: #fff; color: var(--burgundy); font-weight: 700; font-size: 12.5px; transition: all .2s;
}
.hs-btn-mini:hover { background: var(--burgundy); color: #fff; }

/* 3D Apartment Showcase */
.hs-layout-card {
	background: var(--bg-ivory); border: 1px solid var(--border-light); border-radius: 18px;
	padding: 26px; display: grid; grid-template-columns: 1.15fr 0.85fr; gap: 30px; align-items: center;
}
.hs-layout-img { background: #1d2838; border-radius: 12px; overflow: hidden; cursor: zoom-in; }
.hs-layout-img img { width: 100%; }
.hs-layout-info h3 { font-family: 'Cormorant Garamond', serif; font-size: 30px; color: var(--burgundy); margin-bottom: 8px; }
.hs-layout-meta { display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 14px; }
.hs-layout-meta span {
	padding: 5px 12px; border-radius: 6px; background: #fff; border: 1px solid var(--border-light);
	font-size: 13px; font-weight: 700;
}
.hs-layout-bullets { list-style: none; margin-bottom: 20px; }
.hs-layout-bullets li { position: relative; padding-left: 20px; margin-bottom: 8px; font-size: 14.5px; color: #334155; }
.hs-layout-bullets li::before { content: "✓"; position: absolute; left: 0; color: var(--burgundy); font-weight: 800; }

/* Handover Specs (100% TEXT) */
.hs-handover-grid { display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 18px; }
.hs-handover-card {
	background: #fff; border: 1px solid var(--border-light); border-radius: 14px; overflow: hidden;
	box-shadow: 0 8px 24px rgba(15, 23, 42, 0.04);
}
.hs-handover-card.hidden-group { display: none; }
.hs-handover-head {
	background: linear-gradient(90deg, var(--bg-dark), #1c283d); color: #fff;
	padding: 13px 18px; display: flex; align-items: center; gap: 10px;
}
.hs-handover-roman {
	width: 28px; height: 28px; border-radius: 6px; background: var(--gold); color: #16120a;
	display: grid; place-items: center; font-weight: 800; font-size: 13px; flex-shrink: 0;
}
.hs-handover-head h3 { font-size: 14.5px; font-weight: 800; letter-spacing: 0.5px; color: var(--gold-light); }
.hs-handover-table { width: 100%; border-collapse: collapse; font-size: 13.5px; }
.hs-handover-table td { padding: 10px 14px; border-bottom: 1px solid #f2ede3; vertical-align: top; }
.hs-handover-table tr:last-child td { border-bottom: none; }
.hs-handover-table td:first-child { width: 38px; color: var(--text-muted); font-weight: 700; text-align: center; }
.hs-handover-table td:nth-child(2) { width: 42%; font-weight: 700; color: var(--text-dark); }
.hs-handover-table td:last-child { color: #334155; }
.hs-brand-strip {
	display: flex; flex-wrap: wrap; justify-content: center; gap: 10px; margin-top: 26px;
}
.hs-brand-chip {
	background: #fff; border: 1px solid var(--border-light); border-radius: 8px;
	padding: 8px 16px; font-weight: 800; font-size: 13px; color: var(--burgundy); letter-spacing: 0.6px;
}

/* Bottom CTA & Footer */
.hs-cta-final {
	background: linear-gradient(135deg, #0b111c 0%, #2a1019 100%);
	color: #fff; padding: 68px 0; border-top: 2px solid var(--gold);
}
.hs-cta-grid { display: grid; grid-template-columns: 1fr 0.95fr; gap: 36px; align-items: center; }
.hs-policy-list { list-style: none; margin: 20px 0 24px; }
.hs-policy-list li {
	padding: 10px 14px; border-radius: 10px; background: rgba(255,255,255,0.06);
	border-left: 3px solid var(--gold); margin-bottom: 10px; font-size: 14.5px; color: #e2e8f0;
}
.hs-footer {
	background: #070b12; color: #94a3b8; padding: 28px 0 88px; font-size: 13px;
	border-top: 1px solid rgba(255,255,255,0.08);
}
.hs-footer-inner { display: flex; flex-wrap: wrap; justify-content: space-between; gap: 16px; align-items: center; }

/* Sticky Floating Widgets & Mobile Bar */
.hs-float-desktop {
	position: fixed; right: 18px; bottom: 24px; z-index: 95;
	display: flex; flex-direction: column; gap: 10px;
}
.hs-float-btn {
	display: flex; align-items: center; gap: 8px; padding: 11px 16px; border-radius: 999px;
	font-weight: 800; font-size: 13.5px; color: #fff; box-shadow: 0 10px 24px rgba(0,0,0,0.3);
}
.hs-float-zalo { background: #0068ff; }
.hs-float-call { background: var(--burgundy); border: 1px solid var(--gold); }
.hs-mobile-bar {
	display: none; position: fixed; left: 0; right: 0; bottom: 0; z-index: 98;
	background: #0b111c; border-top: 1.5px solid var(--gold);
	padding: 8px 10px; gap: 8px;
}
.hs-mobile-bar a, .hs-mobile-bar button {
	flex: 1; display: flex; align-items: center; justify-content: center; gap: 5px;
	padding: 11px 6px; border-radius: 8px; font-size: 13px; font-weight: 800; border: none;
}

/* Modal & Lightbox */
.hs-modal-backdrop {
	display: none; position: fixed; inset: 0; z-index: 120;
	background: rgba(6, 10, 18, 0.8); backdrop-filter: blur(5px);
	align-items: center; justify-content: center; padding: 16px;
}
.hs-modal-backdrop.open { display: flex; }
.hs-modal-box {
	background: #0f1726; color: #fff; border: 1.5px solid var(--gold); border-radius: 16px;
	width: 100%; max-width: 460px; padding: 26px 24px; position: relative;
	box-shadow: 0 28px 70px rgba(0,0,0,0.55);
}
.hs-modal-close {
	position: absolute; top: 12px; right: 12px; width: 32px; height: 32px; border-radius: 50%;
	background: rgba(255,255,255,0.1); color: #fff; border: none; font-size: 18px; line-height: 1;
}
.hs-lightbox-img { max-width: 94vw; max-height: 88vh; border-radius: 10px; box-shadow: 0 20px 60px rgba(0,0,0,0.6); }

/* Responsive */
@media (max-width: 992px) {
	.hs-nav, .hs-hotline-pill { display: none; }
	.hs-hero-grid, .hs-overview-grid, .hs-view-grid, .hs-layout-card, .hs-cta-grid { grid-template-columns: 1fr; }
	.hs-overview-photo-wrap img { height: 380px; }
	.hs-gallery-3, .hs-handover-grid { grid-template-columns: 1fr; }
}
@media (max-width: 640px) {
	.hs-section { padding: 48px 0; }
	.hs-hero { padding: 28px 0 42px; }
	.hs-hero-stats { grid-template-columns: 1fr 1fr; gap: 8px; }
	.hs-spec-row { grid-template-columns: 1fr; gap: 4px; padding: 11px 14px; }
	.hs-float-desktop { display: none; }
	.hs-mobile-bar { display: flex; }
	.hs-footer { padding-bottom: 92px; }
}
</style>
</head>
<body>

<header class="hs-header">
	<div class="container hs-header-inner">
		<a href="#top" class="hs-brand">
			<div class="hs-brand-mark">HS</div>
			<div class="hs-brand-text">
				<strong>HINODE SOLERA</strong>
				<span>28A PHẠM HÙNG • HÀ NỘI</span>
			</div>
		</a>
		<nav class="hs-nav" aria-label="Điều hướng">
			<a href="#tong-quan">Tổng quan</a>
			<a href="#vi-tri">Vị trí &amp; View</a>
			<a href="#mat-bang">Mặt bằng</a>
			<a href="#thiet-ke-can-ho">Loại căn hộ</a>
			<a href="#ban-giao">Bàn giao</a>
			<a href="#chinh-sach">Chính sách</a>
		</nav>
		<div class="hs-header-actions">
			<a href="tel:<?php echo esc_attr( HS_SOLERA_HOTLINE_TEL ); ?>" class="hs-hotline-pill">
				☎ <?php echo esc_html( HS_SOLERA_HOTLINE_DISPLAY ); ?>
			</a>
			<button type="button" class="btn-gold" data-open-modal="Nhận bảng giá đầy đủ" data-source="Header CTA">
				Nhận Bảng Giá
			</button>
		</div>
	</div>
</header>

<section id="top" class="hs-hero">
	<div class="hs-hero-bg" aria-hidden="true"></div>
	<div class="hs-hero-overlay" aria-hidden="true"></div>
	<div class="container hs-hero-grid">
		<div>
			<div class="hs-badge-row">
				<span class="hs-pill-gold">28A Phạm Hùng • Đối diện Hồ điều hòa</span>
				<span class="hs-pill-burgundy">Đã cất nóc • Sở hữu lâu dài</span>
			</div>
			<h1>
				HINODE SOLERA
				<span>Chuẩn mực sống tinh hoa giữa lõi Phạm Hùng – Mỹ Đình</span>
			</h1>
			<p class="hs-hero-sub">
				Tổ hợp căn hộ cao cấp quy mô giới hạn chỉ <strong>300 căn</strong> bên mặt tiền đường Phạm Hùng, đối diện công viên Hồ điều hòa Cầu Giấy. Sản phẩm đa dạng 1PN, 2PN, 3PN &amp; Dual Key sẵn sàng xem thực tế.
			</p>
			<div class="hs-hero-stats">
				<div class="hs-stat-box">
					<strong>25 Tầng • 3 Hầm</strong>
					<span>5 tầng đế TMDV &amp; Bể bơi 4 mùa</span>
				</div>
				<div class="hs-stat-box">
					<strong>Chỉ 15 Căn / Sàn</strong>
					<span>Giới hạn ~300 căn sở hữu lâu dài</span>
				</div>
				<div class="hs-stat-box">
					<strong>54.3 – 159.4 m²</strong>
					<span>1PN, 2PN, 3PN &amp; Dual Key 1+1 / 2+1</span>
				</div>
				<div class="hs-stat-box">
					<strong>28A Phạm Hùng</strong>
					<span>Tâm điểm kết nối Vành đai 3 &amp; Mỹ Đình</span>
				</div>
			</div>
			<div class="hs-hero-ctas">
				<button type="button" class="btn-gold" data-open-modal="Nhận bảng giá & Mặt bằng gốc" data-source="Hero Button">
					TẢI BẢNG GIÁ &amp; QUỸ CĂN ĐỘC QUYỀN
				</button>
				<a href="tel:<?php echo esc_attr( HS_SOLERA_HOTLINE_TEL ); ?>" class="btn-outline-light">
					Gọi trực tiếp <?php echo esc_html( HS_SOLERA_HOTLINE_DISPLAY ); ?>
				</a>
			</div>
		</div>

		<div class="hs-lead-card hs-form-dark">
			<div class="hs-lead-card-head">
				<div class="tag">CẬP NHẬT GIỎ HÀNG ĐỢT 1</div>
				<h2>NHẬN BẢNG GIÁ &amp; QUỸ CĂN TRỰC TIẾP CĐT</h2>
				<p>Gửi bảng giá từng căn, mặt bằng &amp; lịch xem nhà thực tế qua Zalo sau 3 phút</p>
			</div>
			<form class="hs-lead-form" data-source="Hero Form">
				<input type="text" name="website_url" class="hs-hp" tabindex="-1" autocomplete="off">
				<div class="hs-form-group">
					<input type="text" name="name" class="hs-input" placeholder="Họ và tên Quý khách *" required>
				</div>
				<div class="hs-form-group">
					<input type="tel" name="phone" class="hs-input" placeholder="Số điện thoại (Zalo nhận bảng giá) *" required>
				</div>
				<div class="hs-form-group">
					<select name="unit_type" class="hs-select">
						<option value="Nhận full bảng giá các loại căn">Loại căn quan tâm: Nhận trọn bộ bảng giá</option>
						<option value="Căn hộ 1PN (54.3 - 57.1 m²)">Căn hộ 1PN (54.3 – 57.1 m²)</option>
						<option value="Căn hộ 2PN (87.7 - 88.3 m²)">Căn hộ 2PN (87.7 – 88.3 m²)</option>
						<option value="Căn hộ 3PN (122.7 m²)">Căn hộ 3PN (122.7 m²)</option>
						<option value="Dual Key 1+1 (88.5 - 122.2 m²)">Dual Key 1+1 (88.5 – 122.2 m²)</option>
						<option value="Dual Key 2+1 (159.4 m²)">Dual Key 2+1 (159.4 m²)</option>
						<option value="Đặt lịch tham quan dự án thực tế">Đặt lịch xem nhà mẫu &amp; công trình thực tế</option>
					</select>
				</div>
				<div class="hs-form-group">
					<input type="text" name="note" class="hs-input" placeholder="Nhu cầu tầng, hướng hoặc ngân sách (không bắt buộc)">
				</div>
				<button type="submit" class="btn-gold hs-submit-full">ĐĂNG KÝ NHẬN BẢNG GIÁ NGAY</button>
				<div class="hs-form-trust">Bảo mật thông tin 100% • Tư vấn trực tiếp phòng kinh doanh dự án</div>
				<div class="hs-form-msg" role="status"></div>
			</form>
		</div>
	</div>
</section>

<section id="tong-quan" class="hs-section hs-section-ivory">
	<div class="container">
		<div class="hs-sec-head">
			<span class="hs-sec-eyebrow">Tổng quan dự án</span>
			<h2 class="hs-sec-title">Quy Hoạch Giới Hạn Tại Tọa Độ Vàng 28A Phạm Hùng</h2>
			<p class="hs-sec-desc">
				Kiến trúc hiện đại, mật độ căn hộ thấp kỷ lục giúp cư dân Hinode Solera tận hưởng không gian riêng tư đẳng cấp ngay giữa tâm điểm giao thương phía Tây Thủ đô.
			</p>
		</div>
		<div class="hs-overview-grid">
			<div class="hs-overview-photo-wrap">
				<img src="<?php echo esc_url( $img_base . 'phoi-canh-thap-ban-ngay.webp' ); ?>" alt="Phối cảnh tòa tháp Hinode Solera 28A Phạm Hùng ban ngày" loading="lazy">
				<div class="hs-photo-caption">
					<strong>Hinode Solera — Tòa nhà 28A Phạm Hùng</strong>
					Kiến trúc kính tràn hiện đại đón ánh sáng tự nhiên &amp; tầm nhìn công viên cây xanh.
				</div>
			</div>
			<div>
				<div class="hs-spec-list">
					<div class="hs-spec-row">
						<div class="hs-spec-label">Tên dự án</div>
						<div class="hs-spec-val"><strong>Chung cư Hinode Solera</strong> (Tòa nhà 28A Phạm Hùng)</div>
					</div>
					<div class="hs-spec-row">
						<div class="hs-spec-label">Vị trí</div>
						<div class="hs-spec-val">Số 28A Phạm Hùng, P. Mỹ Đình, Q. Nam Từ Liêm, Hà Nội</div>
					</div>
					<div class="hs-spec-row">
						<div class="hs-spec-label">Chủ đầu tư</div>
						<div class="hs-spec-val">Công ty CP Xây dựng &amp; Phát triển Đầu tư Thăng Long</div>
					</div>
					<div class="hs-spec-row">
						<div class="hs-spec-label">Đơn vị phát triển</div>
						<div class="hs-spec-val">Tuva Property</div>
					</div>
					<div class="hs-spec-row">
						<div class="hs-spec-label">Diện tích đất &amp; Mật độ</div>
						<div class="hs-spec-val">4.824 m² • Mật độ xây dựng khoảng 40%</div>
					</div>
					<div class="hs-spec-row">
						<div class="hs-spec-label">Quy mô xây dựng</div>
						<div class="hs-spec-val">1 tòa tháp 25 tầng nổi (5 tầng khối đế TMDV) &amp; 3 tầng hầm đỗ xe</div>
					</div>
					<div class="hs-spec-row">
						<div class="hs-spec-label">Số lượng &amp; Diện tích</div>
						<div class="hs-spec-val">~300 căn hộ (15 căn/sàn) • Diện tích thông thủy 54.3 – 159.4 m²</div>
					</div>
					<div class="hs-spec-row">
						<div class="hs-spec-label">Loại hình sản phẩm</div>
						<div class="hs-spec-val">1PN, 2PN, 3PN, Dual Key 1+1 và Dual Key 2+1</div>
					</div>
					<div class="hs-spec-row">
						<div class="hs-spec-label">Pháp lý &amp; Tiến độ</div>
						<div class="hs-spec-val">Sở hữu lâu dài • Đã cất nóc, đang hoàn thiện bàn giao</div>
					</div>
				</div>
				<div style="margin-top:20px; display:flex; flex-wrap:wrap; gap:12px;">
					<button type="button" class="btn-burgundy" data-open-modal="Nhận hồ sơ pháp lý & Tiến độ" data-source="Tong quan CTA">
						Nhận Hồ Sơ Dự Án &amp; Tiến Độ Thực Tế
					</button>
				</div>
			</div>
		</div>
	</div>
</section>

<section id="vi-tri" class="hs-section hs-section-dark">
	<div class="container">
		<div class="hs-sec-head">
			<span class="hs-sec-eyebrow">Vị trí &amp; Đặc quyền tiện ích</span>
			<h2 class="hs-sec-title">Tầm View Hồ Điều Hòa Vĩnh Viễn • Sảnh Đón Chuẩn Khách Sạn 5 Sao</h2>
			<p class="hs-sec-desc">
				Sở hữu vị trí mặt tiền đường Phạm Hùng đối diện công viên hồ điều hòa, kết nối nhanh tới các trung tâm tài chính, giải trí và cộng đồng chuyên gia quốc tế.
			</p>
		</div>

		<div class="hs-view-grid">
			<div class="hs-img-card">
				<img src="<?php echo esc_url( $img_base . 'tam-view-ho-dieu-hoa.webp' ); ?>" alt="Tầm view từ căn hộ Hinode Solera nhìn ra hồ điều hòa" loading="lazy" class="hs-zoomable">
			</div>
			<div class="hs-loc-cards">
				<div class="hs-loc-item">
					<div class="hs-loc-num">01</div>
					<div>
						<h3>Đối diện Hồ điều hòa Cầu Giấy &amp; Vinhomes Skylake</h3>
						<p>Hưởng trọn không gian mặt nước và mảng xanh điều hòa khí hậu hiếm có giữa nội đô sầm uất.</p>
					</div>
				</div>
				<div class="hs-loc-item">
					<div class="hs-loc-num">02</div>
					<div>
						<h3>Mặt tiền Vành đai 3 — Trục Phạm Hùng huyết mạch</h3>
						<p>Kết nối tức thì tới Mỹ Đình, Cầu Giấy, Đại lộ Thăng Long và trục đi thẳng sân bay quốc tế Nội Bài.</p>
					</div>
				</div>
				<div class="hs-loc-item">
					<div class="hs-loc-num">03</div>
					<div>
						<h3>Tâm điểm tiện ích &amp; Cộng đồng chuyên gia Hàn Quốc</h3>
						<p>Sát cạnh Keangnam Landmark 72, The Garden, Trung tâm Hội nghị Quốc gia, BV 19-8, Hồng Ngọc — nhu cầu thuê ở thực luôn ở mức đỉnh.</p>
					</div>
				</div>
				<div class="hs-loc-item">
					<div class="hs-loc-num">04</div>
					<div>
						<h3>Toàn cảnh kết nối đa tầng quanh 28A Phạm Hùng</h3>
						<p>Dễ dàng quan sát quy hoạch hạ tầng đồng bộ, thông thoáng và tiềm năng gia tăng giá trị dài hạn.</p>
					</div>
				</div>
			</div>
		</div>

		<div class="hs-img-card" style="margin-bottom: 10px;">
			<img src="<?php echo esc_url( $img_base . 'phoi-canh-toan-canh-vi-tri.webp' ); ?>" alt="Phối cảnh toàn cảnh vị trí dự án Hinode Solera 28A Phạm Hùng" loading="lazy" class="hs-zoomable">
		</div>

		<div class="hs-gallery-3">
			<div class="hs-gal-card">
				<img src="<?php echo esc_url( $img_base . 'mat-tien-sanh-chinh-hinode-solera.webp' ); ?>" alt="Mặt tiền sảnh chính Hinode Solera với đài phun nước nghệ thuật" loading="lazy" class="hs-zoomable">
				<div class="hs-gal-body">
					<h3>Quảng trường &amp; Sảnh chính sang trọng</h3>
					<p>Thiết kế đài phun nước nghệ thuật, sảnh thông tầng ốp đá cao cấp tạo dấu ấn đón tiếp đẳng cấp.</p>
				</div>
			</div>
			<div class="hs-gal-card">
				<img src="<?php echo esc_url( $img_base . 'sanh-don-oto-drop-off.webp' ); ?>" alt="Cổng đón trả khách ô tô Drop-off Hinode Solera" loading="lazy" class="hs-zoomable">
				<div class="hs-gal-body">
					<h3>Sảnh Drop-off đón trả xe riêng tư</h3>
					<p>Làn xe đón trả khách có mái che rộng rãi, ốp đá tự nhiên kết hợp kiểm soát an ninh đa lớp.</p>
				</div>
			</div>
			<div class="hs-gal-card">
				<img src="<?php echo esc_url( $img_base . 'sanh-cu-dan-apartment.webp' ); ?>" alt="Sảnh cư dân Apartment tách biệt Hinode Solera" loading="lazy" class="hs-zoomable">
				<div class="hs-gal-body">
					<h3>Sảnh Apartment tách biệt khối văn phòng</h3>
					<p>Phân luồng lối vào riêng cho cư dân căn hộ &amp; khu thương mại, bảo đảm yên tĩnh và an toàn 24/7.</p>
				</div>
			</div>
		</div>

		<div class="hs-amenity-pills">
			<span class="hs-amenity-pill">5 tầng khối đế TMDV</span>
			<span class="hs-amenity-pill">Bể bơi bốn mùa điện phân muối (Tầng 5)</span>
			<span class="hs-amenity-pill">Phòng Gym &amp; Yoga hiện đại</span>
			<span class="hs-amenity-pill">Nhà trẻ &amp; Khu vui chơi trẻ em</span>
			<span class="hs-amenity-pill">3 tầng hầm đỗ xe thông minh</span>
			<span class="hs-amenity-pill">An ninh đa lớp 24/7</span>
		</div>
	</div>
</section>

<section id="mat-bang" class="hs-section hs-section-ivory">
	<div class="container">
		<div class="hs-sec-head">
			<span class="hs-sec-eyebrow">Mặt bằng tầng điển hình</span>
			<h2 class="hs-sec-title">Cơ Cấu 15 Căn Hộ / Sàn • Tra Cứu Mã Căn &amp; Diện Tích</h2>
			<p class="hs-sec-desc">
				Mỗi tầng bố trí hợp lý với 2 cụm thang máy tốc độ cao, hành lang thông thoáng và dải sản phẩm từ 1PN tối ưu đến Dual Key 2+1 phiên bản giới hạn.
			</p>
		</div>

		<div class="hs-floorplan-frame">
			<img src="<?php echo esc_url( $img_base . 'mat-bang-tang-dien-hinh.webp' ); ?>" alt="Mặt bằng tầng điển hình chung cư Hinode Solera 28A Phạm Hùng" loading="lazy" class="hs-zoomable">
			<div class="hs-zoom-hint">Bấm vào ảnh mặt bằng để phóng to kích thước gốc • Phía phải tiếp giáp mặt đường Phạm Hùng</div>
		</div>

		<div class="hs-filter-tabs" id="unitFilterTabs">
			<button type="button" class="hs-tab-btn active" data-unit-filter="ALL">Tất cả (15 căn/tầng)</button>
			<button type="button" class="hs-tab-btn" data-unit-filter="1PN">1 PN (54.3 – 57.1 m²)</button>
			<button type="button" class="hs-tab-btn" data-unit-filter="2PN">2 PN (87.7 – 88.3 m²)</button>
			<button type="button" class="hs-tab-btn" data-unit-filter="3PN">3 PN (122.7 m²)</button>
			<button type="button" class="hs-tab-btn" data-unit-filter="DK11">Dual Key 1+1 (88.5 – 122.2 m²)</button>
			<button type="button" class="hs-tab-btn" data-unit-filter="DK21">Dual Key 2+1 (159.4 m²)</button>
		</div>

		<div class="hs-unit-table-wrap">
			<table class="hs-unit-table" id="unitMatrixTable">
				<thead>
					<tr>
						<th>Mã căn</th>
						<th>Loại hình</th>
						<th>Diện tích thông thủy</th>
						<th>Đặc điểm nổi bật</th>
						<th>Báo giá chi tiết</th>
					</tr>
				</thead>
				<tbody>
					<?php foreach ( $units_matrix as $u ) : ?>
						<tr data-unit-type="<?php echo esc_attr( $u['type'] ); ?>">
							<td><span class="hs-code-badge"><?php echo esc_html( $u['code'] ); ?></span></td>
							<td><strong><?php echo esc_html( $u['type_label'] ); ?></strong></td>
							<td><strong><?php echo esc_html( $u['area'] ); ?></strong></td>
							<td><?php echo esc_html( $u['desc'] ); ?></td>
							<td>
								<button type="button" class="hs-btn-mini"
									data-open-modal="Check giá căn <?php echo esc_attr( $u['code'] . ' (' . $u['type_label'] . ' - ' . $u['area'] . ')' ); ?>"
									data-source="Bảng mã căn <?php echo esc_attr( $u['code'] ); ?>">
									Check giá căn <?php echo esc_html( $u['code'] ); ?>
								</button>
							</td>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>
		</div>
	</div>
</section>

<section id="thiet-ke-can-ho" class="hs-section">
	<div class="container">
		<div class="hs-sec-head">
			<span class="hs-sec-eyebrow">Phối cảnh 3D từng loại căn</span>
			<h2 class="hs-sec-title">Thiết Kế 3D Căn Hộ Hinode Solera</h2>
			<p class="hs-sec-desc">
				Chọn từng phân khúc căn hộ để xem chi tiết mặt bằng bóc mái 3D và công năng nội thất thực tế.
			</p>
		</div>

		<div class="hs-filter-tabs" id="layoutTabs">
			<button type="button" class="hs-tab-btn active" data-layout-target="1pn">1 Phòng Ngủ (54.3 – 57.1m²)</button>
			<button type="button" class="hs-tab-btn" data-layout-target="2pn">2 Phòng Ngủ (87.7 – 88.3m²)</button>
			<button type="button" class="hs-tab-btn" data-layout-target="3pn">3 Phòng Ngủ (122.7m²)</button>
			<button type="button" class="hs-tab-btn" data-layout-target="dk11">Dual Key 1+1 (88.5 – 122.2m²)</button>
			<button type="button" class="hs-tab-btn" data-layout-target="dk21">Dual Key 2+1 (159.4m²)</button>
		</div>

		<div class="hs-layout-card" id="layoutShowcaseCard">
			<div class="hs-layout-img">
				<img id="layoutShowcaseImg" src="<?php echo esc_url( $img_base . 'can-ho-1pn.webp' ); ?>" alt="Layout 3D căn hộ 1 phòng ngủ Hinode Solera" class="hs-zoomable">
			</div>
			<div class="hs-layout-info">
				<h3 id="layoutShowcaseTitle">Căn Hộ 1 Phòng Ngủ</h3>
				<div class="hs-layout-meta" id="layoutShowcaseMeta">
					<span>DTTT: 54.3 – 57.1 m²</span>
					<span>Mã căn: S-01, S-06, S-11, S-12, S-15</span>
				</div>
				<ul class="hs-layout-bullets" id="layoutShowcaseBullets">
					<li>Bố trí 1 phòng ngủ rộng thoáng cạnh mặt kính lớn đón sáng.</li>
					<li>Phòng khách kết nối logia xanh mát, khu bếp gọn gàng và logia giặt phơi riêng.</li>
					<li>Lựa chọn vàng cho chuyên gia Hàn Quốc/Quốc tế thuê quanh Phạm Hùng – Keangnam.</li>
				</ul>
				<button type="button" class="btn-burgundy" id="layoutShowcaseBtn"
					data-open-modal="Căn hộ 1PN (54.3 - 57.1 m²)" data-source="Layout 3D Showcase">
					Nhận Bảng Giá &amp; Quỹ Căn 1 Phòng Ngủ
				</button>
			</div>
		</div>
	</div>
</section>

<section id="ban-giao" class="hs-section hs-section-ivory">
	<div class="container">
		<div class="hs-sec-head">
			<span class="hs-sec-eyebrow">Tiêu chuẩn hoàn thiện</span>
			<h2 class="hs-sec-title">Danh Mục Vật Liệu &amp; Trang Thiết Bị Bàn Giao</h2>
			<p class="hs-sec-desc">
				Danh mục vật liệu &amp; trang thiết bị căn hộ dự án Tòa nhà 28A Phạm Hùng — đồng bộ thiết bị nhập khẩu từ các thương hiệu châu Âu và vật liệu cao cấp.
			</p>
		</div>

		<div class="hs-filter-tabs" id="specFilterTabs">
			<button type="button" class="hs-tab-btn active" data-spec-filter="ALL">Tất cả (21 hạng mục)</button>
			<?php foreach ( $handover_specs as $sp ) : ?>
				<button type="button" class="hs-tab-btn" data-spec-filter="<?php echo esc_attr( $sp['group_id'] ); ?>">
					<?php echo esc_html( $sp['roman'] . '. ' . $sp['title'] ); ?>
				</button>
			<?php endforeach; ?>
		</div>

		<div class="hs-handover-grid" id="handoverGrid">
			<?php foreach ( $handover_specs as $sp ) : ?>
				<div class="hs-handover-card" data-spec-group="<?php echo esc_attr( $sp['group_id'] ); ?>">
					<div class="hs-handover-head">
						<span class="hs-handover-roman"><?php echo esc_html( $sp['roman'] ); ?></span>
						<h3><?php echo esc_html( $sp['title'] ); ?></h3>
					</div>
					<table class="hs-handover-table">
						<tbody>
							<?php foreach ( $sp['items'] as $row ) : ?>
								<tr>
									<td><?php echo esc_html( $row[0] ); ?></td>
									<td><?php echo esc_html( $row[1] ); ?></td>
									<td><?php echo esc_html( $row[2] ); ?></td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endforeach; ?>
		</div>

		<div class="hs-brand-strip">
			<span class="hs-brand-chip">HÄFELE</span>
			<span class="hs-brand-chip">ELECTROLUX</span>
			<span class="hs-brand-chip">JOTUN</span>
			<span class="hs-brand-chip">KNAUF</span>
			<span class="hs-brand-chip">XINGFA</span>
			<span class="hs-brand-chip">KINLONG</span>
			<span class="hs-brand-chip">KÍNH AN TOÀN VIỆT NHẬT</span>
		</div>
	</div>
</section>

<section id="chinh-sach" class="hs-cta-final">
	<div class="container hs-cta-grid">
		<div>
			<span class="hs-pill-gold" style="margin-bottom:14px;">Cơ hội sở hữu trực tiếp đợt đầu</span>
			<h2 class="hs-sec-title" style="color:#fff; text-align:left; margin-bottom:14px;">
				Sẵn Sàng Tham Quan Thực Tế &amp; Nhận Bảng Giá Gốc Hinode Solera
			</h2>
			<p style="color:#cbd5e1; font-size:15.5px;">
				Dự án đã cất nóc và hoàn thiện mặt ngoài, giúp Quý khách trực tiếp kiểm chứng tầm view hồ điều hòa, chất lượng thi công và sảnh đón trước khi quyết định.
			</p>
			<ul class="hs-policy-list">
				<li><strong>Bảng giá chi tiết từng mã căn:</strong> Cập nhật rổ hàng tầng đẹp S-01 đến S-15 mới nhất hôm nay.</li>
				<li><strong>Phương án tài chính tối ưu:</strong> Hỗ trợ vay vốn ngân hàng &amp; chính sách chiết khấu thanh toán theo từng đợt của Chủ đầu tư Thăng Long.</li>
				<li><strong>Tư vấn bài toán dòng tiền Dual Key:</strong> Phân tích tỷ suất cho thuê căn hộ chuyên gia khu vực Phạm Hùng – Keangnam.</li>
			</ul>
			<div style="display:flex; flex-wrap:wrap; gap:12px;">
				<a href="tel:<?php echo esc_attr( HS_SOLERA_HOTLINE_TEL ); ?>" class="btn-gold">
					☎ Gọi Hotline: <?php echo esc_html( HS_SOLERA_HOTLINE_DISPLAY ); ?>
				</a>
				<a href="<?php echo esc_url( HS_SOLERA_ZALO_URL ); ?>" target="_blank" rel="noopener" class="btn-outline-light">
					Nhắn Zalo Nhận Bảng Giá
				</a>
			</div>
		</div>

		<div class="hs-lead-card hs-form-dark">
			<div class="hs-lead-card-head">
				<div class="tag">ƯU TIÊN CHỌN CĂN TẦNG ĐẸP</div>
				<h2>ĐẶT LỊCH XEM THỰC TẾ &amp; BÁO GIÁ CHI TIẾT</h2>
				<p>Điền thông tin để nhận file Mặt bằng + Bảng giá mới nhất ngay lập tức</p>
			</div>
			<form class="hs-lead-form" data-source="Footer CTA Form">
				<input type="text" name="website_url" class="hs-hp" tabindex="-1" autocomplete="off">
				<div class="hs-form-group">
					<input type="text" name="name" class="hs-input" placeholder="Họ và tên *" required>
				</div>
				<div class="hs-form-group">
					<input type="tel" name="phone" class="hs-input" placeholder="Số điện thoại (Zalo) *" required>
				</div>
				<div class="hs-form-group">
					<input type="email" name="email" class="hs-input" placeholder="Email nhận tài liệu (không bắt buộc)">
				</div>
				<div class="hs-form-group">
					<select name="unit_type" class="hs-select">
						<option value="Nhận full bảng giá & Chính sách mới nhất">Nhu cầu: Nhận Bảng giá &amp; Chính sách</option>
						<option value="Đặt lịch tham quan căn hộ thực tế 28A Phạm Hùng">Đặt lịch xem dự án thực tế</option>
						<option value="Căn hộ 1PN (54.3 - 57.1 m²)">Tư vấn căn 1PN (54.3 – 57.1 m²)</option>
						<option value="Căn hộ 2PN (87.7 - 88.3 m²)">Tư vấn căn 2PN (87.7 – 88.3 m²)</option>
						<option value="Căn hộ 3PN (122.7 m²)">Tư vấn căn 3PN (122.7 m²)</option>
						<option value="Dual Key 1+1 / 2+1 (88.5 - 159.4 m²)">Tư vấn căn Dual Key 1+1 / 2+1</option>
					</select>
				</div>
				<div class="hs-form-group">
					<textarea name="note" rows="2" class="hs-textarea" placeholder="Ghi chú thêm mã căn hoặc khung giờ liên hệ..."></textarea>
				</div>
				<button type="submit" class="btn-gold hs-submit-full">GỬI ĐĂNG KÝ NGAY</button>
				<div class="hs-form-msg" role="status"></div>
			</form>
		</div>
	</div>
</section>

<footer class="hs-footer">
	<div class="container hs-footer-inner">
		<div>
			<strong style="color:#fff; display:block; font-size:14.5px; margin-bottom:4px;">DỰ ÁN CHUNG CƯ HINODE SOLERA — 28A PHẠM HÙNG</strong>
			<span>Địa chỉ dự án: Số 28A Phạm Hùng, Mỹ Đình, Nam Từ Liêm, Hà Nội • Hotline tư vấn 24/7: <strong style="color:var(--gold-light);"><?php echo esc_html( HS_SOLERA_HOTLINE_DISPLAY ); ?></strong></span>
		</div>
		<div style="font-size:12px; color:#64748b;">
			*Thông tin &amp; hình ảnh phối cảnh mang tính minh họa theo tài liệu dự án tại thời điểm hiện tại.
		</div>
	</div>
</footer>

<div class="hs-float-desktop">
	<a href="<?php echo esc_url( HS_SOLERA_ZALO_URL ); ?>" target="_blank" rel="noopener" class="hs-float-btn hs-float-zalo">Zalo Bảng Giá</a>
	<a href="tel:<?php echo esc_attr( HS_SOLERA_HOTLINE_TEL ); ?>" class="hs-float-btn hs-float-call">☎ <?php echo esc_html( HS_SOLERA_HOTLINE_DISPLAY ); ?></a>
</div>

<div class="hs-mobile-bar">
	<a href="tel:<?php echo esc_attr( HS_SOLERA_HOTLINE_TEL ); ?>" style="background:#7e1c2f; color:#fff;">☎ Gọi Ngay</a>
	<a href="<?php echo esc_url( HS_SOLERA_ZALO_URL ); ?>" target="_blank" rel="noopener" style="background:#0068ff; color:#fff;">Chat Zalo</a>
	<button type="button" style="background:linear-gradient(135deg,#e7c87e,#c4983f); color:#16120a;" data-open-modal="Nhận bảng giá qua Mobile Bar" data-source="Mobile Sticky Bar">Nhận Bảng Giá</button>
</div>

<div class="hs-modal-backdrop" id="hsLeadModal" aria-hidden="true">
	<div class="hs-modal-box hs-form-dark">
		<button type="button" class="hs-modal-close" id="hsModalClose" aria-label="Đóng">&times;</button>
		<div class="hs-lead-card-head">
			<div class="tag">HINODE SOLERA • 28A PHẠM HÙNG</div>
			<h2 id="hsModalTitle">NHẬN BẢNG GIÁ GỐC &amp; MẶT BẰNG CHI TIẾT</h2>
			<p>Vui lòng nhập SĐT có Zalo để nhận đầy đủ file bảng giá PDF &amp; quỹ căn mới nhất</p>
		</div>
		<form class="hs-lead-form" id="hsModalForm" data-source="Popup Modal">
			<input type="text" name="website_url" class="hs-hp" tabindex="-1" autocomplete="off">
			<div class="hs-form-group">
				<input type="text" name="name" class="hs-input" placeholder="Họ và tên *" required>
			</div>
			<div class="hs-form-group">
				<input type="tel" name="phone" class="hs-input" placeholder="Số điện thoại (Zalo) *" required>
			</div>
			<div class="hs-form-group">
				<input type="text" name="unit_type" id="hsModalUnitInput" class="hs-input" placeholder="Loại căn / Mã căn quan tâm" value="Nhận bảng giá đầy đủ">
			</div>
			<div class="hs-form-group">
				<input type="text" name="note" class="hs-input" placeholder="Yêu cầu thêm (tầng, hướng, vay vốn...)">
			</div>
			<button type="submit" class="btn-gold hs-submit-full">GỬI YÊU CẦU NGAY</button>
			<div class="hs-form-msg" role="status"></div>
		</form>
	</div>
</div>

<div class="hs-modal-backdrop" id="hsLightbox" aria-hidden="true">
	<button type="button" class="hs-modal-close" id="hsLightboxClose" aria-label="Đóng ảnh" style="top:20px; right:20px; width:40px; height:40px;">&times;</button>
	<img src="" alt="" id="hsLightboxImg" class="hs-lightbox-img">
</div>

<script>
(function() {
	var ajaxUrl = <?php echo wp_json_encode( $ajax_url ); ?>;
	var defaultPageUrl = <?php echo wp_json_encode( $page_url ); ?>;
	var imgBase = <?php echo wp_json_encode( $img_base ); ?>;

	// Lưu lại UTM & GCLID từ URL Google Ads
	var params = new URLSearchParams(window.location.search);
	var utmKeys = ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content', 'gclid'];
	var utmParts = [];
	utmKeys.forEach(function(k) {
		var val = params.get(k);
		if (val) utmParts.push(k + '=' + val);
	});
	var utmString = utmParts.join('&');

	// Dữ liệu 5 loại layout 3D
	var layoutsData = {
		'1pn': {
			img: imgBase + 'can-ho-1pn.webp',
			title: 'Căn Hộ 1 Phòng Ngủ',
			meta: ['DTTT: 54.3 – 57.1 m²', 'Mã căn: S-01, S-06, S-11, S-12, S-15'],
			bullets: [
				'Bố trí 1 phòng ngủ rộng thoáng cạnh mặt kính lớn đón sáng tự nhiên.',
				'Phòng khách kết nối logia xanh mát, khu bếp gọn gàng và logia giặt phơi riêng.',
				'Suất đầu tư hợp lý, tỷ suất cho thuê chuyên gia khu vực Phạm Hùng – Mỹ Đình cao.'
			],
			ctaLabel: 'Nhận Bảng Giá & Quỹ Căn 1 Phòng Ngủ',
			unitVal: 'Căn hộ 1PN (54.3 - 57.1 m²)'
		},
		'2pn': {
			img: imgBase + 'can-ho-2pn.webp',
			title: 'Căn Hộ 2 Phòng Ngủ',
			meta: ['DTTT: 87.7 – 88.3 m²', 'Mã căn: S-05, S-07, S-10, S-12A, S-12B'],
			bullets: [
				'Diện tích rộng rãi hiếm có lên tới 88.3 m², phân khu chức năng chuẩn gia đình hiện đại.',
				'2 phòng ngủ tách biệt đảm bảo riêng tư, 2 phòng vệ sinh (phòng Master có bồn tắm).',
				'Logia chính dài thoáng cùng logia phụ bố trí khu giặt phơi khép kín.'
			],
			ctaLabel: 'Nhận Bảng Giá & Quỹ Căn 2 Phòng Ngủ',
			unitVal: 'Căn hộ 2PN (87.7 - 88.3 m²)'
		},
		'3pn': {
			img: imgBase + 'can-ho-3pn.webp',
			title: 'Căn Hộ 3 Phòng Ngủ',
			meta: ['DTTT: 122.7 m²', 'Mã căn: S-08'],
			bullets: [
				'3 phòng ngủ rộng rãi cho gia đình đa thế hệ, phòng ngủ Master sang trọng.',
				'Phòng khách bề thế đủ không gian bài trí tiếp khách & giải trí gia đình.',
				'Bếp thiết kế thông minh gần khu bàn ăn lớn, 2 WC rộng rãi (có bồn tắm) & 2 logia.'
			],
			ctaLabel: 'Nhận Bảng Giá & Quỹ Căn 3 Phòng Ngủ (S-08)',
			unitVal: 'Căn hộ 3PN S-08 (122.7 m²)'
		},
		'dk11': {
			img: imgBase + 'can-ho-dual-key-1-1.webp',
			title: 'Căn Hộ Dual Key 1+1',
			meta: ['DTTT: 88.5 – 122.2 m²', 'Mã căn: S-02 (88.5m²), S-03A (122.2m²)'],
			bullets: [
				'Thiết kế "2 trong 1" chung tiền sảnh nhưng tách biệt hoàn toàn 2 không gian sống khép kín.',
				'Mỗi bên đều có bếp riêng, phòng khách riêng, phòng ngủ & WC riêng biệt.',
				'Linh hoạt vừa ở vừa cho thuê tạo dòng tiền thụ động hoặc gia đình 2 thế hệ sống gần mà vẫn riêng tư.'
			],
			ctaLabel: 'Nhận Bảng Giá Căn Dual Key 1+1',
			unitVal: 'Căn Dual Key 1+1 (S-02 / S-03A)'
		},
		'dk21': {
			img: imgBase + 'can-ho-dual-key-2-1.webp',
			title: 'Căn Hộ Dual Key 2+1 (Giới Hạn)',
			meta: ['DTTT: 159.4 m²', 'Mã căn góc: S-03, S-09'],
			bullets: [
				'Phiên bản VIP lớn nhất tòa tháp 159.4 m² (chỉ 2 căn góc/sàn: S-03 & S-09).',
				'Tích hợp 2 không gian độc lập với 2 bếp, 2 phòng khách, 3 phòng ngủ & ban công dài panorama.',
				'Tầm nhìn đa hướng rộng mở, lựa chọn đỉnh cao cho gia đình lớn hoặc khai thác cho thuê hạng sang.'
			],
			ctaLabel: 'Nhận Bảng Giá Căn Dual Key 2+1 (159.4m²)',
			unitVal: 'Căn Dual Key 2+1 (S-03 / S-09 - 159.4m²)'
		}
	};

	// Tab Mặt bằng 15 mã căn
	document.querySelectorAll('#unitFilterTabs .hs-tab-btn').forEach(function(btn) {
		btn.addEventListener('click', function() {
			document.querySelectorAll('#unitFilterTabs .hs-tab-btn').forEach(function(b) { b.classList.remove('active'); });
			btn.classList.add('active');
			var filter = btn.getAttribute('data-unit-filter');
			document.querySelectorAll('#unitMatrixTable tbody tr').forEach(function(tr) {
				tr.style.display = (filter === 'ALL' || tr.getAttribute('data-unit-type') === filter) ? '' : 'none';
			});
		});
	});

	// Tab Layout 3D
	document.querySelectorAll('#layoutTabs .hs-tab-btn').forEach(function(btn) {
		btn.addEventListener('click', function() {
			document.querySelectorAll('#layoutTabs .hs-tab-btn').forEach(function(b) { b.classList.remove('active'); });
			btn.classList.add('active');
			var key = btn.getAttribute('data-layout-target');
			var d = layoutsData[key];
			if (!d) return;
			document.getElementById('layoutShowcaseImg').src = d.img;
			document.getElementById('layoutShowcaseImg').alt = d.title + ' - Hinode Solera';
			document.getElementById('layoutShowcaseTitle').textContent = d.title;
			var metaHtml = d.meta.map(function(m) { return '<span>' + m + '</span>'; }).join('');
			document.getElementById('layoutShowcaseMeta').innerHTML = metaHtml;
			var listHtml = d.bullets.map(function(b) { return '<li>' + b + '</li>'; }).join('');
			document.getElementById('layoutShowcaseBullets').innerHTML = listHtml;
			var ctaBtn = document.getElementById('layoutShowcaseBtn');
			ctaBtn.textContent = d.ctaLabel;
			ctaBtn.setAttribute('data-open-modal', d.unitVal);
		});
	});

	// Tab lọc Danh mục bàn giao (Text)
	document.querySelectorAll('#specFilterTabs .hs-tab-btn').forEach(function(btn) {
		btn.addEventListener('click', function() {
			document.querySelectorAll('#specFilterTabs .hs-tab-btn').forEach(function(b) { b.classList.remove('active'); });
			btn.classList.add('active');
			var filter = btn.getAttribute('data-spec-filter');
			document.querySelectorAll('#handoverGrid .hs-handover-card').forEach(function(card) {
				if (filter === 'ALL' || card.getAttribute('data-spec-group') === filter) {
					card.classList.remove('hidden-group');
				} else {
					card.classList.add('hidden-group');
				}
			});
		});
	});

	// Modal đăng ký
	var modal = document.getElementById('hsLeadModal');
	var modalForm = document.getElementById('hsModalForm');
	var modalUnitInput = document.getElementById('hsModalUnitInput');
	var modalTitle = document.getElementById('hsModalTitle');

	function openLeadModal(unitText, sourceText) {
		if (unitText) {
			modalUnitInput.value = unitText;
			modalTitle.textContent = unitText.indexOf('Check giá') === 0 ? unitText.toUpperCase() : 'NHẬN BẢNG GIÁ & MẶT BẰNG CHI TIẾT';
		}
		modalForm.setAttribute('data-source', sourceText || 'Popup Modal');
		modal.classList.add('open');
		modal.setAttribute('aria-hidden', 'false');
	}

	document.querySelectorAll('[data-open-modal]').forEach(function(el) {
		el.addEventListener('click', function() {
			openLeadModal(el.getAttribute('data-open-modal'), el.getAttribute('data-source'));
		});
	});

	document.getElementById('hsModalClose').addEventListener('click', function() {
		modal.classList.remove('open');
		modal.setAttribute('aria-hidden', 'true');
	});
	modal.addEventListener('click', function(e) {
		if (e.target === modal) {
			modal.classList.remove('open');
			modal.setAttribute('aria-hidden', 'true');
		}
	});

	// Lightbox ảnh
	var lightbox = document.getElementById('hsLightbox');
	var lightboxImg = document.getElementById('hsLightboxImg');
	document.querySelectorAll('.hs-zoomable').forEach(function(img) {
		img.addEventListener('click', function() {
			lightboxImg.src = img.src;
			lightboxImg.alt = img.alt;
			lightbox.classList.add('open');
			lightbox.setAttribute('aria-hidden', 'false');
		});
	});
	document.getElementById('hsLightboxClose').addEventListener('click', function() {
		lightbox.classList.remove('open');
	});
	lightbox.addEventListener('click', function(e) {
		if (e.target === lightbox) lightbox.classList.remove('open');
	});

	// Gửi form qua AJAX về WordPress Flamingo + Email
	document.querySelectorAll('.hs-lead-form').forEach(function(form) {
		form.addEventListener('submit', function(e) {
			e.preventDefault();
			var btn = form.querySelector('button[type="submit"]');
			var msgBox = form.querySelector('.hs-form-msg');
			var origText = btn.textContent;

			msgBox.className = 'hs-form-msg';
			msgBox.textContent = '';
			btn.disabled = true;
			btn.textContent = 'ĐANG GỬI YÊU CẦU...';

			var fd = new FormData(form);
			fd.append('action', 'hs_submit_lead');
			fd.append('source_btn', form.getAttribute('data-source') || 'Form');
			fd.append('page_url', window.location.href || defaultPageUrl);
			fd.append('device', window.innerWidth <= 768 ? 'Mobile' : 'Desktop');
			fd.append('utm', utmString);

			fetch(ajaxUrl, {
				method: 'POST',
				body: fd,
				credentials: 'same-origin'
			})
			.then(function(res) { return res.json(); })
			.then(function(data) {
				btn.disabled = false;
				btn.textContent = origText;
				if (data && data.success) {
					msgBox.className = 'hs-form-msg ok';
					msgBox.textContent = (data.data && data.data.message) ? data.data.message : 'Đăng ký thành công!';
					form.reset();
					if (window.dataLayer && Array.isArray(window.dataLayer)) {
						window.dataLayer.push({ event: 'generate_lead', project: 'Hinode Solera 28A Pham Hung' });
					}
				} else {
					msgBox.className = 'hs-form-msg err';
					msgBox.textContent = (data && data.data && data.data.message) ? data.data.message : 'Có lỗi xảy ra, vui lòng gọi Hotline <?php echo esc_js( HS_SOLERA_HOTLINE_DISPLAY ); ?>.';
				}
			})
			.catch(function() {
				btn.disabled = false;
				btn.textContent = origText;
				msgBox.className = 'hs-form-msg err';
				msgBox.textContent = 'Kết nối bị gián đoạn, Quý khách vui lòng gọi trực tiếp <?php echo esc_js( HS_SOLERA_HOTLINE_DISPLAY ); ?>.';
			});
		});
	});
})();
</script>
</body>
</html>
	<?php
}
