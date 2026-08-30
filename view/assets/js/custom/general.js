/**
 * تابع جداکننده اعداد با کاما
 * @param {number|string} number - عددی که می‌خواهید فرمت شود
 * @returns {string} - عدد فرمت شده با کاما
 */
function formatNumberWithCommas(number) {
    // ۱. تبدیل ورودی به رشته و حذف هرگونه کاراکتر غیر عددی (مثل کامای قبلی)
    // این کار باعث می‌شود اگر ورودی رشته بود، تابع خطا ندهد
    let str = number.toString().replace(/,/g, '');

    // ۲. استفاده از Regex برای سه رقم سه رقم کردن
    // این الگوی Regex از سمت راست، گروه‌های ۳ تایی را پیدا می‌کند
    return str.replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}
