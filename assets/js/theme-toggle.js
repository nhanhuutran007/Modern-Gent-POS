// Theme Toggle Functionality
(function () {
    'use strict';

    // Get theme from localStorage or default to 'light'
    const getTheme = () => localStorage.getItem('theme') || 'light';

    // Set theme
    const setTheme = (theme) => {
        document.documentElement.setAttribute('data-theme', theme);
        localStorage.setItem('theme', theme);
        updateToggleUI(theme);
    };

    // Update toggle button UI
    const updateToggleUI = (theme) => {
        const track = document.getElementById('themeToggleTrack');
        const thumb = document.getElementById('themeToggleThumb');
        const sunIcon = document.getElementById('sunIcon');
        const moonIcon = document.getElementById('moonIcon');

        if (!track || !thumb || !sunIcon || !moonIcon) return;

        if (theme === 'dark') {
            // Dark mode active
            track.style.background = '#2d3548';
            thumb.style.left = '22px';
            thumb.style.background = '#4a9eff';
            sunIcon.style.display = 'none';
            moonIcon.style.display = 'block';
        } else {
            // Light mode active
            track.style.background = '#FFE6B5';
            thumb.style.left = '2px';
            thumb.style.background = '#FFAA04';
            sunIcon.style.display = 'block';
            moonIcon.style.display = 'none';
        }
    };

    // Toggle theme
    const toggleTheme = () => {
        const currentTheme = getTheme();
        const newTheme = currentTheme === 'light' ? 'dark' : 'light';
        setTheme(newTheme);
    };

    // Initialize theme on page load
    const initTheme = () => {
        const theme = getTheme();
        setTheme(theme);

        // Add click event listener to toggle button
        const toggleButton = document.getElementById('themeToggle');
        if (toggleButton) {
            toggleButton.addEventListener('click', toggleTheme);
        }
    };

    // Run on DOM ready
    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', initTheme);
    } else {
        initTheme();
    }
})();
