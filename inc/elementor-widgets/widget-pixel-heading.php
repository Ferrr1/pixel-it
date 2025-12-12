<?php
/**
 * Pixel Heading Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Text_Shadow;

/**
 * Pixel Heading Widget Class
 */
class Pixel_Heading_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_heading';
    }

    public function get_title() {
        return esc_html__('Pixel Heading', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-t-letter';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    public function get_keywords() {
        return ['heading', 'title', 'h1', 'h2', 'pixel', 'retro'];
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
            'heading_text',
            [
                'label'       => esc_html__('Heading Text', 'pixel-it'),
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => esc_html__('PIXEL HEADING', 'pixel-it'),
                'placeholder' => esc_html__('Enter your heading', 'pixel-it'),
            ]
        );

        $this->add_control(
            'heading_tag',
            [
                'label'   => esc_html__('HTML Tag', 'pixel-it'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'h1' => 'H1',
                    'h2' => 'H2',
                    'h3' => 'H3',
                    'h4' => 'H4',
                    'h5' => 'H5',
                    'h6' => 'H6',
                ],
                'default' => 'h2',
            ]
        );

        $this->add_control(
            'link',
            [
                'label'       => esc_html__('Link', 'pixel-it'),
                'type'        => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'pixel-it'),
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
                ],
                'default'   => 'left',
                'selectors' => [
                    '{{WRAPPER}} .pixel-heading' => 'text-align: {{VALUE}};',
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
                'default'   => '#00f5d4',
                'selectors' => [
                    '{{WRAPPER}} .pixel-heading__text' => 'color: {{VALUE}};',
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
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default'    => [
                    'unit' => 'px',
                    'size' => 24,
                ],
                'selectors'  => [
                    '{{WRAPPER}} .pixel-heading__text' => 'font-size: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'effect',
            [
                'label'   => esc_html__('Effect', 'pixel-it'),
                'type'    => Controls_Manager::SELECT,
                'options' => [
                    'none'     => esc_html__('None', 'pixel-it'),
                    'glow'     => esc_html__('Glow', 'pixel-it'),
                    'shadow'   => esc_html__('Pixel Shadow', 'pixel-it'),
                    'glitch'   => esc_html__('Glitch', 'pixel-it'),
                    'gradient' => esc_html__('Gradient', 'pixel-it'),
                ],
                'default' => 'none',
            ]
        );

        $this->add_control(
            'glow_color',
            [
                'label'     => esc_html__('Glow Color', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#00f5d4',
                'condition' => [
                    'effect' => 'glow',
                ],
                'selectors' => [
                    '{{WRAPPER}} .pixel-heading--glow .pixel-heading__text' => 'text-shadow: 0 0 10px {{VALUE}}, 0 0 20px {{VALUE}}, 0 0 30px {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'shadow_color',
            [
                'label'     => esc_html__('Shadow Color', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#9b5de5',
                'condition' => [
                    'effect' => 'shadow',
                ],
                'selectors' => [
                    '{{WRAPPER}} .pixel-heading--shadow .pixel-heading__text' => 'text-shadow: 4px 4px 0 {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'gradient_from',
            [
                'label'     => esc_html__('Gradient From', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#00f5d4',
                'condition' => [
                    'effect' => 'gradient',
                ],
            ]
        );

        $this->add_control(
            'gradient_to',
            [
                'label'     => esc_html__('Gradient To', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#f15bb5',
                'condition' => [
                    'effect' => 'gradient',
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
                    '{{WRAPPER}} .pixel-heading' => 'background-color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-heading' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-heading__text' => 'color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-heading__text' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        
        $tag = $settings['heading_tag'];
        $text = $settings['heading_text'];
        $effect = $settings['effect'];

        $effect_class = 'pixel-heading--' . $effect;

        // Build gradient style if needed
        $gradient_style = '';
        if ($effect === 'gradient') {
            $gradient_style = 'background: linear-gradient(90deg, ' . esc_attr($settings['gradient_from']) . ', ' . esc_attr($settings['gradient_to']) . '); -webkit-background-clip: text; -webkit-text-fill-color: transparent; background-clip: text;';
        }

        echo '<div class="pixel-heading ' . esc_attr($effect_class) . '">';
        
        if (!empty($settings['link']['url'])) {
            $this->add_link_attributes('link', $settings['link']);
            echo '<a ' . $this->get_render_attribute_string('link') . '>';
        }

        // Validate tag is allowed
        $allowed_tags = ['h1', 'h2', 'h3', 'h4', 'h5', 'h6'];
        $tag = in_array($tag, $allowed_tags, true) ? $tag : 'h2';
        
        echo '<' . $tag . ' class="pixel-heading__text ' . ($effect === 'glitch' ? 'glitch' : '') . '"';
        if ($effect === 'glitch') {
            echo ' data-text="' . esc_attr($text) . '"';
        }
        if ($gradient_style) {
            echo ' style="' . esc_attr($gradient_style) . '"';
        }
        echo '>' . esc_html($text) . '</' . $tag . '>';

        if (!empty($settings['link']['url'])) {
            echo '</a>';
        }
        
        echo '</div>';
    }
}
