<?php
/**
 * The main template file
 *
 * @package PixelITTheme
 */

get_header();
?>

<main id="primary" class="site-main site-content">
    <div class="site-container">
        
        <?php if (have_posts()) : ?>
            
            <?php if (is_home() && !is_front_page()) : ?>
                <header class="page-header">
                    <h1 class="page-title"><?php single_post_title(); ?></h1>
                </header>
            <?php endif; ?>
            
            <div class="posts-grid">
                <?php
                while (have_posts()) :
                    the_post();
                    get_template_part('template-parts/content', get_post_type());
                endwhile;
                ?>
            </div>
            
            <?php
            the_posts_pagination(array(
                'prev_text' => '&laquo; PREV',
                'next_text' => 'NEXT &raquo;',
                'class'     => 'pixel-pagination',
            ));
            ?>
            
        <?php else : ?>
            
            <?php get_template_part('template-parts/content', 'none'); ?>
            
        <?php endif; ?>
        
    </div>
</main>

<?php
get_footer();
