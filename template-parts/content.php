<?php
/**
 * Template part for displaying posts
 *
 * @package PixelITTheme
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class('post-card'); ?>>
    
    <?php if (has_post_thumbnail()) : ?>
    <a href="<?php the_permalink(); ?>">
        <?php the_post_thumbnail('medium_large', array('class' => 'post-card__thumbnail')); ?>
    </a>
    <?php endif; ?>
    
    <div class="post-card__content">
        <header class="post-card__header">
            <?php the_title('<h2 class="post-card__title"><a href="' . esc_url(get_permalink()) . '">', '</a></h2>'); ?>
            
            <div class="post-card__meta">
                <?php pixel_it_posted_on(); ?>
            </div>
        </header>
        
        <div class="post-card__excerpt">
            <?php the_excerpt(); ?>
        </div>
        
        <footer class="post-card__footer">
            <a href="<?php the_permalink(); ?>" class="pixel-btn pixel-btn--outline">
                READ MORE ►
            </a>
        </footer>
    </div>
    
</article>
