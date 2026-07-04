
    const matchStartTimestamp = live_config.start_date;
    const nowTimestamp = Math.floor(Date.now() / 1000);
    let secondsLeft = Math.max(0, matchStartTimestamp - nowTimestamp);

    function formatClock(seconds) {
    const h = String(Math.floor(seconds / 3600)).padStart(2, '0');
    const m = String(Math.floor((seconds % 3600) / 60)).padStart(2, '0');
    const s = String(seconds % 60).padStart(2, '0');
    return `${h}:${m}:${s}`;
}

    function switchToLiveState() {
    const liveBadge  = document.getElementById('liveBadge');
    const emptyState = document.getElementById('emptyState');
    const iframe     = document.getElementById('liveIframe');

    if (liveBadge)  liveBadge.style.display  = 'flex';
    if (emptyState) {
    emptyState.style.display  = 'none';
}
    if (iframe) iframe.style.display = 'block';
}

    function tickCountdown() {
    const el = document.getElementById('countdownDisplay');
    if (secondsLeft <= 0) {
    el.textContent = '۰۰:۰۰:۰۰';
    clearInterval(countdownInterval);
    switchToLiveState();
    return;
}

    el.textContent = formatClock(secondsLeft);
    secondsLeft--;
}

    const countdownInterval = setInterval(tickCountdown, 1000);
    tickCountdown();

    // اگه از همون ابتدا زمان گذشته باشه (مثلاً کاربر صفحه رو دیر باز کرده)
    if (secondsLeft <= 0) {
    switchToLiveState();
}
