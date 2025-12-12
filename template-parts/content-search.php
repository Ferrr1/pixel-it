<?php
/**
 * Template part for displaying search results
 *
 * @package PixelITTheme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
    
    <div class="post-card__content">
        <header class="post-card__header">
            <?php the_title('<h2 class="post-card__title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); ?>
            
            <div class="post-card__meta">
                <span class="post-type text-purple">[<?php echo get_post_type(); ?>]</span>
                <?php pixel_it_posted_on(); ?>
            </div>
        </header>
        
        <div class="post-card__excerpt">
            <?php the_excerpt(); ?>
        </div>
        
        <footer class="post-card__footer">
            <a href="<?php the_permalink(); ?>" class="pixel-btn pixel-btn--outline">
                VIEW ►
            </a>
        </footer>
    </div>
    
</article>
