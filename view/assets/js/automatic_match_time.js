//
//     // فقط با jQuery
//
//     const container = document.getElementById('timeSectionsContainer');
//
//     container.addEventListener('click', function(e){
//     // اضافه کردن ردیف جدید
//
//     if(e.target.classList.contains('btn-action') && e.target.textContent === '+'){
//     const currentRow = e.target.closest('.time-row');
//
//     // تغییر دکمه + به - و رنگ قرمز
//     e.target.textContent = '-';
//     e.target.style.background = 'red';
//
//     // ساخت ردیف جدید
//     const newRow = currentRow.cloneNode(true);
//
//     // دکمه ردیف جدید همیشه +
//     const newBtn = newRow.querySelector('.btn-action');
//     newBtn.textContent = '+';
//     newBtn.style.background = '#0069D9';
//
//     currentRow.after(newRow);
// }
//     // حذف ردیف
//     else if(e.target.classList.contains('btn-action') && e.target.textContent === '-'){
//     const row = e.target.closest('.time-row');
//     row.remove();
// }
// });
//
//

// تابعی برای باز-اندیس‌دهی تمام ردیف‌ها
// تابعی برای باز-اندیس‌دهی تمام ردیف‌ها
function reIndexRows() {
    const container = document.getElementById('timeSectionsContainer');
    // انتخاب تمام ردیف‌های قابل کپی (.time-row)
    const allRows = container.querySelectorAll('.time-row');

    allRows.forEach((row, index) => {
        // برای هر ردیف، تمام فیلدهای input را پیدا می‌کنیم
        const inputs = row.querySelectorAll('input');

        inputs.forEach(input => {
            // ساختار نام مورد نظر: time[0][start_time]

            // 1. پیدا کردن الگوی قدیمی اندیس: [عدد]
            // الگوی /\[\d*\]/ فقط اولین جفت کروشه و عدد داخل آن را هدف قرار می‌دهد.
            // (مثلاً "[0]"، "[10]" یا "[]" خالی)

            // 2. ساخت نام جدید با اندیس: [index]
            const newIndexPart = `[${index}]`;

            // 3. جایگزینی: فقط اولین رخداد از الگوی [عدد] را جایگزین می‌کنیم.
            // به جای استفاده از replace() که ممکن است پیچیده شود، از String Split استفاده می‌کنیم.

            // فرض می‌کنیم نام اولیه به شکل "time[X][key]" است.
            // نام فیلد را بر اساس "[key]" جدا می‌کنیم و اندیس جدید را وارد می‌کنیم.

            let nameParts = input.name.split(/\[\w+\]/);
            // اگر نام input="time[0][start_time]" باشد، nameParts ممکن است شامل ["time", ""] شود.

            // ما باید مطمئن شویم که فقط اندیس را تغییر می‌دهیم.

            // روش امن‌تر: اطمینان از وجود بخش اندیس
            // ما می‌دانیم که نام با "time[" شروع می‌شود.

            const regex = /time\[\d+\]/; // پیدا کردن "time[عدد]"
            let newName;

            if (input.name.match(regex)) {
                // اگر اندیس موجود بود، آن را جایگزین کن
                newName = input.name.replace(regex, `time[${index}]`);
            } else {
                // اگر اندیس نبود (فقط time[][key] بود)، اندیس جدید را قرار بده
                // این حالت نباید رخ دهد اگر HTML اولیه صحیح باشد.
                newName = input.name.replace('time[]', `time[${index}]`);
            }

            input.name = newName;

            // پاک کردن IDهای تکراری برای جلوگیری از اختلال در انتخابگرها
            input.id = input.id.split('-')[0] + '-' + index;
        });
    });
}


const container = document.getElementById('timeSectionsContainer');

container.addEventListener('click', function(e){
    // فقط با jQuery

    // اضافه کردن ردیف جدید
    if(e.target.classList.contains('btn-action') && e.target.textContent === '+'){
        const currentRow = e.target.closest('.time-row');

        // 1. تغییر دکمه ردیف فعلی از + به - و رنگ قرمز
        e.target.textContent = '-';
        e.target.style.background = 'red';

        // 2. ساخت ردیف جدید با شبیه‌سازی
        const newRow = currentRow.cloneNode(true);

        // 3. پاک کردن مقادیر فیلدهای ردیف جدید برای جلوگیری از تکرار داده
        newRow.querySelectorAll('input').forEach(input => {
            input.value = '';
        });

        // 4. دکمه ردیف جدید همیشه + و آبی
        const newBtn = newRow.querySelector('.btn-action');
        newBtn.textContent = '+';
        newBtn.style.background = '#0069D9';

        // 5. افزودن ردیف جدید به DOM
        currentRow.after(newRow);

        // 6. مهم: فراخوانی تابع باز-اندیس‌دهی
        reIndexRows();

    }
    // حذف ردیف
    else if(e.target.classList.contains('btn-action') && e.target.textContent === '-'){
        const row = e.target.closest('.time-row');

        // جلوگیری از حذف آخرین ردیف (اختیاری)
        if (container.querySelectorAll('.time-row').length > 1) {
            row.remove();

            // مهم: فراخوانی تابع باز-اندیس‌دهی پس از حذف
            reIndexRows();
        } else {
            alert("حداقل یک ردیف زمان لازم است.");
        }
    }
});

// برای اطمینان از صحت اندیس ردیف اولیه در زمان بارگذاری
document.addEventListener('DOMContentLoaded', reIndexRows);