<?php

namespace App\inc\Helper;

use App\model\mo_automatic_match_time;

class GameSchedulesHelper
{
    public $model;
    public function __construct()
    {
        $this->model = new mo_automatic_match_time();
    }
    public function getAllByMatchIds(array $matchIds): array
    {

        $results = $this->model->getDataByMatchIDs($matchIds);

        // گروه‌بندی بر اساس match_id تا سرچ توی PHP راحت باشه
        $grouped = [];
        foreach ($results as &$r) {
            $r['start_date_timestamp'] = $r['start_date'];
            $r['end_date_timestamp']   = $r['end_date'];

            $r['start_date_format'] = jdate('d F Y ', $r['start_date']);
            $r['start_time_format'] = jdate('H:i', $r['start_date']);
            $r['end_date_format']   = jdate('d F Y - H:i', $r['end_date']);

            $r['start_date'] = jdate('Y/m/d H:i:s', $r['start_date']);
            $r['end_date']   = jdate('Y/m/d H:i:s', $r['end_date']);

            $grouped[$r['match_id']][] = $r;
        }

        return $grouped;
    }
}