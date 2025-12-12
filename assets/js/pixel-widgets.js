/**
 * Pixel IT Theme - Widget Animations using GSAP
 * 
 * Handles all interactive behavior and animations for Elementor widgets.
 */

(function($) {
    'use strict';

    /**
     * 1. Pixel Accordion Handler
     */
    const initAccordion = ($scope) => {
        const $accordion = $scope.find('.pixel-accordion');
        if (!$accordion.length) return;

        const $headers = $accordion.find('.pixel-accordion__header');

        $headers.off('click').on('click', function() {
            const $item = $(this).parent();
            const $content = $item.find('.pixel-accordion__content');
            const $icon = $item.find('.pixel-accordion__icon');
            const isActive = $item.hasClass('active');

            // Close other items in this accordion
            $accordion.find('.pixel-accordion__item.active').not($item).each(function() {
                const $otherItem = $(this);
                const $otherContent = $otherItem.find('.pixel-accordion__content');
                
                $otherItem.removeClass('active');
                gsap.to($otherContent, {
                    height: 0,
                    opacity: 0,
                    duration: 0.3,
                    display: 'none',
                    ease: 'power2.out'
                });
            });

            // Toggle current item
            if (isActive) {
                // Close
                $item.removeClass('active');
                gsap.to($content, {
                    height: 0,
                    opacity: 0,
                    duration: 0.3,
                    display: 'none',
                    ease: 'power2.out'
                });
            } else {
                // Open
                $item.addClass('active');
                gsap.fromTo($content, 
                    { height: 0, opacity: 0, display: 'none' },
                    { height: 'auto', opacity: 1, display: 'block', duration: 0.3, ease: 'power2.out' }
                );
            }
            
            // Recalculate ScrollTrigger if present
            setTimeout(() => ScrollTrigger.refresh(), 350);
        });
    };

    /**
     * 2. Pixel Carousel Handler
     */
    const initCarousel = ($scope) => {
        const $carousel = $scope.find('.pixel-carousel');
        if (!$carousel.length) return;

        const $slides = $carousel.find('.pixel-carousel__slide');
        const $dots = $carousel.find('.pixel-carousel__dot');
        const $prev = $carousel.find('.pixel-carousel__prev');
        const $next = $carousel.find('.pixel-carousel__next');
        let currentIndex = 0;
        const totalSlides = $slides.length;
        let isAnimating = false;

        // Initialize first slide
        gsap.set($slides, { opacity: 0, zIndex: 0, display: 'none' });
        gsap.set($slides.eq(0), { opacity: 1, zIndex: 2, display: 'flex' });
        $slides.eq(0).addClass('active');

        const goToSlide = (index) => {
            if (isAnimating || index === currentIndex) return;
            isAnimating = true;

            const $current = $slides.eq(currentIndex);
            const $nextSlide = $slides.eq(index);

            // Update dots
            $dots.removeClass('active').eq(index).addClass('active');

            // Set initial state for next slide
            gsap.set($nextSlide, { display: 'flex', zIndex: 2, opacity: 0 });
            gsap.set($current, { zIndex: 1 });

            // "Pixelated" Step Animation
            const tl = gsap.timeline({
                onComplete: () => {
                    isAnimating = false;
                    currentIndex = index;
                    $current.removeClass('active').hide();
                    $nextSlide.addClass('active');
                    gsap.set($current, { zIndex: 0 });
                }
            });

            // Rough step animation for retro feel
            tl.to($current, { 
                opacity: 0, 
                duration: 0.4, 
                ease: "steps(4)" 
            })
            .to($nextSlide, { 
                opacity: 1, 
                duration: 0.4, 
                ease: "steps(4)" 
            }, "<"); 
        };

        $next.off('click').on('click', () => {
            const nextIndex = (currentIndex + 1) % totalSlides;
            goToSlide(nextIndex);
        });

        $prev.off('click').on('click', () => {
            const prevIndex = (currentIndex - 1 + totalSlides) % totalSlides;
            goToSlide(prevIndex);
        });

        $dots.off('click').on('click', function() {
            const index = $(this).data('index'); // Use data-index
            goToSlide(index);
        });
    };

    /**
     * 3. Pixel Tabs Handler
     */
    const initTabs = ($scope) => {
        const $container = $scope.find('.pixel-tabs');
        if (!$container.length) return;

        const $tabs = $container.find('.pixel-tabs__tab');
        const $body = $container.find('.pixel-tabs__body');
        const $contents = $container.find('.pixel-tabs__content');

        // Ensure container has relative positioning for absolute children
        $body.css('position', 'relative');
        
        // Initial set
        const $initialActive = $contents.filter('.active');
        if ($initialActive.length) {
            gsap.set($initialActive, { position: 'relative', opacity: 1, display: 'block', x: 0 });
        }

        $tabs.off('click').on('click', function() {
            const $this = $(this);
            if ($this.hasClass('active')) return;

            const index = $this.data('tab');
            const $newContent = $contents.filter(`[data-content="${index}"]`);
            const $activeContent = $contents.filter('.active');
            
            if ($newContent.length === 0 || $newContent.is($activeContent)) return;

            // Kill overlapping tweens
            gsap.killTweensOf($contents);
            gsap.killTweensOf($body);

            $tabs.removeClass('active');
            $this.addClass('active');

            // 1. Get Heights
            const currentHeight = $body.outerHeight();
            
            // Prepare new content safely to get its height
            $newContent.css({
                display: 'block',
                visibility: 'hidden',
                position: 'absolute',
                width: '100%',
                top: 0,
                left: 0,
                boxSizing: 'border-box' // Ensure it respects padding
            });
            
            // Adjust body height temporarily to measure if needed, but absolute helps. 
            // Better: just measure height of new content now.
            // We need to account for padding of body.
            // Actually, let's just use GSAP to animate height.
            
            const targetHeight = $newContent.outerHeight() + ($body.outerHeight() - $body.height()); // content + padding

            // Reset visibility for animation
            $newContent.css({ visibility: 'visible', opacity: 0, x: 50 });
            
            // 2. Animate Height
            gsap.to($body, {
                height: targetHeight,
                duration: 0.3,
                ease: 'power2.inOut'
            });

            // 3. Out Animation
            if ($activeContent.length) {
                // Determine direction based on index? For now simple crossfade slide
                $activeContent.removeClass('active');
                gsap.to($activeContent, {
                    x: -50,
                    opacity: 0,
                    duration: 0.3,
                    ease: 'power2.inOut',
                    onComplete: () => {
                        $activeContent.hide();
                    }
                });
            }

            // 4. In Animation
            $newContent.addClass('active'); // Mark as active for logic, but style handled by GSAP
            gsap.to($newContent, {
                x: 0,
                opacity: 1,
                duration: 0.3,
                delay: 0.1, // Slight overlap
                ease: 'power2.out',
                onComplete: () => {
                    // Reset to flow layout after animation
                    $body.css('height', 'auto'); 
                    $newContent.css({ position: 'relative' });
                    ScrollTrigger.refresh();
                }
            });
        });
    };

    /**
     * 4. Pixel Counter Handler
     */
    const initCounter = ($scope) => {
        const $items = $scope.find('.pixel-stat-item');
        if (!$items.length) return;

        $items.each(function() {
            const $item = $(this);
            const $number = $item.find('.pixel-stat-item__number');
            const target = parseInt($number.attr('data-count'));
            
            const text = $number.text();
            const suffix = text.replace(/[0-9]/g, '');

            ScrollTrigger.create({
                trigger: $item,
                start: "top 85%",
                once: true,
                onEnter: () => {
                    $item.addClass('animated');
                    const counter = { val: 0 };
                    gsap.to(counter, {
                        val: target,
                        duration: 1.5,
                        ease: "steps(10)", // Retro step counting
                        onUpdate: () => {
                            $number.text(Math.floor(counter.val) + suffix);
                        }
                    });
                }
            });
        });
    };

    /**
     * 5. Pixel Mobile Nav Handler
     */
    const initMobileNav = ($scope) => {
        const $mobileNav = $scope.find('.pixel-mobile-nav');
        if (!$mobileNav.length) return;

        // Ensure we don't re-animate if already visible
        if ($mobileNav.data('initialized')) return;

        gsap.fromTo($mobileNav, 
            { y: 100, opacity: 0 },
            {
                y: 0,
                opacity: 1,
                duration: 0.8,
                ease: 'back.out(1.2)',
                delay: 0.5,
                onComplete: () => $mobileNav.data('initialized', true)
            }
        );
    };

    /**
     * 6. Alert Dialog Handler
     */
    const initAlert = ($scope) => {
        const $alert = $scope.find('.pixel-alert');
        if (!$alert.length) return;

        gsap.from($alert, {
            scale: 0.8,
            opacity: 0,
            duration: 0.4,
            ease: "back.out(1.5)",
            scrollTrigger: {
                trigger: $alert,
                start: "top 90%"
            }
        });
        
        $alert.find('.pixel-alert__close, .pixel-alert__btn--dismiss').off('click').on('click', function(e) {
            e.preventDefault(); // Prevent default if it's a link
            gsap.to($alert, {
                scale: 0.9,
                opacity: 0,
                duration: 0.2,
                onComplete: () => $alert.slideUp(200, () => $alert.remove())
            });
        });
    };

    /**
     * 7. Testimonial Handler
     */
    const initTestimonial = ($scope) => {
        const $testimonial = $scope.find('.pixel-testimonial');
        if (!$testimonial.length) return;

        gsap.from($testimonial, {
            y: 30,
            opacity: 0,
            duration: 0.6,
            ease: "power2.out",
            scrollTrigger: {
                trigger: $testimonial,
                start: "top 85%"
            }
        });
    };
    
    /**
     * NEW: 8. Card Widget Handler
     */
    const initCard = ($scope) => {
        const $card = $scope.find('.pixel-card');
        if (!$card.length) return;
        
        // Simple hover effect augmentation if needed, mainly CSS handled
        // or a scroll entry
        gsap.from($card, {
            y: 20,
            opacity: 0,
            duration: 0.5,
            ease: "steps(4)",
            scrollTrigger: {
                trigger: $card,
                start: "top 90%"
            }
        });
    };


    // Run on Elementor Frontend Init
    $(window).on('elementor/frontend/init', function() {
        console.log('Pixel IT Theme: GSAP Widgets Initialized V2');
        
        gsap.registerPlugin(ScrollTrigger);

        // Hook into specific widget types
        elementorFrontend.hooks.addAction('frontend/element_ready/pixel_accordion.default', initAccordion);
        elementorFrontend.hooks.addAction('frontend/element_ready/pixel_carousel.default', initCarousel);
        elementorFrontend.hooks.addAction('frontend/element_ready/pixel_tabs.default', initTabs);
        elementorFrontend.hooks.addAction('frontend/element_ready/pixel_counter.default', initCounter);
        elementorFrontend.hooks.addAction('frontend/element_ready/pixel_mobile_nav.default', initMobileNav);
        elementorFrontend.hooks.addAction('frontend/element_ready/pixel_alert.default', initAlert);
        elementorFrontend.hooks.addAction('frontend/element_ready/pixel_testimonial.default', initTestimonial);
        elementorFrontend.hooks.addAction('frontend/element_ready/pixel_card.default', initCard);
    });

})(jQuery);
