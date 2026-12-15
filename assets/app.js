import './stimulus_bootstrap.js';
/*
 * Welcome to your app's main JavaScript file!
 *
 * This file will be included onto the page via the importmap() Twig function,
 * which should already be in your base.html.twig.
 */
import './styles/app.css';

const themeToggle = document.querySelector('#theme-toggle');

if (themeToggle instanceof HTMLInputElement) {
    const themeStorageKey = 'portfolio-theme';
    themeToggle.checked = window.localStorage.getItem(themeStorageKey) === 'dark';

    themeToggle.addEventListener('change', () => {
        window.localStorage.setItem(themeStorageKey, themeToggle.checked ? 'dark' : 'light');
    });
}

console.log('This log comes from assets/app.js - welcome to AssetMapper! 🎉');
