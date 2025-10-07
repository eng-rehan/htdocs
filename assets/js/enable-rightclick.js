// Enable Right-Click for All Pages
// This file should be included in all pages to enable right-click functionality

(function() {
    'use strict';
    
    // Force enable right-click - completely remove all blocks
    document.addEventListener('contextmenu', function(e) {
        e.stopPropagation();
        e.stopImmediatePropagation();
        return true;
    }, true);

    // Override any existing blocks
    document.oncontextmenu = null;
    document.body.oncontextmenu = null;
    
    // Force enable
    document.oncontextmenu = function() {
        return true;
    };

    // Additional override for stubborn blocks
    window.addEventListener('load', function() {
        document.oncontextmenu = function() { return true; };
        document.body.oncontextmenu = function() { return true; };
        document.documentElement.oncontextmenu = function() { return true; };
    });

    // Override any CSS that might block right-click
    document.addEventListener('DOMContentLoaded', function() {
        document.body.style.userSelect = 'auto';
        document.body.style.webkitUserSelect = 'auto';
        document.body.style.mozUserSelect = 'auto';
        document.body.style.msUserSelect = 'auto';
    });

    console.log('Right-click enabled successfully!');
})();
