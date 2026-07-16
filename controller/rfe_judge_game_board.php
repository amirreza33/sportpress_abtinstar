<?php
namespace App\controller;

use App\model\mo_Setting;
use App\model\user;
use AsInc\Helper;
use Pusher\Pusher;

class rfe_judge_game_board extends dashboard
{
    protected $frame_id;
    protected $game_id;
    protected $player_1_id;
    protected $player_2_id;
    protected $player_1_name;
    protected $player_2_name;


    public function __construct()
    {
        parent::__construct();
        $this->user = user::get_instance();
    }


    protected function handel_end_frame($result_frame){

        if(isset($this->inputs["endframe"])){
            $frame_id = $this->inputs["frame_id"] ;
            $game_id = get_post_meta($frame_id,"game_id",true) ;


            update_post_meta($frame_id,"result",$result_frame["result"]) ;
            update_post_meta($frame_id,"player1_score",$result_frame["player1_score"]) ;
            update_post_meta($frame_id,"player2_score",$result_frame["player2_score"]) ;
            if($result_frame["winner"] != null){
                update_post_meta($frame_id,"winner_id",$result_frame["winner"]["id"]) ;
                update_post_meta($frame_id,"winner_name",$result_frame["winner"]["name"]) ;
            }

            if($result_frame["loser"] != null){
                update_post_meta($frame_id,"loser_id",$result_frame["loser"]["id"]) ;
                update_post_meta($frame_id,"loser_name",$result_frame["loser"]["name"]) ;
            }



            update_post_meta($frame_id,"mo_frame_status","end_frame") ;

            $pusher_data['winner_id'] = $result_frame["winner"]["id"];
            $pusher_data['game_id']   = $game_id;
            $pusher_data['loser_id']  = $result_frame["loser"]["id"];
            $pusher_data["result"]    = $result_frame["result"];

            self::push_live_update($pusher_data,'end_frame');

            $this->notice->set_notice("endframe","پایان فریم با موفقیت ثبت شد" , "success") ;
            $this->redirect_display_frames($game_id);
        }
    }

    protected static function push_live_update($data,$action)
    {


        if (isset($data['frame_id'])) $data['number_frame'] = get_post_meta($data['frame_id'], 'frame_number', true);

        if (!isset($data['game_id'])) $data['game_id'] = get_post_meta($data['frame_id'], 'game_id', true);

        if ($action == 'start_frame')
        {
            $data['player_1'] = intval(get_post_meta($data['game_id'],'player_1',true));
            $data['player_2'] = intval(get_post_meta($data['game_id'],'player_2',true));

        }elseif ($action == 'save_score')
        {

        }

        $pusherSetting = mo_Setting::getPusher();
        $existPusher = mo_Setting::existPusher($pusherSetting);

        if ($existPusher)
        {
            $options = array(
                'cluster' => $pusherSetting['cluster'],
                'useTLS' => $pusherSetting['useTLS'],
            );
            // ساخت Guzzle client با SSL غیرفعال (فقط برای تست لوکال!)
             $guzzleClient = new \GuzzleHttp\Client(['verify' => false]);
            $pusher = new Pusher(
                $pusherSetting['auth_key'],
                $pusherSetting['secret'],
                $pusherSetting['app_id'],
                $options,
             $guzzleClient   // پارامتر پنجم
            );
//
//        // کانال اختصاصی برای همین بازی
            $pusher->trigger('game-' . $data['game_id'], $action, $data);
        }
    }


    public function redirect_display_frames($game_id){
        wp_redirect(Helper::route("rfe_display_frames")."&game_id=$game_id") ;
    }

    protected function getGameResult(array $players): array
    {
        if (count($players) !== 2) {
            return [
                'player1_score' => 0,
                'player2_score' => 0,
                'winner' => null,
                'loser' => null,
                'result' => 'invalid' // اگر داده‌ها نامعتبر باشد
            ];
        }

        $player1 = $players[0]; // player_1 (index 0)
        $player2 = $players[1]; // player_2 (index 1)

        $score1 = intval($player1['score']);
        $score2 = intval($player2['score']);

        $result = [
            'player1_score' => $score1,
            'player2_score' => $score2,
            'winner' => null,
            'loser' => null,
            'result' => 'draw' // پیش‌فرض مساوی
        ];

        if ($score1 > $score2) {
            // بازیکن 1 برنده است
            $result['winner'] = [
                'id' => $player1['id'],
                'name' => $player1['name']
            ];
            $result['loser'] = [
                'id' => $player2['id'],
                'name' => $player2['name']
            ];
            $result['result'] = 'player1_wins';
        } elseif ($score2 > $score1) {
            // بازیکن 2 برنده است
            $result['winner'] = [
                'id' => $player2['id'],
                'name' => $player2['name']
            ];
            $result['loser'] = [
                'id' => $player1['id'],
                'name' => $player1['name']
            ];
            $result['result'] = 'player2_wins';
        } else {
            // مساوی
            $result['result'] = 'draw';
        }

        return $result;
    }

    public function index()
    {
        $this->initFrameId();

        if (!$this->validateFrame()) {
            $this->notice->set_notice('error', 'شناسه فریم نامعتبر است.', 'error');

        }

        $this->loadGameId();

        if (!$this->validateGame()) {
            $this->notice->set_notice('error', 'شناسه بازی نامعتبر است.', 'error');

        }

        $this->loadPlayers();
        $game_data = $this->prepareGameData();
        $result_frame = $this->getGameResult($game_data['players']) ;

        $this->handel_end_frame( $result_frame );

        $match_id = get_post_meta($this->game_id, "match_id", true);
        $competition_type = get_post_meta($match_id, 'competition_type', true);

        $data = [
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ?: Helper::getAvatar('default_avatar_attachment_id'),
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "game" => $game_data,
            "frame_status" => get_post_meta($this->inputs["frame_id"],"mo_frame_status",true),
            "game_result" => $result_frame,
            "competition_type" => $competition_type,
        ];

        $this->render_view("rfe_judge_game_board", $data);
    }



    static function ajax_save_score()
    {
        global $wpdb;

        $frame_id = isset($_POST['frame_id']) ? intval($_POST['frame_id']) : 0;
        $active_player_id = isset($_POST['active_player_id']) ? intval($_POST['active_player_id']) : 0;
        $deactive_player_id = isset($_POST['deactive_player_id']) ? intval($_POST['deactive_player_id']) : 0;
        $point = isset($_POST['point']) ? intval($_POST['point']) : 0;
        $score = isset($_POST['score']) ? intval($_POST['score']) : 0;
        $break = isset($_POST['score']) ? intval($_POST['score']) : 0;
        $status = isset($_POST['status']) && in_array($_POST['status'], ['ok', 'foul']) ? $_POST['status'] : 'ok';

        if (!$frame_id || !$active_player_id || !$deactive_player_id) {
            wp_send_json_error(['message' => 'داده‌های ارسالی ناقص است']);
            exit;
        }

        $table_name = $wpdb->prefix . 'scores';

        $inserted = $wpdb->insert(
            $table_name,
            [
                'frame_id' => $frame_id,
                'active_player_id' => $active_player_id,
                'deactive_player_id' => $deactive_player_id,
                'point' => $point,
                'score' => $score,
                'status' => $status,
                'created_at' => current_time('mysql'),
                'updated_at' => current_time('mysql'),
            ],
            [
                '%d', '%d', '%d', '%d', '%d', '%s', '%s', '%s'
            ]
        );

        if ($inserted) {

            $pusher_data = [
                'frame_id' => $frame_id,
                'active_player_id' => $active_player_id,
                'deactive_player_id' => $deactive_player_id,
                'point' => $point,
                'score' => $score,
            ];

            if ($score >= 100)
            {
                $break100 = intdiv($score, 100);
                $pusher_data['break100'] = $break100;
            }
            // ---- اینجا push به صفحه لایو ----
            self::push_live_update($pusher_data,'save_score');
            wp_send_json_success(['message' => 'امتیاز با موفقیت ذخیره شد']);
        } else {
            wp_send_json_error(['message' => 'خطا در ذخیره امتیاز']);
        }
        exit;
    }

    protected function initFrameId()
    {
        $this->frame_id = isset($this->inputs['frame_id']) ? intval($this->inputs['frame_id']) : 0;
        $this->pusherStartFrame($this->inputs['frame_id']);
    }

    public function pusherStartFrame($frame_id)
    {
        global $wpdb;
        $table_name = $wpdb->prefix . 'scores';

        $scores = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $table_name WHERE frame_id = %d ORDER BY id ASC",
                $frame_id
            ),
            ARRAY_A
        );
        if (empty($scores))
        {
            $data['frame_id'] = $frame_id;
            self::push_live_update($data,'start_frame');
        }

    }

    protected function validateFrame(): bool
    {
        return $this->frame_id && get_post_type($this->frame_id) === 'mo_frame';
    }

    protected function loadGameId()
    {
        $this->game_id = get_post_meta($this->frame_id, 'game_id', true);
    }

    protected function validateGame(): bool
    {
        return $this->game_id && get_post_type($this->game_id) === 'mo_game';
    }

    protected function loadPlayers()
    {
        $this->player_1_id = get_post_meta($this->game_id, 'player_1', true);

        $this->player_2_id = get_post_meta($this->game_id, 'player_2', true);

        $match_id = get_post_meta($this->game_id,"match_id",true) ;

        // فرض بر این است که get_player_name متدی در user است که نام بازیکن را بر اساس نوع جدول و شناسه بازیکن می‌دهد
        $knockout_table_type = get_post_meta($match_id, 'knockout_table_type', true);

        $this->player_1_name = $this->user->get_player_name($knockout_table_type, $this->player_1_id);
        $this->player_2_name = $this->user->get_player_name($knockout_table_type, $this->player_2_id);

    }

    protected function prepareGameData(): array
    {
        global $wpdb;

        if (empty($this->player_1_name) || empty($this->player_2_name)) {
            $match_id = get_post_meta($this->game_id, "match_id", true);
            $knockout_table_type = get_post_meta($match_id, 'knockout_table_type', true);
            $this->player_1_name = $this->user->get_player_name($knockout_table_type, $this->player_1_id);
            $this->player_2_name = $this->user->get_player_name($knockout_table_type, $this->player_2_id);
        }

        $players = [
            $this->player_1_id => [
                'id' => $this->player_1_id,
                'name' => $this->player_1_name,
                'score' => 0,
                'break' => 0,
                'highBreak' => 0,
            ],
            $this->player_2_id => [
                'id' => $this->player_2_id,
                'name' => $this->player_2_name,
                'score' => 0,
                'break' => 0,
                'highBreak' => 0,
            ],
        ];

        $table_name = $wpdb->prefix . 'scores';

        $scores = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT * FROM $table_name WHERE frame_id = %d ORDER BY id ASC",
                $this->frame_id
            ),
            ARRAY_A
        );

        $lastActivePlayerId = null;

        foreach ($scores as $score) {
            $activeId = intval($score['active_player_id']);
            $point = intval($score['point']);
            $status = $score['status'];

            // اگر بازیکن فعال تغییر کرد، بریک بازیکن قبلی را بررسی و ریست کن
            if ($lastActivePlayerId !== null && $activeId !== $lastActivePlayerId) {
                if ($players[$lastActivePlayerId]['break'] > $players[$lastActivePlayerId]['highBreak']) {
                    $players[$lastActivePlayerId]['highBreak'] = $players[$lastActivePlayerId]['break'];
                }
                $players[$lastActivePlayerId]['break'] = 0;
            }

            // امتیاز کل همیشه به بازیکن فعال اضافه می‌شود
            $players[$activeId]['score'] += $point;

            // اگر وضعیت ok است، امتیاز به بریک اضافه می‌شود، در غیر اینصورت (foul) بریک تغییر نمی‌کند
            if ($status === 'ok') {
                $players[$activeId]['break'] += $point;
            }

            $lastActivePlayerId = $activeId;
        }

        // بررسی بریک بازیکن آخر پس از پایان حلقه
        if ($lastActivePlayerId !== null) {
            if ($players[$lastActivePlayerId]['break'] > $players[$lastActivePlayerId]['highBreak']) {
                $players[$lastActivePlayerId]['highBreak'] = $players[$lastActivePlayerId]['break'];
            }
        }

        $selectedPlayerId = $this->player_1_id;
        $lastScorerId = $lastActivePlayerId ?? $selectedPlayerId;

        return [
            'frame_id' => $this->frame_id,
            'selectedPlayerId' => $selectedPlayerId,
            'lastScorerId' => $lastScorerId,
            'players' => array_values($players),
        ];
    }






    protected function redirect_back()
    {
        if (!empty($_SERVER['HTTP_REFERER'])) {
            wp_redirect($_SERVER['HTTP_REFERER']);
        } else {
            wp_redirect(home_url());
        }
        exit;
    }

    public function reset_shot_clock($frame_id)
    {
        $data['frame_id'] = $frame_id;
        $game_id = get_post_meta($frame_id,'game_id',true);
        // ذخیره زمان شروع در دیتابیس
        // ما زمان شروع (Timestamp) را ذخیره می‌کنیم تا محاسبات دقیق باشد
        $start_time = time();

        // ذخیره در wp_options با کلید منحصر به فرد برای هر فریم
        update_post_meta($game_id, '_shot_clock_meta', $start_time);
        $result = $this->push_live_update($data,'reset_shot_clock');
        return $result;
    }

}
