<?php

namespace App\controller;

use App\model\mo_automatic_match_time;
use App\model\round1MatchesModel;
use App\model\user;
use AsInc\Helper;

class automatic_match_time extends dashboard
{

    public $title = "ثبت اتوماتیک زمان مسابقات";
    public $matchTimeModel;
    public $user;
    protected $formData = [];
    protected $matchesID = [];

    public function __construct()
    {
        Parent::__construct();
        $this->user = user::get_instance();
        $this->matchTimeModel = new mo_automatic_match_time();

    }
    public function index()
    {

        $page = isset($_GET['page_num']) ? max(1, intval($_GET['page_num'])) : 1;

        $matches = $this->getUserMatches();

        if(isset($this->inputs["insertmatch"]))
        {
            $this->matchesID = array_column($matches, 'ID');

            $this->handleFormSubmission();
        }

        else
        {
            $this->render_view('automatic_match_time',[
                "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
                "title"          => $this->title,
                "matches"        => $matches,
            ]);
        }
    }

    public function getUserMatches()
    {
        $userId = get_current_user_id();
        if (!$userId) {
            return  [];
        }


        // گرفتن کل تعداد مسابقات کاربر
        $totalMatches = (int) wp_count_posts('mo_match')->publish;

        // گرفتن مسابقات کاربر با WP_Query
        $args = [
            'post_type'      => 'mo_match',
            'author'         => $userId,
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

        return $matches;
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
            'time'              => isset($this->inputs['time']) && is_array($this->inputs['time']) ? $this->inputs['time'] : [],
        ];

        $this->formData = $inputs ;
        // اعتبارسنجی داده‌ها
        $validationResult = $this->validateCompetitionData($inputs);

        if ($validationResult !== true) {

            return;
        }

        // ثبت زمان بندی بازی ها
        $this->saveGameSchedules($inputs);


    }

    /**
     *ثبت زمان بندی بازی ها
     * @param array $inputs
     * @return void
     */
    protected function saveGameSchedules(array $inputs)
    {
        $model                = new round1MatchesModel();
        $modelTime            = new mo_automatic_match_time();
        $games                = $model->getAll(['match_id' => $inputs['competition_id']]);
        $data['match_id']     = $inputs['competition_id'];
        $table_count          = $inputs['competition_table_count'];
        $competition_duration = $inputs['competition_duration'];
        $game_number          = 1;
        $start_date           = $inputs['start_date'];
        $end_date             = $inputs['end_date'];

        for ($index = 0 ; $index <= count($inputs['time']) ; $index++)
        {
            $inp       = $inputs['time'][$index];
            $startTime = $inp['start_time'];
            $endTime   = $inp['end_time'];
            $dateTime = \DateTime::createFromFormat('H:i:s', $startTime);
            $intervalString = 'PT' . $game_number*$competition_duration . 'M';
            $interval = new \DateInterval($intervalString);
            $dateTime->add($interval);
            $newTimeString = $dateTime->format('H:i:s');
            if ($newTimeString > $endTime)
            {
                break;
            }

            for($count = 1; $count < $table_count +1 ; $count++)
            {
                for ($i = 0 ; $i < count($games) ; $i +=2) {
                    $j = $i + 1;
                    $round_number = $games[$i]->round_number;
                    $data['round_number'] = $round_number;
                    if (!is_null($games[$i]->player_id) && !is_null($games[$j]->player_id))
                    {
                       $data['start_time'] = $this->jalaliToTimestamp($start_date,$startTime);
                       $data['end_time']   = $this->jalaliToTimestamp($start_date,$newTimeString);
                       //شماره جایگاه ها رو در data بزارم
                        // از اینجا ب پایین درست نیست
//                        $modelTime->insert($data);
                    }
                }
            }
        }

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
        update_post_meta($post_id, 'competition_type', $inputs['competition_type']);
        update_post_meta($post_id, 'competition_cost', $inputs['competition_cost']);
        update_post_meta($post_id, 'participants_count', $inputs['participants_count']);
        update_post_meta($post_id, 'knockout_table_type', $inputs['knockout_table_type']);
        update_post_meta($post_id, 'framesPerGame', $inputs['framesPerGame']);
        //update_post_meta($post_id, 'double_final_mode', $inputs['double_final_mode']);

        $this->notice->set_notice('add_match_success', 'مسابقه با موفقیت ثبت شد.', 'success');
    }

    function jalaliToTimestamp(string $jalali_date, string $time_string): int|false
    {
        // ۱. جدا کردن اجزای تاریخ شمسی و زمان
        $date_parts = explode('/', $jalali_date);
        $time_parts = explode(':', $time_string);

        if (count($date_parts) !== 3 || count($time_parts) !== 3) {
            return false;
        }

        $j_year  = (int) $date_parts[0];
        $j_month = (int) $date_parts[1];
        $j_day   = (int) $date_parts[2];

        $hour    = (int) $time_parts[0];
        $minute  = (int) $time_parts[1];
        $second  = (int) $time_parts[2];

        // ۲. استفاده از تابع jmktime برای تبدیل مستقیم تاریخ و زمان شمسی به تایم استمپ
        // jmktime(ساعت, دقیقه, ثانیه, ماه شمسی, روز شمسی, سال شمسی, منطقه زمانی)
        // این تابع مخصوص کتابخانه های jdf/jDateTime است و منطقه زمانی را در نظر می‌گیرد.

        // برای اطمینان از اعمال منطقه زمانی ایران (Asia/Tehran)، می‌توان آن را در پارامتر آخر تابع jmktime ارسال کرد.
        // در بسیاری از پیاده‌سازی‌های jdf، اگر منطقه زمانی در تنظیمات PHP تنظیم شده باشد، jmktime به درستی عمل می‌کند.

        $timestamp = jmktime($hour, $minute, $second, $j_month, $j_day, $j_year, 'Asia/Tehran');

        // jmktime در صورت شکست false برمی‌گرداند.
        return $timestamp;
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

        $matches = $this->matchesID;
        if (!in_array($inputs['competition_id'],$matches)) {
            $errors[] = 'مسابقه انتخاب شده معتبر نیست.';
        }

        // تعداد داوران: حداقل 1
        if ($inputs['competition_table_count'] < 1) {
            $errors[] = 'تعداد میز ها باید حداقل 1 باشد.';
        }

        if (!is_int($inputs['competition_table_count'])) {
            $errors[] = 'فرمت اعداد میز صحیح نمی باشد.';
        }

        if (empty($inputs['start_date'])) {
            $errors[] = 'تاریخ شروع مسابقه الزامی است.';
        }

        if (!$this->validateDate($inputs['start_date'],'Y/m/d'))
        {
            $errors[] = 'فرمت تاریخ شروع صحیح نمی باشد. ';
        }

        if (empty($inputs['end_date'])) {
            $errors[] = 'تاریخ پایان مسابقه الزامی است.';
        }

        if (!$this->validateDate($inputs['end_date'],'Y/m/d'))
        {
            $errors[] = 'فرمت تاریخ پایان صحیح نمی باشد. ';
        }

        if ($inputs['start_date'] > $inputs['end_date'])
        {
            $errors[] = 'تاریخ شروع باید قبل از تاریخ پایان باشد.';
        }

        if (empty($inputs['time'])) {
            $errors[] = 'ساعت شروع و پایان مسابقه الزامی است.';
        }

        //چک کنم ساعت ها رو و ساعت پایان بیشتر از ساعت شروع باشه
//        foreach ($inputs['start_time'] as $time)
//        {
//            if (!$this->validateTime($time))
//            {
//                $errors[] = 'زمان شروع معتبر نمی باشد.';
//            }
//        }



        $errindex=1 ;
        foreach ($errors as $error) {
            $this->notice->set_notice('automatic_match_time_error'.$errindex , $error, 'error');
            $errindex++;
        }

        return empty($errors) ? true : $errors;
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
     * اعتبارسنجی فرمت زمان
     * @param string $time
     * @return bool
     */
    protected function validateTime($time)
    {
        return preg_match('/^(2[0-3]|[01]\d):([0-5]\d):([0-5]\d)$/', $time);
    }

    /**
     * گرفتن لیست داورها به صورت آرایه id => "نام و نام خانوادگی"
     * @return array
     */
    protected function getMatches()
    {

        $posts = get_posts([
            'post_type'   => 'mo_match',
            'order'       => 'ASC',
            'numberposts' => -1, // همه پست‌ها
        ]);

        $matches = [];
        foreach ($posts as $post) {
            $matches[$post->ID] = trim($post->post_title);
        }
        return $matches;
    }

}