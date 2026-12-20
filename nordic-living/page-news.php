
<?php
/**
 * Template Name: Nyheter
 * Description: Sidmall för Nordic Livings nyhetssida.
 *
 * @package NordicLiving
 */

get_header();
?>

<main class="news-archive">

<p style="color:red;">TEST – NY SIDMALL</p>

    <?php
    while ( have_posts() ) :
        the_post();
        ?>

        <div class="news-page-content">
            <?php the_content(); ?>
        </div>

    <?php endwhile; ?>

</main>

<?php
get_footer();
?>
