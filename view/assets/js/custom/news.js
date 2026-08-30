
function loadNews(categorySlug = 'all',page_num = 1) {
    const newsContainer = $('#news-container');
    const ajaxUrl = news_config.ajax_url;

    newsContainer.css('opacity', '0.5');

    $.ajax({
        url: ajaxUrl,
        type: 'POST',
        data: {
            action: 'get_news_ajax',
            category: categorySlug,
            page_num : page_num
        },
        success: function(response) {
            newsContainer.css('opacity', '1');

            if (!response.success || response.data.length === 0) {
                newsContainer.html('<p class="col-span-3 text-center text-white">موردی یافت نشد...</p>');
                return;
            }

            const news_html = response.data.news_html;
            const pagination = response.data.pagination;
            newsContainer.empty();

            newsContainer.html(news_html);

            // . رندر کردن صفحه‌بندی (با استفاده از تابع در فایل مجزا)
            renderPagination(pagination, 'pagination')
        },
        error: function(err) {
            console.error('Error loading news:', err);
            newsContainer.css('opacity', '1');
        }
    });
}

let slug;
$(document).on('click', '.category-item', function() {
    slug = $(this).data('slug');
    $('.category-item').removeClass('bg-[var(--primary-red)]');
    // ۲. اضافه کردن کلاس فعال به آیتم کلیک شده
    $(this).addClass('bg-[var(--primary-red)]');
    loadNews(slug);
});
$(document).on('click', '.page-btn', function() {
    const pageNum = $(this).data('page');
    loadNews(slug,pageNum);
});