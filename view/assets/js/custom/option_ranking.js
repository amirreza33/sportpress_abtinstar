document.addEventListener('DOMContentLoaded', function() {
    // انتخاب تمام دکمه‌های افزودن رنکینگ در صفحه
    const addButtons = document.querySelectorAll('.add-ranking-btn');

    addButtons.forEach(function(btn) {
        btn.addEventListener('click', function() {
            // 1. پیدا کردن کانتینر مربوط به این دکمه خاص
            // از دیتا اتریبیوت دکمه برای ساختن ID کانتینر استفاده می‌کنیم
            const rankingClass = this.dataset.btn;
            const containerId = 'rankings-container-' + rankingClass;
            const container = document.getElementById(containerId);

            if (!container) return; // اگر کانتینر پیدا نشد، کاری نکن

            // 2. پیدا کردن آخرین رنکینگ موجود برای تعیین شماره بعدی
            const existingRows = container.querySelectorAll('.ranking-row');
            let nextRankNumber = 1;

            if (existingRows.length > 0) {
                const lastRank = existingRows[existingRows.length - 1].dataset.rank;
                nextRankNumber = parseInt(lastRank, 10) + 1;
            }

            // 3. ساخت HTML ردیف جدید
            const newRow = document.createElement('div');
            newRow.className = 'ranking-row';
            newRow.dataset.rank = nextRankNumber;

            newRow.innerHTML = `
                <div class="rank-label">رنکینگ ${nextRankNumber}</div>
                <div class="players-container">
                    <div class="player-select-wrapper">
                        <select class="player-select" name="${rankingClass}[${nextRankNumber}][]" style="max-width: 100%">
<!--                            <option value="">انتخاب بازیکن...</option>-->
                        </select>
                    </div>
                </div>
            `;

            // 4. اضافه کردن ردیف جدید به کانتینر
            container.appendChild(newRow);

            // 5. پر کردن گزینه‌های سلکت باکس
            // کپی کردن گزینه‌ها از اولین سلکت موجود در همین کانتینر
            // const firstSelect = container.querySelector('.ranking-row:first-child .player-select');
            const firstSelect = container.querySelector('.player-select');
            if (firstSelect) {
                const newSelect = newRow.querySelector('.player-select');

                // کپی کردن تمام گزینه‌ها
                Array.from(firstSelect.options).forEach(option => {
                    const newOption = document.createElement('option');
                    newOption.value = option.value;
                    newOption.textContent = option.textContent;
                    newSelect.appendChild(newOption);
                });
                // LOG B: قبل از init کردن select2 روی سلکت جدید


                // اگر از Select2 استفاده می‌کنید، آن را فعال کنید

                    initSelect2(newSelect);



            }
            // document.querySelectorAll('.player-select').forEach(initSelect2);
        });
    });
});