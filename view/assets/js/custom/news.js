
function loadNews(categorySlug = 'all') {
    const newsContainer = $('#news-container');
    const ajaxUrl = news_config.ajax_url;

    newsContainer.css('opacity', '0.5');

    $.ajax({
        url: ajaxUrl,
        type: 'POST',
        data: {
            action: 'get_news_ajax',
            category: categorySlug
        },
        success: function(response) {
            newsContainer.css('opacity', '1');

            if (!response.success || response.data.length === 0) {
                newsContainer.html('<p class="col-span-3 text-center text-white">موردی یافت نشد...</p>');
                return;
            }

            const news = response.data;
            newsContainer.empty();

            news.forEach(function(item) {
                const cardHtml = `
                    <article class="flex flex-row items-stretch justify-start bg-top bg-no-repeat bg-cover overflow-hidden !rounded-2xl transition-shadow duration-[1200ms] !mb-20">
                        <div  class="w-full">
                            <div class="flex flex-col gap-0">
                                <div class="w-full aspect-video overflow-hidden">
                                    <img class="w-full h-full object-cover" src="${item.thumbnail_url}" alt="${item.post_title}">
                                </div>
                                <div class="!bg-[var(--surface-section)] !p-5 flex flex-col justify-between">
                                    <h3 class="!text-white !text-[20px] !mb-[3vw]">${item.post_title}</h3>
                                    <p class="text-sm flex items-center">
                                        <span class="m-0 mr-2 px-2 text-[var(--primary-red)] text-[14px] font-normal">${item.categoryName}</span>
                                        <span class="inline-block w-[2px] h-3 bg-[#fff] opacity-50"></span>
                                        <span class="!font-bold p-0 text-[#fff] font-bold text-[14px] font-light opacity-50 px-2">${item.time_ago}</span>
                                    </p>
                                    <a href="" class="cursor-pointer !text-white w-auto px-4 flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[var(--primary-red)] !mt-5">مشاهده بیشتر</a>
                                </div>
                            </div>
                        </div>
                    </article>
                `;
                newsContainer.append(cardHtml);
            });
        },
        error: function(err) {
            console.error('Error loading news:', err);
            newsContainer.css('opacity', '1');
        }
    });
}


$(document).on('click', '.category-item', function() {
    const slug = $(this).data('slug');
    loadNews(slug);
});
