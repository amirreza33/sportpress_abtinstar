<?php

namespace App\inc;

class NumberFormatter
{
    public function formatNumber($num) {
        // اگه اعشار داره، جدا میکنیم
        $parts = explode('.', (string)$num);

        // سه رقم سه رقم کردن بخش صحیح
        $parts[0] = number_format((int)$parts[0]);

        // برگردوندن عدد فرمت شده
        return isset($parts[1]) ? $parts[0] . '.' . $parts[1] : $parts[0];
    }
    public function formatPrice($num) {
        return $this->formatNumber($num) . ' تومان';
    }
}