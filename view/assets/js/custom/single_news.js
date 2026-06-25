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