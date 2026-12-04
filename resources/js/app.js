const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('[data-image-preview-input]').forEach((inputElement) => {
        const previewId = inputElement.dataset.imagePreviewTarget;
        const preview = previewId ? document.getElementById(previewId) : null;

        if (!(inputElement instanceof HTMLInputElement) || !(preview instanceof HTMLImageElement)) {
            return;
        }

        let previewUrl = null;

        inputElement.addEventListener('change', () => {
            const file = inputElement.files?.[0];

            if (!file) {
                return;
            }

            if (previewUrl) {
                URL.revokeObjectURL(previewUrl);
            }

            previewUrl = URL.createObjectURL(file);
            preview.src = previewUrl;
            preview.classList.remove('hidden');
        });
    });

    const revealElements = document.querySelectorAll('.reveal');

    if ('IntersectionObserver' in window && revealElements.length > 0) {
        const revealObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    entry.target.classList.toggle('is-visible', entry.isIntersecting);
                });
            },
            { threshold: 0.1, rootMargin: '0px 0px -6% 0px' },
        );

        revealElements.forEach((element) => revealObserver.observe(element));
    } else {
        revealElements.forEach((element) => element.classList.add('is-visible'));
    }

    const counters = document.querySelectorAll('[data-counter]');

    if (counters.length > 0) {
        const runCounter = (element) => {
            const target = Number(element.dataset.counter || 0);
            const suffix = element.dataset.suffix || '';

            if (prefersReducedMotion) {
                element.textContent = `${target}${suffix}`;

                return;
            }

            const start = performance.now();
            const duration = 1600;

            const tick = (now) => {
                const progress = Math.min((now - start) / duration, 1);
                const eased = 1 - Math.pow(1 - progress, 3);

                element.textContent = `${Math.round(target * eased)}${suffix}`;

                if (progress < 1) {
                    requestAnimationFrame(tick);
                } else {
                    element.textContent = `${target}${suffix}`;
                }
            };

            requestAnimationFrame(tick);
        };

        const counterObserver = new IntersectionObserver(
            (entries) => {
                entries.forEach((entry) => {
                    if (entry.isIntersecting) {
                        runCounter(entry.target);
                        counterObserver.unobserve(entry.target);
                    }
                });
            },
            { threshold: 0.35 },
        );

        counters.forEach((counter) => {
            counter.textContent = `0${counter.dataset.suffix || ''}`;
            counterObserver.observe(counter);
        });
    }

    const slider = document.querySelector('[data-hero-slider]');

    if (slider) {
        const slides = Array.from(slider.querySelectorAll('[data-slide]'));
        const dots = Array.from(slider.querySelectorAll('[data-dot]'));
        let currentSlide = 0;
        let autoplay;
        let pointerStartX = null;
        let pointerId = null;

        const showSlide = (index) => {
            currentSlide = (index + slides.length) % slides.length;

            slides.forEach((slide, slideIndex) => {
                const isActive = slideIndex === currentSlide;
                slide.classList.toggle('is-active', isActive);
                slide.toggleAttribute('inert', !isActive);
                slide.setAttribute('aria-hidden', isActive ? 'false' : 'true');
            });

            dots.forEach((dot, dotIndex) => {
                const isActive = dotIndex === currentSlide;
                dot.classList.toggle('is-active', isActive);
                dot.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });
        };

        const stopAutoplay = () => window.clearInterval(autoplay);

        const startAutoplay = () => {
            stopAutoplay();

            if (prefersReducedMotion) {
                return;
            }

            autoplay = window.setInterval(() => showSlide(currentSlide + 1), 5500);
        };

        slider.querySelectorAll('[data-hero-next]').forEach((button) => {
            button.addEventListener('click', () => {
                showSlide(currentSlide + 1);
                startAutoplay();
            });
        });

        slider.querySelectorAll('[data-hero-prev]').forEach((button) => {
            button.addEventListener('click', () => {
                showSlide(currentSlide - 1);
                startAutoplay();
            });
        });

        dots.forEach((dot) => {
            dot.addEventListener('click', () => {
                showSlide(Number(dot.dataset.index));
                startAutoplay();
            });
        });

        slider.addEventListener('pointerdown', (event) => {
            if (event.target.closest('button, a')) {
                return;
            }

            pointerStartX = event.clientX;
            pointerId = event.pointerId;
            slider.setPointerCapture?.(event.pointerId);
            stopAutoplay();
        });

        slider.addEventListener('pointerup', (event) => {
            if (pointerStartX === null || pointerId !== event.pointerId) {
                return;
            }

            const delta = event.clientX - pointerStartX;
            pointerStartX = null;
            pointerId = null;

            if (Math.abs(delta) > 50) {
                showSlide(currentSlide + (delta < 0 ? 1 : -1));
            }

            startAutoplay();
        });

        slider.addEventListener('pointercancel', () => {
            pointerStartX = null;
            pointerId = null;
            startAutoplay();
        });

        slider.addEventListener('mouseenter', stopAutoplay);
        slider.addEventListener('mouseleave', startAutoplay);
        slider.addEventListener('focusin', stopAutoplay);
        slider.addEventListener('focusout', () => {
            if (!slider.contains(document.activeElement)) {
                startAutoplay();
            }
        });

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopAutoplay();
            } else {
                startAutoplay();
            }
        });

        showSlide(0);
        startAutoplay();
    }

    const header = document.querySelector('[data-header]');
    const progressBar = document.querySelector('#scroll-progress');
    const backToTop = document.querySelector('#back-to-top');
    const socialRail = document.querySelector('#social-rail');

    const handleScroll = () => {
        const scrollTop = window.scrollY;

        if (header) {
            header.classList.toggle('is-scrolled', scrollTop > 12);
        }

        if (progressBar) {
            const scrollable = document.documentElement.scrollHeight - window.innerHeight;
            progressBar.style.width = `${scrollable > 0 ? (scrollTop / scrollable) * 100 : 0}%`;
        }

        if (backToTop) {
            backToTop.classList.toggle('is-visible', scrollTop > 620);
        }

        if (socialRail) {
            socialRail.classList.toggle('is-visible', scrollTop > 300);
        }
    };

    window.addEventListener('scroll', handleScroll, { passive: true });
    handleScroll();

    if (backToTop) {
        backToTop.addEventListener('click', () => {
            window.scrollTo({ top: 0, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        });
    }

    const menuToggle = document.querySelector('[data-mobile-toggle]');
    const mobileMenu = document.querySelector('[data-mobile-menu]');

    if (menuToggle && mobileMenu) {
        const openIcon = menuToggle.querySelector('[data-icon-open]');
        const closeIcon = menuToggle.querySelector('[data-icon-close]');

        const setMenuOpen = (open) => {
            menuToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            mobileMenu.classList.toggle('is-open', open);
            openIcon?.classList.toggle('hidden', open);
            closeIcon?.classList.toggle('hidden', !open);
        };

        menuToggle.addEventListener('click', () => {
            setMenuOpen(menuToggle.getAttribute('aria-expanded') !== 'true');
        });

        mobileMenu.querySelectorAll('a').forEach((link) => {
            link.addEventListener('click', () => setMenuOpen(false));
        });

        window.addEventListener('resize', () => {
            if (window.innerWidth >= 1024) {
                setMenuOpen(false);
            }
        });
    }

    document.querySelectorAll('[data-submit-form]').forEach((form) => {
        const button = form.querySelector('[type="submit"]');
        const label = button?.querySelector('[data-submit-label]');
        const spinner = button?.querySelector('[data-submit-spinner]');
        const feedback = form.parentElement?.querySelector('[data-ajax-feedback]');

        const setLoading = (loading) => {
            if (button) {
                button.disabled = loading;
                button.classList.toggle('cursor-wait', loading);
                button.classList.toggle('opacity-70', loading);
            }

            if (label) {
                label.textContent = loading ? 'Sending...' : 'Send message';
            }

            spinner?.classList.toggle('hidden', !loading);
        };

        const showFeedback = (type, message) => {
            if (!feedback) {
                return;
            }

            feedback.textContent = message;
            feedback.className = `mt-6 rounded-2xl border p-4 text-sm ${
                type === 'success'
                    ? 'border-brand-600/20 bg-brand-50 text-brand-800'
                    : 'border-red-200 bg-red-50 text-red-700'
            }`;
            feedback.setAttribute('role', type === 'success' ? 'status' : 'alert');
            feedback.classList.remove('hidden');
            feedback.scrollIntoView({ behavior: prefersReducedMotion ? 'auto' : 'smooth', block: 'center' });
        };

        form.addEventListener('submit', async (event) => {
            event.preventDefault();

            feedback?.classList.add('hidden');
            setLoading(true);

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: new FormData(form),
                    headers: {
                        Accept: 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                });
                const data = await response.json().catch(() => ({}));

                if (response.ok) {
                    form.reset();
                    showFeedback('success', data.message || 'Thank you for your message. Our team will get back to you shortly.');

                    return;
                }

                const errors = Object.values(data.errors || {}).flat();
                showFeedback('error', errors[0] || data.message || 'We could not send your message. Please try again.');
            } catch {
                showFeedback('error', 'We could not send your message. Please check your connection and try again.');
            } finally {
                setLoading(false);
            }
        });
    });

    const formFeedback = document.querySelector('[data-success], [data-form-errors]');

    if (formFeedback) {
        window.setTimeout(() => {
            const offset = formFeedback.getBoundingClientRect().top + window.scrollY - 150;

            window.scrollTo({ top: offset, behavior: prefersReducedMotion ? 'auto' : 'smooth' });
        }, 120);
    }
});
