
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
    <div x-data="{ show: <?php echo !empty($data['options']['after-player-approval']) ? 'true' : 'false'; ?> }">
        <label for="after-player-approval">ارسال پیامک بعد از پذیرفته شدن شرکت‌کننده در مسابقه</label>
        <br><br>
        ارسال شود <input type="radio" name="opt[after-player-approval][status]" value="1" @change="show=true" <?php echo !empty($data['options']['after-player-approval']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[after-player-approval][status]" value="0" @change="show=false" <?php echo empty($data['options']['after-player-approval']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[after-player-approval][template]" value="<?php echo $data['options']['after-player-approval'] ?? ''?>">
        </div>
    </div>

    <br><br>

    <div x-data="{ show: <?php echo !empty($data['options']['after-player-rejected']) ? 'true' : 'false'; ?> }">
        <label for="after-player-rejected">ارسال پیامک بعد از رد شدن شرکت‌کننده در مسابقه</label> <br><br>
        ارسال شود <input type="radio" name="opt[after-player-rejected][status]" value="1" @change="show=true" <?php echo !empty($data['options']['after-player-rejected']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[after-player-rejected][status]" value="0" @change="show=false" <?php echo empty($data['options']['after-player-rejected']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[after-player-rejected][template]" value="<?php echo $data['options']['after-player-rejected'] ?? ''?>">
        </div>
    </div>

    <br><br>
    <div x-data="{ show: <?php echo !empty($data['options']['after-game-time-is-set']) ? 'true' : 'false'; ?> }">
        <label for="after-game-time-is-set">ارسال پیامک بعد از مشخص شدن زمان بازی</label> <br><br>
        ارسال شود <input type="radio" name="opt[after-game-time-is-set][status]" value="1" @change="show=true" <?php echo !empty($data['options']['after-game-time-is-set']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[after-game-time-is-set][status]" value="0" @change="show=false" <?php echo empty($data['options']['after-game-time-is-set']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[after-game-time-is-set][template]" value="<?php echo $data['options']['after-game-time-is-set'] ?? ''?>">
        </div>
    </div>

    <br><br>
    <div x-data="{ show: <?php echo !empty($data['options']['loser-appreciation-sms']) ? 'true' : 'false'; ?> }">
        <label for="loser-appreciation-sms">ارسال پیامک تشکر از بازنده و بخاطر شرکت در مسابقه</label> <br><br>
        ارسال شود <input type="radio" name="opt[loser-appreciation-sms][status]" value="1" @change="show=true" <?php echo !empty($data['options']['loser-appreciation-sms']) ? 'checked' : ''; ?>>
        ارسال نشود<input type="radio" name="opt[loser-appreciation-sms][status]" value="0" @change="show=false" <?php echo empty($data['options']['loser-appreciation-sms']) ? 'checked' : ''; ?>>
        <br><br>
        <div x-show="show">
            آی‌دی تمپلیت: <input type="number" name="opt[loser-appreciation-sms][template]" value="<?php echo $data['options']['loser-appreciation-sms'] ?? ''?>">
        </div>
    </div>

    <p class="submit">
        <input type="submit" name="sms-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
    </p>
</form>
