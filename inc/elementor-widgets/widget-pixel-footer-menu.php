<?php
/**
 * Pixel Footer Menu Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Pixel Footer Menu Widget Class
 */
class Pixel_Footer_Menu_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_footer_menu';
    }

    public function get_title() {
        return esc_html__('Pixel Footer Menu', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-footer';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    public function get_keywords() {
        return ['footer', 'menu', 'navigation', 'pixel'];
    }

    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Footer Menu', 'pixel-it'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        // Get registered menu locations
        $locations = get_registered_nav_menus();
        $location_options = ['' => esc_html__('— Select Location —', 'pixel-it')];
        foreach ($locations as $location => $description) {
            $location_options[$location] = $description;
        }

        $this->add_control(
            'menu_location',
            [
                'label'       => esc_html__('Menu Location', 'pixel-it'),
                'type'        => Controls_Manager::SELECT,
                'options'     => $location_options,
                'default'     => 'footer',
                'description' => esc_html__('Select from Appearance → Menus → Manage Locations', 'pixel-it'),
            ]
        );

        $this->add_control(
            'title',
            [
                'label'       => esc_html__('Title', 'pixel-it'),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__('Quick Links', 'pixel-it'),
                'placeholder' => esc_html__('Enter title', 'pixel-it'),
            ]
        );

        $this->add_control(
            'columns',
            [
                'label'   => esc_html__('Columns', 'pixel-it'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    '1' => '1',
                    '2' => '2',
                    '3' => '3',
                ],
                'default' => '1',
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__('Style', 'pixel-it'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'title_color',
            [
                'label'     => esc_html__('Title Color', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#00f5d4',
                'selectors' => [
                    '{{WRAPPER}} .pixel-footer-menu__title' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'link_color',
            [
                'label'     => esc_html__('Link Color', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#eeeeee',
                'selectors' => [
                    '{{WRAPPER}} .pixel-footer-menu a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'link_hover_color',
            [
                'label'     => esc_html__('Link Hover Color', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#fee440',
                'selectors' => [
                    '{{WRAPPER}} .pixel-footer-menu a:hover' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'show_bullet',
            [
                'label'        => esc_html__('Show Pixel Bullet', 'pixel-it'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'pixel-it'),
                'label_off'    => esc_html__('No', 'pixel-it'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'pixel_theme_bg_heading',
            [
                'label' => esc_html__('Theme Backgrounds', 'pixel-it'),
                'type' => Controls_Manager::HEADING,
                'separator' => 'before',
            ]
        );

        $this->add_control(
            'bg_color_light',
            [
                'label' => esc_html__('Light Mode Background', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#9b5de5',
                'selectors' => [
                    '{{WRAPPER}} .pixel-footer-menu' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'bg_color_dark',
            [
                'label' => esc_html__('Dark Mode Background', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#1a1a2e',
                'selectors' => [
                    'body.dark-mode {{WRAPPER}} .pixel-footer-menu' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'text_color_light',
            [
                'label' => esc_html__('Light Mode Text Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .pixel-footer-menu' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-footer-menu a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'text_color_dark',
            [
                'label' => esc_html__('Dark Mode Text Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#eeeeee',
                'selectors' => [
                    'body.dark-mode {{WRAPPER}} .pixel-footer-menu' => 'color: {{VALUE}};',
                    'body.dark-mode {{WRAPPER}} .pixel-footer-menu a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        // Validate columns (1-3 only)
        $columns = intval($settings['columns']);
        $columns = max(1, min(3, $columns)); // Clamp between 1 and 3
        
        $bullet_class = $settings['show_bullet'] === 'yes' ? 'show-bullet' : '';

        echo '<div class="pixel-footer-menu ' . esc_attr($bullet_class) . '" style="columns: ' . esc_attr($columns) . ';">';
        
        if (!empty($settings['title'])) {
            echo '<h3 class="pixel-footer-menu__title">' . esc_html($settings['title']) . '</h3>';
        }

        // Use theme_location
        $menu_location = !empty($settings['menu_location']) ? $settings['menu_location'] : 'footer';
        
        if (has_nav_menu($menu_location)) {
            wp_nav_menu([
                'theme_location' => $menu_location,
                'container'      => false,
                'menu_class'     => 'pixel-footer-menu__list',
                'fallback_cb'    => false,
                'depth'          => 1,
            ]);
        } else {
            echo '<p>' . esc_html__('No menu assigned to this location. Go to Appearance → Menus to assign a menu.', 'pixel-it') . '</p>';
        }
        
        echo '</div>';
    }
}
