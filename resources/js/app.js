// Alpine.js (imported so Vite bundles it). We register it first but start it
// after other modules load so they can attach `alpine:init` listeners.
import Alpine from 'alpinejs';
window.Alpine = Alpine;

import './bootstrap';
import './products';
import './carousel';
import './navbar';
import './profile';
import './login';

// Now start Alpine so it dispatches its lifecycle events after listeners are registered
Alpine.start();