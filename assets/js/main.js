/**
 * Pixel IT Theme - Main JavaScript
 * 
 * @package PixelITTheme
 */

(function() {
    'use strict';

    // DOM Ready
    document.addEventListener('DOMContentLoaded', function() {
        initMobileMenu();
        initTypingEffect();
        initScrollEffects();
        initPixelCursor();
    });

    /**
     * Mobile Menu Toggle
     */
    function initMobileMenu() {
        const menuToggle = document.querySelector('.menu-toggle');
        const navigation = document.querySelector('.main-navigation');

        if (menuToggle && navigation) {
            menuToggle.addEventListener('click', function() {
                navigation.classList.toggle('active');
                
                const expanded = menuToggle.getAttribute('aria-expanded') === 'true';
                menuToggle.setAttribute('aria-expanded', !expanded);
                
                // Update button text
                menuToggle.textContent = navigation.classList.contains('active') 
                    ? '✕ CLOSE' 
                    : '☰ MENU';
            });

            // Close menu when clicking outside
            document.addEventListener('click', function(e) {
                if (!navigation.contains(e.target) && !menuToggle.contains(e.target)) {
                    navigation.classList.remove('active');
                    menuToggle.setAttribute('aria-expanded', 'false');
                    menuToggle.textContent = '☰ MENU';
                }
            });
        }
    }

    /**
     * Typing Effect for elements with .typewriter class
     */
    function initTypingEffect() {
        const typewriters = document.querySelectorAll('.typewriter');
        
        typewriters.forEach(function(element) {
            const text = element.textContent;
            element.textContent = '';
            element.style.visibility = 'visible';
            
            let i = 0;
            const speed = 50;
            
            function type() {
                if (i < text.length) {
                    element.textContent += text.charAt(i);
                    i++;
                    setTimeout(type, speed);
                }
            }
            
            // Start typing when element is in view
            const observer = new IntersectionObserver(function(entries) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        type();
                        observer.unobserve(entry.target);
                    }
                });
            });
            
            observer.observe(element);
        });
    }

    /**
     * Scroll Effects
     */
    function initScrollEffects() {
        // Add animation class when elements come into view
        const animatedElements = document.querySelectorAll('.pixel-card, .service-card, .post-card');
        
        const observer = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    entry.target.style.opacity = '1';
                    entry.target.style.transform = 'translateY(0)';
                }
            });
        }, {
            threshold: 0.1
        });
        
        animatedElements.forEach(function(el) {
            el.style.opacity = '0';
            el.style.transform = 'translateY(20px)';
            el.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            observer.observe(el);
        });

        // Header shrink on scroll
        const header = document.querySelector('.site-header');
        if (header) {
            window.addEventListener('scroll', function() {
                if (window.scrollY > 100) {
                    header.classList.add('scrolled');
                } else {
                    header.classList.remove('scrolled');
                }
            });
        }
    }

    /**
     * Pixel Cursor (optional - uncomment to enable)
     */
    function initPixelCursor() {
        // Uncomment below to enable custom pixel cursor
        /*
        const cursor = document.createElement('div');
        cursor.className = 'pixel-cursor';
        cursor.style.cssText = `
            width: 16px;
            height: 16px;
            background: var(--pixel-cyan);
            position: fixed;
            pointer-events: none;
            z-index: 10000;
            mix-blend-mode: difference;
        `;
        document.body.appendChild(cursor);

        document.addEventListener('mousemove', function(e) {
            cursor.style.left = e.clientX - 8 + 'px';
            cursor.style.top = e.clientY - 8 + 'px';
        });
        */
    }

    /**
     * Retro Sound Effects (optional)
     */
    function playSound(type) {
        // Sound effects disabled by default
        // Uncomment and add sound files to enable
        /*
        const sounds = {
            click: 'path/to/click.mp3',
            hover: 'path/to/hover.mp3'
        };
        
        if (sounds[type]) {
            const audio = new Audio(sounds[type]);
            audio.volume = 0.3;
            audio.play();
        }
        */
    }

    /**
     * Counter Animation for Stats
     */
    function animateCounter(element) {
        const target = parseInt(element.getAttribute('data-count'), 10);
        const duration = 2000;
        const step = target / (duration / 16);
        let current = 0;

        const timer = setInterval(function() {
            current += step;
            if (current >= target) {
                element.textContent = target;
                clearInterval(timer);
            } else {
                element.textContent = Math.floor(current);
            }
        }, 16);
    }

    // Initialize counters when in view
    const counters = document.querySelectorAll('[data-count]');
    if (counters.length) {
        const counterObserver = new IntersectionObserver(function(entries) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    animateCounter(entry.target);
                    counterObserver.unobserve(entry.target);
                }
            });
        });
        
        counters.forEach(function(counter) {
            counterObserver.observe(counter);
        });
    }

})();
