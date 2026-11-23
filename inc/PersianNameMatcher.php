<?php

namespace App\inc;

class PersianNameMatcher
{
    /** نرمال‌سازی نام فارسی: ی/ک عربی، اعراب، نیم‌فاصله، فاصله‌های اضافی */
    public static function normalize(string $name): string
    {
        $name = trim($name);

        $name = str_replace(
            ['ي','ك','ة','ۀ','أ','إ','آ','ؤ','ئ','ى'],
            ['ی','ک','ه','ه','ا','ا','ا','و','ی','ی'],
            $name
        );

        // حذف اعراب
        $name = preg_replace('/[\x{064B}-\x{065F}\x{0670}\x{06D6}-\x{06ED}]/u', '', $name);

        // حذف نیم‌فاصله
        $name = str_replace("\u{200C}", '', $name);

        // حذف کاراکترهای غیرحرفی (نگه‌داشتن حروف و فاصله)
        $name = preg_replace('/[^\p{L}\s]/u', ' ', $name);

        // چند فاصله → یک فاصله
        $name = preg_replace('/\s+/u', ' ', $name);

        return mb_strtolower(trim($name), 'UTF-8');
    }

    /**
     * تبدیل نام فارسی به فینگلیش ساده برای ساخت ایمیل.
     * نمونه: «سارا مولودی» → «sara.molodi»
     */
    public static function to_finglish(string $name): string
    {
        $name = trim($name);
        if ($name === '') return '';

        $chars = preg_split('//u', $name, -1, PREG_SPLIT_NO_EMPTY);
        $len   = count($chars);
        $out   = '';
        $prevWasSpace = false;

        for ($i = 0; $i < $len; $i++) {
            $ch       = $chars[$i];
            $isLast   = ($i === $len - 1);
            $isWordStart = $prevWasSpace || $i === 0;

            if (preg_match('/\s/u', $ch)) {
                $out .= '.';
                $prevWasSpace = true;
                continue;
            }
            $prevWasSpace = false;

            switch ($ch) {
                case 'آ': case 'ا':                 $out .= 'a';  break;
                case 'ب':                            $out .= 'b';  break;
                case 'پ':                            $out .= 'p';  break;
                case 'ت': case 'ط':                 $out .= 't';  break;
                case 'ث': case 'س': case 'ص':       $out .= 's';  break;
                case 'ج':                            $out .= 'j';  break;
                case 'چ':                            $out .= 'ch'; break;
                case 'ح': case 'ه': case 'ة':       $out .= 'h';  break;
                case 'خ':                            $out .= 'kh'; break;
                case 'د':                            $out .= 'd';  break;
                case 'ذ': case 'ز': case 'ض': case 'ظ': $out .= 'z'; break;
                case 'ر':                            $out .= 'r';  break;
                case 'ژ':                            $out .= 'zh'; break;
                case 'ش':                            $out .= 'sh'; break;
                case 'ع': if ($isWordStart) $out .= 'a';          break;
                case 'غ':                            $out .= 'gh'; break;
                case 'ف':                            $out .= 'f';  break;
                case 'ق':                            $out .= 'gh'; break;
                case 'ک': case 'ك':                 $out .= 'k';  break;
                case 'گ':                            $out .= 'g';  break;
                case 'ل':                            $out .= 'l';  break;
                case 'م':                            $out .= 'm';  break;
                case 'ن':                            $out .= 'n';  break;
                case 'و':
                    $out .= $isWordStart ? 'v' : 'o';
                    break;
                case 'ی': case 'ي': case 'ئ':
                $out .= $isLast ? 'i' : 'y';
                break;
                case 'ؤ':                            $out .= 'o';  break;
                default:
                    if (preg_match('/[a-zA-Z0-9]/', $ch)) {
                        $out .= strtolower($ch);
                    }
            }
        }

        $out = preg_replace('/\.+/', '.', $out);
        return trim($out, '.');
    }

    /**
     * ساخت ایمیل یونیک فینگلیش با دامنه abt.com.
     * اگر تکراری بود، عدد به ابتدای دامنه اضافه می‌شود.
     */
    public static function generate_unique_email(
        string $first_name,
        string $last_name,
        string $domain = 'abt.com'
    ): string {
        $base = self::to_finglish(trim($first_name . ' ' . $last_name));

        if ($base === '') {
            $base = 'player' . wp_generate_password(6, false, false);
        }

        $email   = $base . '@' . $domain;
        $counter = 1;

        while (email_exists($email)) {
            $email = $base . $counter . '@' . $domain;
            $counter++;
            if ($counter > 10000) {
                $email = $base . '_' . wp_generate_password(6, false, false) . '@' . $domain;
                break;
            }
        }

        return $email;
    }

    /** درصد شباهت روی دو نام خام (0-100) */
    public static function similarity(string $a, string $b): float
    {
        return self::similarity_normalized(self::normalize($a), self::normalize($b));
    }

    /** درصد شباهت روی دو نام از پیش نرمال‌شده (سریع‌تر) */
    public static function similarity_normalized(string $a, string $b): float
    {
        if ($a === '' || $b === '') return 0.0;
        if ($a === $b) return 100.0;

        similar_text($a, $b, $percent);
        return (float) $percent;
    }

    /**
     * نرمال‌سازی دسته‌ای لیست [id => 'first last'] برای مقایسه سریع
     */
    public static function prenormalize(array $names): array
    {
        $result = [];
        foreach ($names as $id => $name) {
            $result[$id] = [
                'raw'        => $name,
                'normalized' => self::normalize($name),
            ];
        }
        return $result;
    }

    /**
     * آیا نام ورودی با یکی از نام‌های موجود ≥$threshold٪ شبیه است؟
     * بهینه‌سازی: فقط با نام‌هایی مقایسه می‌شود که حرف اولشان یکی است.
     *
     * @param string $fullName
     * @param array  $prenormalized خروجی prenormalize()
     * @param float  $threshold
     * @return array{dup: bool, matched_id: ?int|string, matched_name: ?string, percent: float}
     */
    public static function findDuplicate(string $fullName, array $prenormalized, float $threshold = 90.0): array
    {
        $target       = self::normalize($fullName);
        $firstChar    = mb_substr($target, 0, 1);

        $best       = 0.0;
        $bestId     = null;
        $bestName   = null;

        foreach ($prenormalized as $id => $entry) {
            if (mb_substr($entry['normalized'], 0, 1) !== $firstChar) {
                continue;
            }
            $p = self::similarity_normalized($target, $entry['normalized']);
            if ($p > $best) {
                $best     = $p;
                $bestId   = $id;
                $bestName = $entry['raw'];
            }
            if ($best >= 100.0) break;
        }

        return [
            'dup'          => $best >= $threshold,
            'matched_id'   => $bestId,
            'matched_name' => $bestName,
            'percent'      => $best,
        ];
    }
}