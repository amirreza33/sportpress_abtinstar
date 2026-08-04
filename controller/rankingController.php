<?php

namespace App\controller;

use App\inc\Frontend\Components\Component;
use App\inc\mo_ManualRanking;
use App\inc\mo_Rankings;
use App\model\mo_match;

class rankingController
{
    public $ranking_component;
    public function __construct() {
        $this->ranking_component  = new \App\inc\Frontend\Components\RankingComponent();
    }
    public function manual_ranking($sport,$count,$gender,$age = 'adult')
    {
        $class = new mo_ManualRanking();
        $saved_rankings = $class->get($gender,$sport,$count,$age);
        return $saved_rankings;
    }

    public function get_manual_ranking_all($gender, $count ,$is_home)
    {
        $genderFa = ($gender === 'female') ? 'بانوان' : 'آقایان';

        $competition_type = mo_match::$valid_types;

        $component = new Component();

        if ($is_home)  $sports = mo_match::$competition_type_for_manual_only_sportHibal;
        else $sports = mo_match::$competition_type_for_manual;

        $html_parts = []; // استفاده از آرایه برای جمع‌آوری HTML

        foreach ($sports as $sport) {
            // اگر اسپورت در لیست تعریف نشده بود، رد شو
            if (!isset($competition_type[$sport])) {
                continue;
            }

            $sportFa = $competition_type[$sport];
            $title = "رتبه‌بندی {$sportFa} کشوری {$genderFa}";

            // تولید ID
            $id = ($gender === 'female')
                ? "tab-content-2_manual_{$sport}_{$gender}"
                : "tab-content-1_manual_{$sport}_{$gender}";

            // دریافت داده‌ها (تغییر نام متغیر برای جلوگیری از تداخل)
            $sportData = $this->manual_ranking($sport, $count, $gender);
            // اضافه کردن HTML به آرایه
            $html_parts[] = $this->ranking_component->render_player_ranking_list([
                'ranking' => $sportData,
                'title'   => $title,
                'id'      => $id
            ]);
        }

        // ترکیب نهایی
        return implode('', $html_parts);
    }

    public function get_manual_ranking_all_u21($gender, $count ,$is_home)
    {
        $genderFa = ($gender === 'female') ? 'بانوان' : 'آقایان';

        $competition_type = mo_match::$valid_types;

        $component = new Component();

        if ($is_home)  $sports = mo_match::$competition_type_for_manual_only_sportHibal;
        else $sports = mo_match::$competition_type_for_manual;

        $html_parts = []; // استفاده از آرایه برای جمع‌آوری HTML

        foreach ($sports as $sport) {
            // اگر اسپورت در لیست تعریف نشده بود، رد شو
            if (!isset($competition_type[$sport])) {
                continue;
            }

            $sportFa = $competition_type[$sport];

            $title = "
            رتبه‌بندی {$sportFa}
             کشوری 
             {$genderFa}
             زیر 21 سال
             ";
            $id = ($gender === 'female')
                ? "tab-content-2_manual_{$sport}_{$gender}_u21"
                : "tab-content-1_manual_{$sport}_{$gender}_u21";

            // دریافت داده‌ها (تغییر نام متغیر برای جلوگیری از تداخل)
            $sportData = $this->manual_ranking($sport, $count, $gender,'u21');
            // اضافه کردن HTML به آرایه
            $html_parts[] = $this->ranking_component->render_player_ranking_list([
                'ranking' => $sportData,
                'title'   => $title,
                'id'      => $id
            ]);
        }

        // ترکیب نهایی
        return implode('', $html_parts);
    }

    public function ranking_db($competition_type,$count,$gender)
    {
        global $wpdb;
        $class = new mo_Rankings($wpdb);
        return $class->get_rankings(0,$competition_type,$count,$gender);
    }

    public function ranking_db_all($count,$gender,$is_home)
    {
        $genderFa = ($gender === 'female') ? 'خانم' : 'اقا';
        $genderFaTxt = ($gender === 'female') ? 'بانوان' : 'آقایان';

        if ($is_home) $competition_type = mo_match::$valid_types_only_sportHibal;
        else $competition_type = mo_match::$valid_types;

        $component = new Component();
        $sports = mo_match::$competition_type_for_manual;

        $html_parts = []; // استفاده از آرایه برای جمع‌آوری HTML

        foreach ($sports as $sport) {
            // اگر اسپورت در لیست تعریف نشده بود، رد شو
            if (!isset($competition_type[$sport])) {
                continue;
            }

            $sportFa = $competition_type[$sport];
            $title = "رتبه‌بندی {$sportFa}   {$genderFaTxt}";

            // تولید ID
            $id = ($gender === 'female')
                ? "tab-content-2_{$sport}_{$gender}"
                : "tab-content-1_{$sport}_{$gender}";

            // دریافت داده‌ها (تغییر نام متغیر برای جلوگیری از تداخل)
            $sportData = $this->ranking_db($sport, $count, $genderFa);

            // اضافه کردن HTML به آرایه
            $html_parts[] = $this->ranking_component->render_player_ranking_list([
                'ranking' => $sportData,
                'title'   => $title,
                'id'      => $id
            ]);
        }

        // ترکیب نهایی
        return implode('', $html_parts);
    }
}