function gameSahareArticle(btn) {
    var url = btn.getAttribute('data-share-url');
    var title = btn.getAttribute('data-share-title') || document.title;

    if (navigator.share) {
        navigator.share({ title: title, url: url }).catch(function () {});
    } else {
        gameCopyLink(btn);
    }
}

let isSharing = false;
let ticketImageCache = new WeakMap(); // کش فایل عکس هر تیکت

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
    let box = $btn.closest('.ticket')[0];

    let shareData = {
        title: document.title,
        text: title + '\n' + url
    };

    let file = null;

    // ۱. اول چک می‌کنیم آیا از قبل فایل عکس رو کش کردیم؟ (سریع‌ترین حالت)
    if (box && ticketImageCache.has(box)) {
        file = ticketImageCache.get(box);
    }
    // ۲. اگه عکس اصلی (خارجی) داریم و کش نداریم
    else if (imageUrl && !imageUrl.startsWith('data:')) {
        try {
            let response = await fetch(imageUrl);
            let blob = await response.blob();
            let fileName = imageUrl.split('/').pop() || 'image.jpg';
            file = new File([blob], fileName, { type: blob.type });
        } catch (err) {
            console.log('خطا در دریافت عکس اصلی:', err);
        }
    }
    // ۳. در غیر این صورت، از باکس اسکرین‌شات می‌گیریم
    else if (box && typeof html2canvas !== 'undefined') {
        let clone = box.cloneNode(true);
        clone.style.position = 'fixed';
        clone.style.top = '-9999px';
        clone.style.left = '-9999px';
        normalizeLineHeight(clone);
        document.body.appendChild(clone);

        $(clone).find('.game-share-btn, .game-copy-btn, .actions, .status').remove();
        $(clone).find('.ticket-top').remove();
        $(clone).find('.svg-date').remove();
        $(clone).find('.schedule').css('background','none');
        $(clone).find('.vs-seal').css('background','none');
        $(clone).find('.schedule').css('border','none');

        try {
            let canvas = await html2canvas(clone, {
                backgroundColor: '#19181C',
                scale: 2,
                useCORS: true
            });
            let blob = await new Promise(resolve => canvas.toBlob(resolve, 'image/png'));
            if (blob) {
                file = new File([blob], 'game-share.png', { type: 'image/png' });
                // به‌جای data URL، خودِ فایل رو کش می‌کنیم (نه رشته‌ی base64)
                ticketImageCache.set(box, file);
            }
        } catch (err) {
            console.log('خطا در گرفتن اسکرین‌شات:', err);
        } finally {
            document.body.removeChild(clone);
        }
    }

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

function normalizeLineHeight(el) {
    let all = el.querySelectorAll('*');
    all.forEach(node => {
        let computed = getComputedStyle(node);
        if (computed.display.includes('flex') && computed.alignItems === 'center') {
            node.style.lineHeight = '1';
        }
    });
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