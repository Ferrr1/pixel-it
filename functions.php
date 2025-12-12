<?php
/**
 * Pixel IT - Theme functions and definitions
 *
 * @package PixelIT
 * @version 1.0.0
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * 
 * Pixel IT - A retro 8-bit inspired theme for modern IT businesses.
 * Copyright (C) 2025 Feri Setya
 * 
 * This program is free software; you can redistribute it and/or modify
 * it under the terms of the GNU General Public License as published by
 * the Free Software Foundation; either version 2 of the License, or
 * (at your option) any later version.
 * 
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE. See the
 * GNU General Public License for more details.
 * 
 * You should have received a copy of the GNU General Public License
 * along with this program; if not, write to the Free Software
 * Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA 02110-1301, USA.
 */

if (!defined('ABSPATH')) {
    exit;
}

// Theme version
define('PIXEL_IT_VERSION', '1.0.0');

/**
 * Theme Setup
 */
function pixel_it_setup() {
    // Add default posts and comments RSS feed links
    add_theme_support('automatic-feed-links');
    
    // Let WordPress manage the document title
    add_theme_support('title-tag');
    
    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    
    // Custom logo support
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 300,
        'flex-height' => true,
        'flex-width'  => true,
    ));
    
    // Register navigation menus
    register_nav_menus(array(
        'primary' => esc_html__('Primary Menu', 'pixel-it'),
        'footer'  => esc_html__('Footer Menu', 'pixel-it'),
    ));
    
    // HTML5 support
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));
    
    // Selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');
    
    // Responsive embeds
    add_theme_support('responsive-embeds');
    
    // Wide alignment support for Gutenberg
    add_theme_support('align-wide');
    
    // Editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');
    
    // Block styles support
    add_theme_support('wp-block-styles');
    
    // Custom header support
    add_theme_support('custom-header', array(
        'default-image'      => '',
        'default-text-color' => 'eeeeee',
        'width'              => 1920,
        'height'             => 300,
        'flex-width'         => true,
        'flex-height'        => true,
    ));
    
    // Custom background support
    add_theme_support('custom-background', array(
        'default-color' => '0d0d0d',
        'default-image' => '',
    ));
}
add_action('after_setup_theme', 'pixel_it_setup');

/**
 * Enqueue Scripts and Styles
 */
function pixel_it_scripts() {
    // Google Fonts
    wp_enqueue_style(
        'pixel-it-fonts',
        'https://fonts.googleapis.com/css2?family=Press+Start+2P&family=VT323&display=swap',
        array(),
        null
    );
    
    // Main stylesheet
    wp_enqueue_style(
        'pixel-it-style',
        get_stylesheet_uri(),
        array('pixel-it-fonts'),
        PIXEL_IT_VERSION
    );
    
    // Additional CSS
    wp_enqueue_style(
        'pixel-it-main',
        get_template_directory_uri() . '/assets/css/main.css',
        array('pixel-it-style'),
        PIXEL_IT_VERSION
    );
    
    // Main JavaScript
    wp_enqueue_script(
        'pixel-it-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        PIXEL_IT_VERSION,
        true
    );
    
    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'pixel_it_scripts');

/**
 * Register Widget Areas
 */
function pixel_it_widgets_init() {
    register_sidebar(array(
        'name'          => esc_html__('Sidebar', 'pixel-it'),
        'id'            => 'sidebar-1',
        'description'   => esc_html__('Add widgets here.', 'pixel-it'),
        'before_widget' => '<section id="%1$s" class="widget pixel-card %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h3 class="widget-title pixel-card__title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer 1', 'pixel-it'),
        'id'            => 'footer-1',
        'description'   => esc_html__('First footer widget area.', 'pixel-it'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer 2', 'pixel-it'),
        'id'            => 'footer-2',
        'description'   => esc_html__('Second footer widget area.', 'pixel-it'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ));
    
    register_sidebar(array(
        'name'          => esc_html__('Footer 3', 'pixel-it'),
        'id'            => 'footer-3',
        'description'   => esc_html__('Third footer widget area.', 'pixel-it'),
        'before_widget' => '<div id="%1$s" class="footer-widget %2$s">',
        'after_widget'  => '</div>',
        'before_title'  => '<h3 class="footer-widget-title">',
        'after_title'   => '</h3>',
    ));
}
add_action('widgets_init', 'pixel_it_widgets_init');

/**
 * Elementor Support
 */

// Add Elementor Full Width Support
function pixel_it_elementor_support() {
    add_theme_support('elementor-full-width');
    add_theme_support('elementor-default-settings', array(
        'ui'    => 'pixel-it',
        'scope' => 'global',
    ));
}
add_action('after_setup_theme', 'pixel_it_elementor_support');

// Register Elementor Locations (for Theme Builder)
function pixel_it_register_elementor_locations($elementor_theme_manager) {
    $elementor_theme_manager->register_all_core_location();
}
add_action('elementor/theme/register_locations', 'pixel_it_register_elementor_locations');

// Add body class for Elementor pages
function pixel_it_body_classes($classes) {
    // Only check Elementor if it's properly loaded
    if (defined('ELEMENTOR_VERSION') && class_exists('\Elementor\Plugin')) {
        $elementor = \Elementor\Plugin::instance();
        if ($elementor && isset($elementor->preview) && $elementor->preview->is_preview_mode()) {
            $classes[] = 'elementor-preview';
        }
        
        $post_id = get_the_ID();
        if ($post_id && get_post_meta($post_id, '_elementor_edit_mode', true) === 'builder') {
            $classes[] = 'elementor-page';
        }
    }
    
    // Add pixel theme class
    $classes[] = 'pixel-theme';
    
    return $classes;
}
add_filter('body_class', 'pixel_it_body_classes');

/**
 * Custom Excerpt Length
 */
function pixel_it_excerpt_length($length) {
    return 20;
}
add_filter('excerpt_length', 'pixel_it_excerpt_length');

/**
 * Custom Excerpt More
 */
function pixel_it_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'pixel_it_excerpt_more');

/**
 * Add theme color meta tag
 */
function pixel_it_theme_color() {
    echo '<meta name="theme-color" content="#0D0D0D">' . "\n";
}
add_action('wp_head', 'pixel_it_theme_color');

/**
 * Custom template tags
 */
function pixel_it_posted_on() {
    $time_string = '<time class="entry-date published" datetime="%1$s">%2$s</time>';
    
    $time_string = sprintf(
        $time_string,
        esc_attr(get_the_date(DATE_W3C)),
        esc_html(get_the_date())
    );
    
    echo '<span class="posted-on">' . $time_string . '</span>';
}

function pixel_it_posted_by() {
    echo '<span class="byline"> by <span class="author vcard"><a class="url fn n" href="' . esc_url(get_author_posts_url(get_the_author_meta('ID'))) . '">' . esc_html(get_the_author()) . '</a></span></span>';
}

/**
 * Fallback menu when no menu is assigned
 */
function pixel_it_fallback_menu() {
    echo '<ul id="primary-menu" class="menu">';
    echo '<li class="menu-item"><a href="' . esc_url(home_url('/')) . '">HOME</a></li>';
    echo '<li class="menu-item"><a href="#services">SERVICES</a></li>';
    echo '<li class="menu-item"><a href="#about">ABOUT</a></li>';
    echo '<li class="menu-item"><a href="#contact">CONTACT</a></li>';
    echo '</ul>';
}

/**
 * Check if Elementor is active and doing header/footer
 */
function pixel_it_do_header() {
    if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('header')) {
        get_template_part('template-parts/header', 'default');
    }
}

function pixel_it_do_footer() {
    if (!function_exists('elementor_theme_do_location') || !elementor_theme_do_location('footer')) {
        get_template_part('template-parts/footer', 'default');
    }
}

/**
 * Include Elementor Widgets
 */
if (file_exists(get_template_directory() . '/inc/class-pixel-elementor.php')) {
    require_once get_template_directory() . '/inc/class-pixel-elementor.php';
}

/**
 * Include Elementor Container Controls
 */
if (file_exists(get_template_directory() . '/inc/class-pixel-container-controls.php')) {
    require_once get_template_directory() . '/inc/class-pixel-container-controls.php';
}

/**
 * Pixel Dark Mode Handler
 */
if (file_exists(get_template_directory() . '/inc/pixel-dark-mode.php')) {
    require_once get_template_directory() . '/inc/pixel-dark-mode.php';
}


