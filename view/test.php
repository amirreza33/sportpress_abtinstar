<script type="text/javascript">
    jQuery(document).ready(function($){

        // اضافه کردن چک‌باکس کنار هر فیلد
        $('#round1-form .form-group.col-md-3').each(function(){
            var $select = $(this).find('select');
            var selectId = $select.attr('id');
            var $label = $(this).find('label');

            // ایجاد چک‌باکس
            var $checkbox = $('<input>', {
                type: 'checkbox',
                class: 'lock-field',
                id: 'lock_' + selectId,
                'data-target': selectId
            });

            // ایجاد لیبل برای چک‌باکس
            var $checkboxLabel = $('<label>', {
                for: 'lock_' + selectId,
                text: ' قفل کردن',
                style: 'margin-right: 10px; font-size: 12px; color: #666;'
            });

            // افزودن چک‌باکس به کنار لیبل اصلی
            $label.after($checkboxLabel).after($checkbox);
        });

        // رویداد کلیک برای پر کردن رندوم
        $('#random_fill_btn').click(function(){
            // لیست تیم‌ها (مقادیر option غیر خالی به جز "rest")
            var teams = [];
            $('#round1-form select').first().find('option').each(function(){
                var val = $(this).val();
                if(val !== '' && val !== 'rest') {
                    teams.push(val);
                }
            });

            var slots = $('#round1-form select').length;
            var teamCount = teams.length;

            // فیلدهای قفل‌شده را شناسایی و از لیست تیم‌های قابل تخصیص حذف می‌کنیم
            var lockedValues = {};
            var lockedPositions = [];

            $('#round1-form .lock-field:checked').each(function(){
                var targetId = $(this).data('target');
                var $select = $('#' + targetId);
                var currentValue = $select.val();

                if(currentValue && currentValue !== 'rest') {
                    // حذف این تیم از لیست تیم‌های قابل تخصیص
                    var index = teams.indexOf(currentValue);
                    if(index !== -1) {
                        teams.splice(index, 1);
                    }
                }

                // ذخیره موقعیت و مقدار فیلد قفل شده
                var position = $select.attr('name').match(/\[(\d+)\]/)[1];
                lockedValues[position] = currentValue;
                lockedPositions.push(parseInt(position));
            });

            // کپی آرایه تیم‌های باقی‌مانده و رندوم کردن
            var shuffled = teams.slice();
            for (let i = shuffled.length - 1; i > 0; i--) {
                const j = Math.floor(Math.random() * (i + 1));
                [shuffled[i], shuffled[j]] = [shuffled[j], shuffled[i]];
            }

            var restCount = slots - teamCount - lockedPositions.length;
            var restVal = 'rest';

            // ایجاد آرایه نهایی
            var finalArr = new Array(slots);

            // اول مقادیر قفل‌شده را قرار می‌دهیم
            for(var pos in lockedValues) {
                finalArr[pos - 1] = lockedValues[pos];
            }

            // سپس تیم‌های رندوم را در جایگاه‌های خالی قرار می‌دهیم
            var teamIndex = 0;
            for(let i = 0; i < slots; i++) {
                if(!finalArr[i]) {
                    if(teamIndex < shuffled.length) {
                        finalArr[i] = shuffled[teamIndex++];
                    } else {
                        finalArr[i] = restVal;
                    }
                }
            }

            // بررسی برای جلوگیری از استراحت پشت سرهم (برای جایگاه‌های غیرقفل)
            function adjustRestPositions(arr, lockedPositions) {
                for(let attempt = 0; attempt < 100; attempt++) {
                    let hasConsecutive = false;

                    for(let k = 0; k < arr.length - 1; k++) {
                        // اگر هر دو جایگاه قفل نیستند و هر دو rest هستند
                        if(!lockedPositions.includes(k + 1) && !lockedPositions.includes(k + 2) &&
                            arr[k] === restVal && arr[k + 1] === restVal) {
                            hasConsecutive = true;

                            // پیدا کردن جایگاه غیر rest برای جابجایی
                            for(let j = 0; j < arr.length; j++) {
                                if(!lockedPositions.includes(j + 1) && arr[j] !== restVal &&
                                    (j === 0 || arr[j-1] !== restVal) &&
                                    (j === arr.length - 1 || arr[j+1] !== restVal)) {
                                    // جابجایی
                                    [arr[k], arr[j]] = [arr[j], arr[k]];
                                    break;
                                }
                            }
                            break;
                        }
                    }

                    if(!hasConsecutive) return arr;
                }
                return arr;
            }

            finalArr = adjustRestPositions(finalArr, lockedPositions);

            // پر کردن فیلدها
            $('#round1-form select').each(function(index){
                // اگر فیلد قفل شده باشد، مقدار آن را تغییر نمی‌دهیم
                var $checkbox = $('#lock_' + $(this).attr('id'));
                if($checkbox.is(':checked')) {
                    return true; // ادامه به فیلد بعدی
                }

                var val = finalArr[index] || restVal;
                $(this).val(val).trigger('change');

                var selectId = $(this).attr('id');
                if(selectId){
                    var select2ContainerId = 'select2-' + selectId + '-container';
                    $('#' + select2ContainerId).text(
                        val === restVal ? 'استراحت' : $(this).find('option[value="' + val + '"]').text()
                    );
                }

                var option = $(this).find('option[value="' + val + '"]');
                if(option.length){
                    option.prop('selected', true).trigger('click');
                }
            });
        });

        // رویداد تغییر چک‌باکس (تغییر ظاهر فیلد قفل شده)
        $(document).on('change', '.lock-field', function(){
            var targetId = $(this).data('target');
            var $select = $('#' + targetId);
            var $formGroup = $select.closest('.form-group.col-md-3');

            if($(this).is(':checked')) {
                $formGroup.addClass('locked-field');
                $select.prop('disabled', true);
                $select.css({
                    'background-color': '#f0f0f0',
                    'border-color': '#ccc'
                });
            } else {
                $formGroup.removeClass('locked-field');
                $select.prop('disabled', false);
                $select.css({
                    'background-color': '',
                    'border-color': ''
                });
            }
        });
    });
</script>

<style>
    .locked-field label {
        color: #28a745 !important;
        font-weight: bold;
    }
    .locked-field select {
        border: 2px solid #28a745 !important;
    }
</style>