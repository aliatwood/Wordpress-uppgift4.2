
<?php
/**
 * Template for displaying the homepage.
 *
 * @package NordicLiving
 */

get_header();
?>

<main class="home-page">

    <section class="hero">
        <p class="hero-label">SKANDINAVISK DESIGN</p>

        <h1>Skapa ett hem att trivas i.</h1>

        <p>
            Upptäck tidlös design, noggrant utvalda material och möbler
            som gör vardagen lite vackrare.
        </p>

        <a href="<?php echo esc_url( home_url( '/vart-sortiment/' ) ); ?>" class="hero-button">
            Utforska våra produkter
        </a>
    </section>

    <section class="latest-news">
        <h2>Senaste nyheterna</h2>

        <?php
        // Retrieve the three latest news posts.
        $news = new WP_Query(
            array(
                'post_type'      => 'post',
                'posts_per_page' => 3,
            )
        );

        if ( $news->have_posts() ) :
            while ( $news->have_posts() ) :
                $news->the_post();
                ?>

                <article>
                    <h3>
                        <a href="<?php echo esc_url( get_permalink() ); ?>">
                            <?php echo esc_html( get_the_title() ); ?>
                        </a>
                    </h3>

                    <?php the_excerpt(); ?>

                    <a href="<?php echo esc_url( get_permalink() ); ?>">
                        Läs mer
                    </a>
                </article>

                <?php
            endwhile;

            // Restore the original post query.
            wp_reset_postdata();

        else :
            ?>

            <p>Inga nyheter ännu.</p>

            <?php
        endif;
        ?>
    </section>

</main>

<?php
get_footer();
?>
