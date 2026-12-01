<?php
/**
 * Module Quản Trị & Hiển Thị Mặt Bằng Tương Tác Tòa LALA 1
 * Dự án: Chung cư Lalalay Residences
 */

defined( 'ABSPATH' ) || exit;

// Key lưu trữ dữ liệu trong bảng wp_options
define( 'LLR_OPTION_KEY', 'lalalay_floorplan_lala1_config' );
define( 'LLR_DISPLAY_PAGE_ID', 132 );

/**
 * Lấy dữ liệu cấu hình mặt bằng (fallback về cấu hình mặc định nếu chưa lưu)
 */
function lalalay_default_lala1_floors( $img_t37, $img_t820 ) {
    $floors = array();
    for ( $i = 3; $i <= 20; $i++ ) {
        $num = str_pad( $i, 2, '0', STR_PAD_LEFT );
        $fid = 'tang_' . $num;
        $is_lalakey = ( $i <= 7 );
        $floors[ $fid ] = array(
            'id'      => $fid,
            'name'    => 'Tầng ' . $num,
            'tierKey' => $is_lalakey ? 'tang_03_07' : 'tang_08_20',
            'image'   => $is_lalakey ? $img_t37 : $img_t820,
        );
    }
    return $floors;
}

function lalalay_normalize_floorplan_data( $data ) {
    if ( ! is_array( $data ) ) {
        $data = array();
    }
    if ( empty( $data['images'] ) || ! is_array( $data['images'] ) ) {
        $data['images'] = array();
    }
    $img_t37  = $data['images']['tang_03_07'] ?? '';
    $img_t820 = $data['images']['tang_08_20'] ?? '';

    if ( empty( $data['buildings'] ) || ! is_array( $data['buildings'] ) ) {
        $data['buildings'] = array(
            'LALA1' => array(
                'id'     => 'LALA1',
                'name'   => 'Tòa LALA 1',
                'floors' => lalalay_default_lala1_floors( $img_t37, $img_t820 ),
            ),
        );
    } elseif ( isset( $data['buildings']['LALA1']['floors']['tang_03_07'] ) ) {
        // Tự động chuyển đổi 2 nhóm tầng cũ thành từng tầng riêng biệt 03..20
        $old_f = $data['buildings']['LALA1']['floors'];
        $t37_img  = $old_f['tang_03_07']['image'] ?? $img_t37;
        $t820_img = $old_f['tang_08_20']['image'] ?? $img_t820;
        $data['buildings']['LALA1']['floors'] = lalalay_default_lala1_floors( $t37_img, $t820_img );
    }

    if ( ! isset( $data['polygons'] ) || ! is_array( $data['polygons'] ) ) {
        $data['polygons'] = array();
    }
    if ( ! isset( $data['badges'] ) || ! is_array( $data['badges'] ) ) {
        $data['badges'] = array();
    }
    return $data;
}

function lalalay_get_floorplan_data() {
    $saved = get_option( LLR_OPTION_KEY );
    if ( ! empty( $saved ) && is_array( $saved ) ) {
        return lalalay_normalize_floorplan_data( $saved );
    }
    
    // Fallback dữ liệu chuẩn mặc định ban đầu (không có khoanh vùng sẵn)
    $default_json = <<<'JSONDATA'
{"units": {"01": {"id": "01", "code": "LALA1-01", "type": "2PN", "typeLabel": "2 Phòng Ngủ", "areaThuy": 68.97, "areaTim": 74.5, "balconyDir": "Đông Nam", "doorDir": "Tây Bắc", "isCorner": false, "view": "Công viên nội khu & Đại lộ Thăng Long", "prices": {"tang_03_07": {"sg": "4.15 – 4.55 tỷ", "som": "4.04 – 4.43 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "4.32 – 4.72 tỷ", "som": "4.02 – 4.39 tỷ", "vay": "4.72 – 5.15 tỷ"}}}, "02": {"id": "02", "code": "LALA1-02", "type": "3PN", "typeLabel": "3 Phòng Ngủ", "areaThuy": 96.76, "areaTim": 105.2, "balconyDir": "Đông Nam – Tây Nam", "doorDir": "Tây Bắc", "isCorner": true, "view": "Căn góc 2 mặt thoáng, hồ cảnh quan & quảng trường", "prices": {"tang_03_07": {"sg": "5.91 – 6.23 tỷ", "som": "5.77 – 6.08 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "6.15 – 6.48 tỷ", "som": "5.73 – 6.03 tỷ", "vay": "6.72 – 7.06 tỷ"}}}, "03": {"id": "03", "code": "LALA1-03", "type": "2PN", "typeLabel": "2 Phòng Ngủ", "areaThuy": 79.76, "areaTim": 86.8, "balconyDir": "Tây Bắc – Tây Nam", "doorDir": "Đông Nam", "isCorner": true, "view": "Căn góc view nội khu xanh mát & công viên", "prices": {"tang_03_07": {"sg": "4.75 – 4.96 tỷ", "som": "4.63 – 4.84 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "5.00 – 5.22 tỷ", "som": "4.65 – 4.86 tỷ", "vay": "5.46 – 5.69 tỷ"}}}, "04": {"id": "04", "code": "LALA1-04", "type": "2PN", "typeLabel": "2 Phòng Ngủ", "areaThuy": 68.89, "areaTim": 74.2, "balconyDir": "Tây Bắc", "doorDir": "Đông Nam", "isCorner": false, "view": "Vườn hoa nội khu & sân chơi trẻ em", "prices": {"tang_03_07": {"sg": "3.85 – 4.12 tỷ", "som": "3.75 – 4.02 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "4.07 – 4.43 tỷ", "som": "3.78 – 4.12 tỷ", "vay": "4.44 – 4.82 tỷ"}}}, "05": {"id": "05", "code": "LALA1-05", "type": "2PN", "typeLabel": "2 Phòng Ngủ", "areaThuy": 68.89, "areaTim": 74.2, "balconyDir": "Tây Bắc", "doorDir": "Đông Nam", "isCorner": false, "view": "Vườn hoa nội khu & sân chơi trẻ em", "prices": {"tang_03_07": {"sg": "3.85 – 4.12 tỷ", "som": "3.75 – 4.02 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "4.07 – 4.43 tỷ", "som": "3.78 – 4.12 tỷ", "vay": "4.44 – 4.82 tỷ"}}}, "06": {"id": "06", "code": "LALA1-06", "type": "1PN", "typeLabel": "1 Phòng Ngủ", "areaThuy": 43.8, "areaTim": 47.9, "balconyDir": "Tây Bắc", "doorDir": "Đông Nam", "isCorner": false, "view": "Vườn cảnh quan trung tâm resort", "prices": {"tang_03_07": {"sg": "2.55 – 2.67 tỷ", "som": "2.49 – 2.61 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "2.69 – 2.87 tỷ", "som": "2.50 – 2.67 tỷ", "vay": "2.93 – 3.13 tỷ"}}}, "07": {"id": "07", "code": "LALA1-07", "type": "Studio", "typeLabel": "Studio", "areaThuy": 36.37, "areaTim": 40.2, "balconyDir": "Tây Bắc", "doorDir": "Đông Nam", "isCorner": false, "view": "Vườn cảnh quan trung tâm resort", "prices": {"tang_03_07": {"sg": "2.21 – 2.30 tỷ", "som": "2.15 – 2.25 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "2.32 – 2.47 tỷ", "som": "2.16 – 2.29 tỷ", "vay": "2.53 – 2.69 tỷ"}}}, "08": {"id": "08", "code": "LALA1-08", "type": "2PN", "typeLabel": "2 Phòng Ngủ", "areaThuy": 68.97, "areaTim": 74.5, "balconyDir": "Tây Bắc", "doorDir": "Đông Nam", "isCorner": false, "view": "Quảng trường ánh sáng & tiện ích ngoài trời", "prices": {"tang_03_07": {"sg": "3.86 – 4.12 tỷ", "som": "3.76 – 4.02 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "4.08 – 4.43 tỷ", "som": "3.79 – 4.12 tỷ", "vay": "4.44 – 4.83 tỷ"}}}, "09": {"id": "09", "code": "LALA1-09", "type": "2PN", "typeLabel": "2 Phòng Ngủ", "areaThuy": 68.97, "areaTim": 74.5, "balconyDir": "Tây Bắc", "doorDir": "Đông Nam", "isCorner": false, "view": "Quảng trường ánh sáng & tiện ích ngoài trời", "prices": {"tang_03_07": {"sg": "3.86 – 4.12 tỷ", "som": "3.76 – 4.02 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "4.08 – 4.43 tỷ", "som": "3.79 – 4.12 tỷ", "vay": "4.44 – 4.83 tỷ"}}}, "10": {"id": "10", "code": "LALA1-10", "type": "3PN", "typeLabel": "3 Phòng Ngủ", "areaThuy": 99.45, "areaTim": 108.5, "balconyDir": "Đông Bắc – Tây Bắc", "doorDir": "Tây Nam", "isCorner": true, "view": "Góc Panorama đại lộ & vườn thượng uyển", "prices": {"tang_03_07": {"sg": "6.13 – 6.66 tỷ", "som": "5.98 – 6.49 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "6.43 – 6.93 tỷ", "som": "5.98 – 6.44 tỷ", "vay": "7.01 – 7.55 tỷ"}}}, "11": {"id": "11", "code": "LALA1-11", "type": "3PN", "typeLabel": "3 Phòng Ngủ", "areaThuy": 99.8, "areaTim": 108.9, "balconyDir": "Đông Nam – Đông Bắc", "doorDir": "Tây Bắc", "isCorner": true, "view": "Căn góc Đông Nam mát mẻ view thẳng Đại lộ", "prices": {"tang_03_07": {"sg": "6.15 – 6.69 tỷ", "som": "6.00 – 6.52 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "6.46 – 6.96 tỷ", "som": "6.00 – 6.47 tỷ", "vay": "7.04 – 7.57 tỷ"}}}, "12": {"id": "12", "code": "LALA1-12", "type": "2PN", "typeLabel": "2 Phòng Ngủ", "areaThuy": 70.0, "areaTim": 75.8, "balconyDir": "Đông Nam", "doorDir": "Tây Bắc", "isCorner": false, "view": "Ban công Đông Nam mát mẻ, view thoáng đại lộ", "prices": {"tang_03_07": {"sg": "4.21 – 4.61 tỷ", "som": "4.10 – 4.49 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "4.39 – 4.79 tỷ", "som": "4.08 – 4.46 tỷ", "vay": "4.79 – 5.22 tỷ"}}}, "13": {"id": "13", "code": "LALA1-13", "type": "1PN", "typeLabel": "1 Phòng Ngủ", "areaThuy": 43.69, "areaTim": 47.8, "balconyDir": "Đông Nam", "doorDir": "Tây Bắc", "isCorner": false, "view": "1PN hướng Đông Nam duy nhất", "prices": {"tang_03_07": {"sg": "2.69 – 2.84 tỷ", "som": "2.63 – 2.77 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "2.81 – 2.95 tỷ", "som": "2.61 – 2.74 tỷ", "vay": "3.06 – 3.22 tỷ"}}}, "14": {"id": "14", "code": "LALA1-14", "type": "2PN", "typeLabel": "2 Phòng Ngủ", "areaThuy": 68.96, "areaTim": 74.5, "balconyDir": "Đông Nam", "doorDir": "Tây Bắc", "isCorner": false, "view": "Ban công Đông Nam mát mẻ, view thoáng đại lộ", "prices": {"tang_03_07": {"sg": "4.14 – 4.54 tỷ", "som": "4.04 – 4.43 tỷ", "vay": "Chính sách riêng"}, "tang_08_20": {"td": "4.32 – 4.72 tỷ", "som": "4.02 – 4.39 tỷ", "vay": "4.72 – 5.14 tỷ"}}}}, "polygons": [], "badges": [], "images": {"tang_03_07": "https://lalalayresidences.info.vn/wp-content/themes/flatsome-child/assets/floorplan/mat_bang_t3_t7.webp", "tang_08_20": "https://lalalayresidences.info.vn/wp-content/themes/flatsome-child/assets/floorplan/mat_bang_t8_t20.webp", "sa_ban": "https://lalalayresidences.info.vn/wp-content/themes/flatsome-child/assets/floorplan/sa_ban_lala1.webp", "phoi_canh": "https://lalalayresidences.info.vn/wp-content/themes/flatsome-child/assets/floorplan/phoi_canh_tong_the.webp", "dinh_vi": "https://lalalayresidences.info.vn/wp-content/themes/flatsome-child/assets/floorplan/dinh_vi_can.webp"}}
JSONDATA;
    $decoded = json_decode( $default_json, true );
    return lalalay_normalize_floorplan_data( is_array( $decoded ) ? $decoded : array() );
}

add_action( 'admin_enqueue_scripts', function( $hook ) {
    if ( 'toplevel_page_lalalay-floorplan-editor' === $hook ) {
        wp_enqueue_media();
    }
} );

/**
 * Đăng ký trang Quản Trị trong Menu WordPress Admin
 */
add_action( 'admin_menu', function() {
    add_menu_page(
        'Quản Trị Mặt Bằng LALA 1',
        '🏛️ Mặt Bằng LALA 1',
        'manage_options',
        'lalalay-floorplan-editor',
        'lalalay_render_floorplan_admin_page',
        'dashicons-building',
        25
    );
} );

/**
 * Đăng ký REST API Endpoint để lưu và tải dữ liệu từ giao diện Admin
 */
add_action( 'rest_api_init', function() {
    register_rest_route( 'lalalay/v1', '/floorplan-data', array(
        'methods'             => 'GET',
        'callback'            => function() {
            return rest_ensure_response( lalalay_get_floorplan_data() );
        },
        'permission_callback' => '__return_true',
    ) );

    register_rest_route( 'lalalay/v1', '/floorplan-save', array(
        'methods'             => 'POST',
        'callback'            => 'lalalay_api_save_floorplan_data',
        'permission_callback' => function() {
            return current_user_can( 'manage_options' );
        },
    ) );
} );

/**
 * Xử lý lưu dữ liệu cấu hình và đồng bộ hóa trang hiển thị công khai (Page 132)
 */
function lalalay_api_save_floorplan_data( $request ) {
    $body = $request->get_json_params();
    if ( empty( $body ) || ! is_array( $body ) ) {
        return new WP_Error( 'invalid_data', 'Dữ liệu không hợp lệ', array( 'status' => 400 ) );
    }

    $body = lalalay_normalize_floorplan_data( $body );

    // Lưu vào wp_options
    update_option( LLR_OPTION_KEY, $body, 'no' );

    // Đồng bộ trực tiếp mã hiển thị của Page 132
    lalalay_sync_display_page( $body );

    return rest_ensure_response( array(
        'success'     => true,
        'message'     => 'Đã lưu cấu hình và cập nhật trang hiển thị thành công!',
        'preview_url' => get_permalink( LLR_DISPLAY_PAGE_ID )
    ) );
}

/**
 * Hàm biên dịch dữ liệu JSON thành mã HTML + JS cho trang hiển thị (Page 132)
 */
function lalalay_sync_display_page( $config ) {
    $page_id = LLR_DISPLAY_PAGE_ID;
    $post = get_post( $page_id );
    if ( ! $post ) return;

    $config = lalalay_normalize_floorplan_data( $config );

    $units_json     = wp_json_encode( $config['units'] ?? array(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
    $polys_json     = wp_json_encode( $config['polygons'] ?? array(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
    $badges_json    = wp_json_encode( $config['badges'] ?? array(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
    $images_json    = wp_json_encode( $config['images'] ?? array(), JSON_UNESCAPED_SLASHES );
    $buildings_json = wp_json_encode( $config['buildings'] ?? array(), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );

    // Đọc ảnh mặc định
    $first_b = reset( $config['buildings'] );
    $first_f = ( $first_b && ! empty( $first_b['floors'] ) ) ? reset( $first_b['floors'] ) : null;
    $img_t3_t7    = $first_f['image'] ?? ( $config['images']['tang_03_07'] ?? '' );
    $img_saban    = $config['images']['sa_ban'] ?? '';
    $img_phoicanh = $config['images']['phoi_canh'] ?? '';

    $js_vars = "    var unitsData = " . $units_json . ";\n    var unitPolygons = " . $polys_json . ";\n    var unitBadges = " . $badges_json . ";\n    var floorImages = " . $images_json . ";\n    var buildingsData = " . $buildings_json . ";\n";
    $js_body = <<<'JSRUNTIME'
    var buildingKeys = Object.keys(buildingsData);
    var currentBuilding = buildingKeys[0] || 'LALA1';
    var currentTier = (buildingsData[currentBuilding] && buildingsData[currentBuilding].floors) ? (Object.keys(buildingsData[currentBuilding].floors)[0] || 'tang_03') : 'tang_03';
    var selectedUnitId = Object.keys(unitsData)[0] || '';
    var zoomScale = 1;

    var tabButtons = document.querySelectorAll('.llr-tab-btn');
    var tabPanes = document.querySelectorAll('.llr-tab-pane');
    var buildingGroup = document.getElementById('llr-building-group');
    var buildingSelector = document.getElementById('llr-building-selector');
    var tierSelector = document.getElementById('llr-tier-selector');
    var floorImg = document.getElementById('llr-floorplan-img');
    var tierBadge = document.getElementById('llr-current-tier-badge');
    var filterType = document.getElementById('llr-filter-type');
    var filterDirection = document.getElementById('llr-filter-direction');
    var filterPrice = document.getElementById('llr-filter-price');
    var filterCorner = document.getElementById('llr-filter-corner');
    var filterSearch = document.getElementById('llr-filter-search');
    var btnReset = document.getElementById('llr-btn-reset');
    var matchCountSpan = document.getElementById('llr-match-count');
    var unitsGridContainer = document.getElementById('llr-units-grid');
    var svgRoot = document.getElementById('llr-svg-root');
    var svgNS = 'http://www.w3.org/2000/svg';

    function hexToRgba(hex, alpha) {
        if (!hex) return 'rgba(197, 155, 39, ' + alpha + ')';
        hex = hex.replace('#', '');
        if (hex.length === 3) hex = hex[0]+hex[0] + hex[1]+hex[1] + hex[2]+hex[2];
        var num = parseInt(hex, 16);
        if (isNaN(num)) return 'rgba(197, 155, 39, ' + alpha + ')';
        return 'rgba(' + ((num >> 16) & 255) + ', ' + ((num >> 8) & 255) + ', ' + (num & 255) + ', ' + alpha + ')';
    }

    function getActiveBuildingObj() {
        return buildingsData[currentBuilding] || { name: 'Tòa LALA 1', floors: {} };
    }

    function getActiveFloorObj() {
        var b = getActiveBuildingObj();
        return (b.floors && b.floors[currentTier]) ? b.floors[currentTier] : null;
    }

    function isUnitInContext(u) {
        if (!u) return false;
        var uBld = u.building || 'LALA1';
        if (uBld !== currentBuilding) return false;
        if (Array.isArray(u.floors)) {
            return u.floors.indexOf(currentTier) !== -1;
        }
        var uScope = u.floorScope || 'all';
        if (uScope !== 'all' && uScope !== currentTier) return false;
        return true;
    }

    function getUnitPricesForFloor(u, floorId) {
        if (!u || !u.prices) return {};
        if (u.prices[floorId]) return u.prices[floorId];
        var fObj = getActiveFloorObj();
        if (fObj && fObj.tierKey && u.prices[fObj.tierKey]) return u.prices[fObj.tierKey];
        var pKeys = Object.keys(u.prices);
        return pKeys.length > 0 ? u.prices[pKeys[0]] : {};
    }

    function renderBuildingAndFloorButtons() {
        if (buildingGroup && buildingSelector) {
            if (buildingKeys.length > 1) {
                buildingGroup.style.display = 'inline-flex';
                buildingSelector.innerHTML = '';
                buildingKeys.forEach(function(bk) {
                    var bObj = buildingsData[bk];
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'llr-btn-pill' + (bk === currentBuilding ? ' active' : '');
                    btn.textContent = bObj.name || bk;
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        currentBuilding = bk;
                        var fKeys = (bObj.floors) ? Object.keys(bObj.floors) : [];
                        currentTier = fKeys[0] || '';
                        renderBuildingAndFloorButtons();
                        switchTier(currentTier);
                    });
                    buildingSelector.appendChild(btn);
                });
            } else {
                buildingGroup.style.display = 'none';
            }
        }

        if (tierSelector) {
            var bObj = getActiveBuildingObj();
            var floors = bObj.floors || {};
            var fKeys = Object.keys(floors);
            tierSelector.innerHTML = '';
            if (fKeys.length > 4) {
                tierSelector.style.background = 'transparent';
                tierSelector.style.padding = '0';
                var sel = document.createElement('select');
                sel.id = 'llr-tier-dropdown';
                sel.className = 'llr-select';
                fKeys.forEach(function(fk) {
                    var fObj = floors[fk];
                    var opt = document.createElement('option');
                    opt.value = fk;
                    opt.textContent = fObj.name || fk;
                    sel.appendChild(opt);
                });
                sel.value = currentTier;
                sel.addEventListener('change', function() {
                    switchTier(sel.value);
                });
                tierSelector.appendChild(sel);
            } else if (fKeys.length > 0) {
                tierSelector.style.background = '';
                tierSelector.style.padding = '';
                fKeys.forEach(function(fk) {
                    var fObj = floors[fk];
                    var btn = document.createElement('button');
                    btn.type = 'button';
                    btn.className = 'llr-btn-pill' + (fk === currentTier ? ' active' : '');
                    btn.setAttribute('data-tier', fk);
                    btn.textContent = fObj.name || fk;
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        switchTier(fk);
                    });
                    tierSelector.appendChild(btn);
                });
            }
        }
    }

    function renderSVGElements() {
        if (!svgRoot) return;
        svgRoot.innerHTML = '';

        unitPolygons.forEach(function(item) {
            var u = unitsData[item.id];
            if (u && !isUnitInContext(u)) return;
            if (Array.isArray(item.floors) && item.floors.indexOf(currentTier) === -1) return;

            var poly = document.createElementNS(svgNS, 'polygon');
            poly.setAttribute('class', 'llr-unit-poly');
            poly.setAttribute('data-unit', item.id);
            poly.setAttribute('points', item.points);
            if (item.color) {
                var c = item.color;
                var fo = (item.fillOpacity !== undefined) ? item.fillOpacity : 0.2;
                var so = (item.strokeOpacity !== undefined) ? item.strokeOpacity : 1;
                var sw = item.strokeWidth || 2;
                poly.style.fill = hexToRgba(c, fo);
                poly.style.stroke = hexToRgba(c, so);
                poly.style.strokeWidth = sw + 'px';
                poly.setAttribute('data-base-color', c);
                poly.setAttribute('data-base-fo', fo);
                poly.setAttribute('data-base-so', so);
                poly.setAttribute('data-base-sw', sw);
            }
            svgRoot.appendChild(poly);
        });

        unitBadges.forEach(function(item) {
            var u = unitsData[item.id];
            if (u && !isUnitInContext(u)) return;

            var rect = document.createElementNS(svgNS, 'rect');
            rect.setAttribute('class', 'llr-unit-badge-hotspot');
            rect.setAttribute('data-unit', item.id);
            rect.setAttribute('x', item.x);
            rect.setAttribute('y', item.y);
            rect.setAttribute('width', item.w);
            rect.setAttribute('height', item.h);
            rect.setAttribute('rx', '8');
            svgRoot.appendChild(rect);
        });

        bindSvgEvents();
    }

    function bindSvgEvents() {
        document.querySelectorAll('.llr-unit-poly, .llr-unit-badge-hotspot').forEach(function(el) {
            el.addEventListener('click', function(e) {
                e.preventDefault();
                var uid = el.getAttribute('data-unit');
                selectUnit(uid, true);
            });
            el.addEventListener('mouseenter', function() {
                var uid = el.getAttribute('data-unit');
                document.querySelectorAll('[data-unit="' + uid + '"]').forEach(function(p) {
                    p.classList.add('hovered');
                });
            });
            el.addEventListener('mouseleave', function() {
                document.querySelectorAll('.llr-unit-poly, .llr-unit-badge-hotspot').forEach(function(p) {
                    p.classList.remove('hovered');
                });
            });
        });
    }

    tabButtons.forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            tabButtons.forEach(function(b) { b.classList.remove('active'); });
            tabPanes.forEach(function(p) { p.classList.remove('active'); });
            btn.classList.add('active');
            var tabId = btn.getAttribute('data-tab');
            var targetPane = document.getElementById('llr-tab-content-' + tabId);
            if (targetPane) targetPane.classList.add('active');
        });
    });

    document.querySelectorAll('[data-select-tier]').forEach(function(el) {
        el.addEventListener('click', function(e) {
            e.preventDefault();
            var tier = el.getAttribute('data-select-tier');
            var bObj = getActiveBuildingObj();
            var floors = bObj.floors || {};
            if (!floors[tier]) {
                var matchFloor = Object.keys(floors).find(function(fk) {
                    return floors[fk].tierKey === tier;
                });
                if (matchFloor) tier = matchFloor;
            }
            switchTier(tier);
            tabButtons[0].click();
        });
    });

    function switchTier(tier) {
        currentTier = tier;
        document.querySelectorAll('#llr-tier-selector button').forEach(function(btn) {
            btn.classList.toggle('active', btn.getAttribute('data-tier') === tier);
        });
        var drop = document.getElementById('llr-tier-dropdown');
        if (drop) drop.value = tier;

        var fObj = getActiveFloorObj();
        var nextImg = (fObj && fObj.image) ? fObj.image : (floorImages[tier] || (fObj && fObj.tierKey ? floorImages[fObj.tierKey] : '') || '');
        if (floorImg && nextImg) {
            floorImg.src = nextImg;
        }
        if (tierBadge) {
            var bObj = getActiveBuildingObj();
            tierBadge.textContent = (bObj.name || currentBuilding) + ' • ' + (fObj ? fObj.name : tier);
        }

        var ctxIds = Object.keys(unitsData).filter(function(uid) { return isUnitInContext(unitsData[uid]); });
        if (ctxIds.length > 0 && ctxIds.indexOf(selectedUnitId) === -1) {
            selectedUnitId = ctxIds[0];
        }

        renderSVGElements();
        updateUnitDetails(selectedUnitId);
        renderUnitsGrid();
        selectUnit(selectedUnitId, false);
        applyFilters();
    }

    var mapCanvas = document.getElementById('llr-map-canvas');
    if (document.getElementById('llr-zoom-in')) {
        document.getElementById('llr-zoom-in').addEventListener('click', function(e) {
            e.preventDefault();
            zoomScale = Math.min(zoomScale + 0.25, 2.2);
            mapCanvas.style.transform = 'scale(' + zoomScale + ')';
        });
        document.getElementById('llr-zoom-out').addEventListener('click', function(e) {
            e.preventDefault();
            zoomScale = Math.max(zoomScale - 0.25, 0.8);
            mapCanvas.style.transform = 'scale(' + zoomScale + ')';
        });
        document.getElementById('llr-zoom-reset').addEventListener('click', function(e) {
            e.preventDefault();
            zoomScale = 1;
            mapCanvas.style.transform = 'scale(1)';
        });
    }

    function selectUnit(unitId, scrollIntoView) {
        if (!unitsData[unitId]) return;
        selectedUnitId = unitId;

        document.querySelectorAll('.llr-unit-poly, .llr-unit-badge-hotspot').forEach(function(el) {
            el.classList.toggle('selected', el.getAttribute('data-unit') === unitId);
        });

        document.querySelectorAll('.llr-grid-card').forEach(function(card) {
            card.classList.toggle('selected', card.getAttribute('data-unit') === unitId);
        });

        updateUnitDetails(unitId);

        if (scrollIntoView && window.innerWidth <= 992) {
            var cardEl = document.getElementById('llr-unit-card');
            if (cardEl) {
                cardEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            }
        }
    }

    function updateUnitDetails(unitId) {
        var u = unitsData[unitId];
        if (!u) return;

        var preTitleEl = document.querySelector('.llr-card-pretitle');
        var nameEl = document.getElementById('llr-card-unit-name');
        var typeTag = document.getElementById('llr-card-type-tag');
        var cornerTag = document.getElementById('llr-card-corner-tag');
        var mainPriceEl = document.getElementById('llr-card-main-price');
        var priceNoteEl = document.getElementById('llr-card-price-note');
        var paymentListEl = document.getElementById('llr-card-payment-list');
        var areaThuyEl = document.getElementById('llr-card-area-thuy');
        var areaTimEl = document.getElementById('llr-card-area-tim');
        var balconyEl = document.getElementById('llr-card-balcony');
        var doorEl = document.getElementById('llr-card-door');
        var viewEl = document.getElementById('llr-card-view');
        var formUnitDisplay = document.getElementById('llr-selected-unit-display');
        var msbTitle = document.getElementById('llr-msb-unit-title');
        var msbPrice = document.getElementById('llr-msb-unit-price');
        var unitImgWrap = document.getElementById('llr-card-unit-img-wrap');
        var unitImgEl = document.getElementById('llr-card-unit-img');

        var bObj = getActiveBuildingObj();
        var fObj = getActiveFloorObj();
        if (preTitleEl) {
            preTitleEl.textContent = (bObj.name || 'TÒA LALA 1').toUpperCase() + ' • ' + (fObj ? fObj.name.toUpperCase() : 'LALALAY RESIDENCES');
        }

        var tierPrices = getUnitPricesForFloor(u, currentTier);

        if (nameEl) nameEl.textContent = 'Căn Hộ ' + (u.code || u.id);
        if (typeTag) typeTag.textContent = u.typeLabel || u.type;
        if (cornerTag) {
            if (u.isCorner) {
                cornerTag.style.display = 'inline-block';
                cornerTag.textContent = 'Căn Góc (2 Mặt Thoáng)';
            } else {
                cornerTag.style.display = 'none';
            }
        }

        if (unitImgWrap && unitImgEl) {
            if (u.image && u.image.trim() !== '') {
                unitImgEl.src = u.image;
                unitImgWrap.style.display = 'block';
            } else {
                unitImgWrap.style.display = 'none';
                unitImgEl.removeAttribute('src');
            }
        }

        if (areaThuyEl) areaThuyEl.innerHTML = '<strong>' + (u.areaThuy || '--') + ' m²</strong>';
        if (areaTimEl) areaTimEl.textContent = (u.areaTim || '--') + ' m²';
        if (balconyEl) balconyEl.textContent = u.balconyDir || '--';
        if (doorEl) doorEl.textContent = u.doorDir || '--';
        if (viewEl) viewEl.textContent = u.view || '--';
        if (formUnitDisplay) formUnitDisplay.textContent = u.code || u.id;

        if (paymentListEl) {
            paymentListEl.innerHTML = '';
            var pSom = tierPrices.som || 'Đang cập nhật';
            if (mainPriceEl) mainPriceEl.textContent = pSom + (pSom.indexOf('tỷ') === -1 && pSom !== 'Đang cập nhật' ? ' VNĐ' : '');
            if (priceNoteEl) priceNoteEl.textContent = 'Giá ' + (fObj ? fObj.name : currentTier) + ' theo phương án Thanh toán sớm (Đã gồm VAT & KPBT)';

            var isLalakey = (fObj && fObj.tierKey === 'tang_03_07') || currentTier === 'tang_03_07';
            if (isLalakey) {
                var r1 = document.createElement('div');
                r1.className = 'llr-pay-row';
                r1.innerHTML = '<span class="llr-pay-name">⚡ Tiến độ siêu giãn:</span><strong class="llr-pay-val">' + (tierPrices.sg || tierPrices.td || '--') + '</strong>';
                paymentListEl.appendChild(r1);

                var r2 = document.createElement('div');
                r2.className = 'llr-pay-row highlight';
                r2.innerHTML = '<span class="llr-pay-name">💰 Thanh toán sớm (Tối ưu):</span><strong class="llr-pay-val">' + pSom + '</strong>';
                paymentListEl.appendChild(r2);
            } else {
                var r1 = document.createElement('div');
                r1.className = 'llr-pay-row';
                r1.innerHTML = '<span class="llr-pay-name">📅 Tiến độ chuẩn:</span><strong class="llr-pay-val">' + (tierPrices.td || tierPrices.sg || '--') + '</strong>';
                paymentListEl.appendChild(r1);

                var r2 = document.createElement('div');
                r2.className = 'llr-pay-row highlight';
                r2.innerHTML = '<span class="llr-pay-name">💰 Thanh toán sớm (Chiết khấu):</span><strong class="llr-pay-val">' + pSom + '</strong>';
                paymentListEl.appendChild(r2);

                if (tierPrices.vay) {
                    var r3 = document.createElement('div');
                    r3.className = 'llr-pay-row';
                    r3.innerHTML = '<span class="llr-pay-name">🏦 Vay 70% HTLS 0%:</span><strong class="llr-pay-val">' + tierPrices.vay + '</strong>';
                    paymentListEl.appendChild(r3);
                }
            }
        }

        if (msbTitle) msbTitle.textContent = (u.code || u.id) + ' (' + u.type + ' • ' + (u.areaThuy || '') + 'm²)';
        if (msbPrice) msbPrice.textContent = 'Từ ' + (tierPrices.som || '--');
    }

    function matchDirectionFilter(unitDirStr, filterDir) {
        if (filterDir === 'all') return true;
        if (!unitDirStr) return false;
        var tokens = unitDirStr.split(/[–,\-\/]+/).map(function(s) { return s.trim(); });
        return tokens.indexOf(filterDir) !== -1;
    }

    function applyFilters() {
        if (!filterType) return;
        var fType = filterType.value;
        var fDir = filterDirection.value;
        var fPrice = filterPrice.value;
        var fCorner = filterCorner.checked;
        var fSearch = filterSearch.value.trim().toLowerCase();

        var matchCount = 0;
        var totalCount = 0;

        Object.keys(unitsData).forEach(function(uid) {
            var u = unitsData[uid];
            if (!isUnitInContext(u)) return;
            totalCount++;

            var match = true;

            if (fType !== 'all' && u.type !== fType) match = false;
            if (!matchDirectionFilter(u.balconyDir, fDir)) match = false;
            if (fCorner && !u.isCorner) match = false;

            if (fSearch) {
                if (u.id.indexOf(fSearch) === -1 && (u.code || '').toLowerCase().indexOf(fSearch) === -1) {
                    match = false;
                }
            }

            var tierP = getUnitPricesForFloor(u, currentTier);
            if (fPrice !== 'all' && tierP && tierP.som) {
                var pSom = parseFloat(tierP.som.replace(',', '.'));
                if (fPrice === 'under_3' && pSom >= 3) match = false;
                if (fPrice === '3_5' && (pSom < 3 || pSom > 5)) match = false;
                if (fPrice === '5_7' && (pSom < 5 || pSom > 7)) match = false;
                if (fPrice === 'above_7' && pSom <= 7) match = false;
            }

            var svgItems = document.querySelectorAll('[data-unit="' + uid + '"]');
            svgItems.forEach(function(el) {
                if (match) {
                    el.classList.remove('filtered-out');
                    el.classList.add('match-filter');
                } else {
                    el.classList.add('filtered-out');
                    el.classList.remove('match-filter');
                }
            });

            var cardEl = document.querySelector('.llr-grid-card[data-unit="' + uid + '"]');
            if (cardEl) {
                cardEl.style.display = match ? 'flex' : 'none';
            }

            if (match) matchCount++;
        });

        if (matchCountSpan) matchCountSpan.innerHTML = 'Hiển thị <strong>' + matchCount + '/' + totalCount + '</strong> căn hộ phù hợp';
    }

    function renderUnitsGrid() {
        if (!unitsGridContainer) return;
        unitsGridContainer.innerHTML = '';
        Object.keys(unitsData).forEach(function(uid) {
            var u = unitsData[uid];
            if (!isUnitInContext(u)) return;

            var p = getUnitPricesForFloor(u, currentTier);
            var isSel = (uid === selectedUnitId) ? ' selected' : '';
            var typeClass = 'type-' + (u.type || '').toLowerCase();

            var card = document.createElement('div');
            card.className = 'llr-grid-card ' + typeClass + isSel;
            card.setAttribute('data-unit', uid);

            var cornerBadge = u.isCorner ? '<span class="llr-badge-corner-card">Căn góc</span>' : '';

            card.innerHTML = 
                '<div class="llr-gc-header"><span class="llr-gc-code">' + (u.code || u.id) + '</span><span class="llr-gc-type">' + (u.typeLabel || u.type) + '</span></div>' +
                cornerBadge +
                '<div class="llr-gc-body">' +
                '  <div class="llr-gc-metric"><span>Thông thủy:</span> <strong>' + (u.areaThuy || '--') + ' m²</strong></div>' +
                '  <div class="llr-gc-metric"><span>Ban công:</span> <strong>' + (u.balconyDir || '--') + '</strong></div>' +
                '  <div class="llr-gc-metric"><span>Tầm view:</span> <span>' + (u.view || '--') + '</span></div>' +
                '</div>' +
                '<div class="llr-gc-footer">' +
                '  <div class="llr-gc-price-box"><span class="llr-gc-p-lbl">Giá sớm từ:</span><strong class="llr-gc-p-val">' + (p.som || '--') + '</strong></div>' +
                '  <button type="button" class="llr-gc-btn">Chọn căn &rarr;</button>' +
                '</div>';

            card.addEventListener('click', function(e) {
                e.preventDefault();
                selectUnit(uid, true);
                tabButtons[0].click();
            });

            unitsGridContainer.appendChild(card);
        });
    }

    var unitImgWrap = document.getElementById('llr-card-unit-img-wrap');
    var unitLightbox = document.getElementById('llr-unit-lightbox');
    var unitLightboxImg = document.getElementById('llr-unit-lightbox-img');
    if (unitImgWrap && unitLightbox && unitLightboxImg) {
        unitImgWrap.addEventListener('click', function() {
            var img = document.getElementById('llr-card-unit-img');
            if (img && img.src) {
                unitLightboxImg.src = img.src;
                unitLightbox.classList.add('open');
            }
        });
        unitLightbox.addEventListener('click', function() {
            unitLightbox.classList.remove('open');
        });
    }

    if (filterType) filterType.addEventListener('change', applyFilters);
    if (filterDirection) filterDirection.addEventListener('change', applyFilters);
    if (filterPrice) filterPrice.addEventListener('change', applyFilters);
    if (filterCorner) filterCorner.addEventListener('change', applyFilters);
    if (filterSearch) filterSearch.addEventListener('input', applyFilters);

    if (btnReset) {
        btnReset.addEventListener('click', function(e) {
            e.preventDefault();
            filterType.value = 'all';
            filterDirection.value = 'all';
            filterPrice.value = 'all';
            filterCorner.checked = false;
            filterSearch.value = '';
            applyFilters();
        });
    }

    function scrollToFormAndPopulate(e) {
        if (e) e.preventDefault();
        var u = unitsData[selectedUnitId];
        var formSec = document.getElementById('llr-form-section');
        if (!formSec || !u) return;

        var fObj = getActiveFloorObj();
        var bObj = getActiveBuildingObj();
        var tierName = (bObj.name || currentBuilding) + ' - ' + (fObj ? fObj.name : currentTier);
        var p = getUnitPricesForFloor(u, currentTier);
        var priceStr = p.som || '';

        document.querySelectorAll('.wpcf7-form').forEach(function(form) {
            var noteField = form.querySelector('textarea[name="ghi_chu"], textarea[name="your-message"]');
            var unitField = form.querySelector('input[name="ma_can"]');
            var priceField = form.querySelector('input[name="gia_du_kien"]');

            var noteText = 'Khách quan tâm căn: ' + (u.code || u.id) + ' (' + (u.typeLabel || u.type) + ' - ' + (u.areaThuy || '') + 'm²), ' + tierName + ', Giá dự kiến: ' + priceStr + ', Hướng ban công: ' + (u.balconyDir || '');

            if (unitField) unitField.value = (u.code || u.id) + ' (' + tierName + ')';
            if (priceField) priceField.value = priceStr;
            if (noteField && (!noteField.value || noteField.value.indexOf('Khách quan tâm') === -1)) {
                noteField.value = noteText;
            }
        });

        formSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
    }

    var btnQuote = document.getElementById('llr-btn-quote-unit');
    if (btnQuote) btnQuote.addEventListener('click', scrollToFormAndPopulate);
    var msbBtn = document.getElementById('llr-msb-btn-calc');
    if (msbBtn) msbBtn.addEventListener('click', scrollToFormAndPopulate);

    renderBuildingAndFloorButtons();
    switchTier(currentTier);
JSRUNTIME;

    $js_runtime = "(function() {
" . $js_vars . $js_body . "
})();
";

    $b64_js = base64_encode( $js_runtime );

    $script_block = "<script>document.addEventListener('DOMContentLoaded',function(){try{var b=atob(\"{$b64_js}\"),u=new Uint8Array(b.length);for(var i=0;i<b.length;i++)u[i]=b.charCodeAt(i);var s=document.createElement('script');s.textContent=new TextDecoder('utf-8').decode(u);document.body.appendChild(s);}catch(e){console.error('LLR JS Error:',e);}});</script>";

    // Build and minify HTML to prevent WordPress wpautop from inserting stray <p> tags
    $raw_markup = lalalay_get_template_markup( $img_t3_t7, $img_saban, $img_phoicanh );
    $clean_markup = trim( preg_replace( array( '/<!--.*?-->/s', '/>\s+</', '/\s{2,}/' ), array( '', '><', ' ' ), $raw_markup ) );
    $html = $clean_markup . "\n" . $script_block;

    // Update Page 132 directly
    wp_update_post( array(
        'ID'           => $page_id,
        'post_content' => $html,
    ) );
}

function lalalay_get_template_markup( $img_floor, $img_saban, $img_phoicanh ) {
    ob_start();
    ?>
    <style>
    .llr-app-wrapper { font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif !important; color: #1e293b !important; background: #ffffff !important; border-radius: 16px !important; overflow: hidden !important; box-shadow: 0 10px 40px rgba(0,0,0,0.08) !important; margin: 24px auto 40px !important; width: 100% !important; max-width: 1400px !important; box-sizing: border-box !important; }
    .llr-app-wrapper * { box-sizing: border-box !important; }
    .llr-app-wrapper p, .llr-app-wrapper br { margin: 0 !important; padding: 0 !important; }
    .llr-app-wrapper br { display: none !important; }
    .llr-nav-tabs { display: flex !important; flex-direction: row !important; flex-wrap: nowrap !important; background: #080e18 !important; border-bottom: 3px solid #c59b27 !important; overflow-x: auto !important; scrollbar-width: none !important; margin: 0 !important; padding: 0 !important; width: 100% !important; }
    .llr-nav-tabs::-webkit-scrollbar { display: none !important; }
    .llr-nav-tabs p { display: contents !important; }
    .llr-tab-btn { display: inline-flex !important; flex-direction: row !important; align-items: center !important; justify-content: center !important; flex: 1 1 0px !important; min-width: 180px !important; gap: 10px !important; padding: 18px 20px !important; background: transparent !important; border: none !important; border-radius: 0 !important; color: #94a3b8 !important; font-size: 14px !important; font-weight: 700 !important; cursor: pointer !important; transition: all 0.25s ease !important; border-bottom: 4px solid transparent !important; text-transform: uppercase !important; letter-spacing: 0.5px !important; line-height: 1.2 !important; margin: 0 !important; box-shadow: none !important; outline: none !important; }
    .llr-tab-btn:hover { color: #f1f5f9 !important; background: rgba(197, 155, 39, 0.15) !important; }
    .llr-tab-btn.active { color: #ffffff !important; background: rgba(197, 155, 39, 0.28) !important; border-bottom-color: #c59b27 !important; }
    .llr-tab-btn svg { stroke: currentColor !important; flex-shrink: 0 !important; }
    .llr-filter-panel { background: #fdfdfd !important; border-bottom: 1px solid #e2e8f0 !important; padding: 16px 24px !important; }
    .llr-filter-panel p { display: contents !important; }
    .llr-filter-row { display: flex !important; flex-direction: row !important; flex-wrap: wrap !important; gap: 14px !important; align-items: center !important; }
    .llr-filter-group { display: inline-flex !important; flex-direction: row !important; align-items: center !important; gap: 8px !important; margin: 0 !important; }
    .llr-label { font-size: 13px !important; font-weight: 700 !important; color: #334155 !important; white-space: nowrap !important; margin: 0 !important; }
    .llr-select, .llr-input-search { padding: 8px 12px !important; font-size: 13px !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; background: #ffffff !important; color: #1e293b !important; outline: none !important; height: 38px !important; margin: 0 !important; display: inline-block !important; }
    .llr-select:focus, .llr-input-search:focus { border-color: #c59b27 !important; box-shadow: 0 0 0 3px rgba(197, 155, 39, 0.2) !important; }
    .llr-btn-group { display: inline-flex !important; flex-direction: row !important; background: #e2e8f0 !important; border-radius: 8px !important; padding: 3px !important; gap: 3px !important; }
    .llr-btn-pill { display: inline-block !important; border: none !important; background: transparent !important; padding: 7px 16px !important; font-size: 13px !important; font-weight: 700 !important; color: #475569 !important; border-radius: 6px !important; cursor: pointer !important; transition: all 0.2s !important; margin: 0 !important; line-height: 1.2 !important; box-shadow: none !important; }
    .llr-btn-pill.active { background: #c59b27 !important; color: #ffffff !important; box-shadow: 0 2px 6px rgba(197, 155, 39, 0.4) !important; }
    .llr-checkbox-label { display: inline-flex !important; align-items: center !important; gap: 6px !important; font-size: 13px !important; font-weight: 600 !important; color: #1e293b !important; cursor: pointer !important; margin: 0 !important; }
    .llr-checkbox-label input { accent-color: #c59b27 !important; margin: 0 !important; }
    .llr-btn-reset { display: inline-flex !important; align-items: center !important; gap: 6px !important; padding: 8px 14px !important; background: #f1f5f9 !important; border: 1px solid #cbd5e1 !important; border-radius: 8px !important; font-size: 13px !important; font-weight: 700 !important; color: #64748b !important; cursor: pointer !important; transition: all 0.2s !important; margin: 0 !important; height: 38px !important; }
    .llr-btn-reset:hover { background: #e2e8f0 !important; color: #0f172a !important; }
    .llr-filter-summary { display: flex !important; flex-direction: row !important; justify-content: space-between !important; align-items: center !important; margin-top: 12px !important; padding-top: 10px !important; border-top: 1px dashed #e2e8f0 !important; font-size: 13px !important; color: #64748b !important; }
    .llr-legend { display: flex !important; flex-direction: row !important; gap: 16px !important; align-items: center !important; }
    .llr-legend-item { display: inline-flex !important; align-items: center !important; gap: 6px !important; font-size: 12px !important; font-weight: 600 !important; }
    .llr-dot { width: 10px !important; height: 10px !important; border-radius: 50% !important; display: inline-block !important; }
    .llr-workspace { padding: 24px !important; }
    .llr-tab-pane { display: none !important; }
    .llr-tab-pane.active { display: block !important; }
    .llr-main-grid { display: grid !important; grid-template-columns: minmax(0, 1fr) 380px !important; gap: 24px !important; align-items: start !important; }
    @media (max-width: 1024px) { .llr-main-grid { grid-template-columns: 1fr !important; } }
    .llr-map-col { background: #ffffff !important; border: 1px solid #e2e8f0 !important; border-radius: 12px !important; padding: 16px !important; box-shadow: 0 4px 16px rgba(0,0,0,0.03) !important; overflow: hidden !important; }
    .llr-map-toolbar { display: flex !important; flex-direction: row !important; justify-content: space-between !important; align-items: center !important; margin-bottom: 12px !important; }
    .llr-tier-badge { display: inline-block !important; background: #080e18 !important; color: #c59b27 !important; font-weight: 700 !important; font-size: 13px !important; padding: 7px 16px !important; border-radius: 6px !important; border-left: 4px solid #c59b27 !important; }
    .llr-zoom-controls { display: flex !important; flex-direction: row !important; gap: 6px !important; align-items: center !important; }
    .llr-zoom-controls button { width: 34px !important; height: 34px !important; border: 1px solid #cbd5e1 !important; background: #ffffff !important; border-radius: 6px !important; cursor: pointer !important; font-weight: 800 !important; font-size: 15px !important; color: #334155 !important; display: flex !important; align-items: center !important; justify-content: center !important; transition: all 0.2s !important; margin: 0 !important; padding: 0 !important; line-height: 1 !important; }
    .llr-zoom-controls button#llr-zoom-reset { width: auto !important; padding: 0 10px !important; font-size: 12px !important; }
    .llr-zoom-controls button:hover { background: #f1f5f9 !important; border-color: #c59b27 !important; color: #c59b27 !important; }
    .llr-map-viewport { overflow: auto !important; border-radius: 8px !important; background: #faf7f2 !important; position: relative !important; width: 100% !important; border: 1px solid #e2e8f0 !important; }
    .llr-map-canvas { position: relative !important; transform-origin: top left !important; transition: transform 0.2s ease-out !important; width: 100% !important; aspect-ratio: 1024 / 728 !important; display: block !important; }
    .llr-map-canvas img { display: block !important; width: 100% !important; height: 100% !important; object-fit: fill !important; pointer-events: none !important; user-select: none !important; max-width: none !important; margin: 0 !important; }
    .llr-svg-overlay { position: absolute !important; top: 0 !important; left: 0 !important; width: 100% !important; height: 100% !important; pointer-events: auto !important; z-index: 10 !important; }
    .llr-unit-poly { fill: rgba(197, 155, 39, 0.08) !important; stroke: transparent !important; stroke-width: 2 !important; cursor: pointer !important; transition: all 0.25s ease !important; }
    .llr-unit-poly:hover, .llr-unit-poly.hovered { fill: rgba(197, 155, 39, 0.45) !important; stroke: #c59b27 !important; stroke-width: 3 !important; }
    .llr-unit-poly.selected { fill: rgba(197, 155, 39, 0.6) !important; stroke: #d84315 !important; stroke-width: 3.5 !important; filter: drop-shadow(0 0 6px rgba(216, 67, 21, 0.6)) !important; }
    .llr-unit-poly.filtered-out { opacity: 0.15 !important; pointer-events: none !important; }
    .llr-unit-poly.match-filter { stroke: #2e7d32 !important; stroke-width: 2 !important; stroke-dasharray: 4 !important; }
    .llr-unit-badge-hotspot { fill: transparent !important; cursor: pointer !important; stroke: transparent !important; stroke-width: 2 !important; transition: all 0.2s ease !important; }
    .llr-unit-badge-hotspot:hover, .llr-unit-badge-hotspot.hovered { stroke: #c59b27 !important; stroke-width: 3 !important; fill: rgba(197, 155, 39, 0.2) !important; }
    .llr-unit-badge-hotspot.selected { stroke: #d84315 !important; stroke-width: 3.5 !important; fill: rgba(216, 67, 21, 0.2) !important; }
    .llr-unit-badge-hotspot.filtered-out { opacity: 0.2 !important; }
    .llr-map-hint { display: flex !important; align-items: center !important; gap: 8px !important; font-size: 13px !important; color: #64748b !important; margin-top: 10px !important; }
    .llr-unit-card { background: #ffffff !important; border: 1px solid #e2e8f0 !important; border-radius: 14px !important; padding: 24px !important; box-shadow: 0 6px 24px rgba(0,0,0,0.06) !important; position: sticky !important; top: 20px !important; }
    .llr-card-pretitle { font-size: 11px !important; font-weight: 700 !important; letter-spacing: 1px !important; color: #c59b27 !important; text-transform: uppercase !important; display: block !important; }
    .llr-card-title { font-size: 24px !important; font-weight: 800 !important; color: #080e18 !important; margin: 4px 0 10px !important; }
    .llr-card-tags { display: flex !important; flex-wrap: wrap !important; gap: 6px !important; margin-bottom: 16px !important; }
    .llr-tag { font-size: 11px !important; font-weight: 700 !important; padding: 4px 10px !important; border-radius: 20px !important; }
    .llr-tag-type { background: #080e18 !important; color: #ffffff !important; }
    .llr-tag-corner { background: #fee2e2 !important; color: #b91c1c !important; border: 1px solid #fca5a5 !important; }
    .llr-card-price-box { background: linear-gradient(135deg, #080e18, #16243b) !important; border-radius: 10px !important; padding: 16px !important; color: #ffffff !important; margin-bottom: 18px !important; border: 1px solid #c59b27 !important; }
    .llr-price-label { font-size: 12px !important; color: #94a3b8 !important; margin-bottom: 4px !important; }
    .llr-price-val { font-size: 22px !important; font-weight: 800 !important; color: #c59b27 !important; line-height: 1.2 !important; }
    .llr-price-note { font-size: 11px !important; color: #cbd5e1 !important; margin-top: 6px !important; }
    .llr-card-payment-breakdown { background: #f8fafc !important; border: 1px solid #e2e8f0 !important; border-radius: 10px !important; padding: 14px !important; margin-bottom: 18px !important; }
    .llr-payment-title { font-size: 12px !important; font-weight: 700 !important; color: #334155 !important; margin-bottom: 8px !important; text-transform: uppercase !important; }
    .llr-pay-row { display: flex !important; justify-content: space-between !important; align-items: center !important; padding: 6px 0 !important; font-size: 12px !important; border-bottom: 1px dashed #e2e8f0 !important; }
    .llr-pay-row:last-child { border-bottom: none !important; }
    .llr-pay-row.highlight { background: #fefce8 !important; padding: 6px 8px !important; border-radius: 6px !important; }
    .llr-pay-name { color: #475569 !important; }
    .llr-pay-val { color: #080e18 !important; font-weight: 700 !important; }
    .llr-pay-row.highlight .llr-pay-val { color: #c59b27 !important; }
    .llr-card-specs { display: flex !important; flex-direction: column !important; gap: 8px !important; margin-bottom: 20px !important; }
    .llr-spec-row { display: flex !important; justify-content: space-between !important; align-items: center !important; font-size: 13px !important; padding-bottom: 6px !important; border-bottom: 1px solid #f1f5f9 !important; }
    .llr-spec-label { color: #64748b !important; }
    .llr-spec-val { color: #1e293b !important; font-weight: 600 !important; text-align: right !important; }
    .llr-card-actions { display: flex !important; flex-direction: column !important; gap: 10px !important; }
    .llr-btn-cta { display: flex !important; align-items: center !important; justify-content: center !important; gap: 8px !important; background: linear-gradient(135deg, #c59b27, #dfa21a) !important; color: #ffffff !important; font-size: 14px !important; font-weight: 800 !important; padding: 14px 20px !important; border-radius: 8px !important; border: none !important; cursor: pointer !important; box-shadow: 0 4px 14px rgba(197, 155, 39, 0.4) !important; transition: all 0.2s ease !important; text-transform: uppercase !important; letter-spacing: 0.5px !important; margin: 0 !important; }
    .llr-btn-cta:hover { transform: translateY(-2px) !important; box-shadow: 0 6px 20px rgba(197, 155, 39, 0.6) !important; }
    .llr-btn-call { display: flex !important; align-items: center !important; justify-content: center !important; gap: 8px !important; background: #080e18 !important; color: #f1f5f9 !important; font-size: 13px !important; font-weight: 700 !important; padding: 12px 18px !important; border-radius: 8px !important; text-decoration: none !important; border: 1px solid #1e293b !important; transition: all 0.2s ease !important; margin: 0 !important; }
    .llr-btn-call:hover { background: #111d33 !important; color: #c59b27 !important; }
    .llr-saban-intro h3 { font-size: 22px !important; font-weight: 800 !important; color: #080e18 !important; margin-bottom: 8px !important; }
    .llr-saban-intro p { font-size: 14px !important; color: #475569 !important; margin-bottom: 20px !important; line-height: 1.6 !important; }
    .llr-saban-layout { display: grid !important; grid-template-columns: 1fr 340px !important; gap: 24px !important; align-items: start !important; }
    @media (max-width: 900px) { .llr-saban-layout { grid-template-columns: 1fr !important; } }
    .llr-saban-image-box { position: relative !important; border-radius: 12px !important; overflow: hidden !important; box-shadow: 0 6px 20px rgba(0,0,0,0.08) !important; }
    .llr-saban-image-box img { display: block !important; width: 100% !important; height: auto !important; }
    .llr-saban-badge-lala1 { position: absolute !important; top: 16px !important; right: 16px !important; background: rgba(8, 14, 24, 0.9) !important; color: #c59b27 !important; padding: 8px 14px !important; border-radius: 6px !important; font-size: 13px !important; display: flex !important; align-items: center !important; gap: 8px !important; border: 1px solid #c59b27 !important; }
    .llr-pulse { width: 10px !important; height: 10px !important; background: #ef4444 !important; border-radius: 50% !important; display: inline-block !important; box-shadow: 0 0 0 rgba(239, 68, 68, 0.7) !important; animation: llrPulse 1.6s infinite !important; }
    @keyframes llrPulse { 0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); } 70% { box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); } 100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); } }
    .llr-saban-tiers { display: flex !important; flex-direction: column !important; gap: 14px !important; }
    .llr-tier-card { background: #ffffff !important; border: 1px solid #e2e8f0 !important; border-radius: 10px !important; padding: 16px !important; box-shadow: 0 2px 8px rgba(0,0,0,0.04) !important; transition: all 0.25s ease !important; cursor: pointer !important; }
    .llr-tier-card:hover { border-color: #c59b27 !important; box-shadow: 0 6px 18px rgba(197, 155, 39, 0.15) !important; transform: translateY(-2px) !important; }
    .llr-tier-card.featured { border-color: #c59b27 !important; background: linear-gradient(180deg, #fffcf5, #ffffff) !important; }
    .llr-tc-badge { display: inline-block !important; font-size: 11px !important; font-weight: 800 !important; background: #080e18 !important; color: #ffffff !important; padding: 3px 8px !important; border-radius: 4px !important; margin-bottom: 6px !important; }
    .llr-tc-badge.gold { background: #c59b27 !important; color: #ffffff !important; }
    .llr-tier-card h4 { font-size: 16px !important; font-weight: 700 !important; color: #0f172a !important; margin: 4px 0 6px !important; }
    .llr-tier-card p { font-size: 12px !important; color: #64748b !important; line-height: 1.5 !important; margin-bottom: 8px !important; }
    .llr-tc-stat { display: flex !important; flex-direction: column !important; gap: 2px !important; font-size: 11px !important; font-weight: 600 !important; color: #334155 !important; margin-bottom: 10px !important; }
    .llr-tc-btn { width: 100% !important; padding: 8px 12px !important; background: #080e18 !important; color: #ffffff !important; border: none !important; border-radius: 6px !important; font-size: 12px !important; font-weight: 700 !important; cursor: pointer !important; transition: background 0.2s !important; margin: 0 !important; }
    .llr-tc-btn:hover { background: #c59b27 !important; }
    .llr-grid-header h3 { font-size: 22px !important; font-weight: 800 !important; color: #080e18 !important; margin-bottom: 4px !important; }
    .llr-grid-header p { font-size: 14px !important; color: #64748b !important; margin-bottom: 20px !important; }
    .llr-units-grid { display: grid !important; grid-template-columns: repeat(auto-fill, minmax(240px, 1fr)) !important; gap: 16px !important; }
    .llr-grid-card { background: #ffffff !important; border: 1px solid #e2e8f0 !important; border-radius: 10px !important; padding: 16px !important; display: flex !important; flex-direction: column !important; justify-content: space-between !important; cursor: pointer !important; transition: all 0.2s ease !important; position: relative !important; box-shadow: 0 2px 6px rgba(0,0,0,0.03) !important; }
    .llr-grid-card:hover { transform: translateY(-3px) !important; border-color: #c59b27 !important; box-shadow: 0 8px 20px rgba(197, 155, 39, 0.15) !important; }
    .llr-grid-card.selected { border-color: #d84315 !important; box-shadow: 0 0 0 2px #d84315 !important; }
    .llr-gc-header { display: flex !important; justify-content: space-between !important; align-items: center !important; margin-bottom: 8px !important; }
    .llr-gc-code { font-size: 16px !important; font-weight: 800 !important; color: #080e18 !important; }
    .llr-gc-type { font-size: 11px !important; font-weight: 700 !important; background: #f1f5f9 !important; color: #334155 !important; padding: 3px 8px !important; border-radius: 4px !important; }
    .llr-badge-corner-card { position: absolute !important; top: -8px !important; right: 12px !important; background: #ef4444 !important; color: #ffffff !important; font-size: 10px !important; font-weight: 800 !important; padding: 2px 8px !important; border-radius: 4px !important; box-shadow: 0 2px 6px rgba(239, 68, 68, 0.4) !important; }
    .llr-gc-body { font-size: 12px !important; color: #475569 !important; margin-bottom: 12px !important; display: flex !important; flex-direction: column !important; gap: 4px !important; }
    .llr-gc-metric { display: flex !important; justify-content: space-between !important; border-bottom: 1px dashed #f1f5f9 !important; padding-bottom: 3px !important; }
    .llr-gc-footer { display: flex !important; justify-content: space-between !important; align-items: center !important; border-top: 1px solid #f1f5f9 !important; padding-top: 10px !important; }
    .llr-gc-p-lbl { font-size: 11px !important; color: #64748b !important; display: block !important; }
    .llr-gc-p-val { font-size: 15px !important; font-weight: 800 !important; color: #c59b27 !important; }
    .llr-gc-btn { background: #080e18 !important; color: #ffffff !important; border: none !important; border-radius: 6px !important; font-size: 11px !important; font-weight: 700 !important; padding: 6px 12px !important; cursor: pointer !important; transition: background 0.2s !important; margin: 0 !important; }
    .llr-gc-btn:hover { background: #c59b27 !important; }
    .llr-map-3d-content { display: grid !important; grid-template-columns: 1fr 360px !important; gap: 24px !important; align-items: start !important; }
    @media (max-width: 900px) { .llr-map-3d-content { grid-template-columns: 1fr !important; } }
    .llr-map-visual { position: relative !important; border-radius: 12px !important; overflow: hidden !important; box-shadow: 0 4px 16px rgba(0,0,0,0.06) !important; }
    .llr-map-visual img { width: 100% !important; height: auto !important; display: block !important; }
    .llr-map-loc-pin { position: absolute !important; bottom: 20px !important; left: 20px !important; background: rgba(8, 14, 24, 0.9) !important; color: #c59b27 !important; padding: 10px 16px !important; border-radius: 8px !important; font-weight: 800 !important; font-size: 14px !important; border: 1px solid #c59b27 !important; }
    .llr-conn-list { background: #ffffff !important; border: 1px solid #e2e8f0 !important; border-radius: 12px !important; padding: 20px !important; }
    .llr-conn-list h4 { font-size: 17px !important; font-weight: 800 !important; color: #080e18 !important; margin-bottom: 14px !important; border-bottom: 2px solid #c59b27 !important; padding-bottom: 8px !important; }
    .llr-conn-item { display: flex !important; gap: 12px !important; align-items: flex-start !important; padding: 10px 0 !important; border-bottom: 1px dashed #e2e8f0 !important; }
    .llr-conn-item:last-child { border-bottom: none !important; }
    .llr-conn-icon { font-size: 20px !important; line-height: 1 !important; }
    .llr-conn-info strong { display: block !important; font-size: 13px !important; color: #0f172a !important; margin-bottom: 2px !important; }
    .llr-conn-info span { font-size: 12px !important; color: #64748b !important; }
    .llr-mobile-sticky-bar { display: none !important; position: fixed !important; bottom: 0 !important; left: 0 !important; right: 0 !important; background: #080e18 !important; border-top: 2px solid #c59b27 !important; padding: 10px 16px !important; z-index: 9999 !important; box-shadow: 0 -4px 16px rgba(0,0,0,0.3) !important; justify-content: space-between !important; align-items: center !important; }
    @media (max-width: 768px) { .llr-mobile-sticky-bar { display: flex !important; } }
    .llr-msb-info strong { display: block !important; color: #ffffff !important; font-size: 13px !important; }
    .llr-msb-info span { color: #c59b27 !important; font-size: 12px !important; font-weight: 700 !important; }
    .llr-msb-btn { background: linear-gradient(135deg, #c59b27, #dfa21a) !important; color: #ffffff !important; border: none !important; padding: 10px 16px !important; font-size: 12px !important; font-weight: 800 !important; border-radius: 6px !important; cursor: pointer !important; }
    .llr-form-section { background: linear-gradient(135deg, #080e18 0%, #152238 100%) !important; padding: 48px 24px !important; color: #ffffff !important; border-top: 3px solid #c59b27 !important; margin-top: 30px !important; }
    .llr-form-inner { max-width: 640px !important; margin: 0 auto !important; }
    .llr-form-heading { text-align: center !important; margin-bottom: 28px !important; }
    .llr-form-subtitle { display: inline-block !important; color: #c59b27 !important; font-size: 12px !important; font-weight: 800 !important; letter-spacing: 1px !important; margin-bottom: 6px !important; }
    .llr-form-heading h2 { font-size: 26px !important; font-weight: 800 !important; color: #ffffff !important; margin: 4px 0 10px !important; }
    .llr-form-heading h2 span { color: #c59b27 !important; }
    .llr-form-heading p { font-size: 14px !important; color: #cbd5e1 !important; line-height: 1.6 !important; }
    .llr-form-box { background: #ffffff !important; border-radius: 12px !important; padding: 24px !important; box-shadow: 0 12px 36px rgba(0,0,0,0.3) !important; color: #1e293b !important; }

    .llr-card-unit-img-wrap { margin-bottom: 16px !important; border-radius: 10px !important; overflow: hidden !important; border: 1px solid #e2e8f0 !important; background: #f8fafc !important; cursor: zoom-in !important; position: relative !important; }
    .llr-card-unit-img-wrap img { width: 100% !important; height: auto !important; max-height: 220px !important; object-fit: contain !important; display: block !important; background: #fff !important; }
    .llr-img-zoom-hint { display: block !important; text-align: center !important; font-size: 11px !important; font-weight: 700 !important; color: #64748b !important; padding: 6px 8px !important; background: #f1f5f9 !important; border-top: 1px solid #e2e8f0 !important; }
    .llr-lightbox-overlay { display: none; position: fixed !important; inset: 0 !important; background: rgba(8,14,24,0.88) !important; z-index: 999999 !important; align-items: center !important; justify-content: center !important; padding: 20px !important; cursor: zoom-out !important; }
    .llr-lightbox-overlay.open { display: flex !important; }
    .llr-lightbox-overlay img { max-width: 95vw !important; max-height: 90vh !important; border-radius: 10px !important; box-shadow: 0 20px 60px rgba(0,0,0,0.5) !important; background: #fff !important; }
    </style>

    <div class="llr-hero-banner" style="background: linear-gradient(135deg, #080e18 0%, #152238 100%); color: #ffffff; padding: 40px 24px; border-radius: 12px; margin: 20px auto 24px; max-width: 1400px; border-bottom: 3px solid #c59b27; text-align: center;">
        <span style="color: #c59b27; font-weight: 700; font-size: 13px; letter-spacing: 1.5px; text-transform: uppercase; display: block; margin-bottom: 8px;">Mặt Bằng 3D & Sa Bàn Tương Tác Trực Tuyến</span>
        <h1 style="color: #ffffff; font-size: 32px; font-weight: 800; margin: 0 0 14px; line-height: 1.3;">Bảng Hàng & Phiếu Tính Giá Căn Hộ Tòa LALA 1</h1>
        <p style="color: #cbd5e1; max-width: 850px; margin: 0 auto; font-size: 15px; line-height: 1.6;">Khám phá toàn bộ căn hộ trên mặt bằng tầng điển hình tòa LALA 1 dự án <strong>Chung cư Lalalay Residences</strong> (KĐT Bắc An Khánh). Tự do lựa chọn loại căn, tra cứu diện tích thông thủy, hướng ban công và lập phiếu tính giá chi tiết.</p>
    </div>

    <div id="llr-interactive-app" class="llr-app-wrapper">
        <div class="llr-nav-tabs">
            <button type="button" class="llr-tab-btn active" data-tab="mat-bang">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="18" height="18" rx="2"/><path d="M3 9h18M9 21V9"/></svg>
                <span>Mặt Bằng Tầng LALA 1</span>
            </button>
            <button type="button" class="llr-tab-btn" data-tab="sa-ban">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"/></svg>
                <span>Sa Bàn Tòa LALA 1</span>
            </button>
            <button type="button" class="llr-tab-btn" data-tab="bang-can">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                <span>Bảng Căn Chi Tiết</span>
            </button>
            <button type="button" class="llr-tab-btn" data-tab="vi-tri-3d">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 2a14.5 14.5 0 0 0 0 20 14.5 14.5 0 0 0 0-20M2 12h20"/></svg>
                <span>Vị Trí & Kết Nối 3D</span>
            </button>
        </div>

        <div class="llr-filter-panel">
            <div class="llr-filter-row">
                <div class="llr-filter-group llr-building-group" id="llr-building-group" style="display:none;">
                    <label class="llr-label">Tòa:</label>
                    <div class="llr-btn-group" id="llr-building-selector"></div>
                </div>

                <div class="llr-filter-group llr-tier-group">
                    <label class="llr-label">Chọn tầng:</label>
                    <div class="llr-btn-group" id="llr-tier-selector">
                        <button type="button" class="llr-btn-pill active" data-tier="tang_03_07">Tầng 03–07 (Quỹ Lalakey)</button>
                        <button type="button" class="llr-btn-pill" data-tier="tang_08_20">Tầng 08–20 (Quỹ Thường)</button>
                    </div>
                </div>

                <div class="llr-filter-group">
                    <label class="llr-label" for="llr-filter-type">Loại căn:</label>
                    <select id="llr-filter-type" class="llr-select">
                        <option value="all">Tất cả loại căn</option>
                        <option value="Studio">Studio (36.37m²)</option>
                        <option value="1PN">1 Phòng ngủ (43.8m²)</option>
                        <option value="2PN">2 Phòng ngủ (68.9m² - 79.8m²)</option>
                        <option value="3PN">3 Phòng ngủ (96.8m² - 99.8m²)</option>
                    </select>
                </div>

                <div class="llr-filter-group">
                    <label class="llr-label" for="llr-filter-direction">Hướng ban công:</label>
                    <select id="llr-filter-direction" class="llr-select">
                        <option value="all">Mọi hướng ban công</option>
                        <option value="Đông">Đông</option>
                        <option value="Tây">Tây</option>
                        <option value="Nam">Nam</option>
                        <option value="Bắc">Bắc</option>
                        <option value="Đông Bắc">Đông Bắc</option>
                        <option value="Đông Nam">Đông Nam (Mát mẻ)</option>
                        <option value="Tây Bắc">Tây Bắc (View nội khu)</option>
                        <option value="Tây Nam">Tây Nam</option>
                    </select>
                </div>

                <div class="llr-filter-group">
                    <label class="llr-label" for="llr-filter-price">Mức ngân sách:</label>
                    <select id="llr-filter-price" class="llr-select">
                        <option value="all">Mọi ngân sách</option>
                        <option value="under_3">Dưới 3 tỷ</option>
                        <option value="3_5">Từ 3 – 5 tỷ</option>
                        <option value="5_7">Từ 5 – 7 tỷ</option>
                        <option value="above_7">Trên 7 tỷ</option>
                    </select>
                </div>

                <div class="llr-filter-group llr-checkbox-group">
                    <label class="llr-checkbox-label">
                        <input type="checkbox" id="llr-filter-corner">
                        <span>Chỉ căn góc (2 mặt thoáng)</span>
                    </label>
                </div>

                <div class="llr-filter-group llr-search-group">
                    <input type="text" id="llr-filter-search" class="llr-input-search" placeholder="Tìm mã căn...">
                </div>

                <div class="llr-filter-group llr-reset-group">
                    <button type="button" id="llr-btn-reset" class="llr-btn-reset" title="Đặt lại bộ lọc">
                        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
                        <span>Đặt lại</span>
                    </button>
                </div>
            </div>

            <div class="llr-filter-summary">
                <span id="llr-match-count">Hiển thị căn hộ phù hợp</span>
                <div class="llr-legend">
                    <span class="llr-legend-item"><span class="llr-dot" style="background:#ffb300;"></span> Studio</span>
                    <span class="llr-legend-item"><span class="llr-dot" style="background:#ff6f00;"></span> 1 Phòng ngủ</span>
                    <span class="llr-legend-item"><span class="llr-dot" style="background:#2e7d32;"></span> 2 Phòng ngủ</span>
                    <span class="llr-legend-item"><span class="llr-dot" style="background:#d84315;"></span> 3 Phòng ngủ (Góc)</span>
                </div>
            </div>
        </div>

        <div class="llr-workspace">
            <div id="llr-tab-content-mat-bang" class="llr-tab-pane active">
                <div class="llr-main-grid">
                    <div class="llr-map-col">
                        <div class="llr-map-toolbar">
                            <span class="llr-tier-badge" id="llr-current-tier-badge">Tầng 03–07: Quỹ Lalakey</span>
                            <div class="llr-zoom-controls">
                                <button type="button" id="llr-zoom-in" title="Phóng to">+</button>
                                <button type="button" id="llr-zoom-out" title="Thu nhỏ">−</button>
                                <button type="button" id="llr-zoom-reset" title="Mặc định">100%</button>
                            </div>
                        </div>

                        <div class="llr-map-viewport" id="llr-map-viewport">
                            <div class="llr-map-canvas" id="llr-map-canvas">
                                <img id="llr-floorplan-img" src="<?php echo esc_attr( $img_floor ); ?>" fetchpriority="high" decoding="async" width="1024" height="728" alt="Mặt bằng tầng điển hình tòa LALA 1" />
                                <svg class="llr-svg-overlay" id="llr-svg-root" viewBox="0 0 1024 728" preserveAspectRatio="none"></svg>
                            </div>
                        </div>
                        <div class="llr-map-hint">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
                            <span>Bấm vào căn hộ hoặc ô giá trên mặt bằng để xem thông số và lập phiếu tính giá chi tiết.</span>
                        </div>
                    </div>

                    <div class="llr-details-col">
                        <div class="llr-unit-card" id="llr-unit-card">
                            <div class="llr-card-header">
                                <div class="llr-card-title-group">
                                    <span class="llr-card-pretitle">TÒA LALA 1 • LALALAY RESIDENCES</span>
                                    <h3 class="llr-card-title" id="llr-card-unit-name">Căn Hộ</h3>
                                </div>
                                <div class="llr-card-tags" id="llr-card-tags">
                                    <span class="llr-tag llr-tag-type" id="llr-card-type-tag">Căn Hộ</span>
                                    <span class="llr-tag llr-tag-corner" id="llr-card-corner-tag" style="display:none;">Căn Góc</span>
                                </div>
                            </div>

                            <div class="llr-card-price-box">
                                <div class="llr-price-label">Giá bán dự kiến (gồm VAT & KPBT):</div>
                                <div class="llr-price-val" id="llr-card-main-price">--</div>
                                <div class="llr-price-note" id="llr-card-price-note">Áp dụng theo phương án Thanh toán sớm</div>
                            </div>

                            <div class="llr-card-payment-breakdown">
                                <div class="llr-payment-title">Bảng giá theo từng phương án thanh toán:</div>
                                <div class="llr-payment-table" id="llr-card-payment-list"></div>
                            </div>

                            <div class="llr-card-unit-img-wrap" id="llr-card-unit-img-wrap" style="display:none;" title="Bấm để phóng to ảnh căn hộ">
                                <img id="llr-card-unit-img" src="" loading="lazy" decoding="async" alt="Mặt bằng chi tiết căn hộ" />
                                <span class="llr-img-zoom-hint">🔍 Bấm vào ảnh để phóng to chi tiết căn hộ</span>
                            </div>

                            <div class="llr-card-specs">
                                <div class="llr-spec-row">
                                    <span class="llr-spec-label">📐 Diện tích thông thủy:</span>
                                    <span class="llr-spec-val" id="llr-card-area-thuy">--</span>
                                </div>
                                <div class="llr-spec-row">
                                    <span class="llr-spec-label">📏 Diện tích tim tường:</span>
                                    <span class="llr-spec-val" id="llr-card-area-tim">--</span>
                                </div>
                                <div class="llr-spec-row">
                                    <span class="llr-spec-label">🧭 Hướng ban công:</span>
                                    <span class="llr-spec-val" id="llr-card-balcony">--</span>
                                </div>
                                <div class="llr-spec-row">
                                    <span class="llr-spec-label">🚪 Hướng cửa chính:</span>
                                    <span class="llr-spec-val" id="llr-card-door">--</span>
                                </div>
                                <div class="llr-spec-row">
                                    <span class="llr-spec-label">🏞️ Tầm view căn hộ:</span>
                                    <span class="llr-spec-val" id="llr-card-view">--</span>
                                </div>
                                <div class="llr-spec-row">
                                    <span class="llr-spec-label">🔑 Tiêu chuẩn bàn giao:</span>
                                    <span class="llr-spec-val">Full nội thất cao cấp liền tường</span>
                                </div>
                            </div>

                            <div class="llr-card-actions">
                                <button type="button" class="llr-btn-cta" id="llr-btn-quote-unit">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"/><polyline points="14 2 14 8 20 8"/><line x1="16" y1="13" x2="8" y2="13"/><line x1="16" y1="17" x2="8" y2="17"/></svg>
                                    <span>LẬP PHIẾU TÍNH GIÁ CĂN NÀY</span>
                                </button>
                                <a href="tel:0936233666" class="llr-btn-call">
                                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z"/></svg>
                                    <span>HOTLINE: 0936 233 666</span>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="llr-tab-content-sa-ban" class="llr-tab-pane">
                <div class="llr-saban-wrapper">
                    <div class="llr-saban-intro">
                        <h3>Sa Bàn Toàn Cảnh Tòa LALA 1 – Lalalay Residences</h3>
                        <p>Tòa LALA 1 là tòa căn hộ được mở bán đầu tiên với vị trí tiếp giáp trực tiếp trục Đại lộ Thăng Long, sở hữu mật độ vàng chỉ 14 căn/sàn cùng 4 thang máy tốc độ cao.</p>
                    </div>
                    <div class="llr-saban-layout">
                        <div class="llr-saban-image-box">
                            <img src="<?php echo esc_attr( $img_saban ); ?>" loading="lazy" decoding="async" width="1024" height="728" alt="Sa bàn phối cảnh tòa LALA 1" />
                            <div class="llr-saban-badge-lala1"><span class="llr-pulse"></span><strong>TÒA LALA 1 (ĐANG MỞ BÁN ĐỢT 1)</strong></div>
                        </div>
                        <div class="llr-saban-tiers">
                            <div class="llr-tier-card" data-select-tier="tang_08_20">
                                <div class="llr-tc-badge">TẦNG 08 – 20</div>
                                <h4>Quỹ Căn Hộ Tiêu Chuẩn</h4>
                                <p>182 căn hộ cao cấp với tầm view thoáng đãng không bị che chắn. Hỗ trợ vay ngân hàng 70% ân hạn nợ gốc & lãi suất 0%.</p>
                                <button type="button" class="llr-tc-btn">Xem Mặt Bằng Tầng 08–20 &rarr;</button>
                            </div>
                            <div class="llr-tier-card featured" data-select-tier="tang_03_07">
                                <div class="llr-tc-badge gold">TẦNG 03 – 07 (HOT)</div>
                                <h4>Quỹ Đặc Quyền Lalakey</h4>
                                <p>70 căn hộ độc bản sở hữu chính sách thanh toán siêu giãn chưa từng có, chiết khấu thanh toán sớm lên đến mức tối đa.</p>
                                <button type="button" class="llr-tc-btn">Xem Mặt Bằng Quỹ Lalakey &rarr;</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div id="llr-tab-content-bang-can" class="llr-tab-pane">
                <div class="llr-grid-header">
                    <h3>Danh Sách Toàn Bộ Căn Hộ Tòa LALA 1</h3>
                    <p>Bấm vào căn hộ bất kỳ để mở chi tiết thông số, hướng ban công và lập phiếu tính giá.</p>
                </div>
                <div class="llr-units-grid" id="llr-units-grid"></div>
            </div>

            <div id="llr-tab-content-vi-tri-3d" class="llr-tab-pane">
                <div class="llr-map-3d-wrapper">
                    <div class="llr-map-3d-content">
                        <div class="llr-map-visual">
                            <img src="<?php echo esc_attr( $img_phoicanh ); ?>" loading="lazy" decoding="async" width="1024" height="728" alt="Vị trí tổng thể kết nối Lalalay Residences" />
                            <div class="llr-map-loc-pin"><span>Chung cư Lalalay Residences</span></div>
                        </div>
                        <div class="llr-conn-list">
                            <h4>Tâm Điểm Kết Nối Phía Tây Hà Nội</h4>
                            <div class="llr-conn-item"><div class="llr-conn-icon">🚇</div><div class="llr-conn-info"><strong>Tuyến Metro số 5</strong><span>Cách ga An Khánh chỉ 700m (3 phút di chuyển)</span></div></div>
                            <div class="llr-conn-item"><div class="llr-conn-icon">🚗</div><div class="llr-conn-info"><strong>Đường Vành đai 3.5 & Cầu Thượng Cát</strong><span>Cách 500m (2 phút kết nối Hà Đông - Bắc Từ Liêm)</span></div></div>
                            <div class="llr-conn-item"><div class="llr-conn-icon">🏢</div><div class="llr-conn-info"><strong>Trung tâm Hội nghị Quốc gia & Keangnam</strong><span>10 phút di chuyển thẳng Đại lộ Thăng Long</span></div></div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="llr-mobile-sticky-bar" id="llr-mobile-sticky-bar">
            <div class="llr-msb-info"><strong id="llr-msb-unit-title">Căn Hộ</strong><span id="llr-msb-unit-price">--</span></div>
            <button type="button" class="llr-msb-btn" id="llr-msb-btn-calc">LẬP PHIẾU TÍNH GIÁ</button>
        </div>

        <div id="llr-form-section" class="llr-form-section">
            <div class="llr-form-inner">
                <div class="llr-form-heading">
                    <span class="llr-form-subtitle">PHIẾU TÍNH GIÁ & ĐĂNG KÝ BẢNG HÀNG TRỰC TIẾP CHỦ ĐẦU TƯ</span>
                    <h2>Lập Phiếu Tính Giá Căn Hộ <span id="llr-selected-unit-display">LALA1</span></h2>
                    <p>Hệ thống sẽ tự động tổng hợp bảng dòng tiền chi tiết, chính sách chiết khấu và tiến độ đóng tiền cho căn hộ bạn đã chọn.</p>
                </div>
                <div class="llr-form-box">
                    [contact-form-7 id=\"10\" title=\"Đăng ký nhận bảng giá\"]
                </div>
            </div>
        </div>
        <div class="llr-lightbox-overlay" id="llr-unit-lightbox">
            <img id="llr-unit-lightbox-img" src="" alt="Phóng to căn hộ" />
        </div>
    </div>
    <?php
    return ob_get_clean();
}

/**
 * GIAO DIỆN TRANG QUẢN TRỊ TRONG WORDPRESS ADMIN (wp-admin)
 */

function lalalay_render_floorplan_admin_page() {
    $config = lalalay_get_floorplan_data();
    $config_json = wp_json_encode( $config, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES );
    $preview_url = get_permalink( LLR_DISPLAY_PAGE_ID );
    ?>
    <div class="wrap llr-admin-wrap">
        <div class="llr-adm-header">
            <div class="llr-adm-title-box">
                <h1>🏛️ Quản Trị Mặt Bằng, Tòa Nhà & Từng Căn Hộ</h1>
                <p>Chỉnh sửa trực quan: <strong>Chọn Tòa &rarr; Chọn từng Tầng (hoặc tích nhiều tầng chung mặt bằng) &rarr; Tải Ảnh &rarr; Vẽ từng Căn Hộ &rarr; Đánh dấu Xong & Lưu</strong>.</p>
            </div>
            <div class="llr-adm-actions">
                <span id="llr-adm-top-progress" style="background:rgba(255,255,255,0.12); color:#fde68a; padding:6px 12px; border-radius:6px; font-size:12.5px; font-weight:700;">Tiến độ: 0/0 căn xong</span>
                <a href="<?php echo esc_url( $preview_url ); ?>" target="_blank" class="button button-secondary llr-btn-view">
                    <span class="dashicons dashicons-external" style="margin-top:4px;"></span> Xem Trang Hiển Thị
                </a>
                <button type="button" id="llr-admin-save-btn" class="button button-primary button-hero llr-btn-save">
                    <span class="dashicons dashicons-saved" style="margin-top:4px;"></span> LƯU & XUẤT BẢN WEBSITE
                </button>
            </div>
        </div>

        <div id="llr-adm-toast" class="llr-adm-toast" style="display:none;"></div>

        <div class="llr-adm-main-layout">
            <!-- Left Column: Visual Canvas Drawer -->
            <div class="llr-adm-canvas-col">
                <div class="llr-adm-card">
                    <div class="llr-adm-card-header" style="flex-wrap:wrap; gap:10px;">
                        <div class="llr-adm-tool-selector" style="display:flex; gap:8px; align-items:center; flex-wrap:wrap;">
                            <span id="llr-adm-canvas-badge" style="background:#080e18; color:#c59b27; padding:5px 12px; border-radius:6px; font-weight:800; font-size:12px;">Tòa LALA 1</span>
                            <span id="llr-adm-canvas-floor-label" style="background:#fef3c7; color:#92400e; padding:5px 12px; border-radius:6px; font-weight:800; font-size:12.5px; border:1px solid #fcd34d;">📍 Đang xem: Tầng 03</span>
                        </div>
                        <div class="llr-adm-canvas-tools" style="flex-wrap:wrap;">
                            <button type="button" id="llr-tool-select" class="button button-secondary active" title="Chế độ chọn căn và kéo chỉnh đỉnh">🖐️ Kéo chỉnh điểm</button>
                            <button type="button" id="llr-tool-draw" class="button button-secondary" title="Bấm các điểm để vẽ vùng căn mới">✏️ Vẽ vùng mới</button>
                            <button type="button" id="llr-tool-clear-poly" class="button button-secondary" title="Xóa vùng khoanh của căn đang chọn">🧹 Xóa vùng căn này</button>
                            <button type="button" id="llr-tool-clear-all" class="button button-secondary" style="color:#dc2626;" title="Xóa toàn bộ khoanh vùng hiện có">🗑️ Xóa hết vùng vẽ</button>
                        </div>
                    </div>

                    <!-- Enhanced Drawing Toolbar -->
                    <div id="llr-adm-draw-toolbar" class="llr-adm-draw-toolbar" style="display:none;">
                        <div class="llr-draw-tb-row">
                            <div class="llr-draw-group">
                                <span class="llr-draw-lbl">🎨 <strong>Màu sắc:</strong></span>
                                <div class="llr-color-palette" id="llr-draw-palette">
                                    <button type="button" class="llr-color-swatch active" data-color="#ef4444" style="background:#ef4444;" title="Đỏ Cam"></button>
                                    <button type="button" class="llr-color-swatch" data-color="#c59b27" style="background:#c59b27;" title="Vàng Gold"></button>
                                    <button type="button" class="llr-color-swatch" data-color="#10b981" style="background:#10b981;" title="Xanh Ngọc"></button>
                                    <button type="button" class="llr-color-swatch" data-color="#0284c7" style="background:#0284c7;" title="Xanh Dương"></button>
                                    <button type="button" class="llr-color-swatch" data-color="#8b5cf6" style="background:#8b5cf6;" title="Tím Hoàng Gia"></button>
                                    <button type="button" class="llr-color-swatch" data-color="#f97316" style="background:#f97316;" title="Cam Hổ Phách"></button>
                                    <button type="button" class="llr-color-swatch" data-color="#ec4899" style="background:#ec4899;" title="Hồng Quyến Rũ"></button>
                                    <button type="button" class="llr-color-swatch" data-color="#0f172a" style="background:#0f172a;" title="Đen Chì"></button>
                                    <input type="color" id="llr-draw-custom-color" value="#ef4444" title="Tự chọn mã màu bất kỳ" class="llr-color-picker-input" />
                                </div>
                            </div>

                            <div class="llr-draw-group">
                                <span class="llr-draw-lbl">📏 <strong>Độ dày nét:</strong> <span id="llr-stroke-val" class="llr-val-badge">3px</span></span>
                                <input type="range" id="llr-draw-stroke" min="1" max="10" value="3" class="llr-slider" />
                            </div>

                            <div class="llr-draw-group">
                                <span class="llr-draw-lbl">🌫️ <strong>Đậm viền:</strong> <span id="llr-stroke-op-val" class="llr-val-badge">100%</span></span>
                                <input type="range" id="llr-draw-stroke-op" min="20" max="100" value="100" step="5" class="llr-slider" />
                            </div>

                            <div class="llr-draw-group">
                                <span class="llr-draw-lbl">🎨 <strong>Đậm màu nền:</strong> <span id="llr-fill-op-val" class="llr-val-badge">25%</span></span>
                                <input type="range" id="llr-draw-fill-op" min="0" max="80" value="25" step="5" class="llr-slider" />
                            </div>
                        </div>

                        <div class="llr-draw-tb-actions">
                            <div class="llr-draw-instructions">
                                💡 <strong>Thao tác vẽ:</strong> Bấm chuột đặt điểm 1 &rarr; Rê chuột có <strong>đầu kéo đường thẳng theo con trỏ</strong> &rarr; Bấm tiếp các đỉnh &rarr; Rê lại <strong>điểm đầu (chấm xanh)</strong> hoặc bấm đúp để đóng vùng!
                            </div>
                            <div class="llr-draw-btns">
                                <button type="button" id="llr-tool-undo" class="button button-secondary" disabled>↩️ Lùi 1 điểm</button>
                                <button type="button" id="llr-tool-cancel" class="button button-secondary">❌ Hủy vẽ</button>
                                <button type="button" id="llr-tool-finish" class="button button-primary" style="background:#16a34a!important; border-color:#16a34a!important; font-weight:700;">✅ Hoàn tất đóng vùng</button>
                            </div>
                        </div>
                    </div>

                    <div class="llr-adm-map-container" id="llr-adm-map-box">
                        <div class="llr-adm-map-stage" id="llr-adm-map-stage">
                            <img id="llr-adm-floor-img" src="" alt="Mặt bằng admin" />
                            <svg id="llr-adm-svg" viewBox="0 0 1024 728" preserveAspectRatio="none">
                                <g id="llr-adm-polys-layer"></g>
                                <g id="llr-adm-badges-layer"></g>
                                <g id="llr-adm-handles-layer"></g>
                                <g id="llr-adm-draw-layer" style="pointer-events:none;">
                                    <polygon id="llr-adm-draw-preview-poly" points="" style="display:none;"></polygon>
                                    <polyline id="llr-adm-active-draw" points="" style="fill:none; stroke-linecap:round; stroke-linejoin:round;"></polyline>
                                    <line id="llr-adm-rubber-line" x1="0" y1="0" x2="0" y2="0" style="display:none; stroke-linecap:round; stroke-dasharray:5,4;"></line>
                                    <g id="llr-adm-draw-dots"></g>
                                    <circle id="llr-adm-snap-indicator" cx="0" cy="0" r="14" style="display:none; fill:rgba(34,197,94,0.3); stroke:#16a34a; stroke-width:2.5; stroke-dasharray:4,3;"></circle>
                                </g>
                            </svg>
                        </div>
                    </div>

                    <div class="llr-adm-coords-info">
                        <span id="llr-adm-mouse-coords">Tọa độ chuột: (0, 0)</span>
                        <span id="llr-adm-active-unit-coords">Vùng đang chọn: Chưa khoanh vùng</span>
                    </div>
                </div>
            </div>

            <!-- Right Column: Single Building/Floor Picker + Unit Info & Save -->
            <div class="llr-adm-form-col">
                <!-- Card 1: KHU VỰC DUY NHẤT Chọn Tòa, Chọn Tầng & Tích Chọn Nhiều Tầng Chung Mặt Bằng -->
                <div class="llr-adm-card" style="margin-bottom: 16px;">
                    <div class="llr-adm-card-header" style="margin-bottom:12px; padding-bottom:10px;">
                        <h2>🏢 Chọn Tòa, Tầng & Ảnh Mặt Bằng</h2>
                    </div>

                    <div class="llr-form-row col-2">
                        <div class="llr-field">
                            <label>1. Chọn Tòa nhà:</label>
                            <div style="display:flex; gap:6px;">
                                <select id="adm-f-building" style="flex:1; font-weight:700;"></select>
                                <button type="button" id="llr-adm-btn-add-building" class="button button-secondary" title="Thêm Tòa nhà mới">➕ Tòa</button>
                            </div>
                        </div>
                        <div class="llr-field">
                            <label>2. Chọn từng Tầng:</label>
                            <div style="display:flex; gap:6px;">
                                <select id="adm-f-floor" style="flex:1; font-weight:700;"></select>
                                <button type="button" id="llr-adm-btn-add-floor" class="button button-secondary" title="Thêm Tầng mới">➕ Tầng</button>
                                <button type="button" id="llr-adm-btn-del-floor" class="button button-link-delete" style="color:#dc2626;" title="Xóa tầng này">🗑️</button>
                            </div>
                        </div>
                    </div>

                    <!-- Vùng tải ảnh mặt bằng + tích chọn nhiều tầng chung mặt bằng -->
                    <div class="llr-upload-box">
                        <div class="llr-upload-header">
                            <strong>🖼️ Ảnh Mặt Bằng (<span id="adm-lbl-floor-img-title">Tầng 03</span>)</strong>
                            <button type="button" id="llr-adm-btn-upload-floor" class="button button-primary" style="background:#080e18!important; border-color:#080e18!important;">📤 Tải / Chọn Ảnh Mặt Bằng</button>
                        </div>
                        <div class="llr-upload-preview-row">
                            <div class="llr-thumb-wrap">
                                <img id="adm-f-floor-thumb" src="" alt="Preview mặt bằng" />
                            </div>
                            <div style="flex:1;">
                                <label style="font-size:11px; color:#64748b; font-weight:700;">Link ảnh tĩnh (WebP/JPG/PNG):</label>
                                <input type="text" id="adm-f-floor-image" placeholder="https://.../mat-bang.webp" style="width:100%; font-size:12px; margin-top:3px;" />
                                <div style="font-size:11px; color:#64748b; margin-top:4px;">💡 Tải qua thư viện WordPress sẽ lưu thành file tĩnh nhẹ, không làm nặng web.</div>
                            </div>
                        </div>

                        <!-- Tích chọn nhiều tầng nếu chung mặt bằng (DUY NHẤT 1 chỗ) -->
                        <div class="llr-multi-floor-box" style="margin-top:12px; padding-top:10px; border-top:1px dashed #cbd5e1;">
                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; margin-bottom:8px;">
                                <strong style="font-size:12px; color:#0f172a;">☑️ Tích chọn nhiều tầng nếu dùng chung mặt bằng này:</strong>
                                <span id="adm-shared-floor-badge" class="llr-dir-preview">1 tầng</span>
                            </div>
                            <div class="llr-quick-floor-btns" style="display:flex; gap:6px; flex-wrap:wrap; margin-bottom:8px;">
                                <button type="button" id="llr-btn-sf-all" class="button button-small">Chọn tất cả</button>
                                <button type="button" id="llr-btn-sf-none" class="button button-small">Chỉ tầng đang xem</button>
                                <button type="button" id="llr-btn-sf-apply" class="button button-small button-primary" style="background:#c59b27!important; border-color:#c59b27!important;">✅ Áp dụng ảnh cho các tầng đã tích</button>
                            </div>
                            <div class="llr-floors-check-grid" id="adm-shared-floors-checks"></div>
                        </div>

                        <details style="margin-top:8px;">
                            <summary style="font-size:12px; font-weight:700; color:#475569; cursor:pointer;">⚙️ Tải ảnh Sa bàn & Phối cảnh 3D (Tùy chọn)</summary>
                            <div class="llr-form-row col-2" style="margin-top:8px; margin-bottom:0;">
                                <div class="llr-field">
                                    <label>Ảnh Sa bàn:</label>
                                    <div style="display:flex; gap:4px;">
                                        <input type="text" id="adm-f-saban-image" style="font-size:11px;" />
                                        <button type="button" id="llr-adm-btn-upload-saban" class="button button-secondary">📤</button>
                                    </div>
                                </div>
                                <div class="llr-field">
                                    <label>Ảnh Vị trí 3D:</label>
                                    <div style="display:flex; gap:4px;">
                                        <input type="text" id="adm-f-phoicanh-image" style="font-size:11px;" />
                                        <button type="button" id="llr-adm-btn-upload-phoicanh" class="button button-secondary">📤</button>
                                    </div>
                                </div>
                            </div>
                        </details>
                    </div>
                </div>

                <!-- Card 2: Chọn Căn Hộ, Ảnh Căn Hộ, Thông Tin & Nút Lưu Hoàn Thành -->
                <div class="llr-adm-card">
                    <div class="llr-adm-card-header" style="flex-wrap:wrap; gap:8px;">
                        <div style="display:flex; align-items:center; gap:8px;">
                            <h2>📝 Chọn & Sửa Từng Căn Hộ</h2>
                            <span id="adm-unit-status-badge" class="llr-status-pill pending">⏳ Chưa hoàn thành</span>
                        </div>
                        <button type="button" id="llr-adm-btn-add-unit" class="button button-secondary">➕ Thêm Căn Mới</button>
                    </div>

                    <div class="llr-adm-unit-picker-row">
                        <label><strong>3. Chọn căn:</strong></label>
                        <select id="llr-adm-unit-select" class="llr-adm-select-unit"></select>
                        <button type="button" id="llr-adm-btn-del-unit" class="button button-link-delete" style="color:#dc2626;">Xóa căn</button>
                    </div>

                    <!-- Thanh chip chọn nhanh & theo dõi căn nào đã làm xong -->
                    <div class="llr-unit-chips-box">
                        <div class="llr-unit-chips-legend">
                            <span>Chọn nhanh căn:</span>
                            <span><i class="dot done"></i> Đã làm xong</span>
                            <span><i class="dot drawn"></i> Đã vẽ vùng</span>
                            <span><i class="dot todo"></i> Chưa làm</span>
                        </div>
                        <div class="llr-unit-chips-grid" id="llr-adm-unit-chips"></div>
                    </div>

                    <div class="llr-adm-unit-form" id="llr-adm-unit-form">
                        <!-- Vùng tải ảnh riêng của từng căn hộ -->
                        <div class="llr-upload-box unit-img-box" style="margin-bottom:14px;">
                            <div class="llr-upload-header">
                                <strong>🏠 Ảnh Mặt Bằng / Thiết Kế Căn Hộ (<span id="adm-lbl-unit-img-code">--</span>)</strong>
                                <div style="display:flex; gap:6px;">
                                    <button type="button" id="llr-adm-btn-upload-unit" class="button button-secondary">📷 Tải Ảnh Căn Hộ</button>
                                    <button type="button" id="llr-adm-btn-clear-unit-img" class="button button-link-delete" style="display:none;">Xóa ảnh</button>
                                </div>
                            </div>
                            <div class="llr-upload-preview-row">
                                <div class="llr-thumb-wrap unit-thumb">
                                    <img id="adm-f-unit-thumb" src="" alt="Chưa có ảnh căn hộ" style="display:none;" />
                                    <span id="adm-f-unit-thumb-empty" style="font-size:11px; color:#94a3b8; text-align:center; padding:6px;">Chưa có ảnh<br/>căn hộ</span>
                                </div>
                                <div style="flex:1;">
                                    <label style="font-size:11px; color:#64748b; font-weight:700;">Link ảnh căn hộ (tự điền khi tải ảnh):</label>
                                    <input type="text" id="adm-f-unit-image" placeholder="Chưa gắn ảnh riêng cho căn này..." style="width:100%; font-size:12px; margin-top:3px;" />
                                    <div style="margin-top:6px;">
                                        <label class="llr-inline-check-label" style="font-size:11.5px; color:#334155;">
                                            <input type="checkbox" id="adm-f-limit-shared-floors" />
                                            <span>Chỉ hiển thị căn này ở nhóm tầng chung đã tích ở trên (mặc định: cả tòa)</span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="llr-form-row col-2">
                            <div class="llr-field">
                                <label>Mã căn (VD: LALA1-01):</label>
                                <input type="text" id="adm-f-code" />
                            </div>
                            <div class="llr-field">
                                <label>Loại căn:</label>
                                <select id="adm-f-type">
                                    <option value="Studio">Studio</option>
                                    <option value="1PN">1 Phòng ngủ</option>
                                    <option value="2PN">2 Phòng ngủ</option>
                                    <option value="3PN">3 Phòng ngủ</option>
                                    <option value="Duplex">Duplex</option>
                                    <option value="Penthouse">Penthouse</option>
                                </select>
                            </div>
                        </div>

                        <div class="llr-form-row col-2">
                            <div class="llr-field">
                                <label>Tên nhãn hiển thị:</label>
                                <input type="text" id="adm-f-typeLabel" placeholder="VD: 2 Phòng Ngủ" />
                            </div>
                            <div class="llr-field" style="display:flex; align-items:center; padding-top:22px;">
                                <label class="llr-inline-check-label">
                                    <input type="checkbox" id="adm-f-isCorner" />
                                    <span><strong>Căn góc (2 mặt thoáng)</strong></span>
                                </label>
                            </div>
                        </div>

                        <div class="llr-form-row col-2">
                            <div class="llr-field">
                                <label>Diện tích thông thủy (m²):</label>
                                <input type="number" step="0.01" id="adm-f-areaThuy" />
                            </div>
                            <div class="llr-field">
                                <label>Diện tích tim tường (m²):</label>
                                <input type="number" step="0.01" id="adm-f-areaTim" />
                            </div>
                        </div>

                        <!-- Hướng ban công: 8 hướng tích chọn nhiều -->
                        <div class="llr-dir-fieldset">
                            <div class="llr-dir-header">
                                <label>🧭 <strong>Hướng ban công (chọn nhiều hướng):</strong></label>
                                <span id="adm-f-balcony-preview" class="llr-dir-preview">--</span>
                            </div>
                            <div class="llr-dir-grid" id="adm-balcony-checks">
                                <label class="llr-dir-chip"><input type="checkbox" value="Đông" /> <span>Đông</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Tây" /> <span>Tây</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Nam" /> <span>Nam</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Bắc" /> <span>Bắc</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Đông Bắc" /> <span>Đông Bắc</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Đông Nam" /> <span>Đông Nam</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Tây Bắc" /> <span>Tây Bắc</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Tây Nam" /> <span>Tây Nam</span></label>
                            </div>
                        </div>

                        <!-- Hướng cửa chính: 8 hướng tích chọn nhiều -->
                        <div class="llr-dir-fieldset">
                            <div class="llr-dir-header">
                                <label>🚪 <strong>Hướng cửa chính (chọn nhiều hướng):</strong></label>
                                <span id="adm-f-door-preview" class="llr-dir-preview">--</span>
                            </div>
                            <div class="llr-dir-grid" id="adm-door-checks">
                                <label class="llr-dir-chip"><input type="checkbox" value="Đông" /> <span>Đông</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Tây" /> <span>Tây</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Nam" /> <span>Nam</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Bắc" /> <span>Bắc</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Đông Bắc" /> <span>Đông Bắc</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Đông Nam" /> <span>Đông Nam</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Tây Bắc" /> <span>Tây Bắc</span></label>
                                <label class="llr-dir-chip"><input type="checkbox" value="Tây Nam" /> <span>Tây Nam</span></label>
                            </div>
                        </div>

                        <div class="llr-form-row">
                            <div class="llr-field">
                                <label>Mô tả tầm view:</label>
                                <textarea id="adm-f-view" rows="2" placeholder="VD: View công viên nội khu & hồ cảnh quan"></textarea>
                            </div>
                        </div>

                        <!-- Cài đặt Màu sắc & Nét vẽ cho từng căn hộ -->
                        <div class="llr-form-row col-3" style="background:#f8fafc; padding:12px; border-radius:8px; border:1px solid #e2e8f0; margin-bottom:14px;">
                            <div class="llr-field">
                                <label>🎨 Màu sắc vùng căn:</label>
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <input type="color" id="adm-f-color" value="#c59b27" style="width:36px; height:32px; padding:0; border:1px solid #cbd5e1; border-radius:4px; cursor:pointer;" />
                                    <input type="text" id="adm-f-color-hex" value="#c59b27" style="width:75px; font-size:12px; font-weight:700; text-align:center;" />
                                </div>
                            </div>
                            <div class="llr-field">
                                <label>Độ dày nét: <span id="adm-f-stroke-val">2px</span></label>
                                <input type="range" id="adm-f-stroke" min="1" max="8" value="2" />
                            </div>
                            <div class="llr-field">
                                <label>Đậm màu nền: <span id="adm-f-fill-op-val">20%</span></label>
                                <input type="range" id="adm-f-fill-op" min="0" max="80" value="20" step="5" />
                            </div>
                        </div>

                        <!-- Bảng Giá Theo Tầng Đang Chọn -->
                        <div class="llr-price-fieldset">
                            <div style="display:flex; justify-content:space-between; align-items:center; flex-wrap:wrap; gap:6px; margin-bottom:10px;">
                                <h4 style="margin:0;">💰 Bảng Giá (<span id="adm-price-floor-title">Tầng 03</span>)</h4>
                                <button type="button" id="llr-adm-btn-copy-price-floors" class="button button-small">📋 Áp dụng giá này cho các tầng chung mặt bằng</button>
                            </div>
                            <div class="llr-form-row col-3">
                                <div class="llr-field">
                                    <label>Giá TT Sớm:</label>
                                    <input type="text" id="adm-f-p-som" placeholder="VD: 4.04 – 4.43 tỷ" />
                                </div>
                                <div class="llr-field">
                                    <label>Giá Tiến độ / Siêu giãn:</label>
                                    <input type="text" id="adm-f-p-td" placeholder="VD: 4.15 – 4.55 tỷ" />
                                </div>
                                <div class="llr-field">
                                    <label>Giá Vay 70% HTLS:</label>
                                    <input type="text" id="adm-f-p-vay" placeholder="VD: 4.72 – 5.15 tỷ" />
                                </div>
                            </div>
                        </div>

                        <!-- Thanh Hành Động Lưu Căn & Đánh Dấu Hoàn Thành ở cuối Form -->
                        <div class="llr-unit-save-bar">
                            <button type="button" id="llr-adm-btn-complete-save" class="button button-hero llr-btn-complete">
                                ✅ ĐÁNH DẤU ĐÃ LÀM XONG & LƯU NGAY
                            </button>
                            <button type="button" id="llr-adm-btn-toggle-done" class="button button-secondary llr-btn-toggle-done" title="Bật/tắt trạng thái hoàn thành của căn này">
                                ⏳ Bỏ đánh dấu xong
                            </button>
                            <button type="button" id="llr-adm-btn-save-bottom" class="button button-primary button-hero llr-btn-save" style="width:100%; margin-top:8px;">
                                💾 LƯU TOÀN BỘ & XUẤT BẢN WEBSITE
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
    .llr-admin-wrap { max-width: 1520px; margin: 16px auto; font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif; }
    .llr-adm-header { position: sticky; top: 32px; z-index: 9990; display: flex; justify-content: space-between; align-items: center; background: #080e18; color: #fff; padding: 14px 22px; border-radius: 12px; margin-bottom: 18px; border-bottom: 3px solid #c59b27; box-shadow: 0 8px 24px rgba(0,0,0,0.22); }
    @media (max-width: 782px) { .llr-adm-header { position: static; flex-direction: column; align-items: flex-start; gap: 12px; } }
    .llr-adm-title-box h1 { color: #fff; font-size: 20px; font-weight: 800; margin: 0 0 4px; }
    .llr-adm-title-box p { color: #94a3b8; margin: 0; font-size: 12.5px; max-width: 780px; }
    .llr-adm-actions { display: flex; gap: 10px; align-items: center; flex-wrap: wrap; }
    .llr-btn-save { background: linear-gradient(135deg, #c59b27, #dfa21a) !important; border-color: #c59b27 !important; color: #fff !important; font-weight: 800 !important; font-size: 13.5px !important; text-align: center !important; }
    .llr-btn-save:hover { background: #b48a1d !important; }
    .llr-btn-view { color: #0f172a !important; font-weight: 700 !important; }
    .llr-adm-main-layout { display: grid; grid-template-columns: 1fr 520px; gap: 20px; align-items: start; }
    @media (max-width: 1250px) { .llr-adm-main-layout { grid-template-columns: 1fr; } }
    .llr-adm-card { background: #fff; border-radius: 12px; border: 1px solid #e2e8f0; padding: 20px; box-shadow: 0 4px 16px rgba(0,0,0,0.04); }
    .llr-adm-card-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px; padding-bottom: 12px; border-bottom: 1px solid #e2e8f0; }
    .llr-adm-card-header h2 { font-size: 17px; font-weight: 800; margin: 0; color: #080e18; }
    .llr-adm-canvas-tools { display: flex; gap: 6px; }
    .llr-adm-canvas-tools button.active { background: #080e18 !important; color: #fff !important; border-color: #080e18 !important; }

    /* Status pill & Unit Progress Chips */
    .llr-status-pill { display: inline-flex; align-items: center; padding: 3px 10px; border-radius: 999px; font-size: 11.5px; font-weight: 800; }
    .llr-status-pill.done { background: #dcfce7; color: #15803d; border: 1px solid #86efac; }
    .llr-status-pill.pending { background: #fef3c7; color: #b45309; border: 1px solid #fcd34d; }

    .llr-unit-chips-box { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; margin-bottom: 14px; }
    .llr-unit-chips-legend { display: flex; align-items: center; gap: 12px; font-size: 11px; color: #475569; font-weight: 700; margin-bottom: 8px; flex-wrap: wrap; }
    .llr-unit-chips-legend .dot { display: inline-block; width: 9px; height: 9px; border-radius: 50%; margin-right: 3px; vertical-align: middle; }
    .llr-unit-chips-legend .dot.done { background: #16a34a; }
    .llr-unit-chips-legend .dot.drawn { background: #eab308; }
    .llr-unit-chips-legend .dot.todo { background: #cbd5e1; }
    .llr-unit-chips-grid { display: flex; flex-wrap: wrap; gap: 6px; }
    .llr-unit-chip { border: 1.5px solid #cbd5e1; background: #fff; color: #334155; border-radius: 6px; padding: 4px 10px; font-size: 12px; font-weight: 700; cursor: pointer; transition: all 0.15s; display: inline-flex; align-items: center; gap: 4px; }
    .llr-unit-chip:hover { border-color: #c59b27; transform: translateY(-1px); }
    .llr-unit-chip.is-drawn { background: #fefce8; border-color: #eab308; color: #854d0e; }
    .llr-unit-chip.is-done { background: #dcfce7; border-color: #16a34a; color: #15803d; }
    .llr-unit-chip.active { box-shadow: 0 0 0 2.5px #dc2626; border-color: #dc2626; }

    /* Save & Complete bar inside Unit form */
    .llr-unit-save-bar { margin-top: 16px; padding-top: 14px; border-top: 2px dashed #e2e8f0; display: flex; flex-wrap: wrap; gap: 8px; align-items: center; }
    .llr-btn-complete { flex: 1; background: linear-gradient(135deg, #16a34a, #15803d) !important; border-color: #15803d !important; color: #fff !important; font-weight: 800 !important; font-size: 13.5px !important; text-align: center !important; }
    .llr-btn-complete:hover { background: #15803d !important; }
    .llr-btn-toggle-done { font-weight: 700 !important; color: #475569 !important; height: 46px !important; }

    /* Upload boxes */
    .llr-upload-box { background: #f8fafc; border: 1px dashed #cbd5e1; border-radius: 8px; padding: 12px; }
    .llr-upload-box.unit-img-box { background: #fffdf5; border-color: #e6d5a3; }
    .llr-upload-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 10px; gap: 8px; flex-wrap: wrap; }
    .llr-upload-header strong { font-size: 12.5px; color: #0f172a; }
    .llr-upload-preview-row { display: flex; gap: 12px; align-items: center; }
    .llr-thumb-wrap { width: 96px; height: 68px; border-radius: 6px; border: 1px solid #cbd5e1; background: #fff; overflow: hidden; display: flex; align-items: center; justify-content: center; flex-shrink: 0; }
    .llr-thumb-wrap img { width: 100%; height: 100%; object-fit: cover; display: block; }

    /* Multi-floor chip grid */
    .llr-floors-check-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 5px; max-height: 150px; overflow-y: auto; padding: 2px; }
    .llr-floor-chip { display: flex; align-items: center; gap: 5px; background: #fff; border: 1px solid #cbd5e1; border-radius: 5px; padding: 4px 6px; font-size: 11.5px; font-weight: 600; color: #334155; cursor: pointer; user-select: none; }
    .llr-floor-chip:hover { border-color: #c59b27; }
    .llr-floor-chip input[type="checkbox"] { width: auto !important; margin: 0 !important; accent-color: #c59b27; }
    .llr-floor-chip.checked { background: #fef9e7; border-color: #c59b27; color: #080e18; font-weight: 700; }

    /* Fix checkbox stretch bug */
    .llr-field input[type="checkbox"] { width: auto !important; margin: 0 !important; }
    .llr-inline-check-label { display: inline-flex !important; align-items: center !important; gap: 8px !important; cursor: pointer !important; margin: 0 !important; }

    /* 8-Direction Checkboxes Grid */
    .llr-dir-fieldset { background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 8px; padding: 10px 12px; margin-bottom: 12px; }
    .llr-dir-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 8px; gap: 8px; flex-wrap: wrap; }
    .llr-dir-header label { font-size: 12px; color: #334155; }
    .llr-dir-preview { font-size: 11.5px; font-weight: 700; color: #b45309; background: #fef3c7; padding: 2px 8px; border-radius: 4px; }
    .llr-dir-grid { display: grid; grid-template-columns: repeat(4, 1fr); gap: 6px; }
    .llr-dir-chip { display: flex; align-items: center; gap: 6px; background: #fff; border: 1px solid #cbd5e1; border-radius: 6px; padding: 5px 8px; font-size: 12px; font-weight: 600; color: #334155; cursor: pointer; transition: all 0.15s; user-select: none; }
    .llr-dir-chip:hover { border-color: #c59b27; background: #fffcf5; }
    .llr-dir-chip input[type="checkbox"] { width: auto !important; margin: 0 !important; accent-color: #c59b27; }
    .llr-dir-chip.checked { background: #fef9e7; border-color: #c59b27; color: #080e18; font-weight: 700; box-shadow: 0 0 0 1px #c59b27; }

    /* Drawing Toolbar Styles */
    .llr-adm-draw-toolbar { background: #f8fafc; border: 1.5px solid #c59b27; border-radius: 8px; padding: 14px 18px; margin-bottom: 14px; box-shadow: 0 4px 14px rgba(197,155,39,0.12); }
    .llr-draw-tb-row { display: flex; flex-wrap: wrap; align-items: center; gap: 16px; padding-bottom: 10px; border-bottom: 1px solid #e2e8f0; }
    .llr-draw-group { display: inline-flex; align-items: center; gap: 8px; }
    .llr-draw-lbl { font-size: 12px; font-weight: 700; color: #334155; white-space: nowrap; }
    .llr-val-badge { background: #e2e8f0; color: #0f172a; padding: 2px 6px; border-radius: 4px; font-size: 11px; }
    .llr-color-palette { display: inline-flex; align-items: center; gap: 6px; }
    .llr-color-swatch { width: 22px; height: 22px; border-radius: 50%; border: 2px solid #ffffff; box-shadow: 0 0 0 1px #cbd5e1; cursor: pointer; transition: transform 0.15s, box-shadow 0.15s; padding: 0; }
    .llr-color-swatch:hover { transform: scale(1.15); }
    .llr-color-swatch.active { transform: scale(1.25); box-shadow: 0 0 0 2.5px #0f172a; }
    .llr-color-picker-input { width: 26px; height: 26px; padding: 0; border: 1px solid #cbd5e1; border-radius: 4px; cursor: pointer; background: transparent; }
    .llr-slider { width: 80px; accent-color: #c59b27; cursor: pointer; }
    .llr-draw-tb-actions { display: flex; justify-content: space-between; align-items: center; gap: 12px; margin-top: 10px; }
    .llr-draw-instructions { font-size: 12px; color: #475569; line-height: 1.5; }
    .llr-draw-btns { display: flex; gap: 8px; flex-shrink: 0; }

    .llr-adm-map-container { background: #faf7f2; border: 1px solid #cbd5e1; border-radius: 8px; overflow: hidden; position: relative; width: 100%; aspect-ratio: 1024 / 728; }
    .llr-adm-map-stage { position: relative; width: 100%; height: 100%; }
    .llr-adm-map-stage img { width: 100%; height: 100%; object-fit: fill; display: block; pointer-events: none; user-select: none; }
    .llr-adm-map-stage svg { position: absolute; top: 0; left: 0; width: 100%; height: 100%; z-index: 10; cursor: crosshair; }
    .llr-adm-poly-item { fill: rgba(197, 155, 39, 0.2); stroke: #c59b27; stroke-width: 2; cursor: pointer; transition: fill 0.2s, stroke-width 0.2s; }
    .llr-adm-poly-item:hover { fill: rgba(197, 155, 39, 0.45); stroke-width: 3; }
    .llr-adm-poly-item.active { stroke: #dc2626 !important; stroke-width: 3.5 !important; }
    .llr-adm-badge-item { fill: rgba(14, 165, 233, 0.2); stroke: #0284c7; stroke-width: 2; cursor: move; }
    .llr-adm-badge-item.active { stroke: #dc2626; fill: rgba(220, 38, 38, 0.25); }
    .llr-adm-handle { fill: #dc2626; stroke: #fff; stroke-width: 2; cursor: move; }
    .llr-adm-coords-info { display: flex; justify-content: space-between; font-size: 12px; color: #64748b; margin-top: 10px; font-weight: 600; min-height: 20px; }
    .llr-adm-unit-picker-row { display: flex; align-items: center; gap: 10px; background: #f8fafc; padding: 10px 12px; border-radius: 8px; margin-bottom: 10px; border: 1px solid #e2e8f0; }
    .llr-adm-select-unit { flex: 1; font-size: 13.5px; font-weight: 700; }
    .llr-form-row { display: flex; gap: 12px; margin-bottom: 12px; }
    .llr-form-row.col-2 .llr-field { flex: 1; }
    .llr-form-row.col-3 .llr-field { flex: 1; }
    .llr-field label { display: block; font-size: 12px; font-weight: 700; color: #334155; margin-bottom: 4px; }
    .llr-field input, .llr-field select, .llr-field textarea { width: 100%; border: 1px solid #cbd5e1; border-radius: 6px; padding: 6px 10px; font-size: 13px; outline: none; }
    .llr-field input:focus, .llr-field select:focus, .llr-field textarea:focus { border-color: #c59b27; box-shadow: 0 0 0 2px rgba(197,155,39,0.2); }
    .llr-price-fieldset { background: #fffcf5; border: 1px solid #fed7aa; border-radius: 8px; padding: 12px; margin-top: 12px; }
    .llr-price-fieldset h4 { margin: 0; font-size: 13px; font-weight: 800; color: #9a3412; }
    .llr-adm-toast { position: fixed; top: 96px; right: 32px; background: #16a34a; color: #fff; padding: 14px 24px; border-radius: 8px; font-weight: 700; font-size: 14px; z-index: 999999; box-shadow: 0 8px 24px rgba(0,0,0,0.25); }
    </style>

    <script>
    (function() {
        var fullConfig = <?php echo $config_json; ?>;
        if (!fullConfig.buildings) fullConfig.buildings = {};
        if (!Array.isArray(fullConfig.polygons)) fullConfig.polygons = [];
        if (!Array.isArray(fullConfig.badges)) fullConfig.badges = [];

        var bKeys = Object.keys(fullConfig.buildings);
        var currentBuilding = bKeys[0] || 'LALA1';
        var currentTier = (fullConfig.buildings[currentBuilding] && fullConfig.buildings[currentBuilding].floors) ? (Object.keys(fullConfig.buildings[currentBuilding].floors)[0] || 'tang_03') : 'tang_03';
        var selectedUnitId = Object.keys(fullConfig.units)[0] || '';

        var activeTool = 'select';
        var newDrawPoints = [];
        var draggingHandleIndex = null;
        var draggingBadge = false;
        var dragOffset = { x: 0, y: 0 };

        var drawColor = '#ef4444';
        var drawStrokeWidth = 3;
        var drawStrokeOpacity = 1;
        var drawFillOpacity = 0.25;
        var isSnapActive = false;

        // DOM Elements
        var buildingSelect = document.getElementById('adm-f-building');
        var floorSelectRight = document.getElementById('adm-f-floor');
        var canvasBadge = document.getElementById('llr-adm-canvas-badge');
        var canvasFloorLabel = document.getElementById('llr-adm-canvas-floor-label');
        var unitSelect = document.getElementById('llr-adm-unit-select');
        var unitChipsGrid = document.getElementById('llr-adm-unit-chips');
        var topProgressBadge = document.getElementById('llr-adm-top-progress');
        var unitStatusBadge = document.getElementById('adm-unit-status-badge');

        var floorImg = document.getElementById('llr-adm-floor-img');
        var floorThumb = document.getElementById('adm-f-floor-thumb');
        var fFloorImage = document.getElementById('adm-f-floor-image');
        var fSabanImage = document.getElementById('adm-f-saban-image');
        var fPhoiCanhImage = document.getElementById('adm-f-phoicanh-image');
        var lblFloorImgTitle = document.getElementById('adm-lbl-floor-img-title');

        var sharedFloorsChecksWrap = document.getElementById('adm-shared-floors-checks');
        var sharedFloorBadge = document.getElementById('adm-shared-floor-badge');

        var fUnitImage = document.getElementById('adm-f-unit-image');
        var unitThumb = document.getElementById('adm-f-unit-thumb');
        var unitThumbEmpty = document.getElementById('adm-f-unit-thumb-empty');
        var btnClearUnitImg = document.getElementById('llr-adm-btn-clear-unit-img');
        var lblUnitImgCode = document.getElementById('adm-lbl-unit-img-code');
        var fLimitSharedFloors = document.getElementById('adm-f-limit-shared-floors');

        var polysLayer = document.getElementById('llr-adm-polys-layer');
        var badgesLayer = document.getElementById('llr-adm-badges-layer');
        var handlesLayer = document.getElementById('llr-adm-handles-layer');
        
        var drawToolbar = document.getElementById('llr-adm-draw-toolbar');
        var drawPreviewPoly = document.getElementById('llr-adm-draw-preview-poly');
        var activeDrawLine = document.getElementById('llr-adm-active-draw');
        var rubberLine = document.getElementById('llr-adm-rubber-line');
        var drawDotsLayer = document.getElementById('llr-adm-draw-dots');
        var snapIndicator = document.getElementById('llr-adm-snap-indicator');
        var btnUndo = document.getElementById('llr-tool-undo');

        var svgRoot = document.getElementById('llr-adm-svg');
        var saveBtn = document.getElementById('llr-admin-save-btn');
        var saveBtnBottom = document.getElementById('llr-adm-btn-save-bottom');
        var btnCompleteSave = document.getElementById('llr-adm-btn-complete-save');
        var btnToggleDone = document.getElementById('llr-adm-btn-toggle-done');
        var toast = document.getElementById('llr-adm-toast');
        var coordsInfo = document.getElementById('llr-adm-mouse-coords');
        var activeUnitCoordsInfo = document.getElementById('llr-adm-active-unit-coords');

        // Unit Form fields
        var fCode = document.getElementById('adm-f-code');
        var fType = document.getElementById('adm-f-type');
        var fTypeLabel = document.getElementById('adm-f-typeLabel');
        var fIsCorner = document.getElementById('adm-f-isCorner');
        var fAreaThuy = document.getElementById('adm-f-areaThuy');
        var fAreaTim = document.getElementById('adm-f-areaTim');
        var fBalconyChecks = document.querySelectorAll('#adm-balcony-checks input[type="checkbox"]');
        var fDoorChecks = document.querySelectorAll('#adm-door-checks input[type="checkbox"]');
        var fBalconyPreview = document.getElementById('adm-f-balcony-preview');
        var fDoorPreview = document.getElementById('adm-f-door-preview');
        var fView = document.getElementById('adm-f-view');
        var fColor = document.getElementById('adm-f-color');
        var fColorHex = document.getElementById('adm-f-color-hex');
        var fStroke = document.getElementById('adm-f-stroke');
        var fStrokeVal = document.getElementById('adm-f-stroke-val');
        var fFillOp = document.getElementById('adm-f-fill-op');
        var fFillOpVal = document.getElementById('adm-f-fill-op-val');

        var priceFloorTitle = document.getElementById('adm-price-floor-title');
        var fPSom = document.getElementById('adm-f-p-som');
        var fPTd = document.getElementById('adm-f-p-td');
        var fPVay = document.getElementById('adm-f-p-vay');

        function hexToRgba(hex, alpha) {
            if (!hex) return 'rgba(197, 155, 39, ' + alpha + ')';
            hex = hex.replace('#', '');
            if (hex.length === 3) hex = hex[0]+hex[0] + hex[1]+hex[1] + hex[2]+hex[2];
            var num = parseInt(hex, 16);
            if (isNaN(num)) return 'rgba(197, 155, 39, ' + alpha + ')';
            return 'rgba(' + ((num >> 16) & 255) + ', ' + ((num >> 8) & 255) + ', ' + (num & 255) + ', ' + alpha + ')';
        }

        function getActiveBuildingObj() {
            return fullConfig.buildings[currentBuilding] || { name: currentBuilding, floors: {} };
        }

        function getActiveFloorObj() {
            var b = getActiveBuildingObj();
            return (b.floors && b.floors[currentTier]) ? b.floors[currentTier] : null;
        }

        function isUnitInCurrentContext(u) {
            if (!u) return false;
            var bId = u.building || 'LALA1';
            if (bId !== currentBuilding) return false;
            if (Array.isArray(u.floors)) {
                return u.floors.indexOf(currentTier) !== -1;
            }
            var scope = u.floorScope || 'all';
            if (scope !== 'all' && scope !== currentTier) return false;
            return true;
        }

        function init() {
            populateBuildings();
            populateFloors();
            syncFloorImageUI();
            populateUnitSelect();
            bindFormEvents();
            bindMediaUploaders();
            bindDrawingEvents();
            bindMultiFloorButtons();

            fSabanImage.value = (fullConfig.images && fullConfig.images.sa_ban) ? fullConfig.images.sa_ban : '';
            fPhoiCanhImage.value = (fullConfig.images && fullConfig.images.phoi_canh) ? fullConfig.images.phoi_canh : '';

            renderSVG();
            if (selectedUnitId) loadUnitToForm(selectedUnitId);

            buildingSelect.addEventListener('change', function() {
                switchBuilding(buildingSelect.value);
            });
            floorSelectRight.addEventListener('change', function() {
                switchFloor(floorSelectRight.value);
            });
            unitSelect.addEventListener('change', function() {
                selectUnit(unitSelect.value);
            });

            document.getElementById('llr-adm-btn-add-building').addEventListener('click', addNewBuilding);
            document.getElementById('llr-adm-btn-add-floor').addEventListener('click', addNewFloor);
            document.getElementById('llr-adm-btn-del-floor').addEventListener('click', deleteCurrentFloor);
            document.getElementById('llr-adm-btn-add-unit').addEventListener('click', addNewUnit);
            document.getElementById('llr-adm-btn-del-unit').addEventListener('click', deleteCurrentUnit);

            document.getElementById('llr-tool-select').addEventListener('click', function() { setTool('select'); });
            document.getElementById('llr-tool-draw').addEventListener('click', function() { setTool('draw'); });
            document.getElementById('llr-tool-clear-poly').addEventListener('click', clearCurrentPolygon);
            document.getElementById('llr-tool-clear-all').addEventListener('click', clearAllPolygons);

            saveBtn.addEventListener('click', function() { saveConfigToServer(); });
            saveBtnBottom.addEventListener('click', function() { saveConfigToServer(); });

            btnCompleteSave.addEventListener('click', function() {
                if (!selectedUnitId || !fullConfig.units[selectedUnitId]) return;
                updateUnitFromForm();
                fullConfig.units[selectedUnitId].completed = true;
                populateUnitSelect();
                updateUnitStatusUI(fullConfig.units[selectedUnitId]);
                saveConfigToServer('Đã đánh dấu căn ' + (fCode.value || selectedUnitId) + ' ĐÃ LÀM XONG và lưu lên website!');
            });

            btnToggleDone.addEventListener('click', function() {
                if (!selectedUnitId || !fullConfig.units[selectedUnitId]) return;
                var u = fullConfig.units[selectedUnitId];
                u.completed = !u.completed;
                populateUnitSelect();
                updateUnitStatusUI(u);
            });

            svgRoot.addEventListener('mousemove', onSvgMouseMove);
            svgRoot.addEventListener('click', onSvgClick);
            svgRoot.addEventListener('dblclick', function(e) {
                if (activeTool === 'draw' && newDrawPoints.length >= 3) {
                    e.preventDefault();
                    e.stopPropagation();
                    finishDrawing();
                }
            });
            window.addEventListener('mouseup', onSvgMouseUp);
        }

        function populateBuildings() {
            buildingSelect.innerHTML = '';
            Object.keys(fullConfig.buildings).forEach(function(bk) {
                var b = fullConfig.buildings[bk];
                var opt = document.createElement('option');
                opt.value = bk;
                opt.textContent = b.name || bk;
                buildingSelect.appendChild(opt);
            });
            buildingSelect.value = currentBuilding;
            if (canvasBadge && fullConfig.buildings[currentBuilding]) {
                canvasBadge.textContent = fullConfig.buildings[currentBuilding].name || currentBuilding;
            }
        }

        function populateFloors() {
            var b = getActiveBuildingObj();
            var floors = b.floors || {};
            floorSelectRight.innerHTML = '';
            var fKeys = Object.keys(floors);
            fKeys.forEach(function(fk) {
                var fObj = floors[fk];
                var opt1 = document.createElement('option');
                opt1.value = fk;
                opt1.textContent = fObj.name || fk;
                floorSelectRight.appendChild(opt1);
            });
            if (!floors[currentTier] && fKeys.length > 0) {
                currentTier = fKeys[0];
            }
            floorSelectRight.value = currentTier;
            renderSharedFloorCheckboxes();
        }

        function renderSharedFloorCheckboxes() {
            var b = getActiveBuildingObj();
            var floors = b.floors || {};
            var fObj = floors[currentTier];
            var currentImg = fObj ? (fObj.image || '') : '';
            sharedFloorsChecksWrap.innerHTML = '';
            var matchCount = 0;

            Object.keys(floors).forEach(function(fk) {
                var fl = floors[fk];
                var isSame = (fk === currentTier) || (currentImg !== '' && fl.image === currentImg);
                if (isSame) matchCount++;

                var lbl = document.createElement('label');
                lbl.className = 'llr-floor-chip' + (isSame ? ' checked' : '');
                var cb = document.createElement('input');
                cb.type = 'checkbox';
                cb.value = fk;
                cb.checked = isSame;
                cb.addEventListener('change', function() {
                    lbl.classList.toggle('checked', cb.checked);
                    updateSharedFloorBadgeCount();
                    if (cb.checked && currentImg) {
                        fl.image = currentImg;
                    }
                });
                var span = document.createElement('span');
                span.textContent = fl.name || fk;
                lbl.appendChild(cb);
                lbl.appendChild(span);
                sharedFloorsChecksWrap.appendChild(lbl);
            });
            sharedFloorBadge.textContent = matchCount + ' tầng chung mặt bằng';
        }

        function updateSharedFloorBadgeCount() {
            var checked = sharedFloorsChecksWrap.querySelectorAll('input[type="checkbox"]:checked').length;
            sharedFloorBadge.textContent = checked + ' tầng được tích';
        }

        function bindMultiFloorButtons() {
            document.getElementById('llr-btn-sf-all').addEventListener('click', function() {
                sharedFloorsChecksWrap.querySelectorAll('input[type="checkbox"]').forEach(function(cb) {
                    cb.checked = true;
                    cb.parentElement.classList.add('checked');
                });
                updateSharedFloorBadgeCount();
            });
            document.getElementById('llr-btn-sf-none').addEventListener('click', function() {
                sharedFloorsChecksWrap.querySelectorAll('input[type="checkbox"]').forEach(function(cb) {
                    cb.checked = (cb.value === currentTier);
                    cb.parentElement.classList.toggle('checked', cb.checked);
                });
                updateSharedFloorBadgeCount();
            });
            document.getElementById('llr-btn-sf-apply').addEventListener('click', function() {
                applyFloorImageToCheckedFloors(fFloorImage.value.trim());
                alert('Đã áp dụng ảnh mặt bằng cho các tầng bạn đã tích chọn!');
            });

            document.getElementById('llr-adm-btn-copy-price-floors').addEventListener('click', function() {
                var u = fullConfig.units[selectedUnitId];
                if (!u) return;
                if (!u.prices) u.prices = {};
                var count = 0;
                sharedFloorsChecksWrap.querySelectorAll('input[type="checkbox"]:checked').forEach(function(cb) {
                    u.prices[cb.value] = {
                        som: fPSom.value,
                        td: fPTd.value,
                        sg: fPTd.value,
                        vay: fPVay.value
                    };
                    count++;
                });
                alert('Đã áp dụng bảng giá này cho ' + count + ' tầng chung mặt bằng!');
            });
        }

        function syncFloorImageUI() {
            var fObj = getActiveFloorObj();
            var imgUrl = (fObj && fObj.image) ? fObj.image : ((fullConfig.images && fullConfig.images[currentTier]) ? fullConfig.images[currentTier] : '');
            var floorName = fObj ? fObj.name : currentTier;

            floorImg.src = imgUrl;
            floorThumb.src = imgUrl;
            fFloorImage.value = imgUrl;
            lblFloorImgTitle.textContent = floorName;
            priceFloorTitle.textContent = floorName;
            if (canvasFloorLabel) canvasFloorLabel.textContent = '📍 Đang xem: ' + floorName;
            renderSharedFloorCheckboxes();
        }

        function switchBuilding(bId) {
            currentBuilding = bId;
            if (canvasBadge && fullConfig.buildings[currentBuilding]) {
                canvasBadge.textContent = fullConfig.buildings[currentBuilding].name || currentBuilding;
            }
            populateFloors();
            switchFloor(currentTier);
        }

        function switchFloor(fId) {
            currentTier = fId;
            floorSelectRight.value = fId;
            syncFloorImageUI();
            populateUnitSelect();
            renderSVG();
            if (selectedUnitId && fullConfig.units[selectedUnitId]) {
                loadUnitToForm(selectedUnitId);
            }
        }

        function addNewBuilding() {
            var name = prompt('Nhập tên Tòa nhà mới (VD: Tòa LALA 2):');
            if (!name || !name.trim()) return;
            name = name.trim();
            var bId = name.toUpperCase().replace(/[^A-Z0-9]/g, '');
            if (!bId) bId = 'TOA_' + Date.now();
            if (fullConfig.buildings[bId]) {
                alert('Tòa này đã tồn tại!');
                return;
            }
            fullConfig.buildings[bId] = {
                id: bId,
                name: name,
                floors: {
                    'tang_03': {
                        id: 'tang_03',
                        name: 'Tầng 03',
                        image: fFloorImage.value || ''
                    }
                }
            };
            populateBuildings();
            switchBuilding(bId);
            alert('Đã thêm ' + name + '! Hãy thêm tầng, tải Ảnh Mặt Bằng và khoanh từng căn cho tòa này.');
        }

        function addNewFloor() {
            var name = prompt('Nhập tên Tầng mới (VD: Tầng 21 hoặc Tầng 02):');
            if (!name || !name.trim()) return;
            name = name.trim();
            var fId = 'tang_' + Date.now().toString().slice(-6);
            var b = getActiveBuildingObj();
            if (!b.floors) b.floors = {};
            b.floors[fId] = {
                id: fId,
                name: name,
                image: fFloorImage.value || ''
            };
            populateFloors();
            switchFloor(fId);
        }

        function deleteCurrentFloor() {
            var b = getActiveBuildingObj();
            var fKeys = Object.keys(b.floors || {});
            if (fKeys.length <= 1) {
                alert('Phải giữ lại ít nhất 1 tầng trong tòa!');
                return;
            }
            if (confirm('Xóa tầng "' + (b.floors[currentTier].name || currentTier) + '"?')) {
                delete b.floors[currentTier];
                currentTier = Object.keys(b.floors)[0];
                populateFloors();
                switchFloor(currentTier);
            }
        }

        function populateUnitSelect() {
            unitSelect.innerHTML = '';
            if (unitChipsGrid) unitChipsGrid.innerHTML = '';

            var validIds = [];
            var doneCount = 0;

            Object.keys(fullConfig.units).forEach(function(uid) {
                var u = fullConfig.units[uid];
                if (!isUnitInCurrentContext(u)) return;
                validIds.push(uid);

                var hasPoly = !!getPolygon(uid);
                var isDone = !!u.completed;
                if (isDone) doneCount++;

                var statusLabel = isDone ? ' [✅ Đã xong]' : (hasPoly ? ' [✏️ Đã vẽ]' : ' [⏳ Chưa vẽ]');
                var opt = document.createElement('option');
                opt.value = uid;
                opt.textContent = (u.code || ('Căn ' + uid)) + ' (' + (u.type || '') + ' - ' + (u.areaThuy || '') + 'm²)' + statusLabel;
                unitSelect.appendChild(opt);
            });

            if (validIds.length > 0) {
                if (validIds.indexOf(selectedUnitId) === -1) {
                    selectedUnitId = validIds[0];
                }
                unitSelect.value = selectedUnitId;
            } else {
                selectedUnitId = '';
                var emptyOpt = document.createElement('option');
                emptyOpt.value = '';
                emptyOpt.textContent = '-- Chưa có căn nào ở tầng này (Bấm + Thêm Căn Mới) --';
                unitSelect.appendChild(emptyOpt);
            }

            // Render quick unit status chips
            if (unitChipsGrid) {
                validIds.forEach(function(uid) {
                    var u = fullConfig.units[uid];
                    var hasPoly = !!getPolygon(uid);
                    var isDone = !!u.completed;
                    var chip = document.createElement('button');
                    chip.type = 'button';
                    chip.className = 'llr-unit-chip' + (isDone ? ' is-done' : (hasPoly ? ' is-drawn' : '')) + (uid === selectedUnitId ? ' active' : '');
                    chip.innerHTML = (isDone ? '✅ ' : (hasPoly ? '✏️ ' : '')) + uid;
                    chip.title = (u.code || uid) + (isDone ? ' — Đã làm xong' : (hasPoly ? ' — Đã vẽ vùng, chưa đánh dấu xong' : ' — Chưa vẽ vùng'));
                    chip.addEventListener('click', function() {
                        selectUnit(uid);
                    });
                    unitChipsGrid.appendChild(chip);
                });
            }

            if (topProgressBadge) {
                topProgressBadge.textContent = 'Tiến độ: ' + doneCount + '/' + validIds.length + ' căn xong';
            }
        }

        function updateUnitStatusUI(u) {
            if (!unitStatusBadge) return;
            if (u && u.completed) {
                unitStatusBadge.className = 'llr-status-pill done';
                unitStatusBadge.textContent = '✅ Đã làm xong';
                btnCompleteSave.textContent = '✅ CẬP NHẬT & LƯU CĂN NÀY';
                btnToggleDone.textContent = '⏳ Bỏ đánh dấu xong';
                btnToggleDone.style.display = 'inline-block';
            } else {
                unitStatusBadge.className = 'llr-status-pill pending';
                unitStatusBadge.textContent = '⏳ Chưa hoàn thành';
                btnCompleteSave.textContent = '✅ ĐÁNH DẤU ĐÃ LÀM XONG & LƯU NGAY';
                btnToggleDone.style.display = 'none';
            }
        }

        function selectUnit(uid) {
            selectedUnitId = uid;
            unitSelect.value = uid;
            populateUnitSelect();
            loadUnitToForm(uid);
            renderSVG();

            var p = getPolygon(uid);
            activeUnitCoordsInfo.textContent = p ? ('Vùng ' + p.id + ' (' + (p.points.trim().split(/\s+/).length) + ' đỉnh)') : 'Vùng đang chọn: Chưa khoanh vùng';
        }

        function syncDirectionCheckboxes(checkboxes, previewEl, dirStr) {
            var selected = [];
            if (dirStr) {
                selected = dirStr.split(/[–,\-\/]+/).map(function(s) { return s.trim(); }).filter(Boolean);
            }
            checkboxes.forEach(function(cb) {
                var isChecked = selected.indexOf(cb.value) !== -1;
                cb.checked = isChecked;
                if (cb.parentElement) cb.parentElement.classList.toggle('checked', isChecked);
            });
            if (previewEl) previewEl.textContent = selected.length > 0 ? selected.join(' – ') : 'Chưa chọn';
        }

        function readDirectionCheckboxes(checkboxes, previewEl) {
            var arr = [];
            checkboxes.forEach(function(cb) {
                if (cb.parentElement) cb.parentElement.classList.toggle('checked', cb.checked);
                if (cb.checked) arr.push(cb.value);
            });
            var str = arr.join(' – ');
            if (previewEl) previewEl.textContent = arr.length > 0 ? str : 'Chưa chọn';
            return str;
        }

        function loadUnitToForm(uid) {
            var u = fullConfig.units[uid];
            if (!u) return;

            updateUnitStatusUI(u);
            lblUnitImgCode.textContent = u.code || uid;
            fCode.value = u.code || (currentBuilding + '-' + uid);
            fType.value = u.type || '2PN';
            fTypeLabel.value = u.typeLabel || '';
            fIsCorner.checked = !!u.isCorner;
            fAreaThuy.value = u.areaThuy || '';
            fAreaTim.value = u.areaTim || '';
            fLimitSharedFloors.checked = Array.isArray(u.floors);

            syncDirectionCheckboxes(fBalconyChecks, fBalconyPreview, u.balconyDir || '');
            syncDirectionCheckboxes(fDoorChecks, fDoorPreview, u.doorDir || '');
            fView.value = u.view || '';

            fUnitImage.value = u.image || '';
            syncUnitImagePreview(u.image || '');

            var poly = getPolygon(uid);
            var col = (poly && poly.color) ? poly.color : '#c59b27';
            var sw = (poly && poly.strokeWidth) ? poly.strokeWidth : 2;
            var fo = (poly && poly.fillOpacity !== undefined) ? Math.round(poly.fillOpacity * 100) : 20;

            fColor.value = col;
            fColorHex.value = col;
            fStroke.value = sw;
            fStrokeVal.textContent = sw + 'px';
            fFillOp.value = fo;
            fFillOpVal.textContent = fo + '%';

            var fObj = getActiveFloorObj();
            var p = {};
            if (u.prices && u.prices[currentTier]) {
                p = u.prices[currentTier];
            } else if (u.prices && fObj && fObj.tierKey && u.prices[fObj.tierKey]) {
                p = u.prices[fObj.tierKey];
            }
            fPSom.value = p.som || '';
            fPTd.value = p.td || p.sg || '';
            fPVay.value = p.vay || '';
        }

        function syncUnitImagePreview(url) {
            if (url && url.trim() !== '') {
                unitThumb.src = url;
                unitThumb.style.display = 'block';
                unitThumbEmpty.style.display = 'none';
                btnClearUnitImg.style.display = 'inline-block';
            } else {
                unitThumb.src = '';
                unitThumb.style.display = 'none';
                unitThumbEmpty.style.display = 'block';
                btnClearUnitImg.style.display = 'none';
            }
        }

        function openWPMediaPicker(title, onSelect) {
            if (typeof wp === 'undefined' || !wp.media) {
                var manualUrl = prompt(title + ' — Nhập URL ảnh trực tiếp:');
                if (manualUrl) onSelect(manualUrl.trim());
                return;
            }
            var frame = wp.media({
                title: title,
                button: { text: 'Sử dụng ảnh này' },
                multiple: false,
                library: { type: 'image' }
            });
            frame.on('select', function() {
                var attachment = frame.state().get('selection').first().toJSON();
                if (attachment && attachment.url) {
                    onSelect(attachment.url);
                }
            });
            frame.open();
        }

        function bindMediaUploaders() {
            document.getElementById('llr-adm-btn-upload-floor').addEventListener('click', function() {
                openWPMediaPicker('Chọn hoặc Tải lên Ảnh Mặt Bằng', function(url) {
                    applyFloorImageToCheckedFloors(url);
                });
            });
            fFloorImage.addEventListener('change', function() {
                applyFloorImageToCheckedFloors(fFloorImage.value.trim());
            });

            document.getElementById('llr-adm-btn-upload-saban').addEventListener('click', function() {
                openWPMediaPicker('Chọn Ảnh Sa Bàn', function(url) {
                    fSabanImage.value = url;
                    if (!fullConfig.images) fullConfig.images = {};
                    fullConfig.images.sa_ban = url;
                });
            });
            fSabanImage.addEventListener('change', function() {
                if (!fullConfig.images) fullConfig.images = {};
                fullConfig.images.sa_ban = fSabanImage.value.trim();
            });

            document.getElementById('llr-adm-btn-upload-phoicanh').addEventListener('click', function() {
                openWPMediaPicker('Chọn Ảnh Phối Cảnh Vị Trí 3D', function(url) {
                    fPhoiCanhImage.value = url;
                    if (!fullConfig.images) fullConfig.images = {};
                    fullConfig.images.phoi_canh = url;
                });
            });
            fPhoiCanhImage.addEventListener('change', function() {
                if (!fullConfig.images) fullConfig.images = {};
                fullConfig.images.phoi_canh = fPhoiCanhImage.value.trim();
            });

            document.getElementById('llr-adm-btn-upload-unit').addEventListener('click', function() {
                if (!selectedUnitId || !fullConfig.units[selectedUnitId]) {
                    alert('Vui lòng chọn hoặc tạo một căn hộ trước!');
                    return;
                }
                openWPMediaPicker('Chọn hoặc Tải lên Ảnh Căn Hộ ' + fCode.value, function(url) {
                    fUnitImage.value = url;
                    syncUnitImagePreview(url);
                    updateUnitFromForm();
                });
            });
            fUnitImage.addEventListener('input', function() {
                syncUnitImagePreview(fUnitImage.value.trim());
                updateUnitFromForm();
            });
            btnClearUnitImg.addEventListener('click', function() {
                fUnitImage.value = '';
                syncUnitImagePreview('');
                updateUnitFromForm();
            });
        }

        function applyFloorImageToCheckedFloors(url) {
            var b = getActiveBuildingObj();
            var checked = [];
            sharedFloorsChecksWrap.querySelectorAll('input[type="checkbox"]:checked').forEach(function(cb) {
                checked.push(cb.value);
            });
            if (checked.indexOf(currentTier) === -1) checked.push(currentTier);

            if (b && b.floors) {
                checked.forEach(function(fk) {
                    if (b.floors[fk]) b.floors[fk].image = url;
                });
            }
            if (!fullConfig.images) fullConfig.images = {};
            fullConfig.images[currentTier] = url;
            fFloorImage.value = url;
            floorImg.src = url;
            floorThumb.src = url;
            updateSharedFloorBadgeCount();
        }

        function bindFormEvents() {
            var inputs = [
                fCode, fType, fTypeLabel, fIsCorner, fAreaThuy, fAreaTim,
                fLimitSharedFloors, fView, fPSom, fPTd, fPVay
            ];
            inputs.forEach(function(inp) {
                if (!inp) return;
                inp.addEventListener('input', updateUnitFromForm);
                inp.addEventListener('change', updateUnitFromForm);
            });

            fBalconyChecks.forEach(function(cb) {
                cb.addEventListener('change', updateUnitFromForm);
            });
            fDoorChecks.forEach(function(cb) {
                cb.addEventListener('change', updateUnitFromForm);
            });

            fColor.addEventListener('input', function() {
                fColorHex.value = fColor.value;
                updatePolyStylesFromForm();
            });
            fColorHex.addEventListener('input', function() {
                if (/^#[0-9A-Fa-f]{6}$/.test(fColorHex.value)) {
                    fColor.value = fColorHex.value;
                    updatePolyStylesFromForm();
                }
            });
            fStroke.addEventListener('input', function() {
                fStrokeVal.textContent = fStroke.value + 'px';
                updatePolyStylesFromForm();
            });
            fFillOp.addEventListener('input', function() {
                fFillOpVal.textContent = fFillOp.value + '%';
                updatePolyStylesFromForm();
            });
        }

        function updatePolyStylesFromForm() {
            var p = getPolygon(selectedUnitId);
            if (p) {
                p.color = fColor.value;
                p.strokeWidth = parseInt(fStroke.value, 10);
                p.fillOpacity = parseInt(fFillOp.value, 10) / 100;
                renderSVG();
            }
        }

        function updateUnitFromForm() {
            var u = fullConfig.units[selectedUnitId];
            if (!u) return;

            u.code = fCode.value;
            u.type = fType.value;
            u.typeLabel = fTypeLabel.value;
            u.isCorner = fIsCorner.checked;
            u.areaThuy = parseFloat(fAreaThuy.value) || 0;
            u.areaTim = parseFloat(fAreaTim.value) || 0;
            u.balconyDir = readDirectionCheckboxes(fBalconyChecks, fBalconyPreview);
            u.doorDir = readDirectionCheckboxes(fDoorChecks, fDoorPreview);
            u.view = fView.value;
            u.image = fUnitImage.value.trim();
            u.building = u.building || currentBuilding;

            if (fLimitSharedFloors.checked) {
                var shared = [];
                sharedFloorsChecksWrap.querySelectorAll('input[type="checkbox"]:checked').forEach(function(cb) {
                    shared.push(cb.value);
                });
                u.floors = shared.length > 0 ? shared : [currentTier];
            } else {
                u.floors = 'all';
            }

            lblUnitImgCode.textContent = u.code || selectedUnitId;

            if (!u.prices) u.prices = {};
            u.prices[currentTier] = {
                som: fPSom.value,
                td: fPTd.value,
                sg: fPTd.value,
                vay: fPVay.value
            };
        }

        function bindDrawingEvents() {
            document.querySelectorAll('.llr-color-swatch').forEach(function(sw) {
                sw.addEventListener('click', function() {
                    document.querySelectorAll('.llr-color-swatch').forEach(function(s) { s.classList.remove('active'); });
                    sw.classList.add('active');
                    drawColor = sw.getAttribute('data-color');
                    document.getElementById('llr-draw-custom-color').value = drawColor;
                    updateDrawStyles();
                });
            });

            document.getElementById('llr-draw-custom-color').addEventListener('input', function(e) {
                drawColor = e.target.value;
                document.querySelectorAll('.llr-color-swatch').forEach(function(s) { s.classList.remove('active'); });
                updateDrawStyles();
            });

            document.getElementById('llr-draw-stroke').addEventListener('input', function(e) {
                drawStrokeWidth = parseInt(e.target.value, 10);
                document.getElementById('llr-stroke-val').textContent = drawStrokeWidth + 'px';
                updateDrawStyles();
            });

            document.getElementById('llr-draw-stroke-op').addEventListener('input', function(e) {
                drawStrokeOpacity = parseInt(e.target.value, 10) / 100;
                document.getElementById('llr-stroke-op-val').textContent = e.target.value + '%';
                updateDrawStyles();
            });

            document.getElementById('llr-draw-fill-op').addEventListener('input', function(e) {
                drawFillOpacity = parseInt(e.target.value, 10) / 100;
                document.getElementById('llr-fill-op-val').textContent = e.target.value + '%';
                updateDrawStyles();
            });

            btnUndo.addEventListener('click', undoDrawPoint);
            document.getElementById('llr-tool-cancel').addEventListener('click', function() { setTool('select'); });
            document.getElementById('llr-tool-finish').addEventListener('click', finishDrawing);
        }

        function updateDrawStyles() {
            var sColor = hexToRgba(drawColor, drawStrokeOpacity);
            var fColorVal = hexToRgba(drawColor, drawFillOpacity);

            activeDrawLine.style.stroke = sColor;
            activeDrawLine.style.strokeWidth = drawStrokeWidth + 'px';

            rubberLine.style.stroke = sColor;
            rubberLine.style.strokeWidth = drawStrokeWidth + 'px';

            drawPreviewPoly.style.fill = fColorVal;
            drawPreviewPoly.style.stroke = sColor;
            drawPreviewPoly.style.strokeWidth = Math.max(1, drawStrokeWidth - 1) + 'px';
        }

        function getPolygon(uid) {
            return fullConfig.polygons.find(function(p) { return p.id === uid; });
        }

        function getBadge(uid) {
            return fullConfig.badges.find(function(b) { return b.id === uid; });
        }

        function renderSVG() {
            var svgNS = 'http://www.w3.org/2000/svg';
            polysLayer.innerHTML = '';
            badgesLayer.innerHTML = '';
            handlesLayer.innerHTML = '';

            fullConfig.polygons.forEach(function(item) {
                var u = fullConfig.units[item.id];
                if (u && !isUnitInCurrentContext(u)) return;

                var poly = document.createElementNS(svgNS, 'polygon');
                var isSelected = (item.id === selectedUnitId);
                poly.setAttribute('class', 'llr-adm-poly-item' + (isSelected ? ' active' : ''));
                poly.setAttribute('data-unit', item.id);
                poly.setAttribute('points', item.points);

                var c = item.color || '#c59b27';
                var sw = item.strokeWidth || 2;
                var fo = (item.fillOpacity !== undefined) ? item.fillOpacity : 0.2;
                var so = (item.strokeOpacity !== undefined) ? item.strokeOpacity : 1;

                if (isSelected) {
                    poly.style.fill = hexToRgba(c, Math.min(0.7, fo + 0.25));
                    poly.style.stroke = '#dc2626';
                    poly.style.strokeWidth = (sw + 1.5) + 'px';
                } else {
                    poly.style.fill = hexToRgba(c, fo);
                    poly.style.stroke = hexToRgba(c, so);
                    poly.style.strokeWidth = sw + 'px';
                }

                poly.addEventListener('click', function(e) {
                    if (activeTool === 'select') {
                        e.stopPropagation();
                        selectUnit(item.id);
                    }
                });
                polysLayer.appendChild(poly);
            });

            fullConfig.badges.forEach(function(item) {
                var u = fullConfig.units[item.id];
                if (u && !isUnitInCurrentContext(u)) return;

                var rect = document.createElementNS(svgNS, 'rect');
                rect.setAttribute('class', 'llr-adm-badge-item' + (item.id === selectedUnitId ? ' active' : ''));
                rect.setAttribute('data-unit', item.id);
                rect.setAttribute('x', item.x);
                rect.setAttribute('y', item.y);
                rect.setAttribute('width', item.w);
                rect.setAttribute('height', item.h);
                rect.setAttribute('rx', '6');

                rect.addEventListener('mousedown', function(e) {
                    if (activeTool === 'select' && item.id === selectedUnitId) {
                        e.stopPropagation();
                        draggingBadge = true;
                        var pt = getSVGCoords(e);
                        dragOffset = { x: pt.x - item.x, y: pt.y - item.y };
                    }
                });

                badgesLayer.appendChild(rect);
            });

            if (activeTool === 'select' && selectedUnitId) {
                var curPoly = getPolygon(selectedUnitId);
                if (curPoly && curPoly.points) {
                    var pts = curPoly.points.trim().split(/\s+/);
                    pts.forEach(function(pStr, idx) {
                        var xy = pStr.split(',');
                        var hCircle = document.createElementNS(svgNS, 'circle');
                        hCircle.setAttribute('class', 'llr-adm-handle');
                        hCircle.setAttribute('cx', xy[0]);
                        hCircle.setAttribute('cy', xy[1]);
                        hCircle.setAttribute('r', '7');

                        hCircle.addEventListener('mousedown', function(e) {
                            e.stopPropagation();
                            draggingHandleIndex = idx;
                        });

                        handlesLayer.appendChild(hCircle);
                    });
                }
            }
        }

        function getSVGCoords(evt) {
            var rect = svgRoot.getBoundingClientRect();
            var scaleX = 1024 / rect.width;
            var scaleY = 728 / rect.height;
            return {
                x: Math.round((evt.clientX - rect.left) * scaleX),
                y: Math.round((evt.clientY - rect.top) * scaleY)
            };
        }

        function onSvgMouseMove(evt) {
            var pt = getSVGCoords(evt);

            if (activeTool === 'draw') {
                if (newDrawPoints.length === 0) {
                    coordsInfo.innerHTML = 'Tọa độ: (' + pt.x + ', ' + pt.y + ') — <span style="color:#c59b27; font-weight:700;">👆 Bấm chuột để đặt điểm đầu tiên</span>';
                    return;
                }

                var lastPtStr = newDrawPoints[newDrawPoints.length - 1];
                var pParts = lastPtStr.split(',');
                var lastX = parseFloat(pParts[0]);
                var lastY = parseFloat(pParts[1]);

                var p0Parts = newDrawPoints[0].split(',');
                var p0X = parseFloat(p0Parts[0]);
                var p0Y = parseFloat(p0Parts[1]);
                var dist0 = Math.hypot(pt.x - p0X, pt.y - p0Y);

                if (newDrawPoints.length >= 3 && dist0 <= 18) {
                    isSnapActive = true;
                    rubberLine.setAttribute('x1', lastX);
                    rubberLine.setAttribute('y1', lastY);
                    rubberLine.setAttribute('x2', p0X);
                    rubberLine.setAttribute('y2', p0Y);
                    rubberLine.style.stroke = '#16a34a';
                    rubberLine.style.display = 'block';

                    snapIndicator.setAttribute('cx', p0X);
                    snapIndicator.setAttribute('cy', p0Y);
                    snapIndicator.style.display = 'block';

                    drawPreviewPoly.setAttribute('points', newDrawPoints.join(' '));
                    drawPreviewPoly.style.display = 'block';

                    coordsInfo.innerHTML = '<strong style="color:#16a34a; font-size:13px;">🎯 HÍT VÀO ĐIỂM BẮT ĐẦU — BẤM CHUỘT ĐỂ ĐÓNG VÙNG KHÉP KÍN!</strong>';
                } else {
                    isSnapActive = false;
                    snapIndicator.style.display = 'none';

                    rubberLine.style.stroke = hexToRgba(drawColor, drawStrokeOpacity);
                    rubberLine.setAttribute('x1', lastX);
                    rubberLine.setAttribute('y1', lastY);
                    rubberLine.setAttribute('x2', pt.x);
                    rubberLine.setAttribute('y2', pt.y);
                    rubberLine.style.display = 'block';

                    drawPreviewPoly.setAttribute('points', newDrawPoints.concat([pt.x + ',' + pt.y]).join(' '));
                    drawPreviewPoly.style.display = 'block';

                    var segLen = Math.round(Math.hypot(pt.x - lastX, pt.y - lastY));
                    coordsInfo.innerHTML = 'Điểm ' + newDrawPoints.length + ': (' + pt.x + ', ' + pt.y + ') • <span style="color:#0284c7; font-weight:700;">Đầu kéo thẳng: ' + segLen + 'px</span> (Bấm chuột để chốt điểm tiếp theo)';
                }
                return;
            }

            coordsInfo.textContent = 'Tọa độ: (' + pt.x + ', ' + pt.y + ')';

            if (draggingHandleIndex !== null) {
                var curPoly = getPolygon(selectedUnitId);
                if (curPoly) {
                    var pts = curPoly.points.trim().split(/\s+/);
                    pts[draggingHandleIndex] = pt.x + ',' + pt.y;
                    curPoly.points = pts.join(' ');
                    renderSVG();
                    activeUnitCoordsInfo.textContent = 'Vùng ' + selectedUnitId + ': ' + curPoly.points;
                }
            } else if (draggingBadge) {
                var b = getBadge(selectedUnitId);
                if (b) {
                    b.x = Math.max(0, Math.min(1024 - b.w, Math.round(pt.x - dragOffset.x)));
                    b.y = Math.max(0, Math.min(728 - b.h, Math.round(pt.y - dragOffset.y)));
                    renderSVG();
                }
            }
        }

        function onSvgMouseUp() {
            draggingHandleIndex = null;
            draggingBadge = false;
        }

        function onSvgClick(evt) {
            if (activeTool === 'draw') {
                if (isSnapActive && newDrawPoints.length >= 3) {
                    finishDrawing();
                    return;
                }

                var pt = getSVGCoords(evt);
                newDrawPoints.push(pt.x + ',' + pt.y);
                activeDrawLine.setAttribute('points', newDrawPoints.join(' '));
                btnUndo.disabled = false;

                var svgNS = 'http://www.w3.org/2000/svg';
                var gPoint = document.createElementNS(svgNS, 'g');

                if (newDrawPoints.length === 1) {
                    var halo = document.createElementNS(svgNS, 'circle');
                    halo.setAttribute('cx', pt.x);
                    halo.setAttribute('cy', pt.y);
                    halo.setAttribute('r', '10');
                    halo.setAttribute('fill', 'rgba(34, 197, 94, 0.35)');
                    halo.setAttribute('stroke', '#16a34a');
                    halo.setAttribute('stroke-width', '2');
                    gPoint.appendChild(halo);

                    var core = document.createElementNS(svgNS, 'circle');
                    core.setAttribute('cx', pt.x);
                    core.setAttribute('cy', pt.y);
                    core.setAttribute('r', '4.5');
                    core.setAttribute('fill', '#16a34a');
                    core.setAttribute('stroke', '#fff');
                    core.setAttribute('stroke-width', '1.5');
                    gPoint.appendChild(core);
                } else {
                    var halo = document.createElementNS(svgNS, 'circle');
                    halo.setAttribute('cx', pt.x);
                    halo.setAttribute('cy', pt.y);
                    halo.setAttribute('r', '7');
                    halo.setAttribute('fill', hexToRgba(drawColor, 0.3));
                    halo.setAttribute('stroke', drawColor);
                    halo.setAttribute('stroke-width', '1.5');
                    gPoint.appendChild(halo);

                    var core = document.createElementNS(svgNS, 'circle');
                    core.setAttribute('cx', pt.x);
                    core.setAttribute('cy', pt.y);
                    core.setAttribute('r', '3.5');
                    core.setAttribute('fill', drawColor);
                    core.setAttribute('stroke', '#fff');
                    core.setAttribute('stroke-width', '1');
                    gPoint.appendChild(core);
                }

                drawDotsLayer.appendChild(gPoint);

                rubberLine.setAttribute('x1', pt.x);
                rubberLine.setAttribute('y1', pt.y);
                rubberLine.setAttribute('x2', pt.x);
                rubberLine.setAttribute('y2', pt.y);
                rubberLine.style.display = 'block';

                updateDrawStyles();
            }
        }

        function undoDrawPoint() {
            if (newDrawPoints.length === 0) return;
            newDrawPoints.pop();
            if (drawDotsLayer.lastChild) {
                drawDotsLayer.removeChild(drawDotsLayer.lastChild);
            }
            activeDrawLine.setAttribute('points', newDrawPoints.join(' '));

            if (newDrawPoints.length === 0) {
                rubberLine.style.display = 'none';
                drawPreviewPoly.style.display = 'none';
                snapIndicator.style.display = 'none';
                btnUndo.disabled = true;
                coordsInfo.innerHTML = '<span style="color:#c59b27;">👆 Bấm chuột để đặt điểm đầu tiên</span>';
            } else {
                var last = newDrawPoints[newDrawPoints.length - 1].split(',');
                rubberLine.setAttribute('x1', last[0]);
                rubberLine.setAttribute('y1', last[1]);
            }
        }

        function setTool(tool) {
            if (tool === 'draw' && (!selectedUnitId || !fullConfig.units[selectedUnitId])) {
                alert('Vui lòng chọn hoặc bấm "+ Thêm Căn Mới" trước khi vẽ vùng căn hộ!');
                return;
            }
            activeTool = tool;
            document.getElementById('llr-tool-select').classList.toggle('active', tool === 'select');
            document.getElementById('llr-tool-draw').classList.toggle('active', tool === 'draw');

            if (tool === 'draw') {
                drawToolbar.style.display = 'block';
                newDrawPoints = [];
                drawDotsLayer.innerHTML = '';
                activeDrawLine.setAttribute('points', '');
                rubberLine.style.display = 'none';
                drawPreviewPoly.style.display = 'none';
                snapIndicator.style.display = 'none';
                btnUndo.disabled = true;
                updateDrawStyles();
                coordsInfo.innerHTML = '<span style="color:#c59b27; font-weight:700;">👆 Chế độ vẽ: Bấm chuột trên mặt bằng để đặt điểm đầu tiên</span>';
            } else {
                drawToolbar.style.display = 'none';
                newDrawPoints = [];
                drawDotsLayer.innerHTML = '';
                activeDrawLine.setAttribute('points', '');
                rubberLine.style.display = 'none';
                drawPreviewPoly.style.display = 'none';
                snapIndicator.style.display = 'none';
                coordsInfo.textContent = 'Tọa độ chuột: (0, 0)';
            }
            renderSVG();
        }

        function finishDrawing() {
            if (newDrawPoints.length < 3) {
                alert('Vui lòng bấm ít nhất 3 điểm trên mặt bằng để tạo thành một vùng căn hộ khép kín!');
                return;
            }
            var ptCount = newDrawPoints.length;
            var curPoly = getPolygon(selectedUnitId);
            if (!curPoly) {
                curPoly = { id: selectedUnitId, points: '' };
                fullConfig.polygons.push(curPoly);
            }
            curPoly.points = newDrawPoints.join(' ');
            curPoly.color = drawColor;
            curPoly.strokeWidth = drawStrokeWidth;
            curPoly.strokeOpacity = drawStrokeOpacity;
            curPoly.fillOpacity = drawFillOpacity;

            setTool('select');
            populateUnitSelect();
            loadUnitToForm(selectedUnitId);
            renderSVG();
            activeUnitCoordsInfo.textContent = 'Đã vẽ vùng căn ' + selectedUnitId + ' (' + ptCount + ' đỉnh) — Bấm Lưu để xuất bản';
        }

        function clearCurrentPolygon() {
            if (!selectedUnitId) return;
            if (confirm('Xóa khoanh vùng của căn ' + (fCode.value || selectedUnitId) + '?')) {
                fullConfig.polygons = fullConfig.polygons.filter(function(p) { return p.id !== selectedUnitId; });
                fullConfig.badges = fullConfig.badges.filter(function(b) { return b.id !== selectedUnitId; });
                populateUnitSelect();
                renderSVG();
                activeUnitCoordsInfo.textContent = 'Đã xóa vùng khoanh của căn ' + selectedUnitId;
            }
        }

        function clearAllPolygons() {
            if (confirm('Bạn có chắc muốn XÓA TẤT CẢ khoanh vùng trên toàn bản đồ? (Thông tin và giá các căn vẫn giữ nguyên)')) {
                fullConfig.polygons = [];
                fullConfig.badges = [];
                populateUnitSelect();
                renderSVG();
                activeUnitCoordsInfo.textContent = 'Đã xóa toàn bộ khoanh vùng';
            }
        }

        function addNewUnit() {
            var newCode = prompt('Nhập mã căn mới (VD: LALA1-15 hoặc 15):');
            if (!newCode) return;
            newCode = newCode.trim();
            var newId = (currentBuilding === 'LALA1') ? newCode.replace(/^LALA1-/i, '') : (currentBuilding + '-' + newCode);
            if (fullConfig.units[newId]) {
                alert('Mã căn ' + newId + ' đã tồn tại!');
                return;
            }

            fullConfig.units[newId] = {
                id: newId,
                code: (newCode.indexOf('-') !== -1) ? newCode : (currentBuilding + '-' + newCode),
                building: currentBuilding,
                floors: 'all',
                completed: false,
                type: '2PN',
                typeLabel: '2 Phòng Ngủ',
                areaThuy: 65,
                areaTim: 70,
                balconyDir: 'Đông Nam',
                doorDir: 'Tây Bắc',
                isCorner: false,
                view: 'View nội khu',
                image: '',
                prices: {}
            };
            fullConfig.units[newId].prices[currentTier] = { som: '', td: '', vay: '' };

            selectedUnitId = newId;
            populateUnitSelect();
            selectUnit(newId);
            setTool('draw');
        }

        function deleteCurrentUnit() {
            if (!selectedUnitId || Object.keys(fullConfig.units).length <= 1) {
                alert('Không thể xóa toàn bộ căn hộ!');
                return;
            }
            if (confirm('Bạn có chắc chắn muốn xóa căn ' + selectedUnitId + ' khỏi bản đồ và bảng giá?')) {
                delete fullConfig.units[selectedUnitId];
                fullConfig.polygons = fullConfig.polygons.filter(function(p) { return p.id !== selectedUnitId; });
                fullConfig.badges = fullConfig.badges.filter(function(b) { return b.id !== selectedUnitId; });

                selectedUnitId = '';
                populateUnitSelect();
                if (selectedUnitId) selectUnit(selectedUnitId);
                renderSVG();
            }
        }

        function saveConfigToServer(customToastMsg) {
            saveBtn.disabled = true;
            if (saveBtnBottom) saveBtnBottom.disabled = true;
            if (btnCompleteSave) btnCompleteSave.disabled = true;
            saveBtn.innerHTML = '<span class="dashicons dashicons-update" style="animation: rotation 1s infinite linear;"></span> Đang lưu...';

            fetch('/wp-json/lalalay/v1/floorplan-save', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-WP-Nonce': '<?php echo wp_create_nonce( 'wp_rest' ); ?>'
                },
                body: JSON.stringify(fullConfig)
            })
            .then(function(res) { return res.json(); })
            .then(function(data) {
                saveBtn.disabled = false;
                if (saveBtnBottom) saveBtnBottom.disabled = false;
                if (btnCompleteSave) btnCompleteSave.disabled = false;
                saveBtn.innerHTML = '<span class="dashicons dashicons-saved"></span> LƯU & XUẤT BẢN WEBSITE';

                toast.textContent = customToastMsg || data.message || 'Đã lưu cấu hình và cập nhật trang hiển thị thành công!';
                toast.style.display = 'block';
                setTimeout(function() { toast.style.display = 'none'; }, 4000);
            })
            .catch(function(err) {
                saveBtn.disabled = false;
                if (saveBtnBottom) saveBtnBottom.disabled = false;
                if (btnCompleteSave) btnCompleteSave.disabled = false;
                saveBtn.innerHTML = '<span class="dashicons dashicons-saved"></span> LƯU & XUẤT BẢN WEBSITE';
                alert('Lỗi khi lưu cấu hình: ' + err);
            });
        }

        init();
    })();
    </script>
    <?php
}
