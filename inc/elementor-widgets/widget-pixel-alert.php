<?php
/**
 * Pixel Alert Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;

class Pixel_Alert_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_alert';
    }

    public function get_title() {
        return esc_html__('Pixel Alert', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-alert';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Alert Content', 'pixel-it'),
            ]
        );

        $this->add_control(
            'type',
            [
                'label' => esc_html__('Type', 'pixel-it'),
                'type' => Controls_Manager::SELECT,
                'default' => 'info',
                'options' => [
                    'info' => 'Info',
                    'warning' => 'Warning',
                    'error' => 'Error',
                    'success' => 'Success',
                ],
            ]
        );

        $this->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'pixel-it'),
                'type' => Controls_Manager::TEXT,
                'default' => 'System Alert',
            ]
        );

        $this->add_control(
            'message',
            [
                'label' => esc_html__('Message', 'pixel-it'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => 'An important system message has occurred.',
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label' => esc_html__('Button Text', 'pixel-it'),
                'type' => Controls_Manager::TEXT,
                'default' => 'OK',
            ]
        );
        
        $this->add_control(
            'link',
            [
                'label' => esc_html__('Button Link', 'pixel-it'),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'pixel-it'),
                'default' => [
                    'url' => '',
                    'is_external' => true,
                    'nofollow' => true,
                    'custom_attributes' => '',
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
                    '{{WRAPPER}} .pixel-alert' => 'background-color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-alert' => 'background-color: {{VALUE}}; top: 2px; left: 2px; box-shadow: none;', 
                    // Note: Resetting box-shadow for dark mode alert might be needed if user wants flat look, but sticking to bg color for now.
                    // Actually, alert widget CSS has specific 'pixel-alert--dark' class logic in CSS but we are overriding with inline styles here.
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
                    '{{WRAPPER}} .pixel-alert' => 'color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-alert' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $icon = 'info-circle';
        if ($settings['type'] === 'warning') $icon = 'exclamation-triangle';
        if ($settings['type'] === 'error') $icon = 'times-circle';
        if ($settings['type'] === 'success') $icon = 'check-circle';

        echo '<div class="pixel-alert pixel-alert--' . esc_attr($settings['type']) . '">';
        
        echo '<div class="pixel-alert__header">';
        echo '<span class="pixel-alert__title-icon"><i class="fas fa-' . $icon . '"></i></span>';
        echo '<span class="pixel-alert__title-text">' . esc_html($settings['title']) . '</span>';
        echo '<span class="pixel-alert__close">X</span>';
        echo '</div>';
        
        echo '<div class="pixel-alert__body">';
        echo '<div class="pixel-alert__icon-large"><i class="fas fa-' . $icon . '"></i></div>';
        echo '<div class="pixel-alert__content">';
        echo '<p>' . esc_html($settings['message']) . '</p>';
        echo '</div>';
        echo '</div>';
        
        echo '<div class="pixel-alert__footer">';
        
        if (!empty($settings['link']['url'])) {
             $this->add_link_attributes('button', $settings['link']);
             echo '<a ' . $this->get_render_attribute_string('button') . ' class="pixel-alert__btn">' . esc_html($settings['button_text']) . '</a>';
        } else {
             // Default close behavior if no link
             echo '<button class="pixel-alert__btn pixel-alert__btn--dismiss">' . esc_html($settings['button_text']) . '</button>';
        }
        
        echo '</div>';
        
        echo '</div>';
        
    }
}
