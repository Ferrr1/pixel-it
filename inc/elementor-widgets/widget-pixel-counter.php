<?php
/**
 * Pixel Counter Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;

class Pixel_Counter_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_counter';
    }

    public function get_title() {
        return esc_html__('Pixel Counter', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-counter';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Stats', 'pixel-it'),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'number',
            [
                'label' => esc_html__('Number', 'pixel-it'),
                'type' => Controls_Manager::NUMBER,
                'default' => 100,
            ]
        );

        $repeater->add_control(
            'suffix',
            [
                'label' => esc_html__('Suffix', 'pixel-it'),
                'type' => Controls_Manager::TEXT,
                'default' => '+',
            ]
        );

        $repeater->add_control(
            'label',
            [
                'label' => esc_html__('Label', 'pixel-it'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Projects',
            ]
        );

        $this->add_control(
            'stats',
            [
                'label' => esc_html__('Stats Items', 'pixel-it'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'number' => 100,
                        'suffix' => '+',
                        'label' => 'Projects',
                    ],
                    [
                        'number' => 50,
                        'suffix' => '+',
                        'label' => 'Clients',
                    ],
                    [
                        'number' => 5,
                        'suffix' => '+',
                        'label' => 'Years',
                    ],
                ],
                'title_field' => '{{{ label }}}',
            ]
        );
        
        $this->add_control(
            'columns',
            [
                'label' => esc_html__('Columns', 'pixel-it'),
                'type' => Controls_Manager::SELECT,
                'default' => '3',
                'options' => [
                    '1' => '1 Column',
                    '2' => '2 Columns',
                    '3' => '3 Columns',
                    '4' => '4 Columns',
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
                    '{{WRAPPER}} .pixel-stat-item' => 'background-color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-stat-item' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-stat-item' => 'color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-stat-item' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if (empty($settings['stats'])) {
            return;
        }

        echo '<div class="pixel-stats-grid cols-' . esc_attr($settings['columns']) . '">';
        
        foreach ($settings['stats'] as $item) {
            echo '<div class="pixel-stat-item">';
            echo '<span class="pixel-stat-item__number" data-count="' . esc_attr($item['number']) . '">0' . esc_html($item['suffix']) . '</span>';
            echo '<span class="pixel-stat-item__label">' . esc_html($item['label']) . '</span>';
            echo '</div>';
        }
        
        echo '</div>';
        
    }
}

