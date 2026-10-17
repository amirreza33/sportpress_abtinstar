<?php
$option_component  = new \App\inc\Frontend\Components\OptionComponent();
?>
<link href="<?php echo AS_DIR_VIEW_URL ?>assets/css/select2.min.css" rel="stylesheet" />
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>
<link href="<?php echo AS_DIR_VIEW_URL ?>assets/css/custom/option.css" rel="stylesheet">
<form action="" method="post">
    <p>
        تنظیمات افزونه اسپرت پرس
    </p>
    <label for="mo_test_a_id">مرچنت کد زرین پال:</label>
    <input type="text" name="AS_zarinpal_merchent" value="<?= get_option('AS_zarinpal_merchent') ?>">

    <br><br>

    <label for="mo_test_b_id">توضیحات کارت به کارت:</label>
    <input type="text" name="cart_to_cart_des" value="<?php echo get_option('AS_zarinpal_merchent')?get_option('AS_zarinpal_merchent') : "واریز کنید به شماره کارت اعلامی در تنظیمات" ?>">

    <br><br>

    <label for="mo_test_c_id">انتخاب آزمون ج:</label>
    <select name="mo_test_c_id" id="mo_test_c_id">
        <option value="">انتخاب کنید...</option>
        <?php foreach($this->tests_list as $id => $title): ?>
            <option value="<?php echo $id; ?>" <?php selected(get_option('mo_test_c_id'), $id); ?>>
                <?php echo esc_html($title); ?>
            </option>
        <?php endforeach; ?>
    </select>
    <br><br>

    <p class="submit">
        <input type="submit" name="submit" id="submit" class="button button-primary" value="ذخیرهٔ تغییرات">
    </p>
</form>

<br><br>
<div class="row">
    <section class="col-lg-12">
        <?php echo $data["display_notice"]; ?>
    </section>
</div>
<form action="" method="post">
    <label for="sms-panel">پنل پیامک خود را انتخاب کنید</label>
    <select name="AS-sms-panel">
        <option value="">انتخاب کنید...</option>
        <option value="meli_payamak" <?php if (!is_null($data['sms-panel']) && $data['sms-panel'] == 'meli_payamak'){ ?> selected <?php } ?>>
            ملی پیامک
        </option>
    </select>
    <br><br>

    <label for="sms-panel-username">وارد کردن نام کاربری پنل پیامک</label>
    <input type="text" name="AS-sms-panel-username" value="<?php if (!is_null($data['sms-user-name'])){ echo $data['sms-user-name']; } ?>">
    <br><br>
    <label for="sms-panel-password">وارد کردن رمز عبور پنل پیامک</label>
    <input type="text" name="AS-sms-panel-password" value="<?php if (!is_null($data['sms-password'])){ echo $data['sms-password']; } ?>">

    <br><br><br><br>
    <div x-data="{ show: <?php echo !empty($data['options']['successful-registration-in-site']['status']) ? $data['options']['successful-registration-in-site']['status'] : 'false'; ?> }">
        <label for="successful-registration-in-site">ارسال پیامک بعد از ثبت نام در سایت</label>
        <br><br>
        ارسال شود <input type="radio" name="opt[successful-registration-in-site][status]" value="1" @change="show=true" <?php echo !empty($data['options']['successful-registration-in-site']['status']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[successful-registration-in-site][status]" value="0" @change="show=false" <?php echo empty($data['options']['successful-registration-in-site']['status']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[successful-registration-in-site][template]" value="<?php echo $data['options']['successful-registration-in-site']['value'] ?? ''?>">
        </div>
    </div>
    <br><br>
    <div x-data="{ show: <?php echo !empty($data['options']['after-player-approval']['status']) ? $data['options']['after-player-approval']['status'] : 'false'; ?> }">
        <label for="after-player-approval">ارسال پیامک بعد از پذیرفته شدن شرکت‌کننده در مسابقه</label>
        <br><br>
        ارسال شود <input type="radio" name="opt[after-player-approval][status]" value="1" @change="show=true" <?php echo !empty($data['options']['after-player-approval']['status']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[after-player-approval][status]" value="0" @change="show=false" <?php echo empty($data['options']['after-player-approval']['status']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[after-player-approval][template]" value="<?php echo $data['options']['after-player-approval']['value'] ?? ''?>">
        </div>
    </div>

    <br><br>

    <div x-data="{ show: <?php echo !empty($data['options']['after-player-rejected']['status']) ? $data['options']['after-player-rejected']['status'] : 'false'; ?> }">
        <label for="after-player-rejected">ارسال پیامک بعد از رد شدن شرکت‌کننده در مسابقه</label> <br><br>
        ارسال شود <input type="radio" name="opt[after-player-rejected][status]" value="1" @change="show=true" <?php echo !empty($data['options']['after-player-rejected']['status']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[after-player-rejected][status]" value="0" @change="show=false" <?php echo empty($data['options']['after-player-rejected']['status']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[after-player-rejected][template]" value="<?php echo $data['options']['after-player-rejected']['value'] ?? ''?>">
        </div>
    </div>

    <br><br>
    <div x-data="{ show: <?php echo !empty($data['options']['after-game-time-is-set']['status']) ? $data['options']['after-game-time-is-set']['status'] : 'false'; ?> }">
        <label for="after-game-time-is-set">ارسال پیامک بعد از مشخص شدن زمان بازی</label> <br><br>
        ارسال شود <input type="radio" name="opt[after-game-time-is-set][status]" value="1" @change="show=true" <?php echo !empty($data['options']['after-game-time-is-set']['status']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[after-game-time-is-set][status]" value="0" @change="show=false" <?php echo empty($data['options']['after-game-time-is-set']['status']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[after-game-time-is-set][template]" value="<?php echo $data['options']['after-game-time-is-set']['value'] ?? ''?>">
        </div>
    </div>

    <br><br>
    <div x-data="{ show: <?php echo !empty($data['options']['loser-appreciation-sms']['status']) ? $data['options']['loser-appreciation-sms']['status'] : 'false'; ?> }">
        <label for="loser-appreciation-sms">ارسال پیامک تشکر از بازنده و بخاطر شرکت در مسابقه</label> <br><br>
        ارسال شود <input type="radio" name="opt[loser-appreciation-sms][status]" value="1" @change="show=true" <?php echo !empty($data['options']['loser-appreciation-sms']['status']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[loser-appreciation-sms][status]" value="0" @change="show=false" <?php echo empty($data['options']['loser-appreciation-sms']['status']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[loser-appreciation-sms][template]" value="<?php echo $data['options']['loser-appreciation-sms']['value'] ?? ''?>">
        </div>
    </div>


    <br><br>
    <div x-data="{ show: <?php echo !empty($data['options']['next-game-time']['status']) ? $data['options']['next-game-time']['status'] : 'false'; ?> }">
        <label for="next-game-time">ارسال پیامک اعلام زمان بازی بعدی</label> <br><br>
        ارسال شود <input type="radio" name="opt[next-game-time][status]" value="1" @change="show=true" <?php echo !empty($data['options']['next-game-time']['status']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[next-game-time][status]" value="0" @change="show=false" <?php echo empty($data['options']['next-game-time']['status']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[next-game-time][template]" value="<?php echo $data['options']['next-game-time']['value'] ?? ''?>">
        </div>
    </div>

    <br><br>
    <div x-data="{ show: <?php echo !empty($data['options']['prepare-congrats-round16-onwards']['status']) ? $data['options']['prepare-congrats-round16-onwards']['status'] : 'false'; ?> }">
        <label for="prepare-congrats-round16-onwards">ارسال پیامک برای تبریک مرجله 1/16 به بعد</label> <br><br>
        ارسال شود <input type="radio" name="opt[prepare-congrats-round16-onwards][status]" value="1" @change="show=true" <?php echo !empty($data['options']['prepare-congrats-round16-onwards']['status']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[prepare-congrats-round16-onwards][status]" value="0" @change="show=false" <?php echo empty($data['options']['prepare-congrats-round16-onwards']['status']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[prepare-congrats-round16-onwards][template]" value="<?php echo $data['options']['prepare-congrats-round16-onwards']['value'] ?? ''?>">
        </div>
    </div>

    <br><br>
    <div x-data="{ show: <?php echo !empty($data['options']['edit-game-time']['status']) ? $data['options']['edit-game-time']['status'] : 'false'; ?> }">
        <label for="edit-game-time">ارسال پیامک برای ویرایش زملن مسابقه</label> <br><br>
        ارسال شود <input type="radio" name="opt[edit-game-time][status]" value="1" @change="show=true" <?php echo !empty($data['options']['edit-game-time']['status']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[edit-game-time][status]" value="0" @change="show=false" <?php echo empty($data['options']['edit-game-time']['status']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[edit-game-time][template]" value="<?php echo $data['options']['edit-game-time']['value'] ?? ''?>">
        </div>
    </div>

    <br><br>
    <div x-data="{ show: <?php echo !empty($data['options']['successful-registration']['status']) ? $data['options']['successful-registration']['status'] : 'false'; ?> }">
        <label for="successful-registration">ارسال پیامک برای ثبت نام موفقیت آمیز در مسابقه</label> <br><br>
        ارسال شود <input type="radio" name="opt[successful-registration][status]" value="1" @change="show=true" <?php echo !empty($data['options']['successful-registration']['status']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[successful-registration][status]" value="0" @change="show=false" <?php echo empty($data['options']['successful-registration']['status']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[successful-registration][template]" value="<?php echo $data['options']['successful-registration']['value'] ?? ''?>">
        </div>
    </div>

    <br><br>
    <div x-data="{ show: <?php echo !empty($data['options']['change-rank']['status']) ? $data['options']['change-rank']['status'] : 'false'; ?> }">
        <label for="change-rank">ارسال پیامک بعد از تغییر رنک</label> <br><br>
        ارسال شود <input type="radio" name="opt[change-rank][status]" value="1" @change="show=true" <?php echo !empty($data['options']['change-rank']['status']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[change-rank][status]" value="0" @change="show=false" <?php echo empty($data['options']['change-rank']['status']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[change-rank][template]" value="<?php echo $data['options']['change-rank']['value'] ?? ''?>">
        </div>
    </div>


    <p class="submit">
        <input type="submit" name="sms-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
    </p>
</form>

<div class="row" >
    <!-- ============ 🆕 الزام به تعریف بازیکنان قبل از قضاوت هر فریم ============ -->
    <div class="card" style="margin-top: 20px;">
        <div class="card-header">
            <h3 class="card-title">تنظیمات لیگ تیمی</h3>
        </div>
        <div class="card-body">
            <?php if (!empty($data['framePlayersSetting']['success'])): ?>
                <div class="alert alert-success">تنظیمات با موفقیت ذخیره شد.</div>
            <?php endif; ?>

            <form method="post" action="">
                <div class="form-group">
                    <label style="display: flex; align-items: center; gap: 10px; cursor: pointer;">
                        <input type="checkbox"
                               name="as_require_frame_players"
                               value="1"
                            <?= !empty($data['framePlayersSetting']['value']) ? 'checked' : '' ?>>
                        <span>
                        <strong>الزام به تعریف بازیکنان قبل از قضاوت هر فریم</strong>
                        <br>
                        <small class="text-muted">
                            اگه فعال باشه، برای مسابقات لیگ تیمی، قبل از شروع قضاوت هر فریم،
                            داور باید بازیکنان شرکت‌کننده در اون فریم رو مشخص کنه.
                        </small>
                    </span>
                    </label>
                </div>

                <button type="submit" name="as_frame_players_submit" value="1" class="btn btn-primary" style="margin-top: 10px;">
                    💾 ذخیره تنظیمات
                </button>
            </form>
        </div>
    </div>
</div>

<div class="wrap">
    <h1>تنظیمات انتخاب برگه پرینت مربوط به بازی اسنوکر</h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای پرینت، لطفاً  <code>[print_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_snooker_print_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'snooker_print_page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="snooker-print-page-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="wrap">
    <h1>تنظیمات انتخاب برگه پرینت مربوط به همه ی بازی ها به جز اسنوکر</h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای پرینت، لطفاً  <code>[print_page_of_other_matches_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_other_games_print_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'other_games_print_page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="other-games-print-page-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="wrap">
    <h1>تنظیمات انتخاب برگه مربوط به صفحه ی تکی بازیکنان</h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای صفحه ی تکی بازیکنان، لطفاً  <code>[player_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_player_single_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'as_player_single_page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="player-single-page-id-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>


<div class="wrap">
    <h1>  تنظیمات انتخاب برگه مربوط به جزییات بازیکنان یک بازی</h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای صفحه ، لطفاً  <code>[player_details_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_player_game_details_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'as_player_game_details_page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="player-game-details-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="wrap">
    <h1>  تنظیمات انتخاب برگه مربوط به لیست بازی های یک مسابقه</h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای صفحه ، لطفاً  <code>[list_of_games_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_games_match_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'as_games_match_page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="games-match-page-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="wrap">
    <h1>تنظیمات انتخاب برگه اخبار </h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای اخبار، لطفاً  <code>[news_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <input type="hidden" value="as_news_page_id" name="as_page">

            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_news_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="page_id-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="wrap">
    <h1>تنظیمات انتخاب برگه جزئیات خبر </h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای جزئیات خبر، لطفاً  <code>[news_detail_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <input type="hidden" value="as_news_detail_page_id" name="as_page">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_news_detail_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="page_id-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>
<div class="wrap">
    <h1>تنظیمات انتخاب برگه نمایش نتیجه زنده </h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای نمایش نتیجه زنده، لطفاً  <code>[billiard_score_overlay_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <input type="hidden" value="as_score_overlay_page_id" name="as_page">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_score_overlay_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="page_id-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="wrap">
    <h1>تنظیمات انتخاب برگه محصولات </h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای جزئیات خبر، لطفاً  <code>[products_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <input type="hidden" value="as_products_page_id" name="as_page">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_products_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="page_id-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="wrap">
    <h1>تنظیمات انتخاب برگه صفحه ی اصلی سایت </h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای صفحه اصلی سایت، لطفاً  <code>[main_home_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <input type="hidden" value="as_main_home_page_id" name="as_page">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_main_home_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="page_id-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="wrap">
    <h1>تنظیمات انتخاب برگه صفحه ی بازیکنان </h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای صفحه بازیکنان، لطفاً  <code>[list_players_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <input type="hidden" value="as_list_players_page_id" name="as_page">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_list_players_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="page_id-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="wrap">
    <h1>تنظیمات انتخاب برگه صفحه ی نمایش لایو بازی ها </h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای صفحه نمایش لایو بازی ها، لطفاً  <code>[live_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <input type="hidden" value="as_live_page_id" name="as_page">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_live_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="page_id-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>
<div class="wrap">
    <h1>تنظیمات انتخاب برگه صفحه ی پخش زنده بازی ها </h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای پخش زنده بازی ها، لطفاً  <code>[gallery_live_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <input type="hidden" value="as_gallery_live_page_id" name="as_page">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_gallery_live_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="page_id-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>
<div class="wrap">
    <h1>تنظیمات انتخاب برگه صفحه ی مسابقات </h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای صفحه اصلی سایت، لطفاً  <code>[home_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <input type="hidden" value="as_matches_page_id" name="as_page">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_matches_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="page_id-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="wrap">
    <h1>تنظیمات انتخاب برگه صفحه ی رنکینگ </h1>
    <p>
        <strong>راهنما:</strong>
        برای نمایش محتوای صفحه رنگینگ، لطفاً  <code>[ranking_shortcode]</code> را کپی کرده و در محتوای برگه‌ای که در پایین انتخاب می‌کنید، قرار دهید.
    </p>
    <form method="post" action="">
        <table class="form-table">
            <input type="hidden" value="as_ranking_page_id" name="as_page">
            <tr valign="top">
                <th scope="row">برگه مورد نظر را انتخاب کنید:</th>
                <td>
                    <?php
                    $selected_id = get_option('as_ranking_page_id');

                    // ساخت دراپ‌دان تمام برگه‌ها
                    wp_dropdown_pages(array(
                        'name'              => 'page_id', // نام اینپوت برای ذخیره در دیتابیس
                        'echo'              => 1,
                        'show_option_none'  => '— انتخاب کنید —',
                        'option_none_value' => '0',
                        'selected'          => $selected_id, // نمایش برگه‌ای که قبلا ذخیره شده
                    ));
                    ?>
                </td>
            </tr>
        </table>
        <p class="submit">
            <input type="submit" name="page_id-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<?php
$homepage_sections = \App\model\mo_Setting::$homepage_sections;
$homepage_sections_data = $data['homepage_sections'];
?>

<?php foreach ($homepage_sections as $section): ?>
    <div class="cmp-admin-container">
        <h2 class="field__title"><?php echo esc_html($section['title']); ?></h2>

        <?= $option_component->render_notification_options( [
            'errors'  => $homepage_sections_data[ $section['key'] ]['errors'] ?? [],
            'success' => $homepage_sections_data[ $section['key'] ]['success'] ?? false,
        ] ); ?>

        <form action="" method="post">
            <label class="field__label" for="<?php echo esc_attr($section['key']); ?>_title">تایتل بخش</label>
            <input
                    type="text"
                    name="<?php echo esc_attr($section['key']); ?>_title"
                    id="<?php echo esc_attr($section['key']); ?>_title"
                    class="field__input !w-[100%]"
                    placeholder="عنوان بخش را وارد کنید"
                    value="<?php echo esc_attr($homepage_sections_data[$section['key']]['title'] ?? ''); ?>"
            >

            <label class="field__label" for="<?php echo esc_attr($section['key']); ?>_description">توضیحات بخش</label>
            <textarea
                    name="<?php echo esc_attr($section['key']); ?>_description"
                    id="<?php echo esc_attr($section['key']); ?>_description"
                    class="field__input !w-[100%]"
                    rows="3"
                    placeholder="توضیح کوتاهی برای این بخش بنویسید"
            ><?php echo esc_textarea($homepage_sections_data[$section['key']]['description'] ?? ''); ?></textarea>

            <p class="submit">
                <input type="submit" name="<?php echo esc_attr($section['key']); ?>-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
            </p>
        </form>
    </div>
<?php endforeach; ?>

<div class="cmp-admin-container">
    <h2 class="field__title">🛒 بخش بنر فروشگاه</h2>

    <?= $option_component->render_notification_options( [
        'errors'  => $data['shop_banner']['errors'] ?? [],
        'success' => $data['shop_banner']['success'] ?? false,
    ] ); ?>
    <form action="" method="post">
        <label class="field__label" for="shopBannerEyebrow">متن بالای تایتل (Eyebrow)</label>
        <input
                type="text"
                name="shop_banner_eyebrow"
                id="shopBannerEyebrow"
                class="field__input !w-[100%]"
                placeholder="فروشگاه تخصصی تجهیزات بیلیارد"
                value="<?php echo esc_attr($data['shop_banner']['eyebrow'] ?? ''); ?>"
        >

        <label class="field__label" for="shopBannerTitle">تایتل بنر</label>
        <input
                type="text"
                name="shop_banner_title"
                id="shopBannerTitle"
                class="field__input !w-[100%]"
                placeholder="بیلیارد مارکت"
                value="<?php echo esc_attr($data['shop_banner']['title'] ?? ''); ?>"
        >

        <label class="field__label" for="shopBannerDescription">تگ‌لاین / توضیحات</label>
        <textarea
                name="shop_banner_description"
                id="shopBannerDescription"
                class="field__input !w-[100%]"
                rows="3"
                placeholder="خرید با آرامش، از اولین ضربه تا آخرین برک"
        ><?php echo esc_textarea($data['shop_banner']['description'] ?? ''); ?></textarea>

        <label class="field__label" for="shopBannerCtaText">متن دکمه (CTA)</label>
        <input
                type="text"
                name="shop_banner_cta_text"
                id="shopBannerCtaText"
                class="field__input !w-[100%]"
                placeholder="مشاهده فروشگاه"
                value="<?php echo esc_attr($data['shop_banner']['cta_text'] ?? ''); ?>"
        >

        <p class="submit">
            <input type="submit" name="shop_banner-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="cmp-admin-container">
    <h2 class="field__title">🔗 لینک فروشگاه</h2>

    <?= $option_component->render_notification_options( [
        'errors'  => $data['shop_link']['errors'] ?? [],
        'success' => $data['shop_link']['success'] ?? false,
    ] ); ?>

    <form action="" method="post">
        <input
                type="url"
                name="shop_link"
                id="shopLink"
                class="field__input !w-[100%]"
                placeholder="https://example.com"
                value="<?php echo esc_url($data['shop_link']['shop_link']); ?>"
                dir="ltr"
        >
        <p class="submit">
            <input type="submit" name="shop_link-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>
</div>

<div class="cmp-admin-container">
    <h2> سوشال مدیا</h2>

    <form action="" method="post">

        <?php $social = \App\model\mo_Setting::$social; $condition = true ?>

        <?php foreach ($social as $slug => $item) : ?>


            <?= $option_component->render_notification_options( [
                'errors'      => $data['social'][ $slug ]['errors'] ?? [],
                'success'     => $data['social'][ $slug ]['success'] ?? false,
                'show_notice' => $condition,
            ] ); ?>
            <?php $condition = false ?>
            <lable style="margin-top: 10px"> <?= $item ?> </lable>
            <input
                    type="url"
                    name="<?= $slug ?>"
                    class="field__input !w-[100%]"
                    placeholder="https://example.com"
                    value="<?php echo esc_url($data['social'][$slug][$slug] ?? ''); ?>"
                    dir="ltr"
            >
        <?php endforeach; ?>

        <p class="submit">
            <input type="submit" name="social-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>

</div>

<div class="cmp-admin-container">
    <h2> تنظیمات فوتر(تماس با ما)</h2>

    <form action="" method="post">

        <?php $contactUs = \App\model\mo_Setting::$contactUs;$condition = true ?>

        <?php foreach ($contactUs as $slug => $item) : ?>

            <?= $option_component->render_notification_options( [
                'errors'      => $data['contactUs'][ $slug ]['errors'] ?? [],
                'success'     => $data['contactUs'][ $slug ]['success'] ?? false,
                'show_notice' => $condition,
            ] ); ?>

            <?php $condition = false ?>
            <lable style="margin-top: 10px"> <?= $item ?> </lable>
            <input
                    type="tel"
                    name="<?= $slug ?>"
                    class="field__input !w-[100%]"
                    placeholder=""
                    value="<?php echo $data['contactUs'][$slug][$slug] ?? '' ?>"
                    dir="ltr"
            >
        <?php endforeach; ?>

        <p class="submit">
            <input type="submit" name="contactUs-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>

</div>

<div class="cmp-admin-container">
    <h2> تنظیمات pusher(برای قسمت دیدن نتایج انلاین بازی ها)</h2>

    <form action="" method="post">

        <?php $pusher = \App\model\mo_Setting::$pusher;$condition = true ?>

        <?php foreach ($pusher as $slug => $item) : ?>

            <?= $option_component->render_notification_options( [
                'errors'      => $data['pusher'][ $slug ]['errors'] ?? [],
                'success'     => $data['pusher'][ $slug ]['success'] ?? false,
                'show_notice' => $condition,
            ] ); ?>

            <?php $condition = false ?>
            <lable style="margin-top: 10px"> <?= $item ?> </lable>
            <input
                    type="tel"
                    name="<?= $slug ?>"
                    class="field__input !w-[100%]"
                    placeholder=""
                    value="<?php echo $data['pusher'][$slug][$slug] ?? '' ?>"
                    dir="ltr"
            >
        <?php endforeach; ?>

        <p class="submit">
            <input type="submit" name="pusher-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>

</div>



<div class="cmp-admin-container">
    <h2>تنظیمات لوگو و توضیحات فوتر</h2>

    <form action="" method="post">

        <?php $footer_logo = \App\model\mo_Setting::$footerLogo;$condition = true ?>

        <?php foreach ($footer_logo as $slug => $item) : ?>


            <?= $option_component->render_notification_options( [
                'errors'      => $data['footerLogo'][ $slug ]['errors'] ?? [],
                'success'     => $data['footerLogo'][ $slug ]['success'] ?? false,
                'show_notice' => $condition,
            ] ); ?>

            <?php $condition = false ?>
            <lable style="margin-top: 10px"> <?= $item ?> </lable>
            <input
                    type="text"
                    name="<?= $slug ?>"
                    class="field__input !w-[100%]"
                    placeholder=""
                    value="<?php echo $data['footerLogo'][$slug][$slug] ?? '' ?>"
                    dir="ltr"
            >
        <?php endforeach; ?>

        <p class="submit">
            <input type="submit" name="footerLogo-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
        </p>
    </form>

</div>

<?php
// تعریف انواع رتبه‌بندی‌ها بر اساس نیاز کارفرما
$ranking_types = \App\model\rankingModel::$ranking_types_manual;
?>

<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['male']['sportHibal']['adult'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان آقا برای رشته هی بال بر اساس رتبه بندی کشوری',
    'class'        => 'sportHibal_male',
] ); ?>

<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['male']['sportHibal']['u21'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان آقا زیر 21 سال برای رشته هی بال بر اساس رتبه بندی کشوری',
    'class'        => 'sportHibal_male_u21',
] ); ?>

<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['female']['sportHibal']['adult'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان خانم برای رشته هی بال بر اساس رتبه بندی کشوری',
    'class'        => 'sportHibal_female',
] ); ?>

<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['female']['sportHibal']['u21'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان زیر 21 سال خانم برای رشته هی بال بر اساس رتبه بندی کشوری',
    'class'        => 'sportHibal_female_u21',
] ); ?>

<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['male']['pocket']['adult'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان آقا برای رشته ایت بال بر اساس رتبه بندی کشوری',
    'class'        => 'pocket_male',
] ); ?>

<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['male']['pocket']['u21'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان زیر 21 سال آقا برای رشته ایت بال بر اساس رتبه بندی کشوری',
    'class'        => 'pocket_male_u21',
] ); ?>
<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['female']['pocket']['adult'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان خانم برای رشته ایت بال بر اساس رتبه بندی کشوری',
    'class'        => 'pocket_female',
] ); ?>
<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['female']['pocket']['u21'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان زیر 21 سال خانم برای رشته ایت بال بر اساس رتبه بندی کشوری',
    'class'        => 'pocket_female_u21',
] ); ?>
<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['male']['sportSnooker']['adult'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان آقا برای رشته اسنوکر بر اساس رتبه بندی کشوری',
    'class'        => 'sportSnooker_male',
] ); ?>
<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['male']['sportSnooker']['u21'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان زیر 21 سال آقا برای رشته اسنوکر بر اساس رتبه بندی کشوری',
    'class'        => 'sportSnooker_male_u21',
] ); ?>
<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['female']['sportSnooker']['adult'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان خانم برای رشته اسنوکر بر اساس رتبه بندی کشوری',
    'class'        => 'sportSnooker_female',
] ); ?>
<?= $option_component->render_ranking_form( [
    'ranking_data' => $data['rankingData']['female']['sportSnooker']['u21'],
    'players'      => $data['players'],
    'title'        => 'انتخاب بازیکنان زیر 21 سال خانم برای رشته اسنوکر بر اساس رتبه بندی کشوری',
    'class'        => 'sportSnooker_female_u21',
] ); ?>
<div class="cmp-admin-container">
    <h2>⚖️ مقایسه بازیکنان</h2>
    <p class="description">دو بازیکن را انتخاب کنید تا در صفحه اصلی سایت مقایسه شوند.</p>

    <?= $option_component->render_notification_options( [
        'errors'  => $data['comparePlayers']['errors'] ?? [],
        'success' => $data['comparePlayers']['success'] ?? false,
    ] ); ?>

    <form method="post" action="">
        <?php wp_nonce_field('cmp_save_action', 'cmp_save_nonce'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="cmp_player1">بازیکن اول</label>
                </th>
                <td>
                    <select name="cmp_home_player1" id="cmp_player1" class="regular-text cmp_players">
                        <option value="">-- انتخاب بازیکن --</option>
                        <?php foreach ($data['players'] as $player): ?>
                            <option value="<?= esc_attr($player->ID) ?>"
                                <?= selected($data['comparePlayers']['player1'], $player->ID, false) ?>>
                                <?= esc_html($player->display_name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
            <tr>
                <th scope="row">
                    <label for="cmp_player2">بازیکن دوم</label>
                </th>
                <td>
                    <select name="cmp_home_player2" id="cmp_player2" class="regular-text cmp_players">
                        <option value="">-- انتخاب بازیکن --</option>
                        <?php foreach ($data['players'] as $player): ?>
                            <option value="<?= esc_attr($player->ID) ?>"
                                <?= selected($data['comparePlayers']['player2'], $player->ID, false) ?>>
                                <?= esc_html($player->display_name) ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" name="cmp_save_btn" class="save-ranking-btn" value="💾 ذخیره مقایسه">
        </p>
    </form>
</div>

<div class="cmp-admin-container">
    <h2>🖼️ تصویر بالای صفحه ی مسابقات </h2>

    <?= $option_component->render_notification_options( [
        'errors'  => $data['imageMatch']['errors'] ?? [],
        'success' => $data['imageMatch']['success'] ?? false,
    ] ); ?>
    <form method="post" action="" enctype="multipart/form-data">
        <?php wp_nonce_field('cmp_save_settings_action', 'cmp_settings_nonce'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="imageMatch">تصویر بالای صفحه مسابقات</label>
                </th>
                <td>
                    <input type="file" name="imageMatch" id="imageMatch" class="regular-text" accept="image/*">
                    <p class="description" style="margin-top: 5px;">فرمت‌های مجاز: JPG, PNG, WEBP</p>

                    <?php
                    // نمایش تصویر فعلی اگر وجود دارد
                    $current_avatar_url = $data['imageMatch']['imageMatch'];
                    if ($current_avatar_url):
                        ?>
                        <div style="margin-top: 10px;">
                            <img src="<?= esc_url($current_avatar_url) ?>" alt="پیش‌نمایش" style="max-width: 100px; border-radius: 8px; border: 1px solid #ddd;">
                            <br>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" name="image_match_btn" class="save-ranking-btn" value="💾 ذخیره تنظیمات">
        </p>
    </form>
</div>

<div class="cmp-admin-container">
    <h2>🖼️ تنظیمات عمومی و تصویر پیش‌فرض برای کاربران </h2>
    <p class="description">تصویری که برای کاربران بدون آواتار نمایش داده می‌شود را اینجا آپلود کنید.</p>

    <?= $option_component->render_notification_options( [
        'errors'  => $data['avatarDefault']['errors'] ?? [],
        'success' => $data['avatarDefault']['success'] ?? false,
    ] ); ?>
    <form method="post" action="" enctype="multipart/form-data">
        <?php wp_nonce_field('cmp_save_settings_action', 'cmp_settings_nonce'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="cmp_default_avatar">تصویر پیش‌فرض (آواتار)</label>
                </th>
                <td>
                    <input type="file" name="default_avatar_file" id="cmp_default_avatar_file" class="regular-text" accept="image/*">
                    <p class="description" style="margin-top: 5px;">فرمت‌های مجاز: JPG, PNG, WEBP</p>

                    <?php
                    // نمایش تصویر فعلی اگر وجود دارد
                    $current_avatar_url = $data['avatarDefault']['default_avatar_file'];
                    if ($current_avatar_url):
                        ?>
                        <div style="margin-top: 10px;">
                            <img src="<?= esc_url($current_avatar_url) ?>" alt="پیش‌نمایش" style="max-width: 100px; border-radius: 8px; border: 1px solid #ddd;">
                            <br>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" name="default_avatar_btn" class="save-ranking-btn" value="💾 ذخیره تنظیمات">
        </p>
    </form>
</div>


<div class="cmp-admin-container">
    <h2>   🖼️ تنظیمات عمومی و تصویر پیش‌فرض برای خبر های مربوط به دسته بندی تورنومنت  </h2>
    <p class="description">تصویر پیش‌فرض اخبار تورنمنت را در اینجا بارگذاری کنید. (در صورت نبود تصویر اختصاصی نمایش داده می‌شود)</p>
    <?= $option_component->render_notification_options( [
        'errors'  => $data['defaultTournamentAvatar']['errors'] ?? [],
        'success' => $data['defaultTournamentAvatar']['success'] ?? false,
    ] ); ?>
    <form method="post" action="" enctype="multipart/form-data">
        <?php wp_nonce_field('cmp_save_settings_action', 'cmp_settings_nonce'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="default_tournament_avatar ">تصویر پیش‌فرض (تورنومنت)</label>
                </th>
                <td>
                    <input type="file" name="default_tournament_avatar" id="default_tournament_avatar" class="regular-text" accept="image/*">
                    <p class="description" style="margin-top: 5px;">فرمت‌های مجاز: JPG, PNG, WEBP</p>

                    <?php
                    // نمایش تصویر فعلی اگر وجود دارد
                    $current_avatar_url = $data['defaultTournamentAvatar']['default_tournament_avatar'];

                    if ($current_avatar_url):
                        ?>
                        <div style="margin-top: 10px;">
                            <img src="<?= esc_url($current_avatar_url) ?>" alt="پیش‌نمایش" style="max-width: 100px; border-radius: 8px; border: 1px solid #ddd;">
                            <br>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" name="default_tournament_avatar_btn" class="save-ranking-btn" value="💾 ذخیره تنظیمات">
        </p>
    </form>
</div>

<div class="cmp-admin-container">
    <h2>   🖼️ تنظیمات عمومی و تصویر پیش‌فرض برای خبرهای مربوط به دسته بندی قوانین و مقررات  </h2>
    <p class="description">تصویر پیش‌فرض اخبار تورنمنت را در اینجا بارگذاری کنید. (در صورت نبود تصویر اختصاصی نمایش داده می‌شود)</p>
    <?= $option_component->render_notification_options( [
        'errors'  => $data['defaultRulesAvatar']['errors'] ?? [],
        'success' => $data['defaultRulesAvatar']['success'] ?? false,
    ] ); ?>
    <form method="post" action="" enctype="multipart/form-data">
        <?php wp_nonce_field('cmp_save_settings_action', 'cmp_settings_nonce'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="default_rules_avatar ">تصویر پیش‌فرض (قوانین و مقررات)</label>
                </th>
                <td>
                    <input type="file" name="default_rules_avatar" id="default_rules_avatar" class="regular-text" accept="image/*">
                    <p class="description" style="margin-top: 5px;">فرمت‌های مجاز: JPG, PNG, WEBP</p>

                    <?php
                    // نمایش تصویر فعلی اگر وجود دارد
                    $current_avatar_url = $data['defaultRulesAvatar']['default_rules_avatar'] ?? '';

                    if ($current_avatar_url):
                        ?>
                        <div style="margin-top: 10px;">
                            <img src="<?= esc_url($current_avatar_url) ?>" alt="پیش‌نمایش" style="max-width: 100px; border-radius: 8px; border: 1px solid #ddd;">
                            <br>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" name="default_rules_avatar_btn" class="save-ranking-btn" value="💾 ذخیره تنظیمات">
        </p>
    </form>
</div>

<div class="cmp-admin-container">
    <h2>   🖼️ تنظیمات عمومی و تصویر پیش‌فرض برای خبر ثبت راند جدید  </h2>
    <p class="description">تصویر پیش‌فرض خبر ثبت راند جدید را در اینجا بارگذاری کنید. (در صورت نبود تصویر اختصاصی نمایش داده می‌شود)</p>
    <?= $option_component->render_notification_options( [
        'errors'  => $data['defaultNewRoundAvatar']['errors'] ?? [],
        'success' => $data['defaultNewRoundAvatar']['success'] ?? false,
    ] ); ?>
    <form method="post" action="" enctype="multipart/form-data">
        <?php wp_nonce_field('cmp_save_settings_action', 'cmp_settings_nonce'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="default_new_round_avatar ">تصویر پیش‌فرض (راند جدید)</label>
                </th>
                <td>
                    <input type="file" name="default_new_round_avatar" id="default_new_round_avatar" class="regular-text" accept="image/*">
                    <p class="description" style="margin-top: 5px;">فرمت‌های مجاز: JPG, PNG, WEBP</p>

                    <?php
                    // نمایش تصویر فعلی اگر وجود دارد
                    $current_avatar_url = $data['defaultNewRoundAvatar']['default_new_round_avatar'] ?? '';

                    if ($current_avatar_url):
                        ?>
                        <div style="margin-top: 10px;">
                            <img src="<?= esc_url($current_avatar_url) ?>" alt="پیش‌نمایش" style="max-width: 100px; border-radius: 8px; border: 1px solid #ddd;">
                            <br>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" name="default_new_round_avatar_btn" class="save-ranking-btn" value="💾 ذخیره تنظیمات">
        </p>
    </form>
</div>

<div class="cmp-admin-container">
    <h2>   🖼️ تنظیمات عمومی و تصویر پیش‌فرض برای اخبار مربوط به دسته بندی بازیکن  </h2>
    <p class="description">تصویر پیش‌فرض خبر مربوط به دسته بندی بازیکن را در اینجا بارگذاری کنید. (در صورت نبود تصویر اختصاصی نمایش داده می‌شود)</p>
    <?= $option_component->render_notification_options( [
        'errors'  => $data['playerDefaultAvatar']['errors'] ?? [],
        'success' => $data['playerDefaultAvatar']['success'] ?? false,
    ] ); ?>
    <form method="post" action="" enctype="multipart/form-data">
        <?php wp_nonce_field('cmp_save_settings_action', 'cmp_settings_nonce'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="player_default_avatar ">تصویر پیش‌فرض (راند جدید)</label>
                </th>
                <td>
                    <input type="file" name="player_default_avatar" id="player_default_avatar" class="regular-text" accept="image/*">
                    <p class="description" style="margin-top: 5px;">فرمت‌های مجاز: JPG, PNG, WEBP</p>

                    <?php
                    // نمایش تصویر فعلی اگر وجود دارد
                    $current_avatar_url = $data['playerDefaultAvatar']['player_default_avatar'] ?? '';

                    if ($current_avatar_url):
                        ?>
                        <div style="margin-top: 10px;">
                            <img src="<?= esc_url($current_avatar_url) ?>" alt="پیش‌نمایش" style="max-width: 100px; border-radius: 8px; border: 1px solid #ddd;">
                            <br>
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" name="player_default_avatar_btn" class="save-ranking-btn" value="💾 ذخیره تنظیمات">
        </p>
    </form>
</div>


<div class="cmp-admin-container">
    <h2>📅 تنظیمات نمایش بازی‌های آینده</h2>
    <p class="description">تعداد روزی که بازی‌های آینده رو نمایش می‌دهید (مثلاً ۳ یعنی بازی‌های ۳ روز آینده).</p>

    <?= $option_component->render_notification_options( [
        'errors'  => [],
        'success' => $data['futureDays']['success'] ?? false,
    ] ); ?>

    <form method="post" action="" enctype="multipart/form-data">
        <?php wp_nonce_field('cmp_save_settings_action', 'cmp_settings_nonce'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="cmp_future_days">تعداد روزهای آینده</label>
                </th>
                <td>
                    <input type="number"
                           name="future_days"
                           id="cmp_future_days"
                           class="regular-text"
                           min="1"
                           max="365"
                           value="<?= esc_attr($data['futureDays']['future_days'] ?? '') ?>">

                    <p class="description" style="margin-top: 5px;">
                        بازی‌هایی که در این تعداد روز آینده برگزار می‌شن، در صفحه اصلی نمایش داده می‌شوند.
                    </p>

                    <?php if (!empty($data['futureDays']['future_days'])): ?>
                        <p style="margin-top: 5px; font-size: 0.9em; color: #555;">
                            تنظیم فعلی: <strong><?= esc_html($data['futureDays']['future_days']) ?></strong> روز آینده
                        </p>
                    <?php endif; ?>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" name="future_days_btn" class="save-ranking-btn" value="💾 ذخیره تنظیمات">
        </p>
    </form>
</div>

<div class="cmp-admin-container">
    <h2>لوگوی اصلی صفحه‌ی پرینت</h2>
    <?= $option_component->render_notification_options( [
        'errors'  => $data['mainLogo']['errors'] ?? [],
        'success' => $data['mainLogo']['success'] ?? false,
    ] ); ?>
    <form method="post" action="" enctype="multipart/form-data" id="cmp-main-logo-form">
        <?php wp_nonce_field('cmp_save_settings_action', 'cmp_settings_nonce'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">لوگوی اصلی</th>
                <td>
                    <?php $existingLogo = $data['mainLogo']['main_logo_print'] ?? null; ?>

                    <div class="cmp-logo-row">
                        <div class="cmp-logo-preview">
                            <?php if (!empty($existingLogo)): ?>
                                <img src="<?= esc_url($existingLogo) ?>" alt="لوگوی اصلی">
                            <?php endif; ?>
                        </div>

                        <input type="file" name="main_logo_print" accept="image/*" class="cmp-logo-input">
                    </div>

                    <p class="description" style="margin-top: 5px;">
                        فرمت مجاز: JPG, PNG, WEBP — حداکثر حجم 2 مگابایت.
                    </p>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" name="main_logo_print_btn" class="save-ranking-btn" value="💾 ذخیره لوگوی اصلی">
        </p>
    </form>
</div>

<style>
    .cmp-logo-row {
        display: flex;
        align-items: center;
        gap: 15px;
        padding: 8px 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #fafafa;
    }
    .cmp-logo-preview img {
        max-height: 60px;
        max-width: 150px;
        display: block;
        border: 1px solid #ccc;
        border-radius: 4px;
        padding: 2px;
        background: #fff;
    }
    .cmp-logo-input {
        flex: 1;
    }
</style>
<div class="cmp-admin-container">
    <h2>لوگوهای صفحه‌ی پرینت</h2>
    <p class="description">شما می‌توانید حداکثر ۴ لوگو وارد کنید</p>
    <?= $option_component->render_notification_options( [
        'errors'  => $data['logosPrint']['errors'] ?? [],
        'success' => $data['logosPrint']['success'] ?? false,
    ] ); ?>
    <form method="post" action="" enctype="multipart/form-data" id="cmp-print-logos-form">
        <?php wp_nonce_field('cmp_save_settings_action', 'cmp_settings_nonce'); ?>

        <table class="form-table">
            <tr>
                <th scope="row">لوگوها</th>
                <td>
                    <div id="cmp-logo-list">
                        <?php
                        $existingLogos = $data['logosPrint']['logos'] ?? [];
                        $rowsCount = max(1, count($existingLogos));
                        for ($i = 0; $i < $rowsCount; $i++):
                            $logoItem = $existingLogos[$i] ?? null;
                            $logoUrl  = $logoItem['url'] ?? '';
                            $logoId   = $logoItem['id'] ?? '';
                            ?>
                            <div class="cmp-logo-row" data-index="<?= $i ?>">
                                <div class="cmp-logo-preview">
                                    <?php if (!empty($logoUrl)): ?>
                                        <img src="<?= esc_url($logoUrl) ?>" alt="پیش‌نمایش لوگو">
                                        <input type="hidden" name="existing_logos[<?= $i ?>]" value="<?= esc_attr($logoId) ?>">
                                    <?php endif; ?>
                                </div>
                                <input type="file" name="logos[<?= $i ?>]" accept="image/*" class="cmp-logo-input">
                                <button type="button" class="button cmp-remove-logo" title="حذف این لوگو">−</button>
                            </div>
                        <?php endfor; ?>
                    </div>

                    <p style="margin-top: 10px;">
                        <button type="button" id="cmp-add-logo" class="button">+ افزودن لوگو</button>
                    </p>

                    <p class="description" id="cmp-logo-limit-msg" style="color:#a94442; display:none;">
                        حداکثر ۴ لوگو قابل افزودن است.
                    </p>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" name="logos_print_btn" class="save-ranking-btn" value="💾 ذخیره لوگوها">
        </p>
    </form>
</div>

<style>
    .cmp-logo-row {
        display: flex;
        align-items: center;
        gap: 10px;
        margin-bottom: 10px;
        padding: 8px 10px;
        border: 1px solid #ddd;
        border-radius: 6px;
        background: #fafafa;
    }
    .cmp-logo-preview img {
        max-height: 60px;
        max-width: 120px;
        display: block;
        border: 1px solid #ccc;
        border-radius: 4px;
        padding: 2px;
        background: #fff;
    }
    .cmp-logo-input {
        flex: 1;
    }
    .cmp-remove-logo {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 32px;
        height: 32px;
        min-width: 32px;
        padding: 0;
        border-radius: 50%;
        border: 1px solid #a94442;
        background: #fff;
        color: #a94442;
        font-size: 18px;
        font-weight: bold;
        line-height: 1;
        cursor: pointer;
        transition: all 0.2s ease;
    }

    .cmp-remove-logo:hover {
        background: #a94442;
        color: #fff;
        transform: scale(1.08);
    }

    .cmp-remove-logo:active {
        transform: scale(0.95);
    }
    #cmp-add-logo:disabled {
        opacity: 0.5;
        cursor: not-allowed;
    }
</style>

<script>
    (function () {
        const MAX_LOGOS = 4;
        const list = document.getElementById('cmp-logo-list');
        const addBtn = document.getElementById('cmp-add-logo');
        const limitMsg = document.getElementById('cmp-logo-limit-msg');

        // شمارنده ایندکس بعدی، از تعداد ردیف‌های رندر شده توسط سرور شروع می‌شه
        let nextIndex = list.querySelectorAll('.cmp-logo-row').length;

        function updateAddButtonState() {
            const rows = list.querySelectorAll('.cmp-logo-row').length;
            addBtn.disabled = rows >= MAX_LOGOS;
            limitMsg.style.display = rows >= MAX_LOGOS ? 'block' : 'none';
        }

        function bindRemove(row) {
            row.querySelector('.cmp-remove-logo').addEventListener('click', function () {
                if (list.querySelectorAll('.cmp-logo-row').length <= 1) {
                    return;
                }
                row.remove();
                updateAddButtonState();
            });
        }

        function createRow(index) {
            const row = document.createElement('div');
            row.className = 'cmp-logo-row';
            row.dataset.index = index;
            row.innerHTML = `
                <div class="cmp-logo-preview"></div>
                <input type="file" name="logos[${index}]" accept="image/*" class="cmp-logo-input">
                <button type="button" class="button cmp-remove-logo" title="حذف این لوگو">−</button>
            `;
            bindRemove(row);
            return row;
        }

        addBtn.addEventListener('click', function () {
            if (list.querySelectorAll('.cmp-logo-row').length >= MAX_LOGOS) return;
            list.appendChild(createRow(nextIndex));
            nextIndex++;
            updateAddButtonState();
        });

        list.querySelectorAll('.cmp-logo-row').forEach(bindRemove);
        updateAddButtonState();
    })();
</script>







<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد-->
    let configOption = {
        //rankCounter : '<?php //= $data['rankingData']['max_rank'] ?>//',
        player_options : `<?= $data['players'] ?>`
    }
</script>

<script  src="<?php echo AS_DIR_VIEW_URL ?>assets/js/select2.min.js"></script>
<script src="<?php echo AS_DIR_VIEW_URL ?>assets/js/custom/option.js"></script>
<script  src="<?php echo AS_DIR_VIEW_URL ?>assets/js/custom/option_ranking.js"></script>






