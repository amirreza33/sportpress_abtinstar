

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
    <p class="submit">
        <input type="submit" name="sms-submit" class="button button-primary" value="ذخیرهٔ تغییرات">
    </p>
</form>
