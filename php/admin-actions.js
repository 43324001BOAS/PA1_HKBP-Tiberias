(function () {
    'use strict';

    window.submitAdminDelete = function (endpoint, identifier, value) {
        var tokenElement = document.querySelector('meta[name="csrf-token"]');
        if (!tokenElement || !tokenElement.content) {
            window.alert('Sesi formulir tidak valid. Muat ulang halaman, lalu coba lagi.');
            return;
        }

        var form = document.createElement('form');
        form.method = 'post';
        form.action = endpoint;

        [
            { name: '_csrf_token', value: tokenElement.content },
            { name: 'action', value: 'delete' },
            { name: identifier, value: String(value) }
        ].forEach(function (field) {
            var input = document.createElement('input');
            input.type = 'hidden';
            input.name = field.name;
            input.value = field.value;
            form.appendChild(input);
        });

        document.body.appendChild(form);
        form.submit();
    };
}());
