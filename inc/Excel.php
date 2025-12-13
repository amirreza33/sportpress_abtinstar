<?php

namespace App\inc;
require_once __DIR__ . '/../vendor/autoload.php';

use App\model\user;
use AsInc\form_validate;
use AsInc\Helper;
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
        $required_columns = ['نام', 'نام خانوادگی','شماره تلفن','کد ملی','کشور','استان','شهر','ایمیل']; // بر اساس اکسل شما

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

                    if(in_array($col, $firstRow)){

                        $index = array_search($col , $firstRow );

                        $cells[$col] = $index ;


                        if(isset($cells["نام"]) )$name_index = $cells["نام"] ;
                        if(isset($cells["نام خانوادگی"]) )$last_name_index = $cells["نام خانوادگی"] ;
                        if(isset($cells["شماره تلفن"]) )$mobile_index = $cells["شماره تلفن"] ;
                        if(isset($cells["کد ملی"]) )$melicode_index = $cells["کد ملی"] ;
                        if(isset($cells["کشور"]) )$country_index = $cells["کشور"] ;
                        if(isset($cells["استان"]) )$province_index = $cells["استان"] ;
                        if(isset($cells["شهر"]) )$city_index = $cells["شهر"] ;
                        if(isset($cells["ایمیل"]) )$email_index = $cells["ایمیل"] ;

                    }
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




            if ($validate->is_empty($cells[$name_index])) {
                $errors[] = "ردیف $i : نام نمی‌تواند خالی باشد.";
            }

//            نام خانوادگی
            if ($validate->is_empty($cells[$last_name_index])) {
                $errors[] = "ردیف $i : نام خانوادگی خالی است.";
            }


// شماره تلفن
            if ($validate->is_empty($cells[$mobile_index]))
            {
                $errors[] = "ردیف $i :شماره تلفن خالی است.";
            }else {
                $cells[$mobile_index] = Helper::normalize_phone($cells[$mobile_index]);
                if (!$validate->is_mobile($cells[$mobile_index])) {
                    $errors[] = "ردیف $i : شماره موبایل معتبر نیست. ({$cells[$mobile_index]})";
                }else if (!$validate->is_phone_unique($cells[$mobile_index]))
                {
                    //چک کردن یونیک بودن شماره تلفن
                    //$errors[] = "ردیف $i : شماره موبایل تکراری است. ({$cells[$mobile_index]})";
                }
            }

//            کد ملی

            if (!$validate->is_empty($cells[$melicode_index]) && !$validate->is_national_code($cells[$melicode_index]))
            {
                $errors[] = "ردیف $i: کد ملی معتبر نیست ({$cells[$melicode_index]})";
            }

//            if ($validate->is_empty($cells[4])) {
//                $errors[] = "ردیف $i : کشور خالی است.";
//            }
            //باید جز کشور های مورد نظر باشد
//            if ($validate->is_empty($cells[5])) {
//                $errors[] = "ردیف $i : استان خالی است.";
//            }
            //باید جز استان های مورد نظر باشد

//            if ($validate->is_empty($cells[6])) {
//                $errors[] = "ردیف $i : شهر خالی است.";
//            }
            //باید جز شهر های مورد نظر باشد

            if ($validate->is_empty($cells[$email_index])) {
                $cells[$email_index] = 'A'.$cells[$mobile_index].'B@gmail.com';
            }else if (!$validate->is_email($cells[$email_index]))
            {
                $errors[] = "ردیف $i : ایمیل معتبر نیست. ({$cells[$email_index]})";
            }

            if (empty($errors)) $players[] = array(
                "name" => $cells[$name_index],
                "last_name" => $cells[$last_name_index],
                "mobile" => $cells[$mobile_index],
                "melicode" => $cells[$melicode_index],
                "country" => $cells[$melicode_index],
                "province" => $cells[$province_index],
                "city" => $cells[$city_index],
                "email" => $cells[$email_index],
            );
            else $errorsAll = array_merge($errorsAll, $errors);
        }

        return [
            'users'  => $players,
            'errors' => $errorsAll
        ];

    }

    public function import_player($file,$match_id)
    {
        $positions = [];
        $validate = new form_validate();
        $file = $file['tmp_name'];
        $spreadsheet = IOFactory::load($file);
        $sheet = $spreadsheet->getActiveSheet();

        $errorsAll = [];
        $players = [];

// --- 1) بررسی ستون‌های موردنیاز ---
        $required_columns = ['نام', 'نام خانوادگی', 'پوزیشن']; // بر اساس اکسل شما

        $firstRow = [];
        foreach ($sheet->getRowIterator() as $i => $row) {
            $errors = [];
            $cellIterator = $row->getCellIterator();
            $cellIterator->setIterateOnlyExistingCells(false);

            // تبدیل ردیف اکسل به آرایه
            $cells = [];
            foreach ($cellIterator as $cell) {
                $cells[] = trim($cell->getValue() ?? '');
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


            $resultsLastName = [];
            $results = [];
//            نام
            if ($validate->is_empty($cells[0])) {
                $errors[] = "ردیف $i : نام نمی‌تواند خالی باشد.";
            }
            elseif ($cells[0] != 'استراحت')
            {
                $results = $this->get_first_names($cells[0]);

                if (empty($results)) {
                    $errors[] = "ردیف $i : نام موجود نیست.";
                } else {
                    $userIds = array_map(function ($item) {
                        return (int)$item->user_id;
                    }, $results);
                }
            }

//            نام خانوادگی
            if ($validate->is_empty($cells[1])) {
                $errors[] = "ردیف $i : نام خانوادگی خالی است.";
            }elseif ($cells[1] != 'استراحت')
            {
                $resultsLastName = $this->get_last_names($cells[1],$userIds);
                if (empty($resultsLastName)) {
                    $errors[] = "ردیف $i : نام خانوادگی موجود نیست.";
                } else {
                    $merged = $this->merge_user_names($resultsLastName,$results);

                    $users = [];
                    foreach ($merged as $key => $item) {
                        if (count($item) == 2) {
                            $users[$key] = $item;
                        }
                    }
                    if (count($users) != 1) $errors[] = "ردیف $i :نام و نام خانوادگی موجود نیست.";
                    else {
                        $idsList = $this->get_match_post_ids($match_id);


                        $userIds = array_keys($users);

// آرایه user_id ها (کلید meta_key ها)
                        $userIdsList = implode(',', array_map('intval', $userIds));

// meta_value = user_id

                        $results = $this->get_users_in_posts($idsList,$userIdsList);

                        if (empty($results)) {
                            $errors[] = "ردیف $i :نام و نام خانوادگی موجود نیست.";
                        }

                    }
                }
            }


// پوزیشن
            if ($validate->is_empty($cells[2])) {
                $errors[] = "ردیف $i :پوزیشن خالی است.";
            } else if (!$validate->is_numeric($cells[2])) {
                $errors[] = "ردیف $i :پوزیشن خالی است.";
            }else if(isset($positions[(int) $cells[2]]))
            {
                $errors[] = "ردیف $i :پوزیشن موجود است .";
            }else
            {
                $positions[(int) $cells[2]] = $i;
            }
            if (!empty($errors))
            {
                $errorsAll = array_merge($errorsAll, $errors);
            }else
            {
                $players[]   = $cells;
            }
        }

        if (!empty($errorsAll))
        {
            $players = [];
        }else
        {
            $count         = count($players);
            $brokenIndexes = $this->check_positions_sequence($count,$positions);

            if (!empty($brokenIndexes))
            {
                if (!empty($brokenIndexes['missingNumbersOfExpected']))
                {
                    $players = [];
                    foreach ($brokenIndexes['missingNumbersOfExpected'] as $k)
                        $errorsAll[] = "پوزیشن : $k موجود نمیباشد.";
                }
                if (!empty($brokenIndexes['missingNumbersOfPosition']))
                {
                    $players = [];
                    foreach ($brokenIndexes['missingNumbersOfPosition'] as $index => $k)
                        $errorsAll[] = "پوزیشن : $k در ردیف : $positions[$k] معتبر نمی باشد.";
                }
            }
        }

        return [
            'users' => $players,
            'errors' => $errorsAll
        ];

    }

    public function check_positions_sequence($count,$positions)
    {
// مرتب کردن positions برای اطمینان از ترتیب

//        ksort($positions); // مرتب‌سازی بر اساس کلیدها

        $keys          = array_keys($positions);
        $expected = range(1, $count);

// مقایسه و پیدا کردن اعداد ناقص
        $missingNumbersOfExpected = array_diff($expected,$keys);
        $missingNumbersOfPosition = array_diff($keys,$expected);

//        var_dump($missingNumbersOfPosition);
        return [
            'missingNumbersOfExpected' => $missingNumbersOfExpected,
            'missingNumbersOfPosition' => $missingNumbersOfPosition
        ];
    }

    public function get_first_names($firstName)
    {
        global $wpdb;
        $like = '%' . $wpdb->esc_like($firstName) . '%'; // برای LIKE امن

        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$wpdb->usermeta}
                         WHERE meta_key = %s
                         AND meta_value LIKE %s",
                'first_name',
                $like
            )
        );
        return $results;
    }

    public function get_last_names($lastName,$userIds)
    {
        global $wpdb;
        $like = '%' . $wpdb->esc_like($lastName) . '%'; // برای LIKE امن
        $results = [];
        if (!empty($userIds)) {
            $userIdsList = implode(',', array_map('intval', $userIds));

            $query = $wpdb->prepare(
                "SELECT * FROM {$wpdb->usermeta}
                         WHERE meta_key = %s
                         AND meta_value LIKE %s
                         AND user_id IN ($userIdsList)",
                'last_name',
                $like
            );

            $results = $wpdb->get_results($query);
        }
        return $results;
    }

    public function merge_user_names($resultsLastName,$results)
    {
        $merged = [];

// پردازش last_name ها
        foreach ($resultsLastName as $item) {
            $uid = (int)$item->user_id;

            if (!isset($merged[$uid])) {
                $merged[$uid] = [];
            }

            $merged[$uid]['last_name'] = $item->meta_value;
        }

// پردازش first_name ها
        foreach ($results as $item) {
            $uid = (int)$item->user_id;

            if (!isset($merged[$uid])) {
                $merged[$uid] = [];
            }

            $merged[$uid]['first_name'] = $item->meta_value;
        }
        return $merged;
    }

    public function get_match_post_ids($match_id)
    {
        global $wpdb;
        $ids = $wpdb->get_col(
            $wpdb->prepare(
                "SELECT `post_id` FROM {$wpdb->postmeta}
                                 WHERE meta_key = %s
                                 AND meta_value = %s",
                'match_id',
                $match_id
            )
        );

        $idsList = implode(',', array_map('intval', $ids));
        return $idsList;
    }

    public function get_users_in_posts($idsList,$userIdsList)
    {
        global $wpdb;
        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM {$wpdb->postmeta}
                                 WHERE post_id IN ($idsList)
                                 AND meta_key = %s
                                 AND meta_value IN ($userIdsList)
                                 ",
                'user_id'
            )
        );
        return $results;
    }



}