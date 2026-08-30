
    document.querySelectorAll('.share-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
        const box = btn.closest('.box-item');

        // مخفی کردن موقت خود دکمه در عکس (اختیاری)
        btn.style.visibility = 'hidden';

        html2canvas(box, {
            backgroundColor: '#ffffff',
            scale: 2 // کیفیت بالاتر
        }).then(function (canvas) {
            btn.style.visibility = 'visible';

            canvas.toBlob(async function (blob) {
                const file = new File([blob], 'box.png', { type: 'image/png' });

                // اگر مرورگر از Web Share API با فایل پشتیبانی کنه (موبایل و اکثر مرورگرهای جدید)
                if (navigator.canShare && navigator.canShare({ files: [file] })) {
                    try {
                        await navigator.share({
                            files: [file],
                            title: 'اشتراک‌گذاری',
                            text: 'این رو ببین!'
                        });
                    } catch (err) {
                        console.log('اشتراک‌گذاری لغو شد یا خطا داد', err);
                    }
                } else {
                    // fallback: دانلود عکس
                    const link = document.createElement('a');
                    link.href = URL.createObjectURL(blob);
                    link.download = 'box.png';
                    link.click();
                }
            });
        });
    });
});


