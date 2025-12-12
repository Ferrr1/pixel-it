<?php
/**
 * The template for displaying search results pages
 *
 * @package PixelITTheme
 */

get_header();
?>

<main id="primary" class="site-main site-content">
    <div class="site-container">
        
        <?php if (have_posts()) : ?>
        
        <header class="search-header">
            <h1 class="search-title">
                <span class="text-cyan">SEARCH RESULTS FOR:</span><br>
                "<?php echo get_search_query(); ?>"
            </h1>
        </header>
        
        <div class="posts-grid">
            <?php
            while (have_posts()) :
                the_post();
                get_template_part('template-parts/content', 'search');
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
        
        <section class="no-results">
            <h1 class="text-pink">NO RESULTS FOUND</h1>
            <p>Your search for "<?php echo get_search_query(); ?>" returned no results.</p>
            <p class="text-cyan mt-3">Try again:</p>
            <?php get_search_form(); ?>
        </section>
        
        <?php endif; ?>
        
    </div>
</main>

<?php
get_footer();
