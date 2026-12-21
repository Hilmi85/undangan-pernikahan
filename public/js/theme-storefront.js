(() => {
    const root = document.documentElement;
    const header = document.querySelector('.theme-storefront .site-header');
    const intro = document.querySelector('.theme-storefront-intro');
    const collections = document.getElementById('koleksi');
    const sections = Array.from(document.querySelectorAll('.theme-storefront-category[data-theme-category]'));
    const filterChips = Array.from(document.querySelectorAll('.theme-storefront-filter-chip'));
    const filterList = document.querySelector('.theme-storefront-jump-list');
    const filterStatus = document.querySelector('[data-filter-status]');
    const revealElements = Array.from(document.querySelectorAll('[data-reveal]'));
    const reduceMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');
    const finePointerQuery = window.matchMedia('(hover: hover) and (pointer: fine)');
    const totalThemeCount = sections.reduce((total, section) => total + (Number.parseInt(section.dataset.themeCount || '0', 10) || 0), 0);
    const categoryCount = sections.length;

    let revealObserver = null;
    let observePendingReveals = () => {};

    const setupRevealObserver = () => {
        if (revealElements.length === 0 || !('IntersectionObserver' in window) || reduceMotionQuery.matches) {
            return null;
        }

        document.querySelectorAll('[data-reveal-group]').forEach((group) => {
            const items = Array.from(group.children).filter((child) => child.matches('[data-reveal]'));

            items.forEach((item, index) => {
                item.style.setProperty('--reveal-order', String(Math.min(index, 5)));
            });
        });

        const observer = new IntersectionObserver((entries) => {
            entries.forEach((entry) => {
                if (!entry.isIntersecting) {
                    return;
                }

                entry.target.classList.add('is-revealed');
                observer.unobserve(entry.target);
            });
        }, {
            rootMargin: '0px 0px -6% 0px',
            threshold: 0.08,
        });

        observePendingReveals = () => {
            revealElements.forEach((element) => {
                if (!element.classList.contains('is-revealed')) {
                    observer.observe(element);
                }
            });
        };

        try {
            root.classList.add('motion-ready');
            observePendingReveals();
        } catch (error) {
            root.classList.remove('motion-ready');
            observer.disconnect();

            return null;
        }

        return observer;
    };

    revealObserver = setupRevealObserver();

    const handleRevealMotionPreferenceChange = (event) => {
        if (event.matches) {
            root.classList.remove('motion-ready');

            if (revealObserver) {
                revealObserver.disconnect();
                revealObserver = null;
            }

            revealElements.forEach((element) => element.classList.add('is-revealed'));

            return;
        }

        if (!revealObserver) {
            revealObserver = setupRevealObserver();
        }
    };

    if (typeof reduceMotionQuery.addEventListener === 'function') {
        reduceMotionQuery.addEventListener('change', handleRevealMotionPreferenceChange);
    } else if (typeof reduceMotionQuery.addListener === 'function') {
        reduceMotionQuery.addListener(handleRevealMotionPreferenceChange);
    }

    const updateHeaderState = () => {
        if (!header) {
            return;
        }

        header.classList.toggle('is-scrolled', window.scrollY > 8);
    };

    let scrollFrame = 0;
    const handleScroll = () => {
        if (scrollFrame !== 0) {
            return;
        }

        scrollFrame = window.requestAnimationFrame(() => {
            updateHeaderState();
            scrollFrame = 0;
        });
    };

    updateHeaderState();
    window.addEventListener('scroll', handleScroll, { passive: true });
    window.addEventListener('resize', handleScroll);

    const hasFilterChip = (slug) => filterChips.some((chip) => chip.dataset.themeFilter === slug);

    const resolveFilterFromLocation = () => {
        const params = new URL(window.location.href).searchParams;
        const requested = params.get('kategori');

        if (requested && hasFilterChip(requested)) {
            return { slug: requested, requested, matched: true };
        }

        return { slug: 'all', requested, matched: requested === null };
    };

    const updateFilterUrl = (slug, push) => {
        const chip = filterChips.find((candidate) => candidate.dataset.themeFilter === slug);

        if (!chip) {
            return;
        }

        const targetUrl = new URL(chip.href, window.location.href);
        const currentUrl = new URL(window.location.href);

        if (targetUrl.href === currentUrl.href) {
            return;
        }

        const state = { themeFilter: slug };

        if (push) {
            window.history.pushState(state, '', targetUrl);
        } else {
            window.history.replaceState(state, '', targetUrl);
        }
    };

    const renderFilterStatus = (slug) => {
        if (!filterStatus) {
            return;
        }

        const appendStrong = (value) => {
            const strong = document.createElement('strong');
            strong.textContent = value;
            filterStatus.append(strong);
        };

        filterStatus.replaceChildren(document.createTextNode('Menampilkan '));

        if (slug === 'all') {
            appendStrong(String(totalThemeCount));
            filterStatus.append(document.createTextNode(' tema dari '));
            appendStrong(String(categoryCount));
            filterStatus.append(document.createTextNode(' kategori.'));

            return;
        }

        const section = sections.find((candidate) => candidate.dataset.themeCategory === slug);

        if (!section) {
            return;
        }

        appendStrong(section.dataset.themeCount || '0');
        filterStatus.append(document.createTextNode(' tema dari kategori '));
        appendStrong(section.dataset.themeCategoryLabel || '');
        filterStatus.append(document.createTextNode('.'));
    };

    const applyFilter = (slug) => {
        const activeSlug = slug === 'all' || sections.some((section) => section.dataset.themeCategory === slug)
            ? slug
            : 'all';

        sections.forEach((section) => {
            section.hidden = activeSlug !== 'all' && section.dataset.themeCategory !== activeSlug;
        });

        filterChips.forEach((chip) => {
            const isActive = chip.dataset.themeFilter === activeSlug;
            chip.classList.toggle('is-active', isActive);

            if (isActive) {
                chip.setAttribute('aria-current', 'page');
            } else {
                chip.removeAttribute('aria-current');
            }
        });

        renderFilterStatus(activeSlug);
        observePendingReveals();

        return activeSlug;
    };

    const scrollToCollections = () => {
        if (!collections) {
            return;
        }

        const headerOffset = (header ? header.getBoundingClientRect().height : 0) + 16;
        const collectionsTop = collections.getBoundingClientRect().top + window.scrollY - headerOffset;

        if (window.scrollY > collectionsTop + 2) {
            window.scrollTo({
                top: Math.max(collectionsTop, 0),
                behavior: reduceMotionQuery.matches ? 'auto' : 'smooth',
            });
        }
    };

    const revealActiveChip = (slug) => {
        if (!filterList || filterList.scrollWidth <= filterList.clientWidth) {
            return;
        }

        const chip = filterChips.find((candidate) => candidate.dataset.themeFilter === slug);

        if (!chip) {
            return;
        }

        const chipLeft = chip.getBoundingClientRect().left - filterList.getBoundingClientRect().left + filterList.scrollLeft;
        const target = chipLeft - (filterList.clientWidth - chip.offsetWidth) / 2;

        filterList.scrollLeft = Math.max(0, target);
    };

    if (sections.length > 0 && filterChips.length > 0) {
        const initialFilter = resolveFilterFromLocation();
        applyFilter(initialFilter.slug);
        revealActiveChip(initialFilter.slug);

        if (!initialFilter.matched) {
            updateFilterUrl('all', false);
        }

        filterChips.forEach((chip) => {
            chip.addEventListener('click', (event) => {
                if (
                    event.defaultPrevented
                    || event.button !== 0
                    || event.metaKey
                    || event.ctrlKey
                    || event.shiftKey
                    || event.altKey
                ) {
                    return;
                }

                const chipUrl = new URL(chip.href, window.location.href);

                if (chipUrl.origin !== window.location.origin) {
                    return;
                }

                event.preventDefault();

                const activeSlug = applyFilter(chip.dataset.themeFilter || 'all');

                updateFilterUrl(activeSlug, true);
                revealActiveChip(activeSlug);
                scrollToCollections();
            });
        });

        window.addEventListener('popstate', () => {
            const restoredSlug = applyFilter(resolveFilterFromLocation().slug);
            revealActiveChip(restoredSlug);
        });
    }

    if (intro) {
        let pointerFrame = 0;
        let targetX = 0;
        let targetY = 0;

        const applyParallax = () => {
            intro.style.setProperty('--parallax-x', `${(-targetX * 13).toFixed(1)}px`);
            intro.style.setProperty('--parallax-y', `${(-targetY * 9).toFixed(1)}px`);
            pointerFrame = 0;
        };

        const resetParallax = () => {
            targetX = 0;
            targetY = 0;

            if (pointerFrame !== 0) {
                window.cancelAnimationFrame(pointerFrame);
                pointerFrame = 0;
            }

            intro.style.setProperty('--parallax-x', '0px');
            intro.style.setProperty('--parallax-y', '0px');
        };

        intro.addEventListener('pointermove', (event) => {
            if (reduceMotionQuery.matches || !finePointerQuery.matches) {
                return;
            }

            const rect = intro.getBoundingClientRect();

            if (rect.width === 0 || rect.height === 0) {
                return;
            }

            targetX = ((event.clientX - rect.left) / rect.width - 0.5) * 2;
            targetY = ((event.clientY - rect.top) / rect.height - 0.5) * 2;

            if (pointerFrame === 0) {
                pointerFrame = window.requestAnimationFrame(applyParallax);
            }
        });

        intro.addEventListener('pointerleave', resetParallax);

        if (typeof reduceMotionQuery.addEventListener === 'function') {
            reduceMotionQuery.addEventListener('change', resetParallax);
        } else if (typeof reduceMotionQuery.addListener === 'function') {
            reduceMotionQuery.addListener(resetParallax);
        }
    }
})();
