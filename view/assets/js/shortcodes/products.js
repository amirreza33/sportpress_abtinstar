function loadProducts(page_num = 1) {
    const Container = $('#container');
    const ajaxUrl = config.ajax_url;

    Container.css('opacity', '0.5');

    $.ajax({
        url: ajaxUrl,
        type: 'POST',
        data: {
            action: 'get_products_ajax',
            page_num : page_num
        },
        success: function(response) {
        Container.css('opacity', '1');

        if (!response.success || response.data.length === 0) {
            Container.html('<p class="col-span-3 text-center text-white">موردی یافت نشد...</p>');
            return;
    }

    const html = response.data.html;
    const pagination = response.data.pagination;
    Container.empty();
    Container.html(html);

    // . رندر کردن صفحه‌بندی (با استفاده از تابع در فایل مجزا)
    renderPagination(pagination, 'pagination')
    },
    error: function(err) {
        Container.css('opacity', '1');
    }
    });
}

$(document).on('click', '.page-btn', function() {
    const pageNum = $(this).data('page');
    loadProducts(pageNum);
});