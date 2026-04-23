document.addEventListener('DOMContentLoaded', () => {

    // ── எல்லா lazy images select செய்யவும் ───────────────────
    const lazyImages = document.querySelectorAll('img[data-src]');

    // Images இல்லையென்றால் exit
    if (lazyImages.length === 0) return;

    // ─────────────────────────────────────────────────────────
    // Modern Browser Path — IntersectionObserver support உள்ளது
    // Chrome 51+, Firefox 55+, Safari 12.1+, Edge 15+
    // ─────────────────────────────────────────────────────────
    if ('IntersectionObserver' in window) {

        const observer = new IntersectionObserver(

            (entries, observerInstance) => {
                entries.forEach(entry => {

                    // Image screen-ல் தெரிகிறதா?
                    if (!entry.isIntersecting) return;

                    const img = entry.target;

                    // data-src இருந்தால் மட்டும் load செய்யவும்
                    if (!img.dataset.src) {
                        observerInstance.unobserve(img);
                        return;
                    }

                    // ── Image load செய்யவும் ──────────────────
                    img.src = img.dataset.src;
                    img.removeAttribute('data-src');

                    // ── Load success → fade-in ────────────────
                    img.addEventListener('load', () => {
                        img.classList.remove('opacity-0');
                        img.classList.add(
                            'transition-opacity',
                            'duration-500',
                            'opacity-100'
                        );
                        img.classList.remove('lazy-img');
                    }, { once: true });

                    // ── Load error → placeholder காட்டவும் ─────
                    img.addEventListener('error', () => {
                        // Broken image icon-க்கு பதிலாக gradient div காட்டவும்
                        const fallback  = document.createElement('div');
                        fallback.className = 'w-full h-full post-img-gradient-1 ' +
                                             'flex items-center justify-center';
                        fallback.innerHTML = `
                            <svg width="40" height="40" fill="none"
                                 stroke="rgba(255,255,255,0.3)"
                                 stroke-width="1.5" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18"
                                      rx="2" ry="2"/>
                                <circle cx="8.5" cy="8.5" r="1.5"/>
                                <polyline points="21 15 16 10 5 21"/>
                            </svg>
                        `;
                        img.parentNode.replaceChild(fallback, img);
                    }, { once: true });

                    // Observe நிறுத்தவும் — மீண்டும் trigger ஆகாமல்
                    observerInstance.unobserve(img);
                });
            },

            {
                // Viewport-க்கு 150px முன்பே load தொடங்கும்
                // User scroll செய்யும் முன்பே ready ஆகும்
                rootMargin: '150px 0px',

                // 1% தெரிந்தால் போதும் — load தொடங்கும்
                threshold: 0.01,
            }
        );

        // எல்லா lazy images-ஐயும் observe செய்யவும்
        lazyImages.forEach(img => observer.observe(img));

    } else {

        // ─────────────────────────────────────────────────────
        // Fallback Path — பழைய browsers (IE 11, old Safari)
        // IntersectionObserver support இல்லை
        // எல்லா images-ஐயும் உடனே load செய்யவும்
        // ─────────────────────────────────────────────────────

        lazyImages.forEach(img => {

            if (img.dataset.src) {
                img.src = img.dataset.src;
                img.removeAttribute('data-src');

                // Fallback-லும் fade-in
                img.addEventListener('load', () => {
                    img.classList.remove('opacity-0');
                    img.classList.add(
                        'transition-opacity',
                        'duration-500',
                        'opacity-100'
                    );
                }, { once: true });
            }

        });

    }

});
