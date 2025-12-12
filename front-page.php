<?php
/**
 * The front page template
 * Displays hero, services, about, and contact sections
 *
 * @package PixelITTheme
 */

get_header();
?>

<main id="primary" class="site-main">
    <?php
    while ( have_posts() ) :
        the_post();
        the_content();
    endwhile;
    ?>
</main>

<?php
get_footer();
