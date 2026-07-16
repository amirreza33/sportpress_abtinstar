document.getElementById('btn-reset-shot-clock')?.addEventListener('click', function() {
    const btn = this;
    const $btn = $(btn); // تبدیل به شیء jQuery برای راحتی کار
    const originalText = $btn.text();

    // ۱. پیدا کردن مقدار فیلد مخفی از طریق فرمِ دکمه
    // ابتدا فرم را پیدا میکنیم، سپس داخل آن دنبال input با نام frame_id_shot_clock می‌گردیم
    const frameId = $btn.closest('form').find('input[name="frame_id_shot_clock"]').val();

    if (!frameId) {
        console.error("Frame ID not found!");
        return;
    }

    // ۲. غیرفعال کردن دکمه
    $btn.prop('disabled', true).text('Sending...');

    $.ajax({
        url: ajaxurl,
        type: 'POST',
        data: {
            action: 'reset_shot_clock_ajax',
            frame_id: frameId // ارسال مقدار جدید
        },
        success: function(response) {
            Swal.fire({
                title: 'اعمال شد',
                icon: 'success',
                timer: 1000,
                showConfirmButton: false
            });
        },
        error: function() {
            Swal.fire({
                title: 'خطا',
                text: 'مشکلی در ارسال درخواست پیش آمد',
                icon: 'error'
            });
        },
        complete: function() {
            // ۳. بازگرداندن دکمه به حالت اول
            $btn.prop('disabled', false).text(originalText);
        }
    });
});


