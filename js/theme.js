/**
 * Theme Manager for Dark/Light Mode Toggle
 * Handles theme switching and localStorage persistence
 */

class ThemeManager {
    constructor() {
        this.themeToggleBtn = null;
        this.themeIcon = null;
        this.currentTheme = 'light';
        this.STORAGE_KEY = 'font-creator-theme';
        
        // Theme icons
        this.icons = {
            light: '🌙', // Moon for switching to dark
            dark: '☀️'   // Sun for switching to light
        };
    }

    /**
     * Initialize the theme manager
     */
    init() {
        this.themeToggleBtn = document.getElementById('theme-toggle');
        this.themeIcon = this.themeToggleBtn?.querySelector('.theme-icon');
        
        if (!this.themeToggleBtn) {
            console.error('Theme toggle button not found');
            return;
        }

        // Load saved theme or detect system preference
        this.loadTheme();
        
        // Attach event listener
        this.themeToggleBtn.addEventListener('click', () => {
            this.toggleTheme();
        });
        
        // Listen for system theme changes
        this.watchSystemTheme();
    }

    /**
     * Load theme from localStorage or system preference
     */
    loadTheme() {
        // Check localStorage first
        const savedTheme = localStorage.getItem(this.STORAGE_KEY);
        
        if (savedTheme) {
            this.currentTheme = savedTheme;
        } else {
            // Check system preference
            const prefersDark = window.matchMedia && 
                              window.matchMedia('(prefers-color-scheme: dark)').matches;
            this.currentTheme = prefersDark ? 'dark' : 'light';
        }
        
        this.applyTheme(this.currentTheme);
    }

    /**
     * Toggle between light and dark themes
     */
    toggleTheme() {
        this.currentTheme = this.currentTheme === 'light' ? 'dark' : 'light';
        this.applyTheme(this.currentTheme);
        this.saveTheme();
    }

    /**
     * Apply the theme to the document
     */
    applyTheme(theme) {
        const root = document.documentElement;
        
        if (theme === 'dark') {
            root.setAttribute('data-theme', 'dark');
            if (this.themeIcon) {
                this.themeIcon.textContent = this.icons.dark;
            }
        } else {
            root.removeAttribute('data-theme');
            if (this.themeIcon) {
                this.themeIcon.textContent = this.icons.light;
            }
        }
        
        this.currentTheme = theme;
    }

    /**
     * Save theme preference to localStorage
     */
    saveTheme() {
        try {
            localStorage.setItem(this.STORAGE_KEY, this.currentTheme);
        } catch (error) {
            console.error('Failed to save theme preference:', error);
        }
    }

    /**
     * Watch for system theme changes
     */
    watchSystemTheme() {
        if (window.matchMedia) {
            const darkModeQuery = window.matchMedia('(prefers-color-scheme: dark)');
            
            // Modern browsers
            if (darkModeQuery.addEventListener) {
                darkModeQuery.addEventListener('change', (e) => {
                    // Only auto-switch if user hasn't manually set a preference
                    if (!localStorage.getItem(this.STORAGE_KEY)) {
                        const newTheme = e.matches ? 'dark' : 'light';
                        this.applyTheme(newTheme);
                    }
                });
            }
            // Older browsers
            else if (darkModeQuery.addListener) {
                darkModeQuery.addListener((e) => {
                    if (!localStorage.getItem(this.STORAGE_KEY)) {
                        const newTheme = e.matches ? 'dark' : 'light';
                        this.applyTheme(newTheme);
                    }
                });
            }
        }
    }

    /**
     * Get current theme
     */
    getCurrentTheme() {
        return this.currentTheme;
    }

    /**
     * Set specific theme
     */
    setTheme(theme) {
        if (theme === 'light' || theme === 'dark') {
            this.currentTheme = theme;
            this.applyTheme(theme);
            this.saveTheme();
        } else {
            console.error('Invalid theme. Use "light" or "dark"');
        }
    }
}

// Initialize theme manager as early as possible to prevent flash
(function() {
    const savedTheme = localStorage.getItem('font-creator-theme');
    if (savedTheme === 'dark') {
        document.documentElement.setAttribute('data-theme', 'dark');
    } else if (!savedTheme && window.matchMedia && window.matchMedia('(prefers-color-scheme: dark)').matches) {
        document.documentElement.setAttribute('data-theme', 'dark');
    }
})();

// Initialize when DOM is loaded
document.addEventListener('DOMContentLoaded', () => {
    const themeManager = new ThemeManager();
    themeManager.init();
    
    // Make theme manager globally accessible for console debugging
    window.themeManager = themeManager;
    
    console.log('Theme Manager initialized. Current theme:', themeManager.getCurrentTheme());
});
