<?php

namespace App\controller;

use App\model\mo_automatic_match_time;
use App\model\user;
use AsInc\Helper;

class automatic_match_time extends dashboard
{

    public $title = "ثبت اتوماتیک زمان مسابقات";
    public $matchTimeModel;
    public $user;
    protected $formData = [];

    public function __construct()
    {
        Parent::__construct();
        $this->user = user::get_instance();
        $this->matchTimeModel = new mo_automatic_match_time();

    }
    public function index()
    {
        if(isset($this->inputs["insertmatch"])){

            $this->handleFormSubmission();
        }

        $page = isset($_GET['page_num']) ? max(1, intval($_GET['page_num'])) : 1;

        $userMatchesData = $this->getUserMatches($page, 5);
        $this->render_view('automatic_match_time',[
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "title"          => $this->title,
            "matches"        => $userMatchesData['matches'],
        ]);
    }

    public function getUserMatches($page = 1, $perPage = 5)
    {
        $userId = get_current_user_id();
        if (!$userId) {
            return ['matches' => [], 'pagination' => []];
        }

        $offset = ($page - 1) * $perPage;

        // گرفتن کل تعداد مسابقات کاربر
        $totalMatches = (int) wp_count_posts('mo_match')->publish;

        // گرفتن مسابقات کاربر با WP_Query
        $args = [
            'post_type'      => 'mo_match',
            'author'         => $userId,
            'posts_per_page' => $perPage,
            'offset'         => $offset,
            'orderby'        => 'date',
            'order'          => 'DESC',
        ];

        $query = new \WP_Query($args);
        $matches = [];

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $postId = get_the_ID();

                $status = get_post_meta($postId, 'mo_match_status', true);
               if($status == 'create_loser_table' || $status == 'table_created')
               {
                   $matches[] = [
                       'title' => get_the_title(),
                       'ID' => get_the_ID(),
                       'competition_date' => get_post_meta($postId, 'competition_date', true),
                       'competition_type' => get_post_meta($postId, 'competition_type', true),
                       'mo_match_status' => $status,
                       'organizer_display_match_player_registered_link' => Helper::route("org_dis_player")."&match_id=$postId",
                       'organizer_display_games' => Helper::route("org_display_games")."&match_id=$postId",
                   ];
               }
            }
            wp_reset_postdata();
        }

        // صفحه بندی
        $pagination = $this->paginate($totalMatches, $perPage, $page);

        return ['matches' => $matches, 'pagination' => $pagination];
    }

    public function paginate($totalItems, $perPage, $currentPage)
    {
        $totalPages = (int) ceil($totalItems / $perPage);
        $currentPage = max(1, min($currentPage, $totalPages));

        return [
            'totalPages' => $totalPages,
            'currentPage' => $currentPage,
            'hasPrev' => $currentPage > 1,
            'hasNext' => $currentPage < $totalPages,
            'prevPage' => $currentPage > 1 ? $currentPage - 1 : null,
            'nextPage' => $currentPage < $totalPages ? $currentPage + 1 : null,
        ];
    }

    public function handleFormSubmission()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }


        // دریافت داده‌ها و پاکسازی اولیه
        $inputs = [
            'competition_table_count' => isset($this->inputs['competition_table_count']) ? intval($this->inputs['competition_table_count']) : 1,
            'competition_id'          => isset($this->inputs['competition_id']) ? intval($this->inputs['competition_id']) : 0,
            'competition_duration'    => isset($this->inputs['competition_duration']) ? intval($this->inputs['competition_duration']) : 1,
            'start_date'              => isset($this->inputs['start_date']) ? sanitize_text_field($this->inputs['start_date']) : '',
            'end_date'                => isset($this->inputs['end_date']) ? sanitize_text_field($this->inputs['end_date']) : '',
            'start_time'              => isset($this->inputs['start_time']) && is_array($this->inputs['start_time'])
                ? array_map('sanitize_text_field', $this->inputs['start_time'])
                : [],
            'end_time'                => isset($this->inputs['end_time']) && is_array($this->inputs['end_time'])
                ? array_map('sanitize_text_field', $this->inputs['end_time'])
                : [],
        ];

        $this->formData = $inputs ;
        // اعتبارسنجی داده‌ها
        $validationResult = $this->validateCompetitionData($inputs);

        if ($validationResult !== true) {

            return;
        }

        // ثبت مسابقه
        $this->saveCompetition($inputs);


    }

    /**
     * اعتبارسنجی داده‌های فرم
     * @param array $inputs
     * @return true|array  // true اگر معتبر بود، آرایه خطاها اگر نامعتبر بود
     */
    protected function validateCompetitionData(array $inputs)
    {
        $errors = [];

        // نام مسابقه الزامی
        if (empty($inputs['competition_id'])) {
            $errors[] = 'نام مسابقه الزامی است.';
        }

        // ایدی مسابقه: باید یک ID معتبر از مسابقات باشد
        $matches = $this->getMatches();
        if (!array_key_exists($inputs['competition_id'], $matches)) {
            $errors[] = 'سرداور انتخاب شده معتبر نیست.';
        }

        // تعداد داوران: حداقل 1
        if ($inputs['referee_count'] < 1) {
            $errors[] = 'تعداد داوران باید حداقل 1 باشد.';
        }

        // نوع رشته مسابقه: فقط مقادیر مجاز
        $valid_types = [
            'sportSnooker' => 'اسنوکر',
            'sportFoosball' => 'فوتبال دستی',
            'sportHibal' => 'هیبال',
            'pocket' => 'پاکت',
        ];
        if (!in_array($inputs['competition_type'], array_keys($valid_types))) {
            //$errors[] = 'نوع رشته مسابقه معتبر نیست.';
        }

        // هزینه شرکت در مسابقه: پیشفرض 0 و غیر منفی
        if ($inputs['competition_cost'] < 0) {
            $errors[] = 'هزینه شرکت در مسابقه نمی‌تواند منفی باشد.';
        }

        // تعداد شرکت کنندگان: حداقل 2 و حداکثر 512
        if ($inputs['participants_count'] < 2 || $inputs['participants_count'] > 512) {
            $errors[] = 'تعداد شرکت کنندگان باید بین 2 تا 512 باشد.';
        }

        $errindex=1 ;
        foreach ($errors as $error) {
            $this->notice->set_notice('add_match_error'.$errindex , $error, 'error');
            $errindex++;
        }

        return empty($errors) ? true : $errors;
    }

    /**
     * گرفتن لیست داورها به صورت آرایه id => "نام و نام خانوادگی"
     * @return array
     */
    protected function getMatches()
    {
        $posts = get_posts([
            'post_type'   => 'mo_match',
            'numberposts' => -1, // همه پست‌ها
//            'meta_query'  => [
//                'relation' => 'OR', // یکی از این متاها وجود داشته باشد
//                [
//                    'key'     => 'table_created',
//                    'compare' => 'EXISTS',
//                ],
//                [
//                    'key'     => 'create_loser_table',
//                    'compare' => 'EXISTS',
//                ]
//            ],
            'orderby' => 'ID',
            'order'   => 'ASC',
        ]);

        $results = [];

        foreach ($posts as $post) {
            $results[] = [
                'post_id'            => $post->ID,
                'table_created'      => get_post_meta($post->ID, 'table_created', true),
                'create_loser_table' => get_post_meta($post->ID, 'create_loser_table', true),
            ];
        }

        var_dump($results);

        $posts = get_posts([
            'post_type'   => 'mo_match',
            'order'       => 'ASC',
            'meta_query'  => [
                'relation' => 'OR', // یکی از این متاها وجود داشته باشد
                [
                    'key'     => 'table_created',
                    'compare' => 'EXISTS',
                ],
                [
                    'key'     => 'create_loser_table',
                    'compare' => 'EXISTS',
                ]
            ],
            'numberposts' => -1, // همه پست‌ها
        ]);
        var_dump($posts);



        $matches = [];
        foreach ($posts as $post) {
            $matches[$post->ID] = trim($post->post_title);
        }
        return $matches;
    }

}