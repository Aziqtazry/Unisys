import axios from 'axios';

axios.defaults.headers.common['X-Requested-With'] = 'XMLHttpRequest';

/**
 * Next we will register the CSRF Token as a common header with Axios so that
 * all outgoing HTTP requests automatically have it attached. This is just
 * a simple convenience so we don't have to attach every token manually.
 */
const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

if (token) {
    axios.defaults.headers.common['X-CSRF-TOKEN'] = token;
}

// Also set X-XSRF-TOKEN from cookie for Inertia requests
const xsrfCookie = document.cookie.match(/XSRF-TOKEN=([^;]+)/);
if (xsrfCookie) {
    axios.defaults.headers.common['X-XSRF-TOKEN'] = decodeURIComponent(xsrfCookie[1]);
}
