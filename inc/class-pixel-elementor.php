<?php
/**
 * Pixel IT Theme - Elementor Integration
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Main Elementor Integration Class
 */
class Pixel_Elementor {

    /**
     * Instance
     */
    private static $instance = null;

    /**
     * Get Instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    public function __construct() {
        add_action('elementor/widgets/register', [$this, 'register_widgets']);
        add_action('elementor/elements/categories_registered', [$this, 'register_category']);
        add_action('elementor/frontend/after_enqueue_styles', [$this, 'enqueue_widget_styles']);
        add_action('elementor/editor/after_enqueue_styles', [$this, 'enqueue_editor_styles']);
    }

    /**
     * Register Widget Category
     */
    public function register_category($elements_manager) {
        $elements_manager->add_category(
            'pixel-it',
            [
                'title' => esc_html__('Pixel IT Theme', 'pixel-it'),
                'icon'  => 'fa fa-gamepad',
            ]
        );
    }

    /**
     * Register Widgets
     */
    public function register_widgets($widgets_manager) {
        // Include widget files
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-nav.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-footer-menu.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-heading.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-text.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-button.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-card.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-accordion.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-carousel.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-testimonial.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-alert.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-mobile-nav.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-tabs.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-counter.php';
        require_once get_template_directory() . '/inc/elementor-widgets/widget-pixel-dark-mode-toggle.php'; 
        // Register widgets
        $widgets_manager->register(new \Pixel_Nav_Widget());
        $widgets_manager->register(new \Pixel_Footer_Menu_Widget());
        $widgets_manager->register(new \Pixel_Heading_Widget());
        $widgets_manager->register(new \Pixel_Text_Widget());
        $widgets_manager->register(new \Pixel_Button_Widget());
        $widgets_manager->register(new \Pixel_Card_Widget());
        $widgets_manager->register(new \Pixel_Accordion_Widget());
        $widgets_manager->register(new \Pixel_Carousel_Widget());
        $widgets_manager->register(new \Pixel_Testimonial_Widget());
        $widgets_manager->register(new \Pixel_Alert_Widget());
        $widgets_manager->register(new \Pixel_Dark_Mode_Toggle_Widget()); // Added
        $widgets_manager->register(new \Pixel_Mobile_Nav_Widget());
        $widgets_manager->register(new \Pixel_Tabs_Widget());
        $widgets_manager->register(new \Pixel_Counter_Widget());
    }

    /**
     * Enqueue Widget Scripts & Styles
     */
    public function enqueue_widget_styles() {
        // Styles
        wp_enqueue_style(
            'pixel-elementor-widgets',
            get_template_directory_uri() . '/assets/css/elementor-widgets.css',
            [],
            PIXEL_IT_VERSION
        );

        // GSAP Core
        wp_enqueue_script(
            'gsap-core', 
            get_template_directory_uri() . '/assets/js/gsap.min.js', 
            [], 
            '3.12.2', 
            true
        );

        // GSAP ScrollTrigger
        wp_enqueue_script(
            'gsap-scrolltrigger', 
            get_template_directory_uri() . '/assets/js/gsap-scrolltrigger.min.js', 
            ['gsap-core'], 
            '3.12.2', 
            true
        );

        // Pixel Widgets JS
        wp_enqueue_script(
            'pixel-widgets-js',
            get_template_directory_uri() . '/assets/js/pixel-widgets.js',
            ['jquery', 'gsap-core', 'gsap-scrolltrigger', 'elementor-frontend'], // Depend on Elementor
            PIXEL_IT_VERSION,
            true
        );
    }


    /**
     * Enqueue Editor Styles
     */
    public function enqueue_editor_styles() {
        wp_enqueue_style(
            'pixel-elementor-editor',
            get_template_directory_uri() . '/assets/css/elementor-widgets.css',
            [],
            PIXEL_IT_VERSION
        );
    }
}

// Initialize
function pixel_elementor_init() {
    if (did_action('elementor/loaded')) {
        Pixel_Elementor::get_instance();
    }
}
add_action('init', 'pixel_elementor_init');
