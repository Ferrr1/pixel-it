<?php
/**
 * Pixel Card Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Group_Control_Typography;
use Elementor\Group_Control_Border;
use Elementor\Group_Control_Box_Shadow;

class Pixel_Card_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_card';
    }

    public function get_title() {
        return esc_html__('Pixel Card (Service)', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-info-box';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'pixel-it'),
            ]
        );

        $this->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'pixel-it'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-code',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'pixel-it'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Service Title', 'pixel-it'),
                'label_block' => true,
            ]
        );

        $this->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'pixel-it'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => esc_html__('Pixelated description content goes here.', 'pixel-it'),
            ]
        );

        $this->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'pixel-it'),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'pixel-it'),
                'default' => [
                    'url' => '#',
                    'is_external' => false,
                    'nofollow' => false,
                ],
            ]
        );
        
        $this->add_control(
            'link_text',
            [
                'label' => esc_html__('Link Text', 'pixel-it'),
                'type' => Controls_Manager::TEXT,
                'default' => esc_html__('Learn More', 'pixel-it'),
            ]
        );

        $this->end_controls_section();
        
        // Style Section
        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__('Style', 'pixel-it'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );
        
        $this->add_control(
            'style_type',
            [
                'label' => esc_html__('Card Style', 'pixel-it'),
                'type' => Controls_Manager::SELECT,
                'default' => 'default',
                'options' => [
                    'default' => 'Default (Pixel Box)',
                    'bordered' => 'Thick Border',
                    'gradient' => 'Gradient Border',
                    'glow' => 'Splendid Glow',
                    'service' => 'Service Card',
                ],
            ]
        );

        $this->add_control(
            'accent_color',
            [
                'label' => esc_html__('Accent Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#00f5d4',
                'selectors' => [
                    '{{WRAPPER}} .pixel-card__icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-card__link' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-card__title' => 'color: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-card' => 'background-color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-card' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-card' => 'color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-card' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $style_class = 'pixel-card--' . $settings['style_type'];
        
        echo '<div class="pixel-card ' . esc_attr($style_class) . '">';
        
        // Icon
        if ( ! empty( $settings['icon']['value'] ) ) {
            echo '<div class="pixel-card__icon">';
             \Elementor\Icons_Manager::render_icon( $settings['icon'], [ 'aria-hidden' => 'true' ] );
            echo '</div>';
        }
        
        // Title
        if ( ! empty( $settings['title'] ) ) {
            echo '<h3 class="pixel-card__title">' . esc_html( $settings['title'] ) . '</h3>';
        }
        
        // Description
        if ( ! empty( $settings['description'] ) ) {
            echo '<div class="pixel-card__description">' . esc_html( $settings['description'] ) . '</div>';
        }
        
        // Link
        if ( ! empty( $settings['link']['url'] ) ) {
            $this->add_link_attributes( 'link', $settings['link'] );
            echo '<a ' . $this->get_render_attribute_string( 'link' ) . ' class="pixel-card__link">';
            echo esc_html( $settings['link_text'] ) . ' &raquo;';
            echo '</a>';
        }
        
        echo '</div>';
    }
}
