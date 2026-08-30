<?php

namespace App\controller;

use App\model\user;
use AsInc\Helper;

class compeletionOfInformation extends dashboard
{
    public $title = "آبتین استار اسپرت پلاس";
    public $user;

    public function __construct()
    {
        parent::__construct();
        $this->user = user::get_instance();

        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
            $this->handleFormSubmission();
        }
    }

    public function index()
    {
        $this->handleUserStatusNotices();

        $this->render_view("compeletion_of_information", array(
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ? $this->user->get_avatar_url() :  Helper::getAvatar('default_avatar_attachment_id'),
            "user_role" => $this->user->get_user_roles(),
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "user_data" => $this->getUserData(),
        ));
    }

    protected function handleFormSubmission()
    {
        if (!$this->validateInputs()) {

            return;
        }

        $uploadResult = $this->uploadProfileImage();

        if ($uploadResult['type'] === 'error') {
            $this->notice->set_notice('profile_image', $uploadResult['message'], 'error');
            return;
        }
        $avatarUrl = $uploadResult['img_url'];

        $updateResult = $this->saveUserData($avatarUrl);
        if ($updateResult !== true) {
            $this->notice->set_notice('user_update', 'خطا در ذخیره اطلاعات کاربر.', 'error');
            return;
        }

        $this->assignUserRoles();

        update_user_meta($this->user->user_id(), 'mo_last_update', time());
        update_user_meta($this->user->user_id(), 'mo_user_status', 'pending');


        $this->notice->set_notice('success', 'اطلاعات شما با موفقیت ثبت شد و در انتظار تایید ادمین می‌باشد.', 'success');

       // $this->redirectAfterPost();
    }

    protected function validateInputs()
    {
        $inputs = $this->inputs;

        if (empty($inputs['roles']) || !is_array($inputs['roles']) || count($inputs['roles']) === 0) {
            $this->notice->set_notice('roles', 'لطفاً حداقل یک نقش را انتخاب کنید.', 'error');
        }

        if (empty($inputs['player_sports']) || !is_array($inputs['player_sports']) || count($inputs['player_sports']) === 0) {
            $this->notice->set_notice('player_sports', 'لطفاً حداقل یک رشته بازیکن را انتخاب کنید.', 'error');
        }

        $requiredFields = [
            'first_name' => 'نام',
            'last_name' => 'نام خانوادگی',
            'mobile' => 'موبایل',
            'national_code' => 'کد ملی',
            'board_name' => 'نام هیئت',
            'country' => 'کشور',
            'province' => 'استان',
            'city' => 'شهر',
            'nationality' => 'ملیت',
        ];

        foreach ($requiredFields as $field => $label) {
            if (empty(trim($inputs[$field] ?? ''))) {
                $this->notice->set_notice($field, "لطفاً {$label} را وارد کنید.", 'error');
            }
        }

        if (!empty($inputs['mobile']) && !preg_match('/^09\d{9}$/', $inputs['mobile'])) {
            $this->notice->set_notice('mobile_format', 'شماره موبایل معتبر نیست. مثال: 09123456789', 'error');
        }

        if (!empty($inputs['national_code']) && !preg_match('/^\d{10}$/', $inputs['national_code'])) {
            $this->notice->set_notice('national_code_format', 'کد ملی باید ۱۰ رقم باشد.', 'error');
        }

        if (!empty($inputs['instagram']) && !filter_var($inputs['instagram'], FILTER_VALIDATE_URL)) {
            $this->notice->set_notice('instagram_format', 'آدرس اینستاگرام معتبر نیست.', 'error');
        }

        if (!isset($_FILES['profile_image']) || $_FILES['profile_image']['error'] === UPLOAD_ERR_NO_FILE) {
            $this->notice->set_notice('profile_image', 'لطفاً تصویر پروفایل را آپلود کنید.', 'error');
        }

        return $this->notice->get_count_notice_by_type('error') == 0;
    }

    protected function uploadProfileImage()
    {
        $crud = new \App\model\crud();
        $filename = 'userAvatar' . $this->user->user_id();

        return $crud->uplode_pic('profile_image', $filename);
    }

    protected function saveUserData($avatarUrl)
    {
        $inputs = $this->inputs;

        $updateUserResult = $this->user->user_update([
            'ID' => $this->user->user_id(),
            'first_name' => sanitize_text_field($inputs['first_name']),
            'last_name' => sanitize_text_field($inputs['last_name']),
        ]);

        if ($updateUserResult instanceof \WP_Error) {
            return false;
        }

        $metaData = [
            'user_mobile' => sanitize_text_field($inputs['mobile']),
            'national_code' => sanitize_text_field($inputs['national_code']),
            'instagram' => !empty($inputs['instagram']) ? esc_url_raw($inputs['instagram']) : '',
            'club_name' => !empty($inputs['club_name']) ? sanitize_text_field($inputs['club_name']) : '',
            'board_name' => sanitize_text_field($inputs['board_name']),
            'country' => sanitize_text_field($inputs['country']),
            'province' => sanitize_text_field($inputs['province']),
            'city' => sanitize_text_field($inputs['city']),
            'nationality' => sanitize_text_field($inputs['nationality']),
            'avatar_url' => esc_url_raw($avatarUrl),
            'player_sports' => isset($inputs['player_sports']) && is_array($inputs['player_sports']) ? array_map('sanitize_text_field', $inputs['player_sports']) : [],

        ];

$this->user->update_user_meta($metaData);

return true;
}



    public function getUserData()
    {
        $userId = $this->user->user_id();

        // اگر فرم ارسال شده، داده‌ها از POST گرفته شود
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
            return $_POST;
        }

    // نقش‌های وردپرس کاربر را بگیرید
    $wpUser  = get_userdata($userId);
    $wpRoles = $wpUser  ? $wpUser ->roles : [];

    // نگاشت نقش‌های وردپرس به کلیدهای فرم
    $roleMapReverse = [
        'mo_player' => 'player',
        'mo_organizer' => 'organizer',
        'mo_referee' => 'referee',
    ];

    $roles = [];
    foreach ($wpRoles as $wpRole) {
        if (isset($roleMapReverse[$wpRole])) {
            $roles[] = $roleMapReverse[$wpRole];
        }
    }

    // سایر داده‌ها از متای کاربر
    $data = [];
    $data['roles'] = $roles;

    $sports = get_user_meta($userId, 'player_sports', true);
    if (is_string($sports)) {
        $sports = explode(',', $sports);
    }
    $data['player_sports'] = $sports;
    if (!is_array($data['player_sports'])) {
        $data['player_sports'] = [];
    }

    $data['first_name'] = get_user_meta($userId, 'first_name', true);
    if (!$data['first_name']) {
        $data['first_name'] = get_user_meta($userId, 'first_name', true);
    }
    $data['last_name'] = get_user_meta($userId, 'last_name', true);
    $data['mobile'] = get_user_meta($userId, 'user_mobile', true);
    $data['national_code'] = get_user_meta($userId, 'national_code', true);
    $data['instagram'] = get_user_meta($userId, 'instagram', true);
    $data['club_name'] = get_user_meta($userId, 'club_name', true);
    $data['board_name'] = get_user_meta($userId, 'board_name', true);
    $data['country'] = get_user_meta($userId, 'country', true);
    $data['province'] = get_user_meta($userId, 'province', true);
    $data['city'] = get_user_meta($userId, 'city', true);
    $data['nationality'] = get_user_meta($userId, 'nationality', true);
    $data['avatar_url'] = get_user_meta($userId, 'avatar_url', true);

    return $data;
    }

    protected function assignUserRoles()
{
$inputs = $this->inputs;
        $roleMap = [
            'player' => 'mo_player',
            'organizer' => 'mo_organizer',
            'referee' => 'mo_referee',
        ];

        $selectedRoles = $inputs['roles'] ?? [];

        $wpUser   = get_userdata($this->user->user_id());
        if ($wpUser ) {
            foreach ($wpUser ->roles as $role) {
                if($role == "administrator"){
                    continue ;
                }
                $wpUser ->remove_role($role);
            }
            foreach ($selectedRoles as $roleKey) {
                if (isset($roleMap[$roleKey])) {
                    $this->user->update_user_meta(['as_user_role' => $roleMap[$roleKey]]);
                    $wpUser ->add_role($roleMap[$roleKey]);

                }
            }
        }
    }

    protected function handleUserStatusNotices()
{
$status = get_user_meta($this->user->user_id(), 'mo_user_status', true);
        $statusDesc = get_user_meta($this->user->user_id(), 'mo_user_status_des', true);

        if ($status === 'reject') {
            $this->notice->set_notice('status_reject', 'اطلاعات شما تایید نشد.', 'error');
            if (!empty($statusDesc)) {
                $this->notice->set_notice('status_reject_desc', $statusDesc, 'error');
            }
        } elseif ($status === 'accept') {
            $this->notice->set_notice('status_accept', 'اطلاعات شما توسط ادمین تایید شد.', 'success');
        }else{
            $this->notice->set_notice('status_accept', 'اطلاعات شما در انتظار تایید میباشد', 'info');
        }
    }

    protected function redirectAfterPost()
{
    $url = $_SERVER['REQUEST_URI'];
    header("Location: $url");
    exit;
}
}