<?php

namespace App\inc\Repository;

class Round1MatchesRepository
{

    private $table;
    private $wpdb;

    public function __construct() {
        global $wpdb;
        $this->wpdb = $wpdb;
        $this->table = $wpdb->prefix . 'mo_round1_matches';
    }

    public function getMatchesByIdsAndTop3Rounds(array $match_ids): array {

        if (empty($match_ids)) {
            return [];
        }




    }
}