<?php
/**
 * Pixel Mobile Nav Widget (Bottom Bar)
 *
 * @package PixelITTheme
 */

if (!defined('ABSPATH')) {
    exit;
}

use Elementor\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Utils;
use Elementor\Icons_Manager;

class Pixel_Mobile_Nav_Widget extends Widget_Base {

    public function get_name() {
        return 'pixel_mobile_nav';
    }

    public function get_title() {
        return esc_html__('Pixel Mobile Nav', 'pixel-it');
    }

    public function get_icon() {
        return 'eicon-nav-menu';
    }

    public function get_categories() {
        return ['pixel-it'];
    }

    protected function register_controls() {
        $this->start_controls_section(
            'section_content',
            [
                'label' => esc_html__('Menu Items', 'pixel-it'),
            ]
        );

        $this->add_control(
            'hide_on_desktop',
            [
                'label' => esc_html__('Hide on Desktop', 'pixel-it'),
                'type' => Controls_Manager::SWITCHER,
                'default' => 'yes',
                'return_value' => 'yes',
            ]
        );

        $repeater = new \Elementor\Repeater();

        $repeater->add_control(
            'icon',
            [
                'label' => esc_html__('Icon', 'pixel-it'),
                'type' => Controls_Manager::ICONS,
                'default' => [
                    'value' => 'fas fa-home',
                    'library' => 'fa-solid',
                ],
            ]
        );

        $repeater->add_control(
            'label',
            [
                'label' => esc_html__('Label', 'pixel-it'),
                'type' => Controls_Manager::TEXT,
                'default' => 'Home',
            ]
        );

        $repeater->add_control(
            'link',
            [
                'label' => esc_html__('Link', 'pixel-it'),
                'type' => Controls_Manager::URL,
                'placeholder' => esc_html__('https://your-link.com', 'pixel-it'),
                'default' => [
                    'url' => '#',
                ],
            ]
        );
        
        $repeater->add_control(
             'is_active',
             [
                 'label' => esc_html__('Is Active?', 'pixel-it'),
                 'type' => Controls_Manager::SWITCHER,
                 'default' => '',
                 'return_value' => 'yes',
             ]
         );

        $this->add_control(
            'items',
            [
                'label' => esc_html__('Items', 'pixel-it'),
                'type' => Controls_Manager::REPEATER,
                'fields' => $repeater->get_controls(),
                'default' => [
                    [
                        'label' => 'Home',
                        'icon' => ['value' => 'fas fa-home', 'library' => 'fa-solid']
                    ],
                    [
                        'label' => 'Profile',
                        'icon' => ['value' => 'fas fa-user', 'library' => 'fa-solid']
                    ],
                    [
                        'label' => 'Settings',
                        'icon' => ['value' => 'fas fa-cog', 'library' => 'fa-solid']
                    ],
                ],
                'title_field' => '{{{ label }}}',
            ]
        );

        $this->end_controls_section();

        // Style Section
        $this->start_controls_section(
            'section_style',
            [
                'label' => esc_html__('Style', 'pixel-it'),
                'tab' => Controls_Manager::TAB_STYLE,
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
                    '{{WRAPPER}} .pixel-mobile-nav__container' => 'background-color: {{VALUE}} !important;',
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
                    'body.dark-mode {{WRAPPER}} .pixel-mobile-nav__container' => 'background-color: {{VALUE}} !important;',
                ],
            ]
        );

        $this->add_control(
            'text_color_light',
            [
                'label' => esc_html__('Light Mode Text/Icon Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#ffffff',
                'selectors' => [
                    '{{WRAPPER}} .pixel-mobile-nav__label' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-mobile-nav__icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-mobile-nav__icon svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'text_color_dark',
            [
                'label' => esc_html__('Dark Mode Text/Icon Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#eeeeee',
                'selectors' => [
                    'body.dark-mode {{WRAPPER}} .pixel-mobile-nav__label' => 'color: {{VALUE}};',
                    'body.dark-mode {{WRAPPER}} .pixel-mobile-nav__icon' => 'color: {{VALUE}};',
                    'body.dark-mode {{WRAPPER}} .pixel-mobile-nav__icon svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'nav_bg_color',
            [
                'label' => esc_html__('Custom Background Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '',
                'selectors' => [
                    '{{WRAPPER}} .pixel-mobile-nav__container' => 'background-color: {{VALUE}} !important; background: {{VALUE}} !important;',
                ],
                'description' => esc_html__('Overrides theme background if set', 'pixel-it'),
            ]
        );

        $this->add_control(
            'nav_opacity',
            [
                'label' => esc_html__('Opacity', 'pixel-it'),
                'type' => Controls_Manager::SLIDER,
                'range' => [
                    'px' => [
                        'min' => 0,
                        'max' => 1,
                        'step' => 0.05,
                    ],
                ],
                'default' => [
                    'unit' => 'px',
                    'size' => 1,
                ],
                'selectors' => [
                    '{{WRAPPER}} .pixel-mobile-nav__container' => 'opacity: {{SIZE}};',
                ],
            ]
        );

        $this->add_control(
            'nav_border_color',
            [
                'label' => esc_html__('Border Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#eeeeee',
                'selectors' => [
                    '{{WRAPPER}} .pixel-mobile-nav__container' => 'border-color: {{VALUE}};',
                ],
            ]
        );
        
         $this->add_control(
            'container_width',
            [
                'label' => esc_html__('Max Width', 'pixel-it'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', '%'],
                'range' => [
                    '%' => [
                        'min' => 10,
                        'max' => 100,
                    ],
                ],
                'default' => [
                    'unit' => '%',
                    'size' => 90,
                ],
                'selectors' => [
                    '{{WRAPPER}} .pixel-mobile-nav' => 'max-width: {{SIZE}}{{UNIT}};',
                ],
            ]
        );
        
        $this->add_control(
            'bottom_offset',
            [
                'label' => esc_html__('Bottom Offset', 'pixel-it'),
                'type' => Controls_Manager::SLIDER,
                'size_units' => ['px', 'rem'],
                'default' => [
                    'unit' => 'rem',
                    'size' => 2,
                ],
                'selectors' => [
                    '{{WRAPPER}} .pixel-mobile-nav' => 'bottom: {{SIZE}}{{UNIT}};',
                ],
            ]
        );

        $this->add_control(
            'icon_color',
            [
                'label' => esc_html__('Icon Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#aaaaaa',
                'selectors' => [
                    '{{WRAPPER}} .pixel-mobile-nav__icon' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-mobile-nav__icon svg' => 'fill: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'text_color',
            [
                'label' => esc_html__('Text Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#aaaaaa',
                'selectors' => [
                    '{{WRAPPER}} .pixel-mobile-nav__label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'text_active_color',
            [
                'label' => esc_html__('Text Active Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#fee440',
                'selectors' => [
                    '{{WRAPPER}} .pixel-mobile-nav__item.active .pixel-mobile-nav__label' => 'color: {{VALUE}};',
                ],
            ]
        );

         $this->add_control(
            'icon_hover_color',
            [
                'label' => esc_html__('Hover Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#00f5d4',
                'selectors' => [
                    '{{WRAPPER}} .pixel-mobile-nav__item:hover' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-mobile-nav__item:hover .pixel-mobile-nav__label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->add_control(
            'icon_active_color',
            [
                'label' => esc_html__('Active Color', 'pixel-it'),
                'type' => Controls_Manager::COLOR,
                'default' => '#fee440',
                'selectors' => [
                    '{{WRAPPER}} .pixel-mobile-nav__item.active' => 'color: {{VALUE}};',
                    '{{WRAPPER}} .pixel-mobile-nav__item.active .pixel-mobile-nav__label' => 'color: {{VALUE}};',
                ],
            ]
        );

        $this->end_controls_section();
    }

    protected function render() {
        $settings = $this->get_settings_for_display();

        $classes = 'pixel-mobile-nav';
        if ($settings['hide_on_desktop'] === 'yes') {
            $classes .= ' elementor-hidden-desktop elementor-hidden-tablet';
            // Note: Elementor has built-in classes, or we can use custom media queries
        }

        echo '<div class="' . esc_attr($classes) . '">';
        echo '<div class="pixel-mobile-nav__container">';
        
        foreach ($settings['items'] as $index => $item) {
            $active_class = ($item['is_active'] === 'yes') ? ' active' : '';
            
            // Check if current URL matches link (simple check)
            // Ideally done via JS or server side precise matching
            
            $link_url = $item['link']['url'];
            $this->add_link_attributes('link_' . $index, $item['link']);
            
            echo '<a ' . $this->get_render_attribute_string('link_' . $index) . ' class="pixel-mobile-nav__item' . $active_class . '">';
            echo '<div class="pixel-mobile-nav__icon">';
             Icons_Manager::render_icon($item['icon'], ['aria-hidden' => 'true']);
            echo '</div>';
            echo '<span class="pixel-mobile-nav__label">' . esc_html($item['label']) . '</span>';
            echo '</a>';
        }
        
        echo '</div>';
        echo '</div>';
    }
}
