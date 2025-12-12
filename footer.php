<?php
/**
 * The footer template
 *
 * @package PixelITTheme
 */
?>

    <?php
    // Check if Elementor Pro footer exists
    if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('footer')) :
    ?>
    
    <footer id="colophon" class="site-footer">
        <div class="footer-widgets">
            <?php if (is_active_sidebar('footer-1')) : ?>
                <div class="footer-column">
                    <?php dynamic_sidebar('footer-1'); ?>
                </div>
            <?php endif; ?>
            
            <?php if (is_active_sidebar('footer-2')) : ?>
                <div class="footer-column">
                    <?php dynamic_sidebar('footer-2'); ?>
                </div>
            <?php endif; ?>
            
            <?php if (is_active_sidebar('footer-3')) : ?>
                <div class="footer-column">
                    <?php dynamic_sidebar('footer-3'); ?>
                </div>
            <?php endif; ?>
        </div>
        
        <div class="site-info">
            <p>
                &copy; <?php echo date('Y'); ?> <?php bloginfo('name'); ?> 
                | PRESS START TO CONTINUE
            </p>
        </div>
    </footer>
    
    <?php endif; ?>
    
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
