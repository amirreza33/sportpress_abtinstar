const modal = document.getElementById('modal');
const overlay = document.getElementById('overlay');
let activePlayerCard = null; // اینجا ذخیره می‌کنیم که کدام کارت باید جایگزین شود

$('.btn-close').click(closeModal);
// $('.change-player').click(openModal);
// 3. بستن با کلیک روی Overlay
overlay.addEventListener('click', function(event) {
    if (event.target === overlay) {
        closeModal();
    }
});


function closeModal() {

    document.body.style.overflow = '';

    modal.style.transition = 'opacity 0.3s ease';
    overlay.style.transition = 'opacity 0.3s ease';

    modal.style.opacity = '0';
    overlay.style.opacity = '0';

    setTimeout(() => {
        modal.classList.add('hidden');
        overlay.classList.add('hidden');
        modal.style.opacity = '1';
        overlay.style.opacity = '1';
    }, 300);
}

function openModal() {

    document.body.style.overflow = 'hidden';

    modal.style.transition = 'opacity 0.3s ease';
    overlay.style.transition = 'opacity 0.3s ease';

    modal.classList.remove('hidden');
    overlay.classList.remove('hidden');

    modal.style.opacity = '0';
    overlay.style.opacity = '0';

    requestAnimationFrame(() => {
        modal.style.opacity = '1';
        overlay.style.opacity = '1';
    });

    loadPlayers();
}

$('#compare-players').on('click', '.change-player-container', function(e) {
    e.stopPropagation(); // جلوگیری از اجرای کلیک روی کارت اصلی
    // پیدا کردن والد اصلی که data-id دارد
    activePlayerCard = $(this).closest('.change-player-container-parent').data('id');
    console.log("حالت انتخاب فعال شد. حالا یک بازیکن جدید را انتخاب کنید.",activePlayerCard);
    openModal();
});




