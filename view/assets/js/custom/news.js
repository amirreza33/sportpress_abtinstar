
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

            const newsItems = response.data.news;
            const pagination = response.data.pagination;
            newsContainer.empty();

            newsContainer.html(
                newsItems.map(item => generateCartHtml(item, news_config.news_single_url)).join('')
            );

            // . رندر کردن صفحه‌بندی (با استفاده از تابع در فایل مجزا)
            renderPagination(pagination, 'pagination')
        },
        error: function(err) {
            console.error('Error loading news:', err);
            newsContainer.css('opacity', '1');
        }
    });
}

/**
 * تابع کمکی برای جایگزینی تابع PHP category_and_time_news
 * این تابع دقیقاً همان ساختار HTML و استایل‌های شما را تولید می‌کند
 */
const renderCategoryAndTime = (category, time, categoryColor = 'var(--primary-red)', color = 'var(--primary-white)', opacity = 50) => {
    const opacityDecimal = opacity / 100;

    return `
        <div class="text-sm flex flex-col md:flex-row md:items-center !mb-3 w-full">
            <!-- بخش دسته‌بندی -->
            <span class="block md:inline-block line-clamp-2 leading-tight mb-1 md:mb-0 md:mr-2 px-2 font-normal"
                  style="color: ${categoryColor}; max-width: 80%;">
                ${category || ''}
            </span>

            <!-- جداکننده -->
            <span class="hidden md:inline-block w-[2px] h-3 mx-1"
                  style="background-color: ${color}; opacity: ${opacityDecimal};">
            </span>

            <!-- بخش زمان -->
            <span class="whitespace-nowrap font-light"
                  style="color: ${color}; opacity: ${opacityDecimal};">
                ${time || ''}
            </span>
        </div>
    `;
};

/**
 * تولید کارت خبر نهایی
 */
const generateCartHtml = (item, newsSingleUrl) => {
    // ۱. تولید بخش دسته‌بندی و زمان با استفاده از تابع کمکی بالا
    const categoryTimeHtml = renderCategoryAndTime(
        item.categoryName,
        item.time_ago,
        'var(--primary-red)',
        'var(--primary-white)',
        50
    );
    console.log(item.thumbnail_url);
    // ۲. ساخت کل کارت
    return `
        <article class="w-full !bg-[var(--surface-section)] relative !h-[450px] flex flex-col shadow-md overflow-hidden !rounded-2xl transition-shadow duration-[1200ms] !mb-2 md:!mb-20">

            <!-- بخش تصویر -->
            <div class="w-full aspect-video overflow-hidden">
                ${item.thumbnail_url
        ? `<img class="w-full h-full object-cover" src="${item.thumbnail_url}" alt="${item.post_title}">`
        : `<div class="w-full h-full bg-gray-700 flex items-center justify-center">
                        <span class="text-gray-400 text-sm">بدون تصویر</span>
                       </div>`
    }
            </div>

            <!-- بخش محتوا -->
            <div class="!bg-[var(--surface-section)] !p-5 flex flex-col flex-grow">

                <!-- عنوان خبر -->
                <h3 class="!text-[var(--primary-white)] line-clamp-2 min-h-[3em] mb-auto">
                    ${item.post_title}
                </h3>

                <!-- بخش پایین (دسته بندی + دکمه) -->
                <div class="mt-4 w-full">
                    
                    <!-- استفاده از HTML تولید شده از تابع کمکی -->
                    ${categoryTimeHtml}

                    <!-- دکمه مشاهده بیشتر -->
                    <a href="${newsSingleUrl}${item.post_name}"
                       class="cursor-pointer !text-[var(--primary-white)] !w-full px-4 flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[var(--primary-red)] !mt-2">
                        مشاهده بیشتر
                    </a>
                </div>
            </div>
        </article>
    `;
};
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