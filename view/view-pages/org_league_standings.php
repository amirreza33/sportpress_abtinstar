<?php
$match_id       = $data['match_id'];
$rankings       = $data['rankings'] ?? [];
$is_complete    = $data['is_complete'] ?? false;
$champion_name  = $data['champion_name'] ?? '';
$display_notice = $data['display_notice'];
?>

<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>assets/css/custom/general-panel.css">

<div class="container mt-4">
    <h3 class="mb-4">
        📊 جدول رده‌بندی لیگ - مسابقه شماره <?= htmlspecialchars($match_id) ?>
    </h3>

    <?= $display_notice ?>

    <?php if ($is_complete && $champion_name): ?>
        <div class="alert alert-success">
            🏆 <strong>قهرمان لیگ: <?= htmlspecialchars($champion_name) ?></strong>
        </div>
    <?php elseif ($is_complete): ?>
        <div class="alert alert-success">✅ لیگ به پایان رسیده است.</div>
    <?php else: ?>
        <div class="alert alert-info">⏳ لیگ در جریان است. نتایج بعد از هر بازی به‌روز می‌شوند.</div>
    <?php endif; ?>

    <?php if (empty($rankings)): ?>
        <div class="alert alert-warning">هنوز هیچ بازی‌ای در این لیگ به پایان نرسیده است.</div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="table table-bordered table-striped">
                <thead class="table-dark">
                <tr>
                    <th style="width: 60px;">رتبه</th>
                    <th>بازیکن / تیم</th>
                    <th style="width: 80px;">بازی</th>
                    <th style="width: 80px;">برد</th>
                    <th style="width: 80px;">باخت</th>
                    <th style="width: 100px;">امتیاز</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($rankings as $rank): ?>
                    <tr <?= ((int) $rank['rank'] === 1) ? 'class="table-warning"' : '' ?>>
                        <td><strong><?= (int) $rank['rank'] ?></strong></td>
                        <td>
                            <?php if (!empty($rank['avatar_url'])): ?>
                                <img src="<?= esc_url($rank['avatar_url']) ?>"
                                     style="width:30px;height:30px;border-radius:50%;vertical-align:middle;margin-left:5px;">
                            <?php endif; ?>
                            <?= htmlspecialchars($rank['name']) ?>
                        </td>
                        <td><?= (int) $rank['games_played'] ?></td>
                        <td><?= (int) $rank['wins'] ?></td>
                        <td><?= (int) $rank['losses'] ?></td>
                        <td><strong><?= number_format($rank['score']) ?></strong></td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    <?php endif; ?>

    <div class="mt-3">
        <a href="<?= \AsInc\Helper::route('addMatch') ?>" class="btn btn-secondary">
            بازگشت به مدیریت مسابقات
        </a>
    </div>
</div>