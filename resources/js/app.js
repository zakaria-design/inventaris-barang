import { createInertiaApp } from '@inertiajs/vue3';
import { createApp, h } from 'vue';
import './bootstrap';

createInertiaApp({
    resolve: name => {
        const pages = import.meta.glob('./Pages/**/*.vue', { eager: true });
        return pages[`./Pages/${name}.vue`];
    },
    setup({ el, App, props, plugin }) {
        createApp({
            render: () => h(App, props)
        })
        .use(plugin)
        .mount(el);
    },
    progress: {
        color: '#4f46e5',
        includeCSS: true,
        showSpinner: false, // Matikan spinner agar transisi halaman Vue lebih dominan bersih
    },
});