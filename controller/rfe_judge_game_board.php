<?php

namespace App\controller;

use App\inc\League\LeagueHandlerHelper;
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

    protected function handel_end_frame($result_frame)
    {
        if (isset($this->inputs["endframe"])) {



            $frame_id = $this->inputs["frame_id"];
            $game_id = get_post_meta($frame_id, "game_id", true);

            update_post_meta($frame_id, "result", $result_frame["result"]);
            update_post_meta($frame_id, "player1_score", $result_frame["player1_score"]);
            update_post_meta($frame_id, "player2_score", $result_frame["player2_score"]);
            if ($result_frame["winner"] != null) {
                update_post_meta($frame_id, "winner_id", $result_frame["winner"]["id"]);
                update_post_meta($frame_id, "winner_name", $result_frame["winner"]["name"]);
            }

            if ($result_frame["loser"] != null) {
                update_post_meta($frame_id, "loser_id", $result_frame["loser"]["id"]);
                update_post_meta($frame_id, "loser_name", $result_frame["loser"]["name"]);
            }

            update_post_meta($frame_id, "mo_frame_status", "end_frame");

            $pusher_data['winner_id'] = $result_frame["winner"]["id"];
            $pusher_data['game_id']   = $game_id;
            $pusher_data['loser_id']  = $result_frame["loser"]["id"];
            $pusher_data["result"]    = $result_frame["result"];

            self::push_live_update($pusher_data, 'end_frame');

            $this->notice->set_notice("endframe", "پایان فریم با موفقیت ثبت شد", "success");
            $this->redirect_display_frames($game_id);
        }
    }

    public static function push_live_update($data, $action)
    {
        if (isset($data['frame_id'])) $data['number_frame'] = get_post_meta($data['frame_id'], 'frame_number', true);
        if (!isset($data['game_id'])) $data['game_id'] = get_post_meta($data['frame_id'], 'game_id', true);

        if ($action == 'start_frame') {
            $data['player_1'] = intval(get_post_meta($data['game_id'], 'player_1', true));
            $data['player_2'] = intval(get_post_meta($data['game_id'], 'player_2', true));
        } elseif ($action == 'save_score') {
        }

        $pusherSetting = mo_Setting::getPusher();
        $existPusher = mo_Setting::existPusher($pusherSetting);

        if ($existPusher) {
            $options = array(
                'cluster' => $pusherSetting['cluster'],
                'useTLS' => $pusherSetting['useTLS'],
            );
            $guzzleClient = new \GuzzleHttp\Client(['verify' => false]);
            $pusher = new Pusher(
                $pusherSetting['auth_key'],
                $pusherSetting['secret'],
                $pusherSetting['app_id'],
                $options,
                $guzzleClient
            );
            $pusher->trigger('game-' . $data['game_id'], $action, $data);
        }
    }

    public function redirect_display_frames($game_id)
    {
        wp_redirect(Helper::route("rfe_display_frames") . "&game_id=$game_id");
    }

    protected function getGameResult(array $players): array
    {

        if (count($players) !== 2) {
            return [
                'player1_score' => 0,
                'player2_score' => 0,
                'winner' => null,
                'loser' => null,
                'result' => 'invalid'
            ];
        }

        $player1 = $players[0];
        $player2 = $players[1];

        $score1 = intval($player1['score']);
        $score2 = intval($player2['score']);

        $result = [
            'player1_score' => $score1,
            'player2_score' => $score2,
            'winner' => null,
            'loser' => null,
            'result' => 'draw'
        ];

        if ($score1 > $score2) {
            $result['winner'] = ['id' => $player1['id'], 'name' => $player1['name']];
            $result['loser'] = ['id' => $player2['id'], 'name' => $player2['name']];
            $result['result'] = 'player1_wins';
        } elseif ($score2 > $score1) {
            $result['winner'] = ['id' => $player2['id'], 'name' => $player2['name']];
            $result['loser'] = ['id' => $player1['id'], 'name' => $player1['name']];
            $result['result'] = 'player2_wins';
        } else {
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

        // ============ 🆕 چک ترکیب فریم (قبل از هر چیز) ============
        if ($this->shouldShowFrameLineupForm()) {
            $this->handleFrameLineupFlow();
            return; // ادامه نده
        }

        // ============ ادامه‌ی عادی ============
        $this->loadPlayers();
        $game_data = $this->prepareGameData();

        $result_frame = $this->getGameResult($game_data['players']);

        $this->handel_end_frame($result_frame);

        $match_id = get_post_meta($this->game_id, "match_id", true);
        $competition_type = get_post_meta($match_id, 'competition_type', true);

        $data = [
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ?: Helper::getAvatar('default_avatar_attachment_id'),
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "game" => $game_data,
            "frame_status" => get_post_meta($this->inputs["frame_id"], "mo_frame_status", true),
            "game_result" => $result_frame,
            "competition_type" => $competition_type,
        ];

        $this->render_view("rfe_judge_game_board", $data);
    }

    /**
     * 🆕 آیا باید فرم انتخاب بازیکنان فریم نمایش داده بشه؟
     */
    protected function shouldShowFrameLineupForm(): bool
    {
        // اگه skip_lineup اومده → فرم نشون نده
        if (isset($this->inputs['skip_lineup'])) {
            return false;
        }

        // ۱. چک نوع مسابقه (فقط leagueTeam)
        $match_id = (int) get_post_meta($this->game_id, 'match_id', true);
        if ($match_id <= 0) return false;

        $knockout_type = get_post_meta($match_id, 'knockout_table_type', true);
        if ($knockout_type !== 'leagueTeam') return false;

        // ۲. چک چک‌باکس تنظیمات
        $require_players = get_option('as_require_frame_players', false);
        if (!$require_players) return false;

        // ۳. چک: فریم end_frame شده؟
        $frame_status = get_post_meta($this->frame_id, 'mo_frame_status', true);
        if ($frame_status === 'end_frame') return false;

        return true;
    }

    /**
     * 🆕 پردازش فرم انتخاب بازیکنان فریم
     */
    protected function handleFrameLineupFlow(): void
    {
        $leagueHelper = new LeagueHandlerHelper();

        // ============ ۱. ذخیره‌ی فرم ============
        if (isset($this->inputs['save_frame_lineup'])) {
            $this->handleSaveFrameLineup($leagueHelper);

            // بعد از ذخیره، ریدایرکت با skip_lineup=1
            wp_redirect(Helper::route('rfe_judge_game_board') . '&frame_id=' . $this->frame_id . '&skip_lineup=1');
            exit;
        }

        // ============ ۲. دکمه «شروع قضاوت» (بدون تغییر) ============
        if (isset($this->inputs['start_judging'])) {
            // چک کن که قبلاً پر شده باشه
            $has = $leagueHelper->hasFrameLineup($this->frame_id);
            if (!$has) {
                $this->notice->set_notice(
                    'not_saved_yet',
                    'ابتدا باید بازیکنان این فریم را انتخاب و ذخیره کنید.',
                    'error'
                );
                // به فرم برگرد
            } else {
                wp_redirect(Helper::route('rfe_judge_game_board') . '&frame_id=' . $this->frame_id . '&skip_lineup=1');
                exit;
            }
        }

        // ============ ۳. نمایش فرم ============
        $team_1_id = (int) get_post_meta($this->game_id, 'player_1', true);
        $team_2_id = (int) get_post_meta($this->game_id, 'player_2', true);

        $team_1_post = get_post($team_1_id);
        $team_2_post = get_post($team_2_id);

        if (!$team_1_post || !$team_2_post) {
            $this->notice->set_notice('error', 'تیم‌های این بازی یافت نشدند.', 'error');
            return;
        }

        $team_1_players = $leagueHelper->getTeamPlayers($team_1_id);
        $team_2_players = $leagueHelper->getTeamPlayers($team_2_id);

        if (empty($team_1_players) || empty($team_2_players)) {
            $this->notice->set_notice('error', 'یکی از تیم‌ها بازیکن ثبت‌شده ندارد.', 'error');
        }

        $existing     = $leagueHelper->getFrameLineup($this->frame_id);
        $has_existing = !empty($existing);

        $this->render_view('rfe_frame_lineup_form', [
            'frame_id'        => $this->frame_id,
            'game_id'         => $this->game_id,
            'match_id'        => (int) get_post_meta($this->game_id, 'match_id', true),
            'team_1_id'       => $team_1_id,
            'team_2_id'       => $team_2_id,
            'team_1_name'     => $team_1_post->post_title,
            'team_2_name'     => $team_2_post->post_title,
            'team_1_players'  => $team_1_players,
            'team_2_players'  => $team_2_players,
            'existing_lineup' => $existing,
            'has_existing'    => $has_existing,
            'display_notice'  => $this->notice->show_notices_bootrtrap($this->notice),
        ]);
    }

    /**
     * 🆕 ذخیره‌ی ترکیب فریم
     */
    protected function handleSaveFrameLineup(LeagueHandlerHelper $leagueHelper): void
    {
        $team_1_id = (int) get_post_meta($this->game_id, 'player_1', true);
        $team_2_id = (int) get_post_meta($this->game_id, 'player_2', true);

        $team_1_players = array_map('intval', $this->inputs['team_1_players'] ?? []);
        $team_2_players = array_map('intval', $this->inputs['team_2_players'] ?? []);

        $team_1_players = array_values(array_filter($team_1_players));
        $team_2_players = array_values(array_filter($team_2_players));

        // اعتبارسنجی
        if (count($team_1_players) < 1 || count($team_2_players) < 1) {
            $this->notice->set_notice('invalid', 'لطفاً حداقل یک بازیکن برای هر تیم انتخاب کنید.', 'error');
            return;
        }

        $all = array_merge($team_1_players, $team_2_players);
        if (count($all) !== count(array_unique($all))) {
            $this->notice->set_notice('duplicate', 'یک بازیکن نمی‌تواند در دو جایگاه باشد.', 'error');
            return;
        }

        $match_id = (int) get_post_meta($this->game_id, 'match_id', true);

        $lineup = [
            $team_1_id => $team_1_players,
            $team_2_id => $team_2_players,
        ];

        $saved = $leagueHelper->saveFrameLineup($this->frame_id, $match_id, $lineup, $this->game_id);

        if (!$saved) {
            $this->notice->set_notice('error', 'خطا در ذخیره ترکیب.', 'error');
        } else {
            $this->notice->set_notice('saved', 'ترکیب بازیکنان با موفقیت ذخیره شد.', 'success');
        }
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
        if (empty($scores)) {
            $data['frame_id'] = $frame_id;
            self::push_live_update($data, 'start_frame');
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

        $match_id = get_post_meta($this->game_id, "match_id", true);
        $knockout_table_type = get_post_meta($match_id, 'knockout_table_type', true);

        $this->player_1_name = $this->user->get_player_name($knockout_table_type, $this->player_1_id);
        $this->player_2_name = $this->user->get_player_name($knockout_table_type, $this->player_2_id);
    }

    /**
     * ذخیره‌ی امتیاز یک شات در جدول wp_scores
     * رجیستر شده به‌عنوان:
     *   wp_ajax_save_score
     *   wp_ajax_nopriv_save_score
     */
    public static function ajax_save_score(): void
    {
        global $wpdb;

        // ---------- خواندن ورودی‌ها ----------
        $frame_id           = isset($_POST['frame_id'])           ? (int) $_POST['frame_id']           : 0;
        $active_player_id   = isset($_POST['active_player_id'])   ? (int) $_POST['active_player_id']   : 0;
        $deactive_player_id = isset($_POST['deactive_player_id']) ? (int) $_POST['deactive_player_id'] : 0;
        $point              = isset($_POST['point'])              ? (int) $_POST['point']              : 0;
        $status             = (isset($_POST['status']) && $_POST['status'] === 'foul') ? 'foul' : 'ok';

        // ---------- اعتبارسنجی ----------
        if ($frame_id <= 0 || get_post_type($frame_id) !== 'mo_frame') {
            wp_send_json_error(['message' => 'شناسه فریم نامعتبر است.']);
        }

        if ((string) get_post_meta($frame_id, 'mo_frame_status', true) === 'end_frame') {
            wp_send_json_error(['message' => 'این فریم به پایان رسیده است و امکان ثبت امتیاز جدید وجود ندارد.']);
        }

        if ($active_player_id <= 0 || $deactive_player_id <= 0) {
            wp_send_json_error(['message' => 'شناسه بازیکنان نامعتبر است.']);
        }

        if ($active_player_id === $deactive_player_id) {
            wp_send_json_error(['message' => 'بازیکن فعال و غیرفعال نمی‌توانند یکی باشند.']);
        }

        if ($point === 0) {
            wp_send_json_error(['message' => 'مقدار امتیاز نامعتبر است.']);
        }

        $table_name = $wpdb->prefix . 'scores';

        // ---------- محاسبه‌ی امن امتیاز کل بازیکن از روی دیتابیس ----------
        // به جای اعتماد به score ارسالی از کلاینت (که ممکنه دستکاری یا ناهمگام باشه)
        $prev_sum = (int) $wpdb->get_var($wpdb->prepare(
            "SELECT COALESCE(SUM(point), 0) FROM {$table_name} WHERE frame_id = %d AND active_player_id = %d",
            $frame_id,
            $active_player_id
        ));
        $new_score = $prev_sum + $point;

        // ---------- درج رکورد جدید ----------
        $inserted = $wpdb->insert(
            $table_name,
            [
                'frame_id'           => $frame_id,
                'active_player_id'   => $active_player_id,
                'deactive_player_id' => $deactive_player_id,
                'point'              => $point,
                'score'              => $new_score,
                'status'             => $status,
            ],
            ['%d', '%d', '%d', '%d', '%d', '%s']
        );

        if ($inserted === false) {
            wp_send_json_error([
                'message' => 'خطا در ذخیره امتیاز: ' . $wpdb->last_error,
            ]);
        }

        // ---------- آپدیت زنده (اختیاری، نباید شکست ذخیره رو خراب کنه) ----------
        try {
            $game_id = get_post_meta($frame_id, 'game_id', true);
            self::push_live_update([
                'frame_id'           => $frame_id,
                'game_id'            => $game_id,
                'active_player_id'   => $active_player_id,
                'deactive_player_id' => $deactive_player_id,
                'point'              => $point,
                'score'              => $new_score,
                'status'             => $status,
            ], 'save_score');
        } catch (\Throwable $e) {
            error_log('[ajax_save_score] push_live_update failed: ' . $e->getMessage());
        }

        // ---------- پاسخ موفق ----------
        wp_send_json_success([
            'message' => 'امتیاز با موفقیت ثبت شد.',
            'id'      => (int) $wpdb->insert_id,
            'score'   => $new_score,
        ]);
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

            if ($lastActivePlayerId !== null && $activeId !== $lastActivePlayerId) {
                if ($players[$lastActivePlayerId]['break'] > $players[$lastActivePlayerId]['highBreak']) {
                    $players[$lastActivePlayerId]['highBreak'] = $players[$lastActivePlayerId]['break'];
                }
                $players[$lastActivePlayerId]['break'] = 0;
            }

            $players[$activeId]['score'] += $point;

            if ($status === 'ok') {
                $players[$activeId]['break'] += $point;
            }

            $lastActivePlayerId = $activeId;
        }

        if ($lastActivePlayerId !== null) {
            if ($players[$lastActivePlayerId]['break'] > $players[$lastActivePlayerId]['highBreak']) {
                $players[$lastActivePlayerId]['highBreak'] = $players[$lastActivePlayerId]['break'];
            }
        }

        // Fast frame-row actions store the final frame scores in post meta,
        // while normal shot-by-shot scoring stores them in the scores table.
        // If no shot rows exist, use the saved frame scores so the judge board
        // does not incorrectly render 0-0.
        if (empty($scores)) {
            $savedPlayer1Score = get_post_meta($this->frame_id, 'player1_score', true);
            $savedPlayer2Score = get_post_meta($this->frame_id, 'player2_score', true);

            if (is_numeric($savedPlayer1Score)) {
                $players[$this->player_1_id]['score'] = (int) $savedPlayer1Score;
            }

            if (is_numeric($savedPlayer2Score)) {
                $players[$this->player_2_id]['score'] = (int) $savedPlayer2Score;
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
        $game_id = get_post_meta($frame_id, 'game_id', true);
        $start_time = time();
        update_post_meta($game_id, '_shot_clock_meta', $start_time);
        $result = $this->push_live_update($data, 'reset_shot_clock');
        return $result;
    }
}
