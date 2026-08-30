<?php

namespace App\controller;

use App\model\user;
use AsInc\Helper;

class dashboard extends controller
{
    protected array $user_role_permissions = [
        "home" => ["mo_player", "mo_organizer", "mo_Headmaster", "mo_referee", "subscriber"],
        "compeletion" => ["mo_player", "mo_organizer", "mo_Headmaster", "mo_referee", "subscriber"],

        "addMatch" => ["mo_organizer"],
        "stream"   => ["mo_Headmaster"],
        "automatic_match_time" => ["mo_organizer"],

        "playerHome" => ["mo_player"],
        "payment" => ["mo_player"],

        "home_organizer" => ["mo_organizer"],
        "org_dis_player" => ["mo_organizer"],
        "org_elimination_table" => ["mo_organizer"],
        "org_create_round_1" => ["mo_organizer"],
        "org_display_games" => ["mo_organizer"],
        "org_compelete_game_data" => ["mo_organizer"],



        "referee_display_match" => ["mo_referee"],
        "rfe_display_games" => ["mo_referee"],
        "rfe_compelete_game_data" => ["mo_referee"],
        "rfe_display_games_judge" => ["mo_referee"],
        "rfe_display_frames" => ["mo_referee"],
        "rfe_judge_game_board" => ["mo_referee"],
    ];

    public $user;
    public $current_user_roles; // نقش‌های کاربر فعلی
    public $current_route; // روت فعلی
    public $is_admin; // آیا ادمین است؟

    public function __construct()
    {
        $this->user = user::get_instance();

        parent::__construct();

        if (!is_user_logged_in()) {
            wp_redirect(wp_login_url(Helper::get_current_route()));
            exit();
        }

        // تنظیم نقش‌ها و روت فعلی
        $current_user = wp_get_current_user();
        $this->current_user_roles = (array) $current_user->roles;
        $this->current_route = Helper::current_route_slug() ?: ($_GET["mehr_panel_param"] ?? "home"); // fallback به home
        $this->is_admin = in_array('administrator', $this->current_user_roles);

        if (!$this->check_information_compeleted() && $this->current_route != "compeletion") {
            wp_redirect(Helper::route("compeletion"));
            exit;
        }

        $this->check_user_permission();
    }

    protected function check_information_compeleted()
    {
        $user_status = get_user_meta($this->user->user_id(), "mo_user_status", true);
        return $user_status == "accept";
    }

    protected function render_view($view,  $data=[],$layout=1) {
        $route  = $view ;
        $data["menu"] = $this->get_menu_data() ;
        $data["user_avatar"] =   $this->user->get_avatar_url()?  $this->user->get_avatar_url() :  Helper::getAvatar('default_avatar_attachment_id') ;
        $data["display_user_name"] =   $this->user->get_current_user_display_name() ;
        if($layout==1){
            include_once AS_DIR_VIEW."layout.php" ;
        }else{
            include_once AS_DIR_VIEW."$view.php" ;
        }

    }
    public function check_user_permission()
    {
        if ($this->is_admin) {
            return true; // ادمین همه دسترسی‌ها را دارد
        }

        if (isset($this->user_role_permissions[$this->current_route])) {
            $allowed_roles = $this->user_role_permissions[$this->current_route];
            $has_permission = false;

            foreach ($this->current_user_roles as $role) {
                if (in_array($role, $allowed_roles)) {
                    $has_permission = true;
                    break;
                }
            }

            if (!$has_permission) {
                wp_die("This user doesn't have permission.");
            }
        }

        return true;
    }

    /**
     * تولید آرایه داده‌های منو sidebar بر اساس نقش کاربر و روت فعلی
     * @return array آرایه ساختار منو (sections + links)
     */
    public function get_menu_data()
    {
        $current_route = $this->current_route;
        $user_roles = $this->current_user_roles;
        $is_admin = $this->is_admin;

        // تابع کمکی برای چک کردن active بودن روت
        $is_active_route = function ($route) use ($current_route) {
            return $route === $current_route;
        };

        // تابع کمکی برای چک کردن مجوز لینک
        $has_permission = function ($route) use ($user_roles, $is_admin) {
            if ($is_admin) return true;
            if (!isset($this->user_role_permissions[$route])) return false;
            return !empty(array_intersect($user_roles, $this->user_role_permissions[$route]));
        };

        // آرایه اصلی منو
        $menu = [];

        // 1. بخش عمومی (همیشه نمایش)
        $general_active = in_array($current_route, ['home', 'compeletion']);
        $menu[] = [
            'title' => 'عمومی',
            'icon' => 'fa fa-dashboard',
            'active' => $general_active,
            'open' => $general_active,
            'links' => []
        ];
        // لینک‌های عمومی
        $general_links = [
            ['route' => 'home', 'title' => 'صفحه اصلی'],
            ['route' => 'compeletion', 'title' => 'تکمیل اطلاعات']
        ];
        foreach ($general_links as $link_data) {
            $route = $link_data['route'];
            if ($has_permission($route)) {
                $menu[0]['links'][] = [
                    'route' => $route,
                    'title' => $link_data['title'],
                    'active' => $is_active_route($route),
                    'url' => Helper::route($route),
                    'show' => true
                ];
            }
        }

        // 2. بخش برگزار کننده (Organizer)
        if ($is_admin || in_array('mo_organizer', $user_roles)) {
            $organizer_active = in_array($current_route, ['automatic_match_time','home_organizer', 'org_dis_player', 'org_elimination_table', 'org_create_round_1', 'org_display_games', 'org_compelete_game_data', 'addMatch']);
            $menu[] = [
                'title' => 'برگزار کننده',
                'icon' => 'fa fa-dashboard',
                'active' => $organizer_active,
                'open' => $organizer_active,
                'links' => []
            ];
            $organizer_links = [
                //['route' => 'home_organizer', 'title' => 'صفحه اصلی'],
                //['route' => 'org_dis_player', 'title' => 'نمایش بازیکنان'],
                //['route' => 'org_elimination_table', 'title' => 'جدول حذف'],
                //['route' => 'org_create_round_1', 'title' => 'ایجاد دور'],
                //['route' => 'org_display_games', 'title' => 'نمایش بازی‌ها'],
                //['route' => 'org_compelete_game_data', 'title' => 'تکمیل داده‌های بازی'],
                ['route' => 'addMatch', 'title' => 'مدیریت مسابقات'],
            ];
            $section_index = count($menu) - 1;
            foreach ($organizer_links as $link_data) {
                $route = $link_data['route'];
                if ($has_permission($route)) {
                    $menu[$section_index]['links'][] = [
                        'route' => $route,
                        'title' => $link_data['title'],
                        'active' => $is_active_route($route),
                        'url' => Helper::route($route),
                        'show' => true
                    ];
                }
            }
            // اگر لینک‌ها خالی باشه، بخش رو حذف کن (اختیاری)
            if (empty($menu[$section_index]['links'])) {
                array_pop($menu);
            }
        }

        // 3. بخش بازیکن (Player)
        if ($is_admin || in_array('mo_player', $user_roles)) {
            $player_active = in_array($current_route, ['playerHome', 'payment']);
            $menu[] = [
                'title' => 'بازیکن',
                'icon' => 'fa fa-dashboard',
                'active' => $player_active,
                'open' => $player_active,
                'links' => []
            ];
            $player_links = [
                ['route' => 'playerHome', 'title' => 'صفحه اصلی بازیکن'],
                //['route' => 'payment', 'title' => 'پرداخت']
            ];
            $section_index = count($menu) - 1;
            foreach ($player_links as $link_data) {
                $route = $link_data['route'];
                if ($has_permission($route)) {
                    $menu[$section_index]['links'][] = [
                        'route' => $route,
                        'title' => $link_data['title'],
                        'active' => $is_active_route($route),
                        'url' => Helper::route($route),
                        'show' => true
                    ];
                }
            }
            if (empty($menu[$section_index]['links'])) {
                array_pop($menu);
            }
        }

        // 4. بخش داور (Referee/Headmaster)
        if (($is_admin || in_array('mo_Headmaster', $user_roles)) || ($is_admin || in_array('mo_referee', $user_roles))) {
            $referee_active = in_array($current_route, array_merge(['home_Headmaster', 'home_referee'], array_keys(array_filter($this->user_role_permissions, function($roles) use ($user_roles, $is_admin) {
                if ($is_admin) return true;
                return !empty(array_intersect($user_roles, $roles));
            }, ARRAY_FILTER_USE_BOTH))));
            $menu[] = [
                'title' => 'داور',
                'icon' => 'fa fa-dashboard',
                'active' => $referee_active,
                'open' => $referee_active,
                'links' => []
            ];
            $referee_links = [
                //['route' => 'home_Headmaster', 'title' => 'صفحه اصلی headmaster'],
                //['route' => 'home_referee', 'title' => 'صفحه اصلی referee'],
                ['route' => 'referee_display_match', 'title' => 'سرداوری'],
                //['route' => 'rfe_display_games', 'title' => 'نمایش بازی‌ها'],
                //['route' => 'rfe_compelete_game_data', 'title' => 'تکمیل داده‌های بازی'],
                ['route' => 'rfe_display_games_judge', 'title' => 'قضاوت بازی ها'],
                //['route' => 'rfe_display_frames', 'title' => 'نمایش فریم‌ها'],
                //['route' => 'rfe_judge_game_board', 'title' => 'تابلوی قضاوت بازی']
            ];
            $section_index = count($menu) - 1;
            foreach ($referee_links as $link_data) {
                $route = $link_data['route'];
                if ($has_permission($route)) {
                    $menu[$section_index]['links'][] = [
                        'route' => $route,
                        'title' => $link_data['title'],
                        'active' => $is_active_route($route),
                        'url' => Helper::route($route),
                        'show' => true
                    ];
                }
            }
            if (empty($menu[$section_index]['links'])) {
                array_pop($menu);
            }
        }

        if ($is_admin) {

            $menu[] = [
                'title' =>  'مدیریت استریم ها',
                'icon' => 'fa fa-link',
                'active' => false,
                'open' => false,
                'links' => [
                    [
                        'route' => 'stream',
                        'title' => 'نمایش نتیجه زنده',
                        'active' => false,
                        'url' => Helper::route('stream'),
                        'show' => true
                    ]
                ]
            ];
        }

        // 5. لینک خروج (همیشه، به عنوان بخش جدا بدون treeview)
        $menu[] = [
            'title' => 'خروج',
            'icon' => 'fa fa-sign-out',
            'active' => false,
            'open' => false,
            'links' => [
                [
                    'route' => 'exit',
                    'title' => 'خروج',
                    'active' => false,
                    'url' => wp_logout_url(get_home_url()),
                    'show' => true
                ]
            ]
        ];

        return $menu;
    }

    // مثال: در متد index (یا هر متد رندر ویو) این رو فراخوانی کنید
    public function index() // یا هر متد دیگه‌ای
    {
        $current_user = wp_get_current_user();
        $data = [
            'menu' => $this->get_menu_data(), // آرایه منو
            'user_avatar' => get_avatar_url($current_user->ID, ['size' => 160]), // یا از مدل user بگیرید
            'display_user_name' => $current_user->display_name
        ];

        // رندر ویو با پاس دادن $data
        $this->view('your_dashboard_view', $data); // فرض بر اینه که متد view دارید
    }
}
