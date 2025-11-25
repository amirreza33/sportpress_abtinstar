<?php

namespace App\controller;

use App\inc\SMS;
use App\model\mo_match;
use App\model\user;
use AsInc\Helper;

class orgDisPlayer extends dashboard
{
    public $title = "بازیکنان ثبت نام شده";

    protected mo_match $matchModel;
    public  $user;
    public $model_match ;
    public function __construct(mo_match $matchModel = null, user $user = null)
    {
        parent::__construct();

        // تزریق وابستگی‌ها با مقدار پیش‌فرض
        $this->matchModel = $matchModel ?? new mo_match();
        $this->user = $user ?? user::get_instance();
        $this->model_match = new mo_match() ;
    }

    public function validation ($matchId,$matchPost,$matchStatus){
        $err = 0 ;

        if (!$matchId) {
            $this->notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');
               // wp_die("no_match_id");
            //$this->renderEmptyView();
           $err++ ;
        }


        if (!$matchPost) {
            $this->notice->set_notice('match_not_found', 'مسابقه یافت نشد.', 'error');
            //wp_die("match_not_found");
            $err++ ;
        }

        if (!$this->isUserOrganizerOfMatch($matchPost)) {
            $this->notice->set_notice('no_permission', 'شما اجازه مشاهده این مسابقه را ندارید.', 'error');
            //wp_die("no_permission");
            $err++;
        }

        if (   $matchStatus == "end_match" ) {
            $this->notice->set_notice('end_match', 'بازی تمام شده است', 'error');
            //wp_die("no_admin_accepted");
            $err++;
        }



        if (  !$this->isMatchAccepted($matchStatus)   ) {
            $this->notice->set_notice('no_admin_accepted', 'مسابقه توسط ادمین تایید نشده است', 'error');
            //wp_die("no_admin_accepted");
           $err++;
        }

        if($err == 0 ){
            return true ;
        }

        return false ;
    }

    public function index()
    {

        $matchId = $this->getMatchIdFromInput();
        $matchStatus = $this->getMatchStatus($matchId);

        if($matchStatus == $this->model_match->is_match_after_table_created($matchId)){
            wp_redirect(Helper::route("org_elimination_table")."&match_id=$matchId") ;
            exit();
        }


        if($matchStatus == $this->model_match->is_match_after_compelet_winner_table($matchId)){
            wp_redirect(Helper::route("org_elimination_table")."&match_id=$matchId") ;
            exit();
        }


        // پردازش درخواست تایید یا رد اگر ارسال شده باشد
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($this->inputs['action'], $this->inputs['post_id'])) {

            $this->handleVerifyAction($this->inputs['post_id'], $this->inputs['action'],$matchId);
        }



        $matchPost = $this->getMatchPost($matchId);
        $matchStatus = $this->getMatchStatus($matchId);
        $statusLabel = $this->getStatusLabel($matchStatus);

        $validation = $this->validation($matchId,$matchPost,$matchStatus);





        $players = $this->getRegisteredPlayers($matchId);


        $this->renderView($players, $matchStatus, $statusLabel, $matchPost->post_title,$validation,$matchId);
    }





    protected function handleVerifyAction(int $postId, string $action,$match_id)
    {


        if ($this->model_match->is_match_after_table_created($match_id)) {

            $this->notice->set_notice('afther_start', 'بعد از ساخته شدن جدول حذفی امکان ویرایش بازیکنان وجود ندارد', 'error');

            return;
        }

        if (!in_array($action, ['accept', 'reject'])) {
            $this->notice->set_notice('invalid_action', 'عملیات نامعتبر است.', 'error');

            return;
        }

// بررسی اینکه پست ثبت‌نام وجود دارد و متعلق به مسابقه برگزارکننده است
        $playerPost = get_post($postId);

        if (!$playerPost || $playerPost->post_type !== 'mo_r_match_user') {
            $this->notice->set_notice('post_not_found', 'این بازیکن برای مسابقه مورد نظر ثبت نام نکرده است', 'error');

            return;
        }

// بررسی اینکه مسابقه متعلق به کاربر جاری است
        $matchId = get_post_meta($postId, 'match_id', true);
        $matchPost = get_post($matchId);
        if (!$matchPost || $matchPost->post_author != $this->user->user_id()) {
            $this->notice->set_notice('no_permission', 'شما اجازه انجام این عملیات را ندارید.', 'error');

            return;
        }



// به‌روزرسانی متای تایید برگزارکننده
        update_post_meta($postId, 'mo_org_verify', $action);
        $this->notice->set_notice('verify_success', 'وضعیت بازیکن با موفقیت به‌روزرسانی شد.', 'success');

        $sms = new SMS();
        $templateID = '';

        $array = [
            'match_id' => [
                'value' =>$matchPost->ID,
                'order' => 1
            ],
            'player'   =>[
                'value' =>  $playerPost->ID,
                'order' => 0
            ],
        ];
        if($action == 'accept') $templateID = get_option('after-player-approval') ?? '';

        else if($action == 'reject') $templateID = get_option('after-player-rejected') ?? '';

        if ($templateID != '') $sms->sendSMS($array,$templateID);
// ریدایرکت برای جلوگیری از ارسال مجدد فرم
        //wp_redirect(add_query_arg(['mehr_panel_param' => 'org_dis_player', 'match_id' => $matchId]));
        //exit;
    }

    private function getMatchIdFromInput(): int
    {
        return isset($this->inputs['match_id']) ? intval($this->inputs['match_id']) : 0;
    }

    private function getMatchPost(int $matchId)
    {
        $post = get_post($matchId);
        if ($post && $post->post_type === 'mo_match') {
            return $post;
        }
        return null;
    }

    public function isUserOrganizerOfMatch($matchPost): bool
    {

        return $matchPost->post_author == $this->user->user_id();
    }

    private function getMatchStatus(int $matchId): ?string
    {
        $status = get_post_meta($matchId, 'mo_match_status', true);
        return $status ?: null;
    }

    private function getStatusLabel(?string $status): string
    {
        return match ($status) {
            'accept' => '<div class="badge badge-success">تایید شده</div>',
            'reject' => '<div class="badge badge-danger">تایید نشده</div>',
            default => '<div class="badge badge-warning">در انتظار تایید</div>',
        };
    }

    public function isMatchAccepted(?string $status): bool
    {
        $confirmed_status = ["accept","start_match","table_created","complete_winner_table","end_match"] ;

        return (in_array($status,$confirmed_status)) ;
    }

    /**
     * @param int $matchId
     * @return array<int, array{name:string, paid:string}>
     */
    // در متد getRegisteredPlayers تغییرات زیر را اعمال کنید:



    public function getRegisteredPlayers(int $matchId, $paid = false, $verify = false): array
    {
        $meta_query = [
            [
                'key' => 'match_id',
                'value' => $matchId,
                'compare' => '=',
            ],
        ];

        // اگر فیلتر پرداخت شده فعال است
        if ($paid === 1 || $paid === true) {
            $meta_query[] = [
                'key' => 'paid',
                'value' => '1', // فرض بر این است که مقدار پرداخت شده '1' ذخیره شده
                'compare' => '=',
            ];
        }

        // اگر فیلتر وریفای شده فعال است
        if ($verify === 1 || $verify === true) {
            $meta_query[] = [
                'key' => 'mo_org_verify',
                'value' => 'accept', // فقط وریفای شده‌ها
                'compare' => '=',
            ];
        }

        $args = [
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => -1,
            'meta_query' => $meta_query,
        ];

        $playersPosts = get_posts($args);
        $players = [];

        foreach ($playersPosts as $playerPost) {
            $userId = $playerPost->post_author;
            $userInfo = get_userdata($userId);
            $userName = $userInfo ? $userInfo->display_name : 'نامشخص';

            $paidMeta = get_post_meta($playerPost->ID, 'paid', true);
            $paidLabel = $paidMeta ? '<span class="badge badge-success">بله</span>' : '<span class="badge badge-danger">خیر</span>';

            $verifyMeta = get_post_meta($playerPost->ID, 'mo_org_verify', true);
            switch ($verifyMeta) {
                case 'accept':
                    $verifyLabel = '<span class="badge badge-success">بازی داده میشود</span>';
                    break;
                case 'reject':
                    $verifyLabel = '<span class="badge badge-danger">بازی داده نمیشود</span>';
                    break;
                default:
                    $verifyLabel = '<span class="badge badge-warning">نامشخص</span>';
                    break;
            }

            $players[] = [
                'post_id' => $playerPost->ID,
                'name' => $userName,
                'paid' => $paidLabel,
                'verify' => $verifyLabel,
                'verify_meta' => $verifyMeta,
            ];
        }

        return $players;
    }


    private function create_lable_of_start($matchId){
        if($this->model_match->is_match_after_start($matchId)){
            return "نمایش مسابقه و جدول حذفی" ;
        }else{
            return "شروع مسابقه" ;
        }
    }

    private function create_link_of_start($matchId){
        if($this->model_match->is_match_after_start($matchId)){
            return Helper::route("org_elimination_table")."&match_id=$matchId&start_match=1" ;
        }else{
            return Helper::route("org_elimination_table")."&match_id=$matchId" ;
        }
    }

    /**
     * رندر ویو با داده‌ها
     * @param array $players
     * @param string|null $matchStatus
     * @param string $statusLabel
     * @param string $matchTitle
     * @return void
     */
    private function renderView(array $players, ?string $matchStatus, string $statusLabel, string $matchTitle , $validation,$matchId): void
    {

        $this->render_view('org_dis_player', [
            'players' => $players,
            'match_status' => $matchStatus,
            'status_label' => $statusLabel,
            'match_title' => $matchTitle,
            "validation" => $validation ,
            "match_id" => $matchId ,
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice) ,
            "match_start_link" => Helper::route("org_elimination_table")."&match_id=$matchId&start_match=1" ,
            "match_start_link_lable" => $this->create_lable_of_start($matchId) ,
        ]);
    }

    /**
     * رندر ویو خالی (برای خطاها)
     * @return void
     */
    private function renderEmptyView(): void
    {
        $this->render_view('org_dis_player', [
            'players' => [],
            'match_status' => null,
            'status_label' => '',
            'match_title' => '',
        ]);
    }
}
