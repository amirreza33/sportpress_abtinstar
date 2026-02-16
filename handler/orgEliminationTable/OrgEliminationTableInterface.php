<?php

namespace App\handler\orgEliminationTable;

interface OrgEliminationTableInterface
{
    public function handle(): void;
    public function index_create_table();
    public function getEliminationData(int $matchId, string $knockout_type, string $table_type = 'winner');
}