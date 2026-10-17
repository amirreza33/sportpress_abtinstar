<?php

namespace AsInc;

class TeamPlayersMetaBox
{
    public function __construct()
    {
        add_action('add_meta_boxes', [$this, 'add_meta_box']);
        add_action('save_post_mo_team', [$this, 'save_players']);
        add_action('admin_enqueue_scripts', [$this, 'enqueue_assets']);
    }

    /**
     * افزودن متاباکس به mo_team
     */
    public function add_meta_box(): void
    {
        add_meta_box(
            'mo_team_players',
            'بازیکنان تیم',
            [$this, 'render_meta_box'],
            'mo_team',
            'normal',
            'high'
        );
    }

    /**
     * رندر متاباکس
     */
    public function render_meta_box($post): void
    {
        wp_nonce_field('save_team_players', 'team_players_nonce');

        // گرفتن بازیکنان فعلی
        $current_players = $this->get_team_players($post->ID);

        // گرفتن همه‌ی کاربران mo_player
        $all_players = get_users([
            'role'    => 'mo_player',
            'orderby' => 'display_name',
            'order'   => 'ASC',
            'number'  => -1,
        ]);

        // ساخت لیست JSON برای Select2
        $players_for_select2 = [];
        foreach ($all_players as $u) {
            $players_for_select2[] = [
                'id'   => (int) $u->ID,
                'text' => $u->display_name . ' (' . $u->user_login . ')',
            ];
        }
        ?>
        <div id="mo-team-players-wrapper">
            <div style="margin-bottom: 15px;">
                <label for="mo_team_player_select" style="display:block; font-weight:bold; margin-bottom:5px;">
                    افزودن بازیکن به تیم
                </label>
                <select id="mo_team_player_select" style="width: 70%;"></select>
                <button type="button" id="mo_add_player_btn" class="button button-primary" style="margin-right: 5px;">
                    ➕ افزودن به تیم
                </button>
            </div>

            <div>
                <label style="display:block; font-weight:bold; margin-bottom:5px;">
                    بازیکنان فعلی تیم
                </label>
                <div id="mo-team-players-list" style="border: 1px solid #ddd; padding: 10px; min-height: 50px; background: #f9f9f9;">
                    <?php if (empty($current_players)): ?>
                        <p id="mo_no_players_msg" style="color: #999; margin: 0;">هنوز بازیکنی به این تیم اضافه نشده است.</p>
                    <?php else: ?>
                        <?php foreach ($current_players as $player): ?>
                            <div class="mo-team-player-row" data-user-id="<?= esc_attr($player['user_id']) ?>" style="padding: 5px; background: #fff; margin-bottom: 5px; border-radius: 3px; display: flex; justify-content: space-between; align-items: center;">
                                <span><?= esc_html($player['display_name']) ?> (<?= esc_html($player['user_login']) ?>)</span>
                                <button type="button" class="mo-remove-player-btn button button-link-delete" style="color: red;">
                                    ✖ حذف
                                </button>
                                <input type="hidden" name="team_player_ids[]" value="<?= esc_attr($player['user_id']) ?>">
                            </div>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <script type="text/javascript">
            var moAllPlayers = <?= wp_json_encode($players_for_select2, JSON_UNESCAPED_UNICODE) ?>;
        </script>
        <?php
    }

    /**
     * ذخیره بازیکنان
     */
    public function save_players($post_id): void
    {
        // چک‌های امنیتی
        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;
        if (!isset($_POST['team_players_nonce'])) return;
        if (!wp_verify_nonce($_POST['team_players_nonce'], 'save_team_players')) return;
        if (!current_user_can('edit_post', $post_id)) return;

        // گرفتن بازیکنان ارسالی
        $player_ids = isset($_POST['team_player_ids']) && is_array($_POST['team_player_ids'])
            ? array_map('intval', $_POST['team_player_ids'])
            : [];

        // حذف تکراری‌ها
        $player_ids = array_values(array_unique(array_filter($player_ids)));

        // پاک کردن متاهای قبلی (بدون زیرخط)
        $i = 1;
        while (get_post_meta($post_id, "team_player_{$i}", true)) {
            delete_post_meta($post_id, "team_player_{$i}");
            $i++;
        }

        // ذخیره‌ی جدیدها به‌صورت پیوسته (بدون زیرخط)
        $i = 1;
        foreach ($player_ids as $uid) {
            update_post_meta($post_id, "team_player_{$i}", $uid);
            $i++;
        }
    }

    /**
     * گرفتن بازیکنان تیم
     */
    public function get_team_players(int $team_id): array
    {
        $players = [];
        $i = 1;

        while (true) {
            $uid = get_post_meta($team_id, "team_player_{$i}", true);
            if (empty($uid)) break;

            $user = get_userdata((int) $uid);
            if ($user) {
                $players[] = [
                    'user_id'      => (int) $user->ID,
                    'display_name' => $user->display_name,
                    'user_login'   => $user->user_login,
                ];
            }
            $i++;
        }

        return $players;
    }

    /**
     * لود CSS/JS ادمین
     */
    public function enqueue_assets($hook): void
    {
        if (!in_array($hook, ['post.php', 'post-new.php'])) {
            return;
        }

        global $post;
        if (!$post || $post->post_type !== 'mo_team') {
            return;
        }

        // Select2 از CDN (همون‌طور که در PostType.php استفاده شده)
        //wp_enqueue_style('select2-team', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css', [], '4.1.0');
        //wp_enqueue_script('select2-team', 'https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js', ['jquery'], '4.1.0', true);

        // JS سفارشی در footer
        //add_action('admin_footer', [$this, 'render_inline_js']);
    }

    /**
     * JS سفارشی
     */
    public function render_inline_js(): void
    {
        ?>
        <script type="text/javascript">
            jQuery(function ($) {
                if (typeof moAllPlayers === 'undefined') return;

                var allPlayers = moAllPlayers;
                var $select = $('#mo_team_player_select');
                var $list   = $('#mo-team-players-list');

                // Select2
                $select.select2({
                    data: allPlayers,
                    placeholder: 'جستجوی بازیکن...',
                    allowClear: true,
                    width: '100%',
                    dir: 'rtl',
                    language: {
                        noResults: function() { return 'بازیکنی یافت نشد'; },
                        searching: function() { return 'در حال جستجو...'; }
                    }
                });

                // افزودن بازیکن
                $('#mo_add_player_btn').on('click', function () {
                    var userId = parseInt($select.val());
                    if (!userId) {
                        alert('لطفاً یک بازیکن انتخاب کنید.');
                        return;
                    }

                    // چک تکراری
                    if ($list.find('.mo-team-player-row[data-user-id="' + userId + '"]').length > 0) {
                        alert('این بازیکن قبلاً به تیم اضافه شده است.');
                        return;
                    }

                    // پیدا کردن نام
                    var playerObj = allPlayers.find(function (p) { return p.id === userId; });
                    var playerName = playerObj ? playerObj.text : ('کاربر #' + userId);

                    // حذف پیام «هیچ بازیکنی»
                    $('#mo_no_players_msg').remove();

                    // اضافه کردن ردیف
                    var $row = $(
                        '<div class="mo-team-player-row" data-user-id="' + userId + '" style="padding: 5px; background: #fff; margin-bottom: 5px; border-radius: 3px; display: flex; justify-content: space-between; align-items: center;">' +
                        '<span>' + playerName + '</span>' +
                        '<button type="button" class="mo-remove-player-btn button button-link-delete" style="color: red;">✖ حذف</button>' +
                        '<input type="hidden" name="team_player_ids[]" value="' + userId + '">' +
                        '</div>'
                    );
                    $list.append($row);

                    // پاک کردن select
                    $select.val(null).trigger('change');
                });

                // حذف بازیکن
                $(document).on('click', '.mo-remove-player-btn', function () {
                    $(this).closest('.mo-team-player-row').remove();

                    // اگه لیست خالی شد، پیام «هیچ بازیکنی» رو نشون بده
                    if ($list.find('.mo-team-player-row').length === 0) {
                        $list.append('<p id="mo_no_players_msg" style="color: #999; margin: 0;">هنوز بازیکنی به این تیم اضافه نشده است.</p>');
                    }
                });
            });
        </script>
        <?php
    }
}