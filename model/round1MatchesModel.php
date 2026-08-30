<?php

namespace App\model;

use wpdb;

class round1MatchesModel extends crud
{
    public $table_name;
    public $wpdb;

    private const ALLOWED_FILTER_COLUMNS = [
        'id',
        'match_id',
        'round_number',
        'position',
        'table_type',
        'team_id',
        'player_id',
        'match_type',
        'game_id',
        'created_at',
        'updated_at',
    ];

    public function __construct()
    {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->table_name = $wpdb->prefix . 'round1_matches';
        parent::__construct();
    }

    /**
     * درج رکورد جدید در جدول round1_matches
     *
     * @param array $data داده‌ها به صورت کلید => مقدار
     *  کلیدهای مجاز: match_id, round_number, position, team_id, player_id, match_type, game_id
     * @return int|false شناسه ردیف درج شده یا false در صورت خطا
     */
    public function insert(array $data)
    {
        $defaults = [
            'match_id' => 0,
            'round_number' => 1,
            'position' => 0,
            'team_id' => null,
            'player_id' => null,
            'match_type' => null,
            'game_id' => null,
            'table_type' => 'winner',  // FIXED: default 'winner' (نه null) برای ENUM
        ];

        $data = array_merge($defaults, $data);

        // FIXED: format array ثابت – همه nullable %s (WPDB null رو handle می‌کنه)
        // ترتیب: match_id(%d), round_number(%d), position(%d), team_id(%s), player_id(%s), match_type(%s), game_id(%s), table_type(%s ENUM)
        $formats = [
            '%d',  // match_id (int)
            '%d',  // round_number (int)
            '%d',  // position (int)
            '%s',  // team_id (nullable int → %s با null = NULL در DB)
            '%s',  // player_id (nullable int → %s با null = NULL)
            '%s',  // match_type (string nullable)
            '%s',  // game_id (nullable int → %s با null = NULL)
            '%s',  // table_type (ENUM string، %s درسته – نه %d!)
        ];

        $result = $this->wpdb->insert(
            $this->table_name,
            $data,
            $formats  // FIXED: ثابت، dynamic حذف شد (مشکل اصلی dynamic بود)
        );

        if ($result === false) {
            // ADDED: error logging برای debug (در wp-content/debug.log ببین)
            error_log("round1MatchesModel insert error: " . $this->wpdb->last_error);
            error_log("Insert data: " . print_r($data, true));
            error_log("Formats: " . implode(', ', $formats));
            return false;
        }

        $inserted_id = $this->wpdb->insert_id;

        // ADDED: verify table_type بعد insert (debug – بعد تست حذف کن)
        $check_table_type = $this->wpdb->get_var($this->wpdb->prepare(
            "SELECT table_type FROM {$this->table_name} WHERE id = %d",
            $inserted_id
        ));
        if ($check_table_type !== $data['table_type']) {
            error_log("table_type mismatch! Expected: {$data['table_type']}, Got: " . ($check_table_type ?? 'NULL'));
        }

        return $inserted_id;
    }


    /**
     * به‌روزرسانی رکورد بر اساس شناسه id
     *
     * @param int $id شناسه رکورد
     * @param array $data داده‌های به‌روزرسانی شده (کلید => مقدار)
     * @return bool موفقیت یا عدم موفقیت
     */
    public function update(int $id, array $data): bool
    {
        if (empty($id) || empty($data)) {
            return false;
        }

        // ساخت آرایه فرمت برای داده‌ها
        $formats = [];
        foreach ($data as $key => $value) {
            if (in_array($key, ['match_id', 'round_number', 'position', 'team_id', 'player_id', 'game_id'])) {
                $formats[] = ($value === null) ? '%s' : '%d';
            } elseif ($key === 'match_type') {
                $formats[] = '%s';
            } else {
                // اگر کلید نامعتبر بود، حذف شود
                unset($data[$key]);
            }
        }

        if (empty($data)) {
            return false;
        }

        $where = ['id' => $id];
        $where_format = ['%d'];

        $result = $this->wpdb->update(
            $this->table_name,
            $data,
            $where,
            $formats,
            $where_format
        );

        return $result !== false;
    }

    /**
     * حذف رکورد بر اساس شناسه id
     *
     * @param int $id شناسه رکورد
     * @return bool موفقیت یا عدم موفقیت
     */
    public function delete(int $id): bool
    {
        if (empty($id)) {
            return false;
        }

        $result = $this->wpdb->delete(
            $this->table_name,
            ['id' => $id],
            ['%d']
        );

        return $result !== false;
    }

    /**
     * دریافت رکورد بر اساس شناسه id
     *
     * @param int $id شناسه رکورد
     * @return object|null رکورد یا null در صورت عدم وجود
     */
    public function getById(int $id)
    {
        if (empty($id)) {
            return null;
        }

        $query = $this->wpdb->prepare("SELECT * FROM {$this->table_name} WHERE id = %d LIMIT 1", $id);
        $result = $this->wpdb->get_row($query);

        return $result ?: null;
    }

    /**
     * دریافت همه رکوردها بر اساس شرایط اختیاری
     *
     * @param array $where آرایه شرط به صورت کلید => مقدار (AND)
     * @return array آرایه اشیاء رکوردها
     */
    public function getAll(array $where = [])
    {
        $sql = "SELECT * FROM {$this->table_name}";
        $params = [];
        if (!empty($where)) {
            $conditions = [];
            foreach ($where as $key => $value) {
                $conditions[] = "`$key` = %s";
                $params[] = $value;
            }
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $sql .= " ORDER BY round_number ASC, position ASC";

        if (!empty($params)) {
            $prepared = $this->wpdb->prepare($sql, ...$params);
        } else {
            $prepared = $sql;
        }

        return $this->wpdb->get_results($prepared);
    }

    public function getAllNew(array $where = [])
    {
        $sql = "SELECT * FROM {$this->table_name}";
        $params = [];

        if (!empty($where)) {
            $conditions = [];
            foreach ($where as $key => $value) {
                if (is_array($value)) {
                    // اگر مقدار آرایه بود (مثل لیست پلیرها)
                    // ایجاد جایگاه‌های %d یا %s به تعداد اعضای آرایه
                    $placeholders = implode(', ', array_fill(0, count($value), '%s'));
                    $conditions[] = "`$key` IN ($placeholders)";

                    // اضافه کردن تمام اعضای آرایه به لیست پارامترها
                    foreach ($value as $item) {
                        $params[] = $item;
                    }
                } else {
                    // اگر مقدار تکی بود (مثل سابق)
                    $conditions[] = "`$key` = %s";
                    $params[] = $value;
                }
            }
            $sql .= " WHERE " . implode(" AND ", $conditions);
        }

        $sql .= " ORDER BY round_number ASC, position ASC";

        if (!empty($params)) {
            $prepared = $this->wpdb->prepare($sql, ...$params);
        } else {
            $prepared = $sql;
        }

        return $this->wpdb->get_results($prepared);
    }

    public function idsExistInTable($match_ids)
    {
        if (empty($match_ids)) {
            return [
                'exists' => [],
                'missing' => []
            ];
        }

        // ساخت رشته برای IN(...)
        $placeholders = implode(',', array_fill(0, count($match_ids), '%d'));

        $query = $this->wpdb->prepare(
            "SELECT DISTINCT match_id FROM {$this->table_name} WHERE match_id IN ($placeholders)",
            $match_ids
        );

        $existing = $this->wpdb->get_col($query);

        return $existing;
    }

    public function getMatchesLast7ByTime($match_ids)
    {
//        if (empty($match_ids)) {
//            return [];
//        }
//
        global $wpdb;
        $table = $this->table_name;
        // اگر match_ids خالی نباشه
        if (!empty($match_ids)) {

            // ایجاد رشته‌ای برای placeholderهای %d
            $placeholders = implode(',', array_fill(0, count($match_ids), '%d'));

            // آماده کردن کوئری
            $query = $wpdb->prepare("
            SELECT *
            FROM {$table}
            WHERE match_id IN ($placeholders)
            ORDER BY match_id, round_number DESC
          ", ...$match_ids);

            // گرفتن نتایج
            $matches = $wpdb->get_results($query);

            // اگر بخوای فقط ۷ رکورد آخر برای هر match_id نگه داری، می‌تونیم بعد از گرفتن نتایج آرایه رو گروه‌بندی کنیم
            $final_results = [];
            $grouped = [];

            foreach ($matches as $row) {
                $grouped[$row->match_id][] = $row;
            }

            foreach ($grouped as $match_id => $rows) {
                $final_results = array_merge($final_results, array_slice($rows, 0, 7));
            }

            $matches = $final_results;
        }

        return $matches;
    }

    //add
    public function count_round_participants($match_id, $round_number = 1)
    {

        global $wpdb;
        $table = $this->table_name;

        // کوئری بهینه برای راند اول
        $query = $wpdb->prepare("
        SELECT COUNT(*)
        FROM {$table}
        WHERE match_id = %d AND round_number = %d
    ", $match_id, $round_number);

        return (int)$wpdb->get_var($query);
    }

    //end

    public function getMaxRoundNumber(array $whereConditions, array $params): int
    {
        // کوئری برای MAX(round_number)
        $sql = "SELECT MAX(round_number) FROM $this->table_name WHERE " . implode(" AND ", $whereConditions);
        $currentRound = $this->wpdb->get_var($this->wpdb->prepare($sql, ...$params));
        $currentRound = (int)($currentRound ?? 0);
        return $currentRound;
    }

    public function countRecordsByConditions(array $conditions, array $params): int
    {
        $sql = "SELECT COUNT(*) FROM {$this->table_name} WHERE " . implode(' AND ', $conditions);
        return (int)$this->wpdb->get_var(
            $this->wpdb->prepare($sql, ...$params)
        );
    }

//    public function firstRoundCount($matchId,$table_type)
//    {
//        // شمارش راند اول برای bracket مربوطه
//        $firstRoundCount = $this->wpdb->get_var($this->wpdb->prepare(
//            "SELECT COUNT(*) FROM $this->table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
//            $matchId,
//            $table_type
//        ));
//        return $firstRoundCount;
//    }

    // محاسبه تعداد جایگاه‌های مورد انتظار در راند اول (برای محاسبه کل ساختار)
//    public function getMatchFirstRoundCount($matchId)
//    {
//        $firstRoundCount = $this->wpdb->get_var($this->wpdb->prepare(
//            "SELECT COUNT(*) FROM $this->table WHERE match_id = %d AND round_number = 1",
//            $matchId
//        ));
//        return $firstRoundCount;
//    }

    public function countByConditions(array $whereConditions, array $params): int
    {
        $sql = "SELECT COUNT(*) FROM $this->table_name WHERE " . implode(" AND ", $whereConditions);
        $actualPositions = $this->wpdb->get_var($this->wpdb->prepare($sql, ...$params));

        return $actualPositions;
    }

    public function get_players_by_schedules($params,$conditions)
    {
        global $wpdb;

        $where_clause = implode(' OR ', $conditions);

        $results = $wpdb->get_results(
            $wpdb->prepare(
                "SELECT player_id, position, match_id
                FROM $this->table_name
                WHERE $where_clause",
                        $params
                )
        );
        return $results;

    }

    public function findOneBy(array $conditions, array $params): ?array
    {
        $sql = "SELECT * FROM {$this->table_name} WHERE " . implode(' AND ', $conditions) . " LIMIT 1";

        $row = $this->wpdb->get_row(
            $this->wpdb->prepare($sql, ...$params),
            ARRAY_A
        );
        return $row ?: null;
    }


    /**
     * رکوردهای جدول mo_round1_matches را بر اساس یک آرایه فیلتر دلخواه واکشی می‌کند.
     *
     * مقدار هر فیلتر می‌تواند:
     *  - یک مقدار ساده باشد (مثلاً 'match_id' => 12)  => تولید شرط "="
     *  - یک آرایه باشد (مثلاً 'round_number' => [3, 4, 5]) => تولید شرط "IN (...)"
     *
     * @param array<string, mixed> $filters نگاشت ستون => مقدار یا آرایه مقادیر
     * @param string                $orderBy ستون مرتب‌سازی (پیش‌فرض round_number)
     * @param string                $order   جهت مرتب‌سازی ASC یا DESC
     * @return array<int, object> لیست ردیف‌های نتیجه
     */
    public function get_matches_by_filters(
        array $filters,
        string $orderBy = 'round_number',
        string $order = 'ASC'
    ): array {
        global $wpdb;

        $table =  $this->table_name;

        $whereClauses = [];
        $params       = [];

        foreach ($filters as $column => $value) {

            // امنیت: فقط ستون‌های مجاز پردازش می‌شوند
            if (!in_array($column, self::ALLOWED_FILTER_COLUMNS, true)) {
                continue;
            }

            if (is_array($value)) {
                if (empty($value)) {
                    continue;
                }

                $placeholders   = implode(',', array_fill(0, count($value), $this->getPlaceholderType($column)));
                $whereClauses[] = "{$column} IN ({$placeholders})";
                $params         = array_merge($params, array_values($value));
            } else {
                $whereClauses[] = "{$column} = {$this->getPlaceholderType($column)}";
                $params[]       = $value;
            }
        }

        // امنیت: مرتب‌سازی هم باید از ستون‌های مجاز باشد
        if (!in_array($orderBy, self::ALLOWED_FILTER_COLUMNS, true)) {
            $orderBy = 'round_number';
        }
        $order = strtoupper($order) === 'ASC' ? 'ASC' : 'DESC';

        $whereSql = !empty($whereClauses) ? 'WHERE ' . implode(' AND ', $whereClauses) : '';

        $sql = "SELECT * FROM {$table} {$whereSql} ORDER BY {$orderBy} {$order}";

        if (!empty($params)) {
            $sql = $wpdb->prepare($sql, $params);
        }

        return $wpdb->get_results($sql);
    }

    /**
     * نوع placeholder مناسب برای هر ستون را برمی‌گرداند (%d برای عددی، %s برای رشته‌ای).
     *
     * @param string $column
     * @return string
     */
    private function getPlaceholderType(string $column): string
    {
        $integerColumns = ['id', 'match_id', 'round_number', 'position', 'team_id', 'player_id', 'game_id'];

        return in_array($column, $integerColumns, true) ? '%d' : '%s';
    }

}
