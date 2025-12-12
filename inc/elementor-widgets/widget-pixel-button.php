<?php
/**
 * Pixel Button Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Icons_Manager;

/**
 * Pixel Button Widget Class
 */
class Pixel_Button_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_button';
    }

    public function get_title() {
        return esc_html__('Pixel Button', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-button';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    public function get_keywords() {
        return ['button', 'cta', 'link', 'pixel', 'retro'];
    }

    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Button', 'pixel-it'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $this->add_control(
            'button_text',
            [
                'label'       => esc_html__('Text', 'pixel-it'),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__('PRESS START', 'pixel-it'),
                'placeholder' => esc_html__('Button text', 'pixel-it'),
            ]
        );

        $this->add_control(
            'link',
            [
                'label'       => esc_html__('Link', 'pixel-it'),
                'type'        => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'pixel-it'),
                'default'     => [
                    'url' => '#',
                ],
            ]
        );

        $this->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'pixel-it'),
                'type'  => Controls_Manager::ICONS,
            ]
        );

        $this->add_control(
            'icon_position',
            [
                'label'   => esc_html__('Icon Position', 'pixel-it'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'before' => esc_html__('Before', 'pixel-it'),
                    'after'  => esc_html__('After', 'pixel-it'),
                ],
                'default' => 'before',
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
                        'icon'  => 'eicon-h-align-left',
                    ],
                    'center' => [
                        'title' => esc_html__('Center', 'pixel-it'),
                        'icon'  => 'eicon-h-align-center',
                    ],
                    'right' => [
                        'title' => esc_html__('Right', 'pixel-it'),
                        'icon'  => 'eicon-h-align-right',
                    ],
                ],
                'default'   => 'left',
                'selectors' => [
                    '{{WRAPPER}} .pixel-button-wrapper' => 'text-align: {{VALUE}};',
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
            'button_style',
            [
                'label'   => esc_html__('Button Style', 'pixel-it'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'primary'   => esc_html__('Primary (Cyan)', 'pixel-it'),
                    'secondary' => esc_html__('Secondary (Purple)', 'pixel-it'),
                    'warning'   => esc_html__('Warning (Yellow)', 'pixel-it'),
                    'danger'    => esc_html__('Danger (Pink)', 'pixel-it'),
                    'success'   => esc_html__('Success (Green)', 'pixel-it'),
                    'outline'   => esc_html__('Outline', 'pixel-it'),
                ],
                'default' => 'primary',
            ]
        );

        $this->add_control(
            'button_size',
            [
                'label'   => esc_html__('Size', 'pixel-it'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'sm' => esc_html__('Small', 'pixel-it'),
                    'md' => esc_html__('Medium', 'pixel-it'),
                    'lg' => esc_html__('Large', 'pixel-it'),
                ],
                'default' => 'md',
            ]
        );

        $this->add_control(
            'full_width',
            [
                'label'        => esc_html__('Full Width', 'pixel-it'),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__('Yes', 'pixel-it'),
                'label_off'    => esc_html__('No', 'pixel-it'),
                'return_value' => 'yes',
                'default'      => '',
            ]
        );

        $this->add_control(
            'hover_animation',
            [
                'label'        => esc_html__('Hover Animation', 'pixel-it'),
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
                    '{{WRAPPER}} .pixel-button' => 'background-color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'bg_color_dark',
            [
                'label' => esc_html__('Dark Mode Background', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#9b5de5',
                'selectors' => [
                    'body.dark-mode {{WRAPPER}} .pixel-button' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'text_color_dark',
            [
                'label' => esc_html__('Dark Mode Text Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    'body.dark-mode {{WRAPPER}} .pixel-button' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        // Validate button_style
        $allowed_styles = ['primary', 'secondary', 'warning', 'danger', 'success', 'outline'];
        $button_style = in_array($settings['button_style'], $allowed_styles, true) ? $settings['button_style'] : 'primary';

        // Validate button_size
        $allowed_sizes = ['sm', 'md', 'lg'];
        $button_size = in_array($settings['button_size'], $allowed_sizes, true) ? $settings['button_size'] : 'md';

        $classes = [
            'pixel-button',
            'pixel-button--' . $button_style,
            'pixel-button--' . $button_size,
        ];

        if ($settings['full_width'] === 'yes') {
            $classes[] = 'pixel-button--full';
        }

        if ($settings['hover_animation'] === 'yes') {
            $classes[] = 'pixel-button--animated';
        }

        $this->add_link_attributes('button', $settings['link']);
        $this->add_render_attribute('button', 'class', implode(' ', $classes));

        echo '<div class="pixel-button-wrapper">';
        echo '<a ' . $this->get_render_attribute_string('button') . '>';

        // Icon before
        if (!empty($settings['icon']['value']) && $settings['icon_position'] === 'before') {
            echo '<span class="pixel-button__icon">';
            Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']);
            echo '</span>';
        }

        echo '<span class="pixel-button__text">' . esc_html($settings['button_text']) . '</span>';

        // Icon after
        if (!empty($settings['icon']['value']) && $settings['icon_position'] === 'after') {
            echo '<span class="pixel-button__icon">';
            Icons_Manager::render_icon($settings['icon'], ['aria-hidden' => 'true']);
            echo '</span>';
        }

        echo '</a>';
        echo '</div>';
    }
}
