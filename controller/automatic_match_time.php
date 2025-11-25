<?php
//
//namespace App\controller;
//
//use App\model\mo_automatic_match_time;
//use App\model\mo_game;
//use App\model\mo_match;
//use App\model\round1MatchesModel;
//use App\model\user;
//use AsInc\form_validate;
//use AsInc\Helper;
//
//class automatic_match_time extends dashboard
//{
//
//    public $title = "ثبت اتوماتیک زمان مسابقات";
//    public $matchTimeModel;
//    public $user;
//    protected $formData = [];
//
//    public function __construct()
//    {
//        Parent::__construct();
//        $this->user           = user::get_instance();
//        $this->matchTimeModel = new mo_automatic_match_time();
//
//    }
//    public function index()
//    {
//        $matchId = $this->inputs["match_id"] ?? null ;
//        if (is_null($matchId))
//        {
//            //چک شود حنما ایدی مسابقه گرفته شود
//            return ;
//        }
//        $match_type = null;
//
//        $tableType = [];
//        $metas = [];
//        $type = 'winner';
//
//        $match = $this->getMatche($matchId);
//
//
//        $typeSchedule = null;
//        if(isset($this->inputs["insertmatchtype"]))
//        {
//            $inputs = $this->handleFormSubmissionForMatchType();
//            $typeSchedule = $inputs['competition_type'];
//        }
//        if (is_null($typeSchedule))
//        {
//           $typeSchedule = 'game_schedules';
//           if ($match['mo_match_status'] == 'create_loser_table')
//           {
//               $typeSchedule = 'loser_schedules';
//               $isFinal = $this->isFinalGame($matchId);
//               if ($isFinal) $typeSchedule = 'final_schedules';
//           }
//       }
//        $metas = $this->getGameScheduleMetaByMatchId($matchId,$typeSchedule);
//        if ($match['knockout_table_type'] == 'doubleElimination')
//        {
//            if ($typeSchedule == 'final_schedules')
//            {
//                $tableType[] = [
//                    'status' => 'loser_schedules',
//                    'value'  => 'بازنده ها'
//                ];
//                $tableType[] = [
//                    'status' => 'final_schedules',
//                    'value'  => 'فینال',
//                    'ok'     => true
//                ];
//                $tableType[] = [
//                    'status' => 'game_schedules',
//                    'value'  => 'برنده ها'
//                ];
//            }
//            else if ($typeSchedule == 'loser_schedules')
//            {
//                $tableType[] = [
//                    'status' => 'loser_schedules',
//                    'value'  => 'بازنده ها',
//                    'ok'     => true
//                ];
//                $tableType[] = [
//                    'status' => 'game_schedules',
//                    'value'  => 'برنده ها'
//                ];
//
//            }
//            else if ($typeSchedule == 'game_schedules')
//            {
//                $tableType[] = [
//                    'status' => 'winner',
//                    'value'  => 'برنده ها',
//                    'ok'     => true
//                ];
//
//            }
//        }
//
//        if(isset($this->inputs["insertmatch"]))
//        {
//            $inputs = $this->handleFormSubmission();
//            $inputs['match_id'] = $matchId;
//            $this->createPostWithMeta(' زمان بندی بازی های مسابقه'.$match['ID'],$typeSchedule,$inputs);
//            // ثبت زمان بندی بازی ها
//            $type = 'winner';
//            if ($match['mo_match_status'] == 'create_loser_table') $type = 'loser';
//            if ($typeSchedule == 'final_schedules' ) $type = 'final';
//
//            $inputs['competition_id'] = $matchId;
//            $this->saveGameSchedules($inputs,$type);
//        }
//
//        $metas = $this->getGameScheduleMetaByMatchId($matchId,$typeSchedule);
//            $model = new mo_automatic_match_time();
//            $games = $model->getAll($matchId);
//            $games = $this->separateGamesByTableType($games,'game_type');
//            $gameWinner = $games['winner'];
//            $gamesLoser = $games['loser'];
//            $gamesFinal = $games['final'] ?? [];
//            $model = new round1MatchesModel();
//            $items = $model->getAll(['match_id' => $matchId]);
//            if (!empty($items))
//            {
//                $itemsFinal = [];
//                $match_type = $items[0]->match_type;
//                $items = $this->separateGamesByTableType($items);
//                $itemsWinner = $items['winner'] ?? [];
//                $itemsLoser = $items['loser'] ?? [];
//                if ($typeSchedule == 'final_schedules')
//                {
//                    $itemsFinal = $this->getGamesByMatches($matchId);
//                }
//            }
//            if (!empty($games))
//            {
//                $gameWinner = $this->assignPlayersToGames($itemsWinner,$gameWinner);
//                if (!empty($itemsLoser)) $gamesLoser = $this->assignPlayersToGames($itemsLoser,$gamesLoser);
//                if (!empty($itemsFinal)) $gamesFinal= $this->assignPlayersToGames($itemsFinal,$gamesFinal);
//            }
//
//        $games = array_merge($gameWinner,$gamesLoser,$gamesFinal);
//
//         $this->render_view('automatic_match_time',[
//                'tableType'      => $tableType,
//                'formData'       => $metas,
//                'match_type'     => $match_type,
//                'match_id'       => $matchId,
//                'games'          => $games,
//                "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
//                "title"          => $this->title,
//            ]);
//    }
//
//    public function isFinalGame($matchID)
//    {
//        $postIds = $this->getPostIdsByMatchId($matchID);
//        if (empty($postIds)) {
//            return false;
//        }
//
//        $gameIds = $this->getGamePostIds($postIds);
//        if (empty($gameIds)) {
//            return false;
//        }
//
//        $finalGameId = $this->getFinalGameId($postIds);
//        if (!$finalGameId) {
//            return false;
//        }
//        return true;
//    }
//
//    private function getGamesByMatches($matchID)
//    {
//        $postIds = $this->getPostIdsByMatchId($matchID);
//        if (empty($postIds)) {
//            return null;
//        }
//
//        $gameIds = $this->getGamePostIds($postIds);
//        if (empty($gameIds)) {
//            return null;
//        }
//
//        $finalGameId = $this->getFinalGameId($postIds);
//        if (!$finalGameId) {
//            return null;
//        }
//
//        $metaData = $this->getPostMetaAsArray($finalGameId);
//        return $metaData;
//
//        return [
//            'round_number'      => $metaData['round_number'] ?? null,
//            'player_1_position' => $metaData['position_1'] ?? null,
//            'player_2_position' => $metaData['position_2'] ?? null,
//            'game_type'         => 'final',
//        ];
//    }
//
//    private function getPostIdsByMatchId($matchID)
//    {
//        global $wpdb;
//
//        return $wpdb->get_col(
//            $wpdb->prepare(
//                "SELECT post_id
//             FROM {$wpdb->postmeta}
//             WHERE meta_key = %s AND meta_value = %d",
//                'match_id',
//                $matchID
//            )
//        );
//    }
//
//    private function getGamePostIds(array $postIds)
//    {
//        global $wpdb;
//
//        $placeholders = implode(',', array_fill(0, count($postIds), '%d'));
//        $params = [...$postIds, 'mo_game'];
//
//        $sql = $wpdb->prepare(
//            "SELECT ID
//         FROM {$wpdb->posts}
//         WHERE ID IN ($placeholders)
//           AND post_type = %s",
//            $params
//        );
//
//        return $wpdb->get_col($sql);
//    }
//
//    private function getFinalGameId(array $postIds)
//    {
//        global $wpdb;
//
//        $placeholders = implode(',', array_fill(0, count($postIds), '%d'));
//        $params = [...$postIds, 'table_type', 'final'];
//
//        $sql = $wpdb->prepare(
//            "SELECT post_id
//         FROM {$wpdb->postmeta}
//         WHERE post_id IN ($placeholders)
//           AND meta_key = %s
//           AND meta_value = %s",
//            $params
//        );
//
//        return $wpdb->get_var($sql);
//    }
//
//    private function getPostMetaAsArray($postId)
//    {
//        global $wpdb;
//
//        $rows = $wpdb->get_results(
//            $wpdb->prepare(
//                "SELECT meta_key, meta_value
//             FROM {$wpdb->postmeta}
//             WHERE post_id = %d",
//                $postId
//            )
//        );
//
//
//        $gameData = [];
//        foreach ($rows as $meta) {
//            $gameData[$meta->meta_key] = $meta->meta_value;
//        }
//
//        $playerDetailsArray = [
//            [
//                'id' => null,
//                'match_id' => $gameData['match_id'],
//                'round_number' => $gameData['round_number'],
//                'position' => $gameData['position_1'],
//                'team_id' => null,
//                'player_id' => $gameData['player_1'],
//                'match_type' => 'doubleElimination',
//                'game_id' => null,
//                'created_at' => date('Y-m-d H:i:s'),
//                'updated_at' => date('Y-m-d H:i:s'),
//                'table_type' => $gameData['table_type'],
//            ],
//            [
//                'id' => null,
//                'match_id' => $gameData['match_id'],
//                'round_number' => $gameData['round_number'],
//                'position' => $gameData['position_2'],
//                'team_id' => null,
//                'player_id' => $gameData['player_2'],
//                'match_type' => 'doubleElimination',
//                'game_id' => null,
//                'created_at' => date('Y-m-d H:i:s'),
//                'updated_at' => date('Y-m-d H:i:s'),
//                'table_type' => $gameData['table_type'],
//            ],
//        ];
//
//        return $playerDetailsArray;
//    }
//
//    protected function separateGamesByTableType(array $originalArray,string $table_type = 'table_type') : array
//    {
//
//        $separated = [
//            'winner' => [],
//            'loser' => [],
//            'final' => []
//        ];
//
//        foreach($originalArray as $item){
//            if (is_object($item)) {
//                $item = json_decode(json_encode($item), true);
//            }
//            if($item[$table_type] === 'winner'){
//                $separated['winner'][] = $item;
//            } elseif($item[$table_type] === 'loser'){
//                $separated['loser'][] = $item;
//            }elseif($item[$table_type] === 'final'){
//                $separated['final'][] = $item;
//            }
//        }
//
//        return $separated;
//
//    }
//
//    public function assignPlayersToGames($items,$games)
//    {
//        $lookup    = [];
//
//        foreach ($items as &$item)
//        {
//            $array = json_decode(json_encode($item), true);
//            $obj = $this->getDisplayName($array);
//            $item['playerName'] = $obj['name'];
//            $item['playerID'] = $obj['id'];
//        }
//
//        return $this->addPlayersToMatches($items,$games);
//    }
//
//    function addPlayersToMatches(array $games, array $matches) {
//// ساخت آرایه کمکی برای دسترسی سریع به بازیکن‌ها
//        $playersMap = [];
//        foreach ($games as $game) {
//            $round = $game['round_number'];
//            $pos = $game['position'];
//            $playersMap[$round][$pos] = [
//                'id' => $game['playerID'], // از فیلد playerID موجود استفاده می‌کنیم
//                'name' => $game['playerName'] // از فیلد playerName موجود استفاده می‌کنیم
//            ];
//        }
//
//
//        // اضافه کردن player_1 و player_2 به matches
//        foreach ($matches as &$match) {
//            $round = $match['round_number'];
//            $p1Pos = $match['player_1_position'];
//            $p2Pos = $match['player_2_position'];
//
//            $match['player_1'] = isset($playersMap[$round][$p1Pos]) ? $playersMap[$round][$p1Pos] : ['id'=>0,'name'=>'نامشخص'];
//            $match['player_2'] = isset($playersMap[$round][$p2Pos]) ? $playersMap[$round][$p2Pos] : ['id'=>0,'name'=>'نامشخص'];
//        }
//
//        return $matches;
//}
//
//    public function getGameScheduleMetaByMatchId($match_id,$type)
//    {
//        global $wpdb;
//
//        // 1) گرفتن تمام post_id هایی که meta_key = match_id دارند
//        $post_ids = $wpdb->get_col(
//            $wpdb->prepare(
//                "SELECT post_id
//             FROM {$wpdb->postmeta}
//             WHERE meta_key = %s AND meta_value = %d",
//                'match_id',
//                $match_id
//            )
//        );
//
//        if (empty($post_ids)) {
//            return [];
//        }
//
//        // 2) گرفتن اولین پست با post_type = gameSchedule
//        $placeholders = implode(',', array_fill(0, count($post_ids), '%d'));
//
//        $query = $wpdb->prepare(
//            "
//        SELECT ID
//        FROM {$wpdb->posts}
//        WHERE ID IN ($placeholders)
//          AND post_type = %s
//        LIMIT 1
//        ",
//            [...$post_ids,$type]
//        );
//
//        $game_post_id = $wpdb->get_var($query);
//
//        if (!$game_post_id) {
//            return [];
//        }
//
//        // 3) گرفتن همه metaهای پست
//        $metas = $wpdb->get_results(
//            $wpdb->prepare(
//                "SELECT meta_key, meta_value
//             FROM {$wpdb->postmeta}
//             WHERE post_id = %d",
//                $game_post_id
//            ),
//            ARRAY_A
//        );
//
//        // 4) تبدیل به آرایه key => value
//        $meta_array = [];
//        foreach ($metas as $m) {
//            $meta_array[$m['meta_key']] = maybe_unserialize($m['meta_value']);
//        }
//
//
//        return $meta_array;
//    }
//
//    public function getUserMatches()
//    {
//        $userId = get_current_user_id();
//        if (!$userId) {
//            return  [];
//        }
//
//
//        // گرفتن کل تعداد مسابقات کاربر
//        $totalMatches = (int) wp_count_posts('mo_match')->publish;
//
//        // گرفتن مسابقات کاربر با WP_Query
//        $args = [
//            'post_type'      => 'mo_match',
//            'author'         => $userId,
//            'orderby'        => 'date',
//            'order'          => 'DESC',
//        ];
//
//        $query = new \WP_Query($args);
//        $matches = [];
//
//        if ($query->have_posts()) {
//            while ($query->have_posts()) {
//                $query->the_post();
//                $postId = get_the_ID();
//
//                $status = get_post_meta($postId, 'mo_match_status', true);
//               if($status == 'create_loser_table' || $status == 'table_created')
//               {
//                   $matches[] = [
//                       'title' => get_the_title(),
//                       'ID' => get_the_ID(),
//                       'competition_date' => get_post_meta($postId, 'competition_date', true),
//                       'competition_type' => get_post_meta($postId, 'competition_type', true),
//                       'mo_match_status' => $status,
//                       'organizer_display_match_player_registered_link' => Helper::route("org_dis_player")."&match_id=$postId",
//                       'organizer_display_games' => Helper::route("org_display_games")."&match_id=$postId",
//                   ];
//               }
//            }
//            wp_reset_postdata();
//        }
//
//        return $matches;
//    }
//
//    public function getMatche($match_id)
//    {
//        $userId = get_current_user_id();
//        if (!$userId) {
//            return [];
//        }
//
//        $post = get_post($match_id);
//
//        // چک اینکه پست وجود داشته باشد و متعلق به کاربر باشد
//        if (!$post || $post->post_type !== 'mo_match' || (int) $post->post_author !== $userId) {
//            return [];
//        }
//
//        $status = get_post_meta($match_id, 'mo_match_status', true);
//
//        // فقط در صورتی که وضعیت مجاز باشد
////        if ($status !== 'create_loser_table' && $status !== 'table_created') {
////            return [];
////        }
//
//        return [
//            'title'   => $post->post_title,
//            'ID'      => $match_id,
//            'knockout_table_type'  => get_post_meta($match_id, 'knockout_table_type', true),
//            'competition_type'  => get_post_meta($match_id, 'competition_type', true),
//            'mo_match_status'   => $status,
//        ];
//    }
//
//
//    public function paginate($totalItems, $perPage, $currentPage)
//    {
//        $totalPages = (int) ceil($totalItems / $perPage);
//        $currentPage = max(1, min($currentPage, $totalPages));
//
//        return [
//            'totalPages' => $totalPages,
//            'currentPage' => $currentPage,
//            'hasPrev' => $currentPage > 1,
//            'hasNext' => $currentPage < $totalPages,
//            'prevPage' => $currentPage > 1 ? $currentPage - 1 : null,
//            'nextPage' => $currentPage < $totalPages ? $currentPage + 1 : null,
//        ];
//    }
//
//    public function handleFormSubmission()
//    {
//        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//            return;
//        }
//
//        // دریافت داده‌ها و پاکسازی اولیه
//        $inputs = [
//            'competition_table_count' => isset($this->inputs['competition_table_count']) ? intval($this->inputs['competition_table_count']) : 1,
//            'competition_id'          => isset($this->inputs['competition_id']) ? intval($this->inputs['competition_id']) : 0,
//            'competition_duration'    => isset($this->inputs['competition_duration']) ? intval($this->inputs['competition_duration']) : 1,
//            'start_date'              => isset($this->inputs['start_date']) ? sanitize_text_field($this->inputs['start_date']) : '',
//            'end_date'                => isset($this->inputs['end_date']) ? sanitize_text_field($this->inputs['end_date']) : '',
//            'time'                    => isset($this->inputs['time']) && is_array($this->inputs['time']) ? $this->inputs['time'] : [],
//        ];
//
//        $this->formData = $inputs ;
//        // اعتبارسنجی داده‌ها
//        $validationResult = $this->validateCompetitionData($inputs);
//
//        if ($validationResult !== true) {
//
//            return;
//        }
//
//        return $inputs;
//
//
//    }
//
//    public function handleFormSubmissionForMatchType()
//    {
//        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
//            return;
//        }
//
//        // دریافت داده‌ها و پاکسازی اولیه
//        $inputs = [
//            'competition_type'          => isset($this->inputs['competition_type']) ? sanitize_text_field($this->inputs['competition_type']) : '',
//        ];
//
//        $this->formData = $inputs ;
//        // اعتبارسنجی داده‌ها
//        $validationResult = $this->validateCompetitionDataForMatchType($inputs);
//
//        if ($validationResult !== true) {
//
//            return;
//        }
//
//        return $inputs;
//
//    }
//
//     /**
//     * ایجاد یک پست جدید و ذخیره متاها
//     *
//     * @param string $post_title عنوان پست
//     * @param string $post_type نوع پست
//     * @param array  $meta      آرایه key => value برای ذخیره در wp_postmeta
//     * @return int|WP_Error     ID پست ساخته‌شده یا خطا
//     */
//    protected function createPostWithMeta($post_title, $post_type, $meta = [] )
//    {
//        // ایجاد پست
//        $existing = get_posts([
//            'title'       => $post_title,
//            'post_type'   => $post_type,
//        ]);
//
//        if (empty($existing)) {
//            $post_id = wp_insert_post([
//                'post_title'  => $post_title,
//                'post_type'   => $post_type,
//                'post_status' => 'publish',
//            ],true);
//        }else
//        {
//            $post_id = $existing[0]->ID;
//        }
//
//
//        if (is_wp_error($post_id)) {
//            return $post_id; // اگر خطا داشت
//        }
//
//        // ذخیره متاها
//        foreach ($meta as $key => $value) {
//           if ($key == 'competition_id') $key = 'match_id';
//            update_post_meta($post_id, $key, $value);
//        }
//
//        return $post_id;
//    }
//
//
//    protected function addMinutesToTimestamp($timestamp, $minutes) {
//        return $timestamp + ($minutes * 60);
//    }
//
//    protected function addDurationToTime($startTime,$game_number,$competition_duration)
//    {
//        $dateTime = \DateTime::createFromFormat('H:i:s', $startTime);
//        $intervalString = 'PT' . $game_number*$competition_duration . 'M';
//        $interval = new \DateInterval($intervalString);
//        $dateTime->add($interval);
//        $newTimeString = $dateTime->format('H:i:s');
//        return $newTimeString;
//    }
//
//    /**
//     * تولید بازه‌های زمانی با در نظر گرفتن مدت زمان مسابقه و استراحت
//     *
//     * @param string $startTime زمان شروع (H:i:s)
//     * @param string $endTime زمان پایان (H:i:s)
//     * @param int $competition_duration مدت زمان مسابقه به دقیقه
//     * @param int $break_duration مدت زمان استراحت به دقیقه
//     * @return array آرایه‌ای از بازه‌ها با کلیدهای 'start' و 'end'
//     */
//    function generateTimeSlots($startTime, $endTime, $competition_duration, $break_duration = 0) {
//        $start = \DateTime::createFromFormat('H:i:s', $startTime);
//        $end   = \DateTime::createFromFormat('H:i:s', $endTime);
//        $slots = [];
//
//        while ($start < $end) {
//            $slotStart = $start->format('H:i:s');
//            $start->modify("+{$competition_duration} minutes");
//            $slotEnd = ($start > $end) ? $end->format('H:i:s') : $start->format('H:i:s');
//
//            $slots[] = ['start' => $slotStart, 'end' => $slotEnd];
//
//            // اضافه کردن استراحت
//            if ($break_duration > 0) {
//                $start->modify("+{$break_duration} minutes");
//            }
//        }
//
//        return $slots;
//    }
//
//    protected function getGames($matchId, $table_type = 'winner')
//    {
//        global $wpdb;
////        $table_type = 'winner';
//        $table = $wpdb->prefix . 'round1_matches';
//
//        // ADDED: تابع کمکی برای محاسبه total rounds بر اساس bracket
//        $getTotalRoundsForBracket = function(int $matchId, string $bracketType) use ($wpdb, $table): int {
//            $firstRoundCount = $wpdb->get_var($wpdb->prepare(
//                "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
//                $matchId,
//                $bracketType
//            ));
//            if (!$firstRoundCount || $firstRoundCount < 1) {
//                return 0;
//            }
//
//            $count = (int) $firstRoundCount;
//            $rounds = 0;
//            while ($count > 1) { // FIXED: >1 برای جلوگیری از infinite loop
//                $rounds++;
//                $count = (int) ceil($count / 2);
//            }
//
//            // برای losers' bracket، معمولاً 1 راند بیشتر (طولانی‌تر)
//            if ($bracketType === 'loser') {
//                $rounds += 1;
//            }
//
//            return $rounds + 1;
//        };
//
//        $winnersTable = [];
//        $losersTable = [];
//
//        // FIXED: firstRoundCount با table_type (برای winners پیش‌فرض)
//        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
//            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
//            $matchId,
//            $table_type  // 'winner' یا 'loser'
//        ));
//
//        if (!$firstRoundCount) {
//            // اگر خالی، آرایه خالی برگردون (برای bracket مشخص‌شده)
//            return array(
//                "winners_tabel" => $winnersTable,
//                "losers_tabel" => $losersTable  // خالی اگر single یا losers ساخته نشده
//            ) ;
//        }
//
//        // ADDED: محاسبه totalRounds با تابع کمکی (دقیق‌تر از while قدیمی)
//        $totalRounds = $getTotalRoundsForBracket($matchId, $table_type);
//
//        // FIXED: roundCounts بر اساس totalRounds (بدون while loop قدیمی، منحصربه‌فرد)
//        $roundCounts = [];
//        $currentCount = (int) $firstRoundCount;
//        for ($r = 1; $r <= $totalRounds; $r++) {
//            $roundCounts[] = $currentCount;
//            $currentCount = (int) ceil($currentCount / 2);
//            if ($currentCount <= 1) {
//                $roundCounts[] = 1; // راند نهایی
//                break;
//            }
//        }
//
//        // حالا برای هر راند بر اساس تعداد ردیف‌ها داده‌ها را می‌گیریم
//        foreach ($roundCounts as $roundIndex => $roundCount) {
//            $roundNumber = $roundIndex + 1;
//
//            // FIXED: rows با فیلتر table_type
//            $rows = $wpdb->get_results($wpdb->prepare(
//                "SELECT * FROM $table WHERE match_id = %d AND round_number = %d AND (table_type = %s ) ORDER BY position ASC",
//                $matchId,
//                $roundNumber,
//                $table_type
//            ), ARRAY_A);
//
//            // ساخت آرایه ایندکس شده بر اساس position برای دسترسی سریع (بدون تغییر)
//            $rowsByPosition = [];
//            foreach ($rows as $row) {
//                $rowsByPosition[(int)$row['position']] = $row;
//            }
//
//            $roundEntries = [];
//
//            // حلقه از 1 تا تعداد ردیف‌های این راند (بدون تغییر)
//            for ($pos = 1; $pos <= $roundCount; $pos++) {
//                if (isset($rowsByPosition[$pos])) {
//                    $displayName = $this->getDisplayName($rowsByPosition[$pos])['name'];
//                } else {
//                    $displayName = 'نامشخص'; // یا 'استراحت' برای byes
//                }
//                $roundEntries[] = $displayName;
//            }
//
//            // FIXED: ذخیره در آرایه مناسب بر اساس table_type
//            if ($table_type == 'loser') {
//                $losersTable["round_$roundNumber"] = $roundEntries;
//            } else {
//                $winnersTable["round_$roundNumber"] = $roundEntries;
//            }
//        }
//
//        // ADDED: برای double-elimination، هر دو bracket رو محاسبه و برگردون (اگر table_type='winner' پیش‌فرض)
//        if ($table_type == 'winner') {
//            // محاسبه losers هم (اگر double باشه)
//            $knockout_type = get_post_meta($matchId, 'knockout_table_type', true);
//            if ($knockout_type == 'doubleElimination' OR $knockout_type == 'doubleEliminationGroup') {
//                $losersData = $this->getGames($matchId, 'loser'); // recursive کال برای losers
//                $losersTable = $losersData["losers_tabel"] ?? [];
//            }
//
//        }
//
//        return [
//            'winner' => $winnersTable,
//            'loser'  => $losersTable
//        ];
//    }
//
//    /**
//     * دریافت نام نمایش برای یک ردیف از جدول round1_matches
//     * اگر team_id موجود بود نام تیم را می‌گیرد
//     * در غیر اینصورت اگر player_id موجود بود نام بازیکن را می‌گیرد
//     * اگر هیچکدام نبود 'استراحت' برمی‌گرداند
//     *
//     * @param array $row
//     * @return string
//     */
//    protected function getDisplayName(array $row): array
//    {
//        if (!empty($row['team_id']) AND $row['team_id'] != null ) {
//
//            $teamPost = get_post($row['team_id']);
//            if ($teamPost) {
//                $teamName = get_post_meta($row['team_id'], 'team_name', true);
//                if ($teamName) {
//                    return [
//                        'name' => esc_html($teamName),
//                        'id' => 1 ///
//                    ];
//                }
//                return [
//                    'name' => esc_html($teamPost->post_title),
//                    'id' => 1
//                ];
//            }
//        } elseif (!empty($row['player_id'])) {
//
//            $player_id = get_post_meta($row['player_id'],"user_id",true);
//            $player = get_userdata($player_id) ;
//            if ($player) {
//                return [
//                    'id'    => $player_id,
//                    'name' => esc_html($player->display_name)
//                ];
//            }
//        }
//        return [
//            'id'    => 0,
//            'name' => 'استراحت'
//        ];
//    }
//
//    /**
//     *ثبت زمان بندی بازی ها
//     * @param array $inputs
//     * @return void
//     */
//    protected function saveGameSchedules(array $inputs,$type = 'winner')
//    {
//        $model = new mo_automatic_match_time();
//        $deleted = $model->destroy($inputs['competition_id'],$type);
//        if ($deleted === false) {
//            $this->notice->set_notice('automatic_match_time_errors', 'مشکلی پیش آمده است .بعدا تلاش کنید.', 'success');
//            return;
//        }
//            $gamesArray = $this->getGames($inputs['competition_id'],$type)[$type] ?? [];
//            $data['match_id'] = $inputs['competition_id'];
//            $tableCount = $inputs['competition_table_count'];
//            $durationMinutes = $inputs['competition_duration'];
//
//            $indexGame = 0;
//            $roundCurrent = 1;
//            $roundsCompleted = [];
//            $readyDataForDB  = [];
//            $finish     = false;
//
//
//        $startTimestamp = $this->jalaliToTimestamp($inputs['start_date'], '00:00:00');
//        $endTimestamp = $this->jalaliToTimestamp($inputs['end_date'], '00:00:00');
//
//        $roundKeys = array_keys($gamesArray);
//        $roundsCompleted[] = end($roundKeys);
//
//// پیمایش روزهای مسابقه
//        for ($day = $startTimestamp; $day <= $endTimestamp; $day += 86400) {
//            $dataForDay = [];
//            // پیمایش بازه‌های روز
//            foreach ($inputs['time'] as $timeRange) {
//                $slots = $this->generateTimeSlots(
//                    $timeRange['start_time'],
//                    $timeRange['end_time'],
//                    $durationMinutes
//                );
//
//                // پیمایش هر بازه زمانی
//                foreach ($slots as $slot) {
//                    $slots = array_filter($slots, function ($item) use ($slot) {
//                        return !($item['start'] === $slot['start'] && $item['end'] === $slot['end']);
//                    });
//
//// برای مرتب شدن ایندکس‌ها (اختیاری)
//                    $slots = array_values($slots);
//                    $data['start_date'] = $this->mergeDateTimestampAndTime($day, $slot['start']);
//                    $data['end_date'] = $this->mergeDateTimestampAndTime($day, $slot['end']);
//
//                    // بررسی عبور از بازه تعیین‌شده
//                    $expectedEnd = $this->addMinutesToTimestamp($data['start_date'], $durationMinutes);
//                    if ($expectedEnd > $data['end_date']) {
//                        break; // این بازه مناسب نیست → برو بعدی
//                    }
//
//                    if ($type == 'final')
//                    {
//                        $dataFinal = $this->getGamesByMatches($inputs['competition_id']);
//                        $data = array_merge($dataFinal, $data);
//                        $readyDataForDB[] = $data;
//                        $finish = true;
//                        break 3;
//                    }
//                    $roundKeys = array_diff($roundKeys, $roundsCompleted);
//
//                    $tableUsedCount = 0;
//
//                    foreach ($roundKeys as $roundKey) {
//                        $roundNumber = (int)str_replace('round_', '', $roundKey);
//                        $games = $gamesArray[$roundKey];
//
//                        // اگر وارد راند جدید شدیم
//                        if ($roundNumber != $roundCurrent)
//                        {
//                            $indexGame = 0;
//                            $roundsCompleted[] = 'round_' . $roundCurrent;
//                            $roundCurrent = $roundNumber;
//                            if (!empty($dataForDay)) break;
//                        }
//
//                        // تعیین بازی‌ها دو تا دو تا
//                        for ($i = $indexGame; $i < count($games); $i += 2) {
//                            $j = $i + 1;
//                            $indexGame += 2;
//
//                            // رد شدن در صورت استراحت
//                            if ((isset($games[$i]) && $games[$i] === 'استراحت') || (isset($games[$j]) && $games[$j] === 'استراحت')) {
//                                continue;
//                            }
//
//                            // تنظیم داده‌های بازی
//                            $data['round_number'] = $roundNumber;
//                            $data['player_1_position'] = $i + 1;
//                            $data['player_2_position'] = $i + 2;
//                            $data['game_type'] = $type;
//                            $tableUsedCount++;
//
//                            $readyDataForDB[] = $data;
//                            $dataForDay[] = $data;
//                            if ($indexGame == count($games)) {
//                                $roundsCompleted[] = 'round_' . $roundCurrent;
//                                $roundKeys = array_diff($roundKeys, $roundsCompleted);
//                                $roundsCompleted = [];
//                            }
//                            if ($indexGame == count($games) && empty($roundKeys))
//                            {
//                                $finish = true;
//                                break 5;
//                            }
//
//                            // اگر ظرفیت میزها پر شد
//                            if ($tableUsedCount == $tableCount) {
//                                $roundCurrent = $roundNumber;
//                                break 2; // خروج از دو حلقه
//                            }
//                        }
//                    }
//                }
//            }
//        }
//
//        if (!$finish) {
//            $this->notice->set_notice('automatic_match_time_errors', 'لطفاً زمان برگزاری مسابقات را افزایش دهید؛ محدودیت زمانی فعلی اجازهٔ ثبت برخی بازی‌ها را نمی‌دهد.', 'error');
//        } else
//        {
//            $this->saveDataToDB($readyDataForDB);
//            $this->notice->set_notice('automatic_match_time_success', 'زمان بندی با موفقیت ثبت شد.', 'success');
//
//        }
//    }
//
//    protected function saveDataToDB($arrays)
//    {
//        $model = new mo_automatic_match_time();
//        foreach ($arrays as $data)
//        {
//            $model->insert($data);
//        }
//    }
//
//    protected function jalaliToTimestamp(string $jalali_date, string $time_string): int|false
//    {
//        // ۱. جدا کردن اجزای تاریخ شمسی و زمان
//        $date_parts = explode('/', $jalali_date);
//        $time_parts = explode(':', $time_string);
//
//        if (count($date_parts) !== 3 || count($time_parts) !== 3) {
//            return false;
//        }
//
//        $j_year  = (int) $date_parts[0];
//        $j_month = (int) $date_parts[1];
//        $j_day   = (int) $date_parts[2];
//
//        $hour    = (int) $time_parts[0];
//        $minute  = (int) $time_parts[1];
//        $second  = (int) $time_parts[2];
//
//        // ۲. استفاده از تابع jmktime برای تبدیل مستقیم تاریخ و زمان شمسی به تایم استمپ
//        // jmktime(ساعت, دقیقه, ثانیه, ماه شمسی, روز شمسی, سال شمسی, منطقه زمانی)
//        // این تابع مخصوص کتابخانه های jdf/jDateTime است و منطقه زمانی را در نظر می‌گیرد.
//
//        // برای اطمینان از اعمال منطقه زمانی ایران (Asia/Tehran)، می‌توان آن را در پارامتر آخر تابع jmktime ارسال کرد.
//        // در بسیاری از پیاده‌سازی‌های jdf، اگر منطقه زمانی در تنظیمات PHP تنظیم شده باشد، jmktime به درستی عمل می‌کند.
//
//        $timestamp = jmktime($hour, $minute, $second, $j_month, $j_day, $j_year, 'Asia/Tehran');
//
//        // jmktime در صورت شکست false برمی‌گرداند.
//        return $timestamp;
//    }
//
//    protected function mergeDateTimestampAndTime(int $ts,string $time)
//    {
//// تبدیل timestamp به تاریخ Y-m-d
//        $date = date('Y-m-d', $ts);
//// ترکیب تاریخ و زمان
//        $dateTimeString = $date . ' ' . $time;
//
//// ساخت DateTime
//        $dateTime = new \DateTime($dateTimeString);
//
//// گرفتن timestamp جدید
//        $newTimestamp = $dateTime->getTimestamp();
//
//        return $newTimestamp;
//    }
//
//    /**
//     * اعتبارسنجی داده‌های فرم
//     * @param array $inputs
//     * @return true|array  // true اگر معتبر بود، آرایه خطاها اگر نامعتبر بود
//     */
//    protected function validateCompetitionData(array $inputs)
//    {
//        $errors = [];
//        // تعداد داوران: حداقل 1
//        if ($inputs['competition_table_count'] < 1) {
//            $errors[] = 'تعداد میز ها باید حداقل 1 باشد.';
//        }
//
//        $tables = intval($inputs['competition_table_count']);
//        if ($tables <= 0) {
//            $errors[] = 'فرمت اعداد میز صحیح نمی باشد.';
//        }
//
//        if (empty($inputs['start_date'])) {
//            $errors[] = 'تاریخ شروع مسابقه الزامی است.';
//        }
//
//        if (!$this->validateDate($inputs['start_date'],'Y/m/d'))
//        {
//            $errors[] = 'فرمت تاریخ شروع صحیح نمی باشد. ';
//        }
//
//        if (empty($inputs['end_date'])) {
//            $errors[] = 'تاریخ پایان مسابقه الزامی است.';
//        }
//
//        if (!$this->validateDate($inputs['end_date'],'Y/m/d'))
//        {
//            $errors[] = 'فرمت تاریخ پایان صحیح نمی باشد. ';
//        }
//
//        if ($inputs['start_date'] > $inputs['end_date'])
//        {
//            $errors[] = 'تاریخ شروع باید قبل از تاریخ پایان باشد.';
//        }
//
//        if (empty($inputs['time'])) {
//            $errors[] = 'ساعت شروع و پایان مسابقه الزامی است.';
//        }
//
//        $time = $inputs['time'] ?? [];
//        $errors = $this->timeValidate($time,$errors);
//
//        $errindex=1 ;
//        foreach ($errors as $error) {
//            $this->notice->set_notice('automatic_match_time_error'.$errindex , $error, 'error');
//            $errindex++;
//        }
//
//        return empty($errors) ? true : $errors;
//    }
//
//    protected function validateCompetitionDataForMatchType(array $inputs)
//    {
//        $errors = [];
//
//        $type   = $inputs['competition_type'] ?? null;
//
//        if (is_null($type)) {
//            $errors[] = 'نوع مسابقه نامعتبر است.';
//        }
//        $allowedTypes = ['game_schedules', 'loser_schedules', 'final_schedules'];
//
//        if (!in_array($type, $allowedTypes, true)) {
//            $errors[] = 'نوع مسابقه نامعتبر است.';
//        }
//
//        $errindex=1 ;
//        foreach ($errors as $error) {
//            $this->notice->set_notice('automatic_match_time_error'.$errindex , $error, 'error');
//            $errindex++;
//        }
//
//        return empty($errors) ? true : $errors;
//    }
//
//    protected function timeValidate($time,$errors)
//    {
//
//        foreach ($time as $index => $slot) {
//            $start_time = $slot['start_time'] ?? null;
//            $end_time   = $slot['end_time'] ?? null;
//
//            // بررسی وجود start_time و end_time
//            if (!$start_time || !$end_time) {
//                $errors[] = "ردیف " . ($index + 1) . ": زمان شروع یا پایان مشخص نشده است.";
//                continue;
//            }
//
//            // بررسی فرمت HH:MM:SS با regex
//            if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $start_time)) {
//                $errors[] = "ردیف " . ($index + 1) . ": فرمت start_time اشتباه است.";
//                continue;
//            }
//
//            if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $end_time)) {
//                $errors[] = "ردیف " . ($index + 1) . ": فرمت end_time اشتباه است.";
//                continue;
//            }
//
//            // تبدیل به timestamp برای مقایسه
//            $start_ts = strtotime($start_time);
//            $end_ts   = strtotime($end_time);
//
//            if ($end_ts <= $start_ts) {
//                $errors[] = "ردیف " . ($index + 1) . ": end_time باید بعد از start_time باشد.";
//            }
//        }
//        return $errors;
//
//    }
//
//    /**
//     * اعتبارسنجی فرمت تاریخ
//     * @param string $date
//     * @param string $format
//     * @return bool
//     */
//    protected function validateDate($date, $format = 'Y-m-d')
//    {
//        $d = \DateTime::createFromFormat($format, $date);
//        return $d && $d->format($format) === $date;
//    }
//
//    /**
//     * اعتبارسنجی فرمت زمان
//     * @param string $time
//     * @return bool
//     */
//    protected function validateTime($time)
//    {
//        return preg_match('/^(2[0-3]|[01]\d):([0-5]\d):([0-5]\d)$/', $time);
//    }
//
//    /**
//     * گرفتن لیست داورها به صورت آرایه id => "نام و نام خانوادگی"
//     * @return array
//     */
//    protected function getMatches()
//    {
//
//        $posts = get_posts([
//            'post_type'   => 'mo_match',
//            'order'       => 'ASC',
//            'numberposts' => -1, // همه پست‌ها
//        ]);
//
//        $matches = [];
//        foreach ($posts as $post) {
//            $matches[$post->ID] = trim($post->post_title);
//        }
//        return $matches;
//    }
//
//
//
//}
//


namespace App\controller;

use App\inc\SMS;
use App\model\mo_automatic_match_time;
use App\model\mo_game;
use App\model\mo_match;
use App\model\round1MatchesModel;
use App\model\user;
use AsInc\form_validate;
use AsInc\Helper;

class automatic_match_time extends dashboard
{

    public $title = "ثبت اتوماتیک زمان مسابقات";
    public $matchTimeModel;
    public $user;
    protected $formData = [];

    public function __construct()
    {
        Parent::__construct();
        $this->user = user::get_instance();
        $this->matchTimeModel = new mo_automatic_match_time();

    }

    public function index()
    {
        $matchId = $this->inputs["match_id"] ?? null;
        if (is_null($matchId)) {
            //چک شود حنما ایدی مسابقه گرفته شود
            return;
        }

        $match = $this->getMatch($matchId);
        if (!$match) return;

        $typeSchedule = $this->determineTypeSchedule($this->inputs,$match);

        if ($match['knockout_table_type'] == 'doubleElimination') $tableType = $this->createTableType($match,$typeSchedule);

        if (isset($this->inputs["insertmatch"])) $this->handleInsertMatch($match,$typeSchedule);

        $gamesData = $this->prepareGames($matchId, $typeSchedule);

        $metas = $this->getGameScheduleMetaByMatchId($matchId, $typeSchedule);
        $this->render_view('automatic_match_time', [
            'typeSchedule' => $typeSchedule,
            'tableType' => $tableType ?? [],
            'formData' => $metas,
            'match_type' => $gamesData['match_type'],
            'match_id' => $matchId,
            'games' => $gamesData['games'],
            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),
            "title" => $this->title,
        ]);
    }

    public function prepareGames($matchId, $typeSchedule)
    {
        $match_type = null;

        $tableType = [];
        $metas = [];
        $type = 'winner';

        $model = new mo_automatic_match_time();
        $games = $model->getAll($matchId);
        $games = $this->separateGamesByTableType($games, 'game_type');
        $gameWinner = $games['winner'];
        $gamesLoser = $games['loser'];
        $gamesFinal = $games['final'] ?? [];

        $model = new round1MatchesModel();
        $items = $model->getAll(['match_id' => $matchId]);
        if (!empty($items)) {
            $itemsFinal = [];
            $match_type = $items[0]->match_type;
            $items = $this->separateGamesByTableType($items);
            $itemsWinner = $items['winner'] ?? [];
            $itemsLoser = $items['loser'] ?? [];

            if ($typeSchedule == 'final_schedules') {
                $itemsFinal = $this->getGamesByMatches($matchId);
            }
        }
        if (!empty($games)) {
            $gameWinner = $this->assignPlayersToGames($itemsWinner, $gameWinner);
            if (!empty($itemsLoser)) $gamesLoser = $this->assignPlayersToGames($itemsLoser, $gamesLoser);
            if (!empty($itemsFinal)) $gamesFinal = $this->assignPlayersToGames($itemsFinal, $gamesFinal);
        }

        $games = array_merge($gameWinner, $gamesLoser, $gamesFinal);
        return [
            'match_type' => $match_type,
            'games' => $games,
        ];
    }

    public function handleInsertMatch($match, $typeSchedule)
    {
        $this->handleFormSubmission();
        $inputs = $this->formData;
        $typeSchedule = $inputs['typeSchedule'];
        if ($match['mo_match_status'] == 'create_loser_table' && $typeSchedule == 'game_schedules')
        {
            $this->notice->set_notice('automatic_match_time_errors', 'بازی های مرحله ای اول انجام شده است.', 'error');
            return;
        }
        if ($match['mo_match_status'] == 'end_match')
        {
            $this->notice->set_notice('automatic_match_time_errors', 'بازی ها انجام شده است.', 'error');
            return;
        }
        if ($match['mo_match_status'] == 'create_loser_table')
        {
            $isFinal = $this->isFinalGame($match['ID']);
            if ($isFinal && $typeSchedule == 'loser_schedules')
            {
                $this->notice->set_notice('automatic_match_time_errors', 'بازی ها انجام شده است.', 'error');
                return;
            }
        }
        $inputs['match_id'] = $match['ID'];
        $this->createPostWithMeta(' زمان بندی بازی های مسابقه' . $match['ID'], $typeSchedule, $inputs);
        // ثبت زمان بندی بازی ها
        $type = 'winner';
        if ($match['mo_match_status'] == 'create_loser_table') $type = 'loser';
        if ($typeSchedule == 'final_schedules') $type = 'final';

        $inputs['competition_id'] = $match['ID'];
        $this->saveGameSchedules($inputs, $type);
    }

    public function determineTypeSchedule($inputs,$match)
    {
        $typeSchedule = null;
        if (isset($inputs["insertmatchtype"])) {
            $inputs = $this->handleFormSubmissionForMatchType();
            $typeSchedule = $inputs['competition_type'];
        }
        if (is_null($typeSchedule)) {
            $typeSchedule = 'game_schedules';
            if ($match['mo_match_status'] == 'create_loser_table') {
                $typeSchedule = 'loser_schedules';
                $isFinal = $this->isFinalGame($match['ID']);
                if ($isFinal) $typeSchedule = 'final_schedules';
            }
            if ($match['knockout_table_type'] == 'doubleElimination' && $match['mo_match_status'] == 'end_match') {
                $typeSchedule = 'final_schedules';
            }

        }

        return $typeSchedule;
    }

    public function createTableType($match)
    {
        $typeSchedule = 'game_schedules';
        if ($match['mo_match_status'] == 'create_loser_table') {
            $typeSchedule = 'loser_schedules';
            $isFinal = $this->isFinalGame($match['ID']);
            if ($isFinal) $typeSchedule = 'final_schedules';
        }
        else if ($match['mo_match_status'] == 'end_match') {
            $typeSchedule = 'final_schedules';
        }

        $map = [
            'final_schedules' => [
                ['status' => 'loser_schedules', 'value' => 'بازنده ها'],
                ['status' => 'final_schedules', 'value' => 'فینال', 'ok' => true],
                ['status' => 'game_schedules', 'value' => 'برنده ها'],
            ],
            'loser_schedules' => [
                ['status' => 'loser_schedules', 'value' => 'بازنده ها', 'ok' => true],
                ['status' => 'game_schedules', 'value' => 'برنده ها'],
            ],
            'game_schedules' => [
                ['status' => 'game_schedules', 'value' => 'برنده ها', 'ok' => true],
//                ['status' => 'winner', 'value' => 'برنده ها', 'ok' => true],
            ],
        ];

        return $map[$typeSchedule] ?? [];
    }

    public function getMatch($match_id): array
    {
        $userId = get_current_user_id();
        if (!$userId) {
            return [];
        }

        $post = get_post($match_id);
        if (!$this->isValidMatchPost($post, $userId)) {
            return [];
        }

        return $this->formatMatchData($post);
    }

    private function isValidMatchPost($post, int $userId): bool
    {
        if (!$post || $post->post_type !== 'mo_match') {
            return false;
        }

        if ((int)$post->post_author !== $userId) {
            return false;
        }

        $status = get_post_meta($post->ID, 'mo_match_status', true);

        return in_array($status, ['create_loser_table', 'table_created', 'end_match']);
    }

    private function formatMatchData($post): array
    {
        return [
            'title' => $post->post_title,
            'ID' => $post->ID,
            'knockout_table_type' => get_post_meta($post->ID, 'knockout_table_type', true),
            'competition_type' => get_post_meta($post->ID, 'competition_type', true),
            'mo_match_status' => get_post_meta($post->ID, 'mo_match_status', true),
        ];
    }


    ///**

    public function isFinalGame($matchID)
    {
        $postIds = $this->getPostIdsByMatchId($matchID);
        if (empty($postIds)) {
            return false;
        }

        $gameIds = $this->getGamePostIds($postIds);
        if (empty($gameIds)) {
            return false;
        }

        $finalGameId = $this->getFinalGameId($postIds);
        if (!$finalGameId) {
            return false;
        }
        return true;
    }

    private function getGamesByMatches($matchID,$return = true)
    {
        $postIds = $this->getPostIdsByMatchId($matchID);
        if (empty($postIds)) {
            return null;
        }

        $gameIds = $this->getGamePostIds($postIds);
        if (empty($gameIds)) {
            return null;
        }

        $finalGameId = $this->getFinalGameId($postIds);
        if (!$finalGameId) {
            return null;
        }

        $metaData = $this->getPostMetaAsArray($finalGameId,$return);
        if ($return)
        {
            return $metaData;
        }


        return [
            'round_number' => $metaData['round_number'] ?? null,
            'player_1_position' => $metaData['position_1'] ?? null,
            'player_2_position' => $metaData['position_2'] ?? null,
            'game_type' => 'final',
        ];
    }

    private function getPostIdsByMatchId($matchID)
    {
        global $wpdb;

        return $wpdb->get_col(
            $wpdb->prepare(
                "SELECT post_id
             FROM {$wpdb->postmeta}
             WHERE meta_key = %s AND meta_value = %d",
                'match_id',
                $matchID
            )
        );
    }

    private function getGamePostIds(array $postIds)
    {
        global $wpdb;

        $placeholders = implode(',', array_fill(0, count($postIds), '%d'));
        $params = [...$postIds, 'mo_game'];

        $sql = $wpdb->prepare(
            "SELECT ID
         FROM {$wpdb->posts}
         WHERE ID IN ($placeholders)
           AND post_type = %s",
            $params
        );

        return $wpdb->get_col($sql);
    }

    private function getFinalGameId(array $postIds)
    {
        global $wpdb;

        $placeholders = implode(',', array_fill(0, count($postIds), '%d'));
        $params = [...$postIds, 'table_type', 'final'];

        $sql = $wpdb->prepare(
            "SELECT post_id
         FROM {$wpdb->postmeta}
         WHERE post_id IN ($placeholders)
           AND meta_key = %s
           AND meta_value = %s",
            $params
        );

        return $wpdb->get_var($sql);
    }

    private function getPostMetaAsArray($postId,$return = true)
    {
        global $wpdb;

        $rows = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT meta_key, meta_value
             FROM {$wpdb->postmeta}
             WHERE post_id = %d",
                $postId
            )
        );


        $gameData = [];
        foreach ($rows as $meta) {
            $gameData[$meta->meta_key] = $meta->meta_value;
        }
        if (!$return) return $gameData;

        $playerDetailsArray = [
            [
                'id' => null,
                'match_id' => $gameData['match_id'],
                'round_number' => $gameData['round_number'],
                'position' => $gameData['position_1'],
                'team_id' => null,
                'player_id' => $gameData['player_1'],
                'match_type' => 'doubleElimination',
                'game_id' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'table_type' => $gameData['table_type'],
            ],
            [
                'id' => null,
                'match_id' => $gameData['match_id'],
                'round_number' => $gameData['round_number'],
                'position' => $gameData['position_2'],
                'team_id' => null,
                'player_id' => $gameData['player_2'],
                'match_type' => 'doubleElimination',
                'game_id' => null,
                'created_at' => date('Y-m-d H:i:s'),
                'updated_at' => date('Y-m-d H:i:s'),
                'table_type' => $gameData['table_type'],
            ],
        ];

        return $playerDetailsArray;
    }

    protected function separateGamesByTableType(array $originalArray, string $table_type = 'table_type'): array
    {

        $separated = [
            'winner' => [],
            'loser' => [],
            'final' => []
        ];

        foreach ($originalArray as $item) {
            if (is_object($item)) {
                $item = json_decode(json_encode($item), true);
            }
            if ($item[$table_type] === 'winner') {
                $separated['winner'][] = $item;
            } elseif ($item[$table_type] === 'loser') {
                $separated['loser'][] = $item;
            } elseif ($item[$table_type] === 'final') {
                $separated['final'][] = $item;
            }
        }

        return $separated;

    }

    public function assignPlayersToGames($items, $games)
    {
        $lookup = [];

        foreach ($items as &$item) {
            $array = json_decode(json_encode($item), true);
            $obj = $this->getDisplayName($array);
            $item['playerName'] = $obj['name'];
            $item['playerID'] = $obj['id'];
        }

        return $this->addPlayersToMatches($items, $games);
    }

    function addPlayersToMatches(array $games, array $matches)
    {
// ساخت آرایه کمکی برای دسترسی سریع به بازیکن‌ها
        $playersMap = [];
        foreach ($games as $game) {
            $round = $game['round_number'];
            $pos = $game['position'];
            $playersMap[$round][$pos] = [
                'id' => $game['playerID'], // از فیلد playerID موجود استفاده می‌کنیم
                'name' => $game['playerName'] // از فیلد playerName موجود استفاده می‌کنیم
            ];
        }


        // اضافه کردن player_1 و player_2 به matches
        foreach ($matches as &$match) {
            $round = $match['round_number'];
            $p1Pos = $match['player_1_position'];
            $p2Pos = $match['player_2_position'];

            $match['player_1'] = isset($playersMap[$round][$p1Pos]) ? $playersMap[$round][$p1Pos] : ['id' => 0, 'name' => 'نامشخص'];
            $match['player_2'] = isset($playersMap[$round][$p2Pos]) ? $playersMap[$round][$p2Pos] : ['id' => 0, 'name' => 'نامشخص'];
        }

        return $matches;
    }

    public function getGameScheduleMetaByMatchId($match_id, $type)
    {
        global $wpdb;

        // 1) گرفتن تمام post_id هایی که meta_key = match_id دارند
        $post_ids = $wpdb->get_col(
            $wpdb->prepare(
                "SELECT post_id
             FROM {$wpdb->postmeta}
             WHERE meta_key = %s AND meta_value = %d",
                'match_id',
                $match_id
            )
        );

        if (empty($post_ids)) {
            return [];
        }

        // 2) گرفتن اولین پست با post_type = gameSchedule
        $placeholders = implode(',', array_fill(0, count($post_ids), '%d'));

        $query = $wpdb->prepare(
            "
        SELECT ID
        FROM {$wpdb->posts}
        WHERE ID IN ($placeholders)
          AND post_type = %s
        LIMIT 1
        ",
            [...$post_ids, $type]
        );

        $game_post_id = $wpdb->get_var($query);

        if (!$game_post_id) {
            return [];
        }

        // 3) گرفتن همه metaهای پست
        $metas = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT meta_key, meta_value
             FROM {$wpdb->postmeta}
             WHERE post_id = %d",
                $game_post_id
            ),
            ARRAY_A
        );

        // 4) تبدیل به آرایه key => value
        $meta_array = [];
        foreach ($metas as $m) {
            $meta_array[$m['meta_key']] = maybe_unserialize($m['meta_value']);
        }


        return $meta_array;
    }

    public function getUserMatches()
    {
        $userId = get_current_user_id();
        if (!$userId) {
            return [];
        }


        // گرفتن کل تعداد مسابقات کاربر
        $totalMatches = (int)wp_count_posts('mo_match')->publish;

        // گرفتن مسابقات کاربر با WP_Query
        $args = [
            'post_type' => 'mo_match',
            'author' => $userId,
            'orderby' => 'date',
            'order' => 'DESC',
        ];

        $query = new \WP_Query($args);
        $matches = [];

        if ($query->have_posts()) {
            while ($query->have_posts()) {
                $query->the_post();
                $postId = get_the_ID();

                $status = get_post_meta($postId, 'mo_match_status', true);
                if ($status == 'create_loser_table' || $status == 'table_created') {
                    $matches[] = [
                        'title' => get_the_title(),
                        'ID' => get_the_ID(),
                        'competition_date' => get_post_meta($postId, 'competition_date', true),
                        'competition_type' => get_post_meta($postId, 'competition_type', true),
                        'mo_match_status' => $status,
                        'organizer_display_match_player_registered_link' => Helper::route("org_dis_player") . "&match_id=$postId",
                        'organizer_display_games' => Helper::route("org_display_games") . "&match_id=$postId",
                    ];
                }
            }
            wp_reset_postdata();
        }

        return $matches;
    }



    public function paginate($totalItems, $perPage, $currentPage)
    {
        $totalPages = (int)ceil($totalItems / $perPage);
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
            'typeSchedule' => isset($this->inputs['typeSchedule']) ? sanitize_text_field($this->inputs['typeSchedule']) : '',
            'competition_table_count' => isset($this->inputs['competition_table_count']) ? intval($this->inputs['competition_table_count']) : 1,
            'competition_id' => isset($this->inputs['competition_id']) ? intval($this->inputs['competition_id']) : 0,
            'competition_duration' => isset($this->inputs['competition_duration']) ? intval($this->inputs['competition_duration']) : 1,
            'start_date' => isset($this->inputs['start_date']) ? sanitize_text_field($this->inputs['start_date']) : '',
            'end_date' => isset($this->inputs['end_date']) ? sanitize_text_field($this->inputs['end_date']) : '',
            'time' => isset($this->inputs['time']) && is_array($this->inputs['time']) ? $this->inputs['time'] : [],
        ];

        $this->formData = $inputs;
        // اعتبارسنجی داده‌ها
        $validationResult = $this->validateCompetitionData($inputs);

        if ($validationResult !== true) {

            return;
        }



    }

    public function handleFormSubmissionForMatchType()
    {
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            return;
        }

        // دریافت داده‌ها و پاکسازی اولیه
        $inputs = [
            'competition_type' => isset($this->inputs['competition_type']) ? sanitize_text_field($this->inputs['competition_type']) : '',
        ];

        $this->formData = $inputs;
        // اعتبارسنجی داده‌ها
        $validationResult = $this->validateCompetitionDataForMatchType($inputs);

        if ($validationResult !== true) {

            return;
        }

        return $inputs;

    }

    /**
     * ایجاد یک پست جدید و ذخیره متاها
     *
     * @param string $post_title عنوان پست
     * @param string $post_type نوع پست
     * @param array $meta آرایه key => value برای ذخیره در wp_postmeta
     * @return int|WP_Error     ID پست ساخته‌شده یا خطا
     */
    protected function createPostWithMeta($post_title, $post_type, $meta = [])
    {
        // ایجاد پست
        $existing = get_posts([
            'title' => $post_title,
            'post_type' => $post_type,
        ]);

        if (empty($existing)) {
            $post_id = wp_insert_post([
                'post_title' => $post_title,
                'post_type' => $post_type,
                'post_status' => 'publish',
            ], true);
        } else {
            $post_id = $existing[0]->ID;
        }


        if (is_wp_error($post_id)) {
            return $post_id; // اگر خطا داشت
        }

        // ذخیره متاها
        foreach ($meta as $key => $value) {
            if ($key == 'competition_id') $key = 'match_id';
            update_post_meta($post_id, $key, $value);
        }

        return $post_id;
    }


    protected function addMinutesToTimestamp($timestamp, $minutes)
    {
        return $timestamp + ($minutes * 60);
    }

    protected function addDurationToTime($startTime, $game_number, $competition_duration)
    {
        $dateTime = \DateTime::createFromFormat('H:i:s', $startTime);
        $intervalString = 'PT' . $game_number * $competition_duration . 'M';
        $interval = new \DateInterval($intervalString);
        $dateTime->add($interval);
        $newTimeString = $dateTime->format('H:i:s');
        return $newTimeString;
    }

    /**
     * تولید بازه‌های زمانی با در نظر گرفتن مدت زمان مسابقه و استراحت
     *
     * @param string $startTime زمان شروع (H:i:s)
     * @param string $endTime زمان پایان (H:i:s)
     * @param int $competition_duration مدت زمان مسابقه به دقیقه
     * @param int $break_duration مدت زمان استراحت به دقیقه
     * @return array آرایه‌ای از بازه‌ها با کلیدهای 'start' و 'end'
     */
    function generateTimeSlots($startTime, $endTime, $competition_duration, $break_duration = 0)
    {
        $start = \DateTime::createFromFormat('H:i:s', $startTime);
        $end = \DateTime::createFromFormat('H:i:s', $endTime);
        $slots = [];

        while ($start < $end) {
            $slotStart = $start->format('H:i:s');
            $start->modify("+{$competition_duration} minutes");
            $slotEnd = ($start > $end) ? $end->format('H:i:s') : $start->format('H:i:s');

            $slots[] = ['start' => $slotStart, 'end' => $slotEnd];

            // اضافه کردن استراحت
            if ($break_duration > 0) {
                $start->modify("+{$break_duration} minutes");
            }
        }

        return $slots;
    }

    protected function getGames($matchId, $table_type = 'winner')
    {
        global $wpdb;
//        $table_type = 'winner';
        $table = $wpdb->prefix . 'round1_matches';

        // ADDED: تابع کمکی برای محاسبه total rounds بر اساس bracket
        $getTotalRoundsForBracket = function (int $matchId, string $bracketType) use ($wpdb, $table): int {
            $firstRoundCount = $wpdb->get_var($wpdb->prepare(
                "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
                $matchId,
                $bracketType
            ));
            if (!$firstRoundCount || $firstRoundCount < 1) {
                return 0;
            }

            $count = (int)$firstRoundCount;
            $rounds = 0;
            while ($count > 1) { // FIXED: >1 برای جلوگیری از infinite loop
                $rounds++;
                $count = (int)ceil($count / 2);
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
            );
        }

        // ADDED: محاسبه totalRounds با تابع کمکی (دقیق‌تر از while قدیمی)
        $totalRounds = $getTotalRoundsForBracket($matchId, $table_type);

        // FIXED: roundCounts بر اساس totalRounds (بدون while loop قدیمی، منحصربه‌فرد)
        $roundCounts = [];
        $currentCount = (int)$firstRoundCount;
        for ($r = 1; $r <= $totalRounds; $r++) {
            $roundCounts[] = $currentCount;
            $currentCount = (int)ceil($currentCount / 2);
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
                    $displayName = $this->getDisplayName($rowsByPosition[$pos])['name'];
                    $player_id   = $rowsByPosition[$pos]['player_id'];
                } else {
                    $player_id = 0;
                    $displayName = 'نامشخص'; // یا 'استراحت' برای byes
                }
                $array = [
                    'name' => $displayName,
                    'player_id' => $player_id,
                ];
                $roundEntries[] = $array;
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
            if ($knockout_type == 'doubleElimination' or $knockout_type == 'doubleEliminationGroup') {
                $losersData = $this->getGames($matchId, 'loser'); // recursive کال برای losers
                $losersTable = $losersData["losers_tabel"] ?? [];
            }

        }

        return [
            'winner' => $winnersTable,
            'loser' => $losersTable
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
    protected function getDisplayName(array $row): array
    {
        if (!empty($row['team_id']) and $row['team_id'] != null) {

            $teamPost = get_post($row['team_id']);
            if ($teamPost) {
                $teamName = get_post_meta($row['team_id'], 'team_name', true);
                if ($teamName) {
                    return [
                        'name' => esc_html($teamName),
                        'id' => 1 ///
                    ];
                }
                return [
                    'name' => esc_html($teamPost->post_title),
                    'id' => 1
                ];
            }
        } elseif (!empty($row['player_id'])) {

            $player_id = get_post_meta($row['player_id'], "user_id", true);
            $player = get_userdata($player_id);
            if ($player) {
                return [
                    'id' => $player_id,
                    'name' => esc_html($player->display_name)
                ];
            }
        }
        return [
            'id' => 0,
            'name' => 'استراحت'
        ];
    }

    /**
     *ثبت زمان بندی بازی ها
     * @param array $inputs
     * @return void
     */
    protected function saveGameSchedules(array $inputs, $type = 'winner')
    {
        $model = new mo_automatic_match_time();
        $deleted = $model->destroy($inputs['competition_id'], $type);

        if ($deleted === false) {
            $this->notice->set_notice('automatic_match_time_errors', 'مشکلی پیش آمده است .بعدا تلاش کنید.', 'success');
            return;
        }
        $gamesArray = $this->getGames($inputs['competition_id'], $type)[$type] ?? [];

        $data['match_id'] = $inputs['competition_id'];
        $tableCount = $inputs['competition_table_count'];
        $durationMinutes = $inputs['competition_duration'];

        $indexGame = 0;
        $roundCurrent = 1;
        $roundsCompleted = [];
        $readyDataForDB = [];
        $finish = false;

        $startTimestamp = $this->jalaliToTimestamp($inputs['start_date'], '00:00:00');
        $endTimestamp = $this->jalaliToTimestamp($inputs['end_date'], '00:00:00');

        $roundKeys = array_keys($gamesArray);
        $roundsCompleted[] = end($roundKeys);

// پیمایش روزهای مسابقه
        for ($day = $startTimestamp; $day <= $endTimestamp; $day += 86400) {
            $dataForDay = [];
            // پیمایش بازه‌های روز
            foreach ($inputs['time'] as $timeRange) {
                $slots = $this->generateTimeSlots(
                    $timeRange['start_time'],
                    $timeRange['end_time'],
                    $durationMinutes
                );

                // پیمایش هر بازه زمانی
                foreach ($slots as $slot) {
                    $slots = array_filter($slots, function ($item) use ($slot) {
                        return !($item['start'] === $slot['start'] && $item['end'] === $slot['end']);
                    });

// برای مرتب شدن ایندکس‌ها (اختیاری)
                    $slots = array_values($slots);
                    $data['start_date'] = $this->mergeDateTimestampAndTime($day, $slot['start']);
                    $data['end_date'] = $this->mergeDateTimestampAndTime($day, $slot['end']);

                    // بررسی عبور از بازه تعیین‌شده
                    $expectedEnd = $this->addMinutesToTimestamp($data['start_date'], $durationMinutes);
                    if ($expectedEnd > $data['end_date']) {
                        break; // این بازه مناسب نیست → برو بعدی
                    }

                    if ($type == 'final') {
                        $dataFinal = $this->getGamesByMatches($inputs['competition_id'],false);
                        $data = array_merge($dataFinal, $data);
                        $readyDataForDB[] = $data;
                        $finish = true;
                        break 3;
                    }
                    $roundKeys = array_diff($roundKeys, $roundsCompleted);

                    $tableUsedCount = 0;

                    foreach ($roundKeys as $roundKey) {
                        $roundNumber = (int)str_replace('round_', '', $roundKey);
                        $games = $gamesArray[$roundKey];

                        // اگر وارد راند جدید شدیم
                        if ($roundNumber != $roundCurrent) {
                            $indexGame = 0;
                            $roundsCompleted[] = 'round_' . $roundCurrent;
                            $roundCurrent = $roundNumber;
                            if (!empty($dataForDay)) break;
                        }

                        // تعیین بازی‌ها دو تا دو تا
                        for ($i = $indexGame; $i < count($games); $i += 2) {
                            $j = $i + 1;
                            $indexGame += 2;

                            // رد شدن در صورت استراحت
                            if ((isset($games[$i]['name']) && $games[$i]['name'] === 'استراحت') || (isset($games[$j]['name']) && $games[$j]['name'] === 'استراحت')) {
                                continue;
                            }

                            $data['player_1'] = $games[$i]['player_id'];
                            $data['player_2'] = $games[$j]['player_id'];
                            // تنظیم داده‌های بازی
                            $data['round_number'] = $roundNumber;
                            $data['player_1_position'] = $i + 1;
                            $data['player_2_position'] = $i + 2;
                            $data['game_type'] = $type;
                            $tableUsedCount++;

                            $readyDataForDB[] = $data;
                            $dataForDay[] = $data;
                            if ($indexGame == count($games)) {
                                $roundsCompleted[] = 'round_' . $roundCurrent;
                                $roundKeys = array_diff($roundKeys, $roundsCompleted);
                                $roundsCompleted = [];
                            }
                            if ($indexGame == count($games) && empty($roundKeys)) {
                                $finish = true;
                                break 5;
                            }

                            // اگر ظرفیت میزها پر شد
                            if ($tableUsedCount == $tableCount) {
                                $roundCurrent = $roundNumber;
                                break 2; // خروج از دو حلقه
                            }
                        }
                    }
                }
            }
        }

        if (!$finish) {
            $this->notice->set_notice('automatic_match_time_errors', 'لطفاً زمان برگزاری مسابقات را افزایش دهید؛ محدودیت زمانی فعلی اجازهٔ ثبت برخی بازی‌ها را نمی‌دهد.', 'error');
        } else {
            $this->saveDataToDB($readyDataForDB);
            $this->notice->set_notice('automatic_match_time_success', 'زمان بندی با موفقیت ثبت شد.', 'success');

        }
    }

    protected function saveDataToDB($arrays)
    {
        $model = new mo_automatic_match_time();
        foreach ($arrays as $data) {
            if ($data['player_1'] != 0 && $data['player_2'] != 0)
            {
                $sms = new SMS();
                $templateID = get_option('after-game-time-is-set') ?? '';

                $array = [
                    'match_id' => [
                        'value' => $data['match_id'],
                        'order' => 1
                    ],
                    'player'   =>[
                        'value' =>  $data['player_1'],
                        'order' => 0
                    ],
                    'time'     => [
                        'value' => $data['start_date'],
                        'order' => 2
                    ]
                ];
                if ($templateID != '') $sms->sendSMS($array,$templateID);

                $array = [
                    'match_id' => [
                        'value' => $data['match_id'],
                        'order' => 1
                    ],
                    'player'   =>[
                        'value' =>  $data['player_2'],
                        'order' => 0
                    ],
                    'time'     => [
                        'value' => $data['start_date'],
                        'order' => 2
                    ]
                ];
                if ($templateID != '') $sms->sendSMS($array,$templateID);
            }
            unset($data['player_1']);
            unset($data['player_2']);
            $model->insert($data);
        }
    }

    protected function jalaliToTimestamp(string $jalali_date, string $time_string): int|false
    {
        // ۱. جدا کردن اجزای تاریخ شمسی و زمان
        $date_parts = explode('/', $jalali_date);
        $time_parts = explode(':', $time_string);

        if (count($date_parts) !== 3 || count($time_parts) !== 3) {
            return false;
        }

        $j_year = (int)$date_parts[0];
        $j_month = (int)$date_parts[1];
        $j_day = (int)$date_parts[2];

        $hour = (int)$time_parts[0];
        $minute = (int)$time_parts[1];
        $second = (int)$time_parts[2];

        // ۲. استفاده از تابع jmktime برای تبدیل مستقیم تاریخ و زمان شمسی به تایم استمپ
        // jmktime(ساعت, دقیقه, ثانیه, ماه شمسی, روز شمسی, سال شمسی, منطقه زمانی)
        // این تابع مخصوص کتابخانه های jdf/jDateTime است و منطقه زمانی را در نظر می‌گیرد.

        // برای اطمینان از اعمال منطقه زمانی ایران (Asia/Tehran)، می‌توان آن را در پارامتر آخر تابع jmktime ارسال کرد.
        // در بسیاری از پیاده‌سازی‌های jdf، اگر منطقه زمانی در تنظیمات PHP تنظیم شده باشد، jmktime به درستی عمل می‌کند.

        $timestamp = jmktime($hour, $minute, $second, $j_month, $j_day, $j_year, 'Asia/Tehran');

        // jmktime در صورت شکست false برمی‌گرداند.
        return $timestamp;
    }

    protected function mergeDateTimestampAndTime(int $ts, string $time)
    {
// تبدیل timestamp به تاریخ Y-m-d
        $date = date('Y-m-d', $ts);
// ترکیب تاریخ و زمان
        $dateTimeString = $date . ' ' . $time;

// ساخت DateTime
        $dateTime = new \DateTime($dateTimeString);

// گرفتن timestamp جدید
        $newTimestamp = $dateTime->getTimestamp();

        return $newTimestamp;
    }

    /**
     * اعتبارسنجی داده‌های فرم
     * @param array $inputs
     * @return true|array  // true اگر معتبر بود، آرایه خطاها اگر نامعتبر بود
     */
    protected function validateCompetitionData(array $inputs)
    {
        $errors = [];
        // تعداد داوران: حداقل 1
        if ($inputs['competition_table_count'] < 1) {
            $errors[] = 'تعداد میز ها باید حداقل 1 باشد.';
        }

        $tables = intval($inputs['competition_table_count']);
        if ($tables <= 0) {
            $errors[] = 'فرمت اعداد میز صحیح نمی باشد.';
        }

        if (empty($inputs['start_date'])) {
            $errors[] = 'تاریخ شروع مسابقه الزامی است.';
        }

        if (!$this->validateDate($inputs['start_date'], 'Y/m/d')) {
            $errors[] = 'فرمت تاریخ شروع صحیح نمی باشد. ';
        }

        if (empty($inputs['end_date'])) {
            $errors[] = 'تاریخ پایان مسابقه الزامی است.';
        }

        if (!$this->validateDate($inputs['end_date'], 'Y/m/d')) {
            $errors[] = 'فرمت تاریخ پایان صحیح نمی باشد. ';
        }

        if ($inputs['start_date'] > $inputs['end_date']) {
            $errors[] = 'تاریخ شروع باید قبل از تاریخ پایان باشد.';
        }

        if (empty($inputs['time'])) {
            $errors[] = 'ساعت شروع و پایان مسابقه الزامی است.';
        }

        $time = $inputs['time'] ?? [];
        $errors = $this->timeValidate($time, $errors);

        $errindex = 1;
        foreach ($errors as $error) {
            $this->notice->set_notice('automatic_match_time_error' . $errindex, $error, 'error');
            $errindex++;
        }

        return empty($errors) ? true : $errors;
    }

    protected function validateCompetitionDataForMatchType(array $inputs)
    {
        $errors = [];

        $type = $inputs['competition_type'] ?? null;

        if (is_null($type)) {
            $errors[] = 'نوع مسابقه نامعتبر است.';
        }
        $allowedTypes = ['game_schedules', 'loser_schedules', 'final_schedules'];

        if (!in_array($type, $allowedTypes, true)) {
            $errors[] = 'نوع مسابقه نامعتبر است.';
        }

        $errindex = 1;
        foreach ($errors as $error) {
            $this->notice->set_notice('automatic_match_time_error' . $errindex, $error, 'error');
            $errindex++;
        }

        return empty($errors) ? true : $errors;
    }

    protected function timeValidate($time, $errors)
    {

        foreach ($time as $index => $slot) {
            $start_time = $slot['start_time'] ?? null;
            $end_time = $slot['end_time'] ?? null;

            // بررسی وجود start_time و end_time
            if (!$start_time || !$end_time) {
                $errors[] = "ردیف " . ($index + 1) . ": زمان شروع یا پایان مشخص نشده است.";
                continue;
            }

            // بررسی فرمت HH:MM:SS با regex
            if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $start_time)) {
                $errors[] = "ردیف " . ($index + 1) . ": فرمت start_time اشتباه است.";
                continue;
            }

            if (!preg_match('/^\d{2}:\d{2}:\d{2}$/', $end_time)) {
                $errors[] = "ردیف " . ($index + 1) . ": فرمت end_time اشتباه است.";
                continue;
            }

            // تبدیل به timestamp برای مقایسه
            $start_ts = strtotime($start_time);
            $end_ts = strtotime($end_time);

            if ($end_ts <= $start_ts) {
                $errors[] = "ردیف " . ($index + 1) . ": end_time باید بعد از start_time باشد.";
            }
        }
        return $errors;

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
            'post_type' => 'mo_match',
            'order' => 'ASC',
            'numberposts' => -1, // همه پست‌ها
        ]);

        $matches = [];
        foreach ($posts as $post) {
            $matches[$post->ID] = trim($post->post_title);
        }
        return $matches;
    }


}

