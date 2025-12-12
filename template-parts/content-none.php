<?php
/**
 * Template part for displaying a message when no posts are found
 *
 * @package PixelITTheme
 */
?>

<section class="no-results not-found">
    <header class="page-header">
        <h1 class="page-title text-pink">NO CONTENT FOUND</h1>
    </header>
    
    <div class="page-content">
        <?php if (is_home() && current_user_can('publish_posts')) : ?>
            
            <p>
                Ready to publish your first post? 
                <a href="<?php echo esc_url(admin_url('post-new.php')); ?>" class="text-cyan">Get started here</a>.
            </p>
            
        <?php elseif (is_search()) : ?>
            
            <p>Sorry, no results matched your search. Try different keywords.</p>
            <?php get_search_form(); ?>
            
        <?php else : ?>
            
            <p>It seems we can't find what you're looking for. Try searching:</p>
            <?php get_search_form(); ?>
            
        <?php endif; ?>
    </div>
</section>
