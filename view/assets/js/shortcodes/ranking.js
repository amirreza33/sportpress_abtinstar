$(document).ready(function() {
    $('.tab-item').on('click', function() {
        // --- بخش دوم: مدیریت نمایش محتوا (بخش جدید) ---

        // ۱. گرفتن آی‌دی محتوای هدف از ویژگی data-target
        const targetGender = $(this).data('gender');

        $.ajax({
            url: config.ajax_url,
            type: 'POST',
            data: {
                action: 'get_rankings',
                gender: targetGender,
                count : config.count
            },
            success: function(response) {

            },
            error: function() {

            }
        });

    });
});
