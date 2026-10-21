(function() {
    'use strict';
    if (typeof window === 'undefined') return;
    if (window.location.pathname.includes('/admin')) return;

    document.addEventListener('dragstart', function(e) {
        if (e.target && e.target.tagName === 'IMG') {
            e.preventDefault();
        }
    });
})();
