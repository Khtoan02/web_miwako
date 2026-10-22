(function() {
    'use strict';
    if (typeof window === 'undefined') return;

    document.addEventListener('dragstart', function(e) {
        if (e.target && e.target.tagName === 'IMG') {
            e.preventDefault();
        }
    });
})();
