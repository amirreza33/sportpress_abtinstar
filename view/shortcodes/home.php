<?php

use AsInc\Helper;

$controller   = new \App\controller\matchesController();
$result       =  $controller->get_matches();


// DEBUG
if (empty($result)) {
    echo '<!-- DEBUG home.php: result is EMPTY -->';
} else {
    echo '<!-- DEBUG home.php: keys = ' . implode(',', array_keys($result)) . ' -->';
    echo '<!-- DEBUG home.php: matches count = ' . count($result['matches']['data'] ?? []) . ' -->';
    echo '<!-- DEBUG home.php: html length = ' . strlen($result['html'] ?? '') . ' -->';
}


$matches      = $result['matches']['data'] ?? [];
$pagination      = $result['matches']['pagination'];
$users        = $result['users'];
$selected_category = 'all';
$selected_gender = '';
$selected_competition_type = '';
$current_page = $result['current_page'] ?? 1;
$component  = new \App\inc\Frontend\Components\Component();

if (isset($result['formData']['category']))
{
    $selected_category = $result['formData']['category'];

}
if (isset($result['formData']['gender']))
{
    $selected_gender = $result['formData']['gender'];

}
if (isset($result['formData']['competition_type']))
{
    $selected_competition_type = $result['formData']['competition_type'];

}

// فیلترهای فعلی از URL خوانده می‌شوند تا لینک صفحه مسابقات قابل اشتراک باشد.
$selected_category = $selected_category ?: 'all';
$page_id                              = get_option('as_player_single_page_id');
$player_single_page_url              = get_permalink($page_id);

$page_id                              = get_option('as_games_match_page_id');
$games_match_page_url                 = get_permalink($page_id);
?>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . 'assets/css/shortcodes/general.css' ?>">
<style>
    .empty-winners {
        flex: 1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        gap: 6px;
        color: var(--text-muted);
        font-size: 12px;
        padding: 16px 0;
    }
    .empty-winners svg { opacity: 0.5;
    }

</style>
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>
<section class=" flex flex-column justify-center items-center !w-[100%]" >
    <input type="hidden" value="<?= $current_page ?>" name="current_page">
    <div class="bg-[#222128] [@media(max-width:680px)]:!px-7 flex flex-col-reverse md:flex-row justify-between w-[100%]">
        <div class=" max-w-[1438px] overflow-hidden mx-auto flex flex-col-reverse md:flex-row gap-10 w-full">

            <?php $image = Helper::getAvatar('image_match_attachment_id'); ?>
            <!-- تصویر -->
            <div class="md:w-[43%] flex justify-center items-center">
                <img class="[@media(max-width:680px)]:rounded-md [@media(max-width:680px)]:mb-3 md:w-auto md:h-auto scale-x-[-1]" src="<?= $image?>" alt="">
            </div>

            <!-- متن -->
            <div class="text-center !px-3 pt-2 md:text-right md:w-[48%]">
                <div>
                    <h2 class="text-white !text-[40px] md:!text-[50px] mb-2">مسابقات بیلیارد</h2>
                    <div class="lg:!ml-[20%]">
                    <span class="text-white text-[14px] font-normal text-justify leading-6">
                        مسابقات بیلیارد یکی از جذاب‌ترین رویدادهای ورزشی–تفریحی در ایران و جهان است که هر ساله طرفداران بسیاری را به سالن‌های بیلیارد می‌کشاند.
                    </span>
                    </div>
                </div>
                <div class="mt-6 sm:mt-0 h-[55%] grid grid-cols-1 [@media(max-width:767px)]:justify-items-center  md:grid-cols-2 !mt-6 w-[100%]">
                    <div class="!bg-white !w-[186px] md:!w-[93px]  lg:!w-[186px] !h-[43px] rounded-[50px] text-center flex justify-center items-center">
                        <a href="<?php echo  \AsInc\Helper::route("register") ; ?>" class="!font-bold !text-[#222128] !w-full">ثبت نام</a>
                    </div>

                    <div class="hidden md:block relative">
                        <div class="!mb-[30px] !mr-[30px]  w-[50px] h-[50px] !border-[7px] !border-white rounded-full !text-white flex justify-center items-center">
                            8
                        </div>

                        <div class="  w-[468px] h-0 opacity-100 rounded-full !rotate-[-4.54deg] !border-t-[15px] !border-white"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>


    <div class="section-main mt-3">


        <form class="matches-filter-form matches-desktop-filter-form">
            <div class="hidden md:grid mx-auto w-full justify-items-center justify-center !space-x-1 justify-items-center pt-5
            grid-cols-2
            gap-7
           max-w-[1200px]
            md:grid-cols-4
            lg:grid-cols-5
            xl:grid-cols-7

           " x-data="{selectedCategory: '<?= $selected_category ?>'}" >

                <div class="relative !mx-0 w-[90px] sm:w-[100px]" x-data="{open:false, selected: '<?= $selected_gender ?>' , selectedName: '<?= $result['selectedGender'] ?>'}" x-on:click.away="open = false"
                >
                    <!-- دکمه انتخاب فعلی -->
                    <div @click="open = !open"  class="sm:text-[14px] text-[13px] !text-center !bg-black !text-white w-[100%] flex justify-center items-center h-[40px] !border-2 !rounded-[67px] !border-[#CA0000] hover:!bg-[#CA0000]">
                        <span x-text="selectedName || 'جنسیت'"></span>
                        <svg class="w-4 h-4 mr-2 text-white transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>
                    <!-- لیست گزینه‌ها -->
                    <ul x-show="open" class="absolute top-full left-0 w-full mt-1 bg-black !border-2 !border-[#CA0000] rounded-lg  z-10">
                        <?php if (isset($result['terms']['gender'])) { ?>
                            <li data-id="" :class="selected === '' ? 'bg-[#ca0000]' : ''"   @click="selectedName = 'جنسیت'; selected = ''; open = false" class="py-2 hover:bg-red-600 cursor-pointer text-[13px] !text-white rounded-lg !text-center">انتخاب کنید</li>
                            <?php foreach ($result['terms']['gender'] as $term) { ?>
                                <li  data-id="<?= $term['id'] ?>" :class="selected === '<?= $term['id'] ?>' ? 'bg-[#ca0000]' : ''" @click="selectedName = '<?= $term['name'] ?>'; selected = '<?= $term['id'] ?>'; open = false" class="px-4 py-2 hover:bg-red-600 cursor-pointer !text-white rounded-lg !text-center"><?= $term['name'] ?? '' ?></li>
                            <?php } } ?>
                    </ul>
                    <!-- input مخفی برای ارسال به سرور -->
                    <input type="hidden" name="gender" :value="selected">
                </div>
                <div class="relative w-[90px] sm:w-[100px]" x-data="{open:false, selected: '<?= $selected_competition_type ?>', selectedName: '<?= $result['selectedCompetitionType'] ?>'}" x-on:click.away="open = false">
                    <!-- دکمه انتخاب فعلی -->
                    <div @click="open = !open"  class="text-[13px] sm:text-[14px]  !text-center !text-white w-[100%] flex justify-center items-center h-[40px] !border-2 !rounded-[67px] !border-[#CA0000] !bg-black hover:!bg-[#CA0000]">
                        <span x-text="selectedName || 'نوع مسابقه'"></span>
                        <svg class="w-4 h-4 mr-2 text-white transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" />
                        </svg>
                    </div>

                    <!-- لیست گزینه‌ها -->
                    <ul x-show="open" class="absolute top-full left-0 w-full mt-1 bg-black !border-2 !border-[#CA0000] rounded-lg  z-10">
                        <?php if (isset($result['terms']['competition_type'])) { ?>
                            <li :class="selected === '' ? 'bg-[#ca0000]' : ''"   @click="selectedName = 'نوع مسابقه'; selected = ''; open = false" class="py-2 hover:bg-red-600 cursor-pointer text-[13px] !text-white rounded-lg !text-center">انتخاب کنید</li>

                            <?php foreach ($result['terms']['competition_type'] as $term) { ?>
                                <li :class="selected === '<?= $term['id'] ?>' ? 'bg-[#ca0000]' : ''" @click="selectedName = '<?= $term['name'] ?>'; selected = '<?= $term['id'] ?>'; open = false" class="px-4 py-2 hover:bg-red-600 cursor-pointer !text-white rounded-lg !text-center text-[14px]"><?php echo $term['name'] ?? ''?></li>
                            <?php } } ?>
                    </ul>
                    <input type="hidden" name="competition_type" :value="selected">
                </div>

                <?php foreach ($result['match_types'] as $key=>$type){  ?>
                    <div @click="selectedCategory = '<?= $key ?>'"
                         :class="selectedCategory === '<?= $key ?>' ? 'bg-[#ca0000]' : ''" class="cursor-pointer !text-white w-[90px] sm:w-[100px] flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[#CA0000]"><?= $type ?></div>

                <?php }?>
                <input type="hidden" name="category" :value="selectedCategory">
                <button class="!bg-[#CA0000] cursor-pointer !text-white w-[90px] sm:w-[100px] flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[#CA0000]" name="apply-filter" type="submit">اعمال فیلتر</button>
            </div>
        </form>


        <div x-data="{open:false}"
             x-effect="document.body.style.overflow = open ? 'hidden' : 'auto'"
             class="relative !mt-[20px] flex justify-center items-center">

            <!-- دکمه همبرگری -->
            <button
                    @click="open = true"
                    class="md:hidden flex items-center justify-center rounded-lg border-[#CA0000] z-[9999] relative flex justify-center items-center !bg-black !border-2 !text-white !border-[#CA0000] px-3">
                ☰
            </button>

            <!-- لایه تاریک -->
            <div
                    x-show="open"
                    @click="open = false"
                    x-transition.opacity.duration.300ms
                    class="fixed inset-0 bg-black bg-opacity-70 z-[9998]">
            </div>

            <!-- پنل منو -->
            <div
                    x-show="open"
                    x-transition:enter="transition duration-300 transform"
                    x-transition:enter-start="translate-x-full opacity-0"
                    x-transition:enter-end="translate-x-0 opacity-100"
                    x-transition:leave="transition duration-300 transform"
                    x-transition:leave-start="translate-x-0 opacity-100"
                    x-transition:leave-end="translate-x-full opacity-0"
                    class="fixed top-0 right-0 !w-[90%] h-[100%] bg-black z-[9999]
               rounded-b-3xl shadow-2xl overflow-y-auto ">

                <div class="p-5">

                    <!-- دکمه بستن -->
                    <button
                            @click="open = false"
                            class="border-[#CA0000] z-[9999] relative flex justify-center items-center !bg-black !border-2 !text-white !border-[#CA0000]">
                        ✕
                    </button>
                    <form action="" method="post" class="matches-filter-form matches-mobile-filter-form" @submit="open = false">
                        <!-- گرید آیتم‌ها -->
                        <div class="grid mx-auto sm:w-full gap-5 justify-items-center pt-5
                grid-cols-1
                " x-data="{selectedCategory: '<?= $selected_category ?>'}">

                            <div class="relative !mx-0 w-[120px] sm:w-[150px]" x-data="{open:false, selected: '<?= $selected_gender ?>' , selectedName: '<?= $result['selectedGender'] ?>'}" x-on:click.away="open = false"
                            >
                                <!-- دکمه انتخاب فعلی -->
                                <div @click="open = !open"  class="sm:text-[14px] text-[13px] !text-center !bg-black !text-white w-[100%] flex justify-center items-center h-[40px] !border-2 !rounded-[67px] !border-[#CA0000] hover:!bg-[#CA0000]">
                                    <span x-text="selectedName || 'جنسیت'"></span>
                                    <svg class="w-4 h-4 mr-2 text-white transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>
                                <!-- لیست گزینه‌ها -->
                                <ul x-show="open" class="absolute top-full left-0 w-full mt-1 bg-black !border-2 !border-[#CA0000] rounded-lg  z-10">
                                    <?php if (isset($result['terms']['gender'])) { ?>
                                        <li data-id="" :class="selected === '' ? 'bg-[#ca0000]' : ''"   @click="selectedName = 'جنسیت'; selected = ''; open = false" class="py-2 hover:bg-red-600 cursor-pointer text-[13px] !text-white rounded-lg !text-center">انتخاب کنید</li>
                                        <?php foreach ($result['terms']['gender'] as $term) { ?>
                                            <li  data-id="<?= $term['id'] ?>" :class="selected === '<?= $term['id'] ?>' ? 'bg-[#ca0000]' : ''" @click="selectedName = '<?= $term['name'] ?>'; selected = '<?= $term['id'] ?>'; open = false" class="px-4 py-2 hover:bg-red-600 cursor-pointer !text-white rounded-lg !text-center"><?= $term['name'] ?? '' ?></li>
                                        <?php } } ?>
                                </ul>
                                <!-- input مخفی برای ارسال به سرور -->
                                <input type="hidden" name="gender" :value="selected">
                            </div>
                            <div class="relative w-[120px] sm:w-[150px]" x-data="{open:false, selected: '<?= $selected_competition_type ?>', selectedName: '<?= $result['selectedCompetitionType'] ?>'}" x-on:click.away="open = false">
                                <!-- دکمه انتخاب فعلی -->
                                <div @click="open = !open"  class="text-[13px] sm:text-[14px]  !text-center !text-white w-[100%] flex justify-center items-center h-[40px] !border-2 !rounded-[67px] !border-[#CA0000] !bg-black hover:!bg-[#CA0000]">
                                    <span x-text="selectedName || 'نوع مسابقه'"></span>
                                    <svg class="w-4 h-4 mr-2 text-white transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" />
                                    </svg>
                                </div>

                                <!-- لیست گزینه‌ها -->
                                <ul x-show="open" class="absolute top-full left-0 w-full mt-1 bg-black !border-2 !border-[#CA0000] rounded-lg  z-10">
                                    <?php if (isset($result['terms']['competition_type'])) { ?>
                                        <li :class="selected === '' ? 'bg-[#ca0000]' : ''"   @click="selectedName = 'نوع مسابقه'; selected = ''; open = false" class="py-2 hover:bg-red-600 cursor-pointer text-[13px] !text-white rounded-lg !text-center">انتخاب کنید</li>

                                        <?php foreach ($result['terms']['competition_type'] as $term) { ?>
                                            <li :class="selected === '<?= $term['id'] ?>' ? 'bg-[#ca0000]' : ''" @click="selectedName = '<?= $term['name'] ?>'; selected = '<?= $term['id'] ?>'; open = false" class="px-4 py-2 hover:bg-red-600 cursor-pointer !text-white rounded-lg !text-[13px] !text-center"><?php echo $term['name'] ?? ''?></li>
                                        <?php } } ?>
                                </ul>
                                <input type="hidden" name="competition_type" :value="selected">
                            </div>

                            <?php foreach ($result['match_types'] as $key=>$type){  ?>
                                <div @click="selectedCategory = '<?= $key ?>'"
                                     :class="selectedCategory === '<?= $key ?>' ? 'bg-[#ca0000]' : ''" class="cursor-pointer !text-white w-[120px] sm:w-[150px] flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[#CA0000]"><?= $type ?></div>

                            <?php }?>
                            <input type="hidden" name="category" :value="selectedCategory">
                            <button class="!bg-[#CA0000] cursor-pointer !text-white w-[120px] sm:w-[150px] flex justify-center items-center h-[40px] !border-2 rounded-[67px] !border-[#CA0000]" name="apply-filter" type="submit">اعمال فیلتر</button>
                        </div>
                    </form>
                </div>

            </div>
        </div>
    </div>


    <div id="matchesLoader" class="hidden">
        <img src="<?= AS_DIR_VIEW_URL ?>assets/images/load.gif" alt="loading" class="w-20 h-20">
    </div>
    <div id="matches" class=" grid items-center gap-10 justify-center pt-4
            justify-items-center
            md:gap-10
            sm:grid-cols-1
            md:grid-cols-2
            lg:grid-cols-2
            xl:grid-cols-3
            2xl:grid-cols-3
            [@media(min-width:1828px)]:grid-cols-4
            [@media(max-width:680px)]:!mx-7
            ">
        <?=
        $result['html'];
        ?>
    </div>

    </div>

    <div id="pagination" class="!mt-6">
        <?php if ($pagination['total_pages'] > 1): ?>
            <div  class=" flex justify-center items-center space-x-2 flex-wrap gap-2">

                <!-- دکمه قبلی -->
                <?php if ($pagination['current_page'] > 1): ?>
                    <a href="<?= add_query_arg('page_num', $pagination['current_page'] - 1) ?>"
                       data-page="<?= $pagination['current_page'] - 1 ?>"
                       class="page-btn cursor-pointer !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]">
                        قبلی
                    </a>
                <?php else: ?>
                    <span class="cursor-not-allowed !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-gray-700 bg-gray-800">
                    قبلی
                </span>
                <?php endif; ?>

                <!-- شماره صفحات -->
                <?php
                $total = $pagination['total_pages'];
                $current = $pagination['current_page'];
                $range = 2; // تعداد صفحات قبل و بعد از صفحه فعلی
                $pages = [];

                for ($i = 1; $i <= $total; $i++) {
                    if ($i == 1 || $i == $total || ($i >= $current - $range && $i <= $current + $range)) {
                        $pages[] = $i;
                    }
                }

                $last = 0;
                foreach ($pages as $i):
                    if ($last && $i - $last > 1) {
                        echo '<span class="cursor-default !text-white w-[40px] flex justify-center items-center h-[35px]">…</span>';
                    }
                    $last = $i;
                    if ($i == $current): ?>
                        <span class="cursor-pointer !text-white w-[40px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] bg-[#CA0000] font-bold"><?= $i ?></span>
                    <?php else: ?>

                        <a type="submit" href="<?= add_query_arg('page_num', $i) ?>"
                           class="page-number page-btn cursor-pointer !text-white w-[40px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]" data-page="<?= $i ?>">
                            <?= $i ?>
                        </a>

                    <?php endif;
                endforeach;
                ?>

                <!-- دکمه بعدی -->
                <?php if ($pagination['current_page'] < $pagination['total_pages']): ?>
                    <a href="<?= add_query_arg('page_num', $pagination['current_page'] + 1) ?>"
                       data-page="<?= $pagination['current_page'] + 1 ?>"
                       class="page-btn cursor-pointer !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-[#CA0000] hover:bg-[#CA0000]">
                        بعدی
                    </a>
                <?php else: ?>
                    <span class="cursor-not-allowed !text-white w-[80px] flex justify-center items-center h-[35px] !border-2 rounded-[12px] !border-gray-700 bg-gray-800">
                    بعدی
                </span>
                <?php endif; ?>

            </div>
        <?php endif; ?>
    </div>

</section>
<script>
    // این شیء آدرس‌های مورد نیاز PHP را در اختیار جاوااسکریپت قرار می‌دهد-->
    let config = {
        ajax_url: '<?php echo admin_url("admin-ajax.php"); ?>',
        loading_url : '<?php echo AS_DIR_VIEW_URL."assets/images/loading.svg" ?>'
    }
</script>
<script src="<?= AS_URl_assets . '/js/jquery.min.js' ?>"></script>
<script src="<?= AS_DIR_VIEW_URL . 'assets/js/shortcodes/matches.js?v=' . filemtime(AS_DIR_VIEW . 'assets/js/shortcodes/matches.js') ?>"></script>
