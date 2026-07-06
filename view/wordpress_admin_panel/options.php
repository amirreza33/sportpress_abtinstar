<?php $component = new \App\inc\Component(); ?>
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

<?php
// تعریف انواع رتبه‌بندی‌ها بر اساس نیاز کارفرما
$ranking_types = [
    'hiball_male'   => 'هیبال آقا',
    'hiball_female' => 'هیبال خانم',
    'eightBall_male' => 'ایت بال آقا',
    'eightBall_female' => 'ایت بال خانم',
    'sportSnooker_male' => 'اسنوکر آقا',
    'sportSnooker_female' => 'اسنوکر خانم',
];
?>

<?php echo $component->render_ranking_manager($data['rankingData']['male']['hiball'],$data['players'],'انتخاب بازیکنان آقا برای رشته هیبال بر اساس رنکینگ فدراسیون ','hiball_male') ?>
<?php echo $component->render_ranking_manager($data['rankingData']['female']['hiball'],$data['players'],'انتخاب بازیکنان خانم برای رشته هیبال بر اساس رنکینگ فدراسیون ','hiball_female') ?>
<?php echo $component->render_ranking_manager($data['rankingData']['male']['eightBall'],$data['players'],'انتخاب بازیکنان آقا برای رشته ایت بال بر اساس رنکینگ فدراسیون ','eightBall_male') ?>
<?php echo $component->render_ranking_manager($data['rankingData']['female']['eightBall'],$data['players'],'انتخاب بازیکنان خانم برای رشته ایت بال بر اساس رنکینگ فدراسیون ','eightBall_female') ?>
<?php echo $component->render_ranking_manager($data['rankingData']['male']['sportSnooker'],$data['players'],'انتخاب بازیکنان آقا برای رشته اسنوکر بر اساس رنکینگ فدراسیون ','sportSnooker_male') ?>
<?php echo $component->render_ranking_manager($data['rankingData']['female']['sportSnooker'],$data['players'],'انتخاب بازیکنان خانم برای رشته اسنوکر بر اساس رنکینگ فدراسیون ','sportSnooker_female') ?>

<!--<div>-->
<!--    <div>-->
<!--        --><?php
//        // تعریف انواع رتبه‌بندی‌ها بر اساس نیاز کارفرما
//        $ranking_types = [
//            'hiball_male'   => 'هیبال آقا',
//            'hiball_female' => 'هیبال خانم',
//            'eight_ball_male' => 'ایت بال آقا',
//            'eight_ball__female' => 'ایت بال خانم',
//            'sportSnooker_male' => 'اسنوکر آقا',
//            'sportSnooker_female' => 'اسنوکر خانم',
//        ];
//        ?>
<!--        <div class="ranking-manager">-->
<!--            <h2 class="ranking-title">🏆 مدیریت رنکینگ‌ها</h2>-->
<!---->
<!--            <form method="post">-->
<!--                --><?php //foreach ($ranking_types as $slug => $label):
//                    $parts = explode('_', $slug);
//                    $sport_key = $parts[0];
//                    $gender_key = $parts[1];
//
//                    $current_data = $data['rankingData'][$gender_key][$sport_key] ?? null;
//
//                    // تعیین حداکثر رنک برای نمایش ردیف‌ها
//                    $max_rank = ($current_data['max_rank'] ?? 0 > 0) ? $current_data['max_rank'] : 5;
//
//                    $errors = $current_data['errors'] ?? [];
//                    $success = $current_data['success'] ?? false;
//                    ?>
<!---->
<!--                    <div class="ranking-section" style="margin-bottom: 40px; border-bottom: 2px solid #eee; padding-bottom: 20px;">-->
<!--                        <h4 class="ranking-section-title" style="background: #f4f4f4; padding: 10px; border-radius: 5px;">-->
<!--                            📌 انتخاب بازیکنان: --><?php //= esc_html($label) ?>
<!--                        </h4>-->
<!---->
<!--                        --><?php //= $component->render_notification_options($errors, $success) ?>
<!---->
<!--                        <div id="rankings-container---><?php //= $slug ?><!--">-->
<!--                            --><?php //for ($i = 1; $i <= $max_rank; $i++): ?>
<!--                                <div class="ranking-row" data-rank="--><?php //= $i ?><!--">-->
<!--                                    <div class="rank-label">رنکینگ --><?php //= $i ?><!--</div>-->
<!--                                    <div class="players-container">-->
<!--                                        --><?php
//                                        // دریافت بازیکنان ذخیره شده برای این رتبه خاص در این دسته
//                                        // نکته: ساختار آرایه در getDataRanking باید با این ردیف هماهنگ باشد
//                                        $rank_players = $current_data['saved_rankings'][$i] ?? [];
//
//                                        // اگر هیچ بازیکنی ذخیره نشده بود، یک ردیف خالی برای انتخاب ایجاد می‌کنیم
//                                        if (empty($rank_players)) {
//                                            $rank_players = [0];
//                                        }
//
//                                        foreach ($rank_players as $index => $player_id):
//                                            $is_selected = ($player_id > 0);
//                                            ?>
<!--                                            <div class="player-select-wrapper">-->
<!--                                                --><?php
//                                                /**
//                                                 * تغییر اصلی در این خط است:
//                                                 * نام فیلد از حالت آرایه چندلایه به حالت تک‌سطحی تغییر یافت
//                                                 * ساختار: ranking_gender_sport_rank[]
//                                                 */
//                                                $flat_name = "ranking_{$gender_key}_{$sport_key}_{$i}[]";
//                                                ?>
<!--                                                <select class="player-select" name="--><?php //= esc_attr($flat_name) ?><!--">-->
<!--                                                    <option value="">انتخاب بازیکن...</option>-->
<!--                                                    --><?php //if (isset($data['rankingData']['players'])): ?>
<!--                                                        --><?php //foreach ($data['rankingData']['players'] as $player): ?>
<!--                                                            <option value="--><?php //= esc_attr($player->ID) ?><!--" --><?php //= selected($player->ID, $player_id, false) ?><!-->-->
<!--                                                                --><?php //= esc_html($player->display_name) ?>
<!--                                                            </option>-->
<!--                                                        --><?php //endforeach; ?>
<!--                                                    --><?php //endif; ?>
<!--                                                </select>-->
<!--                                            </div>-->
<!--                                        --><?php //endforeach; ?>
<!--                                    </div>-->
<!--                                </div>-->
<!--                            --><?php //endfor; ?>
<!--                        </div>-->
<!--                    </div>-->
<!---->
<!--                --><?php //endforeach; ?>
<!---->
<!--                <div class="form-actions" style="position: sticky; bottom: 20px; background: white; padding: 15px; box-shadow: 0 -5px 10px rgba(0,0,0,0.1);">-->
<!--                    <button type="submit" name="save-ranking-btn" class="save-ranking-btn" style="width: 100%; padding: 15px; font-size: 1.2em;">-->
<!--                        💾 ذخیره تمامی رنکینگ‌ها-->
<!--                    </button>-->
<!--                </div>-->
<!--            </form>-->
<!--        </div>-->
<!--    </div>-->
<!---->
<!--</div>-->

<div class="cmp-admin-container">
    <h2>⚖️ مقایسه بازیکنان</h2>
    <p class="description">دو بازیکن را انتخاب کنید تا در صفحه اصلی سایت مقایسه شوند.</p>

    <?= $component->render_notification_options($data['comparePlayers']['errors'] ?? '',$data['comparePlayers']['success'] ?? false)  ?>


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
                        <?php foreach ($data['rankingData']['players'] as $player): ?>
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
                        <?php foreach ($data['rankingData']['players'] as $player): ?>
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
    <h2>🖼️ تنظیمات عمومی و تصویر پیش‌فرض برای کاربران </h2>
    <p class="description">تصویری که برای کاربران بدون آواتار نمایش داده می‌شود را اینجا آپلود کنید.</p>
    <?= $component->render_notification_options($data['avatarDefault']['errors'] ?? [],$data['avatarDefault']['success'] ?? false)  ?>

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
    <?= $component->render_notification_options($data['defaultTournamentAvatar']['errors'] ?? [],$data['defaultTournamentAvatar']['success'] ?? false)  ?>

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
    <?= $component->render_notification_options($data['defaultRulesAvatar']['errors'] ?? [],$data['defaultRulesAvatar']['success'] ?? false)  ?>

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
    <?= $component->render_notification_options($data['defaultNewRoundAvatar']['errors'] ?? [],$data['defaultRulesAvatar']['success'] ?? false)  ?>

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
    <?= $component->render_notification_options($data['playerDefaultAvatar']['errors'] ?? [],$data['playerDefaultAvatar']['success'] ?? false)  ?>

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

    <?= $component->render_notification_options( [], $data['futureDays']['success'] ?? false) ?>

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



<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد-->
    let configOption = {
        //rankCounter : '<?php //= $data['rankingData']['max_rank'] ?>//',
        player_options : `<?= $data['players'] ?>`
    }
</script>

<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/select2.min.js"></script>
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/custom/option.js"></script>
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/custom/option_ranking.js"></script>






