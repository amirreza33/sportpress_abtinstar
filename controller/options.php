<?php

namespace App\controller;

use App\inc\Repository\OptionRepository;
use App\inc\Validators\SmsPanelValidator;
use App\model\gatways\sms_gatways\sms_gatway;
use App\model\mo_Setting;
use App\model\rankingModel;
use App\model\user;
use AsInc\Helper;

class options extends controller
{


    public $questions ;
    public $repository;
    public function __construct()
    {
        parent::__construct() ;
        $this->check_dependencies();
        $this->repository = new OptionRepository();
    }



    public function index(){
        if(isset($_POST["submit"])){
            foreach ( $_POST as $ket=> $value ){
                update_option( $ket  , $value) ;
            }

        }

        $homepage_sections = mo_Setting::$homepage_sections;
        $this->handleHomePageSectionSubmit($homepage_sections);


        if (isset($_POST['logos_print_btn'])) $this->saveLogosPrint();

        if(isset($_POST["sms-submit"])) $this->handleSmsPanelSubmit();

        if(isset($_POST["snooker-print-page-submit"])) $this->handleSnookerPrintPageSubmit();

        if(isset($_POST["other-games-print-page-submit"])) $this->handleOtherGamesPrintPageSubmit();

        if(isset($_POST["player-single-page-id-submit"])) $this->handlePlayerSinglePageIdSubmit();

        if(isset($_POST["player-game-details-submit"])) $this->handlePlayerGameDetailsIdSubmit();

        if(isset($_POST["games-match-page-submit"])) $this->handleGamesMatchPageSubmit();

        if(isset($_POST["page_id-submit"])) $this->handlePageSubmit();

        if (isset($_POST['shop_banner-submit'])) $this->handleShopBannerSubmit();

        if(isset($_POST["shop_link-submit"])) $this->set('shop_link');

        $ranking_types = rankingModel::$ranking_types_manual;
        foreach ($ranking_types as $type)
        {
            if(isset($_POST["save-ranking-btn-".$type]))  $this->handleSaveRanking($type);
        }

        if(isset($_POST["cmp_save_btn"])) $this->handleComparePlayers();

        if(isset($_POST["default_avatar_btn"])) $this->handleDefaultAvatar('default_avatar_file','default_avatar_attachment_id');

        if(isset($_POST["future_days_btn"])) $this->handleFutureDays();

        if(isset($_POST["default_tournament_avatar_btn"])) $this->handleDefaultAvatar('default_tournament_avatar','default_tournament_avatar_attachment_id');
        if(isset($_POST["image_match_btn"])) $this->handleDefaultAvatar('imageMatch','image_match_attachment_id');

        if(isset($_POST["default_rules_avatar_btn"])) $this->handleDefaultAvatar('default_rules_avatar','default_rules_avatar_attachment_id');

        if(isset($_POST["default_new_round_avatar_btn"])) $this->handleDefaultAvatar('default_new_round_avatar','default_new_round_avatar_attachment_id');
        if(isset($_POST["player_default_avatar_btn"])) $this->handleDefaultAvatar('player_default_avatar','player_default_avatar_attachment_id');

        if(isset($_POST["main_logo_print_btn"])) $this->handleDefaultAvatar('main_logo_print','main_logo_print_attachment_id');

        $social = mo_Setting::$social;
        if (isset($_POST['social-submit'])) $this->handleSocialSubmit($social);

        // 🆕 چک‌باکس الزام به تعریف بازیکنان قبل از قضاوت هر فریم
        if (isset($_POST['as_frame_players_submit'])) {
            $val = isset($_POST['as_require_frame_players']) ? '1' : '0';
            update_option('as_require_frame_players', $val);
            set_transient('as_frame_players_success', true, 30);
        }

        $contactUs = mo_Setting::$contactUs;
        if (isset($_POST['contactUs-submit'])) $this->handleSocialSubmit($contactUs);

        $pusher = mo_Setting::$pusher;
        if (isset($_POST['pusher-submit'])) $this->handleSocialSubmit($pusher);

        $footerLogo = mo_Setting::$footerLogo;
        if (isset($_POST['footerLogo-submit'])) $this->handleSocialSubmit($footerLogo);

        $rankingData = $this->getDataRanking();
        $players     = $rankingData['players'];
        $rankingData = $rankingData['rankingData'];

        $userName = $this->repository->get('AS_sms_username');
        $password = $this->repository->get('AS_sms_password');
        $smsPanel = $this->repository->get('AS_sms_active_gatway');

        $gatway = new sms_gatway();
        $options = $gatway->getTemplatesID();

        $this->set_inputs();
        $this->get_test_list();
        $this->render_view("wordpress_admin_panel/options",[
            'shop_link'       => $this->get('shop_link'),
            'social'          => $this->getSocial($social),
            'contactUs'       => $this->getSocial($contactUs),
            'footerLogo'      => $this->getSocial($footerLogo),
            'pusher'          => $this->getSocial($pusher),
            'players'         => $players,
            "display_notice"  => $this->notice->show_notices_bootrtrap($this->notice),
            'options'         => $options,
            'sms-user-name'   => $userName,
            'shop_banner'     => $this->getShopBannerData(),
            'sms-password'    => $password,
            'sms-panel'       => $smsPanel,
            'rankingData'     => $rankingData,
            'homepage_sections' => $this->getHomePageSectionsData($homepage_sections),
            'logosPrint'  => $this->getLogosPrint(),
            'comparePlayers'  => $this->getComparePlayers(),
            'avatarDefault'   => $this->getDefaultAvatar('default_avatar_file','default_avatar_attachment_id'),
            'imageMatch'     => $this->getDefaultAvatar('imageMatch','image_match_attachment_id'),
            'mainLogo'      => $this->getDefaultAvatar('main_logo_print','main_logo_print_attachment_id'),
            'futureDays'      => $this->getFutureDays(),
            'defaultTournamentAvatar' => $this->getDefaultAvatar('default_tournament_avatar','default_tournament_avatar_attachment_id'),
            'defaultRulesAvatar' => $this->getDefaultAvatar('default_rules_avatar','default_rules_avatar_attachment_id'),
            'defaultNewRoundAvatar' => $this->getDefaultAvatar('default_new_round_avatar','default_new_round_avatar_attachment_id'),
            'playerDefaultAvatar' => $this->getDefaultAvatar('player_default_avatar','player_default_avatar_attachment_id'),
            'framePlayersSetting' => [
                'value'   => get_option('as_require_frame_players', false),
                'success' => get_transient('as_frame_players_success') ? true : false,
            ],
        ],0);

        delete_transient('as_frame_players_success');

    }

    private function saveLogosPrint()
    {
        $option_name = 'print_logos_attachment_ids';
        $max_logos   = 4;
        $errors      = [];

        $existing_ids = [];
        if (isset($_POST['existing_logos']) && is_array($_POST['existing_logos'])) {
            foreach ($_POST['existing_logos'] as $index => $id) {
                $existing_ids[$index] = intval($id);
            }
        }

        $old_ids = get_option($option_name, []);
        if (!is_array($old_ids)) $old_ids = [];

        $final_ids = [];

        if (!current_user_can('upload_files')) {
            $errors[] = 'شما دسترسی آپلود فایل ندارید.';
        }

        require_once(ABSPATH . 'wp-admin/includes/image.php');
        require_once(ABSPATH . 'wp-admin/includes/file.php');
        require_once(ABSPATH . 'wp-admin/includes/media.php');

        $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];

        $indexes = [];
        if (isset($_FILES['logos']['name']) && is_array($_FILES['logos']['name'])) {
            $indexes = array_keys($_FILES['logos']['name']);
        }
        $indexes = array_unique(array_merge($indexes, array_keys($existing_ids)));

        foreach ($indexes as $index) {

            if (count($final_ids) >= $max_logos) {
                $errors[] = 'حداکثر ۴ لوگو مجاز است.';
                break;
            }

            $has_new_file = current_user_can('upload_files')
                && isset($_FILES['logos']['error'][$index])
                && $_FILES['logos']['error'][$index] === UPLOAD_ERR_OK;

            if ($has_new_file) {
                $type = $_FILES['logos']['type'][$index];
                $size = $_FILES['logos']['size'][$index];

                if (!in_array($type, $allowed_types)) {
                    $errors[] = 'نوع فایل ردیف ' . ($index + 1) . ' مجاز نیست.';
                    if (!empty($existing_ids[$index])) $final_ids[] = $existing_ids[$index];
                    continue;
                }

                if ($size > 2 * 1024 * 1024) {
                    $errors[] = 'حجم فایل ردیف ' . ($index + 1) . ' نباید بیشتر از ۲ مگابایت باشد.';
                    if (!empty($existing_ids[$index])) $final_ids[] = $existing_ids[$index];
                    continue;
                }

                $_FILES['logo_single_' . $index] = [
                    'name'     => $_FILES['logos']['name'][$index],
                    'type'     => $_FILES['logos']['type'][$index],
                    'tmp_name' => $_FILES['logos']['tmp_name'][$index],
                    'error'    => $_FILES['logos']['error'][$index],
                    'size'     => $_FILES['logos']['size'][$index],
                ];

                $attachment_id = media_handle_upload('logo_single_' . $index, 0);

                if (is_wp_error($attachment_id)) {
                    $errors[] = 'خطا در آپلود لوگو ردیف ' . ($index + 1) . ': ' . $attachment_id->get_error_message();
                    if (!empty($existing_ids[$index])) $final_ids[] = $existing_ids[$index];
                    continue;
                }

                if (!empty($existing_ids[$index])) {
                    wp_delete_attachment($existing_ids[$index], true);
                }

                $final_ids[] = $attachment_id;

            } elseif (!empty($existing_ids[$index])) {
                $final_ids[] = $existing_ids[$index];
            }
        }

        $removed_ids = array_diff($old_ids, $final_ids);
        foreach ($removed_ids as $removed_id) {
            wp_delete_attachment($removed_id, true);
        }

        update_option($option_name, $final_ids);

        if (empty($errors)) {
            set_transient('logos_print_success', true, 30);
        } else {
            set_transient('logos_print_errors', $errors, 30);
        }
    }

    private function getLogosPrint()
    {
        $notice = $this->getNotice('logos_print_errors', 'logos_print_success');

        $ids = get_option('print_logos_attachment_ids', []);
        if (!is_array($ids)) $ids = [];

        $logos = [];
        foreach ($ids as $id) {
            $logos[] = [
                'id'  => $id,
                'url' => wp_get_attachment_url($id),
            ];
        }

        $notice['logos'] = $logos;

        return $notice;
    }

    private function handleSocialSubmit($social)
    {
        foreach ($social as $slug => $item) $this->set($slug);
    }

    private function handleHomePageSectionSubmit($homepage_sections)
    {
        foreach ($homepage_sections as $section) {
            $key = $section['key'];
            if (isset($_POST["{$key}-submit"])) {
                $this->set("{$key}_title", 'sanitize_text_field');
                $this->set("{$key}_description", 'sanitize_textarea_field');
            }
        }
    }

    private function getHomePageSectionsData($homepage_sections)
    {
        $data = [];

        foreach ($homepage_sections as $section) {
            $key = $section['key'];

            $data[$key]['title']       = get_option("{$key}_title", '');
            $data[$key]['description'] = get_option("{$key}_description", '');

            $errors = array_merge(
                get_transient("{$key}_title_errors") ?: [],
                get_transient("{$key}_description_errors") ?: []
            );

            $data[$key]['errors']  = $errors;
            $data[$key]['success'] = get_transient("{$key}_title_success") || get_transient("{$key}_description_success");

            delete_transient("{$key}_title_errors");
            delete_transient("{$key}_description_errors");
            delete_transient("{$key}_title_success");
            delete_transient("{$key}_description_success");
        }

        return $data;
    }

    private function getSocial($social)
    {
        $result = [];
        foreach ($social as $slug => $item) $result[$slug] = $this->get($slug);

        return $result;
    }

    private function handleShopBannerSubmit()
    {
         $this->set('shop_banner_eyebrow', 'sanitize_text_field');
         $this->set('shop_banner_title', 'sanitize_text_field');
         $this->set('shop_banner_description', 'sanitize_textarea_field');
         $this->set('shop_banner_cta_text', 'sanitize_text_field');
    }

    private function getShopBannerData()
    {
        $fields = ['eyebrow', 'title', 'description', 'cta_text'];

        $data = [];
        $errors  = [];
        $success = false;

        foreach ($fields as $field) {
            $optionKey = "shop_banner_{$field}";
            $result    = $this->get($optionKey);

            // مقدار فیلد رو ست می‌کنیم (مثلاً $data['shop_banner']['title'])
            $data[$field] = $result[$optionKey] ?? '';

            if (!empty($result['errors'])) {
                $errors = array_merge($errors, $result['errors']);
            }

            if (!empty($result['success'])) {
                $success = true;
            }
        }

        $data['errors']  = $errors;
        $data['success'] = $success;

        return $data;
    }

//    private function set($input)
//    {
//        if (isset($_POST[$input]) && !empty($_POST[$input])) {
//            update_option($input, sanitize_text_field($_POST[$input]));
//            set_transient($input.'_success', true, 30);
//        }
//        else {
//            $errors = [];
//            $errors[] = 'لطفا فیلد را پر کنید...';
//            set_transient($input.'_errors', $errors, 30);
//        }
//    }

    private function set($input, $sanitize_callback = 'sanitize_text_field')
    {
        if (isset($_POST[$input]) && !empty($_POST[$input])) {
            update_option($input, call_user_func($sanitize_callback, $_POST[$input]));
            set_transient($input . '_success', true, 30);
        } else {
            $errors   = [];
            $errors[] = 'لطفا فیلد را پر کنید...';
            set_transient($input . '_errors', $errors, 30);
        }
    }

    private function get($input)
    {
        $notice = $this->getNotice($input.'_errors', $input.'_success');
        $item = get_option($input);
        $notice[$input] = $item;

        return $notice;
    }

    private function getDefaultAvatar($key,$attachment_id)
    {
        $notice = $this->getNotice($key.'_errors', $key.'_success');
        $notice[$key] = Helper::getAvatar($attachment_id);

        return $notice;
    }
    private function getFutureDays()
    {
        $notice = $this->getNotice('future_days_errors', 'future_days_success');
        $future_days = get_option('future_days', 3);
        $notice['future_days'] = $future_days;

        return $notice;
    }


    private function handleDefaultAvatar($avatar_name,$option_name)
    {
        $errors = $this->uploadFile($avatar_name,$option_name);

        if (empty($errors)) {
            set_transient($avatar_name.'_success', true, 30);
        } else {
            set_transient($avatar_name.'_errors', $errors, 30);
        }
    }

    private function handleDefaultTournamentAvatar()
    {
        $errors = $this->uploadFile('default_tournament_avatar','default_tournament_avatar_attachment_id');

        if (empty($errors)) {
            set_transient('default_tournament_avatar_success', true, 30);
        } else {
            set_transient('default_tournament_avatar_errors', $errors, 30);
        }
    }

    private function handleFutureDays()
    {
        $future_days = 3;
        if (isset($_POST['future_days_btn'])) {

            $future_days = intval($_POST['future_days']);
        }
        update_option('future_days', $future_days);

        set_transient('future_days_success', true, 30);
    }

    private function getNotice($error_key, $success_key)
    {
        // 1. بررسی خطاها
        $errors = get_transient($error_key);
        $errors_array = array();
        if ($errors) {
            $errors_array = $errors;
            delete_transient($error_key);
        }

        // 2. بررسی موفقیت
        $success = get_transient($success_key);
        $success_result = false;
        if ($success) {
            $success_result = true;
            delete_transient($success_key);
        }

        // 3. بازگشت نتیجه
        return [
            'success' => $success_result,
            'errors'  => $errors_array
        ];
    }

    private function uploadFile($avatar_name,$option_name)
    {
        $errors = [];
        if (!current_user_can('upload_files')) {
            $errors[] = 'شما دسترسی آپلود فایل ندارید.';
        }

// 1. پردازش آپلود فایل
        if (current_user_can('upload_files') && isset($_FILES[$avatar_name]) && $_FILES[$avatar_name]['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES[$avatar_name];

            // بررسی نوع فایل
            $allowed_types = array('image/jpeg', 'image/png', 'image/webp');
            if (!in_array($file['type'], $allowed_types)) {
                $errors[] = 'نوع فایل مجاز نیست. فقط JPG, PNG, WEBP.';
            } else {
                // بررسی سایز (مثلا حداکثر 2 مگابایت)
                if ($file['size'] > 2 * 1024 * 1024) {
                    $errors[] = 'حجم فایل نباید بیشتر از 2 مگابایت باشد.';
                } else {
                    // آپلود به وردپرس
                    require_once(ABSPATH . 'wp-admin/includes/image.php');
                    require_once(ABSPATH . 'wp-admin/includes/file.php');
                    require_once(ABSPATH . 'wp-admin/includes/media.php');

                    $attachment_id = media_handle_upload($avatar_name, 0);

                    if (is_wp_error($attachment_id)) {
                        $errors[] = 'خطا در آپلود فایل: ' . $attachment_id->get_error_message();
                    } else {
                        // دریافت URL تصویر
                        $attachment_url = wp_get_attachment_url($attachment_id);
                        $old_avatar_id = get_option($option_name);
                        if ($old_avatar_id) {
                            wp_delete_attachment($old_avatar_id, true); // حذف فایل قبلی
                        }

// بعد از آپلود جدید:
                        update_option($option_name, $attachment_id);
                    }
                }
            }
        }
        return $errors;
    }


    private function handleComparePlayers()
    {
        $player1 = isset($_POST['cmp_home_player1']) ? intval($_POST['cmp_home_player1']) : 0;
        $player2 = isset($_POST['cmp_home_player2']) ? intval($_POST['cmp_home_player2']) : 0;

        // اعتبارسنجی
        $errors = array();

        if ($player1 <= 0) {
            $errors[] = 'لطفاً بازیکن اول را انتخاب کنید.';
        }

        if ($player2 <= 0) {
            $errors[] = 'لطفاً بازیکن دوم را انتخاب کنید.';
        }

        if ($player1 == $player2 && $player1 > 0) {
            $errors[] = 'بازیکن اول و دوم نمی‌توانند یکسان باشند.';
        }

        if (!empty($errors)) {
            set_transient('cmp_save_errors', $errors, 30);
        }else
        {
            // ذخیره در تنظیمات وردپرس
            update_option('cmp_home_player1', $player1);
            update_option('cmp_home_player2', $player2);
            set_transient('cmp_save_success', true, 30);
        }
    }

    private function getComparePlayers()
    {
        // دریافت مقادیر ذخیره شده
        $saved_player1 = get_option('cmp_home_player1', 0);
        $saved_player2 = get_option('cmp_home_player2', 0);

        $notice = $this->getNotice('cmp_save_errors','cmp_save_success');

        return [
            'success'    => $notice['success'],
            'errors'     => $notice['errors'],
            'player1'        => $saved_player1,
            'player2'        => $saved_player2
        ];
    }


    /**
     * دریافت و بازسازی داده‌های رنکینگ برای نمایش در فرم
     *
     * @return array ساختار درختی شامل بازیکنان، تعداد رنک‌ها و وضعیت خطاها/موفقیت‌ها
     */
    public function getDataRanking()
    {
        // ۱. تعریف لیست تمام ورزش‌ها و جنسیت‌ها (باید با لیست در View یکی باشد)
        $ranking_types = rankingModel::$ranking_types_manual;

        $result = [
            'players' => [], // لیست تمام بازیکنان برای پر کردن Selectها
            'rankingData' => [] // داده‌های اصلی رنکینگ
        ];

        // ۲. دریافت تمام بازیکنان سیستم برای پر کردن لیست انتخاب (Select)
        $all_players = get_users(['fields' => ['ID', 'display_name']]);
        foreach ($all_players as $player) {
            $result['players'][] = $player;
        }

        // ۳. پیمایش انواع رنکینگ برای ساختن ساختار درختی
        foreach ($ranking_types as $slug ) {
            $parts = explode('_', $slug);
            $sport = $parts[0];
            $gender = $parts[1];




            if (count($parts) == 2)
            {
                $meta_key     = "mo_ranking_{$sport}_{$gender}";
                $response = $this->get_ranking($meta_key);
                // ۴. پر کردن آرایه نهایی با ساختار مورد نیاز View
                // ما می‌خواهیم ساختار به این شکل باشد: $data['rankingData'][gender][sport]
                $result['rankingData'][$gender][$sport]['adult'] = [
                    'max_rank'       => max($response['max_rank_found'], 1), // حداقل 1 ردیف نمایش بده
                    'saved_rankings' => $response['saved_rankings'],
                    'errors'         => get_transient('mo_ranking_errors_'.$slug) ?: [],
                    'success'        => get_transient('mo_ranking_success_'.$slug) ?: false,
                ];
            }else if (count($parts) == 3)
            {
                $meta_key_u21 = "mo_ranking_{$sport}_{$gender}_u21";
                $response = $this->get_ranking($meta_key_u21);

                // ۴. پر کردن آرایه نهایی با ساختار مورد نیاز View
                // ما می‌خواهیم ساختار به این شکل باشد: $data['rankingData'][gender][sport]
                $result['rankingData'][$gender][$sport]['u21'] = [
                    'max_rank'       => max($response['max_rank_found'], 1), // حداقل 1 ردیف نمایش بده
                    'saved_rankings' => $response['saved_rankings'],
                    'errors'         => get_transient('mo_ranking_errors_'.$slug) ?: [],
                    'success'        => get_transient('mo_ranking_success_'.$slug) ?: false,
                ];
            }




            delete_transient('mo_ranking_errors_'.$slug);
            delete_transient('mo_ranking_success_'.$slug);
        }

        return $result;
    }

    public function get_ranking($meta_key)
    {
        // پیدا کردن تمام کاربرانی که برای این ورزش و جنسیت رنک دارند
        $meta_query = [
            [
                'key'     => $meta_key,
                'compare' => 'EXISTS',
            ],
        ];
        $users_with_rank = get_users(['meta_query' => $meta_query, 'fields' => ['ID']]);

        // ساختار ردیف‌ها برای این دسته
        $saved_rankings = [];
        $max_rank_found = 0;

        foreach ($users_with_rank as $user) {
            $rank = (int) get_user_meta($user->ID, $meta_key, true);
            if ($rank > 0) {
                // ذخیره بازیکن در رتبه خودش (ساختار: $saved_rankings[rank_number][] = player_id)
                $saved_rankings[$rank][] = $user->ID;
                if ($rank > $max_rank_found) {
                    $max_rank_found = $rank;
                }

            }
        }
        return [
            'max_rank_found' => $max_rank_found,
            'saved_rankings' => $saved_rankings
        ];
    }

    public function handleSaveRanking($type)
    {
        // 1. دریافت داده‌ها و بررسی وجود
        if (!isset($_POST[$type]) || !is_array($_POST[$type])) {
            return; // اگر داده‌ای نیامده، کاری نکن
        }

        // 2. تعیین کلید متا
        $parts = explode('_', $type);
        $rankings = $this->inputs[$type];
        $array = $rankings;
        $errors = [];
        $result = array_reduce(array_keys($array), function($carry, $key) use ($array,&$errors) {
            $val = $array[$key][0];

            // چک می‌کنیم آیا این مقدار در مقادیر آرایه نتیجه (carry) وجود دارد یا خیر
            $exists = false;
            foreach ($carry as $item) {
                if ($item[0] === $val) {
                    $exists = true;
                    $userName = (new user())->get_user_display_name($val);
                    $errors[] = "خطا: بازیکن  {$userName} در رنکینگ‌های سطح بالاتر موجود است.";
                    break;
                }
            }

            if (!$exists) {
                $carry[$key] = $array[$key];
            }

            return $carry;
        }, []);
        $rankings = $result;
        // فرض بر این است که فرمت همیشه sport_gender است. اگر فرمت متفاوت است، این بخش را اصلاح کنید.
        if (count($parts) < 2) {
            return;
        }
        $gender = $parts[1];
        $sport  = $parts[0];
        if (count($parts) == 2)
        {
            //  تعیین کلید متا برای ذخیره در دیتابیس (مطابق استراتژی قبلی)
            // این کلید برای هر ترکیب جنسیت و ورزش منحصربه‌فرد است
            $meta_key = "mo_ranking_{$sport}_{$gender}";
        }elseif(count($parts) == 3)
        {
            $meta_key = "mo_ranking_{$sport}_{$gender}_u21";
        }

        //  منطق پاکسازی و ذخیره‌سازی
        // ابتدا تمام بازیکنانی که در این دسته (مثلاً هی بال آقا) رنک داشتند را پیدا می‌کنیم
        // تا اگر در رنکینگ جدید حذف شده‌اند، رنک قبلی‌شان پاک شود.
        $all_ranked_users = get_users([
            'meta_key' => $meta_key,
            'fields'   => ['ID']
        ]);

        foreach ($all_ranked_users as $user)
        {
            delete_user_meta($user->ID, $meta_key);
        }
        foreach ($rankings as $rank => $ranking)
        {
            foreach ($ranking as $player_id)
            {
                update_user_meta($player_id, $meta_key, $rank);
            }
        }

        // ۶. مدیریت پیام‌ها و ذخیره در Transient برای نمایش در صفحه بعد
        if (empty($errors)) {
            set_transient('mo_ranking_success_'.$type, true, 30);
        }


        if (!empty($errors)) {
            set_transient('mo_ranking_errors_'.$type, $errors, 30);
        }
    }



    private function handleSmsPanelSubmit(): void
    {
        $data['userName'] = $_POST['AS-sms-panel-username'];
        $data['password'] = $_POST['AS-sms-panel-password'];
        $data['smsPanel'] = $_POST['AS-sms-panel'];
        $data['opt']      = $_POST['opt'];

        $errors = SmsPanelValidator::validate($data);
        if (empty($errors))
        {
            $this->repository->save([
                'AS_sms_username' => $data['userName'],
                'AS_sms_password' => $data['password'],
                'AS_sms_active_gatway' => $data['smsPanel']
            ]);

            $this->repository->save($data['opt']);

            $this->notice->set_notice('success','تغییرات با موفقیت ثبت شد.',"success") ;
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }

    private function handlePageSubmit()
    {
        $as_page = isset($_POST['as_page']) ? $_POST['as_page'] : '';
        $data['selected_page_id'] = isset($_POST['page_id']) ? intval($_POST['page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
             update_option($as_page, $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }

    private function handleGamesMatchPageSubmit()
    {
        $data['selected_page_id'] = isset($_POST['as_games_match_page_id']) ? intval($_POST['as_games_match_page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
            update_option('as_games_match_page_id', $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }
    private function handlePlayerGameDetailsIdSubmit()
    {
        $data['selected_page_id'] = isset($_POST['as_player_game_details_page_id']) ? intval($_POST['as_player_game_details_page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
            update_option('as_player_game_details_page_id', $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }
    private function handlePlayerSinglePageIdSubmit() : void
    {
        $data['selected_page_id'] = isset($_POST['as_player_single_page_id']) ? intval($_POST['as_player_single_page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
            update_option('as_player_single_page_id', $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }

    private function handleOtherGamesPrintPageSubmit() : void
    {
        $data['selected_page_id'] = isset($_POST['other_games_print_page_id']) ? intval($_POST['other_games_print_page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
            update_option('as_other_games_print_page_id', $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }
    private function handleSnookerPrintPageSubmit() : void
    {
        $data['selected_page_id'] = isset($_POST['snooker_print_page_id']) ? intval($_POST['snooker_print_page_id']) : 0;
        $errors                   = $this->selectedPageIdValidate($data);
        if (empty($errors))
        {
            update_option('as_snooker_print_page_id', $data['selected_page_id']);

            // می‌توانید یک پیام موفقیت هم برای نمایش در ویو آماده کنید
            $data['display_notice'] = "تنظیمات با موفقیت بروزرسانی شد.";
        }
        else
        {
            foreach ($errors as $key=>$error)
            {
                $this->notice->set_notice($key,$error,"error") ;
            }
        }
    }

    private function selectedPageIdValidate($data)
    {
        $errors                      = [];
        $page_id                     = $data['selected_page_id'];

        if ($page_id <= 0) {
            $errors['selected_page_id'] = "لطفاً یک برگه را انتخاب کنید.";
        }
        // ۳. بررسی معتبر بودن ID در دیتابیس وردپرس
        elseif (get_post_type($page_id) !== 'page') {
            $errors['selected_page_id'] = 'برگه انتخاب شده معتبر نیست یا وجود ندارد.';
        }
        return $errors;
    }

    public function check_dependencies(){


        if (! class_exists( 'ACF' ) ) {
            $this->notice->set_notice("dependencies","
               پلاگین acf یا advance_custom_fields  برای درست کار کردن این پلاگین الزامی است ان را از لینک زیر نصب و فعال کنید تا این پیام را نبینید
               </br>
               افزونه را از لینک زیر نصب کنید 
               <a href='https://wordpress.org/plugins/advanced-custom-fields/'>acf advanced costume fields</a> 
","error") ;

        }
    }


    public function get_test_list() {
        // گرفتن لیست همه آزمون‌ها
        $args = [
            'post_type'      => 'mo_test',
            'posts_per_page' => -1,
            'post_status'    => 'publish',
            'orderby'        => 'title',
            'order'          => 'ASC',
            'fields'         => 'ids',
        ];
        $tests = get_posts($args);

        $tests_list = [];
        foreach ($tests as $test_id) {
            $tests_list[$test_id] = get_the_title($test_id);
        }
        $this->tests_list = $tests_list;
    }


}