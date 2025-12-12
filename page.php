<?php
/**
 * The template for displaying all pages
 *
 * @package PixelITTheme
 */

get_header();
?>

<main id="primary" class="site-main site-content">
    
    <?php
    while (have_posts()) :
        the_post();
    ?>
    
    <article id="post-<?php the_ID(); ?>" <?php post_class('page-content'); ?>>
        
        <?php if (!is_front_page()) : ?>
        <header class="entry-header site-container">
            <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
        </header>
        <?php endif; ?>
        
        <div class="entry-content">
            <?php
            the_content();
            
            wp_link_pages(array(
                'before' => '<div class="page-links">' . esc_html__('Pages:', 'pixel-it'),
                'after'  => '</div>',
            ));
            ?>
        </div>
        
    </article>
    
    <?php
    endwhile;
    ?>
    
</main>

<?php
get_footer();
