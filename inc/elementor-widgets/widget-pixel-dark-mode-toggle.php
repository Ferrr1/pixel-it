<?php
/**
 * Pixel Dark Mode Toggle Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;

class Pixel_Dark_Mode_Toggle_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_dark_mode_toggle';
    }

    public function get_title() {
        return esc_html__('Pixel Dark Mode Toggle', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-adjust';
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
            'icon_light',
            [
                'label' => esc_html__('Light Mode Icon', 'pixel-it'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-sun',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $this->add_control(
            'icon_dark',
            [
                'label' => esc_html__('Dark Mode Icon', 'pixel-it'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-moon',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $this->end_controls_section();

        // Style
        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__('Style', 'pixel-it'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'icon_size',
            [
                'label' => esc_html__('Size', 'pixel-it'),
                'type' => Controls_Manager::SLIDER,
                'default' => [
                    'size' => 24,
                    'unit' => 'px',
                ],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .pixel-dm-toggle-btn' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .pixel-dm-toggle-btn svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .pixel-dm-toggle-btn i' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'border_color',
            [
                'label' => esc_html__('Border Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pixel-dm-toggle-btn' => 'border-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Icon Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pixel-dm-toggle-btn' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-dm-toggle-btn i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-dm-toggle-btn svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'bg_color',
            [
                'label' => esc_html__('Background Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pixel-dm-toggle-btn' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        echo '<button class="pixel-dm-toggle-btn">';
        
        // Light Icon (Shows when NOT dark mode)
        echo '<span class="pixel-dm-icon moon">'; // This logic in JS switches display
        \Elementor\Icons_Manager::render_icon($settings['icon_dark'], ['aria-hidden' => 'true']); 
        echo '</span>';

        echo '<span class="pixel-dm-icon sun">';
        \Elementor\Icons_Manager::render_icon($settings['icon_light'], ['aria-hidden' => 'true']);
        echo '</span>';
        
        echo '</button>';
    }
}
