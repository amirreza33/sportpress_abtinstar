<?php

namespace App\inc;

use App\controller\dashboard;
use App\controller\org_create_round_1;
use App\controller\orgDisPlayer;
use App\handler\NewsHandler;
use App\handler\orgEliminationTable\KnockoutHandler;
use App\model\mo_frame;
use App\model\mo_game;
use App\model\mo_match;
use App\model\mo_news;
use App\model\round1MatchesModel;
use App\model\user;
use App\handler\orgEliminationTable\LeaguePlayerHandler;
use App\handler\orgEliminationTable\LeagueTeamHandler;
class OrgEliminationTableHelper extends dashboard
{
    protected $wpdb ;
    protected $table ;
    public $model;
    public $modelGame;
    public $modelFrame;
    public $prepare;
    public $user;
    public $calculator;
    public $model_match;
    public $orgDisplayPlayer ;
    public $type;
    protected $round1Model;
    public function __construct()
    {
        global $wpdb;
        parent::__construct();
        $this->user             = user::get_instance();
        $this->wpdb             = $wpdb;
        $this->table            = $wpdb->prefix . 'round1_matches';
        $this->round1Model      = new round1MatchesModel();
        $this->modelGame        = new mo_game();
        $this->modelFrame       = new mo_frame();
        $this->prepare          = new RoundMatchInputPreparer();
        $this->calculator       = new EliminationCalculator();
        $this->model_match      = new mo_match();
        $this->orgDisplayPlayer = new orgDisPlayer() ;
    }
    public function resolve_handler($type, $inputs)
    {
        return match ($type) {
            'Knockout'               => new KnockoutHandler($this->table, $type, $inputs),
            'doubleElimination'      => new DoubleEliminationHandler($this->table, $type, $inputs),
            'league'                 => new LeaguePlayerHandler($this->table, $type, $inputs),
            'leagueTeam'             => new LeagueTeamHandler($this->table, $type, $inputs),
        };
    }

    public function getRegisteredPlayersCount(int $matchId): int
    {
        if (!$matchId) {
            return 0; // اگر ID معتبر نباشد، 0 برگردان
        }
        // دریافت لیست بازیکنان ثبت‌نام‌شده با استفاده از متد موجود
        $players = $this->orgDisplayPlayer->getRegisteredPlayers($matchId, false, true);
        // برگرداندن تعداد بازیکنان
        return count($players);
    }

    public function get_loser_players_count($match_id){
        $losers_ids = $this->getAllLosersIds($match_id);
        return count($losers_ids) ;
    }

    /**
     * گرفتن همه ID بازنده‌ها از losers_pool برای یک مسابقه
     * - خروجی: آرایه indexed عددی [1 => ID1, 2 => ID2, ...] (loser_player_id یا loser_team_id)
     * - ORDER BY id ASC (ساده، می‌تونی به round_from تغییر بدی)
     *
     * @param int $match_id شناسه مسابقه
     * @return array آرایه IDها (مثل [1 => 154, 2 => 200]) یا [] اگر خالی
     */
    protected function getAllLosersIds(int $match_id): array
    {
        global $wpdb;
        $table = $wpdb->prefix . 'losers_pool';

        // کوئری ساده: همه رکوردهای match_id، ORDER BY id ASC
        $losers = $wpdb->get_results($wpdb->prepare(
            "SELECT loser_player_id, loser_team_id FROM $table WHERE match_id = %d ORDER BY id ASC",
            $match_id
        ), ARRAY_A);

        if (empty($losers)) {
            return [];  // خالی برگردون
        }

        // استخراج ID (player یا team) و index عددی
        $losers_ids = [];
        $index = 1;
        foreach ($losers as $loser) {
            $id = $loser['loser_player_id'] ?: $loser['loser_team_id'];  // اولویت player، بعد team
            if ($id) {
                $losers_ids[$index] = (int) $id;  // کلید عددی، مقدار int ID
                $index++;
            }
        }

        return $losers_ids;  // مثلاً [1 => 154, 2 => 200, ...]
    }

    public function get_loser_players(int $matchId): array
    {

        $loser_ids = $this->getAllLosersIds($matchId);

        $meta_query = [
            [
                'key' => 'match_id',
                'value' => $matchId,
                'compare' => '=',
            ],
        ];




        $args = [
            'post_type' => 'mo_r_match_user',
            'posts_per_page' => -1,
            'post__in' => $loser_ids,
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

    private function get_nearest_power_of_two($totalplayers){
        // اگر عدد کمتر از 1 بود، 2 برگردان
        if ($totalplayers < 1) {
            return 2;
        }

        $power = 1;
        while ($power < $totalplayers) {
            $power *= 2;

        }
        return $power;
    }

    public function validate_round1_teams(array $round1Teams,$teams): array {

        $errors = [];
        $teamcount = count($teams) ;
        $nearest_pwer_of_tow = $this->get_nearest_power_of_two($teamcount) ;

        $avilablerest = $nearest_pwer_of_tow - $teamcount ;

        // 1. بررسی پر بودن همه فیلدها
        $restcount= 0 ;
        foreach ($round1Teams as $pos => $teamId) {
            if($teamId == "rest"){
                $restcount++ ;
            }

            if ($teamId == "" || $teamId == null) {

                $this->notice->set_notice("empty$pos","فیلد شماره $pos خالی است" , "error") ;
                $errors[] = "فیلد جایگاه {$pos} خالی است. لطفا همه فیلدها را پر کنید.";
            }
        }

        if($avilablerest != $restcount) {
            $this->notice->set_notice("restcheck"," در این جدول فقط $avilablerest استراحت باید باشد " , "error") ;
        }
        if (!empty($errors)) {
            return [false, $errors];
        }

        // 2. بررسی تکراری نبودن تیم‌ها (مقدار 'rest' استثناست)
        $teamsFiltered = array_filter($round1Teams, function($val){
            return $val !== 'rest';
        });
        if (count($teamsFiltered) !== count(array_unique($teamsFiltered))) {
            $this->notice->set_notice("repetetive","هر تیم فقط می‌تواند در یک جایگاه حضور داشته باشد. تیم‌های تکراری وجود دارد" , "error") ;
            $errors[] = "هر تیم فقط می‌تواند در یک جایگاه حضور داشته باشد. تیم‌های تکراری وجود دارد.";
        }

        // 3. بررسی اینکه دو استراحت پشت سر هم نباشد
        // مرتب‌سازی آرایه بر اساس کلید (جایگاه) برای بررسی ترتیب
        ksort($round1Teams);
        $prevRest = false;
        foreach ($round1Teams as $pos => $val) {
            if ($val === 'rest') {
                if ($prevRest) {
                    $posminus = $pos-1 ;
                    $this->notice->set_notice("restre$posminus,$pos","دو جایگاه استراحت پشت سر هم مجاز نیستند (بین جایگاه {$posminus} و {$pos})." , "error") ;

                    $errors[] = "دو جایگاه استراحت پشت سر هم مجاز نیستند (بین جایگاه {$posminus} و {$pos}).";
                    break;
                }
                $prevRest = true;
            } else {
                $prevRest = false;
            }
        }

        if (!empty($errors)) {

            return [false, $errors];
        }

        return [true, []];
    }

    /**
     * ذخیره یا به‌روزرسانی داده‌های راند اول
     *
     * @param int $matchId
     * @param array $round1Teams آرایه [position => team_post_id | 'rest']
     * @param int $roundNumber شماره راند (معمولاً 1)
     * @param string|null $matchType نوع مسابقه (اختیاری)
     * @return bool موفقیت یا عدم موفقیت
     */
    public function saveRound1(int $matchId, array $round1Teams, int $roundNumber = 1, ?string $matchType = null,$table_type="winner"): bool
    {

        if (empty($round1Teams) || !$matchId) {
            $this->notice->set_notice('invalid_data', 'داده‌های راند اول ناقص است.', 'error');
            return false;
        }

        if (!in_array($table_type, ['winner', 'loser'])) {
            $table_type = 'winner';
            $this->notice->set_notice('invalid_table_type', 'نوع جدول نامعتبر است. از  استفاده شد.', 'error');
        }

        // ابتدا رکوردهای قبلی این راند و مسابقه را حذف می‌کنیم

        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        $delete_result = $wpdb->delete(
            $table,
            [
                'match_id' => $matchId,
                //'round_number' => $roundNumber,
                'table_type' => $table_type,  // ADDED: فقط winners یا losers پاک بشه
            ],
            ['%d', '%s']  // ADDED: %s برای table_type
        );

        // سپس داده‌ها را درج می‌کنیم

        foreach ($round1Teams as $position => $teamId) {
            $teamIdToSave = ($teamId === 'rest') ? null : intval($teamId);

            $insertData = [
                'match_id' => $matchId,
                'round_number' => $roundNumber,
                'position' => intval($position),
                'match_type' => $matchType,
                'game_id' => null, // در صورت نیاز مقداردهی شود
                'table_type' => $table_type,  // ADDED: ست کردن table_type (winners یا losers)
            ];

            if ($matchType == "teamEvent" OR $matchType == "leagueTeam") {
                $insertData["team_id"] = $teamIdToSave;
            }
            elseif ($matchType == "Knockout" OR $matchType == "doubleElimination"
                OR $matchType == "doubleEliminationGroup" OR $matchType == "league") {
                $insertData["player_id"] = $teamIdToSave;
            }

            $insertedId = $this->round1Model->insert($insertData);
            if (!$insertedId) {
                $this->notice->set_notice('db_error', "خطا در ذخیره جایگاه {$position}.", 'error');
                return false;
            }
        }

        $this->notice->set_notice('round1_saved', 'داده‌های راند اول با موفقیت ذخیره شدند.', 'success');
        return true;
    }

    public function getEliminationDataHelper($matchId,$knockout_type, $table_type)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // ADDED: تابع کمکی برای محاسبه total rounds بر اساس bracket
        $getTotalRoundsForBracket = function(int $matchId, string $bracketType) use ($wpdb, $table): int {
            $firstRoundCount = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
                $matchId,
                $bracketType
            ));

            if (!$firstRoundCount || $firstRoundCount < 1) {
                return 0;
            }

            $count = (int) $firstRoundCount;
            $rounds = 0;
            while ($count > 1) { // FIXED: >1 برای جلوگیری از infinite loop
                $rounds++;
                $count = (int) ceil($count / 2);
            }

            // برای losers' bracket، معمولاً 1 راند بیشتر (طولانی‌تر)
            if ($bracketType === 'loser') {
                $rounds += 1;
            }

            return $rounds + 1;
        };

        $winnersTable = [];
        $losersTable = [];

        // FIXED: firstRoundCount با table_type (برای winners پیش‌فرض)
        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
            $matchId,
            $table_type  // 'winner' یا 'loser'
        ));

        if (!$firstRoundCount) {
            // اگر خالی، آرایه خالی برگردون (برای bracket مشخص‌شده)
            return array(
                "winners_tabel" => $winnersTable,
                "losers_tabel" => $losersTable  // خالی اگر single یا losers ساخته نشده
            ) ;
        }

        // ADDED: محاسبه totalRounds با تابع کمکی (دقیق‌تر از while قدیمی)
        $totalRounds = $getTotalRoundsForBracket($matchId, $table_type);

        // FIXED: roundCounts بر اساس totalRounds (بدون while loop قدیمی، منحصربه‌فرد)
        $roundCounts = [];
        $currentCount = (int) $firstRoundCount;
        for ($r = 1; $r <= $totalRounds; $r++) {
            $roundCounts[] = $currentCount;
            $currentCount = (int) ceil($currentCount / 2);
            if ($currentCount <= 1) {
                $roundCounts[] = 1; // راند نهایی
                break;
            }
        }

        // حالا برای هر راند بر اساس تعداد ردیف‌ها داده‌ها را می‌گیریم
        foreach ($roundCounts as $roundIndex => $roundCount) {
            $roundNumber = $roundIndex + 1;

            // FIXED: rows با فیلتر table_type
            $rows = $wpdb->get_results($wpdb->prepare(
                "SELECT * FROM $table WHERE match_id = %d AND round_number = %d AND (table_type = %s ) ORDER BY position ASC",
                $matchId,
                $roundNumber,
                $table_type
            ), ARRAY_A);

            // ساخت آرایه ایندکس شده بر اساس position برای دسترسی سریع (بدون تغییر)
            $rowsByPosition = [];
            foreach ($rows as $row) {
                $rowsByPosition[(int)$row['position']] = $row;
            }

            $roundEntries = [];

            // حلقه از 1 تا تعداد ردیف‌های این راند (بدون تغییر)
            for ($pos = 1; $pos <= $roundCount; $pos++) {
                if (isset($rowsByPosition[$pos])) {
                    $displayName = $this->getDisplayName($rowsByPosition[$pos]);
                } else {
                    $displayName = 'نامشخص'; // یا 'استراحت' برای byes
                }
                $roundEntries[] = $displayName;
            }

            // FIXED: ذخیره در آرایه مناسب بر اساس table_type
            if ($table_type == 'loser') {
                $losersTable["round_$roundNumber"] = $roundEntries;
            } else {
                $winnersTable["round_$roundNumber"] = $roundEntries;
            }
        }

        // ADDED: برای double-elimination، هر دو bracket رو محاسبه و برگردون (اگر table_type='winner' پیش‌فرض)
        if ($table_type == 'winner') {
            // محاسبه losers هم (اگر double باشه)
            if ($knockout_type == 'doubleElimination' OR $knockout_type == 'doubleEliminationGroup') {
                $losersData = $this->getEliminationDataHelper($matchId, $knockout_type,'loser'); // recursive کال برای losers
                $losersTable = $losersData["losers_tabel"] ?? [];
            }
        }

        $result = $this->displayFrameResults($matchId);

        return [
            "winners_final"    => $result['final'],
            "losers_final"     => $result['final_losers'],
            "winners_tabel"    => $winnersTable,
            "losers_tabel"     => $losersTable  // خالی اگر single یا losers ساخته نشده
        ];
    }



    public function displayFrameResults($matchId)
    {
        global $wpdb;
        $ids = $wpdb->get_col(
            $wpdb->prepare(
                "
        SELECT post_id
        FROM {$wpdb->postmeta}
        WHERE meta_key = %s
          AND meta_value = %d
        ",
                'match_id',
                $matchId
            )
        );

        $post_ids = get_posts([
            'post_type' => 'mo_game',
            'post__in'  => $ids,
            'fields'    => 'ids',
            'orderby'   => 'post__in',
            'posts_per_page' => -1,
        ]);

        $placeholders1 = implode(',', array_fill(0, count($post_ids), '%d'));


        $sql = $wpdb->prepare(
            "
            SELECT *
            FROM {$wpdb->postmeta}
            WHERE post_id IN ($placeholders1)
            ",
            $post_ids
        );

        $meta_rows = $wpdb->get_results($sql);

        $winnersID   = [];
        $losersID    = [];

        foreach ($meta_rows as $row)
        {
            if ($row->meta_key == 'table_type')
            {
                if ($row->meta_value == 'winner') $winnersID[] = $row->post_id;
                else if ($row->meta_value == 'loser') $losersID[] = $row->post_id;
            }
        }
        $games       = [];
        $games_loser = [];
        foreach ($meta_rows as $row) {
            $post_id = $row->post_id;
            if (in_array($post_id,$winnersID)) {
                if (!isset($games[$post_id])) {
                    $games[$post_id] = [
                        'round_number' => null,
                        'game_id' => $post_id,
                    ];
                }

                switch ($row->meta_key) {
                    case 'round_number':
                        $games[$post_id]['round_number'] = (int)$row->meta_value;
                        break;
                    case 'final_winner_id' :
                        $games[$post_id]['final_winner_id'] = $row->meta_value;
                        break;
                    case 'final_loser_id' :
                        $games[$post_id]['final_loser_id'] = $row->meta_value;
                        break;
                }
            }
            else if (in_array($post_id,$losersID)) {
                if (!isset($games_loser[$post_id])) {
                    $games_loser[$post_id] = [
                        'round_number' => null,
                        'game_id' => $post_id,
                    ];
                }

                switch ($row->meta_key) {
                    case 'round_number':
                        $games_loser[$post_id]['round_number'] = (int)$row->meta_value;
                        break;
                    case 'final_winner_id' :
                        $games_loser[$post_id]['final_winner_id'] = $row->meta_value;
                        break;
                    case 'final_loser_id' :
                        $games_loser[$post_id]['final_loser_id'] = $row->meta_value;
                        break;
                }
            }
        }


        $games_by_round = [];
        foreach ($games as $game) {
            $games_by_round['round_' . $game['round_number']] = $game;
        }

        $sql = $wpdb->prepare(
            "
        SELECT *
        FROM {$wpdb->postmeta}
        WHERE meta_key = %s
          AND meta_value IN ($placeholders1)
    ",
            array_merge(['game_id'], $post_ids)
        );

        $frame_ids = $wpdb->get_results($sql);

        $frameWinners = [];
        $frameLosers = [];

        foreach ($frame_ids as $frame)
        {
            if (in_array($frame->meta_value,$winnersID)) $frameWinners[] = $frame->post_id;
            if (in_array($frame->meta_value,$losersID)) $frameLosers[] = $frame->post_id;
        }

        $placeholders = implode(',', array_fill(0, count($frameWinners), '%d'));

        $prepare_args = $frameWinners;

        if (!empty($prepare_args))
        {
            $sql = $wpdb->prepare(
                "
            SELECT *
            FROM {$wpdb->postmeta}
            WHERE post_id IN ($placeholders) 
            ORDER BY post_id ASC
            ",
                $prepare_args
            );

            $meta_rows = $wpdb->get_results($sql);
            $frames       = [];
            $results      = [];

            foreach ($meta_rows as $row) {
                $post_id = $row->post_id;
                $frames[$post_id][$row->meta_key] = $row->meta_value;
            }

            foreach ($frames as $frame) {
                if ($frame['mo_frame_status'] == 'end_frame' && $frame['result'] != 'draw')
                {
                    $game_id     = $frame['game_id'];
                    $winner_id   = $frame['winner_id'];
                    $loser_id    = $frame['loser_id'];
                    $winner_name = $frame['winner_name'];
                    $loser_name  = $frame['loser_name'];

                    if (!isset($results[$game_id][$loser_id])) {
                        $results[$game_id][$loser_id] = [
                            'name' => $loser_name,
                            'winner_id' => $loser_id,
                            'wins' => $results[$game_id][$loser_id]['wins'] ?? 0
                        ];
                    }

                    if (!isset($results[$game_id][$winner_id])) {
                        $results[$game_id][$winner_id] = [
                            'name' => $winner_name,
                            'winner_id' => $winner_id,
                            'wins' => 1
                        ];
                    }

                    else
                    {
                        $results[$game_id][$winner_id]['wins']++;
                    }

                }
            }

            $results_by_name = [];

            foreach ($results as $game_id => $players) {
                $results_by_name[$game_id] = []; // آرایه جدید برای بازی

                foreach ($players as $player_id => $player_data) {
                    $name = $player_data['name'];
                    $results_by_name[$game_id][$name] = $player_data;
                }
            }

        }
        $final = [];
        foreach ($games as $gameId => $gameData) {
            $keys = array_keys($results_by_name[$gameId] ?? []);
            foreach ($keys as $key)
            {
                $final['round_'.$gameData['round_number']][$key] =
                    $results_by_name[$gameId][$key] ?? '';

                $res = $results_by_name[$gameId][$key]['winner_id'];

                if(isset($gameData['final_winner_id']) && $gameData['final_winner_id'] == $res)
                {
                    $final['round_'.$gameData['round_number']][$key]['status'] = 'winner';
                }elseif (isset($gameData['final_loser_id']) && $res == $gameData['final_loser_id'])
                {
                    $final['round_'.$gameData['round_number']][$key]['status'] = 'loser';
                }
            }

        }


        $placeholders = implode(',', array_fill(0, count($frameLosers), '%d'));

        $prepare_args = $frameLosers;

        if (!empty($prepare_args))
        {
            $sql = $wpdb->prepare(
                "
            SELECT *
            FROM {$wpdb->postmeta}
            WHERE post_id IN ($placeholders) 
            ORDER BY post_id ASC
            ",
                $prepare_args
            );

            $meta_rows = $wpdb->get_results($sql);
            $frames       = [];
            $results      = [];

            foreach ($meta_rows as $row) {
                $post_id = $row->post_id;
                $frames[$post_id][$row->meta_key] = $row->meta_value;
            }

            foreach ($frames as $frame) {
                if ($frame['mo_frame_status'] == 'end_frame' && $frame['result'] != 'draw')
                {
                    $game_id     = $frame['game_id'];
                    $winner_id   = $frame['winner_id'];
                    $loser_id    = $frame['loser_id'];
                    $winner_name = $frame['winner_name'];
                    $loser_name  = $frame['loser_name'];

                    if (!isset($results[$game_id][$loser_id])) {
                        $results[$game_id][$loser_id] = [
                            'name' => $loser_name,
                            'winner_id' => $loser_id,
                            'wins' => $results[$game_id][$loser_id]['wins'] ?? 0
                        ];
                    }

                    if (!isset($results[$game_id][$winner_id])) {
                        $results[$game_id][$winner_id] = [
                            'name' => $winner_name,
                            'winner_id' => $winner_id,
                            'wins' => 1
                        ];
                    }

                    else
                    {
                        $results[$game_id][$winner_id]['wins']++;
                    }

                }
            }

            $results_by_name = [];

            foreach ($results as $game_id => $players) {
                $results_by_name[$game_id] = []; // آرایه جدید برای بازی

                foreach ($players as $player_id => $player_data) {
                    $name = $player_data['name'];
                    $results_by_name[$game_id][$name] = $player_data;
                }
            }

        }
        $finalLosers = [];
        foreach ($games_loser as $gameId => $gameData) {
            $keys = array_keys($results_by_name[$gameId] ?? []);
            foreach ($keys as $key)
            {
                $finalLosers['round_'.$gameData['round_number']][$key] =
                    $results_by_name[$gameId][$key] ?? '';

                $res = $results_by_name[$gameId][$key]['winner_id'];

                if(isset($gameData['final_winner_id']) && $gameData['final_winner_id'] == $res)
                {
                    $finalLosers['round_'.$gameData['round_number']][$key]['status'] = 'winner';
                }elseif (isset($gameData['final_loser_id']) && $res == $gameData['final_loser_id'])
                {
                    $finalLosers['round_'.$gameData['round_number']][$key]['status'] = 'loser';
                }
            }

        }
        return [
            'final'        => $final,
            'final_losers' => $finalLosers
        ];
    }

    /**
     * دریافت نام نمایش برای یک ردیف از جدول round1_matches
     * اگر team_id موجود بود نام تیم را می‌گیرد
     * در غیر اینصورت اگر player_id موجود بود نام بازیکن را می‌گیرد
     * اگر هیچکدام نبود 'استراحت' برمی‌گرداند
     *
     * @param array $row
     * @return string
     */
    protected function getDisplayName(array $row): string
    {

        if (!empty($row['team_id']) AND $row['team_id'] != null ) {

            $teamPost = get_post($row['team_id']);
            if ($teamPost) {
                $teamName = get_post_meta($row['team_id'], 'team_name', true);
                if ($teamName) {
                    return esc_html($teamName);
                }
                return esc_html($teamPost->post_title);
            }
        } elseif (!empty($row['player_id'])) {

            $player_id = get_post_meta($row['player_id'],"user_id",true);
            $player = get_userdata($player_id) ;
            if ($player) {
                return esc_html($player->display_name);
            }
        }
        return 'استراحت';
    }

    public function update_match_status_to_start_match($matchId){
        // تغییر وضعیت مسابقه به start_match
        $current = get_post_meta($matchId,"mo_match_status",true) ;
        $updated = update_post_meta($matchId, 'mo_match_status', 'start_match');
        if($updated){
            $this->notice->set_notice('update_done', 'وضعیت مسابقه با موفقیت اپدیت شد', 'success');
            return true;
        }
        if (!$updated AND $current != "start_match") {
            $this->notice->set_notice('update_failed', 'خطا در به‌روزرسانی وضعیت مسابقه.', 'error');
            return false;
        }
    }
    public function handel_create_table_koncout($matchId,$knockout_table_type,$table_type="winner")
    {
        if ($table_type == "winner") {
            $player_count = $this->getRegisteredPlayersCount($matchId);
            $players = $this->orgDisplayPlayer->getRegisteredPlayers($matchId, false, true);
            $round1Teams = $this->inputs['round1_teams'] ?? [];
        }

        if ($table_type == "loser") {


            $player_count = $this->get_loser_players_count($matchId);

            $players = $this->get_loser_players($matchId);

            $round1Teams = $this->inputs['round1_teams'] ?? [];
        }


        if (isset($this->inputs["save_round1"])) {

            if (empty($round1Teams)) {
                $this->notice->set_notice("notsentdata", "اطلاعات بازیکن ها یا تیم ها ارسال نشده است", "error");

            }



            if ($this->validate_round1_teams($this->inputs["round1_teams"], $players)[0]) {
                //var_dump($this->inputs["round1_teams"]);
                //var_dump($this->validate_round1_teams($this->inputs["round1_teams"], $players)[0]);
                //wp_die("test stop");
                $saved = $this->saveRound1($matchId, $round1Teams, 1, $knockout_table_type, $table_type);
                if ($saved) {

                    $handler = new NewsHandler();
                    $action = mo_news::ACTIONS['START_TOURNAMENT'];
                    $dataNews = [
                        'match_id' => $matchId
                    ];
                    //ثبت خبر شروع تورنومنت
                    $handler->handle($action,$dataNews);


                    $this->completeEliminationTable($matchId, 1, $table_type);
                    // در صورت نیاز می‌توانید وضعیت مسابقه را تغییر دهید یا ریدایرکت کنید
                    if ($table_type == "winner") {
                        $this->update_match_status_to_create_table($matchId);
                    }
                    if ($table_type == "loser") {
                        {
                            $this->update_match_status_to_create_loser_table($matchId);
                        }


                        $this->notice->set_notice("acceptsaved", "اطلاعات با موفقیت ذخیره شد", "success");

                    }
                }

            }

        }

        $round1_teams = "";
        if (isset($this->inputs["round1_teams"])) {
            $round1_teams = $this->inputs["round1_teams"];
        }

        $users = [];
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'register_round1_with_excel')
        {
            $c = new org_create_round_1();
            $users = $c->get_excel_data_callback();
        }
        $this->render_view("org_create_round_1", array(
            'users' => $users,
            "match_id" => $matchId,
            "team_count" => $player_count,
            "teams" => $players,
            "round1_teams" => $round1Teams,
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
        ));

    }

    public function update_match_status_to_create_loser_table($matchId){
        // تغییر وضعیت مسابقه به start_match
        $current = get_post_meta($matchId,"mo_match_status",true) ;
        $updated = update_post_meta($matchId, 'mo_match_status', 'create_loser_table');
        if($updated){
            $this->notice->set_notice('update_done_create_loser_table', 'وضعیت مسابقه به ساخت جدول حذفی بازنده ها تغییر کرد', 'success');
            return true;
        }
        if (!$updated AND $current != "start_match") {
            //$this->notice->set_notice('update_failed', 'خطا در به‌روزرسانی وضعیت مسابقه.', 'error');
            return false;
        }
    }

    public function update_match_status_to_create_table($matchId){
        // تغییر وضعیت مسابقه به start_match
        $current = get_post_meta($matchId,"mo_match_status",true) ;
        $updated = update_post_meta($matchId, 'mo_match_status', 'table_created');
        if($updated){
            $this->notice->set_notice('update_done_create_table', 'وضعیت مسابقه با موفقیت اپدیت شد', 'success');
            return true;
        }
        if (!$updated AND $current != "start_match") {
            //$this->notice->set_notice('update_failed', 'خطا در به‌روزرسانی وضعیت مسابقه.', 'error');
            return false;
        }
    }

    /**
     * تابع اصلی برای تکمیل جدول حذفی از راند 1 تا آخرین راند موجود
     *
     * @param int $matchId
     * @return void
     */
    public function completeEliminationTable(int $matchId,$round_number,$table_type="winner")
    {

        $maxRound = $this->getMaxRoundNumber($matchId,$table_type);

        if (!$maxRound) {
            $this->notice->set_notice('no_round_data', 'داده‌ای برای مسابقه یافت نشد.', 'error');
            return;
        }

        $roundData = $this->getRoundData($matchId, $round_number,$table_type);

        if (empty($roundData)) {
            $this->notice->set_notice('round data empty', 'round data empty', 'error');

        }
        $nextRoundNumber = $round_number + 1;

        $this->processRoundMatches($matchId, $round_number, $nextRoundNumber, $roundData , $table_type );

        /*  for ($round_number = 1; $round_number <= $maxRound; $round_number++) {

          }*/


        $this->notice->set_notice('elimination_table_completed', 'جدول حذفی با موفقیت تکمیل شد.', 'success');
    }

    /**
     * استخراج جفت بازی از داده‌های راند بر اساس ایندکس
     *
     * @param array $roundData
     * @param int $index
     * @return array
     */
    protected function getMatchPair(array $roundData, int $index): array
    {

        $pos1 = $roundData[$index]['position'];
        $team1 = $roundData[$index]['team_id'];
        $player1 = $roundData[$index]['player_id'];
        $round_number = $roundData[$index]['round_number'];

        $pos2 = null;
        $team2 = null;
        $player2 = null;

        if (isset($roundData[$index + 1])) {
            $pos2 = $roundData[$index + 1]['position'];
            $team2 = $roundData[$index + 1]['team_id'];
            $player2 = $roundData[$index + 1]['player_id'];
        }

        return [
            'pos1' => $pos1,
            'team1' => $team1,
            'player1' => $player1,
            'round_number' => $round_number,
            'pos2' => $pos2,
            'team2' => $team2,
            'player2' => $player2,
        ];
    }

    /**
     * بررسی وجود بازی قبلی با مشخصات داده شده
     *
     * @param int $matchId
     * @param int $roundNumber
     * @param int $pos1
     * @param int|null $pos2
     * @return bool
     */
    protected function isGameAlreadyExists(int $matchId, int $roundNumber, int $pos1, ?int $pos2,$player_1,$table_type="winner"): bool
    {
        $args = [
            'post_type' => 'mo_game',
            'post_status' => ['publish'],
            'meta_query' => [
                ['key' => 'match_id', 'value' => $matchId, 'compare' => '='],
                ['key' => 'round_number', 'value' => $roundNumber, 'compare' => '='],
                ['key' => 'player_1', 'value' => $player_1, 'compare' => '='],
                ['key' => 'table_type', 'value' => $table_type, 'compare' => '='],

            ],
            'posts_per_page' => 1,
        ];



        $posts = get_posts($args);

        return !empty($posts);
    }


    /**
     * پردازش بازی‌های یک راند: ثبت بازی‌ها و درج تیم‌های برنده در راند بعدی
     *
     * @param int $matchId
     * @param int $round_number
     * @param int $nextRoundNumber
     * @param array $roundData
     * @return void
     */
    protected function processRoundMatches(int $matchId, int $round_number, int $nextRoundNumber, array $roundData ,$table_type="winner")
    {

        $games_count = count($roundData)/2 ;

        $match_type = $roundData[0]['match_type'] ;
        for ($i = 0; $i < count($roundData); $i += 2) {

            $matchPair = $this->getMatchPair($roundData, $i);



            if ($this->isGameAlreadyExists($matchId, $round_number, $matchPair['pos1'], $matchPair['pos2'],$matchPair["team1"],$table_type)) {

                continue;
            }
            if ($this->isGameAlreadyExists($matchId, $nextRoundNumber, $matchPair['pos1'], $matchPair['pos2'],$matchPair["team1"],$table_type)) {

                continue;
            }

            if($match_type == "teamEvent" || $match_type == "leagueTeam")  $team_or_player = "team" ;
            if($match_type == "Knockout" OR $match_type=="doubleElimination" OR $match_type=="doubleEliminationGroup"
            OR $match_type == "league")   $team_or_player = "player" ;


            if ($matchPair[$team_or_player.'1'] === null && $matchPair[$team_or_player.'2'] === null) {
                // هر دو استراحت، نادیده گرفته می‌شود

                continue;
            }


            if ($matchPair[$team_or_player.'1'] === null) {

                $this->handleRestWin($matchId, $nextRoundNumber, $matchPair['team2'], $matchPair['player2'], $round_number, $matchPair['pos1'], $matchPair['pos2'],$table_type);
            } elseif ($matchPair[$team_or_player.'2'] === null) {

                $this->handleRestWin($matchId, $nextRoundNumber, $matchPair['team1'], $matchPair['player1'], $round_number, $matchPair['pos1'], $matchPair['pos2'],$table_type);

            } else {

                $this->handleNormalMatch($matchId, $round_number, $matchPair,$table_type);
            }
        }
    }

    /**
     * پردازش حالت بازی عادی بین دو تیم
     *
     * @param int $matchId
     * @param int $round_number
     * @param array $matchPair
     * @return void
     */
    protected function handleNormalMatch(int $matchId, int $round_number, array $matchPair,$table_type)
    {

        $this->modelGame->createGame(
            $matchId,
            $matchPair['team1'],
            $matchPair['team2'],
            $matchPair['player1'],
            $matchPair['player2'],
            $round_number,
            $matchPair['pos1'],
            $matchPair['pos2'],
            $this->notice
            ,
            $table_type,
            2
        );
        // تیم‌ها هنوز به راند بعدی نمی‌روند چون بازی انجام نشده است
    }


    /**
     * پردازش حالت برنده شدن تیم مقابل استراحت (rest)
     *
     * @param int $matchId
     * @param int $nextRoundNumber
     * @param int|null $winnerTeamId
     * @param int|null $winnerPlayerId
     * @param int $round_number
     * @param int $pos1
     * @param int|null $pos2
     * @return void
     */
    protected function handleRestWin(int $matchId, int $nextRoundNumber, ?int $winnerTeamId, ?int $winnerPlayerId, int $round_number,  $pos1,$pos2,$table_type,$single_team=1)
    {
        // محاسبه پوزیشن اول راند بعدی (بدون تغییر: بر اساس کوچک‌ترین پوزیشن فعلی)
        $position_next_round = (int) ceil(min($pos1, $pos2 ?? $pos1) / 2);

// محاسبه پوزیشن دوم راند بعدی بر اساس پوزیشن اول (جفت‌سازی: فرد → +1، زوج → -1)
        if ($position_next_round % 2 == 1) {
            // اگر پوزیشن اول فرد است (مثل 1, 3, 5)، پوزیشن دوم = عدد بعدی (زوج)
            $position_next_round2 = $position_next_round + 1;
        } else {
            // اگر پوزیشن اول زوج است (مثل 2, 4, 6)، پوزیشن دوم = عدد قبلی (فرد)
            $position_next_round2 = $position_next_round - 1;
        }


        // ثبت بازی با player_1 = تیم برنده، player_2 = null
        $this->modelGame->createGame($matchId, $winnerTeamId, null, $winnerPlayerId, null, $nextRoundNumber, $position_next_round, $position_next_round2,$this->notice,$table_type);

        // درج تیم برنده در راند بعدی
        $this->insertNextRoundEntry($matchId, $nextRoundNumber, $winnerTeamId, $winnerPlayerId,$pos1,$pos2,$table_type);
    }

    /**
     * درج رکورد تیم یا بازیکن برنده در راند بعدی در اولین پوزیشن خالی
     *
     * @param int $matchId
     * @param int $roundNumber
     * @param int|null $teamId
     * @param int|null $playerId
     * @return int|false
     */
    protected function insertNextRoundEntry(int $matchId, int $roundNumber, ?int $teamId, ?int $playerId, $pos1, $pos2,$table_type)
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // محاسبه جایگاه در راند بعدی بر اساس نصف کوچک‌ترین جایگاه دو تیم (گرد شده به بالا)
        $position_next_round = (int) ceil(min($pos1, $pos2 ?? $pos1) / 2);

        // بررسی وجود رکورد قبلی با همان match_id، round_number و position
        $existing = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = %d AND position = %d AND table_type = %s",
            $matchId,
            $roundNumber,
            $position_next_round,
            $table_type
        ));

        if ($existing > 0) {
            // اگر رکورد قبلا وجود دارد، از درج مجدد خودداری کن
            return false;
        }

        $data = [
            'match_id' => $matchId,
            'round_number' => $roundNumber,
            'position' => $position_next_round,
            'team_id' => $teamId,
            'player_id' => $playerId,
            'match_type' => null,
            'game_id' => null,
            'table_type' => $table_type,
        ];

        $insertedId = $this->round1Model->insert($data);

        if (!$insertedId) {
            $this->notice->set_notice('next_round_insert_error', "خطا در درج تیم برنده در راند {$roundNumber}، جایگاه {$position_next_round}.", 'error');
            return false;
        }

        return $insertedId;
    }


    /**
     * دریافت داده‌های یک راند مشخص
     *
     * @param int $matchId
     * @param int $roundNumber
     * @return array
     */
    protected function getRoundData(int $matchId, int $roundNumber,$table_type="winner"): array
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        return $wpdb->get_results($wpdb->prepare(
            "SELECT * FROM $table WHERE match_id = %d AND round_number = %d AND table_type = %s ORDER BY position ASC",
            $matchId,
            $roundNumber,
            $table_type
        ), ARRAY_A);
    }


    /**
     * دریافت بیشترین شماره راند موجود برای مسابقه
     *
     * @param int $matchId
     * @return int|false
     */
    protected function getMaxRoundNumber(int $matchId, string $table_type = 'winner'): int
    {
        // FIXED: ولیدیشن table_type
        $valid_types = ['winner', 'loser'];
        $table_type = strtolower(trim($table_type));  // case fix
        if (!in_array($table_type, $valid_types)) {
            $table_type = 'winner';
            $this->notice->set_notice('invalid_table_type_maxround', "نوع جدول نامعتبر. از 'winner' استفاده شد.", 'warning');
        }
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';
        // FIXED: WHERE با table_type
        return (int) $wpdb->get_var($wpdb->prepare(
            "SELECT MAX(round_number) FROM $table WHERE match_id = %d AND table_type = %s",
            $matchId,
            $table_type  // ADDED: فیلتر bracket
        )) ?: 0;  // 0 اگر NULL
    }


}