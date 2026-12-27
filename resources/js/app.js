import Alpine from '@alpinejs/csp';
import { initStarfield } from './starfield';
import { initMotion } from './motion';

Alpine.data('navbar', () => ({
    mobileOpen: false,
    scrolled: false,
    init() {
        const onScroll = () => {
            this.scrolled = window.scrollY > 24;
        };
        onScroll();
        window.addEventListener('scroll', onScroll, { passive: true });
    },
    toggleMobile() {
        this.mobileOpen = !this.mobileOpen;
    },
    closeMobile() {
        this.mobileOpen = false;
    },
    get headerClasses() {
        return this.scrolled
            ? 'glass-navbar border-b border-line'
            : 'bg-transparent border-b border-transparent';
    },
    get mobileExpanded() {
        return this.mobileOpen ? 'true' : 'false';
    },
    get mobileButtonText() {
        return this.mobileOpen ? 'Tutup' : 'Menu';
    },
}));

Alpine.data('serviceRow', () => ({
    open: false,
    toggle() {
        this.open = !this.open;
    },
    get expandedAttr() {
        return this.open ? 'true' : 'false';
    },
    get openAttr() {
        return this.open ? 'true' : 'false';
    },
}));

window.Alpine = Alpine;
Alpine.start();

document.addEventListener('DOMContentLoaded', () => {
    initStarfield();
    initMotion();
});
