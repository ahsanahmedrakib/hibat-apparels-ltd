const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;

document.addEventListener('DOMContentLoaded', () => {
    const lightbox = document.querySelector('[data-social-lightbox-dialog]');
    const lightboxImage = lightbox?.querySelector('[data-social-lightbox-image]');
    const lightboxCaption = lightbox?.querySelector('[data-social-lightbox-caption]');
    const lightboxClose = lightbox?.querySelector('[data-social-lightbox-close]');
    const lightboxPrevious = lightbox?.querySelector('[data-social-lightbox-previous]');
    const lightboxNext = lightbox?.querySelector('[data-social-lightbox-next]');

    if (
        lightbox instanceof HTMLDialogElement
        && lightboxImage instanceof HTMLImageElement
        && lightboxCaption instanceof HTMLParagraphElement
        && lightboxClose instanceof HTMLButtonElement
        && lightboxPrevious instanceof HTMLButtonElement
        && lightboxNext instanceof HTMLButtonElement
    ) {
        const imagesByGroup = new Map();
        let activeImages = [];
        let activeIndex = 0;

        const showActiveImage = () => {
            const activeTrigger = activeImages[activeIndex];
            const image = activeTrigger?.querySelector('img');

            if (!image) {
                return;
            }

            lightboxImage.src = image.currentSrc || image.src;
            lightboxImage.alt = image.alt;
            lightboxCaption.textContent = image.alt;
            lightboxPrevious.disabled = activeImages.length < 2;
            lightboxNext.disabled = activeImages.length < 2;
        };

        const moveImage = (direction) => {
            if (activeImages.length < 2) {
                return;
            }

            activeIndex = (activeIndex + direction + activeImages.length) % activeImages.length;
            showActiveImage();
        };

        document.querySelectorAll('[data-social-lightbox-trigger]').forEach((trigger) => {
            const group = trigger.dataset.socialLightboxGroup;

            if (!group) {
                return;
            }

            if (!imagesByGroup.has(group)) {
                imagesByGroup.set(group, []);
            }

            imagesByGroup.get(group).push(trigger);

            trigger.addEventListener('click', () => {
                activeImages = imagesByGroup.get(group);
                activeIndex = activeImages.indexOf(trigger);
                showActiveImage();
                lightbox.showModal();
                lightboxClose.focus();
            });
        });

        lightboxClose.addEventListener('click', () => lightbox.close());
        lightboxPrevious.addEventListener('click', () => moveImage(-1));
        lightboxNext.addEventListener('click', () => moveImage(1));
        lightbox.addEventListener('click', (event) => {
            if (event.target === lightbox) {
                lightbox.close();
            }
        });
        lightbox.addEventListener('keydown', (event) => {
            if (event.key === 'ArrowLeft') {
                event.preventDefault();
                moveImage(-1);
            } else if (event.key === 'ArrowRight') {
                event.preventDefault();
                moveImage(1);
            }
        });
    }

    document.querySelectorAll('[data-password-toggle]').forEach((toggle) => {
        const input = document.getElementById(toggle.getAttribute('aria-controls') ?? '');
        const showIcon = toggle.querySelector('[data-icon-show]');
        const hideIcon = toggle.querySelector('[data-icon-hide]');

        if (!(input instanceof HTMLInputElement)) {
            return;
        }

        const setVisible = (visible) => {
            input.type = visible ? 'text' : 'password';
            toggle.setAttribute('aria-pressed', visible ? 'true' : 'false');
            toggle.setAttribute('aria-label', visible ? 'Hide password' : 'Show password');
            showIcon?.classList.toggle('hidden', visible);
            hideIcon?.classList.toggle('hidden', !visible);
        };

        toggle.addEventListener('click', () => setVisible(input.type === 'password'));
    });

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

    const certSlider = document.querySelector('[data-cert-slider]');

    if (certSlider) {
        const track = certSlider.querySelector('[data-cert-track]');
        const originalSlides = Array.from(certSlider.querySelectorAll('[data-cert-slide]'));
        const previousButton = certSlider.querySelector('[data-cert-prev]');
        const nextButton = certSlider.querySelector('[data-cert-next]');
        const originalCount = originalSlides.length;
        let currentSlide = originalCount;
        let autoplay;
        let pointerStartX = null;
        let pointerId = null;

        // Clone the slides on both sides so the slider can loop seamlessly.
        if (originalCount > 1) {
            const before = document.createDocumentFragment();
            const after = document.createDocumentFragment();

            originalSlides.forEach((slide) => {
                const beforeClone = slide.cloneNode(true);
                const afterClone = slide.cloneNode(true);
                beforeClone.setAttribute('aria-hidden', 'true');
                afterClone.setAttribute('aria-hidden', 'true');
                before.appendChild(beforeClone);
                after.appendChild(afterClone);
            });

            track.prepend(before);
            track.append(after);
        }

        const slides = Array.from(track.querySelectorAll('[data-cert-slide]'));

        const slideWidth = () => slides[0]?.getBoundingClientRect().width ?? 0;

        const setPosition = (index, animate = true) => {
            if (!animate) {
                track.style.transition = 'none';
            }

            track.style.transform = `translate3d(-${index * slideWidth()}px, 0, 0)`;

            if (!animate) {
                void track.offsetWidth;
                track.style.transition = '';
            }
        };

        const moveBy = (step) => {
            let target = currentSlide + step;

            // Wrap around inside the cloned copies so the movement never runs out of slides.
            if (originalCount > 1) {
                if (target >= originalCount * 2) {
                    currentSlide -= originalCount;
                    setPosition(currentSlide, false);
                    target -= originalCount;
                } else if (target < originalCount) {
                    currentSlide += originalCount;
                    setPosition(currentSlide, false);
                    target += originalCount;
                }
            }

            currentSlide = target;
            setPosition(target);
        };

        const stopAutoplay = () => window.clearInterval(autoplay);

        const startAutoplay = () => {
            stopAutoplay();

            if (prefersReducedMotion) {
                return;
            }

            autoplay = window.setInterval(() => moveBy(1), 4000);
        };

        previousButton?.addEventListener('click', () => {
            moveBy(-1);
            startAutoplay();
        });

        nextButton?.addEventListener('click', () => {
            moveBy(1);
            startAutoplay();
        });

        certSlider.addEventListener('pointerdown', (event) => {
            if (event.target.closest('button, a')) {
                return;
            }

            pointerStartX = event.clientX;
            pointerId = event.pointerId;
            certSlider.setPointerCapture?.(event.pointerId);
            track.style.transition = 'none';
            stopAutoplay();
        });

        certSlider.addEventListener('pointermove', (event) => {
            if (pointerStartX === null || pointerId !== event.pointerId) {
                return;
            }

            const offset = event.clientX - pointerStartX;
            track.style.transform = `translate3d(-${currentSlide * slideWidth() - offset}px, 0, 0)`;
        });

        certSlider.addEventListener('pointerup', (event) => {
            if (pointerStartX === null || pointerId !== event.pointerId) {
                return;
            }

            const offset = event.clientX - pointerStartX;
            pointerStartX = null;
            pointerId = null;
            track.style.transition = '';

            if (Math.abs(offset) > Math.max(50, slideWidth() * 0.15)) {
                moveBy(offset < 0 ? 1 : -1);
            } else {
                setPosition(currentSlide);
            }

            startAutoplay();
        });

        certSlider.addEventListener('pointercancel', () => {
            pointerStartX = null;
            pointerId = null;
            track.style.transition = '';
            setPosition(currentSlide);
            startAutoplay();
        });

        certSlider.addEventListener('mouseenter', stopAutoplay);
        certSlider.addEventListener('mouseleave', startAutoplay);
        certSlider.addEventListener('focusin', stopAutoplay);
        certSlider.addEventListener('focusout', () => {
            if (!certSlider.contains(document.activeElement)) {
                startAutoplay();
            }
        });

        window.addEventListener('resize', () => setPosition(currentSlide, false));

        document.addEventListener('visibilitychange', () => {
            if (document.hidden) {
                stopAutoplay();
            } else {
                startAutoplay();
            }
        });

        setPosition(currentSlide, false);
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
