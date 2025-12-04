import axios from 'axios';
window.axios = axios;

window.axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

// Bootstrap JS bundle (includes Popper)
// Bootstrap JS removed — project now uses Tailwind only.
// If you later reintroduce Bootstrap, import the bundle here.
