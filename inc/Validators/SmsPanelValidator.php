<?php

namespace App\inc\Validators;
class SmsPanelValidator
{
    public static function validate(array $data): array
    {
        $errors = [];

        if (!self::validatePanel($data['smsPanel'] ?? '')) {
            $errors['smsPanel'] = "پنل پیامک انتخاب شده معتبر نیست.";
        }

        if (!self::validateUsername($data['userName'] ?? '')) {
            $errors['userName'] = "نام کاربری معتبر نیست. فقط حروف، اعداد، - و _ مجاز است.";
        }

        if (!self::validatePassword($data['password'] ?? '')) {
            $errors['password'] = "رمز عبور نمی‌تواند خالی باشد.";
        }

        // ولیدیشن همه گزینه‌های opt
        if (isset($data['opt']) && is_array($data['opt'])) {
            foreach ($data['opt'] as $key => $value) {
                $status = (int) $value['status']; // تبدیل به عدد صحیح
                if (!in_array($status, [0, 1], true)) {
                    $errors[$key] = "گزینه {$key} معتبر نیست. فقط 0 یا 1 مجاز است.";
                }
                // بررسی اینکه عدد باشد و مثبت و بزرگتر از صفر
                if ($value['template'] != '')
                {
                    if (!is_numeric($value['template']) || intval($value['template']) <= 0) {
                        $errors[$key] = "گزینه {$key} معتبر نیست. باید یک عدد صحیح مثبت بزرگتر از صفر باشد.";
                    }
                }
            }
        }

        return $errors; // اگر خالی بود یعنی همه درست است
    }

    private static function validatePanel(string $panel): bool
    {
        $allowed = ['meli_payamak'];
        return in_array($panel, $allowed);
    }

    private static function validateUsername(string $username): bool
    {
        return !empty($username) && preg_match('/^[a-zA-Z0-9\-_]+$/', $username);
    }

    private static function validatePassword(string $password): bool
    {
        return !empty($password);
    }
}