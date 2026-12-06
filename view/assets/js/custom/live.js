(function () {
    'use strict';

    var config = window.live_config || {};
    var countdown = document.getElementById('countdownDisplay');
    var emptyState = document.getElementById('emptyState');
    var liveBadge = document.getElementById('liveBadge');
    var iframe = document.getElementById('liveIframe');
    var startButton = document.getElementById('startLiveButton');
    var timer = null;

    function formatClock(seconds) {
        var hours = String(Math.floor(seconds / 3600)).padStart(2, '0');
        var minutes = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
        var secs = String(seconds % 60).padStart(2, '0');
        return hours + ':' + minutes + ':' + secs;
    }

    function showLiveButton() {
        if (startButton) startButton.style.display = 'inline-flex';
    }

    function showLive() {
        if (liveBadge) liveBadge.style.display = 'flex';
        if (emptyState) emptyState.style.display = 'none';
        if (iframe) iframe.style.display = 'block';
    }

    function beginPlayback() {
        showLive();
        if (startButton) startButton.style.display = 'none';
    }

    function tick() {
        var target = Number(config.start_date || 0);
        var now = Math.floor(Date.now() / 1000);
        var secondsLeft = Math.max(0, target - now);

        if (!secondsLeft) {
            if (timer) window.clearInterval(timer);
            showLiveButton();
            return;
        }

        if (countdown) countdown.textContent = formatClock(secondsLeft);
    }

    if (startButton) startButton.addEventListener('click', beginPlayback);
    if (!countdown || !emptyState) return;

    // نمایش دکمه به تاریخ/ساعت وابسته نیست؛ بازی‌های این صفحه از قبل
    // فقط در صورت داشتن iframe و نداشتن وضعیت پایان‌یافته وارد فهرست شده‌اند.
    showLiveButton();
    tick();
    timer = window.setInterval(tick, 1000);
    window.startLiveCountdown = tick;
})();
