<?php
/**
 * Theme Helper Functions
 * Manages light/dark mode theme switching
 */

function getThemeMode() {
    if (isset($_COOKIE['theme_mode'])) {
        return $_COOKIE['theme_mode'];
    }
    return 'light';
}

function setThemeMode($mode) {
    setcookie('theme_mode', $mode, time() + (86400 * 365), '/');
}

function getThemeClass() {
    return getThemeMode() === 'dark' ? 'dark-mode' : '';
}

function renderThemeToggle() {
    $currentMode = getThemeMode();
    return <<<HTML
    <div class="theme-toggle">
        <i class="fas fa-moon"></i>
        <div class="toggle-switch" id="themeToggle"></div>
    </div>
    HTML;
}
?>