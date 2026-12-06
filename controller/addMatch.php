<?php

namespace App\controller;

use App\handler\NewsHandler;
use App\model\mo_automatic_match_time;
use App\model\mo_news;
use App\model\round1MatchesModel;
use App\model\user;
use App\model\mo_match;
use AsInc\Helper;
use WP_Error;

class addMatch extends dashboard
{
    public $title = "افزودن مسابقه";
    public $user;
    public $matchModel;
    protected $formData = [];
    public function __construct()
    {
        parent::__construct();
        $this->user = user::get_instance();
        $this->matchModel = new mo_match();

    }

    public function index()
    {
        if(isset($this->inputs["insertmatch"])){

            $this->handleFormSubmission();
        }
        // گرفتن لیست داورها (کاربران با نقش mo_referee)
        $referees = $this->getReferees();
        $page = isset($_GET['page_num']) ? max(1, intval($_GET['page_num'])) : 1;
        $search = isset($this->inputs['search'])
            ? sanitize_text_field($this->inputs['search'])
            : '';

        $userMatchesData = $this->getUserMatches($page, 5, $search);
        $ids = array_column($userMatchesData['matches'], 'ID');

        $gameSchedule = $this->mapMatchIdsWithStatusAndLinks($ids);

        $terms = $this->get_terms();
        $this->render_view("add_match", [
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ? $this->user->get_avatar_url() :  Helper::getAvatar('default_avatar_attachment_id'),
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "referees" => $referees,
            "formData" => $this->formData, // ارسال داده‌های فرم به ویو
            "matches" => $userMatchesData['matches'],
            "pagination" => $userMatchesData['pagination'],
            "search" => $search,
            "gameSchedule" => $gameSchedule,
            'terms'     => $terms
        ]);
    }

    public function get_terms()
    {
        $taxonomies = ['gender', 'competition_type'];
        $terms = $this->matchModel->get_terms($taxonomies);
        return $terms;
    }

    public function mapMatchIdsWithStatusAndLinks($ids)
    {
        $model  = new round1MatchesModel();
//        $model  = new mo_automatic_match_time();
        $existing = $model->idsExistInTable($ids);
        // تبدیل به int
        $existing = array_map('intval', $existing);

        // خروجی نهایی
        $result = [];

        foreach ($ids as $id) {
            $id = intval($id);
            $result[$id]['status'] = in_array($id, $existing);
            $result[$id]['organizer_display_games'] =  Helper::route("automatic_match_time")."&match_id=" . $id;
        }

        return $result;
    }

    /**
     * گرفتن لیست داورها به صورت آرایه id => "نام و نام خانوادگی"
     * @return array
     */
    protected function getReferees()
    {
        $users = get_users([
            'role' => 'mo_referee',
            'orderby' => 'display_name',
            'order' => 'ASC',
        ]);

        $referees = [];
        foreach ($users as $user) {
            $referees[$user->ID] = trim($user->first_name . ' ' . $user->last_name) ?: $user->display_name;
        }
        return $referees;
    }

    /**
     * پردازش ارسال فرم ثبت مسابقه
     */
    public function handleFormSubmission()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }
        // دریافت داده‌ها و پاکسازی اولیه
        $inputs = [
            'competition_name' => isset($this->inputs['competition_name']) ? sanitize_text_field($this->inputs['competition_name']) : '',
            'competition_date' => isset($this->inputs['competition_date']) ? sanitize_text_field($this->inputs['competition_date']) : '',
            'head_referee' => isset($this->inputs['referee']) ? intval($this->inputs['referee']) : 0,
            'referee_count' => isset($this->inputs['referee_count']) ? intval($this->inputs['referee_count']) : 1,
            'no_referee_restriction' => isset($this->inputs['no_referee_restriction']) ? 1 : 0,
            'competition_type' => isset($this->inputs['competition_type']) ? sanitize_text_field($this->inputs['competition_type']) : '',
            'knockout_table_type' => isset($this->inputs['knockout_table_type']) ? sanitize_text_field($this->inputs['knockout_table_type']) : '',
            'competition_cost' => isset($this->inputs['competition_cost']) ? intval($this->inputs['competition_cost']) : 0,
            'participants_count' => isset($this->inputs['participants_count']) ? intval($this->inputs['participants_count']) : 2,
            'framesPerGame' => isset($this->inputs['framesPerGame']) ? intval($this->inputs['framesPerGame']) : 11,
            'competition_category' => isset($this->inputs['competition_category']) ? intval($this->inputs['competition_category']) : 2,
            'gender' => isset($this->inputs['gender']) ? intval($this->inputs['gender']) : 0,
            'competitionRules' => isset($_POST['competitionRules']) ? $_POST['competitionRules'] : '',
            'league_type' => isset($this->inputs['league_type']) ? sanitize_text_field($this->inputs['league_type']) : 'single',
        ];

        if ($inputs['framesPerGame'] < 1) {
            $inputs['framesPerGame'] = 11;
        }

        $this->formData = $inputs ;
        // اعتبارسنجی داده‌ها
        $validationResult = $this->validateCompetitionData($inputs);

        if ($validationResult !== true) {

            return;
        }

        // ثبت مسابقه
        $this->saveCompetition($inputs);


    }

    public function is_match_after_start($match_id){
       return $this->matchModel->is_match_after_start($match_id) ;
    }
    public function is_match_after_accept($match_id){
       return $this->matchModel->is_match_after_accept($match_id) ;
    }

    public function is_match_compelet_winner_table($match_id){
        return $this->matchModel->is_match_compelet_winner_table($match_id) ;
    }
    public function is_match_after_compelet_winner_table($match_id){
        return $this->matchModel->is_match_after_compelet_winner_table($match_id) ;
    }

    public function is_match_after_create_table($match_id){
        return $this->matchModel->is_match_after_table_created($match_id) ;
    }


    public function is_term_id_exists(array $tax_array,$key, int $id_to_check): bool
    {
        if (!isset($tax_array[$key]) || !is_array($tax_array[$key])) {
            return false;
        }

        foreach ($tax_array[$key] as $item) {
            if (isset($item['id']) && $item['id'] === $id_to_check) {
                return true;
            }
        }

        return false;
    }

    /**
     * اعتبارسنجی داده‌های فرم مسابقه
     * @param array $inputs
     * @return true|array  // true اگر معتبر بود، آرایه خطاها اگر نامعتبر بود
     */
    protected function validateCompetitionData(array $inputs)
    {
        $errors = [];



// اگه نوع مسابقه لیگ بود، league_type باید single یا double باشه
        if (in_array($inputs['knockout_table_type'], ['league', 'leagueTeam'], true)) {
            if (!in_array($inputs['league_type'], ['single', 'double'], true)) {
                $errors[] = 'فرمت لیگ انتخاب‌شده معتبر نیست.';
            }
        }

        // نام مسابقه الزامی
        if (empty($inputs['competition_name'])) {
            $errors[] = 'نام مسابقه الزامی است.';
        }

        // سرداور: باید یک ID معتبر از داورها باشد
        $terms = $this->get_terms();
        if (!$this->is_term_id_exists($terms,'gender',$inputs['gender'])) {
            $errors[] = 'جنسیت انتخاب شده معتبر نیست.';
        }

        if (!$this->is_term_id_exists($terms,'competition_type',$inputs['competition_category'])) {
            $errors[] = 'نوع مسابقه انتخاب شده معتبر نیست.';
        }

        // سرداور: باید یک ID معتبر از داورها باشد
        $referees = $this->getReferees();
        if (!array_key_exists($inputs['head_referee'], $referees)) {
            $errors[] = 'سرداور انتخاب شده معتبر نیست.';
        }



        // تعداد داوران: حداقل 1
        if ($inputs['referee_count'] < 1) {
            $errors[] = 'تعداد داوران باید حداقل 1 باشد.';
        }

        // نوع رشته مسابقه: فقط مقادیر مجاز
        $valid_types = mo_match::$valid_types;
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
     * ذخیره مسابقه در دیتابیس به صورت پست تایپ mo_match
     * @param array $inputs
     * @return void
     */
    protected function saveCompetition(array $inputs)
    {

        $post_data = [
            'post_title' => $inputs['competition_name'],
            'post_type' => 'mo_match',
            'post_status' => 'publish',
        ];

        $post_id = wp_insert_post($post_data);

        if (is_wp_error($post_id) || !$post_id) {
            $this->notice->set_notice('add_match_error', 'خطا در ثبت مسابقه.', 'error');
            return;
        }

        // ذخیره فیلدهای متا

        update_post_meta($post_id, 'competition_date', $inputs['competition_date']);
        update_post_meta($post_id, 'head_referee_id', $inputs['head_referee']);
        update_post_meta($post_id, 'referee_count', $inputs['referee_count']);
        update_post_meta($post_id, 'no_referee_restriction', $inputs['no_referee_restriction']);
        update_post_meta($post_id, 'competition_type', $inputs['competition_type']);
        update_post_meta($post_id, 'competition_cost', $inputs['competition_cost']);
        update_post_meta($post_id, 'participants_count', $inputs['participants_count']);
        update_post_meta($post_id, 'knockout_table_type', $inputs['knockout_table_type']);
        if (in_array($inputs['knockout_table_type'], ['league', 'leagueTeam'], true)) {
            update_post_meta($post_id, 'league_type', $inputs['league_type']);
        }
        update_post_meta($post_id, 'framesPerGame', $inputs['framesPerGame']);
        update_post_meta($post_id, 'title1','');
        update_post_meta($post_id, 'title2','');

//        update_post_meta($post_id, 'competitionRules',nl2br($inputs['competitionRules'] ?? ''));
        //update_post_meta($post_id, 'double_final_mode', $inputs['double_final_mode']);

// اختصاص دادن ترم‌ها به پست

        wp_set_post_terms($post_id, $inputs['gender'], 'gender');
        wp_set_post_terms($post_id, $inputs['competition_category'], 'competition_type');


        $action = mo_news::ACTIONS[mo_news::ACT_COMPETITION_RULES];
        $data = [
            'head_referee_id' => $inputs['head_referee'],
            'rules'     => nl2br($inputs['competitionRules']),
            'match_id' => $post_id,
            'match_name' => $inputs['competition_name'],
            'gender'     => $inputs['gender'],
            'competition_type' => $inputs['competition_type'],
            'frames' => $inputs['framesPerGame'],
            'format' => $inputs['knockout_table_type'],
        ];
        $handler     = new NewsHandler();
        $handler->handle($action,$data);

        $this->notice->set_notice('add_match_success', 'مسابقه با موفقیت ثبت شد.', 'success');
    }


    /**
     * اعتبارسنجی فرمت تاریخ
     * @param string $date
     * @param string $format
     * @return bool
     */
    protected function validateDate($date, $format = 'Y-m-d')
    {
        $d = \DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }


    /**
     * گرفتن مسابقات ثبت شده توسط کاربر فعلی با صفحه بندی
     * @param int $page شماره صفحه (از 1 شروع می‌شود)
     * @param int $perPage تعداد آیتم در هر صفحه
     * @return array ['matches' => array, 'pagination' => array]
     */
    public function getUserMatches($page = 1, $perPage = 5, $search = '')
    {
        $userId = get_current_user_id();
        if (!$userId) {
            return ['matches' => [], 'pagination' => []];
        }

        $offset = ($page - 1) * $perPage;

        // گرفتن مسابقات کاربر با WP_Query
        $args = [
            'post_type' => 'mo_match',
            'author' => $userId,
            'posts_per_page' => $perPage,
            'offset' => $offset,
            'orderby' => 'date',
            'order' => 'DESC',
        ];

        if ($search !== '') {
            $args['s'] = $search;
        }

        $query = new \WP_Query($args);

        $matches = [];

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $postId = get_the_ID();

                $matches[] = [
                    'title' => get_the_title(),
                    'ID' => get_the_ID(),
                    'competition_date' => get_post_meta($postId, 'competition_date', true),
                    'competition_type' => get_post_meta($postId, 'competition_type', true),
                    'mo_match_status' => get_post_meta($postId, 'mo_match_status', true),
                    'organizer_display_match_player_registered_link' => Helper::route("org_dis_player")."&match_id=$postId",
                    'organizer_display_games' => Helper::route("org_display_games")."&match_id=$postId",
                ];
            }
            wp_reset_postdata();
        }

        // صفحه بندی
        $totalMatchesArgs = [
            'post_type'      => 'mo_match',
            'post_status'    => 'publish',
            'author'         => $userId,
            'posts_per_page' => -1,
            'fields'         => 'ids',
        ];
        if ($search !== '') {
            $totalMatchesArgs['s'] = $search;
        }
        $totalMatches = count((new \WP_Query($totalMatchesArgs))->posts);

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
}
