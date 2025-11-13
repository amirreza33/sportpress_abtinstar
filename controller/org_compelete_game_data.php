<?php
namespace App\controller;

use App\model\user;
use AsInc\Helper;

class org_compelete_game_data extends dashboard
{

    protected $referees;
    protected $game_id;
    protected $formData = [];

    public function __construct()
    {
        parent::__construct();
        $this->user = user::get_instance();
    }

    public function index()
    {

        $this->initialize();

        if ($this->isInvalidGame()) {
            $this->setErrorNoticeAndRedirect('بازی نامعتبر است.');
        }

        $this->referees = $this->getReferees();
        $this->formData = $this->getInitialFormData();

        if ($this->isFormSubmitted()) {
            $this->populateFormDataFromInput();
            $validation = $this->validateForm();

            if ($validation === true) {
                $this->saveMetaData();
                $this->setSuccessNotice('اطلاعات بازی با موفقیت ذخیره شد.');
                $this->redirectToGamesList();
            }
        }

        $this->renderView();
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
        return [
            'address' => get_post_meta($this->game_id, 'address', true),
            'referee' => get_post_meta($this->game_id, 'referee', true),
            'time' => get_post_meta($this->game_id, 'time', true),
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
        $this->formData['time'] = isset($this->inputs['time']) ? $this->inputs['time'] : "ساعت بازی مشخص نشده";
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
            'game_id' => $this->game_id,
            'formData' => $this->formData,
            'referees' => $this->referees,
            'display_notice' => $this->notice->show_notices_bootrtrap($this->notice),
        ]);
    }
}
