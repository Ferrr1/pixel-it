<?php
/**
 * Pixel Testimonial Widget
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;

class Pixel_Testimonial_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_testimonial';
    }

    public function get_title() {
        return esc_html__('Pixel Testimonial', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-testimonial';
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
            'image',
            [
                'label' => esc_html__('Avatar', 'pixel-it'),
                'type' => Controls_Manager::MEDIA,
                'default' => [
                    'url' => Utils::get_placeholder_image_src(),
                ],
            ]
        );

        $this->add_control(
            'name',
            [
                'label' => esc_html__('Name', 'pixel-it'),
                'type' => Controls_Manager::TEXT,
                'default' => 'John Doe',
            ]
        );

        $this->add_control(
            'role',
            [
                'label' => esc_html__('Role', 'pixel-it'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Web Developer',
            ]
        );

        $this->add_control(
            'content',
            [
                'label' => esc_html__('Testimonial', 'pixel-it'),
                'type' => Controls_Manager::TEXTAREA,
                'default' => 'This is the best retro theme I have ever seen! Totally radical!',
            ]
        );
        
        $this->add_control(
            'icon_filled',
            [
                'label' => esc_html__('Filled Star Icon', 'pixel-it'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-star',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $this->add_control(
            'icon_empty',
            [
                'label' => esc_html__('Empty Star Icon', 'pixel-it'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'far fa-star',
                    'library' => 'fa-regular',
                ],
            ]
        );

        $this->add_control(
            'rating',
            [
                'label' => esc_html__('Rating', 'pixel-it'),
                'type' => Controls_Manager::NUMBER,
                'min' => 1,
                'max' => 5,
                'step' => 1,
                'default' => 5,
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'section_style_rating',
            [
                'label' => esc_html__('Rating', 'pixel-it'),
                'tab' => Controls_Manager::TAB_STYLE,
            ]
        );

        $this->add_responsive_control(
            'rating_icon_size',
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
                    '{{WRAPPER}} .pixel-testimonial__stars i' => 'font-size: {{SIZE}}{{UNIT}};',
                    '{{WRAPPER}} .pixel-testimonial__stars svg' => 'width: {{SIZE}}{{UNIT}}; height: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'rating_icon_color',
            [
                'label' => esc_html__('Icon Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'selectors' => [
                    '{{WRAPPER}} .pixel-testimonial__stars i' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-testimonial__stars svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'rating_direction',
            [
                'label' => esc_html__('Direction', 'pixel-it'),
                'type' => Controls_Manager::SELECT,
                'options' => [
                    'row' => esc_html__('Horizontal', 'pixel-it'),
                    'column' => esc_html__('Vertical', 'pixel-it'),
                ],
                'default' => 'row',
                'selectors' => [
                    '{{WRAPPER}} .pixel-testimonial__stars' => 'flex-direction: {{VALUE}}; display: flex; align-items: center;',
                ],
            ]
        );

        $this->add_responsive_control(
            'rating_gap',
            [
                'label' => esc_html__('Gap', 'pixel-it'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 50,
                    ],
                ],
                'selectors' => [
                    '{{WRAPPER}} .pixel-testimonial__stars' => 'gap: {{SIZE}}{{UNIT}};',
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
                    '{{WRAPPER}} .pixel-testimonial__box' => 'background-color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-testimonial__box' => 'background-color: {{VALUE}};',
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
                    '{{WRAPPER}} .pixel-testimonial__box' => 'color: {{VALUE}};',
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
                    'body.dark-mode {{WRAPPER}} .pixel-testimonial__box' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        echo '<div class="pixel-testimonial">';
        echo '<div class="pixel-testimonial__box">';
        
        echo '<div class="pixel-testimonial__header">';
        if (!empty($settings['image']['url'])) {
            echo '<div class="pixel-testimonial__avatar-wrapper">';
            echo '<img src="' . esc_url($settings['image']['url']) . '" alt="' . esc_attr($settings['name']) . '" class="pixel-testimonial__avatar">';
            echo '</div>';
        }
        echo '<div class="pixel-testimonial__meta">';
        echo '<h4 class="pixel-testimonial__name">' . esc_html($settings['name']) . '</h4>';
        echo '<span class="pixel-testimonial__role">' . esc_html($settings['role']) . '</span>';
        
        // Stars
        echo '<div class="pixel-testimonial__stars">';
        for ($i = 1; $i <= 5; $i++) {
            if ($i <= $settings['rating']) {
                \Elementor\Icons_Manager::render_icon($settings['icon_filled'], ['class' => 'filled']);
            } else {
                \Elementor\Icons_Manager::render_icon($settings['icon_empty'], ['aria-hidden' => 'true']);
            }
        }
        echo '</div>';
        
        echo '</div>'; // meta
        echo '</div>'; // header
        
        echo '<div class="pixel-testimonial__content">';
        echo '<p>"' . esc_html($settings['content']) . '"</p>';
        echo '</div>';
        
        echo '</div>'; // box
        // Triangle pointer for speech bubble effect
        echo '<div class="pixel-testimonial__pointer"></div>';
        echo '</div>';
    }
}
