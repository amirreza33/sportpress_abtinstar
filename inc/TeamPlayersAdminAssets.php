<?php

namespace AsInc;

class TeamPlayersAdminAssets
{
    public function __construct()
    {
        add_action('admin_enqueue_scripts', [$this, 'enqueue']);
    }

    public function enqueue($hook): void
    {
        // فقط توی post.php و post-new.php
        if (!in_array($hook, ['post.php', 'post-new.php'], true)) {
            return;
        }

        // چک نوع پست
        global $post, $typenow;
        $current_post_type = $typenow ?: ($_GET['post_type'] ?? ($post->post_type ?? ''));

        if ($current_post_type !== 'mo_team') {
            return;
        }

        // ============ Select2 CSS ============
        wp_enqueue_style(
            'select2-team-admin',
            'https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/css/select2.min.css',
            [],
            '4.1.0'
        );

        // ============ Select2 JS (وابسته به jquery) ============
        wp_enqueue_script(
            'select2-team-admin',
            'https://cdnjs.cloudflare.com/ajax/libs/select2/4.1.0-rc.0/js/select2.min.js',
            ['jquery'],
            '4.1.0',
            true
        );

        // ============ JS سفارشی inline ============
        // از window.addEventListener('load') استفاده می‌کنیم تا مطمئن شیم Select2 و moAllPlayers آماده‌ست
        $inline_js = "
        window.addEventListener('load', function() {
            if (typeof jQuery === 'undefined') {
                console.error('❌ jQuery لود نشده توی ادمین');
                return;
            }

            var \$ = jQuery;

            if (typeof \$.fn.select2 === 'undefined') {
                console.error('❌ Select2 لود نشده توی ادمین');
                return;
            }

            // اگه این متاباکس توی صفحه نیست، ادامه نده
            if (\$('#mo_team_player_select').length === 0) {
                return;
            }

            // ============ destroy اگر قبلاً init شده ============
            \$('#mo_team_player_select').each(function() {
                if (\$(this).hasClass('select2-hidden-accessible')) {
                    \$(this).select2('destroy');
                }
            });

            // ============ init Select2 ============
            \$('#mo_team_player_select').select2({
                data: (typeof moAllPlayers !== 'undefined') ? moAllPlayers : [],
                placeholder: 'جستجوی بازیکن...',
                allowClear: true,
                width: '100%',
                dir: 'rtl',
                language: {
                    noResults: function() { return 'بازیکنی یافت نشد'; },
                    searching: function() { return 'در حال جستجو...'; }
                }
            });

            // ============ event: افزودن به تیم ============
            // از off قبل از on برای جلوگیری از دوبار binding استفاده می‌کنیم
            \$('#mo_add_player_btn').off('click.moTeamAdd').on('click.moTeamAdd', function () {
                var \$select = \$('#mo_team_player_select');
                var \$list   = \$('#mo-team-players-list');
                var allPlayers = (typeof moAllPlayers !== 'undefined') ? moAllPlayers : [];

                var userId = parseInt(\$select.val());
                if (!userId) {
                    alert('لطفاً یک بازیکن انتخاب کنید.');
                    return;
                }

                // چک تکراری
                if (\$list.find('.mo-team-player-row[data-user-id=\"' + userId + '\"]').length > 0) {
                    alert('این بازیکن قبلاً به تیم اضافه شده است.');
                    return;
                }

                // پیدا کردن نام
                var playerObj  = allPlayers.find(function (p) { return p.id === userId; });
                var playerName = playerObj ? playerObj.text : ('کاربر #' + userId);

                // حذف پیام «هیچ بازیکنی»
                \$('#mo_no_players_msg').remove();

                // اضافه کردن ردیف
                var \$row = \$(
                    '<div class=\"mo-team-player-row\" data-user-id=\"' + userId + '\" style=\"padding: 5px; background: #fff; margin-bottom: 5px; border-radius: 3px; display: flex; justify-content: space-between; align-items: center;\">' +
                        '<span>' + playerName + '</span>' +
                        '<button type=\"button\" class=\"mo-remove-player-btn button button-link-delete\" style=\"color: red;\">✖ حذف</button>' +
                        '<input type=\"hidden\" name=\"team_player_ids[]\" value=\"' + userId + '\">' +
                    '</div>'
                );
                \$list.append(\$row);

                // پاک کردن select
                \$select.val(null).trigger('change');
            });

            // ============ event: حذف بازیکن ============
            \$(document).off('click.moTeamRemove', '.mo-remove-player-btn')
                       .on('click.moTeamRemove', '.mo-remove-player-btn', function () {
                var \$list = \$('#mo-team-players-list');
                \$(this).closest('.mo-team-player-row').remove();

                if (\$list.find('.mo-team-player-row').length === 0) {
                    \$list.append('<p id=\"mo_no_players_msg\" style=\"color: #999; margin: 0;\">هنوز بازیکنی به این تیم اضافه نشده است.</p>');
                }
            });

            console.log('✅ TeamPlayers admin initialized');
        });
        ";

        wp_add_inline_script('select2-team-admin', $inline_js);
    }
}