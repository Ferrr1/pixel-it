<?php
/**
 * Pixel Tabs Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;

class Pixel_Tabs_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_tabs';
    }

    public function get_title() {
        return esc_html__('Pixel Tabs', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-tabs';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    protected function get_elementor_templates() {
        $templates = \Elementor\Plugin::instance()->templates_manager->get_source('local')->get_items();
        $options = ['0' => '— Select Template —'];
        
        if (!empty($templates)) {
            foreach ($templates as $template) {
                $options[$template['template_id']] = $template['title'] . ' (' . $template['type'] . ')';
            }
        }
        
        return $options;
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Tabs', 'pixel-it'),
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'pixel-it'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Tab Title',
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'content_type',
            [
                'label' => esc_html__('Content Type', 'pixel-it'),
                'type' => Controls_Manager::SELECT,
                'default' => 'content',
                'options' => [
                    'content' => esc_html__('Text/HTML', 'pixel-it'),
                    'template' => esc_html__('Saved Template', 'pixel-it'),
                ],
            ]
        );

        $repeater->add_control(
            'content',
            [
                'label' => esc_html__('Content', 'pixel-it'),
                'type' => Controls_Manager::WYSIWYG,
                'default' => 'Tab content goes here.',
                'condition' => [
                    'content_type' => 'content',
                ],
            ]
        );

        $repeater->add_control(
            'template_id',
            [
                'label' => esc_html__('Select Template', 'pixel-it'),
                'type' => Controls_Manager::SELECT,
                'options' => $this->get_elementor_templates(),
                'default' => '0',
                'condition' => [
                    'content_type' => 'template',
                ],
            ]
        );

        $this->add_control(
            'tabs',
            [
                'label' => esc_html__('Tabs Items', 'pixel-it'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'title' => 'Tab 1',
                        'content' => 'Content for tab 1.',
                    ],
                    [
                        'title' => 'Tab 2',
                        'content' => 'Content for tab 2.',
                    ],
                ],
                'title_field' => '{{{ title }}}',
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
                    '{{WRAPPER}} .pixel-tabs__tab' => 'background-color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-tabs__body' => 'background-color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-tabs__tab' => 'background-color: {{VALUE}};',
                    'body.dark-mode {{WRAPPER}} .pixel-tabs__body' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-tabs__text' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-tabs__content' => 'color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-tabs__text' => 'color: {{VALUE}};',
                    'body.dark-mode {{WRAPPER}} .pixel-tabs__content' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();
        $id = $this->get_id();

        if (empty($settings['tabs'])) {
            return;
        }

        echo '<div class="pixel-tabs" id="pixel-tabs-' . esc_attr($id) . '">';
        
        // Tab Headers
        echo '<div class="pixel-tabs__header">';
        foreach ($settings['tabs'] as $index => $tab) {
             $active_class = ($index === 0) ? ' active' : '';
             echo '<div class="pixel-tabs__tab' . $active_class . '" data-tab="' . $index . '">';
             echo '<span class="pixel-tabs__text">' . esc_html($tab['title']) . '</span>';
             echo '</div>';
        }
        echo '</div>';

        // Tab Content
        echo '<div class="pixel-tabs__body">';
        foreach ($settings['tabs'] as $index => $tab) {
             $active_class = ($index === 0) ? ' active' : '';
             echo '<div class="pixel-tabs__content' . $active_class . '" data-content="' . $index . '">';
             
             if ('template' === $tab['content_type'] && !empty($tab['template_id'])) {
                 echo \Elementor\Plugin::instance()->frontend->get_builder_content_for_display($tab['template_id']);
             } else {
                 echo wp_kses_post($tab['content']);
             }
             
             echo '</div>';
        }
        echo '</div>';
        
        echo '</div>'; // wrapper
        
    }
}
