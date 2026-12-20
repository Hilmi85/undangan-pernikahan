(() => {
    const root = document.documentElement;
    const revealElements = Array.from(document.querySelectorAll('[data-reveal]'));
    const reduceMotionQuery = window.matchMedia('(prefers-reduced-motion: reduce)');

    if (revealElements.length === 0 || !('IntersectionObserver' in window) || reduceMotionQuery.matches) {
        return;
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

    const observePendingElements = () => {
        revealElements.forEach((element) => {
            if (!element.classList.contains('is-revealed')) {
                observer.observe(element);
            }
        });
    };

    try {
        root.classList.add('motion-ready');
        observePendingElements();
    } catch (error) {
        root.classList.remove('motion-ready');
        observer.disconnect();

        return;
    }

    const handleMotionPreferenceChange = (event) => {
        if (event.matches) {
            root.classList.remove('motion-ready');
            observer.disconnect();
            revealElements.forEach((element) => element.classList.add('is-revealed'));

            return;
        }

        root.classList.add('motion-ready');
        observePendingElements();
    };

    if (typeof reduceMotionQuery.addEventListener === 'function') {
        reduceMotionQuery.addEventListener('change', handleMotionPreferenceChange);
    } else if (typeof reduceMotionQuery.addListener === 'function') {
        reduceMotionQuery.addListener(handleMotionPreferenceChange);
    }
})();
