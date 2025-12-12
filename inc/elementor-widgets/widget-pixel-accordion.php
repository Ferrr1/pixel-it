<?php
/**
 * Pixel Accordion Widget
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

/**
 * Pixel Accordion Widget Class
 */
class Pixel_Accordion_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_accordion';
    }

    public function get_title() {
        return esc_html__('Pixel Accordion', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-accordion';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    public function get_keywords() {
        return ['accordion', 'pixel', 'retro', 'image', 'list'];
    }

    protected function register_controls() {
        // Content Section
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Accordion Items', 'pixel-it'),
                'tab'   => Controls_Manager::TAB_CONTENT,
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'image',
            [
                'label'   => esc_html__('Image', 'pixel-it'),
                'type'    => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label'       => esc_html__('Title', 'pixel-it'),
                'type'        => Controls_Manager::TEXT,
                'default'     => esc_html__('Accordion Title', 'pixel-it'),
                'label_block' => true,
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label'       => esc_html__('Description', 'pixel-it'),
                'type'        => Controls_Manager::TEXTAREA,
                'default'     => esc_html__('Accordion description goes here.', 'pixel-it'),
                'show_label'  => true,
            ]
        );
        
        $repeater->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'pixel-it'),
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
            'items',
            [
                'label'       => esc_html__('Items', 'pixel-it'),
                'type'        => Controls_Manager::REPEATER,
                'fields'      => $repeater->get_controls(),
                'default'     => [
                    [
                        'title'       => esc_html__('Item #1', 'pixel-it'),
                        'description' => esc_html__('Description for item #1', 'pixel-it'),
                    ],
                    [
                        'title'       => esc_html__('Item #2', 'pixel-it'),
                        'description' => esc_html__('Description for item #2', 'pixel-it'),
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
            'accent_color',
            [
                'label'     => esc_html__('Accent Color', 'pixel-it'),
                'type'      => Controls_Manager::COLOR,
                'default'   => '#00f5d4',
                'selectors' => [
                    '{{WRAPPER}} .pixel-accordion__item.active' => 'border-color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-accordion__title' => 'color: {{VALUE}};',
                ],
            ]
        );
        
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'title_typography',
                'label' => esc_html__('Title Typography', 'pixel-it'),
                'selector' => '{{WRAPPER}} .pixel-accordion__title',
            ]
        );
        
        $this->add_group_control(
            Group_Control_Typography::get_type(),
            [
                'name' => 'desc_typography',
                'label' => esc_html__('Description Typography', 'pixel-it'),
                'selector' => '{{WRAPPER}} .pixel-accordion__desc',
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
                    '{{WRAPPER}} .pixel-accordion__item' => 'background-color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-accordion__item' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-accordion__item' => 'color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-accordion__item' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if (empty($settings['items'])) {
            return;
        }

        echo '<div class="pixel-accordion">';

        foreach ($settings['items'] as $index => $item) {
            $item_id = $item['_id'];
            $active_class = $index === 0 ? ' active' : '';
            
            echo '<div class="pixel-accordion__item' . esc_attr($active_class) . '" data-id="' . esc_attr($item_id) . '">';
            
            echo '<div class="pixel-accordion__header">';
            echo '<span class="pixel-accordion__icon">+</span>';
            echo '<h3 class="pixel-accordion__title">' . esc_html($item['title']) . '</h3>';
            echo '</div>'; // header

            echo '<div class="pixel-accordion__content">';
            if (!empty($item['image']['url'])) {
                echo '<div class="pixel-accordion__image-wrapper">';
                echo '<img src="' . esc_url($item['image']['url']) . '" alt="' . esc_attr($item['title']) . '" class="pixel-accordion__image">';
                echo '</div>';
            }
            echo '<div class="pixel-accordion__body">';
            echo '<p class="pixel-accordion__desc">' . esc_html($item['description']) . '</p>';
             if ( ! empty( $item['link']['url'] ) ) {
                $this->add_link_attributes( 'link_' . $index, $item['link'] );
                echo '<a ' . $this->get_render_attribute_string( 'link_' . $index ) . ' class="pixel-accordion__link">' . esc_html__('View Details', 'pixel-it') . '</a>';
            }
            echo '</div>'; // body
            echo '</div>'; // content
            
            echo '</div>'; // item
        }

        echo '</div>';
        
        // Inline script for basic accordion functionality
    }
}
