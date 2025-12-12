<?php
/**
 * Pixel Navigation Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

/**
 * Pixel Nav Widget Class
 */
class Pixel_Nav_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_nav';
    }

    public function get_title() {
        return esc_html__('Pixel Navigation', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-nav-menu';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    public function get_keywords() {
        return ['nav', 'menu', 'navigation', 'pixel'];
    }

    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Menu Settings', 'pixel-it'),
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
                'default'     => 'primary',
                'description' => esc_html__('Select from Appearance → Menus → Manage Locations', 'pixel-it'),
            ]
        );

        $this->add_control(
            'layout',
            [
                'label'   => esc_html__('Layout', 'pixel-it'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'horizontal' => esc_html__('Horizontal', 'pixel-it'),
                    'vertical'   => esc_html__('Vertical', 'pixel-it'),
                ],
                'default' => 'horizontal',
            ]
        );

        $this->add_control(
            'alignment',
            [
                'label'   => esc_html__('Alignment', 'pixel-it'),
                'type'    => Controls_Manager::CHOOSE,
                'options' => [
                    'flex-start' => [
                        'title' => esc_html__('Left', 'pixel-it'),
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'pixel-it'),
                        'icon'  => 'eicon-h-align-center',
                    ],
                    'flex-end' => [
                        'title' => esc_html__('Right', 'pixel-it'),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'default'   => 'flex-start',
                'selectors' => [
                    '{{WRAPPER}} .pixel-nav' => 'justify-content: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__('Menu Style', 'pixel-it'),
                'tab'   => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label'     => esc_html__('Text Color', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#eeeeee',
                'selectors' => [
                    '{{WRAPPER}} .pixel-nav a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'hover_color',
            [
                'label'     => esc_html__('Hover Color', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#00f5d4',
                'selectors' => [
                    '{{WRAPPER}} .pixel-nav a:hover' => 'color: {{VALUE}}; border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'active_color',
            [
                'label'     => esc_html__('Active Color', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#00f5d4',
                'selectors' => [
                    '{{WRAPPER}} .pixel-nav .current-menu-item a' => 'color: {{VALUE}}; border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'show_border',
            [
                'label'        => esc_html__('Show Border on Hover', 'pixel-it'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'pixel-it'),
                'label_off'    => esc_html__('No', 'pixel-it'),
                'return_value' => 'yes',
                'default'      => 'yes',
            ]
        );

        $this->add_control(
            'item_spacing',
            [
                'label'      => esc_html__('Item Spacing', 'pixel-it'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 24,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .pixel-nav.horizontal' => 'gap: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .pixel-nav.vertical li' => 'margin-bottom: {{SIZE}}{{UNIT}};',
                ],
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
                    '{{WRAPPER}} .pixel-nav' => 'background-color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-nav' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-nav a' => 'color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-nav a' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $menu_location = !empty($settings['menu_location']) ? $settings['menu_location'] : 'primary';
        
        // Validate the menu location exists
        if (empty($menu_location)) {
            echo '<p>' . esc_html__('Please select a menu location.', 'pixel-it') . '</p>';
            return;
        }
        
        if (!has_nav_menu($menu_location)) {
            echo '<p>' . esc_html__('No menu assigned to this location. Go to Appearance → Menus to assign a menu.', 'pixel-it') . '</p>';
            return;
        }

        // Validate layout
        $allowed_layouts = ['horizontal', 'vertical'];
        $layout_class = in_array($settings['layout'], $allowed_layouts, true) ? $settings['layout'] : 'horizontal';
        $border_class = $settings['show_border'] === 'yes' ? 'show-border' : '';

        echo '<nav class="pixel-nav ' . esc_attr($layout_class) . ' ' . esc_attr($border_class) . '">';
        
        wp_nav_menu([
            'theme_location' => $menu_location,
            'container'      => false,
            'items_wrap'     => '%3$s',
            'fallback_cb'    => false,
        ]);
        
        echo '</nav>';
    }
}
