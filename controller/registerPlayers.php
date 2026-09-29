<?php

namespace App\controller;

use App\model\mo_match;
use App\model\notice;
use App\model\user;
use AsInc\Helper;
use WP_Error;

class registerPlayers extends controller
{
    public $notice;
    public $title = "ثبت نام بازیکنان در مسابقه";

    protected mo_match $matchModel;
    protected user $userModel;
    protected int $max_players = 10;

    public function __construct(mo_match $matchModel = null, user $userModel = null)
    {
        parent::__construct();
        $this->matchModel = $matchModel ?? new mo_match();
        $this->userModel = $userModel ?? user::get_instance();
        $this->notice = new notice();
    }

    public function index()
    {
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_players') {
            if (!wp_verify_nonce($_POST['register_nonce'], 'register_players_nonce')) {
                $this->notice->set_notice('nonce_error', 'عملیات نامعتبر است.', 'error');
                $this->renderForm();
                return;
            }
            $this->handleRegistration();
            return;
        }

        $this->renderForm();
    }

    /**
     * تشخیص نوع مسابقه: تیمی یا انفرادی
     */
    protected function isTeamMatch(int $match_id): bool
    {
        $knockout_type = get_post_meta($match_id, 'knockout_table_type', true);
        return in_array($knockout_type, ['teamEvent', 'leagueTeam'], true);
    }

    /**
     * پردازش ثبت نام
     */
    protected function handleRegistration(): void
    {
        $match_id = intval($_POST['match_id'] ?? 0);
        $is_team  = $this->isTeamMatch($match_id);

        if ($is_team) {
            $this->handleTeamRegistration($match_id);
        } else {
            $this->handlePlayerRegistration($match_id);
        }

        $this->renderForm();
    }

    /**
     * ثبت نام بازیکنان (منطق قبلی)
     */
    protected function handlePlayerRegistration(int $match_id): void
    {
        $player_ids = array_map('intval', $_POST['player_ids'] ?? []);

        $validation_result = $this->validateRegistration($match_id, $player_ids);
        if (is_wp_error($validation_result)) {
            $this->notice->set_notice('validation_error', $validation_result->get_error_message(), 'error');
            return;
        }

        $success_count = 0;
        $duplicate_users = [];
        $registered_users = [];

        foreach ($player_ids as $user_id) {
            if ($user_id <= 0 || $this->form_validate->is_empty($user_id)) {
                continue;
            }

            if ($this->isUserAlreadyRegistered($match_id, $user_id)) {
                $user_info = get_userdata($user_id);
                $user_name = $user_info ? $user_info->display_name : 'نامشخص';
                $duplicate_users[] = $user_name;
                continue;
            }

            $post_id = $this->createRegistrationPost($match_id, $user_id, null);
            if ($post_id) {
                $user_info = get_userdata($user_id);
                $user_name = $user_info ? $user_info->display_name : 'نامشخص';
                $registered_users[] = $user_name;
                $success_count++;
            }
        }

        $this->reportResults($duplicate_users, $registered_users, $success_count, 'بازیکن');
    }

    /**
     * ثبت نام تیم‌ها
     */
    protected function handleTeamRegistration(int $match_id): void
    {
        $team_ids = array_map('intval', $_POST['team_ids'] ?? []);

        $validation_result = $this->validateTeamRegistration($match_id, $team_ids);
        if (is_wp_error($validation_result)) {
            $this->notice->set_notice('validation_error', $validation_result->get_error_message(), 'error');
            return;
        }

        $success_count = 0;
        $duplicate_teams = [];
        $registered_teams = [];

        foreach ($team_ids as $team_id) {
            if ($team_id <= 0) {
                continue;
            }

            if ($this->isTeamAlreadyRegistered($match_id, $team_id)) {
                $team_post = get_post($team_id);
                $team_name = $team_post ? $team_post->post_title : 'نامشخص';
                $duplicate_teams[] = $team_name;
                continue;
            }

            $post_id = $this->createRegistrationPost($match_id, null, $team_id);
            if ($post_id) {
                $team_post = get_post($team_id);
                $team_name = $team_post ? $team_post->post_title : 'نامشخص';
                $registered_teams[] = $team_name;
                $success_count++;
            }
        }

        $this->reportResults($duplicate_teams, $registered_teams, $success_count, 'تیم');
    }

    /**
     * گزارش نتیجه (DRY)
     */
    protected function reportResults(array $duplicates, array $successes, int $count, string $unit_label): void
    {
        if (!empty($duplicates)) {
            $this->notice->set_notice(
                'duplicates_found',
                "{$unit_label}های زیر قبلاً ثبت نام شده بودند: " . implode(', ', $duplicates),
                'warning'
            );
        }
        if (!empty($successes)) {
            $this->notice->set_notice(
                'registration_success',
                "{$unit_label}های زیر ثبت نام شدند: " . implode(', ', $successes) . " ($count مورد موفق)",
                'success'
            );
        }
        if ($count === 0 && empty($successes)) {
            $this->notice->set_notice('no_success', "هیچ {$unit_label}ی ثبت نام نشد.", 'error');
        }
    }

    /**
     * Validation بازیکنان (همون قبلی)
     */
    protected function validateRegistration(int $match_id, array $player_ids)
    {
        $errors = new WP_Error();

        if (!$match_id) {
            $errors->add('no_match_id', 'شناسه مسابقه معتبر نیست.');
        } else {
            $match_post = get_post($match_id);
            if (!$match_post || $match_post->post_type !== 'mo_match') {
                $errors->add('match_not_found', 'مسابقه یافت نشد.');
            } else {
                $match_status = get_post_meta($match_id, 'mo_match_status', true);
                if ($match_status === 'end_match') {
                    $errors->add('end_match', 'مسابقه تمام شده است.');
                } elseif (!$this->isMatchAccepted($match_status)) {
                    $errors->add('no_admin_accepted', 'مسابقه توسط ادمین تایید نشده است.');
                }
            }
        }

        if (count($player_ids) > $this->max_players) {
            $errors->add('too_many_players', "حداکثر {$this->max_players} بازیکن مجاز است.");
        }

        return $errors->has_errors() ? $errors : true;
    }

    /**
     * Validation تیم‌ها
     */
    protected function validateTeamRegistration(int $match_id, array $team_ids)
    {
        $errors = new WP_Error();

        if (!$match_id) {
            $errors->add('no_match_id', 'شناسه مسابقه معتبر نیست.');
            return $errors;
        }

        $match_post = get_post($match_id);
        if (!$match_post || $match_post->post_type !== 'mo_match') {
            $errors->add('match_not_found', 'مسابقه یافت نشد.');
            return $errors;
        }

        $match_status = get_post_meta($match_id, 'mo_match_status', true);
        if ($match_status === 'end_match') {
            $errors->add('end_match', 'مسابقه تمام شده است.');
        } elseif (!$this->isMatchAccepted($match_status)) {
            $errors->add('no_admin_accepted', 'مسابقه توسط ادمین تایید نشده است.');
        }

        if (count($team_ids) > $this->max_players) {
            $errors->add('too_many_teams', "حداکثر {$this->max_players} تیم مجاز است.");
        }

        // چک معتبر بودن هر تیم
        foreach ($team_ids as $team_id) {
            if ($team_id <= 0) continue;
            $post = get_post($team_id);
            if (!$post || $post->post_type !== 'mo_team') {
                $errors->add('invalid_team_' . $team_id, "تیم با شناسه {$team_id} معتبر نیست.");
                break;
            }
        }

        return $errors->has_errors() ? $errors : true;
    }

    /**
     * چک ثبت‌نام قبلی بازیکن
     */
    protected function isUserAlreadyRegistered(int $match_id, int $user_id): bool
    {
        $existing_posts = get_posts([
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => 1,
            'meta_query' => [
                'relation' => 'AND',
                ['key' => 'match_id', 'value' => $match_id, 'compare' => '='],
                ['key' => 'user_id',  'value' => $user_id,  'compare' => '='],
            ],
            'post_status' => 'publish',
        ]);

        return !empty($existing_posts);
    }

    /**
     * چک ثبت‌نام قبلی تیم
     */
    protected function isTeamAlreadyRegistered(int $match_id, int $team_id): bool
    {
        $existing_posts = get_posts([
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => 1,
            'meta_query' => [
                'relation' => 'AND',
                ['key' => 'match_id', 'value' => $match_id, 'compare' => '='],
                ['key' => 'team_id',  'value' => $team_id,  'compare' => '='],
            ],
            'post_status' => 'publish',
        ]);

        return !empty($existing_posts);
    }

    /**
     * ایجاد پست ثبت‌نام (بازیکن یا تیم)
     * - برای بازیکن: user_id پر، team_id خالی
     * - برای تیم:    user_id خالی، team_id پر
     */
    protected function createRegistrationPost(int $match_id, ?int $user_id, ?int $team_id): int|false
    {
        if ($user_id === null && $team_id === null) {
            return false;
        }

        $title = $team_id !== null
            ? 'ثبت نام تیم در مسابقه'
            : 'ثبت نام بازیکن در مسابقه';

        // برای تیم، post_author لازم نیست user باشه؛ صفر می‌ذاریم یا ادمین جاری
        $post_author = $user_id !== null ? $user_id : get_current_user_id();

        $post_data = [
            'post_title'  => $title,
            'post_type'   => 'mo_r_match_user',
            'post_status' => 'publish',
            'post_author' => $post_author,
        ];

        $post_id = wp_insert_post($post_data);
        if (is_wp_error($post_id)) {
            return false;
        }

        update_post_meta($post_id, 'match_id', $match_id);

        if ($user_id !== null) {
            update_post_meta($post_id, 'user_id', $user_id);
        }
        if ($team_id !== null) {
            update_post_meta($post_id, 'team_id', $team_id);
        }

        update_post_meta($post_id, 'paid', '0');
        update_post_meta($post_id, 'mo_org_verify', 'pending');

        return $post_id;
    }

    /**
     * نمایش فرم
     */
    private function renderForm(): void
    {
        $all_matches = get_posts([
            'post_type' => 'mo_match',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'meta_query' => [
                [
                    'key' => 'mo_match_status',
                    'value' => ['accept', 'start_match', 'table_created'],
                    'compare' => 'IN',
                ],
            ],
            'orderby' => 'date',
            'order' => 'DESC',
        ]);

        // گرفتن نوع همه‌ی مسابقات یک‌جا
        $match_types = [];
        foreach ($all_matches as $match) {
            $match_types[$match->ID] = get_post_meta($match->ID, 'knockout_table_type', true);
        }

        // لیست بازیکنان
        $players = get_users([
            'role' => 'mo_player',
            'orderby' => 'display_name',
            'order' => 'ASC',
            'number' => -1,
        ]);

        // لیست تیم‌ها
        $teams = get_posts([
            'post_type' => 'mo_team',
            'posts_per_page' => -1,
            'post_status' => 'publish',
            'orderby' => 'title',
            'order' => 'ASC',
        ]);

        // آماده‌سازی JSON برای Select2
        $players_for_select2 = [];
        foreach ($players as $user) {
            $players_for_select2[] = [
                'id' => (int) $user->ID,
                'text' => $user->display_name . ' (' . $user->user_login . ')'
            ];
        }

        $teams_for_select2 = [];
        foreach ($teams as $team) {
            $teams_for_select2[] = [
                'id' => (int) $team->ID,
                'text' => $team->post_title
            ];
        }

        $players_json = wp_json_encode($players_for_select2, JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);
        $teams_json   = wp_json_encode($teams_for_select2,   JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT);

        if (json_last_error() !== JSON_ERROR_NONE) {
            $players_json = '[]';
            $teams_json   = '[]';
        }

        $this->render_view('wordpress_admin_panel/register_players_form', [
            'matches'       => $all_matches,
            'match_types'   => $match_types,
            'players'       => $players,
            'teams'         => $teams,
            'players_json'  => $players_json,
            'teams_json'    => $teams_json,
            'max_players'   => $this->max_players,
            'notices'       => $this->notice->show_notices_bootrtrap($this->notice),
        ], 0);
    }

    protected function isUserOrganizerOfMatch($match_post): bool
    {
        return $match_post->post_author == $this->userModel->user_id();
    }

    protected function isMatchAccepted(?string $status): bool
    {
        $confirmed_status = ["accept", "start_match", "table_created", "end_match"];
        return in_array($status, $confirmed_status);
    }
}