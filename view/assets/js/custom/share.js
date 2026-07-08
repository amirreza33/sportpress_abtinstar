function gameShareArticle(btn) {
    var url = btn.getAttribute('data-share-url');
    var title = btn.getAttribute('data-share-title') || document.title;

    if (navigator.share) {
        navigator.share({ title: title, url: url }).catch(function () {});
    } else {
        gameCopyLink(btn);
    }
}

function gameCopyLink(btn) {
    var url = btn.getAttribute('data-share-url');

    function showTooltip() {
        var tooltip = btn.querySelector('.copy-tooltip');
        if (tooltip) {
            tooltip.style.opacity = '1';
            setTimeout(function () { tooltip.style.opacity = '0'; }, 1500);
        }
    }

    if (navigator.clipboard && navigator.clipboard.writeText) {
        navigator.clipboard.writeText(url).then(showTooltip);
    } else {
        var temp = document.createElement('input');
        document.body.appendChild(temp);
        temp.value = url;
        temp.select();
        document.execCommand('copy');
        document.body.removeChild(temp);
        showTooltip();
    }
}