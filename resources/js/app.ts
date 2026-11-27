import '../css/app.css';
import './bootstrap';

import { createInertiaApp, router } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import type { DefineComponent } from 'vue';

type PageModule = {
    default: DefineComponent;
};

const portalColorMap: Record<string, string> = {
    '/hrms': '#3b82f6',          // blue-500
    '/eacademic/admin': '#6366f1', // indigo-500
    '/eacademic/hepa': '#10b981',  // emerald-500
    '/eacademic/student': '#f59e0b', // amber-500
};

function getPortalKey(path: string): string | undefined {
    return Object.keys(portalColorMap).find((prefix) => path.startsWith(prefix));
}

/** Fallback color for the Home portal chooser (no portal prefix matched). */
const homeColor = '#475569'; // slate-600

function makeFavicon(color: string): string {
    const svg = `<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><rect width='32' height='32' rx='8' fill='${encodeURIComponent(color)}'/></svg>`;
    return `data:image/svg+xml,${svg}`;
}

/** Update the <link rel=icon> to match the current portal's accent color. */
function updateFavicon(path: string): void {
    const prefix = getPortalKey(path);
    const color = prefix ? portalColorMap[prefix] : homeColor;
    const link = document.getElementById('favicon') as HTMLLinkElement | null;
    if (link) {
        link.href = makeFavicon(color);
    }
}

createInertiaApp({
    title: (title) => {
        const path = typeof window === 'undefined' ? '' : window.location.pathname;
        const portalMap: Record<string, string> = {
            '/hrms': 'HRMS',
            '/eacademic/admin': 'Admin',
            '/eacademic/hepa': 'HEPA',
            '/eacademic/student': 'Student',
        };
        const entry = Object.entries(portalMap).find(([prefix]) => path.startsWith(prefix));
        const portal = entry?.[1];
        const suffix = portal ? ` - ${portal} · UniSys` : ' - UniSys';
        return title ? `${title}${suffix}` : portal ? `${portal} · UniSys` : 'UniSys';
    },
    resolve: async (name) => {
        const portalPages = import.meta.glob<PageModule>('./Portals/**/*.vue');
        const sharedPages = import.meta.glob<PageModule>('./Pages/**/*.vue');

        const page = portalPages[`./Portals/${name}.vue`] ?? sharedPages[`./Pages/${name}.vue`];

        if (!page) {
            throw new Error(`Page not found: ./Portals/${name}.vue or ./Pages/${name}.vue`);
        }

        const module = await page();
        return module.default;
    },
    setup({ el, App, props, plugin }) {
        // Set initial favicon on first load
        updateFavicon(window.location.pathname);

        // Swap favicon on every Inertia navigation
        router.on('navigate', (e) => {
            updateFavicon(e.detail.page.url);
        });

        createApp({ render: () => h(App, props) })
            .use(plugin)
            .mount(el);
    },
    progress: {
        color: '#2563eb',
    },
});
