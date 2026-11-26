/* Online Pharmacy - client-side validation.
   This improves usability only; every rule is checked again in PHP. */
(function () {
    'use strict';

    var emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

    function fieldError(input, message) {
        var field = input.closest('.field');
        if (!field) { return; }
        field.classList.add('has-error');
        var existing = field.querySelector('.field-error');
        if (existing) { existing.remove(); }
        var span = document.createElement('span');
        span.className = 'field-error';
        span.textContent = message;
        field.appendChild(span);
    }

    function clearError(input) {
        var field = input.closest('.field');
        if (!field) { return; }
        field.classList.remove('has-error');
        var existing = field.querySelector('.field-error');
        if (existing) { existing.remove(); }
    }

    function validateInput(input, form) {
        clearError(input);
        var value = input.value.trim();
        var label = input.getAttribute('data-label') || input.name || 'This field';

        if (input.hasAttribute('required') && value === '') {
            fieldError(input, label + ' is required.');
            return false;
        }
        if (value === '') { return true; }

        if (input.type === 'email' && !emailPattern.test(value)) {
            fieldError(input, 'Enter a valid email address.');
            return false;
        }

        var min = parseInt(input.getAttribute('minlength'), 10);
        if (!isNaN(min) && value.length < min) {
            fieldError(input, label + ' must be at least ' + min + ' characters.');
            return false;
        }

        if (input.hasAttribute('data-integer')) {
            if (!/^\d+$/.test(value)) {
                fieldError(input, label + ' must be a whole number.');
                return false;
            }
            var max = parseInt(input.getAttribute('data-max'), 10);
            if (!isNaN(max) && parseInt(value, 10) > max) {
                fieldError(input, 'Only ' + max + ' are available.');
                return false;
            }
        }

        if (input.hasAttribute('data-match')) {
            var other = form.querySelector('[name="' + input.getAttribute('data-match') + '"]');
            if (other && other.value !== value) {
                fieldError(input, 'The values do not match.');
                return false;
            }
        }

        return true;
    }

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('form[data-validate]').forEach(function (form) {
            var inputs = form.querySelectorAll('input, select, textarea');

            inputs.forEach(function (input) {
                if (input.type === 'hidden' || input.type === 'submit' || input.type === 'button') { return; }
                input.addEventListener('blur', function () { validateInput(input, form); });
                input.addEventListener('input', function () { clearError(input); });
            });

            form.addEventListener('submit', function (event) {
                var valid = true;
                inputs.forEach(function (input) {
                    if (input.disabled || input.type === 'hidden' || input.type === 'submit'
                        || input.type === 'button' || input.name === 'csrf') { return; }
                    if (!validateInput(input, form)) { valid = false; }
                });
                if (!valid) { event.preventDefault(); }
            });
        });
    });
})();
