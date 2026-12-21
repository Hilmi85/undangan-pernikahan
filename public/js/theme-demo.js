(() => {
    const backLinks = Array.from(document.querySelectorAll('[data-demo-back]'));

    let cameFromSameOrigin = false;

    try {
        cameFromSameOrigin = document.referrer !== ''
            && new URL(document.referrer).origin === window.location.origin;
    } catch {
        cameFromSameOrigin = false;
    }

    if (!cameFromSameOrigin) {
        return;
    }

    backLinks.forEach((link) => {
        link.addEventListener('click', (event) => {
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

            if (window.history.length > 1) {
                event.preventDefault();
                window.history.back();
            }
        });
    });
})();
