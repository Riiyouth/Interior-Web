document.addEventListener('alpine:init', () => {
    Alpine.data('navbar', () => ({
        open: false,
        visible: true,
        hideTimer: null,
        HIDE_DELAY: 300,
        init(){

            
            let lastY = window.scrollY || window.pageYOffset || 0;
            const onScroll = () => {
                const y = window.scrollY || window.pageYOffset || 0;

                // scrolling DOWN
                if (y > lastY) {
                    // schedule hide if not already scheduled and we're past a small threshold
                    if (!this.hideTimer && y > 50 && !this.open) {
                        this.hideTimer = setTimeout(() => {
                            this.visible = false;
                            this.hideTimer = null;
                        }, this.HIDE_DELAY);
                    }
                }

                // scrolling UP -> show immediately and cancel any pending hide
                if (y < lastY) {
                    if (this.hideTimer) { clearTimeout(this.hideTimer); this.hideTimer = null; }
                    this.visible = true;
                }

                // if at top, always show
                if (y <= 0) {
                    if (this.hideTimer) { clearTimeout(this.hideTimer); this.hideTimer = null; }
                    this.visible = true;
                }

                lastY = y;
            };

            window.addEventListener('scroll', onScroll, { passive: true });

            // ensure navbar becomes visible when mobile menu opens
            this.$watch('open', (val) => { if (val) this.visible = true; });
        }
    }));
});
