<?php
/**
 * Pixel Text Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;

/**
 * Pixel Text Widget Class
 */
class Pixel_Text_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_text';
    }

    public function get_title() {
        return esc_html__('Pixel Text', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-text';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    public function get_keywords() {
        return ['text', 'paragraph', 'content', 'pixel', 'retro'];
    }

    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Content', 'pixel-it'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'text_content',
            [
                'label'       => esc_html__('Text', 'pixel-it'),
                'type'        => Controls_Manager::WYSIWYG,
                'default'     => '<p>Enter your retro-styled text content here. This text will display with the VT323 monospace font for that classic computer terminal look.</p>',
                'placeholder' => esc_html__('Enter your text', 'pixel-it'),
            ]
        );

        $this->add_control(
            'alignment',
            [
                'label'   => esc_html__('Alignment', 'pixel-it'),
                'type'    => Controls_Manager::CHOOSE,
                'options' => [
                    'left' => [
                        'title' => esc_html__('Left', 'pixel-it'),
                        'icon'  => 'eicon-text-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'pixel-it'),
                        'icon'  => 'eicon-text-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'pixel-it'),
                        'icon'  => 'eicon-text-align-right',
                    ],
                    'justify' => [
                        'title' => esc_html__('Justify', 'pixel-it'),
                        'icon'  => 'eicon-text-align-justify',
                    ],
                ],
                'default'   => 'left',
                'selectors' => [
                    '{{WRAPPER}} .pixel-text' => 'text-align: {{VALUE}};',
                ],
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
            'text_color',
            [
                'label'     => esc_html__('Text Color', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#eeeeee',
                'selectors' => [
                    '{{WRAPPER}} .pixel-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'font_size',
            [
                'label'      => esc_html__('Font Size', 'pixel-it'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range'      => [
                    'px' => [
                        'min' => 12,
                        'max' => 48,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 20,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .pixel-text' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'line_height',
            [
                'label'      => esc_html__('Line Height', 'pixel-it'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em'],
                'range'      => [
                    'em' => [
                        'min'  => 1,
                        'max'  => 3,
                        'step' => 0.1,
                    ],
                ],
                'default'    => [
                    'unit' => 'em',
                    'size' => 1.6,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .pixel-text' => 'line-height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'letter_spacing',
            [
                'label'      => esc_html__('Letter Spacing', 'pixel-it'),
                'type'       => Controls_Manager::SLIDER,
                'size_units' => ['px'],
                'range'      => [
                    'px' => [
                        'min' => 0,
                        'max' => 10,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 0,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .pixel-text' => 'letter-spacing: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'typing_effect',
            [
                'label'        => esc_html__('Typing Animation', 'pixel-it'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'pixel-it'),
                'label_off'    => esc_html__('No', 'pixel-it'),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'terminal_style',
            [
                'label'        => esc_html__('Terminal Style', 'pixel-it'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'pixel-it'),
                'label_off'    => esc_html__('No', 'pixel-it'),
                'return_value' => 'yes',
                'default'      => '',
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
                    '{{WRAPPER}} .pixel-text' => 'background-color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-text' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-text' => 'color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $classes = ['pixel-text'];
        
        if ($settings['typing_effect'] === 'yes') {
            $classes[] = 'pixel-text--typing';
        }
        
        if ($settings['terminal_style'] === 'yes') {
            $classes[] = 'pixel-text--terminal';
        }

        echo '<div class="' . esc_attr(implode(' ', $classes)) . '">';
        echo wp_kses_post($settings['text_content']);
        echo '</div>';
    }
}
