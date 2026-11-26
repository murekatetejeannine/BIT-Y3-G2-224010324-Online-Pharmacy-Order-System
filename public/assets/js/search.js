/* Online Pharmacy - live medicine search with Fetch + debounce (Day 9). */
(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        var input = document.getElementById('live-search');
        var results = document.getElementById('search-suggestions');
        if (!input || !results) { return; }

        var timer = null;
        var controller = null;
        var baseUrl = document.body.getAttribute('data-base-url') || '';

        function hide() { results.classList.remove('open'); results.innerHTML = ''; }

        function render(items) {
            results.innerHTML = '';
            if (!items.length) {
                var empty = document.createElement('div');
                empty.className = 'suggestions-empty';
                empty.style.cssText = 'padding:0.7rem;color:#64748b';
                empty.textContent = 'No medicines found.';
                results.appendChild(empty);
            } else {
                items.forEach(function (item) {
                    var link = document.createElement('a');
                    link.href = baseUrl + '/medicine.php?id=' + encodeURIComponent(item.medicine_id);
                    link.textContent = item.name;
                    var meta = document.createElement('span');
                    meta.className = 'muted';
                    meta.textContent = 'RW ' + Number(item.price).toFixed(2)
                        + ' | ' + (Number(item.stock) > 0 ? item.stock + ' in stock' : 'Out of stock')
                        + (Number(item.requires_prescription) === 1 ? ' | Prescription required' : '');
                    link.appendChild(meta);
                    results.appendChild(link);
                });
            }
            results.classList.add('open');
        }

        input.addEventListener('input', function () {
            window.clearTimeout(timer);
            var term = input.value.trim();
            if (term.length < 2) { hide(); return; }

            timer = window.setTimeout(function () {
                if (controller) { controller.abort(); }
                controller = new AbortController();
                fetch(baseUrl + '/search.php?q=' + encodeURIComponent(term), {
                    headers: { 'X-Requested-With': 'XMLHttpRequest' },
                    signal: controller.signal
                })
                    .then(function (response) {
                        if (!response.ok) { throw new Error('Search failed'); }
                        return response.json();
                    })
                    .then(function (payload) {
                        if (payload.success) { render(payload.data); }
                    })
                    .catch(function (error) {
                        if (error.name !== 'AbortError') { hide(); }
                    });
            }, 250);
        });

        document.addEventListener('click', function (event) {
            if (!input.contains(event.target) && !results.contains(event.target)) { hide(); }
        });
    });
})();
