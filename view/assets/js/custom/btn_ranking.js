$(document).ready(function() {
    $('.tab-item').on('click', function() {
        // --- بخش اول: مدیریت ظاهر دکمه‌ها (همان کد قبلی) ---
        const activeClass = '!bg-[var(--primary-red)]';
        const activeTextClass = '!text-[var(--primary-white)]';
        const inactiveTextClass = '!text-[var(--primary-text)]';

        $(this).siblings('.tab-item').removeClass(activeClass).addClass(inactiveTextClass);
        $(this).addClass(activeClass).removeClass(inactiveTextClass);

        // --- بخش دوم: مدیریت نمایش محتوا (بخش جدید) ---

        // ۱. گرفتن آی‌دی محتوای هدف از ویژگی data-target
        const targetId = $(this).data('target');

        // ۲. مخفی کردن تمام دیوهایی که کلاس tab-content دارند
        $('.tab-content').addClass('hidden').removeClass('block');

        // ۳. نمایش دادن دیو هدف
        // $('#' + targetId).removeClass('hidden').addClass('block');
        $('[id^="' + targetId + '"]').removeClass('hidden').addClass('block');
    });
});
