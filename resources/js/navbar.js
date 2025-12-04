document.addEventListener('alpine:init', () => {
    Alpine.data('navbar', () => ({
        open: false,
        visible: true,
        hideTimer: null,
        stopTimer: null,
        HIDE_DELAY: 700,
        STOP_DELAY: 700,
        init(){
            // Scroll handler: schedule hide after continuous scrolling for HIDE_DELAY
            const onScroll = () => {
                if (this.hideTimer === null) {
                    this.hideTimer = setTimeout(() => {
                        this.visible = false;
                        this.hideTimer = null;
                    }, this.HIDE_DELAY);
                }

                if (this.stopTimer) clearTimeout(this.stopTimer);
                this.stopTimer = setTimeout(() => {
                    this.visible = true;
                    if (this.hideTimer) { clearTimeout(this.hideTimer); this.hideTimer = null; }
                    this.stopTimer = null;
                }, this.STOP_DELAY);
            };

            window.addEventListener('scroll', onScroll, { passive: true });

            // ensure navbar becomes visible when mobile menu opens
            this.$watch('open', (val) => { if (val) this.visible = true; });
        }
    }));
});
