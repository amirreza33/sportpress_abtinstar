<?php

namespace AsInc;

class Helper {

	public static function route( $route ): string {
		return home_url() . '?mehr_panel_param=' . $route;
	}
    public static function get_link_of_templates($templates="player-single-template.php"){

// کد برای استخراج صفحه با تمپلیت "Player List" و گرفتن URL آن

// استفاده از WP_Query برای پیدا کردن صفحات با تمپلیت مشخص
        $args = array(
            'post_type' => 'page',
            'meta_query' => array(
                array(
                    'key' => '_wp_page_template',
                    'value' => $templates, // نام تمپلیت (بدون .php)
                    'compare' => '='
                )
            ),
            'posts_per_page' => 1, // فقط اولین صفحه
        );

        $query = new \WP_Query($args);

        if ($query->have_posts()) {
            $query->the_post();
            $page_url = get_permalink(); // گرفتن URL صفحه
            return $page_url;
            wp_reset_postdata(); // ریست کردن پست
        } else {
           return  false ;
        }

    }

    public static function current_route_slug(){
        return sanitize_key($_GET["mehr_panel_param"] ?? '');
    }
    public static function get_current_route(){

        return home_url() . '?mehr_panel_param=' . rawurlencode(sanitize_key($_GET["mehr_panel_param"] ?? ''));
    }

    public static function redirect($url){
        if (!headers_sent()){
            header('Location: '.$url); exit;
        }else{
            echo '<script type="text/javascript">';
            echo 'window.location.href="'.$url.'";';
            echo '</script>';
            echo '<noscript>';
            echo '<meta http-equiv="refresh" content="0;url='.$url.'" />';
            echo '</noscript>'; exit;
        }
    }
    public static function  check_input($string)
    {


        $search = array(
            '@<script[^>]*?>.*?</script>@si',   // Strip out javascript
            '@<[\/\!]*?[^<>]*?>@si',            // Strip out HTML tags
            '@<style[^>]*?>.*?</style>@siU',    // Strip style tags properly
            '@<![\s\S]*?--[ \t\n\r]*>@'         // Strip multi-line comments
        );
        $string = preg_replace($search,'',$string);
        if(!is_array($string)) {
            $string = trim($string) ;
            $string = htmlspecialchars($string) ;
        }


        return $string;
    }


    /**
     * @param $input_name
     * @param $filename
     * @param $file_size megaByte
     * @param $adreess
     * @param $picadress
     * @param $replaceExsitFIle
     * @return array|string[]
     */
    static function uplode_file($input_name,$filename,$file_size = 1 ,$adreess=null,$picadress=null,$replaceExsitFIle=true){

        $file_size_mb = $file_size ;
        $file_size = $file_size * 1000000 ;

        if($picadress == null){
            $picadress = get_home_url()."/wp-content/uploads/sold_programs/" ;
        }
        if($adreess == null){
            $adreess = wp_upload_dir()["basedir"]."/sold_programs/" ;
        }

        $allowedExts = array("gif", "jpeg", "jpg", "png","docx","pdf","zip","xlsx");
        $temp = explode(".", $_FILES["$input_name"]["name"]);
        $extension = end($temp);
        if($_FILES["$input_name"]["size"] >= $file_size){
            return array(
                "type"=>"error",
                "message"=>" اندازه فایل باید کمتر از $file_size_mb
                 مبگابایت باشد .",

            ) ;
        }
        if (
            ($_FILES["$input_name"]["size"] < $file_size)
            && in_array($extension, $allowedExts)
        ) {
            if ($_FILES["$input_name"]["error"] > 0) {

                return array(
                    "type"=>"error",
                    "message"=>"Error: " . $_FILES["$input_name"]["error"]
                ) ;
            } else {
                //echo "Upload: " . $_FILES["file"]["name"] . "<br>";
                //echo "Type: " . $_FILES["file"]["type"] . "<br>";
                //echo "Size: " . ($_FILES["file"]["size"] / 1024) . " kB<br>";
                //echo "Stored in: " . $_FILES["file"]["tmp_name"];
                if (!file_exists($adreess)) {
                    mkdir($adreess, 0777, true);
                }


                if (file_exists($adreess . $filename.".".$extension) && $replaceExsitFIle != true){
                    //echo $_FILES["file"]["name"] . " already exists. ";
                    return array(
                        "type"=>"error",
                        "message"=>$_FILES["$input_name"]["name"] . " already exists. "
                    ) ;
                }

                if (  file_exists($adreess . $filename.".".$extension) && $replaceExsitFIle == true  ) {
                    unlink($adreess . $filename.".".$extension);
                }

                move_uploaded_file($_FILES["$input_name"]["tmp_name"],
                    $adreess . $filename.".".$extension);
                // echo "Stored in: " . $adreess . $filename;


                return array(
                    "type"=>"success",
                    "message"=>"آپلود با موفقیت انجام شد ",
                    "img_url"=> $picadress . $filename.".".$extension ,
                    "img_name" => $filename
                ) ;
            }
        }else{
            return array(
                "type"=>"error",
                "message"=>" فرمت فایل باید 
                 ".'"gif", "jpeg", "jpg", "png","docx","pdf","zip","xlsx"'."
                 باشد",

            ) ;
        }
    }

    public static function normalize_phone($phone) {
        // حذف فاصله و کاراکترهای اضافی
        $phone = trim($phone);

        // اگر با +98 شروع شد → حذف +98 و جایگزینی با 0
        if (strpos($phone, '+98') === 0) {
            $phone = '0' . substr($phone, 3);
        }

        // اگر با 0 شروع نمی‌شود → صفر اضافه کن
        if (strpos($phone, '0') !== 0) {
            $phone = '0' . $phone;
        }

        return $phone;
    }

    public static function convert_persian_numbers_to_english($time)
    {
        $persianNumbers = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
        $englishNumbers = ['0','1','2','3','4','5','6','7','8','9'];
        $time = str_replace($persianNumbers, $englishNumbers, $time);
        return $time;
    }

    public static function convert_english_numbers_to_persian($time)
    {
        $persianNumbers = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹'];
        $englishNumbers = ['0','1','2','3','4','5','6','7','8','9'];
        $time = str_replace($englishNumbers, $persianNumbers, $time);
        return $time;
    }

     public static function sort_terms($terms,$taxonomies)
    {
        $output = [] ;
        // مرتب‌سازی ترم‌ها داخل آرایه
        foreach ($terms as $term) {
            foreach ($taxonomies as $taxonomy)
            {
                if ($term->taxonomy === $taxonomy)
                {
                    $output[$taxonomy][] = [
                        'id' => $term->term_id,
                        'name' => $term->name,
                        'slug' => $term->slug,
                    ];
                }
            }
        }
        return $output;
    }

    public static function calculateBreakTotals($player_games,$registration_ids,$player_id)
    {
        $total_breaks50 = 0;
        $total_breaks100 = 0;
        $total_breaks147 = 0;
        $win             = 0;
        $total           = 0;
        $winRate         = 0 . '%';


        foreach ($player_games as $game)
        {
            if($game['status'] == 'mo_end')
            {
                $final_winner_id = $game['final_winner_id'];
                $total++;
                if ($final_winner_id == $player_id) $win++;


                $player1 = $game['scores']['player1']['player_id'] ?? 0;
                $player2 = $game['scores']['player2']['player_id'] ?? 0;

                $is_1 = in_array($player1,$registration_ids);
                $is_2 = in_array($player2,$registration_ids);

                if ($is_1)
                {

                    foreach($game['scores']['player1']['frames'] ?? 0 as $frame)
                    {
                        if ($frame['points'] >= 50) $total_breaks50++;
                        if ($frame['points'] >= 100) $total_breaks100++;
                        if ($frame['points'] >= 147) $total_breaks147++;
                    }
                }elseif ($is_2)
                {
                    foreach($game['scores']['player2']['frames'] ?? 0 as $frame)
                    {
                        if ($frame['points'] >= 50) $total_breaks50++;
                        if ($frame['points'] >= 100) $total_breaks100++;
                        if ($frame['points'] >= 147) $total_breaks147++;
                    }
                }
            }
        }

        if ($total) $winRate = ceil(($win / $total) * 100) .'%';

        return [
            'total_breaks50' => $total_breaks50,
            'total_breaks100' => $total_breaks100,
            'total_breaks147' => $total_breaks147,
            'winRate'         => $winRate,
        ];
    }

    public static function getAvatar($key,$size = 'full')
    {
        $avatar_url = '';
        $avatar_id  = get_option($key);
        if ($avatar_id) {
            $image = wp_get_attachment_image_src($avatar_id, $size);
            $avatar_url = $image[0] ?? '';
        }

        // Keep player cards usable even when an administrator has not selected
        // an uploaded default avatar yet.
        if (!$avatar_url && defined('AS_DIR_VIEW_URL')) {
            $avatar_url = AS_DIR_VIEW_URL . 'dist/img/user1-128x128.jpg';
        }

        return $avatar_url;
    }

    public static function e($value, $fallback = '') {
        $value = $value ?? $fallback;
        return htmlspecialchars((string) $value, ENT_QUOTES, 'UTF-8');
    }

}
