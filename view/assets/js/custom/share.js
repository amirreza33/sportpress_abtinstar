function gameSahareArticle(btn) {
    var url = btn.getAttribute('data-share-url');
    var title = btn.getAttribute('data-share-title') || document.title;

    if (navigator.share) {
        navigator.share({ title: title, url: url }).catch(function () {});
    } else {
        gameCopyLink(btn);
    }
}

async function gameShareArticleNew1(btn) {
    let $btn = $(btn);
    let url = $btn.attr('data-share-url');
    let title = $btn.attr('data-share-title') || document.title;
    let imageUrl = $btn.attr('data-share-image');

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


let isSharing = false; // قفل سراسری جلوی دابل-کلیک

async function gameShareArticleNew(btn) {
    if (isSharing) {
        console.log('یک اشتراک‌گذاری در حال انجامه، صبر کنید...');
        return;
    }
    isSharing = true;

    let $btn = $(btn);
    $btn.prop('disabled', true).css('opacity', '0.6');

    let url = $btn.attr('data-share-url');
    let title = $btn.attr('data-share-title') || document.title;
    let imageUrl = $btn.attr('data-share-image');

    let shareData = {
        title: document.title,
        text: title + '\n' + url
    };

    let file = null;

    if (imageUrl) {
        // حالت اول: عکس اصلی وجود داره، همون رو fetch می‌کنیم
        try {
            let response = await fetch(imageUrl);
            let blob = await response.blob();
            let fileName = imageUrl.split('/').pop() || 'image.jpg';
            file = new File([blob], fileName, { type: blob.type });
        } catch (err) {
            console.log('خطا در دریافت عکس اصلی:', err);
        }
    } else {
        // حالت دوم: عکسی نیست، پس از خود باکس اسکرین‌شات می‌گیریم
        let box = $btn.closest('.box-item')[0];

        if (box && typeof html2canvas !== 'undefined') {
            let $actionButtons = $(box).find('.game-share-btn, .game-copy-btn');
            $actionButtons.css('visibility', 'hidden');

            try {
                let canvas = await html2canvas(box, {
                    backgroundColor: '#19181C',
                    scale: 2,
                    useCORS: true
                });

                $actionButtons.css('visibility', 'visible');

                let blob = await new Promise(function (resolve) {
                    canvas.toBlob(resolve, 'image/png');
                });

                if (blob) {
                    file = new File([blob], 'game-share.png', { type: 'image/png' });
                    // اگه خواستید برای دفعات بعد کش بشه:
                    $btn.attr('data-share-image', canvas.toDataURL('image/png'));
                }
            } catch (err) {
                $actionButtons.css('visibility', 'visible');
                console.log('خطا در گرفتن اسکرین‌شات:', err);
            }
        }
    }

    // اگه فایلی (چه از عکس اصلی، چه از اسکرین‌شات) آماده شد و مرورگر ساپورت می‌کنه
    if (file && navigator.canShare && navigator.canShare({ files: [file] })) {
        shareData.files = [file];
    }

    try {
        if (navigator.share) {
            await navigator.share(shareData);
        } else {
            gameCopyLink(btn);
        }
    } catch (err) {
        console.log('اشتراک‌گذاری لغو شد یا خطا داد', err);
    } finally {
        isSharing = false;
        $btn.prop('disabled', false).css('opacity', '1');
    }
}

async function gameShareArticleNew2(btn) {
    if (isSharing) {
        console.log('یک اشتراک‌گذاری در حال انجامه، صبر کنید...');
        return;
    }
    isSharing = true;

    let $btn = $(btn);
    $btn.prop('disabled', true).css('opacity', '0.6');

    let url = $btn.attr('data-share-url');
    let title = $btn.attr('data-share-title') || document.title;

    let shareData = {
        title: document.title,
        text: title + '\n' + url
    };

    // کارت اصلی بازی
    let box = $btn.closest('.box-item')[0];

    if (box && typeof html2canvas !== 'undefined') {
        // هر دو دکمه (اشتراک و کپی لینک) رو موقتاً مخفی می‌کنیم که تو عکس نیفتن
        let $actionButtons = $(box).find('.game-share-btn, .game-copy-btn');
        $actionButtons.css('visibility', 'hidden');

        try {
            let canvas = await html2canvas(box, {
                backgroundColor: '#ffffff',
                scale: 2,
                useCORS: true
            });

            $actionButtons.css('visibility', 'visible');

            let blob = await new Promise(function (resolve) {
                canvas.toBlob(resolve, 'image/png');
            });

            if (blob) {
                let file = new File([blob], 'game-share.png', { type: 'image/png' });
                $btn.attr('data-share-image', canvas.toDataURL('image/png'));

                if (navigator.canShare && navigator.canShare({ files: [file] })) {
                    shareData.files = [file];
                }
            }
        } catch (err) {
            $actionButtons.css('visibility', 'visible');
            console.log('خطا در گرفتن اسکرین‌شات:', err);
        }
    }

    try {
        if (navigator.share) {
            await navigator.share(shareData);
        } else {
            gameCopyLink(btn);
        }
    } catch (err) {
        console.log('اشتراک‌گذاری لغو شد یا خطا داد', err);
    } finally {
        isSharing = false;
        $btn.prop('disabled', false).css('opacity', '1');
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