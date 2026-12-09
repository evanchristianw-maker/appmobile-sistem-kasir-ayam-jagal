import '../css/app.css';
import './bootstrap';

import { createInertiaApp, router } from '@inertiajs/vue3';
import { resolvePageComponent } from 'laravel-vite-plugin/inertia-helpers';
import { createApp, h } from 'vue';
import { ZiggyVue } from '../../vendor/tightenco/ziggy';

const appName = 'Ayam Geprek Jagal';

createInertiaApp({
    title: () => 'Ayam Geprek Jagal',
    resolve: (name) =>
        resolvePageComponent(
            `./Pages/${name}.vue`,
            import.meta.glob('./Pages/**/*.vue'),
        ),
    setup({ el, App, props, plugin }) {
        return createApp({ render: () => h(App, props) })
            .use(plugin)
            .use(ZiggyVue)
            .mount(el);
    },
    progress: {
        color: '#4B5563',
    },
});

// Paksa verifikasi ulang sesi ke server setiap kali navigasi Back/Forward browser terjadi
router.on('navigate', (event) => {
    if (event.detail.visit.history) {
        window.location.reload();
    }
});

// Paksa reload jika browser memuat halaman dari bfcache (Back-Forward Cache)
window.addEventListener('pageshow', (event) => {
    if (event.persisted) {
        window.location.reload();
    }
});