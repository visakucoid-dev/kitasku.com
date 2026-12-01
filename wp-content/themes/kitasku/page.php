<?php
/**
 * Halaman statis.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
get_header();
while ( have_posts() ) :
	the_post();
	?>
<section class="k-pagehead">
	<div class="k-wrap">
		<?php kitasku_breadcrumbs(); ?>
		<h1><?php the_title(); ?></h1>
	</div>
</section>
<div class="k-wrap k-wrap--narrow k-pagebody" id="konsultasi">
	<article <?php post_class( 'k-prose' ); ?>>
		<?php the_content(); ?>
	</article>
</div>
	<?php
endwhile;
get_footer();
