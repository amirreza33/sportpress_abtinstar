function shareArticle() {
    if (navigator.share) {
        navigator.share({
            title: '<?= addslashes($post->title) ?>',
            url: window.location.href
        });
    } else {
        copyLink();
    }
}

function copyLink(btn) {
    navigator.clipboard.writeText(window.location.href);
    const tooltip = btn.querySelector('.copy-tooltip');
    tooltip.classList.add('opacity-100');
    setTimeout(() => {
        tooltip.classList.remove('opacity-100');
    }, 1500);
}

// نوار پیشرفت مطالعه بر اساس اسکرول صفحه
(function () {
    const bar = document.getElementById('read-progress');
    if (!bar) return;

    const onScroll = () => {
        const h = document.documentElement;
        const scrolled = h.scrollTop;
        const max = h.scrollHeight - h.clientHeight;
        bar.style.width = max > 0 ? Math.min(100, (scrolled / max) * 100) + '%' : '0%';
    };

    document.addEventListener('scroll', onScroll, { passive: true });
    onScroll();
})();

/**
 * تولتیپ «کپی شد» را روی دکمه کپی لینک نمایش می‌دهد.
 * این تابع را داخل copyLink(button) خودتان صدا بزنید، بعد از اینکه
 * لینک با navigator.clipboard.writeText(...) کپی شد. مثال:
 *
 *   function copyLink(button) {
 *       navigator.clipboard.writeText(window.location.href).then(() => {
 *           showCopiedTooltip(button);
 *       });
 *   }
 */
function showCopiedTooltip(button) {
    if (!button) return;
    button.classList.add('is-copied');
    setTimeout(() => button.classList.remove('is-copied'), 1500);
}
