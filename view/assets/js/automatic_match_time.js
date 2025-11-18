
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


