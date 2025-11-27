<?php

namespace App\inc;
require_once __DIR__ . '/../vendor/autoload.php';

use AsInc\form_validate;
use PhpOffice\PhpSpreadsheet\IOFactory;



class Excel
{
    public function import($file)
    {
        $validate = new form_validate();
        $file = $file['tmp_name'];
        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();

        $errorsAll = [];
        $players = [];

// --- 1) بررسی ستون‌های موردنیاز ---
        $required_columns = ['نام', 'نام خانوادگی','کد ملی','شماره تلفن','کشور','استان','شهر']; // بر اساس اکسل شما

        $firstRow = [];
        foreach ($sheet->getRowIterator() as $i => $row) {
            $errors = [];
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);

            // تبدیل ردیف اکسل به آرایه
            $cells = [];
            foreach ($cellIterator as $cell) {
                $cells[] = trim($cell->getValue() ?? '') ;
            }

            // ردیف اول = هدر
            if ($i == 1) {
                $firstRow = array_map('mb_strtolower', $cells);

                // اعتبارسنجی هدر
                foreach ($required_columns as $col) {
                    if (!in_array($col, $firstRow)) {
                        $errors[] = "ستون «$col» در فایل اکسل وجود ندارد.";
                    }
                }
                continue;
            }

            // --- 2) پردازش ردیف‌ها ---
            if (empty(array_filter($cells))) {
                continue; // رد شدن از ردیف خالی
            }

            // نگاشت ستون → مقدار
//            $player = array_combine($firstRow, $cells);

//            نام
            if ($validate->is_empty($cells[0])) {
                $errors[] = "ردیف $i : نام نمی‌تواند خالی باشد.";
            }

//            نام خانوادگی
            if ($validate->is_empty($cells[1])) {
                $errors[] = "ردیف $i : نام خانوادگی خالی است.";
            }

//            کد ملی
            if ($validate->is_empty($cells[2])) {
                $errors[] = "ردیف $i : کد ملی خالی است.";
            }
            elseif (!$validate->is_national_code($cells[2]))
            {
                $errors[] = "ردیف $i: کد ملی معتبر نیست ({$cells[2]})";
            }

// شماره تلفن
            if ($validate->is_empty($cells[3]))
            {
                $errors[] = "ردیف $i :شماره تلفن خالی است.";
            }else {
                $mobile = $cells[3];
                if ($mobile[0] !== '0') $mobile = '0' . $mobile;
                $cells[3] = $mobile;
                if (!$validate->is_mobile($cells[3])) {
                    $errors[] = "ردیف $i : شماره موبایل معتبر نیست. ({$cells[3]})";
                }
            }

            if ($validate->is_empty($cells[4])) {
                $errors[] = "ردیف $i : کشور خالی است.";
            }
            //باید جز کشور های مورد نظر باشد
            if ($validate->is_empty($cells[5])) {
                $errors[] = "ردیف $i : استان خالی است.";
            }
            //باید جز استان های مورد نظر باشد

            if ($validate->is_empty($cells[6])) {
                $errors[] = "ردیف $i : شهر خالی است.";
            }
            //باید جز شهر های مورد نظر باشد

            if ($validate->is_empty($cells[7])) {
                $errors[] = "ردیف $i : ایمیل خالی است.";
            }else if (!$validate->is_email($cells[7]))
            {
                $errors[] = "ردیف $i : ایمیل معتبر نیست. ({$cells[7]})";
            }

            if (empty($errors)) $players[] = $cells;
            else $errorsAll = array_merge($errorsAll, $errors);
        }

        return [
            'users'  => $players,
            'errors' => $errorsAll
        ];

    }
}