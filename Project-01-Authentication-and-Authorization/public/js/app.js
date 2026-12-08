/* Small helpers for the UI. No libraries needed. */
(function () {
    'use strict';

    // 1. Mobile sidebar: any element with [data-sidebar-toggle] opens / closes it.
    document.querySelectorAll('[data-sidebar-toggle]').forEach(function (el) {
        el.addEventListener('click', function () {
            document.body.classList.toggle('sidebar-open');
        });
    });

    // 2. "Are you sure?" box: any <form data-confirm="message"> asks first.
    var dialog = document.getElementById('confirm-dialog');
    var pendingForm = null;

    if (dialog && typeof dialog.showModal === 'function') {
        var messageEl = dialog.querySelector('[data-confirm-message]');

        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (!form.hasAttribute || !form.hasAttribute('data-confirm')) { return; }
            event.preventDefault();
            pendingForm = form;
            messageEl.textContent = form.getAttribute('data-confirm');
            dialog.returnValue = '';
            dialog.showModal();
        });

        dialog.addEventListener('close', function () {
            if (dialog.returnValue === 'confirm' && pendingForm) {
                pendingForm.submit();   // submit() does not fire the "submit" event again
            }
            pendingForm = null;
        });
    } else {
        // Very old browsers: fall back to the built-in confirm().
        document.addEventListener('submit', function (event) {
            var form = event.target;
            if (form.hasAttribute && form.hasAttribute('data-confirm') &&
                !window.confirm(form.getAttribute('data-confirm'))) {
                event.preventDefault();
            }
        });
    }

    // 3. Role form: the checkbox in each group's header ticks / unticks the whole group.
    document.querySelectorAll('.perm-group').forEach(function (group) {
        var master = group.querySelector('[data-select-group]');
        var boxes = group.querySelectorAll('input[name="permissions[]"]');
        if (!master || !boxes.length) { return; }

        function sync() {
            master.checked = Array.prototype.every.call(boxes, function (b) { return b.checked; });
        }

        master.addEventListener('change', function () {
            boxes.forEach(function (b) { b.checked = master.checked; });
        });
        boxes.forEach(function (b) { b.addEventListener('change', sync); });
        sync();
    });

    // 4. Login page (local only): click a demo account to fill the form.
    document.querySelectorAll('[data-fill-email]').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var email = document.getElementById('email');
            var password = document.getElementById('password');
            if (email) { email.value = btn.getAttribute('data-fill-email'); }
            if (password) { password.value = 'password'; password.focus(); }
        });
    });
})();
