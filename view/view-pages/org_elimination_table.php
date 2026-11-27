<?php

$controller = new \App\controller\org_elimination_table();
$matchId = $data['match_id'] ?? 0; // شناسه مسابقه را از داده‌ها بگیرید
$matchPost = $matchId ? get_post((int) $matchId) : null;
$matchTitle = $matchPost ? get_the_title($matchPost) : '';
$knockoutType = $matchId ? (string) get_post_meta((int) $matchId, 'knockout_table_type', true) : '';
$knockoutLabels = [
    'Knockout' => 'تک حذفی',
    'doubleElimination' => 'دو حذفی',
    'doubleEliminationGroup' => 'دو حذفی گروهی',
];
$knockoutLabel = $knockoutLabels[$knockoutType] ?? 'نامشخص';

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

$hasWinnerBracket = !empty($data_rounds_real['winners_tabel']['round_1'])
    && is_array($data_rounds_real['winners_tabel']['round_1']);
$hasLoserBracket = !empty($data_rounds_real['losers_tabel']['round_1'])
    && is_array($data_rounds_real['losers_tabel']['round_1']);



?>

<div class="container mt-4">
    <?= $data["display_notice"] ?? '' ?>
    <?php if ($matchTitle !== '') : ?>
        <div class="mb-4 text-center" dir="rtl">
            <h1 class="mb-2"><?php echo esc_html($matchTitle); ?></h1>
            <div class="text-muted">نوع جدول: <?php echo esc_html($knockoutLabel); ?></div>
        </div>
    <?php endif; ?>
    <?php $isDoubleElimination = in_array($knockoutType, ['doubleElimination', 'doubleEliminationGroup'], true); ?>
    <?php $renderType = $isDoubleElimination ? 'duble' : 'single'; ?>
    <?php if ($hasWinnerBracket) : ?>
        <?php $controller->create_elimination_table($data_rounds_real, $renderType); ?>
    <?php endif; ?>
    <?php if ($isDoubleElimination && $hasLoserBracket) : ?>
        <?php $controller->create_elimination_loser_table($data_rounds_real, $renderType); ?>
    <?php endif; ?>
</div>
