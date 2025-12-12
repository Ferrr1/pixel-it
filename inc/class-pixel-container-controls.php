<?php
/**
 * Pixel Container Dark/Light Mode Controls
 * 
 * Adds dark/light mode background and text color controls to Elementor containers and sections.
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Controls_Manager;
use Elementor\Element_Base;

class Pixel_Container_Controls {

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
        // Add controls to containers (Elementor 3.0+)
        add_action('elementor/element/container/section_layout/after_section_end', [$this, 'add_container_controls'], 10, 2);
        
        // Add controls to sections (legacy)
        add_action('elementor/element/section/section_layout/after_section_end', [$this, 'add_section_controls'], 10, 2);
        
        // Render container styles
        add_action('elementor/frontend/container/before_render', [$this, 'before_render']);
        add_action('elementor/frontend/section/before_render', [$this, 'before_render']);
    }

    /**
     * Add controls to Container element
     */
    public function add_container_controls($element, $args) {
        $element->start_controls_section(
            'pixel_theme_mode_section',
            [
                'label' => esc_html__('Pixel Theme Mode', 'pixel-it'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_mode_controls($element);

        $element->end_controls_section();
    }

    /**
     * Add controls to Section element
     */
    public function add_section_controls($element, $args) {
        $element->start_controls_section(
            'pixel_theme_mode_section',
            [
                'label' => esc_html__('Pixel Theme Mode', 'pixel-it'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_mode_controls($element);

        $element->end_controls_section();
    }

    /**
     * Add common mode controls
     */
    private function add_mode_controls($element) {
        $element->add_control(
            'pixel_mode_heading',
            [
                'label' => esc_html__('Dark/Light Mode Colors', 'pixel-it'),
                'type' => Controls_Manager::HEADING,
            ]
        );

        $element->add_control(
            'pixel_bg_color_light',
            [
                'label' => esc_html__('Light Mode Background', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#9b5de5',
                'selectors' => [
                    '{{WRAPPER}}' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $element->add_control(
            'pixel_bg_color_dark',
            [
                'label' => esc_html__('Dark Mode Background', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#1a1a2e',
                'selectors' => [
                    'body.dark-mode {{WRAPPER}}' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $element->add_control(
            'pixel_text_color_light',
            [
                'label' => esc_html__('Light Mode Text Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}}' => 'color: {{VALUE}};',
                    '{{WRAPPER}} h1, {{WRAPPER}} h2, {{WRAPPER}} h3, {{WRAPPER}} h4, {{WRAPPER}} h5, {{WRAPPER}} h6' => 'color: {{VALUE}};',
                    '{{WRAPPER}} p, {{WRAPPER}} span, {{WRAPPER}} li, {{WRAPPER}} a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $element->add_control(
            'pixel_text_color_dark',
            [
                'label' => esc_html__('Dark Mode Text Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#eeeeee',
                'selectors' => [
                    'body.dark-mode {{WRAPPER}}' => 'color: {{VALUE}};',
                    'body.dark-mode {{WRAPPER}} h1, body.dark-mode {{WRAPPER}} h2, body.dark-mode {{WRAPPER}} h3, body.dark-mode {{WRAPPER}} h4, body.dark-mode {{WRAPPER}} h5, body.dark-mode {{WRAPPER}} h6' => 'color: {{VALUE}};',
                    'body.dark-mode {{WRAPPER}} p, body.dark-mode {{WRAPPER}} span, body.dark-mode {{WRAPPER}} li, body.dark-mode {{WRAPPER}} a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $element->add_control(
            'pixel_enable_transition',
            [
                'label' => esc_html__('Enable Transition', 'pixel-it'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'return_value' => 'yes',
                'selectors' => [
                    '{{WRAPPER}}' => 'transition: background-color 0.3s ease, color 0.3s ease;',
                ],
            ]
        );
    }

    /**
     * Before render - add custom classes if needed
     */
    public function before_render($element) {
        $settings = $element->get_settings_for_display();
        
        // Add pixel-container class if any theme colors are set
        if (!empty($settings['pixel_bg_color_light']) || !empty($settings['pixel_bg_color_dark'])) {
            $element->add_render_attribute('_wrapper', 'class', 'pixel-themed-container');
        }
    }
}

// Initialize
function pixel_container_controls_init() {
    if (did_action('elementor/loaded')) {
        Pixel_Container_Controls::get_instance();
    }
}
add_action('init', 'pixel_container_controls_init');
