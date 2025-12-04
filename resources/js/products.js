document.addEventListener('alpine:init', () => {
    Alpine.data('productState', () => ({
        items: [],
        query: '',
        category: '',
        placeholder: '',
        _fetchTimer: null,
        itemsCount: 0,
        init(el){
            // read initial values from data attributes set by Blade
            this.query = el.dataset.query || '';
            this.category = el.dataset.category || '';
            this.placeholder = el.dataset.placeholder || '';

            // initial counts from rendered DOM
            const grid = el.querySelector('#productGrid');
            this.itemsCount = grid ? grid.children.length : 0;

            // watch for changes and fetch server-side results via AJAX
            this.$watch('query', () => { this._debouncedFetch(); });
            this.$watch('category', () => { this.fetchRemote(); });
        },
        _debouncedFetch(){
            if(this._fetchTimer) clearTimeout(this._fetchTimer);
            this._fetchTimer = setTimeout(()=> this.fetchRemote(), 350);
        },
        async fetchRemote(){
            // build query params
            const params = new URLSearchParams();
            if(this.query) params.append('q', this.query);
            if(this.category) params.append('category', this.category);
            const url = '/produk' + (params.toString() ? ('?' + params.toString()) : '');
            try{
                const res = await fetch(url, {
                    headers: { 'Accept': 'application/json', 'X-Requested-With': 'XMLHttpRequest' }
                });
                if(!res.ok) throw new Error(res.statusText || 'Fetch error');
                const json = await res.json();
                if(Array.isArray(json.html)){
                    const el = document.querySelector('[x-data="productState"]');
                    const grid = el ? el.querySelector('#productGrid') : document.getElementById('productGrid');
                    const paginationEl = el ? el.querySelector('#productPagination') : document.getElementById('productPagination');
                    if(grid) {
                        grid.innerHTML = json.html.join('');
                        this.itemsCount = json.html.length;
                    }
                    if(paginationEl) {
                        paginationEl.innerHTML = json.pagination || '';
                    }
                }
            }catch(e){
                console.error('Failed to fetch products', e);
            }
        }
    }));
});
