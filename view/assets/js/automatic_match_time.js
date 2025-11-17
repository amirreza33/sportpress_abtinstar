
    // فقط با jQuery

    const container = document.getElementById('timeSectionsContainer');

    container.addEventListener('click', function(e){
    // اضافه کردن ردیف جدید
    if(e.target.classList.contains('btn-action') && e.target.textContent === '+'){
    const currentRow = e.target.closest('.time-row');

    // تغییر دکمه + به - و رنگ قرمز
    e.target.textContent = '-';
    e.target.style.background = 'red';

    // ساخت ردیف جدید
    const newRow = currentRow.cloneNode(true);
    newRow.querySelectorAll('input').forEach(input => input.value = '0');

    // دکمه ردیف جدید همیشه +
    const newBtn = newRow.querySelector('.btn-action');
    newBtn.textContent = '+';
    newBtn.style.background = '#0069D9';

    currentRow.after(newRow);
}
    // حذف ردیف
    else if(e.target.classList.contains('btn-action') && e.target.textContent === '-'){
    const row = e.target.closest('.time-row');
    row.remove();
}
});

    const options = {
        time: false, // فعال کردن ساعت
        format: 'YYYY/MM/DD HH:mm' // فرمت تاریخ و ساعت
    };
    jalaliDatepicker.startWatch();
    jalaliDatepicker.startWatch(options);
    jalaliDatepicker.show(input);
    jalaliDatepicker.hide();
    jalaliDatepicker.updateOptions(options);