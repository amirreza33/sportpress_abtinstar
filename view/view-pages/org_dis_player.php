<?php
$controller = new \App\controller\orgDisPlayer();
/** @var array $players */
/** @var string|null $match_status */
/** @var string $status_label */
/** @var string $match_title */
/** @var bool $validation */

$players = $data["players"];
$match_status = $data["match_status"];
$status_label = $data["status_label"];
$match_title = $data["match_title"];
$validation = $data["validation"];
?>

<div class="container mt-4">
    <h2>بازیکنان ثبت نام شده در مسابقه: <?php echo htmlspecialchars($match_title); ?></h2>

    <form action="" method="POST" >
        <a href="<?= $data["match_start_link"] ?>" class="btn btn-primary"  ><?= $data["match_start_link_lable"] ?></a>
    </form>

    <br>
    <?php echo $data["display_notice"]; ?>

    <?php if (!$validation): ?>

    <?php else: ?>
        <?php if (empty($players)): ?>
            <div class="alert alert-info mt-3">هیچ بازیکنی در این مسابقه ثبت نام نکرده است.</div>
        <?php else: ?>
            <table class="table table-bordered mt-3">
                <thead>
                <tr>
                    <th>نام بازیکن</th>
                    <th>پرداخت کرده است؟</th>
                    <th>وضعیت بازیکن</th>
                    <th>عملیات</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($players as $player): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($player['name']); ?></td>
                        <td><?php echo $player['paid']; ?></td>
                        <td><?php echo $player['verify']; ?></td>
                        <td>
                            <form method="post" action="" style="display:inline-block;">
                                <input type="hidden" name="post_id" value="<?php echo intval($player['post_id']); ?>">
                                <button type="submit" name="action" value="accept" class="btn btn-sm btn-success">تایید</button>
                            </form>
                            <form method="post" style="display:inline-block;">
                                <input type="hidden" name="post_id" value="<?php echo intval($player['post_id']); ?>">
                                <button type="submit" name="action" value="reject" class="btn btn-sm btn-danger">رد</button>
                            </form>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php endif; ?>
    <?php endif; ?>
</div>
