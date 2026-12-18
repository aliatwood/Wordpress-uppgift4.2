<?php
/**
 * Default template for displaying pages.
 *
 * @package NordicLiving
 */

get_header();
?>

<main class="page-content">
	<?php
	// Display the page title and content.
	while ( have_posts() ) :
		the_post();
		?>
		<?php if ( ! is_page(70) ) : ?>
		<h1><?php echo esc_html( get_the_title() ); ?></h1>
		<?php endif; ?>

		<?php the_content(); ?>
	<?php endwhile; ?>
</main>

<?php
get_footer();
?>
