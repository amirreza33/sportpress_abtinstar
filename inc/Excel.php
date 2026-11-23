<?php

namespace App\inc;
require_once __DIR__ . '/../vendor/autoload.php';

use App\model\user;
use AsInc\form_validate;
use AsInc\Helper;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Excel
{
    /**
     * خواندن اکسل بازیکنان از تمام شیت‌ها.
     * - ستون A = نام، ستون B = نام‌خانوادگی (fallback).
     * - سایر ستون‌ها اختیاری: اگر هدر معتبر داشتند، خوانده می‌شوند.
     * - اگر ستون «شماره تلفن» نبود، فیلد موبایل برای آن ردیف خالی برمی‌گردد.
     */
    public function import($file)
    {
        $validate = new form_validate();
        $spreadsheet = IOFactory::load($file['tmp_name']);
        $sheets = $spreadsheet->getAllSheets();

        $players   = [];
        $errorsAll = [];

        foreach ($sheets as $sheet) {
            $result = $this->import_sheet($sheet, $validate);
            $players   = array_merge($players, $result['users']);
            $errorsAll = array_merge($errorsAll, $result['errors']);
        }

        return [
            'users'  => $players,
            'errors' => $errorsAll,
        ];
    }

    /**
     * پردازش یک شیت
     */
    protected function import_sheet($sheet, $validate)
    {
        $sheetTitle = $sheet->getTitle();
        $errorsAll  = [];
        $players    = [];
        $headerMap  = [];

        foreach ($sheet->getRowIterator() as $i => $row) {
            $cells = [];
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);
            foreach ($cellIterator as $cell) {
                $cells[] = trim($cell->getValue() ?? '');
            }

            // ردیف هدر
            if ($i == 1) {
                foreach ($cells as $idx => $colName) {
                    $colName = trim($colName);
                    if ($colName !== '') {
                        $headerMap[mb_strtolower($colName)] = $idx;
                    }
                }
                continue;
            }

            if (empty(array_filter($cells))) continue;

            // شناسایی ایندکس ستون‌ها (fallback = A/B)
            $nameIndex     = $headerMap['نام']           ?? 0;
            $lastNameIndex = $headerMap['نام خانوادگی']  ?? 1;
            $mobileIndex   = $headerMap['شماره تلفن']    ?? null;
            $melicodeIndex = $headerMap['کد ملی']        ?? null;
            $countryIndex  = $headerMap['کشور']          ?? null;
            $provinceIndex = $headerMap['استان']         ?? null;
            $cityIndex     = $headerMap['شهر']           ?? null;
            $emailIndex    = $headerMap['ایمیل']         ?? null;

            $name     = trim($cells[$nameIndex]     ?? '');
            $lastName = trim($cells[$lastNameIndex] ?? '');
            $mobile   = $mobileIndex   !== null ? trim($cells[$mobileIndex]   ?? '') : '';
            $melicode = $melicodeIndex !== null ? trim($cells[$melicodeIndex] ?? '') : '';
            $country  = $countryIndex  !== null ? trim($cells[$countryIndex]  ?? '') : '';
            $province = $provinceIndex !== null ? trim($cells[$provinceIndex] ?? '') : '';
            $city     = $cityIndex     !== null ? trim($cells[$cityIndex]     ?? '') : '';
            $email    = $emailIndex    !== null ? trim($cells[$emailIndex]    ?? '') : '';

            $errors = [];
            $prefix = "({$sheetTitle}) ردیف {$i}: ";

            if ($validate->is_empty($name)) {
                $errors[] = $prefix . 'نام نمی‌تواند خالی باشد.';
            }
            if ($validate->is_empty($lastName)) {
                $errors[] = $prefix . 'نام خانوادگی خالی است.';
            }

            // موبایل فقط اگر ستون موجود باشد
            if ($mobileIndex !== null) {
                if ($validate->is_empty($mobile)) {
                    $errors[] = $prefix . 'شماره تلفن خالی است.';
                } else {
                    $mobile = Helper::normalize_phone($mobile);
                    if (!$validate->is_mobile($mobile)) {
                        $errors[] = $prefix . "شماره موبایل معتبر نیست. ({$mobile})";
                    }
                }
            }

            // کد ملی اختیاری
            if (!empty($melicode) && !$validate->is_national_code($melicode)) {
                $errors[] = $prefix . "کد ملی معتبر نیست ({$melicode})";
            }


            // ایمیل: اگر در اکسل داده شده بود اعتبارسنجی کن، وگرنه خالی بگذار (کنترلر از نام می‌سازد)
            if (!empty($email) && !$validate->is_email($email)) {
                $errors[] = $prefix . "ایمیل معتبر نیست. ({$email})";
            }

            if (empty($errors)) {
                $players[] = [
                    'name'      => $name,
                    'last_name' => $lastName,
                    'mobile'    => $mobile,
                    'melicode'  => $melicode,
                    'country'   => $country,
                    'province'  => $province,
                    'city'      => $city,
                    'email'     => $email,
                    'sheet'     => $sheetTitle,
                    'row'       => $i,
                ];
            } else {
                $errorsAll = array_merge($errorsAll, $errors);
            }
        }

        return ['users' => $players, 'errors' => $errorsAll];
    }

    // ─────────────────────────────────────────────────────────────
    // متد import_player و متدهای کمکی آن دست‌نخورده باقی بمانند
    // ─────────────────────────────────────────────────────────────

    public function import_player($file, $match_id) { /* … بدون تغییر … */ }
    public function check_positions_sequence($count, $positions) { /* … */ }
    public function get_first_names($firstName) { /* … */ }
    public function get_last_names($lastName, $userIds) { /* … */ }
    public function merge_user_names($resultsLastName, $results) { /* … */ }
    public function get_match_post_ids($match_id) { /* … */ }
    public function get_users_in_posts($idsList, $userIdsList) { /* … */ }
}