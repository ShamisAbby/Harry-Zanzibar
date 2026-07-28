// Harry Zanzibar – Main JS
// Vite handles CSS compilation; page-level interactivity lives inline in Blade views.

// Detect touch devices for better mobile experience
if ('ontouchstart' in window) {
    document.documentElement.classList.add('touch-device');
}
