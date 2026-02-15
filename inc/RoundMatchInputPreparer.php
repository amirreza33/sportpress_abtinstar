<?php

namespace App\inc;

class RoundMatchInputPreparer
{
    /**
     * آماده‌سازی داده‌ها برای پاس دادن به مدل round_match
     *
     * @param array $data داده‌های ورودی
     * @return array ['params' => [...], 'whereConditions' => [...]]
     */
    public function prepareData(array $data): array
    {
        if (isset($data['match_id']) && $data['match_id'] !== null) {
            $params[]          = $data['match_id'];
            $whereConditions[] = "match_id = %d";
        }

        if (isset($data['table_type']) && $data['table_type'] !== null) {
            $params[]          = $data['table_type'];
            $whereConditions[] = "table_type = %s";
        }

        if (isset($data['round_number']) && $data['round_number'] !== null) {
            $params[] = $data['round_number'];
            $whereConditions[] = "round_number = %d";
        }

        if (isset($data['position']) && $data['position'] !== null) {
            $params[] = $data['position'];
            $whereConditions[] = "position = %d";
        }

        if ((isset($data['teamId']) && $data['teamId'] !== null) ||
            (isset($data['playerId']) && $data['playerId'] !== null)) {

            $playerConditions = [];

            if (!empty($data['teamId'])) {
                $playerConditions[] = "team_id = %d";
                $params[] = $data['teamId'];
            }

            if (!empty($data['playerId'])) {
                $playerConditions[] = "player_id = %d";
                $params[] = $data['playerId'];
            }

            if (!empty($playerConditions)) {
                $whereConditions[] = "(" . implode(" OR ", $playerConditions) . ")";
            }
        }

        return [
            'params'          => $params,
            'whereConditions' => $whereConditions
        ];
    }

    public function buildMetaQuery(array $data): array
    {
        $meta_query      = [
            'relation'   => 'AND',
        ];
        if (isset($data['matchId']) and !is_null($data['matchId']))
        {
            $meta_query[]       =  [
                'key' => 'match_id',
                'value' => $data['matchId'],
                'compare' => '=',
                'type' => 'NUMERIC',
            ];
        }
        if (isset($data['round_number']) and !is_null($data['round_number']))
        {
            $meta_query[]       =  [
                'key' => 'round_number',
                'value' => $data['round_number'],
                'compare' => '=',
                'type' => 'NUMERIC',
            ];
        }
        if (isset($data['table_type']) and !is_null($data['table_type']))
        {
            $meta_query[]       =  [
                'key' => 'table_type',
                'value' => $data['table_type'],
                'compare' => '='
            ];
        }
        if ((isset($data['position']) and !is_null($data['position'])))
        {
            $meta_query[] = [
                'relation' => 'OR',
                [
                    'key' => 'position_1',
                    'value' => $data['position'],
                    'compare' => '=',
                    'type' => 'NUMERIC',
                ],
                [
                    'key' => 'position_2',
                    'value' => $data['position'],
                    'compare' => '=',
                    'type' => 'NUMERIC',
                ],
            ];
        }
        if (isset($data['game_id']) and !is_null($data['game_id']))
        {
            $meta_query[]   = [
                'key'       => 'game_id',
                'value'     => $data['game_id'],
                'compare'   => '=',
                'type'      => 'NUMERIC',
            ];
        }
        return $meta_query;
    }
}
