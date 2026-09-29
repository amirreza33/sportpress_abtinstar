<!-- wordpress_admin_panel/register_players_form.php -->
<?php
$notices      = $data["notices"];
$matches      = $data["matches"];
$match_types  = $data["match_types"] ?? [];
$players      = $data["players"];
$teams        = $data["teams"] ?? [];
$players_json = $data["players_json"];
$teams_json   = $data["teams_json"] ?? '[]';
$max_players  = $data["max_players"];
?>
<div class="wrap">
    <h1>ثبت نام بازیکنان / تیم‌ها برای مسابقه</h1>
    <?php echo $notices; ?>
    <form method="post" action="">
        <?php wp_nonce_field('register_players_nonce', 'register_nonce'); ?>
        <input type="hidden" name="action" value="register_players">

        <table class="form-table">
            <!-- انتخاب مسابقه -->
            <tr>
                <th><label for="match_id">مسابقه</label></th>
                <td>
                    <select name="match_id" id="match_id" required>
                        <option value="">انتخاب مسابقه...</option>
                        <?php foreach ($matches as $match): ?>
                            <option
                                    value="<?php echo esc_attr($match->ID); ?>"
                                    data-type="<?php echo esc_attr($match_types[$match->ID] ?? ''); ?>"
                            >
                                <?php echo esc_html($match->post_title); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p class="description">مسابقه مورد نظر را انتخاب کنید.</p>
                </td>
            </tr>

            <!-- ۱۰ ردیف بازیکن -->
            <?php for ($i = 1; $i <= $max_players; $i++): ?>
                <tr class="player-row" style="">
                    <th><label for="player_id_<?php echo $i; ?>">بازیکن <?php echo $i; ?></label></th>
                    <td>
                        <select name="player_ids[]" id="player_id_<?php echo $i; ?>" class="select2-player regular-text input">
                            <option value="">انتخاب بازیکن...</option>
                            <?php foreach ($players as $user): ?>
                                <option value="<?php echo esc_attr($user->ID); ?>">
                                    <?php echo esc_html($user->display_name . ' (' . $user->user_login . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">بازیکن مورد نظر را انتخاب کنید.</p>
                    </td>
                </tr>
            <?php endfor; ?>

            <!-- ۱۰ ردیف تیم (مخفی به‌صورت پیش‌فرض) -->
            <?php for ($i = 1; $i <= $max_players; $i++): ?>
                <tr class="team-row" style="display: none;">
                    <th><label for="team_id_<?php echo $i; ?>">تیم <?php echo $i; ?></label></th>
                    <td>
                        <select name="team_ids[]" id="team_id_<?php echo $i; ?>" class="select2-team regular-text input">
                            <option value="">انتخاب تیم...</option>
                            <?php foreach ($teams as $team): ?>
                                <option value="<?php echo esc_attr($team->ID); ?>">
                                    <?php echo esc_html($team->post_title); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">تیم مورد نظر را انتخاب کنید.</p>
                    </td>
                </tr>
            <?php endfor; ?>
        </table>

        <p class="submit">
            <input type="submit" class="button-primary" value="ثبت نام" />
        </p>
    </form>

    <script type="text/javascript">
        jQuery(document).ready(function($) {
            if (typeof $.fn.select2 === 'undefined') {
                console.warn('Select2 not loaded.');
                return;
            }

            var playersData = <?php echo $players_json; ?>;
            var teamsData   = <?php echo $teams_json; ?>;

            // Init Select2 بازیکنان
            $('.select2-player').each(function() {
                $(this).select2({
                    data: playersData,
                    placeholder: 'انتخاب بازیکن...',
                    allowClear: true,
                    width: '100%',
                    dir: $('html').attr('dir') || 'ltr',
                    language: {
                        noResults: function() { return "هیچ بازیکنی یافت نشد."; },
                        searching: function() { return "در حال جستجو..."; }
                    }
                });
            });

            // Init Select2 تیم‌ها
            $('.select2-team').each(function() {
                $(this).select2({
                    data: teamsData,
                    placeholder: 'انتخاب تیم...',
                    allowClear: true,
                    width: '100%',
                    dir: $('html').attr('dir') || 'ltr',
                    language: {
                        noResults: function() { return "هیچ تیمی یافت نشد."; },
                        searching: function() { return "در حال جستجو..."; }
                    }
                });
            });

            // سوییچ بین بازیکن/تیم بر اساس نوع مسابقه
            var $matchSelect = $('#match_id');
            var $playerRows  = $('.player-row');
            var $teamRows    = $('.team-row');

            function toggleByMatchType() {
                var selectedOption = $matchSelect.find('option:selected');
                var type = selectedOption.data('type') || '';
                var isTeam = (type === 'teamEvent' || type === 'leagueTeam');

                if (isTeam) {
                    $playerRows.hide();
                    $teamRows.show();
                    // پاک کردن مقادیر بازیکن‌ها برای جلوگیری از ارسال ناخواسته
                    $playerRows.find('select').val(null).trigger('change');
                } else {
                    $teamRows.hide();
                    $playerRows.show();
                    // پاک کردن مقادیر تیم‌ها
                    $teamRows.find('select').val(null).trigger('change');
                }
            }

            $matchSelect.on('change', toggleByMatchType);
            toggleByMatchType(); // برای وضعیت اولیه
        });
    </script>
</div>