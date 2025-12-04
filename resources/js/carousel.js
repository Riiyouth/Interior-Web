document.addEventListener('alpine:init', () => {
    Alpine.data('carousel', () => ({
        current: 0,
        timer: null,
        slides: [],
        init(){
            // Read slides from data attribute (rendered by Blade).
            // Use `this.$el` because Alpine calls `init()` without passing an element.
            try{
                const raw = (this.$el && (this.$el.dataset && this.$el.dataset.slides)) || this.$el?.getAttribute('data-slides') || '[]';
                const parsed = JSON.parse(raw);
                if(Array.isArray(parsed) && parsed.length) {
                    this.slides = parsed;
                } else {
                    // Fallback placeholders when there are no slides in DB
                    this.slides = [
                        { src: '', title: 'Welcome to Our Store', subtitle: 'Quality interior products for your home', cta: true, ctaHref: '#' },
                        { src: '', title: 'Produk Unggulan', subtitle: 'Lihat koleksi produk terbaik kami', cta: true, ctaHref: '#' },
                        { src: '', title: 'Promo Terbaru', subtitle: 'Diskon menarik menanti Anda', cta: true, ctaHref: '#' }
                    ];
                }
            }catch(e){
                console.error('Failed to parse carousel slides', e);
                this.slides = [];
            }
        },
        next(){
            this.current = (this.current + 1) % this.slides.length;
            this.restartAutoplay();
        },
        prev(){
            this.current = (this.current - 1 + this.slides.length) % this.slides.length;
            this.restartAutoplay();
        },
        goTo(i){
            this.current = i;
            this.restartAutoplay();
        },
        startAutoplay(){
            this.stopAutoplay();
            this.timer = setInterval(()=> this.next(), 5000);
        },
        stopAutoplay(){
            if(this.timer) clearInterval(this.timer);
            this.timer = null;
        },
        restartAutoplay(){
            this.stopAutoplay();
            this.startAutoplay();
        }
    }));
});
