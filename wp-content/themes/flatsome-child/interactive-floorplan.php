<?php
/**
 * Interactive Floor Plan & Apartment Unit Selector for Tòa LALA 1
 * Dự án Chung cư Lalalay Residences - Bắc An Khánh
 * 
 * Shortcode: [lalalay_interactive_floorplan]
 */

defined( 'ABSPATH' ) || exit;

add_shortcode( 'lalalay_interactive_floorplan', 'lalalay_render_interactive_floorplan' );

function lalalay_render_interactive_floorplan() {
	ob_start();
	?>
<div id="llr-interactive-app" class="llr-app-wrapper">
	<!-- Top Navigation Tabs -->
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

	<!-- Filter Controls Bar -->
	<div class="llr-filter-panel">
		<div class="llr-filter-row">
			<!-- Floor Tier Selection -->
			<div class="llr-filter-group llr-tier-group">
				<label class="llr-label">Khoảng tầng:</label>
				<div class="llr-btn-group" id="llr-tier-selector">
					<button type="button" class="llr-btn-pill active" data-tier="tang_03_07">Tầng 03–07 (Quỹ Lalakey)</button>
					<button type="button" class="llr-btn-pill" data-tier="tang_08_20">Tầng 08–20 (Quỹ Thường)</button>
				</div>
			</div>

			<!-- Unit Type Filter -->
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

			<!-- Balcony Direction Filter -->
			<div class="llr-filter-group">
				<label class="llr-label" for="llr-filter-direction">Hướng ban công:</label>
				<select id="llr-filter-direction" class="llr-select">
					<option value="all">Mọi hướng ban công</option>
					<option value="Đông Nam">Đông Nam (Mát mẻ)</option>
					<option value="Tây Bắc">Tây Bắc (View nội khu)</option>
					<option value="Tây Nam">Tây Nam</option>
					<option value="Đông Bắc">Đông Bắc</option>
				</select>
			</div>

			<!-- Price Range Filter -->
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

			<!-- Corner Unit Only Checkbox -->
			<div class="llr-filter-group llr-checkbox-group">
				<label class="llr-checkbox-label">
					<input type="checkbox" id="llr-filter-corner">
					<span>Chỉ căn góc (2 mặt thoáng)</span>
				</label>
			</div>

			<!-- Search by Unit ID -->
			<div class="llr-filter-group llr-search-group">
				<input type="text" id="llr-filter-search" class="llr-input-search" placeholder="Tìm mã căn (VD: 01, 10)...">
			</div>

			<!-- Reset Filter Button -->
			<div class="llr-filter-group llr-reset-group">
				<button type="button" id="llr-btn-reset" class="llr-btn-reset" title="Đặt lại bộ lọc">
					<svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M3 12a9 9 0 1 0 9-9 9.75 9.75 0 0 0-6.74 2.74L3 8"/><path d="M3 3v5h5"/></svg>
					<span>Đặt lại</span>
				</button>
			</div>
		</div>

		<!-- Filter Status Summary -->
		<div class="llr-filter-summary">
			<span id="llr-match-count">Hiển thị <strong>14/14</strong> căn hộ phù hợp</span>
			<div class="llr-legend">
				<span class="llr-legend-item"><span class="llr-dot" style="background:#ffb300;"></span> Studio</span>
				<span class="llr-legend-item"><span class="llr-dot" style="background:#ff6f00;"></span> 1 Phòng ngủ</span>
				<span class="llr-legend-item"><span class="llr-dot" style="background:#2e7d32;"></span> 2 Phòng ngủ</span>
				<span class="llr-legend-item"><span class="llr-dot" style="background:#d84315;"></span> 3 Phòng ngủ (Góc)</span>
			</div>
		</div>
	</div>

	<!-- Main Workspace Area -->
	<div class="llr-workspace">
		<!-- TAB 1: MẶT BẰNG TẦNG TƯƠNG TÁC -->
		<div id="llr-tab-content-mat-bang" class="llr-tab-pane active">
			<div class="llr-main-grid">
				<!-- Map Container with Zoom / Pan & SVG Hotspots -->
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
							<img id="llr-floorplan-img" 
								src="https://lalalayresidences.info.vn/wp-content/uploads/2026/11/mat-bang-quy-lalakey-tang-03-07-lala1.jpg" 
								alt="Mặt bằng tầng điển hình tòa LALA 1 Lalalay Residences" />
							
							<!-- Interactive SVG Overlay Layer -->
							<svg class="llr-svg-overlay" viewBox="0 0 1024 728" preserveAspectRatio="xMidYMid meet">
								<!-- Hotspot Units -->
								<!-- Unit 03 (Corner 2PN Top-Left) -->
								<polygon class="llr-unit-poly" data-unit="03" points="126,260 226,260 226,460 126,460" />
								<!-- Unit 04 (2PN Top) -->
								<polygon class="llr-unit-poly" data-unit="04" points="226,260 297,260 297,440 226,440" />
								<!-- Unit 05 (2PN Top) -->
								<polygon class="llr-unit-poly" data-unit="05" points="297,260 369,260 369,440 297,440" />
								<!-- Unit 06 (1PN Top-Mid) -->
								<polygon class="llr-unit-poly" data-unit="06" points="438,260 502,260 502,505 438,505" />
								<!-- Unit 07 (Studio Top-Mid) -->
								<polygon class="llr-unit-poly" data-unit="07" points="502,260 552,260 552,505 502,505" />
								<!-- Unit 08 (2PN Top) -->
								<polygon class="llr-unit-poly" data-unit="08" points="552,260 622,260 622,440 552,440" />
								<!-- Unit 09 (2PN Top) -->
								<polygon class="llr-unit-poly" data-unit="09" points="622,260 692,260 692,440 622,440" />
								<!-- Unit 10 (3PN Corner Top-Right) -->
								<polygon class="llr-unit-poly" data-unit="10" points="758,260 895,260 895,445 848,505 758,505" />

								<!-- Unit 02 (3PN Corner Bottom-Left) -->
								<polygon class="llr-unit-poly" data-unit="02" points="100,520 228,520 228,705 100,705" />
								<!-- Unit 01 (2PN Bottom) -->
								<polygon class="llr-unit-poly" data-unit="01" points="228,520 335,520 335,705 228,705" />
								<!-- Unit 14 (2PN Bottom) -->
								<polygon class="llr-unit-poly" data-unit="14" points="335,520 438,520 438,705 335,705" />
								<!-- Unit 13 (1PN Bottom-Mid) -->
								<polygon class="llr-unit-poly" data-unit="13" points="438,520 503,520 503,705 438,705" />
								<!-- Unit 12 (2PN Bottom) -->
								<polygon class="llr-unit-poly" data-unit="12" points="503,520 600,520 600,705 503,705" />
								<!-- Unit 11 (3PN Corner Bottom-Right) -->
								<polygon class="llr-unit-poly" data-unit="11" points="600,520 770,520 730,705 600,705" />

								<!-- Top Badges Hotspots -->
								<rect class="llr-unit-badge-hotspot" data-unit="03" x="126" y="160" width="100" height="90" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="04" x="235" y="160" width="100" height="90" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="05" x="336" y="160" width="100" height="90" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="06" x="395" y="80" width="105" height="85" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="07" x="500" y="80" width="105" height="85" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="08" x="552" y="160" width="100" height="90" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="09" x="653" y="160" width="100" height="90" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="10" x="775" y="160" width="100" height="90" rx="8" />

								<!-- Bottom Badges Hotspots -->
								<rect class="llr-unit-badge-hotspot" data-unit="02" x="110" y="630" width="105" height="90" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="01" x="228" y="630" width="105" height="90" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="14" x="335" y="630" width="105" height="90" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="13" x="420" y="660" width="105" height="85" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="12" x="500" y="630" width="105" height="90" rx="8" />
								<rect class="llr-unit-badge-hotspot" data-unit="11" x="645" y="630" width="105" height="90" rx="8" />
							</svg>
						</div>
					</div>
					<div class="llr-map-hint">
						<svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><path d="M12 16v-4M12 8h.01"/></svg>
						<span>Bấm vào căn hộ hoặc ô giá trên mặt bằng để xem thông số và lập phiếu tính giá chi tiết.</span>
					</div>
				</div>

				<!-- Unit Details & Estimator Drawer (Right Sidebar) -->
				<div class="llr-details-col">
					<div class="llr-unit-card" id="llr-unit-card">
						<!-- Unit Header -->
						<div class="llr-card-header">
							<div class="llr-card-title-group">
								<span class="llr-card-pretitle">TÒA LALA 1 • LALALAY RESIDENCES</span>
								<h3 class="llr-card-title" id="llr-card-unit-name">Căn Hộ LALA1-02</h3>
							</div>
							<div class="llr-card-tags" id="llr-card-tags">
								<span class="llr-tag llr-tag-type" id="llr-card-type-tag">3 Phòng Ngủ</span>
								<span class="llr-tag llr-tag-corner" id="llr-card-corner-tag">Căn Góc (2 Mặt Thoáng)</span>
							</div>
						</div>

						<!-- Unit Main Price Display -->
						<div class="llr-card-price-box">
							<div class="llr-price-label">Giá bán dự kiến (gồm VAT & KPBT):</div>
							<div class="llr-price-val" id="llr-card-main-price">5.77 – 6.08 Tỷ VNĐ</div>
							<div class="llr-price-note" id="llr-card-price-note">Áp dụng theo phương án Thanh toán sớm (Chiết khấu tối đa)</div>
						</div>

						<!-- Payment Options Tabs inside card -->
						<div class="llr-card-payment-breakdown">
							<div class="llr-payment-title">Bảng giá theo từng phương án thanh toán:</div>
							<div class="llr-payment-table" id="llr-card-payment-list">
								<!-- Dynamically populated -->
							</div>
						</div>

						<!-- Unit Specs Table -->
						<div class="llr-card-specs">
							<div class="llr-spec-row">
								<span class="llr-spec-label">📐 Diện tích thông thủy:</span>
								<span class="llr-spec-val" id="llr-card-area-thuy"><strong>96.76 m²</strong></span>
							</div>
							<div class="llr-spec-row">
								<span class="llr-spec-label">📏 Diện tích tim tường:</span>
								<span class="llr-spec-val" id="llr-card-area-tim">105.2 m²</span>
							</div>
							<div class="llr-spec-row">
								<span class="llr-spec-label">🧭 Hướng ban công:</span>
								<span class="llr-spec-val" id="llr-card-balcony">Đông Nam – Tây Nam</span>
							</div>
							<div class="llr-spec-row">
								<span class="llr-spec-label">🚪 Hướng cửa chính:</span>
								<span class="llr-spec-val" id="llr-card-door">Tây Bắc</span>
							</div>
							<div class="llr-spec-row">
								<span class="llr-spec-label">🏞️ Tầm view căn hộ:</span>
								<span class="llr-spec-val" id="llr-card-view">Góc 2 mặt thoáng, hồ cảnh quan & đại lộ</span>
							</div>
							<div class="llr-spec-row">
								<span class="llr-spec-label">🔑 Tiêu chuẩn bàn giao:</span>
								<span class="llr-spec-val">Full nội thất cao cấp liền tường</span>
							</div>
						</div>

						<!-- Action Buttons -->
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

		<!-- TAB 2: SA BÀN TÒA LALA 1 (PHỐI CẢNH 3D) -->
		<div id="llr-tab-content-sa-ban" class="llr-tab-pane">
			<div class="llr-saban-wrapper">
				<div class="llr-saban-intro">
					<h3>Sa Bàn Toàn Cảnh Tòa LALA 1 – Lalalay Residences</h3>
					<p>Tòa LALA 1 là tòa căn hộ được mở bán đầu tiên với vị trí tiếp giáp trực tiếp trục Đại lộ Thăng Long, sở hữu mật độ vàng chỉ 14 căn/sàn cùng 4 thang máy tốc độ cao. Chọn khoảng tầng bên dưới để xem mặt bằng và quỹ căn mở bán:</p>
				</div>
				<div class="llr-saban-layout">
					<div class="llr-saban-image-box">
						<img src="https://lalalayresidences.info.vn/wp-content/uploads/2026/11/sa-ban-toa-lala-1-khoanh-do.jpg" alt="Sa bàn phối cảnh tòa LALA 1 được mở bán" />
						<div class="llr-saban-badge-lala1">
							<span class="llr-pulse"></span>
							<strong>TÒA LALA 1 (ĐANG MỞ BÁN ĐỢT 1)</strong>
						</div>
					</div>
					<div class="llr-saban-tiers">
						<div class="llr-tier-card" data-select-tier="tang_08_20">
							<div class="llr-tc-badge">TẦNG 08 – 20</div>
							<h4>Quỹ Căn Hộ Tiêu Chuẩn</h4>
							<p>182 căn hộ cao cấp với tầm view thoáng đãng không bị che chắn. Hỗ trợ vay ngân hàng 70% ân hạn nợ gốc & lãi suất 0%.</p>
							<div class="llr-tc-stat">
								<span>Mật độ: 14 căn/sàn</span>
								<span>Diện tích: 36.37m² – 99.8m²</span>
							</div>
							<button type="button" class="llr-tc-btn">Xem Mặt Bằng Tầng 08–20 &rarr;</button>
						</div>

						<div class="llr-tier-card featured" data-select-tier="tang_03_07">
							<div class="llr-tc-badge gold">TẦNG 03 – 07 (HOT)</div>
							<h4>Quỹ Đặc Quyền Lalakey</h4>
							<p>70 căn hộ độc bản sở hữu chính sách thanh toán siêu giãn chưa từng có, chiết khấu thanh toán sớm lên đến mức tối đa.</p>
							<div class="llr-tc-stat">
								<span>Tiến độ thanh toán siêu giãn</span>
								<span>Giá chỉ từ 2.15 tỷ/căn</span>
							</div>
							<button type="button" class="llr-tc-btn">Xem Mặt Bằng Quỹ Lalakey &rarr;</button>
						</div>

						<div class="llr-tier-card">
							<div class="llr-tc-badge">TẦNG 01 – 02</div>
							<h4>Khối Đế Tiện Ích & Shophouse</h4>
							<p>Sảnh đón tiếp chuẩn khách sạn 5 sao, trung tâm thương mại shophouse, sảnh thang máy và chuỗi tiện ích thời thượng.</p>
							<div class="llr-tc-stat">
								<span>Chiều cao trần: 4.5m – 6m</span>
								<span>Bảo vệ & Lễ tân 24/7</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- TAB 3: BẢNG CĂN CHI TIẾT DẠNG LƯỚI -->
		<div id="llr-tab-content-bang-can" class="llr-tab-pane">
			<div class="llr-grid-header">
				<h3>Danh Sách Toàn Bộ 14 Căn Hộ Tòa LALA 1</h3>
				<p>Bấm vào căn hộ bất kỳ để mở chi tiết thông số, hướng ban công và lập phiếu tính giá.</p>
			</div>
			<div class="llr-units-grid" id="llr-units-grid">
				<!-- Dynamically generated unit cards -->
			</div>
		</div>

		<!-- TAB 4: VỊ TRÍ & KẾT NỐI 3D -->
		<div id="llr-tab-content-vi-tri-3d" class="llr-tab-pane">
			<div class="llr-map-3d-wrapper">
				<div class="llr-map-3d-content">
					<div class="llr-map-visual">
						<img src="https://lalalayresidences.info.vn/wp-content/uploads/2026/11/phoi-canh-tong-the-lalalay-residences.jpg" alt="Vị trí tổng thể kết nối Lalalay Residences" />
						<div class="llr-map-loc-pin">
							<span>Chung cư Lalalay Residences</span>
						</div>
					</div>
					<div class="llr-conn-list">
						<h4>Tâm Điểm Kết Nối Phía Tây Hà Nội</h4>
						<div class="llr-conn-item">
							<div class="llr-conn-icon">🚇</div>
							<div class="llr-conn-info">
								<strong>Tuyến Metro số 5 (Văn Cao - Ngọc Khánh - Hòa Lạc)</strong>
								<span>Cách ga An Khánh chỉ 700m (3 phút di chuyển)</span>
							</div>
						</div>
						<div class="llr-conn-item">
							<div class="llr-conn-icon">🚗</div>
							<div class="llr-conn-info">
								<strong>Đường Vành đai 3.5 & Cầu Thượng Cát</strong>
								<span>Cách 500m (2 phút kết nối Hà Đông - Bắc Từ Liêm)</span>
							</div>
						</div>
						<div class="llr-conn-item">
							<div class="llr-conn-icon">🏢</div>
							<div class="llr-conn-info">
								<strong>Trung tâm Hội nghị Quốc gia & Keangnam Landmark 72</strong>
								<span>10 phút di chuyển thẳng Đại lộ Thăng Long</span>
							</div>
						</div>
						<div class="llr-conn-item">
							<div class="llr-conn-icon">🏟️</div>
							<div class="llr-conn-info">
								<strong>Khu liên hợp Thể thao Quốc gia Mỹ Đình</strong>
								<span>12 phút di chuyển qua đường Lê Trọng Tấn</span>
							</div>
						</div>
						<div class="llr-conn-item">
							<div class="llr-conn-icon">✈️</div>
							<div class="llr-conn-info">
								<strong>Sân bay Quốc tế Nội Bài</strong>
								<span>35 phút di chuyển qua trục Vành đai 3 hoặc Vành đai 3.5</span>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<!-- Sticky Bottom Action Bar for Mobile -->
	<div class="llr-mobile-sticky-bar" id="llr-mobile-sticky-bar">
		<div class="llr-msb-info">
			<strong id="llr-msb-unit-title">Căn LALA1-02 (3PN)</strong>
			<span id="llr-msb-unit-price">5.77 – 6.08 Tỷ</span>
		</div>
		<button type="button" class="llr-msb-btn" id="llr-msb-btn-calc">LẬP PHIẾU TÍNH GIÁ</button>
	</div>

	<!-- Lead Capture Form Section (Auto Populated when user clicks CTA) -->
	<div id="llr-form-section" class="llr-form-section">
		<div class="llr-form-inner">
			<div class="llr-form-heading">
				<span class="llr-form-subtitle">PHIẾU TÍNH GIÁ & ĐĂNG KÝ BẢNG HÀNG TRỰC TIẾP CHỦ ĐẦU TƯ</span>
				<h2>Lập Phiếu Tính Giá Căn Hộ <span id="llr-selected-unit-display">LALA1-02</span></h2>
				<p>Hệ thống sẽ tự động tổng hợp bảng dòng tiền chi tiết, chính sách chiết khấu và tiến độ đóng tiền cho căn hộ bạn đã chọn.</p>
			</div>
			
			<div class="llr-form-box">
				<?php echo do_shortcode( '[contact-form-7 id="10" title="Đăng ký nhận bảng giá"]' ); ?>
			</div>
		</div>
	</div>
</div>

<script>
(function() {
	// Comprehensive Unit Database for Tòa LALA 1
	var unitsData = {
		'01': {
			id: '01',
			code: 'LALA1-01',
			type: '2PN',
			typeLabel: '2 Phòng Ngủ',
			areaThuy: 68.97,
			areaTim: 74.5,
			balconyDir: 'Đông Nam',
			doorDir: 'Tây Bắc',
			isCorner: false,
			view: 'Công viên nội khu & Đại lộ Thăng Long',
			prices: {
				tang_03_07: {
					sg: '4.15 – 4.55 tỷ',
					som: '4.04 – 4.43 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '4.32 – 4.72 tỷ',
					som: '4.02 – 4.39 tỷ',
					vay: '4.72 – 5.15 tỷ'
				}
			}
		},
		'02': {
			id: '02',
			code: 'LALA1-02',
			type: '3PN',
			typeLabel: '3 Phòng Ngủ',
			areaThuy: 96.76,
			areaTim: 105.2,
			balconyDir: 'Đông Nam – Tây Nam',
			doorDir: 'Tây Bắc',
			isCorner: true,
			view: 'Căn góc 2 mặt thoáng, hồ cảnh quan & quảng trường',
			prices: {
				tang_03_07: {
					sg: '5.91 – 6.23 tỷ',
					som: '5.77 – 6.08 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '6.15 – 6.48 tỷ',
					som: '5.73 – 6.03 tỷ',
					vay: '6.72 – 7.06 tỷ'
				}
			}
		},
		'03': {
			id: '03',
			code: 'LALA1-03',
			type: '2PN',
			typeLabel: '2 Phòng Ngủ',
			areaThuy: 79.76,
			areaTim: 86.8,
			balconyDir: 'Tây Bắc – Tây Nam',
			doorDir: 'Đông Nam',
			isCorner: true,
			view: 'Căn góc view nội khu xanh mát & công viên',
			prices: {
				tang_03_07: {
					sg: '4.75 – 4.96 tỷ',
					som: '4.63 – 4.84 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '5.00 – 5.22 tỷ',
					som: '4.65 – 4.86 tỷ',
					vay: '5.46 – 5.69 tỷ'
				}
			}
		},
		'04': {
			id: '04',
			code: 'LALA1-04',
			type: '2PN',
			typeLabel: '2 Phòng Ngủ',
			areaThuy: 68.89,
			areaTim: 74.2,
			balconyDir: 'Tây Bắc',
			doorDir: 'Đông Nam',
			isCorner: false,
			view: 'Vườn hoa nội khu & sân chơi trẻ em',
			prices: {
				tang_03_07: {
					sg: '3.85 – 4.12 tỷ',
					som: '3.75 – 4.02 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '4.07 – 4.43 tỷ',
					som: '3.78 – 4.12 tỷ',
					vay: '4.44 – 4.82 tỷ'
				}
			}
		},
		'05': {
			id: '05',
			code: 'LALA1-05',
			type: '2PN',
			typeLabel: '2 Phòng Ngủ',
			areaThuy: 68.89,
			areaTim: 74.2,
			balconyDir: 'Tây Bắc',
			doorDir: 'Đông Nam',
			isCorner: false,
			view: 'Vườn hoa nội khu & sân chơi trẻ em',
			prices: {
				tang_03_07: {
					sg: '3.85 – 4.12 tỷ',
					som: '3.75 – 4.02 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '4.07 – 4.43 tỷ',
					som: '3.78 – 4.12 tỷ',
					vay: '4.44 – 4.82 tỷ'
				}
			}
		},
		'06': {
			id: '06',
			code: 'LALA1-06',
			type: '1PN',
			typeLabel: '1 Phòng Ngủ',
			areaThuy: 43.80,
			areaTim: 47.9,
			balconyDir: 'Tây Bắc',
			doorDir: 'Đông Nam',
			isCorner: false,
			view: 'Vườn cảnh quan trung tâm resort',
			prices: {
				tang_03_07: {
					sg: '2.55 – 2.67 tỷ',
					som: '2.49 – 2.61 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '2.69 – 2.87 tỷ',
					som: '2.50 – 2.67 tỷ',
					vay: '2.93 – 3.13 tỷ'
				}
			}
		},
		'07': {
			id: '07',
			code: 'LALA1-07',
			type: 'Studio',
			typeLabel: 'Studio',
			areaThuy: 36.37,
			areaTim: 40.2,
			balconyDir: 'Tây Bắc',
			doorDir: 'Đông Nam',
			isCorner: false,
			view: 'Vườn cảnh quan trung tâm resort',
			prices: {
				tang_03_07: {
					sg: '2.21 – 2.30 tỷ',
					som: '2.15 – 2.25 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '2.32 – 2.47 tỷ',
					som: '2.16 – 2.29 tỷ',
					vay: '2.53 – 2.69 tỷ'
				}
			}
		},
		'08': {
			id: '08',
			code: 'LALA1-08',
			type: '2PN',
			typeLabel: '2 Phòng Ngủ',
			areaThuy: 68.97,
			areaTim: 74.5,
			balconyDir: 'Tây Bắc',
			doorDir: 'Đông Nam',
			isCorner: false,
			view: 'Quảng trường ánh sáng & tiện ích ngoài trời',
			prices: {
				tang_03_07: {
					sg: '3.86 – 4.12 tỷ',
					som: '3.76 – 4.02 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '4.08 – 4.43 tỷ',
					som: '3.79 – 4.12 tỷ',
					vay: '4.44 – 4.83 tỷ'
				}
			}
		},
		'09': {
			id: '09',
			code: 'LALA1-09',
			type: '2PN',
			typeLabel: '2 Phòng Ngủ',
			areaThuy: 68.97,
			areaTim: 74.5,
			balconyDir: 'Tây Bắc',
			doorDir: 'Đông Nam',
			isCorner: false,
			view: 'Quảng trường ánh sáng & tiện ích ngoài trời',
			prices: {
				tang_03_07: {
					sg: '3.86 – 4.12 tỷ',
					som: '3.76 – 4.02 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '4.08 – 4.43 tỷ',
					som: '3.79 – 4.12 tỷ',
					vay: '4.44 – 4.83 tỷ'
				}
			}
		},
		'10': {
			id: '10',
			code: 'LALA1-10',
			type: '3PN',
			typeLabel: '3 Phòng Ngủ',
			areaThuy: 99.45,
			areaTim: 108.5,
			balconyDir: 'Đông Bắc – Tây Bắc',
			doorDir: 'Tây Nam',
			isCorner: true,
			view: 'Góc Panorama đại lộ & vườn thượng uyển',
			prices: {
				tang_03_07: {
					sg: '6.13 – 6.66 tỷ',
					som: '5.98 – 6.49 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '6.43 – 6.93 tỷ',
					som: '5.98 – 6.44 tỷ',
					vay: '7.01 – 7.55 tỷ'
				}
			}
		},
		'11': {
			id: '11',
			code: 'LALA1-11',
			type: '3PN',
			typeLabel: '3 Phòng Ngủ',
			areaThuy: 99.80,
			areaTim: 108.9,
			balconyDir: 'Đông Nam – Đông Bắc',
			doorDir: 'Tây Bắc',
			isCorner: true,
			view: 'Căn góc Đông Nam mát mẻ view thẳng Đại lộ',
			prices: {
				tang_03_07: {
					sg: '6.15 – 6.69 tỷ',
					som: '6.00 – 6.52 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '6.46 – 6.96 tỷ',
					som: '6.00 – 6.47 tỷ',
					vay: '7.04 – 7.57 tỷ'
				}
			}
		},
		'12': {
			id: '12',
			code: 'LALA1-12',
			type: '2PN',
			typeLabel: '2 Phòng Ngủ',
			areaThuy: 70.00,
			areaTim: 75.8,
			balconyDir: 'Đông Nam',
			doorDir: 'Tây Bắc',
			isCorner: false,
			view: 'Ban công Đông Nam mát mẻ, view thoáng đại lộ',
			prices: {
				tang_03_07: {
					sg: '4.21 – 4.61 tỷ',
					som: '4.10 – 4.49 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '4.39 – 4.79 tỷ',
					som: '4.08 – 4.46 tỷ',
					vay: '4.79 – 5.22 tỷ'
				}
			}
		},
		'13': {
			id: '13',
			code: 'LALA1-13',
			type: '1PN',
			typeLabel: '1 Phòng Ngủ',
			areaThuy: 43.69,
			areaTim: 47.8,
			balconyDir: 'Đông Nam',
			doorDir: 'Tây Bắc',
			isCorner: false,
			view: 'Ban công Đông Nam mát mẻ, view thoáng đại lộ',
			prices: {
				tang_03_07: {
					sg: '2.69 – 2.84 tỷ',
					som: '2.63 – 2.77 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '2.81 – 2.95 tỷ',
					som: '2.61 – 2.74 tỷ',
					vay: '3.06 – 3.22 tỷ'
				}
			}
		},
		'14': {
			id: '14',
			code: 'LALA1-14',
			type: '2PN',
			typeLabel: '2 Phòng Ngủ',
			areaThuy: 68.96,
			areaTim: 74.5,
			balconyDir: 'Đông Nam',
			doorDir: 'Tây Bắc',
			isCorner: false,
			view: 'Ban công Đông Nam mát mẻ, view thoáng đại lộ',
			prices: {
				tang_03_07: {
					sg: '4.14 – 4.54 tỷ',
					som: '4.04 – 4.43 tỷ',
					vay: 'Chính sách riêng'
				},
				tang_08_20: {
					td: '4.32 – 4.72 tỷ',
					som: '4.02 – 4.39 tỷ',
					vay: '4.72 – 5.14 tỷ'
				}
			}
		}
	};

	var currentTier = 'tang_03_07';
	var selectedUnitId = '02';
	var zoomScale = 1;

	var floorImages = {
		'tang_03_07': 'https://lalalayresidences.info.vn/wp-content/uploads/2026/11/mat-bang-quy-lalakey-tang-03-07-lala1.jpg',
		'tang_08_20': 'https://lalalayresidences.info.vn/wp-content/uploads/2026/11/mat-bang-quy-thuong-tang-08-20-lala1.jpg'
	};

	var floorTitles = {
		'tang_03_07': 'Tầng 03–07: Quỹ Lalakey (Tiến độ siêu giãn & Giá ưu đãi đợt 1)',
		'tang_08_20': 'Tầng 08–20: Quỹ Thường (Hỗ trợ vay 70% lãi suất 0%)'
	};

	// DOM Elements
	var tabButtons = document.querySelectorAll('.llr-tab-btn');
	var tabPanes = document.querySelectorAll('.llr-tab-pane');
	var tierButtons = document.querySelectorAll('#llr-tier-selector button');
	var floorImg = document.getElementById('llr-floorplan-img');
	var tierBadge = document.getElementById('llr-current-tier-badge');
	var filterType = document.getElementById('llr-filter-type');
	var filterDirection = document.getElementById('llr-filter-direction');
	var filterPrice = document.getElementById('llr-filter-price');
	var filterCorner = document.getElementById('llr-filter-corner');
	var filterSearch = document.getElementById('llr-filter-search');
	var btnReset = document.getElementById('llr-btn-reset');
	var matchCountSpan = document.getElementById('llr-match-count');
	var unitPolys = document.querySelectorAll('.llr-unit-poly, .llr-unit-badge-hotspot');
	var unitsGridContainer = document.getElementById('llr-units-grid');

	// Tab Switching
	tabButtons.forEach(function(btn) {
		btn.addEventListener('click', function() {
			tabButtons.forEach(function(b) { b.classList.remove('active'); });
			tabPanes.forEach(function(p) { p.classList.remove('active'); });
			btn.classList.add('active');
			var tabId = btn.getAttribute('data-tab');
			var targetPane = document.getElementById('llr-tab-content-' + tabId);
			if (targetPane) targetPane.classList.add('active');
		});
	});

	// Sa ban tier select
	document.querySelectorAll('[data-select-tier]').forEach(function(el) {
		el.addEventListener('click', function() {
			var tier = el.getAttribute('data-select-tier');
			switchTier(tier);
			// Switch to tab mat-bang
			tabButtons[0].click();
		});
	});

	// Tier Switcher
	function switchTier(tier) {
		currentTier = tier;
		tierButtons.forEach(function(btn) {
			if (btn.getAttribute('data-tier') === tier) {
				btn.classList.add('active');
			} else {
				btn.classList.remove('active');
			}
		});
		if (floorImg && floorImages[tier]) {
			floorImg.src = floorImages[tier];
		}
		if (tierBadge && floorTitles[tier]) {
			tierBadge.textContent = floorTitles[tier];
		}
		updateUnitDetails(selectedUnitId);
		renderUnitsGrid();
		applyFilters();
	}

	tierButtons.forEach(function(btn) {
		btn.addEventListener('click', function() {
			var tier = btn.getAttribute('data-tier');
			switchTier(tier);
		});
	});

	// Zoom Controls
	var mapCanvas = document.getElementById('llr-map-canvas');
	document.getElementById('llr-zoom-in').addEventListener('click', function() {
		zoomScale = Math.min(zoomScale + 0.25, 2.2);
		mapCanvas.style.transform = 'scale(' + zoomScale + ')';
	});
	document.getElementById('llr-zoom-out').addEventListener('click', function() {
		zoomScale = Math.max(zoomScale - 0.25, 0.8);
		mapCanvas.style.transform = 'scale(' + zoomScale + ')';
	});
	document.getElementById('llr-zoom-reset').addEventListener('click', function() {
		zoomScale = 1;
		mapCanvas.style.transform = 'scale(1)';
	});

	// Select Unit Function
	function selectUnit(unitId, scrollIntoView) {
		if (!unitsData[unitId]) return;
		selectedUnitId = unitId;

		// Highlight SVG
		unitPolys.forEach(function(el) {
			if (el.getAttribute('data-unit') === unitId) {
				el.classList.add('selected');
			} else {
				el.classList.remove('selected');
			}
		});

		// Highlight in Grid
		document.querySelectorAll('.llr-grid-card').forEach(function(card) {
			if (card.getAttribute('data-unit') === unitId) {
				card.classList.add('selected');
			} else {
				card.classList.remove('selected');
			}
		});

		updateUnitDetails(unitId);

		if (scrollIntoView && window.innerWidth <= 992) {
			var cardEl = document.getElementById('llr-unit-card');
			if (cardEl) {
				cardEl.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
			}
		}
	}

	// Update Detail Drawer
	function updateUnitDetails(unitId) {
		var u = unitsData[unitId];
		if (!u) return;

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

		var tierPrices = u.prices[currentTier] || {};

		nameEl.textContent = 'Căn Hộ ' + u.code;
		typeTag.textContent = u.typeLabel;
		if (u.isCorner) {
			cornerTag.style.display = 'inline-block';
			cornerTag.textContent = 'Căn Góc (2 Mặt Thoáng)';
		} else {
			cornerTag.style.display = 'none';
		}

		areaThuyEl.innerHTML = '<strong>' + u.areaThuy + ' m²</strong>';
		areaTimEl.textContent = u.areaTim + ' m²';
		balconyEl.textContent = u.balconyDir;
		doorEl.textContent = u.doorDir;
		viewEl.textContent = u.view;
		if (formUnitDisplay) formUnitDisplay.textContent = u.code;

		// Pricing according to tier
		var paymentHtml = '';
		if (currentTier === 'tang_03_07') {
			mainPriceEl.textContent = tierPrices.som + ' VNĐ';
			priceNoteEl.textContent = 'Giá Quỹ Lalakey (Tầng 03–07) theo phương án Thanh toán sớm (Đã gồm VAT & KPBT)';
			paymentHtml += '<div class="llr-pay-row"><span class="llr-pay-name">⚡ Tiến độ siêu giãn:</span><strong class="llr-pay-val">' + tierPrices.sg + '</strong></div>';
			paymentHtml += '<div class="llr-pay-row highlight"><span class="llr-pay-name">💰 Thanh toán sớm (Tối ưu):</span><strong class="llr-pay-val">' + tierPrices.som + '</strong></div>';
		} else {
			mainPriceEl.textContent = tierPrices.som + ' VNĐ';
			priceNoteEl.textContent = 'Giá Quỹ Thường (Tầng 08–20) theo phương án Thanh toán sớm (Đã gồm VAT & KPBT)';
			paymentHtml += '<div class="llr-pay-row"><span class="llr-pay-name">📅 Tiến độ chuẩn:</span><strong class="llr-pay-val">' + tierPrices.td + '</strong></div>';
			paymentHtml += '<div class="llr-pay-row highlight"><span class="llr-pay-name">💰 Thanh toán sớm (Chiết khấu):</span><strong class="llr-pay-val">' + tierPrices.som + '</strong></div>';
			paymentHtml += '<div class="llr-pay-row"><span class="llr-pay-name">🏦 Vay 70% HTLS 0%:</span><strong class="llr-pay-val">' + tierPrices.vay + '</strong></div>';
		}
		paymentListEl.innerHTML = paymentHtml;

		if (msbTitle) msbTitle.textContent = u.code + ' (' + u.type + ' • ' + u.areaThuy + 'm²)';
		if (msbPrice) msbPrice.textContent = 'Từ ' + tierPrices.som;
	}

	// Filter Logic
	function applyFilters() {
		var fType = filterType.value;
		var fDir = filterDirection.value;
		var fPrice = filterPrice.value;
		var fCorner = filterCorner.checked;
		var fSearch = filterSearch.value.trim().toLowerCase();

		var matchCount = 0;

		Object.keys(unitsData).forEach(function(uid) {
			var u = unitsData[uid];
			var match = true;

			// Type
			if (fType !== 'all' && u.type !== fType) match = false;

			// Direction
			if (fDir !== 'all' && u.balconyDir.indexOf(fDir) === -1) match = false;

			// Corner
			if (fCorner && !u.isCorner) match = false;

			// Search
			if (fSearch) {
				if (u.id.indexOf(fSearch) === -1 && u.code.toLowerCase().indexOf(fSearch) === -1) {
					match = false;
				}
			}

			// Price filter estimation
			if (fPrice !== 'all') {
				var pSom = parseFloat(u.prices[currentTier].som.replace(',', '.'));
				if (fPrice === 'under_3' && pSom >= 3) match = false;
				if (fPrice === '3_5' && (pSom < 3 || pSom > 5)) match = false;
				if (fPrice === '5_7' && (pSom < 5 || pSom > 7)) match = false;
				if (fPrice === 'above_7' && pSom <= 7) match = false;
			}

			// Update SVG elements matching state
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

			// Update Grid Card matching state
			var cardEl = document.querySelector('.llr-grid-card[data-unit="' + uid + '"]');
			if (cardEl) {
				if (match) {
					cardEl.style.display = 'flex';
				} else {
					cardEl.style.display = 'none';
				}
			}

			if (match) matchCount++;
		});

		matchCountSpan.innerHTML = 'Hiển thị <strong>' + matchCount + '/14</strong> căn hộ phù hợp';
	}

	// Render Unit Grid Cards for Tab 3
	function renderUnitsGrid() {
		if (!unitsGridContainer) return;
		var html = '';
		Object.keys(unitsData).forEach(function(uid) {
			var u = unitsData[uid];
			var p = u.prices[currentTier] || {};
			var isSel = (uid === selectedUnitId) ? ' selected' : '';
			var cornerBadge = u.isCorner ? '<span class="llr-badge-corner-card">Căn góc</span>' : '';
			var typeClass = 'type-' + u.type.toLowerCase();

			html += '<div class="llr-grid-card ' + typeClass + isSel + '" data-unit="' + uid + '">';
			html += '  <div class="llr-gc-header">';
			html += '    <span class="llr-gc-code">' + u.code + '</span>';
			html += '    <span class="llr-gc-type">' + u.typeLabel + '</span>';
			html += '  </div>';
			html += '  ' + cornerBadge;
			html += '  <div class="llr-gc-body">';
			html += '    <div class="llr-gc-metric"><span>Thông thủy:</span> <strong>' + u.areaThuy + ' m²</strong></div>';
			html += '    <div class="llr-gc-metric"><span>Ban công:</span> <strong>' + u.balconyDir + '</strong></div>';
			html += '    <div class="llr-gc-metric"><span>Tầm view:</span> <span>' + u.view + '</span></div>';
			html += '  </div>';
			html += '  <div class="llr-gc-footer">';
			html += '    <div class="llr-gc-price-box">';
			html += '      <span class="llr-gc-p-lbl">Giá sớm từ:</span>';
			html += '      <strong class="llr-gc-p-val">' + p.som + '</strong>';
			html += '    </div>';
			html += '    <button type="button" class="llr-gc-btn">Chọn căn &rarr;</button>';
			html += '  </div>';
			html += '</div>';
		});
		unitsGridContainer.innerHTML = html;

		// Bind events for newly rendered cards
		document.querySelectorAll('.llr-grid-card').forEach(function(card) {
			card.addEventListener('click', function() {
				var uid = card.getAttribute('data-unit');
				selectUnit(uid, true);
				tabButtons[0].click(); // Switch to floor plan
			});
		});
	}

	// SVG Polygon Click Events
	unitPolys.forEach(function(el) {
		el.addEventListener('click', function() {
			var uid = el.getAttribute('data-unit');
			selectUnit(uid, true);
		});
		el.addEventListener('mouseenter', function() {
			var uid = el.getAttribute('data-unit');
			unitPolys.forEach(function(p) {
				if (p.getAttribute('data-unit') === uid) p.classList.add('hovered');
			});
		});
		el.addEventListener('mouseleave', function() {
			unitPolys.forEach(function(p) { p.classList.remove('hovered'); });
		});
	});

	// Filter change events
	filterType.addEventListener('change', applyFilters);
	filterDirection.addEventListener('change', applyFilters);
	filterPrice.addEventListener('change', applyFilters);
	filterCorner.addEventListener('change', applyFilters);
	filterSearch.addEventListener('input', applyFilters);

	btnReset.addEventListener('click', function() {
		filterType.value = 'all';
		filterDirection.value = 'all';
		filterPrice.value = 'all';
		filterCorner.checked = false;
		filterSearch.value = '';
		applyFilters();
	});

	// Lead Form Auto-populate & Smooth Scroll
	function scrollToFormAndPopulate() {
		var u = unitsData[selectedUnitId];
		var formSec = document.getElementById('llr-form-section');
		if (!formSec || !u) return;

		var tierName = (currentTier === 'tang_03_07') ? 'Quỹ Lalakey Tầng 03–07' : 'Quỹ Thường Tầng 08–20';
		var priceStr = u.prices[currentTier].som;

		// Auto fill CF7 fields
		document.querySelectorAll('.wpcf7-form').forEach(function(form) {
			var noteField = form.querySelector('textarea[name="ghi_chu"], textarea[name="your-message"]');
			var unitField = form.querySelector('input[name="ma_can"]');
			var priceField = form.querySelector('input[name="gia_du_kien"]');

			var noteText = 'Khách quan tâm căn: ' + u.code + ' (' + u.typeLabel + ' - ' + u.areaThuy + 'm²), ' + tierName + ', Giá dự kiến: ' + priceStr + ', Hướng ban công: ' + u.balconyDir;

			if (unitField) unitField.value = u.code + ' (' + tierName + ')';
			if (priceField) priceField.value = priceStr;
			if (noteField && (!noteField.value || noteField.value.indexOf('Khách quan tâm') === -1)) {
				noteField.value = noteText;
			}
		});

		formSec.scrollIntoView({ behavior: 'smooth', block: 'start' });
	}

	document.getElementById('llr-btn-quote-unit').addEventListener('click', scrollToFormAndPopulate);
	var msbBtn = document.getElementById('llr-msb-btn-calc');
	if (msbBtn) msbBtn.addEventListener('click', scrollToFormAndPopulate);

	// Initialize
	renderUnitsGrid();
	selectUnit('02', false);
	applyFilters();
})();
</script>

<style>
/* App Styling - Lalalay Residences Luxury Dark & Gold */
.llr-app-wrapper {
	font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
	color: #1e293b;
	background: #f8fafc;
	border-radius: 16px;
	overflow: hidden;
	box-shadow: 0 10px 40px rgba(0,0,0,0.06);
	margin: 24px 0 40px;
}

/* Nav Tabs */
.llr-nav-tabs {
	display: flex;
	background: #080e18;
	border-bottom: 2px solid #c59b27;
	overflow-x: auto;
	scrollbar-width: none;
}
.llr-nav-tabs::-webkit-scrollbar { display: none; }
.llr-tab-btn {
	flex: 1;
	min-width: 170px;
	display: flex;
	align-items: center;
	justify-content: center;
	gap: 8px;
	padding: 16px 20px;
	background: transparent;
	border: none;
	color: #94a3b8;
	font-size: 14px;
	font-weight: 600;
	cursor: pointer;
	transition: all 0.25s ease;
	border-bottom: 3px solid transparent;
}
.llr-tab-btn:hover {
	color: #f1f5f9;
	background: rgba(197, 155, 39, 0.1);
}
.llr-tab-btn.active {
	color: #ffffff;
	background: rgba(197, 155, 39, 0.2);
	border-bottom-color: #c59b27;
}
.llr-tab-btn svg { stroke: currentColor; }

/* Filter Panel */
.llr-filter-panel {
	background: #ffffff;
	border-bottom: 1px solid #e2e8f0;
	padding: 18px 24px;
}
.llr-filter-row {
	display: flex;
	flex-wrap: wrap;
	gap: 14px;
	align-items: center;
}
.llr-filter-group {
	display: flex;
	align-items: center;
	gap: 8px;
}
.llr-label {
	font-size: 13px;
	font-weight: 600;
	color: #475569;
	white-space: nowrap;
	margin: 0;
}
.llr-select, .llr-input-search {
	padding: 8px 12px;
	font-size: 13px;
	border: 1px solid #cbd5e1;
	border-radius: 8px;
	background: #ffffff;
	color: #1e293b;
	outline: none;
	transition: border-color 0.2s;
}
.llr-select:focus, .llr-input-search:focus {
	border-color: #c59b27;
	box-shadow: 0 0 0 3px rgba(197, 155, 39, 0.15);
}
.llr-btn-group {
	display: inline-flex;
	background: #f1f5f9;
	border-radius: 8px;
	padding: 3px;
	gap: 2px;
}
.llr-btn-pill {
	border: none;
	background: transparent;
	padding: 6px 14px;
	font-size: 12px;
	font-weight: 600;
	color: #475569;
	border-radius: 6px;
	cursor: pointer;
	transition: all 0.2s;
}
.llr-btn-pill.active {
	background: #c59b27;
	color: #ffffff;
	box-shadow: 0 2px 6px rgba(197, 155, 39, 0.3);
}
.llr-checkbox-label {
	display: flex;
	align-items: center;
	gap: 6px;
	font-size: 13px;
	font-weight: 600;
	color: #1e293b;
	cursor: pointer;
}
.llr-checkbox-label input { accent-color: #c59b27; }
.llr-btn-reset {
	display: flex;
	align-items: center;
	gap: 6px;
	padding: 8px 14px;
	background: #f1f5f9;
	border: 1px solid #e2e8f0;
	border-radius: 8px;
	font-size: 13px;
	font-weight: 600;
	color: #64748b;
	cursor: pointer;
	transition: all 0.2s;
}
.llr-btn-reset:hover {
	background: #e2e8f0;
	color: #0f172a;
}
.llr-filter-summary {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-top: 14px;
	padding-top: 12px;
	border-top: 1px dashed #e2e8f0;
	font-size: 13px;
	color: #64748b;
}
.llr-legend {
	display: flex;
	gap: 16px;
	align-items: center;
}
.llr-legend-item {
	display: inline-flex;
	align-items: center;
	gap: 6px;
	font-size: 12px;
	font-weight: 500;
}
.llr-dot {
	width: 10px;
	height: 10px;
	border-radius: 50%;
	display: inline-block;
}

/* Workspace & Panes */
.llr-workspace {
	padding: 24px;
}
.llr-tab-pane {
	display: none;
}
.llr-tab-pane.active {
	display: block;
}

/* Grid Layout for Tab 1 */
.llr-main-grid {
	display: grid;
	grid-template-columns: 1fr 380px;
	gap: 24px;
	align-items: start;
}
@media (max-width: 1024px) {
	.llr-main-grid {
		grid-template-columns: 1fr;
	}
}

/* Map Column */
.llr-map-col {
	background: #ffffff;
	border: 1px solid #e2e8f0;
	border-radius: 12px;
	padding: 16px;
	box-shadow: 0 4px 16px rgba(0,0,0,0.03);
}
.llr-map-toolbar {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 12px;
}
.llr-tier-badge {
	display: inline-block;
	background: #080e18;
	color: #c59b27;
	font-weight: 700;
	font-size: 13px;
	padding: 6px 14px;
	border-radius: 6px;
	border-left: 3px solid #c59b27;
}
.llr-zoom-controls {
	display: flex;
	gap: 4px;
}
.llr-zoom-controls button {
	width: 32px;
	height: 32px;
	border: 1px solid #cbd5e1;
	background: #ffffff;
	border-radius: 6px;
	cursor: pointer;
	font-weight: bold;
	color: #334155;
	display: flex;
	align-items: center;
	justify-content: center;
	transition: all 0.2s;
}
.llr-zoom-controls button#llr-zoom-reset { width: auto; padding: 0 8px; font-size: 11px; }
.llr-zoom-controls button:hover {
	background: #f1f5f9;
	border-color: #c59b27;
	color: #c59b27;
}

.llr-map-viewport {
	overflow: auto;
	border-radius: 8px;
	background: #faf7f2;
	position: relative;
	max-height: 720px;
}
.llr-map-canvas {
	position: relative;
	transform-origin: top left;
	transition: transform 0.2s ease-out;
	width: 100%;
}
.llr-map-canvas img {
	display: block;
	width: 100%;
	height: auto;
	pointer-events: none;
	user-select: none;
}
.llr-svg-overlay {
	position: absolute;
	top: 0;
	left: 0;
	width: 100%;
	height: 100%;
	pointer-events: auto;
}
.llr-unit-poly {
	fill: rgba(197, 155, 39, 0.08);
	stroke: transparent;
	stroke-width: 2;
	cursor: pointer;
	transition: all 0.25s ease;
}
.llr-unit-poly:hover, .llr-unit-poly.hovered {
	fill: rgba(197, 155, 39, 0.45);
	stroke: #c59b27;
	stroke-width: 3;
}
.llr-unit-poly.selected {
	fill: rgba(197, 155, 39, 0.6);
	stroke: #d84315;
	stroke-width: 3.5;
	filter: drop-shadow(0 0 6px rgba(216, 67, 21, 0.6));
}
.llr-unit-poly.filtered-out {
	opacity: 0.15;
	pointer-events: none;
}
.llr-unit-poly.match-filter {
	stroke: #2e7d32;
	stroke-width: 2;
	stroke-dasharray: 4;
}

.llr-unit-badge-hotspot {
	fill: transparent;
	cursor: pointer;
	stroke: transparent;
	stroke-width: 2;
	transition: all 0.2s ease;
}
.llr-unit-badge-hotspot:hover, .llr-unit-badge-hotspot.hovered {
	stroke: #c59b27;
	stroke-width: 3;
	fill: rgba(197, 155, 39, 0.2);
}
.llr-unit-badge-hotspot.selected {
	stroke: #d84315;
	stroke-width: 3.5;
	fill: rgba(216, 67, 21, 0.2);
}
.llr-unit-badge-hotspot.filtered-out {
	opacity: 0.2;
}

.llr-map-hint {
	display: flex;
	align-items: center;
	gap: 8px;
	font-size: 12px;
	color: #64748b;
	margin-top: 10px;
}

/* Unit Details Card */
.llr-unit-card {
	background: #ffffff;
	border: 1px solid #e2e8f0;
	border-radius: 14px;
	padding: 24px;
	box-shadow: 0 6px 24px rgba(0,0,0,0.06);
	position: sticky;
	top: 20px;
}
.llr-card-pretitle {
	font-size: 11px;
	font-weight: 700;
	letter-spacing: 1px;
	color: #c59b27;
	text-transform: uppercase;
}
.llr-card-title {
	font-size: 24px;
	font-weight: 800;
	color: #080e18;
	margin: 4px 0 10px;
}
.llr-card-tags {
	display: flex;
	flex-wrap: wrap;
	gap: 6px;
	margin-bottom: 16px;
}
.llr-tag {
	font-size: 11px;
	font-weight: 700;
	padding: 4px 10px;
	border-radius: 20px;
}
.llr-tag-type {
	background: #080e18;
	color: #ffffff;
}
.llr-tag-corner {
	background: #fee2e2;
	color: #b91c1c;
	border: 1px solid #fca5a5;
}

.llr-card-price-box {
	background: linear-gradient(135deg, #080e18, #16243b);
	border-radius: 10px;
	padding: 16px;
	color: #ffffff;
	margin-bottom: 18px;
	border: 1px solid #c59b27;
}
.llr-price-label {
	font-size: 12px;
	color: #94a3b8;
	margin-bottom: 4px;
}
.llr-price-val {
	font-size: 22px;
	font-weight: 800;
	color: #c59b27;
	line-height: 1.2;
}
.llr-price-note {
	font-size: 11px;
	color: #cbd5e1;
	margin-top: 6px;
}

.llr-card-payment-breakdown {
	background: #f8fafc;
	border: 1px solid #e2e8f0;
	border-radius: 10px;
	padding: 14px;
	margin-bottom: 18px;
}
.llr-payment-title {
	font-size: 12px;
	font-weight: 700;
	color: #334155;
	margin-bottom: 8px;
	text-transform: uppercase;
}
.llr-pay-row {
	display: flex;
	justify-content: space-between;
	align-items: center;
	padding: 6px 0;
	font-size: 12px;
	border-bottom: 1px solid #e2e8f0;
}
.llr-pay-row:last-child { border-bottom: none; }
.llr-pay-row.highlight {
	color: #b45309;
	font-weight: 700;
}
.llr-pay-row.highlight .llr-pay-val {
	color: #b45309;
}

.llr-card-specs {
	border-top: 1px solid #e2e8f0;
	padding-top: 14px;
	margin-bottom: 20px;
}
.llr-spec-row {
	display: flex;
	justify-content: space-between;
	font-size: 13px;
	padding: 7px 0;
	border-bottom: 1px dashed #f1f5f9;
}
.llr-spec-label {
	color: #64748b;
}
.llr-spec-val {
	color: #0f172a;
	text-align: right;
	max-width: 55%;
}

.llr-card-actions {
	display: flex;
	flex-direction: column;
	gap: 10px;
}
.llr-btn-cta {
	display: flex;
	align-items: center;
	justify-content: center;
	gap: 8px;
	background: linear-gradient(135deg, #c59b27, #dfa21a);
	color: #ffffff;
	font-size: 14px;
	font-weight: 800;
	padding: 14px 20px;
	border-radius: 8px;
	border: none;
	cursor: pointer;
	box-shadow: 0 6px 18px rgba(197, 155, 39, 0.35);
	transition: all 0.25s ease;
}
.llr-btn-cta:hover {
	background: linear-gradient(135deg, #b28a21, #cf9412);
	transform: translateY(-2px);
	box-shadow: 0 8px 22px rgba(197, 155, 39, 0.45);
}
.llr-btn-call {
	display: flex;
	align-items: center;
	justify-content: center;
	gap: 8px;
	background: #080e18;
	color: #f1f5f9;
	font-size: 13px;
	font-weight: 700;
	padding: 12px 18px;
	border-radius: 8px;
	text-decoration: none;
	border: 1px solid #1e293b;
	transition: all 0.2s ease;
}
.llr-btn-call:hover {
	background: #111d33;
	color: #c59b27;
}

/* TAB 2: Sa ban styles */
.llr-saban-intro h3 {
	font-size: 22px;
	font-weight: 800;
	color: #080e18;
	margin-bottom: 8px;
}
.llr-saban-intro p {
	font-size: 14px;
	color: #475569;
	margin-bottom: 20px;
	line-height: 1.6;
}
.llr-saban-layout {
	display: grid;
	grid-template-columns: 1fr 340px;
	gap: 24px;
	align-items: start;
}
@media (max-width: 900px) {
	.llr-saban-layout { grid-template-columns: 1fr; }
}
.llr-saban-image-box {
	position: relative;
	border-radius: 12px;
	overflow: hidden;
	box-shadow: 0 6px 20px rgba(0,0,0,0.08);
}
.llr-saban-image-box img {
	display: block;
	width: 100%;
	height: auto;
}
.llr-saban-badge-lala1 {
	position: absolute;
	top: 16px;
	right: 16px;
	background: rgba(8, 14, 24, 0.9);
	color: #c59b27;
	padding: 8px 14px;
	border-radius: 6px;
	font-size: 13px;
	display: flex;
	align-items: center;
	gap: 8px;
	border: 1px solid #c59b27;
}
.llr-pulse {
	width: 10px;
	height: 10px;
	background: #ef4444;
	border-radius: 50%;
	display: inline-block;
	box-shadow: 0 0 0 rgba(239, 68, 68, 0.7);
	animation: llrPulse 1.6s infinite;
}
@keyframes llrPulse {
	0% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0.7); }
	70% { box-shadow: 0 0 0 8px rgba(239, 68, 68, 0); }
	100% { box-shadow: 0 0 0 0 rgba(239, 68, 68, 0); }
}
.llr-saban-tiers {
	display: flex;
	flex-direction: column;
	gap: 14px;
}
.llr-tier-card {
	background: #ffffff;
	border: 1px solid #e2e8f0;
	border-radius: 10px;
	padding: 16px;
	box-shadow: 0 2px 8px rgba(0,0,0,0.04);
	transition: all 0.25s ease;
	cursor: pointer;
}
.llr-tier-card:hover {
	border-color: #c59b27;
	box-shadow: 0 6px 18px rgba(197, 155, 39, 0.15);
	transform: translateY(-2px);
}
.llr-tier-card.featured {
	border-color: #c59b27;
	background: linear-gradient(180deg, #fffcf5, #ffffff);
}
.llr-tc-badge {
	display: inline-block;
	font-size: 11px;
	font-weight: 800;
	background: #080e18;
	color: #ffffff;
	padding: 3px 8px;
	border-radius: 4px;
	margin-bottom: 6px;
}
.llr-tc-badge.gold {
	background: #c59b27;
	color: #ffffff;
}
.llr-tier-card h4 {
	font-size: 16px;
	font-weight: 700;
	color: #0f172a;
	margin: 4px 0 6px;
}
.llr-tier-card p {
	font-size: 12px;
	color: #64748b;
	line-height: 1.5;
	margin-bottom: 8px;
}
.llr-tc-stat {
	display: flex;
	flex-direction: column;
	gap: 2px;
	font-size: 11px;
	font-weight: 600;
	color: #334155;
	margin-bottom: 10px;
}
.llr-tc-btn {
	width: 100%;
	padding: 8px 12px;
	background: #080e18;
	color: #ffffff;
	border: none;
	border-radius: 6px;
	font-size: 12px;
	font-weight: 700;
	cursor: pointer;
	transition: background 0.2s;
}
.llr-tc-btn:hover {
	background: #c59b27;
}

/* TAB 3: Unit Grid Cards */
.llr-grid-header h3 {
	font-size: 22px;
	font-weight: 800;
	color: #080e18;
	margin-bottom: 4px;
}
.llr-grid-header p {
	font-size: 14px;
	color: #64748b;
	margin-bottom: 20px;
}
.llr-units-grid {
	display: grid;
	grid-template-columns: repeat(auto-fill, minmax(240px, 1fr));
	gap: 16px;
}
.llr-grid-card {
	background: #ffffff;
	border: 1px solid #e2e8f0;
	border-radius: 10px;
	padding: 16px;
	display: flex;
	flex-direction: column;
	justify-content: space-between;
	cursor: pointer;
	transition: all 0.2s ease;
	position: relative;
	box-shadow: 0 2px 6px rgba(0,0,0,0.03);
}
.llr-grid-card:hover {
	transform: translateY(-3px);
	border-color: #c59b27;
	box-shadow: 0 8px 20px rgba(197, 155, 39, 0.15);
}
.llr-grid-card.selected {
	border-color: #d84315;
	box-shadow: 0 0 0 2px #d84315;
}
.llr-gc-header {
	display: flex;
	justify-content: space-between;
	align-items: center;
	margin-bottom: 8px;
}
.llr-gc-code {
	font-size: 16px;
	font-weight: 800;
	color: #080e18;
}
.llr-gc-type {
	font-size: 11px;
	font-weight: 700;
	background: #f1f5f9;
	color: #334155;
	padding: 3px 8px;
	border-radius: 4px;
}
.llr-badge-corner-card {
	position: absolute;
	top: -8px;
	right: 12px;
	background: #ef4444;
	color: #ffffff;
	font-size: 10px;
	font-weight: 800;
	padding: 2px 8px;
	border-radius: 4px;
	box-shadow: 0 2px 6px rgba(239, 68, 68, 0.4);
}
.llr-gc-body {
	font-size: 12px;
	color: #475569;
	margin-bottom: 12px;
	display: flex;
	flex-direction: column;
	gap: 4px;
}
.llr-gc-metric {
	display: flex;
	justify-content: space-between;
	border-bottom: 1px dashed #f1f5f9;
	padding-bottom: 3px;
}
.llr-gc-footer {
	display: flex;
	justify-content: space-between;
	align-items: center;
	border-top: 1px solid #f1f5f9;
	padding-top: 10px;
}
.llr-gc-p-lbl { font-size: 11px; color: #64748b; display: block; }
.llr-gc-p-val { font-size: 15px; font-weight: 800; color: #c59b27; }
.llr-gc-btn {
	background: #080e18;
	color: #ffffff;
	border: none;
	border-radius: 6px;
	font-size: 11px;
	font-weight: 700;
	padding: 6px 12px;
	cursor: pointer;
	transition: background 0.2s;
}
.llr-gc-btn:hover { background: #c59b27; }

/* TAB 4: 3D Map & Location */
.llr-map-3d-content {
	display: grid;
	grid-template-columns: 1fr 360px;
	gap: 24px;
	align-items: start;
}
@media (max-width: 900px) {
	.llr-map-3d-content { grid-template-columns: 1fr; }
}
.llr-map-visual {
	position: relative;
	border-radius: 12px;
	overflow: hidden;
	box-shadow: 0 4px 16px rgba(0,0,0,0.06);
}
.llr-map-visual img { width: 100%; height: auto; display: block; }
.llr-map-loc-pin {
	position: absolute;
	bottom: 20px;
	left: 20px;
	background: rgba(8, 14, 24, 0.9);
	color: #c59b27;
	padding: 10px 16px;
	border-radius: 8px;
	font-weight: 800;
	font-size: 14px;
	border: 1px solid #c59b27;
}
.llr-conn-list {
	background: #ffffff;
	border: 1px solid #e2e8f0;
	border-radius: 12px;
	padding: 20px;
}
.llr-conn-list h4 {
	font-size: 17px;
	font-weight: 800;
	color: #080e18;
	margin-bottom: 14px;
	border-bottom: 2px solid #c59b27;
	padding-bottom: 8px;
}
.llr-conn-item {
	display: flex;
	gap: 12px;
	align-items: flex-start;
	padding: 10px 0;
	border-bottom: 1px dashed #e2e8f0;
}
.llr-conn-item:last-child { border-bottom: none; }
.llr-conn-icon { font-size: 20px; line-height: 1; }
.llr-conn-info strong { display: block; font-size: 13px; color: #0f172a; margin-bottom: 2px; }
.llr-conn-info span { font-size: 12px; color: #64748b; }

/* Sticky Mobile Bottom Bar */
.llr-mobile-sticky-bar {
	display: none;
	position: fixed;
	bottom: 0;
	left: 0;
	right: 0;
	background: #080e18;
	border-top: 2px solid #c59b27;
	padding: 10px 16px;
	z-index: 9999;
	box-shadow: 0 -4px 16px rgba(0,0,0,0.3);
	justify-content: space-between;
	align-items: center;
}
@media (max-width: 768px) {
	.llr-mobile-sticky-bar { display: flex; }
}
.llr-msb-info strong { display: block; color: #ffffff; font-size: 13px; }
.llr-msb-info span { color: #c59b27; font-size: 12px; font-weight: 700; }
.llr-msb-btn {
	background: linear-gradient(135deg, #c59b27, #dfa21a);
	color: #ffffff;
	border: none;
	padding: 10px 16px;
	font-size: 12px;
	font-weight: 800;
	border-radius: 6px;
	cursor: pointer;
}

/* Form Section */
.llr-form-section {
	background: linear-gradient(135deg, #080e18 0%, #152238 100%);
	padding: 48px 24px;
	color: #ffffff;
	border-top: 3px solid #c59b27;
	margin-top: 30px;
}
.llr-form-inner {
	max-width: 640px;
	margin: 0 auto;
}
.llr-form-heading {
	text-align: center;
	margin-bottom: 28px;
}
.llr-form-subtitle {
	display: inline-block;
	color: #c59b27;
	font-size: 12px;
	font-weight: 800;
	letter-spacing: 1px;
	margin-bottom: 6px;
}
.llr-form-heading h2 {
	font-size: 26px;
	font-weight: 800;
	color: #ffffff;
	margin: 4px 0 10px;
}
.llr-form-heading h2 span { color: #c59b27; }
.llr-form-heading p {
	font-size: 14px;
	color: #cbd5e1;
	line-height: 1.6;
}
.llr-form-box {
	background: #ffffff;
	border-radius: 12px;
	padding: 24px;
	box-shadow: 0 12px 36px rgba(0,0,0,0.3);
	color: #1e293b;
}
</style>
	<?php
	return ob_get_clean();
}
