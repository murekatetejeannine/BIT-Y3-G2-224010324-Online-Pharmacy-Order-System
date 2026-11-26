/* Online Pharmacy - instant cart line totals and quantity checks. */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('[data-cart-line]').forEach(function (row) {
            var input = row.querySelector('[data-quantity]');
            var price = parseFloat(row.getAttribute('data-price'));
            var max = parseInt(row.getAttribute('data-max'), 10);
            var total = row.querySelector('[data-line-total]');
            if (!input || isNaN(price) || !total) { return; }

            function update() {
                var quantity = parseInt(input.value, 10);
                if (isNaN(quantity) || quantity < 0) { quantity = 0; }
                if (!isNaN(max) && quantity > max) {
                    input.value = max;
                    quantity = max;
                }
                total.textContent = 'RW ' + (price * quantity).toFixed(2);
            }

            input.addEventListener('input', update);
            update();
        });

        var form = document.querySelector('form[data-cart-update]');
        if (form) {
            form.addEventListener('submit', function (event) {
                var invalid = false;
                form.querySelectorAll('[data-quantity]').forEach(function (input) {
                    var max = parseInt(input.getAttribute('data-max'), 10);
                    var value = parseInt(input.value, 10);
                    if (isNaN(value) || value < 0 || (!isNaN(max) && value > max)) {
                        input.style.borderColor = '#c0392b';
                        invalid = true;
                    } else {
                        input.style.borderColor = '';
                    }
                });
                if (invalid) {
                    event.preventDefault();
                    window.alert('Check the highlighted quantities before updating.');
                }
            });
        }
    });
})();
