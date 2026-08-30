<?php

namespace App\inc;

class JalaliDatepicker
{
    public static function mergeDateTimestampAndTime(int $ts, string $time)
    {
// تبدیل timestamp به تاریخ Y-m-d
        $date = date('Y-m-d', $ts);
// ترکیب تاریخ و زمان
        $dateTimeString = $date . ' ' . $time;

// ساخت DateTime
        $dateTime = new \DateTime($dateTimeString);

// گرفتن timestamp جدید
        $newTimestamp = $dateTime->getTimestamp();

        return $newTimestamp;
    }

    public static function jalaliToTimestamp(string $jalali_date, string $time_string): int|false
    {
        // ۱. جدا کردن اجزای تاریخ شمسی و زمان
        $date_parts = explode('/', $jalali_date);
        $time_parts = explode(':', $time_string);


        if (count($date_parts) !== 3 || count($time_parts) !== 3) {
            return false;
        }

        $j_year = (int)$date_parts[0];
        $j_month = (int)$date_parts[1];
        $j_day = (int)$date_parts[2];

        $hour = (int)$time_parts[0];
        $minute = (int)$time_parts[1];
        $second = (int)$time_parts[2];

        // ۲. استفاده از تابع jmktime برای تبدیل مستقیم تاریخ و زمان شمسی به تایم استمپ
        // jmktime(ساعت, دقیقه, ثانیه, ماه شمسی, روز شمسی, سال شمسی, منطقه زمانی)
        // این تابع مخصوص کتابخانه های jdf/jDateTime است و منطقه زمانی را در نظر می‌گیرد.

        // برای اطمینان از اعمال منطقه زمانی ایران (Asia/Tehran)، می‌توان آن را در پارامتر آخر تابع jmktime ارسال کرد.
        // در بسیاری از پیاده‌سازی‌های jdf، اگر منطقه زمانی در تنظیمات PHP تنظیم شده باشد، jmktime به درستی عمل می‌کند.

        $timestamp = jmktime($hour, $minute, $second, $j_month, $j_day, $j_year, 'Asia/Tehran');

        // jmktime در صورت شکست false برمی‌گرداند.
        return $timestamp;
    }

    public static function fa_to_en($string) {
        $persian = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
        $english = ['0','1','2','3','4','5','6','7','8','9'];
        return str_replace($persian, $english, $string);
    }

    public static function timestampToJalaliFormatted(int $timestamp): array
    {
        $result = [];
        // تنظیم منطقه زمانی ایران
        date_default_timezone_set('Asia/Tehran');

        // گرفتن اجزای تاریخ شمسی
        $weekday = jdate('l', $timestamp);   // سه‌شنبه
        $day     = jdate('j', $timestamp);   // 19
        $month   = jdate('F', $timestamp);   // آذر
        $time    = jdate('H:i', $timestamp); // 14:30

        $result['date'] = $weekday . ' ' . $day . ' ' . $month;
        $result['time'] = $time;

        return $result;
    }

    public static function timeAgo(int|string|\DateTimeInterface $input): string
    {
        try {
            $now = new \DateTime();
            $date = ($input instanceof \DateTimeInterface) ? $input : new \DateTime($input);

            // اگر تاریخ در آینده باشد (احتمال خطا در دیتابیس یا تنظیمات سرور)
            if ($date > $now) {
                return 'به زودی';
            }

            $diff = $now->diff($date);

            // اولویت‌بندی از بزرگترین واحد به کوچکترین یا برعکس
            // اما برای نمایش "زمان قبل"، بهتر است از بزرگترین واحد شروع کنیم تا کاربر گیج نشود

            if ($diff->y > 0) {
                return $diff->y . ' سال پیش';
            }
            if ($diff->m > 0) {
                return $diff->m . ' ماه پیش';
            }
            if ($diff->d > 0) {
                return $diff->d . ' روز پیش';
            }
            if ($diff->h > 0) {
                return $diff->h . ' ساعت پیش';
            }
            if ($diff->i > 0) {
                return $diff->i . ' دقیقه پیش';
            }

            return 'همین الان';

        } catch (\Exception $e) {
            // در صورت بروز هرگونه خطا در تبدیل تاریخ، یک مقدار ایمن برگردان
            return 'نامشخص';
        }
    }





}