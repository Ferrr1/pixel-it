<?php
/**
 * The template for displaying single posts
 *
 * @package PixelITTheme
 */

get_header();
?>

<main id="primary" class="site-main site-content">
    <div class="site-container">
        
        <?php
        while (have_posts()) :
            the_post();
        ?>
        
        <article id="post-<?php the_ID(); ?>" <?php post_class('single-post'); ?>>
            
            <header class="single-post__header">
                <?php the_title('<h1 class="single-post__title">', '</h1>'); ?>
                
                <div class="single-post__meta">
                    <?php pixel_it_posted_on(); ?>
                    <?php pixel_it_posted_by(); ?>
                </div>
            </header>
            
            <?php if (has_post_thumbnail()) : ?>
            <div class="single-post__thumbnail">
                <?php the_post_thumbnail('large'); ?>
            </div>
            <?php endif; ?>
            
            <div class="single-post__content">
                <?php
                the_content();
                
                wp_link_pages(array(
                    'before' => '<div class="page-links">' . esc_html__('Pages:', 'pixel-it'),
                    'after'  => '</div>',
                ));
                ?>
            </div>
            
            <footer class="single-post__footer">
                <?php
                $tags_list = get_the_tag_list('', ', ');
                if ($tags_list) :
                ?>
                <div class="post-tags">
                    <span class="text-cyan">TAGS:</span> <?php echo $tags_list; ?>
                </div>
                <?php endif; ?>
            </footer>
            
        </article>
        
        <?php
        // Post navigation
        the_post_navigation(array(
            'prev_text' => '<span class="nav-subtitle">&laquo; PREV</span> <span class="nav-title">%title</span>',
            'next_text' => '<span class="nav-subtitle">NEXT &raquo;</span> <span class="nav-title">%title</span>',
        ));
        
        // Comments
        if (comments_open() || get_comments_number()) :
            comments_template();
        endif;
        
        endwhile;
        ?>
        
    </div>
</main>

<?php
get_footer();
