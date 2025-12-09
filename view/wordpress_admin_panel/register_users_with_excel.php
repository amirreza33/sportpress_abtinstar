<?php
$notices = isset($data["notices"]) ? $data["notices"] : "";
?>

<div class="wrap">

    <h1> ایمپورت اکسل بازیکنان </h1>

    <?php echo $notices; ?>

    <form method="post" action="" enctype="multipart/form-data">

        <?php wp_nonce_field('import_excel_nonce', 'excel_nonce'); ?>
        <input type="hidden" name="action" value="import_excel_players">

        <table class="form-table">
            <tr>
                <th><label for="excel_file">فایل اکسل</label></th>
                <td>
                    <input type="file"
                           id="excel_file"
                           name="excel_file"
                           accept=".xlsx,.xls,.csv"
                           required>

                    <p class="description">
                        فایل اکسل شامل لیست بازیکنان را انتخاب کنید.<br>
                        فرمت‌های مجاز: XLSX – XLS – CSV
                        ستون های که حتما باید در فایل وجود داشته باشند
                        ['نام', 'نام خانوادگی','شماره تلفن','کد ملی','کشور','استان','شهر']
                    </p>
                </td>
            </tr>
        </table>

        <p class="submit">
            <input type="submit" class="button-primary" value="ایمپورت فایل" />
        </p>

    </form>
</div>

