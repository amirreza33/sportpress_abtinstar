/**
 * تابع تولید و نمایش صفحه‌بندی
 * @param {Object} pagination - شامل {total_pages, current_page}
 * @param {string} containerId - آیدی المنت مقصد
 */
function renderPagination(pagination, containerId) {
    const { total_pages, current_page } = pagination;
    const container = document.getElementById(containerId);

    if (total_pages <= 1) container.innerHTML = '';

    let html = `
    <div class="flex justify-center items-center space-x-2 flex-wrap gap-2">
        <!-- دکمه قبلی -->
        ${current_page > 1
        ? `<span href="?page_num=${current_page - 1}" data-page="${current_page - 1}" class="page-btn cursor-pointer !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]">قبلی</span>`
        : `<span class="cursor-not-allowed !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-gray-700 bg-gray-800">قبلی</span>`
    }

        <!-- شماره صفحات -->
        ${generatePageNumbers(total_pages, current_page)}

        <!-- دکمه بعدی -->
        ${current_page < total_pages
        ? `<span href="?page_num=${current_page + 1}" data-page="${current_page + 1}" class="page-btn cursor-pointer !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]" >بعدی</span>`
        : `<span class="cursor-not-allowed !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-gray-700 bg-gray-800">بعدی</span>`
    }
    </div>`;

    container.innerHTML = html;
}

function generatePageNumbers(total, current) {
    let pages = [];
    let range = 2;
    let output = "";
    let last = 0;

    for (let i = 1; i <= total; i++) {
        if (i === 1 || i === total || (i >= current - range && i <= current + range)) {
            pages.push(i);
        }
    }

    pages.forEach(i => {
        if (last && i - last > 1) {
            output += '<span class="cursor-default !text-white w-[40px] flex justify-center items-center h-[35px]">…</span>';
        }

        if (i === current) {
            output += `<span class="cursor-pointer !text-white w-[40px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] bg-[#CA0000] font-bold">${i}</span>`;
        } else {
            output += `<span href="?page_num=${i}" class="page-number page-btn cursor-pointer !text-white w-[40px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]" data-page="${i}">${i}</span>`;
        }
        last = i;
    });
    return output;
}

// نحوه استفاده:
// const paginationData = { total_pages: 10, current_page: 5 };
// renderPagination(paginationData, 'pagination');
