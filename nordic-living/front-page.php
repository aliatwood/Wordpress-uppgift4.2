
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

</main>

<?php
get_footer();
?>
