<?php
/**
 * The template for displaying 404 pages
 * Retro "GAME OVER" style
 *
 * @package PixelITTheme
 */

get_header();
?>

<main id="primary" class="site-main site-content">
    <section class="error-404">
        
        <div class="error-404__code">404</div>
        
        <h1 class="error-404__title">GAME OVER</h1>
        
        <p class="error-404__message">
            The page you are looking for has been<br>
            lost in the digital void...
        </p>
        
        <div class="error-404__actions">
            <a href="<?php echo esc_url(home_url('/')); ?>" class="pixel-btn">
                ► CONTINUE
            </a>
        </div>
        
        <div class="error-404__search mt-5">
            <p class="text-cyan mb-3">Or try searching:</p>
            <?php get_search_form(); ?>
        </div>
        
    </section>
</main>

<?php
get_footer();
