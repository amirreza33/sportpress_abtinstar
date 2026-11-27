<?php
$controller = new \App\controller\add_ticket();
?>
<!-- بقیه کدهای فرم شما بدون تغییر -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">

<style>
    .ui-autocomplete {
        max-height: 200px;
        overflow-y: auto;
        overflow-x: hidden;
        direction: rtl;
        text-align: right;
        font-family: 'Vazir', sans-serif;
        z-index: 10000 !important;
    }
    .ui-menu-item {
        padding: 5px 15px;
        border-bottom: 1px solid #eee;
    }
    .ui-menu-item:hover {
        background-color: #f5f5f5;
        cursor: pointer;
    }
</style>
<div class="row">
    <section class="col-lg-12">
        <?php echo $data["display_notice"]; ?>
    </section>
</div>

<div class="container mt-4">
    <div class="card">
        <div class="card-header">
            <h2 class="mb-0">افزودن بلیط</h2>
        </div>
        <div class="card-body">
            <form method="post" action="">
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="airline">ایرلاین</label>
                        <select class="form-control" name="airline" id="airline">
                            <option value="0">انتخاب ایرلاین</option>
                            <?php
                            echo $data["airlines_option"];
                            ?>
                        </select>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="passengerName">Passenger name (english)</label>
                        <input type="text" class="form-control" name="passengerName" id="passengerName"
                               placeholder="نام مسافر را وارد کنید"
                               value="<?php echo isset($data['inputs']['passengerName']) ? htmlspecialchars($data['inputs']['passengerName']) : ''; ?>"
                               autocomplete="off">
                        <div id="passengerName-error" class="invalid-feedback"></div>
                    </div>
                    <div class="form-group col-md-4">
                        <label for="nationalPassport">کد ملی / پاسپورت</label>
                        <input type="text" class="form-control" name="nationalPassport" id="nationalPassport" placeholder="کد ملی یا پاسپورت را وارد کنید" value="<?php echo isset($data['inputs']['nationalPassport']) ? htmlspecialchars($data['inputs']['nationalPassport']) : ''; ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="contactNumber">شماره تماس</label>
                        <input type="text" class="form-control" name="contactNumber" id="contactNumber" placeholder="شماره تماس را وارد کنید" value="<?php echo isset($data['inputs']['contactNumber']) ? htmlspecialchars($data['inputs']['contactNumber']) : ''; ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="barcode">بارکد</label>
                        <input type="number" class="form-control" name="barcode" id="barcode" placeholder="بارکد را وارد کنید" value="<?php echo isset($data['inputs']['barcode']) ? htmlspecialchars($data['inputs']['barcode']) : ''; ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="flightDate">روز پرواز</label>
                        <input type="date" class="form-control" name="flightDate" id="flightDate" value="<?php echo isset($data['inputs']['flightDate']) ? htmlspecialchars($data['inputs']['flightDate']) : ''; ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="reference">رفرنس</label>
                        <input type="text" class="form-control" name="reference" id="reference" placeholder="رفرنس را وارد کنید" value="<?php echo isset($data['inputs']['reference']) ? htmlspecialchars($data['inputs']['reference']) : ''; ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="rateId">شناسه نرخی</label>
                        <input type="text" class="form-control" name="rateId" id="rateId" placeholder="شناسه نرخی را وارد کنید" value="<?php echo isset($data['inputs']['rateId']) ? htmlspecialchars($data['inputs']['rateId']) : ''; ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="voucherCode">VOUCHER code</label>
                        <input type="text" class="form-control" name="voucherCode" id="voucherCode" placeholder="کد ووچر را وارد کنید" value="<?php echo isset($data['inputs']['voucherCode']) ? htmlspecialchars($data['inputs']['voucherCode']) : ''; ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="pnr">Pnr</label>
                        <input type="text" class="form-control" name="pnr" id="pnr" placeholder="PNR را وارد کنید" value="<?php echo isset($data['inputs']['pnr']) ? htmlspecialchars($data['inputs']['pnr']) : ''; ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="ticketNumber">Ticket number</label>
                        <input type="text" class="form-control" name="ticketNumber" id="ticketNumber" placeholder="شماره بلیط را وارد کنید" value="<?php echo isset($data['inputs']['ticketNumber']) ? htmlspecialchars($data['inputs']['ticketNumber']) : ''; ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="passengerType">بزرگسال یا کودک</label>
                        <select class="form-control" name="passengerType" id="passengerType">
                            <option value="ADL" <?php echo (isset($data['inputs']['passengerType']) && $data['inputs']['passengerType'] == 'ADL') ? 'selected' : ''; ?>>بزرگسال (ADL)</option>
                            <option value="CHD" <?php echo (isset($data['inputs']['passengerType']) && $data['inputs']['passengerType'] == 'CHD') ? 'selected' : ''; ?>>کودک (CHD)</option>
                        </select>
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="from">From</label>
                        <input type="text" class="form-control" name="from" id="from" placeholder="مبدا را وارد کنید" value="<?php echo isset($data['inputs']['from']) ? htmlspecialchars($data['inputs']['from']) : ''; ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="to">To</label>
                        <input type="text" class="form-control" name="to" id="to" placeholder="مقصد را وارد کنید" value="<?php echo isset($data['inputs']['to']) ? htmlspecialchars($data['inputs']['to']) : ''; ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="flight">Flight</label>
                        <input type="text" class="form-control" name="flight" id="flight" placeholder="شماره پرواز را وارد کنید" value="<?php echo isset($data['inputs']['flight']) ? htmlspecialchars($data['inputs']['flight']) : ''; ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-4">
                        <label for="time">Time</label>
                        <input type="time" class="form-control" name="time" id="time" value="<?php echo isset($data['inputs']['time']) ? htmlspecialchars($data['inputs']['time']) : ''; ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="fare">Fare</label>
                        <input type="text" class="form-control" name="fare" id="fare" placeholder="مبلغ را وارد کنید" value="<?php echo isset($data['inputs']['fare']) ? htmlspecialchars($data['inputs']['fare']) : ''; ?>">
                    </div>
                    <div class="form-group col-md-4">
                        <label for="payment">Payment</label>
                        <input type="text" class="form-control" name="payment" id="payment" placeholder="روش پرداخت را وارد کنید" value="<?php echo isset($data['inputs']['payment']) ? htmlspecialchars($data['inputs']['payment']) : ''; ?>">
                    </div>
                </div>
                <div class="form-row">
                    <div class="form-group col-md-6">
                        <label for="payment">توضیحات بلیط (میتواند خالی باشد)</label>
                        <textarea class="form-control" rows="6" cols="8"  name="ticketdes" id="ticketdes">
                            <?php echo isset($data['inputs']['ticketdes']) ? ($data['inputs']['ticketdes']) : '
                            * حضور مسافر برای پرواز داخلی2ساعت و خارجی3 
ساعت قبل در فرودگاه الزاميست کانتر کنترل 30 دقيقه 
قبل پروازداخلی و 90 دقيقه قبل پرواز خارجی بسته 
خواهد شد

** استرداد این بليط بصورت آنلین و از طریق لينک 
مندرج در پيامک دریافتی که در زمان خرید به موبایل 
مسافر ارسال گردیده امکان پذیر است 

# برای اطلع از تغييرات احتمالی زمان پرواز خود حتما 
قبل از مراجعه به فرودگاه با شماره تلفن ۱۹۹ تماس 
بگيرید یا سایت )fids.airport.ir( چک کنيد
                            '; ?>
                        </textarea>
                    </div>
                    <div class="form-group col-md-6">
                        <label for="payment"> متن جرایم کنسلی(میتواند خالی باشد)</label>
                        <textarea name="cancelPenalty" style="width: 100%" rows="6" cols="8">
                            <?php echo isset($data['inputs']['cancelPenalty']) ? htmlspecialchars($data['inputs']['cancelPenalty']) : '
                              تا 12 ظهر 7 روز قبل پرواز 30 درصد جریمه 
تا 12 ظهر 3 روز قبل از پرواز 50 درصد جریمه 
تا 12 ظهر روز قبل از پرواز 70 درصد جریمه 
تا 6 ساعت قبل از پرواز 85 درصد جریمه 
به بعد فقط استرداد ماليات 
** برای مسير های خارجی معتبر نيست
                            '; ?>

                        </textarea>
                    </div>
                </div>
                <button type="submit" name="save_ticket" class="btn btn-success">ذخیره بلیط</button>
            </form>
        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!--<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>-->
<link rel="stylesheet" href="https://code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script>
    var ajaxurl = '<?php echo  admin_url('admin-ajax.php'); ?>' ;
</script>
<script>
    jQuery(document).ready(function($) {
        $("#passengerName").autocomplete({
            source: function(request, response) {
                $.ajax({
                    url: ajaxurl,
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'search_passenger_names',
                        search_term: request.term
                    },
                    success: function(data) {
                        response($.map(data, function(item) {
                            return {
                                label: item,
                                value: item,
                                passengerName: item
                            };
                        }));
                    }
                });
            },
            minLength: 2,
            select: function(event, ui) {
                // پر کردن فیلد نام مسافر
                $(this).val(ui.item.value);

                // دریافت کد ملی متناظر
                $.ajax({
                    url: ajaxurl,
                    method: 'POST',
                    dataType: 'json',
                    data: {
                        action: 'get_passenger_data',
                        passenger_name: ui.item.value
                    },
                    success: function(response) {
                        if (response.success && response.data.passport) {
                            $('#nationalPassport').val(response.data.passport);
                        }
                    }
                });

                return false;
            }
        }).autocomplete("instance")._renderItem = function(ul, item) {
            return $("<li>")
                .append("<div>" + item.label + "</div>")
                .appendTo(ul);
        };

        // امکان پر کردن با کلید Enter
        $('#passengerName').keypress(function(e) {
            if (e.which == 13) { // کلید Enter
                var currentText = $(this).val();
                if (currentText.length > 2) {
                    $.ajax({
                        url: ajaxurl,
                        method: 'POST',
                        dataType: 'json',
                        data: {
                            action: 'get_passenger_data',
                            passenger_name: currentText
                        },
                        success: function(response) {
                            if (response.success && response.data.passport) {
                                $('#nationalPassport').val(response.data.passport);
                            }
                        }
                    });
                }
                return false; // جلوگیری از ارسال فرم
            }
        });
    });

</script>

<style>
    /* استایل مخصوص لیست پیشنهادات */
    .ui-autocomplete {
        max-height: 200px;
        overflow-y: auto;
        overflow-x: hidden;
        background: #fff;
        border: 1px solid #ccc;
        z-index: 10000 !important;
    }

    .ui-menu-item {
        padding: 8px 15px;
        border-bottom: 1px solid #eee;
        cursor: pointer;
        text-align: right;
        direction: rtl;
    }

    .ui-menu-item:hover {
        background-color: #f5f5f5;
    }

    .ui-helper-hidden-accessible {
        display: none;
    }
</style>
