<?php


namespace AsInc;


use App\inc\JalaliDatepicker;
use mo_App\from;

class form_validate
{
    /**
     * @param $input from form
     */
    public function is_empty ($input){
        if($input == null
        OR $input == ""
        OR $input == NULL
        ){

            return true ;
        }

        return false ;
    }

    public  function is_equal($input1,$input2){
        if($input1 == $input2){
            return true ;
        }

        return false ;
    }

    public function is_mobile ($mobile){
        if(preg_match("/^[0]{1}[9]{1}[0-9]{1}[0-9]{4}[0-9]{4}$/", $mobile)) {
            // $phone is valid
            return true ;
        }

        return false ;
    }

    public function is_email($email){

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
           return false ;
        }
        return true ;
    }

    public function is_site_url($url){
        $is_url =  preg_match('/^[a-z0-9_-]+[\.]*[a-z0-9_]+[\.]*[a-z0-9_]+[\.]{1}[a-z]{2,6}$/i', $url);
        $has_www = preg_match('/^[w]{3}[\.]*[a-z0-9_]+[\.]*[a-z0-9_]+[\.]*[a-z0-9_]+[\.]{1}[a-z]{2,6}$/i', $url);

        if($is_url && !$has_www){
            return true ;
        }
        return false ;
    }
    public function is_numeric($input){
        if(is_numeric($input)){
            return true ;
        }else {
            return false ;
        }
    }

    public function reset_forms($inputs = array()){
        unset($inputs) ;
       return array() ;
    }

    public function check_length($input,$min,$max){

        if( (strlen($input) <= $max) &&  (strlen($input) >= $min)  ){
            return true ;
        }
        return false ;
    }

    public function is_national_code($code) {
        // بررسی طول و عدد بودن
        if (!preg_match('/^\d{10}$/', $code)) return false;

        $check = (int)$code[9]; // رقم کنترل
        $sum = 0;

        // محاسبه مجموع با وزن‌ها 10 تا 2
        for ($i = 0; $i < 9; $i++) {
            $sum += (int)$code[$i] * (10 - $i);
        }

        $mod = $sum % 11;

        return ($mod < 2 && $check == $mod) || ($mod >= 2 && $check == 11 - $mod);
    }
    public function is_phone_unique($phone) {
        global $wpdb;

        // کوئری پایه: پیدا کردن کاربرانی که meta_key = phone و مقدارش همین شماره است
        $query = $wpdb->prepare(
            "SELECT user_id FROM {$wpdb->usermeta} 
         WHERE meta_key = %s AND meta_value = %s",
            'user_mobile',
            $phone
        );

        $existingUserId = $wpdb->get_var($query);

        // اگر هیچ رکوردی نبود، یعنی یونیک است
        if (!$existingUserId) {
            return true;
        }
        // در غیر این صورت تکراری است
        return false;
    }

    public function is_date($date)
    {
        // 1️⃣ تبدیل اعداد فارسی به انگلیسی
        $date = Helper::convert_persian_numbers_to_english($date);

        // فرمت yyyy/mm/dd یا yyyy-mm-dd
        if (!preg_match('/^(13|14)\d\d[-\/](0[1-9]|1[0-2])[-\/](0[1-9]|[12]\d|3[01])$/', $date, $matches)) {
            return false;
        }

        list($y, $m, $d) = preg_split('/[-\/]/', $date);

        $y = (int)$y;
        $m = (int)$m;
        $d = (int)$d;

        // تعداد روزهای ماه‌ها
        $daysInMonth = [31,31,31,31,31,31,30,30,30,30,30,29];

        if ($m < 1 || $m > 12) return false;
        if ($d < 1 || $d > $daysInMonth[$m - 1]) return false;

        // اسفند 30 روزه در سال کبیسه
        if ($m == 12 && $d == 30) {
            return $this->is_jalali_leap_year($y);
        }

        return true;
    }

// سال کبیسه جلالی
    public function is_jalali_leap_year($year)
    {
        return ((($year - 474) % 2820) + 474 + 38) * 682 % 2816 < 682;
    }

    public function is_time($time)
    {
        // تبدیل اعداد فارسی به انگلیسی
        // تبدیل اعداد فارسی به انگلیسی
        $time = Helper::convert_persian_numbers_to_english($time);

        // بررسی فرمت HH:MM:SS
        return preg_match('/^(?:[01]\d|2[0-3]):[0-5]\d:[0-5]\d$/', $time) === 1;
    }

    public function compare_jalali_dates($date1, $date2)
    {
        // تابع تبدیل فارسی به انگلیسی
        $t1 = JalaliDatepicker::jalaliToTimestamp($date1,'00:00:00');
        $t2 = JalaliDatepicker::jalaliToTimestamp($date2,'00:00:00');

        return ($t1 <= $t2) ? 1 : 0;
    }
    public function compare_jalali_times($time1, $time2)
    {
        $t1 = strtotime($time1);
        $t2 = strtotime($time2);

        return ($t1 < $t2) ? 1 : 0;
    }

}