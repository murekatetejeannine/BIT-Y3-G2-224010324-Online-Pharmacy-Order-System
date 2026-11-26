/* Online Pharmacy - shared UI behaviour (vanilla JavaScript) */
(function () {
    'use strict';

    function ready(callback) {
        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', callback);
        } else {
            callback();
        }
    }

    ready(function () {
        // Mobile navigation toggle.
        var toggle = document.querySelector('.nav-toggle');
        var nav = document.querySelector('.site-nav');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                nav.classList.toggle('open');
                toggle.setAttribute('aria-expanded', nav.classList.contains('open') ? 'true' : 'false');
            });
        }

        // Ask for confirmation before destructive or irreversible actions.
        document.querySelectorAll('[data-confirm]').forEach(function (element) {
            element.addEventListener('submit', function (event) {
                if (!window.confirm(element.getAttribute('data-confirm'))) {
                    event.preventDefault();
                }
            });
        });

        // Dismissible flash messages.
        document.querySelectorAll('.alert').forEach(function (alert) {
            alert.setAttribute('role', 'status');
            var button = document.createElement('button');
            button.type = 'button';
            button.className = 'alert-close';
            button.setAttribute('aria-label', 'Dismiss message');
            button.innerHTML = '<svg class="icon" viewBox="0 0 24 24" width="16" height="16" '
                + 'fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" '
                + 'aria-hidden="true" focusable="false"><path d="M6 6l12 12M18 6L6 18"/></svg>';
            button.style.cssText = 'float:right;border:0;background:none;cursor:pointer;font-size:1.1rem;line-height:1';
            button.addEventListener('click', function () { alert.remove(); });
            alert.insertBefore(button, alert.firstChild);
        });

        // Simple modal open/close helpers.
        document.querySelectorAll('[data-modal-open]').forEach(function (button) {
            button.addEventListener('click', function () {
                var modal = document.getElementById(button.getAttribute('data-modal-open'));
                if (modal) { modal.classList.add('open'); }
            });
        });
        document.querySelectorAll('[data-modal-close]').forEach(function (button) {
            button.addEventListener('click', function () {
                var backdrop = button.closest('.modal-backdrop');
                if (backdrop) { backdrop.classList.remove('open'); }
            });
        });
        document.querySelectorAll('.modal-backdrop').forEach(function (backdrop) {
            backdrop.addEventListener('click', function (event) {
                if (event.target === backdrop) { backdrop.classList.remove('open'); }
            });
        });

        // Replace the visual "active" state where a page declares it.
        var active = document.body.getAttribute('data-active-nav');
        if (active) {
            var link = document.querySelector('.site-nav a[href*="' + active + '"]');
            if (link) { link.classList.add('active'); }
        }
    });
})();
