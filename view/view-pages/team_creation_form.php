<?php
// ورودی‌ها:
// $players : آرایه بازیکنان ثبت شده به صورت [id => name]
// $team_count : تعداد تیم‌ها
// $match_id : شناسه مسابقه
// $savedTeams : آرایه داده‌های ذخیره شده قبلی (از دیتابیس یا ارسال فرم) - اختیاری

$players = $data["players"];
$team_count = $data["team_count"];
$match_id = $data["match_id"];
$savedTeams = $data["savedTeams"] ?? []; // آرایه داده‌های ذخیره شده قبلی
// داده‌های ارسال شده فرم (POST) برای اولویت بالاتر
$postNames = $_POST['name'] ?? [];
$postTeams = $_POST['teams'] ?? [];
?>

<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />

<div class="container mt-4">
    <h3 class="mb-4">ایجاد تیم‌ها برای مسابقه شماره <?= htmlspecialchars($match_id) ?></h3>
    <?php echo $data["display_notice"]; ?>
    <form method="post" id="team-creation-form" action="">
        <input type="hidden" name="match_id" value="<?= htmlspecialchars($match_id) ?>" />
        <div class="row">
            <div class="col-lg-6">
                <div class="form-group" >
                    <button class="form-control btn btn-danger" type="submit" name="go_to_create_table_for_team">رفتن به مرحله بعد</button>
                </div>
            </div>
        </div>

        <div class="row">
            <?php for ($teamIndex = 1; $teamIndex <= $team_count; $teamIndex++): ?>
                <?php
                // تعیین مقدار نام تیم: اولویت با داده ارسال شده فرم، سپس داده ذخیره شده در دیتابیس
                $teamNameValue = '';
                if (isset($postNames[$teamIndex])) {
                    $teamNameValue = $postNames[$teamIndex];
                } elseif (isset($savedTeams[$teamIndex]['team_name'])) {
                    $teamNameValue = $savedTeams[$teamIndex]['team_name'];
                }

                // تعیین مقدار بازیکن اول و دوم: اولویت با داده ارسال شده فرم، سپس داده ذخیره شده در دیتابیس
                $player1Selected = '';
                $player2Selected = '';
                if (isset($postTeams[$teamIndex][0])) {
                    $player1Selected = $postTeams[$teamIndex][0];
                } elseif (isset($savedTeams[$teamIndex]['member_id_1'])) {
                    $player1Selected = $savedTeams[$teamIndex]['member_id_1'];
                }

                if (isset($postTeams[$teamIndex][1])) {
                    $player2Selected = $postTeams[$teamIndex][1];
                } elseif (isset($savedTeams[$teamIndex]['member_id_2'])) {
                    $player2Selected = $savedTeams[$teamIndex]['member_id_2'];
                }
                ?>
                <div class="col-md-6 mb-4">
                    <div class="card border-primary">
                        <div class="card-header bg-primary text-white">
                            تیم شماره <?= $teamIndex ?>
                        </div>
                        <div class="card-body">
                            <div class="form-group">
                                <label for="team_<?= $teamIndex ?>_player1_name">نام تیم</label>
                                <input type="text" class="form-control" name="name[<?= $teamIndex ?>]" id="team_<?= $teamIndex ?>_player1_name"
                                       value="<?= htmlspecialchars($teamNameValue) ?>" />
                            </div>
                            <div class="form-group">
                                <label for="team_<?= $teamIndex ?>_player1">بازیکن اول</label>
                                <select class="form-control player-select select2" name="teams[<?= $teamIndex ?>][0]" id="team_<?= $teamIndex ?>_player1" >
                                    <option value="">انتخاب بازیکن</option>
                                    <?php foreach ($players as $player): ?>
                                        <option value="<?= htmlspecialchars($player["post_id"]) ?>"
                                            <?= ($player1Selected == $player["post_id"]) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($player["name"]) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="team_<?= $teamIndex ?>_player2">بازیکن دوم</label>
                                <select class="form-control player-select select2" name="teams[<?= $teamIndex ?>][1]" id="team_<?= $teamIndex ?>_player2" >
                                    <option value="">انتخاب بازیکن</option>
                                    <?php foreach ($players as $player): ?>
                                        <option value="<?= htmlspecialchars($player["post_id"]) ?>"
                                            <?= ($player2Selected == $player["post_id"]) ? 'selected' : '' ?>>
                                            <?= htmlspecialchars($player["name"]) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <button type="submit" name="save_team" value="<?= $teamIndex ?>" class="btn btn-success btn-block">ذخیره تیم ها </button>
                        </div>
                    </div>
                </div>
            <?php endfor; ?>
        </div>
    </form>
</div>

<script>
    jQuery(document).ready(function($) {
        // جلوگیری از انتخاب بازیکن تکراری در کل فرم
        $('.player-select').on('change', function() {
            var selected = {};
            var duplicate = false;

            $('.player-select').each(function() {
                var val = $(this).val();
                if(val) {
                    if(selected[val]) {
                        duplicate = true;
                        return false; // break
                    }
                    selected[val] = true;
                }
            });

            if(duplicate) {
                alert('هر بازیکن فقط می‌تواند در یک تیم حضور داشته باشد.');
                $(this).val('');
            }
        });
    });
</script>
