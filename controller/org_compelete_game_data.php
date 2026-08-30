<?php
namespace App\controller;

use App\inc\JalaliDatepicker;
use App\inc\SMS;
use App\model\mo_automatic_match_time;
use App\model\mo_game;
use App\model\user;
use AsInc\form_validate;
use AsInc\Helper;

class org_compelete_game_data extends dashboard
{

    protected $referees;
    protected $game_id;
    protected $update = 0;
    protected $formData = [];
    protected $filterSchedules = [];
    protected $schedule = [];
    protected $model_match_time;

    public function __construct()
    {
        parent::__construct();
        $this->user = user::get_instance();
        $this->model_match_time = new mo_automatic_match_time();
    }

    public function index()
    {

        $this->initialize();

        if ($this->isInvalidGame()) {
            $this->setErrorNoticeAndRedirect('بازی نامعتبر است.');
        }

        $this->get_schedule();
        $this->referees = $this->getReferees();
        $this->formData = $this->getInitialFormData();

        if ($this->isFormSubmitted()) {
            $this->populateFormDataFromInput();
            $validation = $this->validateForm();

            if ($validation === true) {
                $this->saveMetaData();
                $this->setSuccessNotice('اطلاعات بازی با موفقیت ذخیره شد.');
//                $this->redirectToGamesList();
            }
        }

        $this->schedule = $this->get_initial_schedule();
        if ($this->update)
        {

            $sms       = new SMS();
            $modelGame = new mo_game();
            $players   = $modelGame->get_game_players_id($this->game_id);

            $data = [
                'match_id'     => $this->schedule['match_id'],
                'round_number' => $this->schedule['round_number'],
                'player_1'     => $players['player1'],
                'player_2'     => $players['player2'],
                'player_1_position' => $this->schedule['player_1_position'],
                'player_2_position' => $this->schedule['player_2_position'],
                'start_date'    => JalaliDatepicker::jalaliToTimestamp($this->schedule['start_date'],$this->schedule['start_time']),
            ];
            $sms->editGameTime($data);
        }


        $this->renderView();
    }


    public function get_initial_schedule()
    {
        $result = [];
        $meta = get_post_meta($this->game_id);
        if ($meta['mo_game_status'][0] == 'pending')
        {
            $match_id                    = $meta['match_id'][0];
            $filter['round_number']      = $meta['round_number'][0];
            $filter['player_1_position'] = $meta['position_1'][0];
            $filter['player_2_position'] = $meta['position_2'][0];
            $filter['game_type'] = $meta['table_type'][0];
            $result                      = $this->model_match_time->getAllWithTimestamp($match_id,$filter);
            $filter['match_id']          = $match_id;
            $this->filterSchedules       = $filter;
            if (!empty($result))
            {
                $result = $result[0];
                $start = $result['start_date'] ?? '';
                $end = $result['end_date'] ?? '';
                $result['start_date'] = '';
                $result['start_time'] = '';
                $result['end_date'] = '';
                $result['end_time'] = '';
                if ($start != '')
                {
                    $result['start_date'] = JalaliDatepicker::fa_to_en(jdate('Y/m/d',$start));
                    $result['start_time'] = JalaliDatepicker::fa_to_en(jdate('H:i:s',$start));
                }
                if ($end != '')
                {
                    $result['end_date']   = JalaliDatepicker::fa_to_en(jdate('Y/m/d',$end));
                    $result['end_time'] = JalaliDatepicker::fa_to_en(jdate('H:i:s',$end));
                }
            }
        }
        return $result;
    }

    public function get_schedule()
    {
//        $result = [];
//        $meta = get_post_meta($this->game_id);
//        if ($meta['mo_game_status'][0] == 'pending')
//        {
//
//            $match_id                    = $meta['match_id'][0];
//            $filter['round_number']      = $meta['round_number'][0];
//            $filter['player_1_position'] = $meta['position_1'][0];
//            $filter['player_2_position'] = $meta['position_2'][0];
//            $result                      = $this->model_match_time->getAllWithTimestamp($match_id,$filter);
//            if (!empty($result)) $result = $result[0];
//            $start = $result['start_date'] ?? '';
//            $end = $result['end_date'] ?? '';
//            $result['start_date'] = JalaliDatepicker::fa_to_en(jdate('Y/m/d',$start));
//            $result['end_date']   = JalaliDatepicker::fa_to_en(jdate('Y/m/d',$end));
//            $result['start_time'] = JalaliDatepicker::fa_to_en(jdate('H:i:s',$start));
//            $result['end_time'] = JalaliDatepicker::fa_to_en(jdate('H:i:s',$end));
//            $result['match_id'] = $match_id ;
//            $result['round_number'] = $filter['round_number']  ;
//            $result['player_1_position'] = $filter['player_1_position'];
//            $result['player_2_position'] = $filter['player_2_position'];
//        }
//        $this->schedule = $result;
    }

    /**
     * مقداردهی اولیه متغیرها
     */
    protected function initialize(): void
    {
        $this->game_id = isset($this->inputs['game_id']) ? intval($this->inputs['game_id']) : 0;
    }

    /**
     * بررسی اعتبار بازی
     */
    protected function isInvalidGame(): bool
    {
        return !$this->game_id || get_post_type($this->game_id) !== 'mo_game';
    }

    /**
     * نمایش پیام خطا و ریدایرکت به صفحه قبلی
     */
    protected function setErrorNoticeAndRedirect(string $message): void
    {
        $this->notice->set_notice('error', $message, 'error');
        wp_die($message);
    }

    /**
     * گرفتن لیست داوران به صورت آرایه id => نام کامل
     */
    protected function getReferees(): array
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
     * گرفتن داده‌های اولیه فرم از متاهای پست
     */
    protected function getInitialFormData(): array
    {
        $schedule = $this->get_initial_schedule();
        $this->schedule = $schedule;
        return [
            'address'            => get_post_meta($this->game_id, 'address', true),
            'referee'            => get_post_meta($this->game_id, 'referee', true),
            'time'               => get_post_meta($this->game_id, 'time', true),
            'initialScheduleID'  => $schedule['id'] ?? '',
            'start_date'         => $schedule['start_date'] ?? '',
            'end_date'           => $schedule['end_date'] ?? '',
            'start_time'         => $schedule['start_time'] ?? '',
            'end_time'           => $schedule['end_time'] ?? '',
        ];
    }

    /**
     * بررسی ارسال فرم
     */
    protected function isFormSubmitted(): bool
    {
        return $_SERVER['REQUEST_METHOD'] === 'POST' && isset($this->inputs['save_game_info']);
    }

    /**
     * پر کردن داده‌های فرم از ورودی کاربر
     */
    protected function populateFormDataFromInput(): void
    {
        $this->formData['address'] = isset($this->inputs['address']) ? sanitize_text_field($this->inputs['address']) : '';
        $this->formData['referee'] = isset($this->inputs['referee']) ? intval($this->inputs['referee']) : 0;
        $this->formData['start_date'] = isset($this->inputs['start_date']) ? Helper::convert_persian_numbers_to_english($this->inputs['start_date']) : "تاریخ شروع بازی مشخص نشده.";
        $this->formData['start_time'] = isset($this->inputs['start_time']) ? Helper::convert_persian_numbers_to_english($this->inputs['start_time']) : "ساعت شروع بازی مشخص نشده.";
        $this->formData['end_date'] = isset($this->inputs['end_date']) ? Helper::convert_persian_numbers_to_english($this->inputs['end_date']) : "تاریخ پایان بازی مشخص نشده.";
        $this->formData['end_time'] = isset($this->inputs['end_time']) ? Helper::convert_persian_numbers_to_english($this->inputs['end_time']) : "ساعت پایان بازی مشخص نشده.";
    }

    /**
     * اعتبارسنجی فرم
     * @return true|array
     */
    protected function validateForm()
    {
        $errors = [];

        if (empty($this->formData['address'])) {
            $errors[] = 'فیلد زمان و مکان مسابقه الزامی است.';
        }

        if (empty($this->formData['referee']) || !array_key_exists($this->formData['referee'], $this->referees)) {
            //$errors[] = 'داور انتخاب شده معتبر نیست.';
        }

        $validate = new form_validate();

        if (empty($this->formData['start_date']) ) {
            $errors[] = 'تاریخ شروع نباید خالی باشد.';
        }else if (!$validate->is_date($this->formData['start_date']))
        {
            $errors[] = 'فرمت تاریخ شروع معتبر نمی باشد.';
        }

        $now = jdate('Y/m/d');
        $now = Helper::convert_persian_numbers_to_english($now);

        $compare_date = $validate->compare_jalali_dates($now,$this->formData['start_date']);
        if (!$compare_date)
        {
            $errors[] = 'تاریخ شروع نباید از تاریخ الان کمتر باشد.';
        }

        if (empty($this->formData['end_date']) ) {
            $errors[] = 'تاریخ پایان نباید خالی باشد.';
        }else if (!$validate->is_date($this->formData['end_date']))
        {
            $errors[] = 'فرمت تاریخ پایان معتبر نمی باشد.';
        }

        $compare_date = $validate->compare_jalali_dates($this->formData['start_date'],$this->formData['end_date']);
        if (!$compare_date)
        {
            $errors[] = 'تاریخ شروع نباید از تاریخ پایان بزرگ‌تر باشد.';
        }



        if (empty($this->formData['start_time']) ) {
            $errors[] = 'ساعت شروع نباید خالی باشد.';
        }else if (!$validate->is_time($this->formData['start_time']))
        {
            $errors[] = 'فرمت ساعت شروع معتبر نمی باشد.';
        }

        if (empty($this->formData['end_time']) ) {
            $errors[] = 'ساعت پایان نباید خالی باشد.';
        }else if (!$validate->is_time($this->formData['end_time']))
        {
            $errors[] = 'فرمت ساعت پایان معتبر نمی باشد.';
        }

        $compare_time = $validate->compare_jalali_times($this->formData['start_time'],$this->formData['end_time']);
        if (!$compare_time)
        {
            $errors[] = 'ساعت شروع نباید از ساعت پایان بزرگ‌تر یا مساوی باشد.';
        }

        if (!empty($errors)) {
            $this->setErrorNotices($errors);
            return $errors;
        }

        return true;
    }

    /**
     * ثبت پیام‌های خطا در نوتیفیکیشن
     */
    protected function setErrorNotices(array $errors): void
    {
        $errIndex = 1;
        foreach ($errors as $error) {
            $this->notice->set_notice('error' . $errIndex, $error, 'error');
            $errIndex++;
        }
    }

    /**
     * ذخیره متاهای بازی
     */
    protected function saveMetaData(): void
    {
        update_post_meta($this->game_id, 'address', $this->formData['address']);
        update_post_meta($this->game_id, 'time', $this->formData['time']);

        $data = [
            'start_date' => JalaliDatepicker::jalaliToTimestamp($this->formData['start_date'],$this->formData['start_time']),
            'end_date' => JalaliDatepicker::jalaliToTimestamp($this->formData['end_date'],$this->formData['end_time']),
        ];

        if(!empty($this->schedule))
        {
            $update = $this->model_match_time->update($this->formData['initialScheduleID'],$data);
            $this->update = $update;
            if (!$update)
            {
                $this->notice->set_notice('error', 'مشکلی پیش امده است لطفا بعدا امتحان کنید', 'error');
            }
        }else
        {
            $data['round_number'] = $this->filterSchedules['round_number'];
            $data['player_1_position'] = $this->filterSchedules['player_1_position'];
            $data['player_2_position'] = $this->filterSchedules['player_2_position'];
            $data['match_id'] = $this->filterSchedules['match_id'];
            $data['game_type'] = $this->filterSchedules['game_type'];
            $match_time = $this->model_match_time->insert($data);
            if (!$match_time)
            {
                $this->notice->set_notice('error', 'مشکلی پیش امده است لطفا بعدا امتحان کنید', 'error');
            }else{
                $this->update = true;
            }
        }

    }

    /**
     * ثبت پیام موفقیت
     */
    protected function setSuccessNotice(string $message): void
    {
        $this->notice->set_notice('success', $message, 'success');
    }

    /**
     * ریدایرکت به صفحه نمایش بازی‌ها
     */
    public function redirectToGamesList(): void
    {
        $match_id = get_post_meta($this->game_id, 'match_id', true);
        $redirect_url = Helper::route('org_display_games') . "&match_id=" . intval($match_id);
        wp_redirect($redirect_url);
        exit;
    }

    /**
     * ریدایرکت به صفحه قبلی یا صفحه اصلی
     */
    protected function redirect_back(): void
    {
        if (!empty($_SERVER['HTTP_REFERER'])) {
            wp_redirect($_SERVER['HTTP_REFERER']);
        } else {
            wp_redirect(home_url());
        }
        exit;
    }

    /**
     * رندر ویو با داده‌های لازم
     */
    protected function renderView(): void
    {
        $this->render_view('org_compelete_game_data', [
            'schedule'       => $this->schedule,
            'game_id'        => $this->game_id,
            'formData'       => $this->formData,
            'referees'       => $this->referees,
            'display_notice' => $this->notice->show_notices_bootrtrap($this->notice),
        ]);
    }
}
