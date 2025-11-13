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
