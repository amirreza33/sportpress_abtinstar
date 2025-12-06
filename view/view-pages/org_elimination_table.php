<?php

$controller = new \App\controller\org_elimination_table();
$matchId = $data['match_id'] ?? 0; // شناسه مسابقه را از داده‌ها بگیرید

if ($matchId) {
    $data_rounds_real = $controller->getEliminationData($matchId);

} else {
    $data_rounds_real = [
        "winners_tabel" => [
            "round_1" => [1, 2, 3, 4, 5, 6, 7, 8,9,10,11,12,13,14,15,16],
            "round_2" => [1, 2, 3, 4,5,6,7,8],
            "round_3" => [1, 2,3,4],
            "round_4" => [1,2],
            "round_5" => [1],
        ],
        "losers_tabel" => [
            "round_1" => [1, 2, 3, 4, 5, 6, 7, 8],
            "round_2" => [1, 2, 3, 4,5,6,7,8],
            "round_3" => [1, 2,3,4],
            "round_4" => [1,2],
            "round_5" => [1],
        ]
    ];
}




?>

<div class="container mt-4">
    <?= $data["display_notice"] ?? '' ?>
    <?php var_dump($data_rounds_real['winners_final']); $controller->create_elimination_table($data_rounds_real, "single"); ?>
    <?php $controller->create_elimination_loser_table($data_rounds_real, "single"); ?>
</div>
