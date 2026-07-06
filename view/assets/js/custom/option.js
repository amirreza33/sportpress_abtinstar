



document.addEventListener('DOMContentLoaded', function() {
//
//     // تابع کمکی برای فعال‌سازی Select2
    function initSelect2(el) {
        jQuery(el).select2({
        placeholder: 'بازیکن‌ها رو انتخاب کن...',
        dir: 'rtl',
        width: '100%'
    });
}

//     // فعال‌سازی اولیه برای همه selectها
document.querySelectorAll('.cmp_players').forEach(initSelect2);
document.querySelectorAll('.player-select').forEach(initSelect2);

});






// document.addEventListener('DOMContentLoaded', function() {
//     const playerOptions = configOption.player_options;
//     const container = document.getElementById('rankings-container');
//
//     // تابع کمکی برای فعال‌سازی Select2
//     function initSelect2(el) {
//         jQuery(el).select2({
//         placeholder: 'بازیکن‌ها رو انتخاب کن...',
//         dir: 'rtl',
//         width: '100%'
//     });
// }
//
//     // فعال‌سازی اولیه برای همه selectها
// document.querySelectorAll('.player-select').forEach(initSelect2);
// document.querySelectorAll('.cmp_players').forEach(initSelect2);
//
//     // مدیریت کلیک روی دکمه‌های + و −
//     container.addEventListener('click', function(e) {
//     const btn = e.target.closest('.player-action-btn');
//     if (!btn) return;
//
//     const wrapper = btn.closest('.player-select-wrapper');
//     const playersContainer = btn.closest('.players-container');
//     const rankingRow = btn.closest('.ranking-row');
//     const rank = rankingRow.dataset.rank;
//
//     if (btn.classList.contains('add-player-btn')) {
//     // شمارش تعداد selectهای فعلی
//     const selectCount = playersContainer.querySelectorAll('.player-select').length;
//
//     const newWrapper = document.createElement('div');
//     newWrapper.className = 'player-select-wrapper';
//     newWrapper.innerHTML = `
//                     <select class="player-select" name="ranking[${rank}][]">
//                         <option value="">انتخاب بازیکن...</option>
//                         ${playerOptions.replace('<option value="0">انتخاب بازیکن...</option>', '')}
//                     </select>
// <!--                    <div class="btn-group">-->
// <!--                        <button type="button" class="player-action-btn remove-player-btn" title="حذف بازیکن">−</button>-->
// <!--                        <button type="button" class="player-action-btn add-player-btn" title="افزودن بازیکن جدید">+</button>-->
// <!--                    </div>-->
//                 `;
//     playersContainer.appendChild(newWrapper);
//
//     // فعال‌سازی Select2 روی select جدید
//     const newSelect = newWrapper.querySelector('.player-select');
//     initSelect2(newSelect);
//
//     // انتقال دکمه + به آیتم جدید (حذف از آیتم قبلی)
//     const prevWrapper = wrapper;
//     const prevBtnGroup = prevWrapper.querySelector('.btn-group');
//     const prevAddBtn = prevBtnGroup.querySelector('.add-player-btn');
//     if (prevAddBtn) {
//     prevAddBtn.remove();
// }
//
// } else if (btn.classList.contains('remove-player-btn')) {
//     // بررسی: اگه فقط یکی مونده، حذف نکن
//     const allWrappers = playersContainer.querySelectorAll('.player-select-wrapper');
//     if (allWrappers.length <= 1) {
//     return;
// }
//
//     wrapper.remove();
//
//     // اگه آخرین آیتم حذف شد، به آیتم جدید آخر دکمه + اضافه کن
//     const remainingWrappers = playersContainer.querySelectorAll('.player-select-wrapper');
//     const lastWrapper = remainingWrappers[remainingWrappers.length - 1];
//     const lastBtnGroup = lastWrapper.querySelector('.btn-group');
//     const lastHasAdd = lastBtnGroup.querySelector('.add-player-btn');
//
//     if (!lastHasAdd) {
//     const addBtn = document.createElement('button');
//     addBtn.type = 'button';
//     addBtn.className = 'player-action-btn add-player-btn';
//     addBtn.title = 'افزودن بازیکن جدید';
//     addBtn.textContent = '+';
//     lastBtnGroup.appendChild(addBtn);
// }
// }
// });
//
//     document.addEventListener('DOMContentLoaded', function() {
//         // انتخاب تمام دکمه‌های افزودن رنکینگ در صفحه
//         const addButtons = document.querySelectorAll('.add-ranking-btn');
//
//         addButtons.forEach(function(btn) {
//             btn.addEventListener('click', function() {
//                 // 1. پیدا کردن کانتینر مربوط به این دکمه خاص
//                 // از دیتا اتریبیوت دکمه برای ساختن ID کانتینر استفاده می‌کنیم
//                 const rankingClass = this.dataset.btn;
//                 console.log(rankingClass)
//                 const containerId = 'rankings-container-' + rankingClass;
//                 const container = document.getElementById(containerId);
//
//                 if (!container) return; // اگر کانتینر پیدا نشد، کاری نکن
//
//                 // 2. پیدا کردن آخرین رنکینگ موجود برای تعیین شماره بعدی
//                 const existingRows = container.querySelectorAll('.ranking-row');
//                 let nextRankNumber = 1;
//
//                 if (existingRows.length > 0) {
//                     const lastRank = existingRows[existingRows.length - 1].dataset.rank;
//                     nextRankNumber = parseInt(lastRank, 10) + 1;
//                 }
//
//                 // 3. ساخت HTML ردیف جدید
//                 const newRow = document.createElement('div');
//                 newRow.className = 'ranking-row';
//                 newRow.dataset.rank = nextRankNumber;
//
//                 newRow.innerHTML = `
//                 <div class="rank-label">رنکینگ ${nextRankNumber}</div>
//                 <div class="players-container">
//                     <div class="player-select-wrapper">
//                         <select class="player-select" name="${rankingClass}[${nextRankNumber}][]">
//                             <option value="">انتخاب بازیکن...</option>
//                         </select>
//                     </div>
//                 </div>
//             `;
//
//                 // 4. اضافه کردن ردیف جدید به کانتینر
//                 container.appendChild(newRow);
//
//                 // 5. پر کردن گزینه‌های سلکت باکس
//                 // کپی کردن گزینه‌ها از اولین سلکت موجود در همین کانتینر
//                 const firstSelect = container.querySelector('.ranking-row:first-child .player-select');
//                 if (firstSelect) {
//                     const newSelect = newRow.querySelector('.player-select');
//
//                     // کپی کردن تمام گزینه‌ها
//                     Array.from(firstSelect.options).forEach(option => {
//                         const newOption = document.createElement('option');
//                         newOption.value = option.value;
//                         newOption.textContent = option.textContent;
//                         newSelect.appendChild(newOption);
//                     });
//
//                     // اگر از Select2 استفاده می‌کنید، آن را فعال کنید
//                     if (typeof initSelect2 === 'function') {
//                         initSelect2(newSelect);
//                     }
//                 }
//             });
//         });
//     });
//
//
//
// // document.querySelector('.add-ranking-btn').addEventListener('click', function() {
// //     rankCounter++;
// //     const newRow = document.createElement('div');
// //     newRow.className = 'ranking-row';
// //     newRow.dataset.rank = rankCounter;
// //     newRow.innerHTML = `
// //                 <div class="rank-label">رنکینگ ${rankCounter}</div>
// //                 <div class="players-container">
// //                     <div class="player-select-wrapper">
// //                         <select class="player-select" name="ranking[${rankCounter}][]">
// //                             <option value="">انتخاب بازیکن...</option>
// //                             ${playerOptions.replace('<option value="0">انتخاب بازیکن...</option>', '')}
// //                         </select>
// // <!--                        <div class="btn-group">-->
// // <!--                            <button type="button" class="player-action-btn remove-player-btn" title="حذف بازیکن">−</button>-->
// // <!--                            <button type="button" class="player-action-btn add-player-btn" title="افزودن بازیکن جدید">+</button>-->
// // <!--                        </div>-->
// //                     </div>
// //                 </div>
// //             `;
// //     container.appendChild(newRow);
// //
// //     // فعال‌سازی Select2 روی select جدید
// //     const newSelect = newRow.querySelector('.player-select');
// //     initSelect2(newSelect);
// // });
// });
//
