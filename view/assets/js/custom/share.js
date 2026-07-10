function gameSahareArticle(btn) {
    var url = btn.getAttribute('data-share-url');
    var title = btn.getAttribute('data-share-title') || document.title;

    if (navigator.share) {
        navigator.share({ title: title, url: url }).catch(function () {});
    } else {
        gameCopyLink(btn);
    }
}

async function gameShareArticleNew(btn) {
    let $btn = $(btn);
    let url = $btn.attr('data-share-url');
    let title = $btn.attr('data-share-title') || document.title;
    let imageUrl = $btn.attr('data-share-image');
    console.log(url)
    console.log(title)
    console.log(imageUrl)

    let shareData = {
        title: document.title,
        text: title + '\n' + url
    };

    // اگه عکس داشتیم، سعی می‌کنیم به File تبدیلش کنیم
    if (imageUrl) {
        try {
            let response = await fetch(imageUrl);
            let blob = await response.blob();
            let fileName = imageUrl.split('/').pop() || 'image.jpg';
            let file = new File([blob], fileName, { type: blob.type });

            // چک می‌کنیم آیا مرورگر از اشتراک فایل پشتیبانی می‌کنه
            if (navigator.canShare && navigator.canShare({ files: [file] })) {
                shareData.files = [file];
            }
        } catch (err) {
            console.log('خطا در دریافت عکس:', err);
            // اگه عکس نشد، فقط متن و لینک رو می‌فرستیم
        }
    }

    if (navigator.share) {
        navigator.share(shareData).catch(function () {});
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