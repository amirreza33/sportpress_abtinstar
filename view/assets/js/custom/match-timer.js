function initGameTimer(elementId, startTimestamp, endTimestamp) {
    const el = document.getElementById(elementId);
    let intervalId = null;

    function formatTime(seconds) {
        const h = String(Math.floor(seconds / 3600)).padStart(2, '0');
        const m = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
        const s = String(Math.floor(seconds % 60)).padStart(2, '0');
        return `${h}:${m}:${s}`;
    }

    function tick() {
        const now = Math.floor(Date.now() / 1000); // ثانیه (Unix timestamp)

        if (now < startTimestamp) {
            // هنوز بازی شروع نشده
            el.textContent = '00:00:00';
            return;
        }

        if (now >= endTimestamp) {
            // بازی تموم شده، متوقف کن
            el.textContent = formatTime(endTimestamp - startTimestamp);
            clearInterval(intervalId);
            return;
        }

        // در حال اجرا: نمایش زمان سپری‌شده از شروع بازی
        const elapsed = now - startTimestamp;
        el.textContent = formatTime(elapsed);
    }

    tick(); // اجرای فوری اول کار (بدون تاخیر ۱ ثانیه‌ای)
    intervalId = setInterval(tick, 1000);
}