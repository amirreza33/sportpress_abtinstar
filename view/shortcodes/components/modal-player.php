<div id="overlay" class="hidden cursor-pointer  fixed inset-0 bg-[var(--secondary-color)]/70  z-40">
    <button class="btn-close !p-[10px] !rounded-[50px] !shadow-none absolute top-6 right-6 z-[60] hover:scale-110 transition-transform duration-200 !bg-[var(--surface-box)]">
        <svg width="28" height="28" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
            <path d="M18 6L6 18" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
            <path d="M6 6L18 18" stroke="white" stroke-width="2.5" stroke-linecap="round"/>
        </svg>
    </button>
</div>
<div id="modal" class="!mt-10 md:!mt-auto hidden p-4 scroll-container fixed top-1/2 left-1/2 -translate-x-1/2 -translate-y-1/2 bg-[var(--surface--base)] text-[var(--primary-white)] rounded-xl shadow-lg w-[90%] max-w-md p-6 z-50 w-11/12 !max-w-[1280px] h-5/6 max-h-[680px] rounded-lg shadow-2xl p-0 lg:px-6 custom-scroll !overflow-y-scroll">

    <?= $comparison_component->render_header(); ?>
    <!-- باکس جستجو -->
    <div class="cursor-pointer relative mx-auto !my-6 px-4">
        <div class="relative !w-[450px] mx-auto">
            <!-- آیکون سرچ -->
            <svg id="search-btn" class="absolute left-4 top-1/2 -translate-y-1/2" width="20" height="20" viewBox="0 0 24 24" fill="none">
                <path d="M15.5 14H14.71L14.43 13.73C15.41 12.59 16 11.11 16 9.5C16 5.91 13.09 3 9.5 3C5.91 3 3 5.91 3 9.5C3 13.09 5.91 16 9.5 16C11.11 16 12.59 15.41 13.73 14.43L14 14.71V15.5L19 20.49L20.49 19L15.5 14ZM9.5 14C7.01 14 5 11.99 5 9.5C5 7.01 7.01 5 9.5 5C11.99 5 14 7.01 14 9.5C14 11.99 11.99 14 9.5 14Z" fill="var(--secondary-color)"/>
            </svg>

            <!-- اینپوت سرچ -->
            <input
                    id="player-search"
                    type="text"
                    placeholder="جست و جو بازیکن..."
                    class="w-full h-12 pr-12 pl-4 rounded-xl bg-[var(--surface--base)] border border-[var(--secondary-color)]/30 text-[var(--primary-white)] placeholder-[var(--secondary-color)] focus:outline-none focus:!border-2 focus:!shadow-md focus:!border-[var(--primary-red)] focus:ring-1 focus:ring-[var(--primary-pink)]/50 transition-all duration-300 text-sm font-primary">
        </div>

        <div id="players-grid" class="grid !grid-cols-2 sm:!grid-cols-3 md:!grid-cols-4 lg:!grid-cols-8 gap-4 !mt-10">

        </div>

    </div>

</div>

