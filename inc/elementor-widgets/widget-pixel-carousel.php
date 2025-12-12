<?php
/**
 * Pixel Carousel Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;

class Pixel_Carousel_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_carousel';
    }

    public function get_title() {
        return esc_html__('Pixel Carousel', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-slider-push';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Slides', 'pixel-it'),
            ]
        );

        $this->add_control(
            'prev_icon',
            [
                'label' => esc_html__('Previous Icon', 'pixel-it'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-chevron-left',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $this->add_control(
            'next_icon',
            [
                'label' => esc_html__('Next Icon', 'pixel-it'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-chevron-right',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'image',
            [
                'label' => esc_html__('Image', 'pixel-it'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $repeater->add_control(
            'title',
            [
                'label' => esc_html__('Title', 'pixel-it'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Slide Title',
            ]
        );

        $repeater->add_control(
            'description',
            [
                'label' => esc_html__('Description', 'pixel-it'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => 'Slide description.',
            ]
        );

        $this->add_control(
            'slides',
            [
                'label' => esc_html__('Slides', 'pixel-it'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'title' => 'Slide 1',
                        'description' => 'Pixel art slide 1',
                    ],
                    [
                        'title' => 'Slide 2',
                        'description' => 'Pixel art slide 2',
                    ],
                ],
                'title_field' => '{{{ title }}}',
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'section_style_navigation',
            [
                'label' => esc_html__('Navigation', 'pixel-it'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'nav_icon_size',
            [
                'label' => esc_html__('Icon Size', 'pixel-it'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'em', 'rem'],
                'range' => [
                    'px' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .pixel-carousel__prev i, {{WRAPPER}} .pixel-carousel__next i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .pixel-carousel__prev svg, {{WRAPPER}} .pixel-carousel__next svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'nav_icon_color',
            [
                'label' => esc_html__('Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pixel-carousel__prev, {{WRAPPER}} .pixel-carousel__next' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-carousel__prev i, {{WRAPPER}} .pixel-carousel__next i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-carousel__prev svg, {{WRAPPER}} .pixel-carousel__next svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'nav_icon_bg_color',
            [
                'label' => esc_html__('Background Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pixel-carousel__prev, {{WRAPPER}} .pixel-carousel__next' => 'background: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-carousel' => 'background-color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-carousel' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-carousel' => 'color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-carousel' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        if (empty($settings['slides'])) {
            return;
        }
        
        // Simple Carousel Structure
        echo '<div class="pixel-carousel">';
        echo '<div class="pixel-carousel__container">';
        
        foreach ($settings['slides'] as $index => $slide) {
            echo '<div class="pixel-carousel__slide ' . ($index === 0 ? 'active' : '') . '">';
            if (!empty($slide['image']['url'])) {
                echo '<img src="' . esc_url($slide['image']['url']) . '" alt="' . esc_attr($slide['title']) . '" class="pixel-carousel__image">';
            }
            echo '<div class="pixel-carousel__content">';
            echo '<h3 class="pixel-carousel__title">' . esc_html($slide['title']) . '</h3>';
            echo '<div class="pixel-carousel__desc">' . esc_html($slide['description']) . '</div>';
            echo '</div>';
            echo '</div>';
        }
        
        echo '</div>'; // container
        
        // Controls
        echo '<button class="pixel-carousel__prev">';
        \Elementor\Icons_Manager::render_icon($settings['prev_icon'], ['aria-hidden' => 'true']);
        echo '</button>';
        
        echo '<button class="pixel-carousel__next">';
        \Elementor\Icons_Manager::render_icon($settings['next_icon'], ['aria-hidden' => 'true']);
        echo '</button>';
        echo '<div class="pixel-carousel__dots">';
        foreach ($settings['slides'] as $index => $slide) {
             echo '<span class="pixel-carousel__dot ' . ($index === 0 ? 'active' : '') . '" data-index="' . $index . '"></span>';
        }
        echo '</div>';
        
        echo '</div>'; // carousel wrapper

    }
}
