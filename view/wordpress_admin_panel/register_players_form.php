<!-- wordpress_admin_panel/register_players_form.php -->
<?php
$notices = $data["notices"];
$matches = $data["matches"]; // فیلتر شده در controller
$players = $data["players"]; // fallback برای select معمولی (اگر JS لود نشود)
$players_json = $data["players_json"]; // JSON امن برای Select2
$max_players = $data["max_players"];
?>
<div class="wrap">
    <h1> ثبت نام بازیکنان برای مسابقه </h1>
    <?php echo $notices; // نمایش notice ها ?>
    <form method="post" action="">
        <?php wp_nonce_field('register_players_nonce', 'register_nonce'); ?>
        <input type="hidden" name="action" value="register_players">

        <!-- انتخاب مسابقه -->
        <table class="form-table">
            <tr>
                <th><label for="match_id">مسابقه</label></th>
                <td>
                    <select name="match_id" id="match_id" required>
                        <option value="">انتخاب مسابقه...</option>
                        <?php foreach ($matches as $match): ?>
                            <option value="<?php echo esc_attr($match->ID); ?>"><?php echo esc_html($match->post_title); ?></option>
                        <?php endforeach; ?>
                    </select>
                    <p class="description">مسابقه مورد نظر را انتخاب کنید.</p>
                </td>
            </tr>

            <!-- 10 فیلد select برای بازیکنان (نقش player) با Select2 -->
            <?php for ($i = 1; $i <= $max_players; $i++): ?>
                <tr style="">
                    <th><label for="player_id_<?php echo $i; ?>">بازیکن <?php echo $i; ?></label></th>
                    <td>
                        <select name="player_ids[]" id="player_id_<?php echo $i; ?>" class="select2-player regular-text input" >
                            <option value="">انتخاب بازیکن...</option>
                            <?php foreach ($players as $user): ?>
                                <option value="<?php echo esc_attr($user->ID); ?>">
                                    <?php echo esc_html($user->display_name . ' (' . $user->user_login . ')'); ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                        <p class="description">بازیکن مورد نظر را از لیست (نقش player) انتخاب کنید. می‌توانید تایپ کنید و جستجو کنید.</p>
                    </td>
                </tr>
            <?php endfor; ?>
        </table>

        <p class="submit">
            <input type="submit" class="button-primary" value="ثبت نام بازیکنان" />
        </p>
    </form>

    <!-- JS برای Initialize Select2 (اصلاح‌شده برای رفع Syntax Error) -->
    <script type="text/javascript">
        jQuery(document).ready(function($) {
            // چک وجود Select2
            if (typeof $.fn.select2 === 'undefined') {
                console.warn('Select2 not loaded. Falling back to native select.');
                return;
            }

            // تعریف playersData جداگانه (برای جلوگیری از syntax error در inline)
            var playersData = <?php echo $players_json; ?>; // JSON امن از PHP
            console.log('Players Data Loaded:', playersData); // debug: چک JSON در console

            // Initialize Select2 برای همه selectهای بازیکن
            $('.select2-player').each(function() {
                $(this).select2({
                    data: playersData, // استفاده از var playersData
                    placeholder: 'انتخاب بازیکن...',
                    allowClear: true,
                    width: '100%', // full width
                    language: {
                        noResults: function() {
                            return "هیچ بازیکنی یافت نشد.";
                        },
                        searching: function() {
                            return "در حال جستجو...";
                        },
                        inputTooShort: function(args) {
                            return "لطفاً " + (args.minimum - args.input.length) + " کاراکتر بیشتر وارد کنید.";
                        }
                    },
                    // RTL support اگر لازم
                    dir: $('html').attr('dir') || 'ltr'
                });
            });

            // Event برای required (Select2 با required سازگار است)
            $('.select2-player').on('select2:select select2:clear', function() {
                // Trigger change برای validation
                $(this).trigger('change');
            });

            // Debug: اگر error، console.log
            if (typeof playersData === 'undefined' || !Array.isArray(playersData)) {
                console.error('Invalid playersData:', playersData);
            }
        });
    </script>
</div>
