
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>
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
