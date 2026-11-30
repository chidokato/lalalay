<?php
/**
 * Template Name: Interactive Floor Plan (LALA 1)
 * Description: Bộ tra cứu mặt bằng, sa bàn tương tác và phiếu tính giá căn hộ Tòa LALA 1
 */

get_header();
?>

<div id="primary" class="content-area">
	<main id="main" class="site-main" role="main">
		<?php
		while ( have_posts() ) :
			the_post();
			the_content();
		endwhile;
		?>
	</main>
</div>

<?php
get_footer();
