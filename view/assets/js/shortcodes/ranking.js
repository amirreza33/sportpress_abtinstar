$(document).ready(function() {
    let rankingSection         = $('#manualRanking');
    let manualRankingU21       = $('#manualRankingU21');
    let DBRanking              = $('#DBRanking');
    let initialGender        = rankingSection.data('gender'); // جنسیتی که در HTML تعریف شده

    // ذخیره داده‌ها در یک آبجکت
    let content = {};

    // اگر داده‌های اولیه (مثلاً مرد) در HTML وجود دارد، آن را ذخیره کن
    if (initialGender) {
        // Initialize the object for this gender if it doesn't exist
        if (!content[initialGender])
        {
            content[initialGender] = {};
        }

        content[initialGender]['manual_ranking'] = rankingSection.html();
        content[initialGender]['ranking_db']     = DBRanking.html();
        content[initialGender]['manual_ranking_u21']     = manualRankingU21.html();
    }

    $('.tab-item').on('click', function() {
        let targetGender = $(this).data('gender');
        rankingSection.removeClass('!border');
        rankingSection.removeClass('!border-neutral-700/80');

        manualRankingU21.removeClass('!border');
        manualRankingU21.removeClass('!border-neutral-700/80');

        DBRanking.removeClass('!border');
        DBRanking.removeClass('!border-neutral-700/80');

        // 1. چک کن آیا داده‌ها قبلاً لود شده‌اند؟
        if (content[targetGender]) {
            // اگر بله، فقط نمایش بده
            set_response({ success: true, data: content[targetGender] }, targetGender);
        }else
        {
            // 2. اگر نه، لودینگ نشان بده و درخواست بفرست
            $('#RankingSection').html(showLoading());
            $.ajax({
                url: config.ajax_url,
                type: 'POST',
                data: {
                    action: 'get_rankings_ajax',
                    gender: targetGender,
                    count: config.count,
                    is_home : config.is_home
                },
                success: function(response) {
                    // فرض می‌کنیم پاسخ AJAX به صورت { success: true, data: 'html' } است
                    // اگر پاسخ شما مستقیماً HTML است، باید کد را کمی تغییر دهیم
                    set_response(response, targetGender);
                },
                error: function() {
                    $('#RankingSection').html('<p>خطا در بارگذاری.</p>');
                }
            });
        }

    });

    function set_response(response, targetGender) {
        $('#RankingSection').empty();
        // اگر پاسخ AJAX به صورت آبجکت با success و data باشد:
        if (response.success && response.data) {
            if (response.data.manual_ranking != '')
            {
                rankingSection.addClass('!border');
                rankingSection.addClass('!border-neutral-700/80');
            }
            rankingSection.html(response.data.manual_ranking);
            rankingSection.data('gender', targetGender);
            content[targetGender] = response.data; // ذخیره برای دفعات بعد

            DBRanking.html(response.data.ranking_db);
            DBRanking.data('gender', targetGender);
            if (response.data.ranking_db != '')
            {
                DBRanking.addClass('!border');
                DBRanking.addClass('!border-neutral-700/80');
            }

            manualRankingU21.html(response.data.manual_ranking_u21);
            manualRankingU21.data('gender', targetGender);
            if (response.data.manual_ranking_u21 != '')
            {
                manualRankingU21.addClass('!border');
                manualRankingU21.addClass('!border-neutral-700/80');
            }
        }
        else {
            $('#RankingSection').html('<p>داده‌ای برای نمایش یافت نشد.</p>');
        }
    }
});
