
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
