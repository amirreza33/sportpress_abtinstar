let shotClockElement = document.getElementById('shot_clock_display');
// --- متغیرهای سراسری تایمر ---
let timeLeft = 60;
let timerInterval;
config.remaining = parseInt(config.remaining);
if (config.remaining)
{
    startShotClock(config.remaining);
}


// ۱. تابع اصلی شروع/ریست تایمر
function startShotClock(remaining = 0,is_panel = false) {
    // پاک کردن اینتروال قبلی برای جلوگیری از تداخل (بسیار مهم)
    if (timerInterval) clearInterval(timerInterval);

    timeLeft = remaining;
    if (!remaining) timeLeft = 60;
    updateUI(timeLeft);

    timerInterval = setInterval(() => {
        timeLeft--;
        updateUI(timeLeft);

        if (timeLeft <= 0) {
            clearInterval(timerInterval);
            // ۳. تابع خطا
            // function triggerViolation() {
            if (is_panel){
                Swal.fire({
                    title: 'خطا!',
                    text: 'زمان ضربه به پایان رسید (Shot Clock Violation)',
                    icon: 'warning',
                    timer: 3000 // خودکار بسته شود
                });
            }
        }
    }, 1000);
}

// ۲. آپدیت کردن ظاهر تایمر در صفحه
function updateUI(time) {
    if (shotClockElement) {
        shotClockElement.textContent = time;
        // افکت بصری: اگر زمان کم بود (مثلاً زیر ۱۰ ثانیه) رنگ قرمز شود
        if (time <= 10) {
            shotClockElement.classList.add('text-red-500');
        } else {
            shotClockElement.classList.remove('text-red-500');
        }
    }
}