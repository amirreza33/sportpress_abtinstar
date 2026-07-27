
    let currentFilters = {}; // فیلترهای فعال
    $(document).on('click', '.page-btn', function(e){
    e.preventDefault();
    let page = $(this).data('page');

    loadMatches(page,currentFilters)

});

    $(document).ready(function() {
    // وقتی دکمه با name apply-filter کلیک شد
    $('button[name="apply-filter"]').on('click', function(e) {
        e.preventDefault(); // جلوی submit شدن فرم و رفرش صفحه

        // گرفتن مقادیر فیلترها
        const gender = $('input[name="gender"]').val();
        const competitionType = $('input[name="competition_type"]').val();
        const category = $('input[name="category"]').val();

        currentFilters = {
            gender: gender,
            competition_type: competitionType,
            category: category
        };
        // نمونه AJAX به سرور
        loadMatches(1,currentFilters)
    });
});
    function loadMatches(page = 1, filters = {})
    {
        let url = new URL(window.location.href);
        url.searchParams.set('page_num', page);
        window.history.replaceState({}, '', url);
        // 1) خالی کردن کامل لیست قبلی
        $("#matches").empty();
        $("#pagination").empty();
        // نمایش لودر
        $('#matchesLoader').removeClass('hidden');
        $.ajax({
        url: config.ajax_url, // آدرس سرور
        type: 'POST',
        data: {
        action: 'get_matches',
        page_num: page,
        gender: filters.gender || '',
        competition_type: filters.competition_type || '',
        category: filters.category || ''
    },
        success: function(response) {
            const matches = response.data.matches.data ?? [];
            const pagination = response.data.matches.pagination ?? {};
            const users = response.data.users ?? [];

            $('#matchesLoader').addClass('hidden'); // مخفی کردن لودر
            // 2) اگر خالی بود، پیام بده
            if (matches.length === 0) {
                $("#matches").html('<p class="!text-white text-center">موردی یافت نشد...</p>');
                    return;
            }
            $("#matches").html(response.data.html);
        // ───────────────────────────
        //     ساخت پیجینیشن جدید
        // ───────────────────────────
        buildPagination(pagination);

    },
        error: function(err) {
        console.error('خطا در ارسال:', err);
    }
    });
    }
    function buildPagination(p) {

    let html = '';

    if (p.total_pages <= 1) {
    $("#pagination").html('');
    return;
}

    html += `<div class="mt-6 flex justify-center items-center space-x-2 flex-wrap gap-2">`;

    // دکمه قبلی
    if (p.current_page > 1) {
    html += `<a href="?page_num=${p.current_page-1}"
            class="page-btn cursor-pointer !text-white w-[80px] flex justify-center items-center h-[35px]
                 !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]" data-page="${p.current_page-1}" >قبلی</a>`;
} else {
    html += `<span class="cursor-not-allowed !text-white w-[80px] flex justify-center items-center h-[35px]
                  !border-2 rounded-[12px] !border-gray-700 bg-gray-800">قبلی</span>`;
}

    // شماره صفحات
    const total = p.total_pages;
    const current = p.current_page;
    const range = 2;
    let last = 0;

    for (let i = 1; i <= total; i++) {
    if (i === 1 || i === total || (i >= current - range && i <= current + range)) {

    if (last && i - last > 1) {
    html += `<span class="cursor-default !text-white w-[40px] flex justify-center items-center h-[35px]">…</span>`;
}
    last = i;

    if (i === current) {
    html += `<span class="cursor-pointer !text-white w-[40px] flex justify-center items-center h-[35px]
                          !border-2 rounded-[12px] !border-[#CA0000] bg-[#CA0000] font-bold">${i}</span>`;
} else {
    html += ` <a href="?page_num=${i}" data-page="${i}"
                         class="page-btn cursor-pointer !text-white w-[40px] flex justify-center items-center h-[35px]
                         !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]">${i}</a>`;
}
}
}

    // دکمه بعدی
    if (p.current_page < p.total_pages) {
    html += `<a href="?page_num=${p.current_page + 1}" data-page="${p.current_page + 1}"
                 class="page-btn cursor-pointer !text-white w-[80px] flex justify-center items-center h-[35px]
                 !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]">بعدی</a>`;
} else {
    html += `<span class="cursor-not-allowed !text-white w-[80px] flex justify-center items-center h-[35px]
                  !border-2 rounded-[12px] !border-gray-700 bg-gray-800">بعدی</span>`;
}

    html += `</div>`;

    $("#pagination").html(html);

}


