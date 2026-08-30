<?php

namespace App\controller;


use App\inc\SMS;
use App\model\mo_automatic_match_time;
use App\model\mo_game;
use App\model\mo_match;
use App\model\mo_ticket;
use App\model\round1MatchesModel;
use App\model\user;
use AsInc\form_validate;
use AsInc\Helper;

class org_elimination_table_old extends dashboard
{
    //TODO create a oprion for title if option not exist use default for title
    public $title = "نمایش مسابقه و جدول حذفی"  ;
    public $user ;
    public $orgDisplayPlayer ;

    protected $round1Model;
    protected $model_match ;
    public $model_game;
    public $form_validate ;
    public function __construct()
    {


        parent::__construct() ;
        $this->user = user::get_instance() ;
        $this->orgDisplayPlayer = new orgDisPlayer() ;
        $this->round1Model = new round1MatchesModel();
        $this->model_match = new mo_match() ;
        $this->model_game = new mo_game();
        $this->form_validate = new form_validate() ;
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
     * محاسبه تعداد کل راندهای جدول حذفی بر اساس تعداد ردیف‌های راند اول
     * مثلاً اگر راند 1 دارای 8 ردیف باشد، خروجی 4 است (8->4->2->1)
     * اگر 32 ردیف باشد، خروجی 6 است (32->16->8->4->2->1)
     *
     * @param int $matchId
     * @return int تعداد کل راند‌ها (راند آخر)
     */
    protected function getTotalRounds(int $matchId): int
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // شمارش تعداد ردیف‌های راند اول (round_number = 1)
        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1",
            $matchId
        ));

        if (!$firstRoundCount || $firstRoundCount < 1) {
            return 0; // اگر داده‌ای وجود ندارد، 0 برگردان
        }

        $count = (int)$firstRoundCount;
        $rounds = 0;

        // حلقه برای محاسبه تعداد راند‌ها تا رسیدن به 1
        while ($count >= 1) {
            $rounds++;
            $count = (int)ceil($count / 2);
        }

        return $rounds;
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

            if($match_type == "teamEvent")  $team_or_player = "team" ;
            if($match_type == "Knockout" OR $match_type=="doubleElimination" OR $match_type=="doubleEliminationGroup")   $team_or_player = "player" ;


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
        $this->model_game->createGame($matchId, $winnerTeamId, null, $winnerPlayerId, null, $nextRoundNumber, $position_next_round, $position_next_round2,$this->notice,$table_type);

        // درج تیم برنده در راند بعدی
        $this->insertNextRoundEntry($matchId, $nextRoundNumber, $winnerTeamId, $winnerPlayerId,$pos1,$pos2,$table_type);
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

        $this->model_game->createGame(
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


       $matchType = $this->get_match_type($matchId) ;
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

            if($matchType=="teamEvent"){
                $insertData["team_id"] = $teamIdToSave ;
            }
            elseif ($matchType=="Knockout" OR $matchType=="doubleElimination" OR $matchType=="doubleEliminationGroup"){

                 $insertData["player_id"] = $teamIdToSave ;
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



    public function validation ($matchId,$matchPost,$matchStatus){
        $err = 0 ;

        if (!$matchId) {
            $this->notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');

            //$this->renderEmptyView();
            $err++ ;
        }


        if (!$matchPost) {
            $this->notice->set_notice('match_not_found', 'مسابقه یافت نشد.', 'error');

            $err++ ;
        }

        if (!$this->orgDisplayPlayer->isUserOrganizerOfMatch($matchPost)) {
            $this->notice->set_notice('no_permission', 'شما اجازه مشاهده این مسابقه را ندارید.', 'error');

            $err++;
        }




        if (!$this->orgDisplayPlayer->isMatchAccepted($matchStatus)) {
            $this->notice->set_notice('no_admin_accepted', 'مسابقه توسط ادمین تایید نشده است', 'error');

            $err++;
        }

        if($err == 0 ){
            return true ;
        }

        return false ;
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

    private function calculate_rounds($nearestPowerOfTwo){
        // محاسبه لگاریتم پایه 2 عدد ورودی
        return (int)log($nearestPowerOfTwo, 2);
    }

    private function create_round_array($round) {
        $roundNames = [] ;
        for ($i = 1; $i <= $round; $i++) {
            $roundNames[$i] = ["name" =>"دور$i",
                "round_number" => $i] ;

            if( ($round-$i)==4  ){
                $roundNames[$i] = [
                    "name"=>"یک هشتم نهایی",
                    "round_number" => $i
                    ] ;
            }

            if( ($round-$i)==3  ){
                $roundNames[$i] = ["name"=>"یک‌ چهارم نهایی",
                    "round_number" => $i] ;
            }

            if( ($round-$i)==2  ){
                $roundNames[$i] = ["name"=>"نیمه نهایی",
                    "round_number" => $i] ;
            }
            if( ($round-$i)==1  ){
                $roundNames[$i] = ["name"=>"فینال",
                    "round_number" => $i] ;
            }
            if($i == $round){
                $roundNames[$i] = ["name"=>"قهرمانی",
                    "round_number" => $i] ;
            }
        }
    }



    private function update_match_status_to_start_match($matchId){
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

    public function update_match_status_to_complete_winner_table($matchId){
        // تغییر وضعیت مسابقه به start_match
        $current = get_post_meta($matchId,"mo_match_status",true) ;
        $updated = update_post_meta($matchId, 'mo_match_status', 'complete_winner_table');
        if($updated){
            $this->notice->set_notice('update_done_create_table', 'وضعیت مسابقه به تکمیل جدول برنده ها تغییر یافت', 'success');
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

    private function calculate_matches_and_teams_in_round($rounds,$totalplayers){

        $matchesInRound = [];
        $teamsInRound = [];
        $teamsInRound[1] = $totalplayers;
        for ($i = 1; $i <= $rounds; $i++) {
            $matchesInRound[$i] = (int)ceil($teamsInRound[$i] / 2);
            if ($i < $rounds) {
                $teamsInRound[$i + 1] = $matchesInRound[$i];
            }
        }

        return [
            "matchesInRound" => $matchesInRound ,
            "teamsInRound" => $teamsInRound ,

        ] ;
    }


    /**
     * دریافت داده‌های جدول حذفی (winners و/یا losers) از دیتابیس و آماده‌سازی آرایه برای نمایش
     * - برای double-elimination: هر دو bracket رو برمی‌گردونه ("winners_tabel" و "losers_tabel").
     * - برای single-elimination: فقط "winners_tabel".
     * - table_type='winner' پیش‌فرض (برای سازگاری). اگر 'loser' پاس بدی، فقط losers برمی‌گردونه.
     *
     * @param int $matchId شناسه مسابقه
     * @param string $table_type نوع bracket ('winner' یا 'loser') - پیش‌فرض 'winner'
     * @return array آرایه ساختار یافته: ["winners_tabel" => [...], "losers_tabel" => [...]]
     */
    public function getEliminationData(int $matchId, string $table_type = 'winner'): array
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
            $knockout_type = get_post_meta($matchId, 'knockout_table_type', true);
            if ($knockout_type == 'doubleElimination' OR $knockout_type == 'doubleEliminationGroup') {
                $losersData = $this->getEliminationData($matchId, 'loser'); // recursive کال برای losers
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

    /**
     * بازنویسی تابع create_elimination_table برای نمایش نام‌ها به جای شناسه‌ها
     *
     * @param array $data
     * @param string $type_of_match
     * @return void
     */

    /*
     * array $data [
     * winners_tabel =>[
     *    round_1 => [user_ids,rest,team_ids] this count must be power of tow
     *      round_2 => [user_ids,rest,team_ids] this count must be power of tow
    *           round_3 => [user_ids,rest,team_ids] this count must be power of tow
     * ]
     * losers_tabel =>[
     *    round_1 => [user_ids,rest,team_ids] this count must be power of tow
     *      round_2 => [user_ids,rest,team_ids] this count must be power of tow
 *           round_3 => [user_ids,rest,team_ids] this count must be power of tow
     * ]
     * .....
     * type_of_match :single, duble , team
     *
     * ]
     */
    public function create_elimination_table($data, $type_of_match = "single")
    {
        $winner_round_count = count($data["winners_tabel"]);

        $connectorStyles = [
            1 => ['odd' => ['top' => 25, 'height' => 40], 'even' => ['top' => 9, 'height' => 17], 'right' => 244],
            2 => ['odd' => ['top' => 25, 'height' => 46], 'even' => ['top' => -22, 'height' => 48], 'right' => 244],
            3 => ['odd' => ['top' => 25, 'height' => 112], 'even' => ['top' => -92, 'height' => 116], 'right' => 244],
            4 => ['odd' => ['top' => 24, 'height' => 252], 'even' => ['top' => -235, 'height' => 259], 'right' => 244],
            5 => ['odd' => ['top' => 24, 'height' => 520], 'even' => ['top' => -526, 'height' => 553], 'right' => 244],
            6 => ['odd' => ['top' => 25, 'height' => 1095], 'even' => ['top' => -1069, 'height' => 1095], 'right' => 244],
            7 => ['odd' => ['top' => 25, 'height' => 2212], 'even' => ['top' => -2190, 'height' => 2214], 'right' => 244],
            8 => ['odd' => ['top' => 25, 'height' => 4400], 'even' => ['top' => -4442, 'height' => 4465], 'right' => 244],
            9 => ['odd' => ['top' => 0, 'height' => 0], 'even' => ['top' => 0, 'height' => 0], 'right' => 244],
        ];
        ?>
        <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/elimination_table.css">
        <?php

        if ($type_of_match == "duble") {
            echo "<h2> جدول برنده ها </h2>";
        }
        $height = (count($data['winners_tabel']['round_1']) * 70)  . 'px';
        echo '<div class="bracket" style=" overflow-y:hidden; height: ' . $height . ';">';
        $indexwinners = 1;
        foreach ($data["winners_tabel"] as $round) {
            $is_last = ($winner_round_count == $indexwinners);
            $last_lable = $is_last ? " last " : " ";
            $last_match_lable = $is_last ? " lastmatch " : " ";

            ?>
            <div class="round round-<?= $indexwinners ?> <?= $last_lable ?>">
                <?php
                $playerscount = count($round);
                $i = 1;
                foreach ($round as $player_name) {
                    $pos = ($i % 2 == 0) ? 'even' : 'odd';
                    $top = $connectorStyles[$indexwinners][$pos]['top'];
                    $height = $connectorStyles[$indexwinners][$pos]['height'];
                    $right = $connectorStyles[$indexwinners]['right'];
                    $set_hide_style = "" ;
                    if($player_name == "استراحت" OR $player_name == "rest") {
                        $set_hide_style = "border:transparent ; background:transparent ; color: transparent" ;
                    }
                    ?>
                    <div class="match-group" style="position: relative;">
                        <?php $status = $data['winners_final']['round_' . $indexwinners][$player_name]['status'] ?? ''; ?>
                        <div class="match <?= $last_match_lable ?>" style=""><?= $player_name ?>
                            <?php  if ($last_match_lable == " "){ ?>  <div class="position-absolute
                        " style="left:-35px;z-index: 20;
                            <?php
                            if ($status == 'winner'){
                                echo 'background-color: #28A745;';
                                echo 'border: 1px solid #28A745;';
                            } elseif ($status == 'loser') {
                                echo 'background-color: #E84141;';
                                echo 'border: 1px solid #E84141;';
                            } else {
                                echo 'background-color: #FFA940;';
                                echo 'border: 1px solid #FFA940;';
                            }
                            ?>

                                    color: white; /* White text for contrast */
                                    border-radius: 50%; /* Makes it a perfect circle */
                                    width: 24px; /* Adjust size as needed */
                                    height: 24px; /* Adjust size as needed */
                                    display: flex; /* For centering the number */
                                    justify-content: center; /* Center horizontally */
                                    align-items: center; /* Center vertically */
                                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Modern, clean font */
                                    font-size: 14px;
                                    font-weight: bold;
                                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); /* Subtle shadow for depth */

                                    "><?php echo $data['winners_final']['round_' . $indexwinners][$player_name]['wins'] ?? 0 ?></div> <?php } ?>
                        </div>

                        <?php if ($top != 0 && $height != 0 && !$is_last) { ?>
                            <div class="connector-vertical"
                                 style="top: <?= $top ?>px; height: <?= $height ?>px; right: <?= $right ?>px;"></div>
                        <?php } ?>

                    </div>

                    <?php
                    $i++;
                }
                ?>


            </div>
            <?php

            $indexwinners++;
        }
        echo '</div>';
        if ($type_of_match == "duble") {
            echo "<h2> جدول بازنده ها </h2>";
            foreach ($data["losers_tabel"] as $round) {

            }
        }

    }


    public function create_elimination_loser_table($data, $type_of_match = "single")
    {


        $winner_round_count = count($data["losers_tabel"]);

        $connectorStyles = [
            1 => ['odd' => ['top' => 25, 'height' => 40], 'even' => ['top' => 9, 'height' => 17], 'right' => 244],
            2 => ['odd' => ['top' => 25, 'height' => 46], 'even' => ['top' => -22, 'height' => 48], 'right' => 244],
            3 => ['odd' => ['top' => 25, 'height' => 112], 'even' => ['top' => -92, 'height' => 116], 'right' => 244],
            4 => ['odd' => ['top' => 24, 'height' => 252], 'even' => ['top' => -235, 'height' => 259], 'right' => 244],
            5 => ['odd' => ['top' => 24, 'height' => 520], 'even' => ['top' => -526, 'height' => 553], 'right' => 244],
            6 => ['odd' => ['top' => 25, 'height' => 1095], 'even' => ['top' => -1069, 'height' => 1095], 'right' => 244],
            7 => ['odd' => ['top' => 25, 'height' => 2212], 'even' => ['top' => -2190, 'height' => 2214], 'right' => 244],
            8 => ['odd' => ['top' => 25, 'height' => 4400], 'even' => ['top' => -4442, 'height' => 4465], 'right' => 244],
            9 => ['odd' => ['top' => 0, 'height' => 0], 'even' => ['top' => 0, 'height' => 0], 'right' => 244],
        ];
        ?>
        <link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>dist/css/elimination_table.css">
        <?php
//        echo '<div class="bracket" style="margin-top: ' . $margin_top . '">';
        echo '<div class="bracket">';
        $indexwinners = 1;
        foreach ($data["losers_tabel"] as $round) {
            $is_last = ($winner_round_count == $indexwinners);
            $last_lable = $is_last ? " last " : " ";
            $last_match_lable = $is_last ? " lastmatch " : " ";

            ?>
            <div class="round round-<?= $indexwinners ?> <?= $last_lable ?>">
                <?php
                $playerscount = count($round);
                $i = 1;
                foreach ($round as $player_name) {

                    $pos = ($i % 2 == 0) ? 'even' : 'odd';
                    $top = $connectorStyles[$indexwinners][$pos]['top'];
                    $height = $connectorStyles[$indexwinners][$pos]['height'];
                    $right = $connectorStyles[$indexwinners]['right'];
                    $set_hide_style = "" ;
                    if($player_name == "استراحت" OR $player_name == "rest") {
                        $set_hide_style = "border:transparent ; background:transparent ; color: transparent" ;
                    }
                    ?>
                    <div class="match-group" style="position: relative;">
                        <?php $status = $data['losers_final']['round_' . $indexwinners][$player_name]['status'] ?? ''; ?>
                        <div class="match <?= $last_match_lable ?>" style=""><?= $player_name ?> <?php  if ($last_match_lable == " "){ ?>  <div class="position-absolute
                        " style="left:-35px;z-index: 20;
                            <?php
                            if ($status == 'winner'){
                                echo 'background-color: #28A745;';
                                echo 'border: 1px solid #28A745;';
                            } elseif ($status == 'loser') {
                                echo 'background-color: #E84141;';
                                echo 'border: 1px solid #E84141;';
                            } else {
                                echo 'background-color: #FFA940;';
                                echo 'border: 1px solid #FFA940;';
                            }
                            ?>

                                    color: white; /* White text for contrast */
                                    border-radius: 50%; /* Makes it a perfect circle */
                                    width: 24px; /* Adjust size as needed */
                                    height: 24px; /* Adjust size as needed */
                                    display: flex; /* For centering the number */
                                    justify-content: center; /* Center horizontally */
                                    align-items: center; /* Center vertically */
                                    font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; /* Modern, clean font */
                                    font-size: 14px;
                                    font-weight: bold;
                                    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2); /* Subtle shadow for depth */

                                    "><?php echo $data['losers_final']['round_' . $indexwinners][$player_name]['wins'] ?? 0 ?></div> <?php } ?> </div>
                        <?php if ($top != 0 && $height != 0 && !$is_last) { ?>
                            <div class="connector-vertical"
                                 style="top: <?= $top ?>px; height: <?= $height ?>px; right: <?= $right ?>px;"></div>
                        <?php } ?>

                    </div>

                    <?php
                    $i++;
                }
                ?>


            </div>
            <?php

            $indexwinners++;
        }
        echo '</div>';

    }


    /**
     * دریافت نوع مسابقه (single, double, team, group)
     * @param int $matchId
     * @return string|null
     */
    private function get_match_type(int $matchId): ?string {
        $type = get_post_meta($matchId, 'knockout_table_type', true);
        if (in_array($type, ['Knockout', 'doubleElimination', 'teamEvent', 'roundRobin','doubleEliminationGroup'])) {
            return $type;
        }
        return null;
    }

    private function validation_save_creation_form(){
        
        // دریافت داده‌ها با نام‌های دقیق فرم
        $matchId = isset($this->inputs['match_id']) ? intval($this->inputs['match_id']) : 0;
        $teamNames = isset($this->inputs['name']) ? $this->inputs['name'] : [];
        $teams = isset($this->inputs['teams']) ? $this->inputs['teams'] : [];
        $error = [] ;

        if ($this->model_match->is_match_after_table_created($matchId)) {

            $this->notice->set_notice('afther_start', 'بعد از ساخته شدن جدول حذفی امکان ویرایش تیم وجود ندارد', 'error');

            return;
        }
        if (!$matchId) {
            $this->notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');
            $error[] = "1" ;
        }

        // اعتبارسنجی اولیه
        if (empty($teamNames) || empty($teams)) {
            $this->notice->set_notice('empty_data', 'اطلاعات تیم‌ها ناقص است.', 'error');
            $error[] = "1" ;
        }

        // بررسی اینکه تعداد نام‌ها و تیم‌ها برابر است
        if (count($teamNames) !== count($teams)) {
            $this->notice->set_notice('count_mismatch', 'تعداد نام تیم‌ها و تیم‌ها برابر نیست.', 'error');
            $error[] = "1" ;
        }

        // اعتبارسنجی اینکه هر تیم دو بازیکن دارد و نام تیم خالی نیست
        foreach ($teamNames as $teamIndex => $teamName) {
            if (trim($teamName) === '') {
                $this->notice->set_notice('empty_team_name_'.$teamIndex, "نام تیم شماره {$teamIndex} نمی‌تواند خالی باشد.", 'error');
                $error[] = "1" ;
            }
            if (!isset($teams[$teamIndex]) || count($teams[$teamIndex]) !== 2) {
                $this->notice->set_notice('invalid_team_players'.$teamIndex, "تیم شماره {$teamIndex} باید دو بازیکن داشته باشد.", 'error');
                $error[] = "1" ;
            }
            if (empty($teams[$teamIndex][0]) || empty($teams[$teamIndex][1])) {
                $this->notice->set_notice('empty_team_players'.$teamIndex, "هر دو بازیکن تیم شماره {$teamIndex} باید انتخاب شوند.", 'error');
                $error[] = "1" ;
            }
        }

        // اعتبارسنجی اینکه هیچ بازیکنی در دو تیم نباشد
        $allPlayers = [];
        foreach ($teams as $teamIndex => $players) {
            foreach ($players as $playerId) {
                if (in_array($playerId, $allPlayers)) {
                    $this->notice->set_notice('duplicate_player'.$teamIndex, 'هر بازیکن فقط می‌تواند در یک تیم حضور داشته باشد.', 'error');
                    $error[] = "1" ;
                }
                $allPlayers[] = $playerId;
            }
        }

        if(count($error) >= 1) {
            return false ;
        }

        return true ;
    }

    /**
     * ذخیره تیم‌ها از فرم ایجاد تیم با نام‌گذاری دقیق مطابق ویو ارسالی
     * @return array|false
     *      در صورت موفقیت آرایه‌ای شامل داده‌های ذخیره شده برای نمایش مجدد،
     *      در صورت خطا false برمی‌گرداند
     */
    public function save_creation_form() {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return false;
        }
        if (!isset($this->inputs["save_team"])){
            return false ;
        }

        if(!$this->validation_save_creation_form()){
            return false ;
        }
        // دریافت داده‌ها با نام‌های دقیق فرم
        $matchId = isset($this->inputs['match_id']) ? intval($this->inputs['match_id']) : 0;
        $teamNames = isset($this->inputs['name']) ? $this->inputs['name'] : [];
        $teams = isset($this->inputs['teams']) ? $this->inputs['teams'] : [];

        // حذف تیم‌های قبلی این مسابقه (در صورت نیاز)
        $existingTeams = get_posts([
            'post_type' => 'mo_team',
            'numberposts' => -1,
            'meta_query' => [
                [
                    'key' => 'match_id',
                    'value' => $matchId,
                    'compare' => '=',
                ],
            ],
        ]);
        foreach ($existingTeams as $teamPost) {
            wp_delete_post($teamPost->ID, true);
        }

        // ذخیره تیم‌ها
        $savedTeams = [];
        foreach ($teams as $teamIndex => $players) {
            $teamName = sanitize_text_field($teamNames[$teamIndex]);
            $member1 = intval($players[0]);
            $member2 = intval($players[1]);

            $postArr = [
                'post_title' => $teamName,
                'post_type' => 'mo_team',
                'post_status' => 'publish',
                'post_author' => $this->user->user_id(),
            ];

            $teamPostId = wp_insert_post($postArr);

            if (is_wp_error($teamPostId) || !$teamPostId) {
                $this->notice->set_notice('save_team_error', "خطا در ذخیره تیم شماره {$teamIndex}.", 'error');
                return false;
            }

            // ذخیره متاها
            update_post_meta($teamPostId, 'match_id', $matchId);
            update_post_meta($teamPostId, 'member_id_1', $member1);
            update_post_meta($teamPostId, 'member_id_2', $member2);
            update_post_meta($teamPostId, 'team_name', $teamName);

            $savedTeams[$teamIndex] = [
                'post_id' => $teamPostId,
                'name' => $teamName,
                'member_id_1' => $member1,
                'member_id_2' => $member2,
            ];
        }

        $this->notice->set_notice('teams_saved', 'تیم‌ها با موفقیت ذخیره شدند.', 'success');

        // بازگرداندن داده‌ها برای نمایش مجدد در فرم
        return [
            'match_id' => $matchId,
            'teams' => $savedTeams,
        ];
    }


    /**
     * دریافت تیم‌های ذخیره شده برای یک مسابقه با فرمت مشابه save_creation_form
     * @param int $matchId
     * @return array
     *      آرایه شامل match_id و teams به فرمت مشابه save_creation_form
     */
    public function get_saved_teams(int $matchId): array {
        $savedTeams = [];

        $existingTeams = get_posts([
            'post_type' => 'mo_team',
            'numberposts' => -1,
            'meta_query' => [
                [
                    'key' => 'match_id',
                    'value' => $matchId,
                    'compare' => '=',
                ],
            ],
        ]);

        foreach ($existingTeams as $index => $teamPost) {
            $teamIndex = $index + 1; // شماره تیم از 1 شروع شود

            $teamName = get_post_meta($teamPost->ID, 'team_name', true);
            $member1 = get_post_meta($teamPost->ID, 'member_id_1', true);
            $member2 = get_post_meta($teamPost->ID, 'member_id_2', true);

            $savedTeams[$teamIndex] = [
                'post_id' => $teamPost->ID,
                'name' => $teamName,
                'member_id_1' => intval($member1),
                'member_id_2' => intval($member2),
            ];
        }

       /* return [
            'match_id' => $matchId,
            'teams' => $savedTeams,
        ];*/

        return $savedTeams ;
    }


    /**
     * نمایش فرم ساخت تیم‌ها برای مسابقات تیمی
     * @param int $matchId
     * @return void
     */
    public function show_team_creation_form(int $matchId,$display=true) {
       
        $players = $this->orgDisplayPlayer->getRegisteredPlayers($matchId,false,true);

        $playerCount = count($players);

        if ($playerCount % 2 !== 0) {
            $this->notice->set_notice('team_player_count_error', 'چون بازی تیمی است تعداد بازیکنان ثبت نام شده باید زوج باشد برگردید و تعداد بازیکنان تایید شده را تنظیم کنید.', 'error');
            return;
        }
        $savedTeams = $this->get_saved_teams($matchId) ;
        $result = $this->save_creation_form($matchId) ;
        if(isset($result["teams"])) {
            $savedTeams = $result["teams"] ;
        }

        $teamCount = $playerCount / 2;
        if(  $display == true  ) {
            $this->render_view('team_creation_form', [
                'players' => $players,
                'team_count' => $teamCount,
                'match_id' => $matchId,
                'display_notice' => $this->notice->show_notices_bootrtrap($this->notice),
                'savedTeams' => $savedTeams,
            ]);
        }


        return [
            'players' => $players,
            'team_count' => $teamCount,
            'match_id' => $matchId,
            'display_notice' => $this->notice->show_notices_bootrtrap($this->notice),
            'savedTeams' => $savedTeams,
        ];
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

    public function get_loser_players_count($match_id){
        $losers_ids = $this->getAllLosersIds($match_id);
        return count($losers_ids) ;
    }
    /**
     * ولیدیشن ساده برای losers positions (بدون consecutive check – تضمینی)
     * - چک: تعداد position == round_size، rest_count == byes_needed، no duplicate ID، همه پر.
     */
    private function validateLosersRound1PositionsSimple(array $round1Positions, array $losers_values): array
    {
        $errors = [];
        $losers_count = count($losers_values);
        $nearest_power = $this->getNearestPowerOfTwo($losers_count);
        $available_rest = $nearest_power - $losers_count;

        // 1. بررسی تعداد positionها == nearest_power
        if (count($round1Positions) != $nearest_power) {
            $errors[] = "تعداد positionها نادرست است (" . count($round1Positions) . " به جای {$nearest_power}).";
        }

        // 2. بررسی پر بودن و شمارش rest
        $rest_count = 0;
        ksort($round1Positions);  // مرتب بر اساس position
        foreach ($round1Positions as $pos => $val) {
            if ($val === 'rest') {
                $rest_count++;
            }
            if ($val === '' || $val === null) {
                $errors[] = "جایگاه {$pos} خالی است.";
            }
        }

        if ($available_rest != $rest_count) {
            $errors[] = "تعداد rest نادرست است ({$rest_count} به جای {$available_rest}).";
        }

        // 3. no duplicate ID (rest استثنا)
        $filtered_ids = array_filter($round1Positions, function($val) {
            return $val !== 'rest';
        });
        if (count($filtered_ids) !== count(array_unique($filtered_ids))) {
            $errors[] = "ID بازنده تکراری وجود دارد.";
        }

        // 4. تعداد IDها == losers_count
        if (count($filtered_ids) != $losers_count) {
            $errors[] = "تعداد ID بازنده‌ها نادرست است (" . count($filtered_ids) . " به جای {$losers_count}).";
        }

        return [empty($errors), $errors];  // [true, []] موفق، [false, errors] fail
    }
    /**
     * تابع کمکی: nearest power of 2 (مثل JS، با powers array)
     */
    private function getNearestPowerOfTwo(int $num): int
    {
        $powers = [2, 4, 8, 16, 32, 64, 128, 256];  // مثل JS
        foreach ($powers as $p) {
            if ($p >= $num) {
                return $p;
            }
        }
        return 256;  // حداکثر
    }
    /**
     * تولید position آرایه برای round1 losers bracket با روش alternate (player-rest تضمینی)
     * - losers رو shuffle اولیه می‌کنه (رندوم).
     * - بعد alternate: player, rest, player, rest... تا rest تموم بشه.
     * - بقیه positionها با باقی players پر می‌شه (no consecutive rest تضمینی).
     * - ولیدیشن: پر بودن، تعداد rest، no duplicate ID (consecutive لازم نیست).
     *
     * @param int $match_id شناسه مسابقه
     * @return array position آرایه ([position => ID یا 'rest']) یا [] اگر fail
     */
    public function generateLosersRound1Positions(int $match_id): array
    {
        // گام 1: گرفتن ID بازنده‌ها از pool
        $losers_ids = $this->getAllLosersIds($match_id);
        if (empty($losers_ids)) {
            $this->notice->set_notice('empty_losers', 'هیچ بازنده‌ای در pool یافت نشد.', 'warning');
            return [];
        }

        $losers_count = count($losers_ids);
        $losers_values = array_values($losers_ids);  // [154, 200, 300, ...] – فقط IDها

        // گام 2: محاسبه round_size و byes_needed (کپی از JS، با powers array)
        $round_size = $this->getNearestPowerOfTwo($losers_count);
        $byes_needed = $round_size - $losers_count;

        $this->notice->set_notice('power_calc', "تعداد losers: {$losers_count}، positionها: {$round_size} (با {$byes_needed} rest).", 'info');

        // گام 3: shuffle اولیه losers_values (رندوم بودن)
        shuffle($losers_values);  // مثلاً [200, 154, 300, ...]

        // گام 4: ساخت آرایه rest
        $rests = array_fill(0, $byes_needed, 'rest');  // ['rest', 'rest', ...]

        // گام 5: روش alternate تضمینی (player-rest بدون consecutive)
        $shuffled_positions = [];  // آرایه جدید (index عددی)
        $rest_index = 0;  // index rest
        $player_index = 0;  // index player از shuffled losers

        // حلقه alternate: player, rest, player, rest... تا rest تموم بشه
        while ($rest_index < $byes_needed && $player_index < $losers_count) {
            // یک player
            $shuffled_positions[] = $losers_values[$player_index];
            $player_index++;

            // یک rest (اگر مونده)
            if ($rest_index < $byes_needed) {
                $shuffled_positions[] = $rests[$rest_index];
                $rest_index++;
            }
        }

        // گام 6: بقیه positionها رو با باقی players پر کن (تا round_size برسه)
        while (count($shuffled_positions) < $round_size && $player_index < $losers_count) {
            $shuffled_positions[] = $losers_values[$player_index];
            $player_index++;
        }

        // گام 7: اگر هنوز position کمه (نادر، چون محاسبه دقیق)، با rest پر کن
        while (count($shuffled_positions) < $round_size) {
            $shuffled_positions[] = 'rest';
        }

        // گام 8: اختصاص به position 1 تا round_size (کلید عددی)
        $positions = [];
        for ($pos = 1; $pos <= $round_size; $pos++) {
            $positions[$pos] = $shuffled_positions[$pos - 1];  // index 0 به pos 1
        }

        // گام 9: ولیدیشن ساده (پر بودن، تعداد rest، no duplicate – consecutive تضمینی)
        $validation_result = $this->validateLosersRound1PositionsSimple($positions, $losers_values);

        if (!$validation_result[0]) {
            $errors = $validation_result[1];
            foreach ($errors as $error) {
                $this->notice->set_notice('validation_error', $error, 'error');
            }
            return [];
        }

        $this->notice->set_notice('positions_generated', "positionهای round1 losers با روش alternate (player-rest) آماده شد. بدون consecutive rest.", 'success');
        return $positions;  // مثلاً [1 => 200, 2 => 'rest', 3 => 154, 4 => 'rest', 5 => 300]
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
    public function handel_create_table_koncout($matchId,$table_type="winner")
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
                $saved = $this->saveRound1($matchId, $round1Teams, 1, $this->get_match_type($matchId), $table_type);

                if ($saved) {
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

    private function handel_go_to_create_table($matchId,$team_cound,$teams){

        $matchId = isset($this->inputs['match_id']) ? intval($this->inputs['match_id']) : 0;
        $round1Teams = $this->inputs['round1_teams'] ?? [];


        if(isset($this->inputs["save_round1"])){

            if( $this->validate_round1_teams($this->inputs["round1_teams"],$teams)[0]  ){
              wp_die("test stop ");
                $saved = $this->saveRound1($matchId, $round1Teams, 1, $this->get_match_type($matchId));

                if ($saved) {
                    $this->completeEliminationTable($matchId,1);
                    // در صورت نیاز می‌توانید وضعیت مسابقه را تغییر دهید یا ریدایرکت کنید
                     $this->update_match_status_to_create_table($matchId);

                     $this->notice->set_notice("acceptsaved" , "اطلاعات با موفقیت ذخیره شد" , "success") ;
                     return ;
                }
            }

        }
        $round1_teams="" ;
        if(isset($this->inputs["round1_teams"])){
            $round1_teams = $this->inputs["round1_teams"] ;
        }
        $this->render_view("org_create_round_1",array(
                "match_id" => $matchId ,
                "team_count" => $team_cound,
                "teams" => $teams,
                "round1_teams" =>  $round1_teams ,
                "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
        ));
        //$this->update_match_status_to_create_table($matchId) ;
    }
        //check if team create compeleted


    public function index_create_table(){

        $matchId = $this->inputs["match_id"] ;
        $table_type = "winner" ;
        if($this->model_match->is_match_after_compelet_winner_table($matchId)){

            //loser table
            $table_type = "loser" ;
        }

        if($this->model_match->validation_start_match($this->notice,$this->user) AND $matchId){


            $match_type = $this->get_match_type($matchId) ;

            if($match_type == "teamEvent") {

                $result_creation_form =  $this->show_team_creation_form($matchId,false);
                if(  $result_creation_form["team_count"] == count($result_creation_form["savedTeams"])  ) {

                    $this->handel_go_to_create_table($matchId,$result_creation_form["team_count"],$result_creation_form["savedTeams"]) ; //render view ...
                } else {
                    $this->notice->set_notice("teamcountandsavedteam","تعداد تیم های ذخیره شده با تیم هایی که میباید تشکیل شود برابر نیست","error") ;
                }
            }

            if($match_type == "Knockout" OR $match_type == "doubleElimination" OR $match_type == "doubleEliminationGroup") {

                $this->handel_create_table_koncout($matchId,$table_type);

            }
            //display create team form if need
            //display create round 1 this is most saved in table
            //create elimination table

        }
    }




    public function index() {

        $matchId = $this->inputs["match_id"] ;
        $match_type = $this->get_match_type($matchId) ;
        $match_status = get_post_meta($matchId,"mo_match_status",true) ;

        if (  isset($this->inputs["start_match"]) OR $this->model_match->is_match_after_compelet_winner_table($matchId)  ) {

            $matchId = 0;
            if (isset($this->inputs['match_id'])) {
                $matchId = intval($this->inputs['match_id']);

            }
            //$this->completeEliminationTable($matchId) ; //just for test
            if (!$matchId) {
                $this->notice->set_notice('no_match_id', 'شناسه مسابقه معتبر نیست.', 'error');

            }



            if(!$this->model_match->is_match_after_create_table($matchId)) {

                $this->index_create_table();

            }




            if($this->model_match->validation_start_match($this->notice,$this->user) AND $matchId
            AND !$this->model_match->is_match_after_table_created($matchId)
            AND !$this->model_match->is_match_after_compelet_winner_table($matchId)
            ){



                $this->update_match_status_to_start_match($matchId) ;


                if($match_type == "teamEvent") {

                   $result_creation_form =  $this->show_team_creation_form($matchId);

                }
                //display create team form if need
                //display create round 1 this is most saved in table
                //create elimination table

            }


        }


        $this->render_view("org_elimination_table", array(
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ? $this->user->get_avatar_url() : Helper::getAvatar('default_avatar_attachment_id'),

            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "match_id" => $matchId,


        ));
    }


    //this is check if user role sets manager or personel or not




}