<?php

declare(strict_types=1);

$cssVersion = (string) @filemtime(__DIR__ . '/assets/css/app.css');
$jsVersion = (string) @filemtime(__DIR__ . '/assets/js/app.js');
?><!doctype html>
<html lang="pl" data-theme="dark">
<head>
<script async src="https://www.googletagmanager.com/gtm.js?id=GTM-NT3SW5TZ"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());
</script>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#0a0d14">
    <meta name="description" content="PHPQuest — interaktywna akademia PHP. 50 lekcji, prawdziwy edytor kodu i testy od podstaw aż po architekturę aplikacji.">
    <title>PHPQuest — interaktywna akademia PHP</title>
    <link rel="icon" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Crect width='64' height='64' rx='16' fill='%238b5cf6'/%3E%3Cpath d='M22 20 12 32l10 12M42 20l10 12-10 12' fill='none' stroke='%23fff' stroke-width='4.5' stroke-linecap='round' stroke-linejoin='round'/%3E%3Cpath d='m36 16-8 32' fill='none' stroke='%23fbbf24' stroke-width='4.5' stroke-linecap='round'/%3E%3C/svg%3E">
    <script>
        (function () {
            var lang = 'pl';
            try {
                var q = new URLSearchParams(location.search).get('lang');
                if (q === 'en' || q === 'pl') lang = q;
                else {
                    var savedLang = localStorage.getItem('phpquest-lang');
                    if (savedLang === 'en' || savedLang === 'pl') lang = savedLang;
                }
            } catch (error) { /* ignore */ }
            document.documentElement.lang = lang;
            if (lang === 'en') {
                document.title = "PHPQuest — an interactive PHP academy";
                var desc = document.querySelector('meta[name="description"]');
                if (desc) desc.setAttribute('content', "PHPQuest — an interactive PHP academy. 50 lessons, a real code editor and tests from the basics to application architecture.");
            }
            try {
                var saved = JSON.parse(localStorage.getItem('phpquest:v1') || '{}');
                var theme = saved && saved.profile && saved.profile.theme ? saved.profile.theme : 'dark';
                if (theme === 'system') {
                    theme = window.matchMedia('(prefers-color-scheme: light)').matches ? 'light' : 'dark';
                }
                document.documentElement.dataset.theme = theme;
            } catch (error) {
                document.documentElement.dataset.theme = 'dark';
            }
        }());
    </script>
    <link rel="preload" href="assets/fonts/manrope-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="preload" href="assets/fonts/jetbrains-mono-latin.woff2" as="font" type="font/woff2" crossorigin>
    <link rel="stylesheet" href="assets/css/app.css?v=<?= htmlspecialchars($cssVersion, ENT_QUOTES) ?>">
    <link rel="stylesheet" href="assets/vendor/codemirror/codemirror.min.css">
    <link rel="stylesheet" href="assets/vendor/codemirror/theme/material-darker.min.css">
</head>
<body>
    <a class="skip-link" href="#main-content"><span class="lang-pl">Przejdź do treści</span><span class="lang-en">Skip to content</span></a>

    <div id="app" class="app is-booting" aria-busy="true">
        <div class="boot-screen">
            <div class="boot-mark" aria-hidden="true">
                <span class="logo-brace">{</span>
                <span class="logo-slash">/</span>
                <span class="logo-brace">}</span>
            </div>
            <p class="boot-title">PHPQuest</p>
            <p class="boot-subtitle"><span class="lang-pl">Ładujemy Twoją ścieżkę nauki…</span><span class="lang-en">Loading your learning path…</span></p>
            <div class="boot-bar"><span></span></div>
        </div>
    </div>

    <div id="overlay-root"></div>
    <div id="modal-root"></div>
    <div id="toast-root" class="toast-root" aria-live="polite" aria-atomic="false"></div>
    <canvas id="confetti-canvas" class="confetti-canvas" aria-hidden="true"></canvas>

    <noscript>
        <div class="noscript-card">
            <h1><span class="lang-pl">PHPQuest potrzebuje JavaScriptu</span><span class="lang-en">PHPQuest requires JavaScript</span></h1>
            <p><span class="lang-pl">Włącz JavaScript w przeglądarce, aby korzystać z edytora kodu, testów i śledzenia postępów.</span><span class="lang-en">Enable JavaScript in your browser to use the code editor, tests and progress tracking.</span></p>
        </div>
    </noscript>

    <script src="assets/vendor/codemirror/codemirror.min.js"></script>
    <script src="assets/vendor/codemirror/mode/xml/xml.min.js"></script>
    <script src="assets/vendor/codemirror/mode/javascript/javascript.min.js"></script>
    <script src="assets/vendor/codemirror/mode/css/css.min.js"></script>
    <script src="assets/vendor/codemirror/mode/htmlmixed/htmlmixed.min.js"></script>
    <script src="assets/vendor/codemirror/mode/clike/clike.min.js"></script>
    <script src="assets/vendor/codemirror/mode/php/php.min.js"></script>
    <script src="assets/vendor/codemirror/addon/edit/closebrackets.min.js"></script>
    <script src="assets/vendor/codemirror/addon/edit/matchbrackets.min.js"></script>
    <script src="assets/vendor/codemirror/addon/selection/active-line.min.js"></script>
    <script type="module" src="assets/js/app.js?v=<?= htmlspecialchars($jsVersion, ENT_QUOTES) ?>"></script>
</body>
</html>
