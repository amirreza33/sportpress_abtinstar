$(document).ready(function() {
    let matchStartTimestamp = live_config.start_date;
    let secondsLeft = 0;
    let countdownInterval = null;
    let el = $('#countdownDisplay');

    function formatClock(seconds) {
        const h = String(Math.floor(seconds / 3600)).padStart(2, '0');
        const m = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
        const s = String(seconds % 60).padStart(2, '0');
        return `${h}:${m}:${s}`;
    }

    function switchToLiveState() {
        const liveBadge = $('#liveBadge');
        const emptyState = $('#emptyState');
        const iframe = $('#liveIframe');

        if (liveBadge.length) liveBadge.css('display', 'flex');
        if (emptyState.length) emptyState.css('display', 'none');
        if (iframe.length) iframe.css('display', 'block');
    }

    function tickCountdown() {
        if (secondsLeft <= 0) {
            el.text('۰۰:۰۰:۰۰');
            clearInterval(countdownInterval);
            switchToLiveState();
            return;
        }

        el.text(formatClock(secondsLeft));
        secondsLeft--;
    }

    function startCountdown(newTimestamp) {
        // اگه تایمر قبلی در حال اجرا بود، متوقفش کن
        if (countdownInterval) {
            clearInterval(countdownInterval);
        }

        matchStartTimestamp = newTimestamp;
        const nowTimestamp = Math.floor(Date.now() / 1000);
        secondsLeft = Math.max(0, matchStartTimestamp - nowTimestamp);

        // نمایش countdown رو دوباره فعال کن (چون ممکنه قبلاً مخفی شده باشه)
        $('#emptyState').css('display', 'flex');
        $('#liveBadge').css('display', 'none');
        $('#liveIframe').css('display', 'none');

        if (secondsLeft <= 0) {
            switchToLiveState();
            return;
        }

        tickCountdown();
        countdownInterval = setInterval(tickCountdown, 1000);
    }

    // این تابع رو گلوبال می‌کنیم تا از فایل‌های دیگه (مثل gallery_live.js) صداش بزنیم
    window.startLiveCountdown = startCountdown;

    // اجرای اولیه با تایمر پیش‌فرض صفحه
    startCountdown(matchStartTimestamp);
});