
document.querySelectorAll('.copy-link-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const link = btn.getAttribute('data-link');

        navigator.clipboard.writeText(link).then(function () {
            const originalText = btn.textContent;
            btn.textContent = 'کپی شد!';
            setTimeout(function () {
                btn.textContent = originalText;
            }, 1500);
        }).catch(function () {
            alert('کپی انجام نشد');
        });
    });
});

document.querySelectorAll('.stream-iframe-form').forEach(function (form) {
    form.addEventListener('submit', function (event) {
        event.preventDefault();

        const button = form.querySelector('button[type="submit"]');
        const status = form.querySelector('.stream-save-status');
        const input = form.querySelector('input[name="iframe_code"]');
        const gameId = form.getAttribute('data-game-id');
        const ajaxUrl = (window.abtStreamConfig && window.abtStreamConfig.ajaxUrl) || window.ajaxurl || (window.wpApiSettings && window.wpApiSettings.ajax_url) || '/wp-admin/admin-ajax.php';

        button.disabled = true;
        status.textContent = 'در حال ذخیره...';

        const body = new URLSearchParams({
            action: 'save_stream_iframe',
            game_id: gameId || '',
            iframe_code: input ? input.value : '',
            nonce: form.querySelector('input[name="nonce"]').value,
        });

        fetch(ajaxUrl, {
            method: 'POST',
            credentials: 'same-origin',
            headers: {'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8'},
            body: body.toString(),
        })
            .then(function (response) { return response.json(); })
            .then(function (result) {
                status.textContent = result.success ? (result.data.message || 'ذخیره شد.') : (result.data && result.data.message ? result.data.message : 'ذخیره انجام نشد.');
                status.className = 'stream-save-status ' + (result.success ? 'text-success' : 'text-danger');
                if (result.success && input) {
                    const match = input.value.match(/<iframe[^>]+src=["']([^"']+)/i);
                    const row = form.closest('tr');
                    const copyButton = row && row.querySelector('.copy-link-btn[data-link]');
                    const streamAnchor = row && row.querySelector('a[title="لینک پخش آپارات"]');
                    if (match && copyButton) {
                        copyButton.disabled = false;
                        copyButton.setAttribute('data-link', match[1]);
                        if (streamAnchor) {
                            streamAnchor.href = match[1];
                            streamAnchor.textContent = 'لینک پخش آپارات';
                        }
                    }
                }
            })
            .catch(function () { status.textContent = 'خطا در ارتباط با سرور.'; status.className = 'stream-save-status text-danger'; })
            .finally(function () { button.disabled = false; });
    });
});
