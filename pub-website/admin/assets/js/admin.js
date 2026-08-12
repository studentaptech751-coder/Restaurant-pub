(function () {
    'use strict';

    document.querySelectorAll('.alert[data-autohide]').forEach(function (alertEl) {
        setTimeout(function () {
            alertEl.classList.remove('show');
            setTimeout(function () {
                alertEl.remove();
            }, 250);
        }, 5000);
    });

    document.querySelectorAll('.js-confirm').forEach(function (el) {
        el.addEventListener('click', function (e) {
            var message = el.getAttribute('data-confirm') || 'Are you sure?';
            if (!window.confirm(message)) {
                e.preventDefault();
            }
        });
    });

    var counters = document.querySelectorAll('[data-count]');

    function animateCounter(el) {
        var target = parseInt(el.getAttribute('data-count'), 10) || 0;
        var duration = 1200;
        var startTime = null;

        function frame(ts) {
            if (!startTime) {
                startTime = ts;
            }
            var progress = Math.min((ts - startTime) / duration, 1);
            var eased = 1 - Math.pow(1 - progress, 3);
            el.textContent = Math.floor(eased * target).toLocaleString();
            if (progress < 1) {
                requestAnimationFrame(frame);
            }
        }

        requestAnimationFrame(frame);
    }

    counters.forEach(animateCounter);

    document.querySelectorAll('.js-table-search').forEach(function (input) {
        var selector = input.getAttribute('data-target');
        var table = selector ? document.querySelector(selector) : null;
        if (!table) {
            return;
        }
        input.addEventListener('input', function () {
            var query = input.value.toLowerCase();
            table.querySelectorAll('tbody tr').forEach(function (row) {
                row.style.display = row.textContent.toLowerCase().indexOf(query) !== -1 ? '' : 'none';
            });
        });
    });

    document.querySelectorAll('.js-toggle-pass').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var selector = btn.getAttribute('data-target');
            var field = selector ? document.querySelector(selector) : null;
            if (!field) {
                return;
            }
            var show = field.type === 'password';
            field.type = show ? 'text' : 'password';
            var icon = btn.querySelector('i');
            if (icon) {
                icon.className = show ? 'bi bi-eye-slash' : 'bi bi-eye';
            }
        });
    });
})();