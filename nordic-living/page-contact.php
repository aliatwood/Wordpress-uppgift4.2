<?php
/**
 * Template Name: Kontakt
 * Description: Sidmall för kontaktformuläret.
 *
 * @package NordicLiving
 */

get_header();
?>

<main class="contact-page">
    <?php
    while ( have_posts() ) :
        the_post();
        the_content();
    endwhile;
    ?>
</main>

<?php
get_footer();
?>