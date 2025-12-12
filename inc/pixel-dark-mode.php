<?php
/**
 * Pixel Dark Mode Handler
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Enqueue Scripts and Styles
 */
function pixel_dark_mode_scripts() {
    wp_enqueue_style(
        'pixel-dark-mode-style',
        get_template_directory_uri() . '/assets/css/pixel-dark-mode.css',
        [],
        '1.0.0'
    );

    wp_enqueue_script(
        'pixel-dark-mode-script',
        get_template_directory_uri() . '/assets/js/pixel-dark-mode.js',
        [], // No jquery dependency needed for vanilla JS
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'pixel_dark_mode_scripts');

/**
 * Render Dark Mode Button in Footer
 */
function pixel_render_dark_mode_button() {
    ?>
    <button id="pixel-dm-toggle" class="pixel-dm-toggle" aria-label="Toggle Dark Mode">
        <span class="pixel-dm-icon sun">☀️</span>
        <span class="pixel-dm-icon moon">🌙</span>
    </button>
    <canvas id="pixel-dm-canvas"></canvas>
    <?php
}
add_action('wp_footer', 'pixel_render_dark_mode_button');
