<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . 'assets/css/shortcodes/home.css' ?>">
<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>
<section class="bg-black flex flex-column justify-center items-center !w-[100%]">
    <div class="bg-[#222128] [@media(max-width:680px)]:!px-7 flex flex-col-reverse md:flex-row justify-between w-[100%]">
        <div class=" max-w-[1438px] overflow-hidden mx-auto flex flex-col-reverse md:flex-row gap-10 w-full">

            <!-- تصویر -->
            <div class="md:w-[43%]">
                <img class="[@media(max-width:680px)]:rounded-md [@media(max-width:680px)]:mb-3 md:w-auto md:h-auto scale-x-[-1]" src="<?= AS_DIR_VIEW_URL . 'assets/images/hero.png' ?>" alt="">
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
                <div class="mt-6 sm:mt-0 h-[55%] grid grid-cols-1 [@media(max-width:680px)]:justify-items-center  md:grid-cols-2 !mt-6 w-[100%]">
                    <div class="!bg-white !w-[186px] !h-[43px] rounded-[50px] text-center flex justify-center items-center">
                        <a href="home.php" class="!w-full">ثبت نام</a>
                    </div>
                    <div class="hidden md:block relative [@media(max-width:680px)]:!mt-6">
                        <div class="mb-4 sm:mb-0 sm:absolute top-[30px] md:!right-[40px] w-[50px] h-[50px] !border-[7px]  !border-white rounded-full !text-white flex justify-center items-center">
                            8
                        </div>

                        <div class="sm:absolute bottom-[70px] md:bottom-[70px] md:right-[10px]  sm:w-[468px] h-0 opacity-100 rounded-full !rotate-[-4.54deg] !border-t-[15px] !border-white"></div>
                    </div>
                </div>
            </div>

        </div>
    </div>

    <div class="section-main mt-3">
        <div class="grid mx-auto sm:w-full gap-5 justify-items-center pt-5 [@media(max-width:680px)]:!px-7
            grid-cols-2
           max-w-[1200px]
            md:grid-cols-4
            lg:grid-cols-5
            xl:grid-cols-7
           ">

            <div class="relative w-[120px] sm:w-[150px]" x-data="{open:false}" x-on:click.away="open = false">
                <!-- دکمه انتخاب فعلی -->
                <button @click="open = !open"  class="sm:text-[14px] text-[13px] !text-center !bg-black !text-white w-[120px] sm:w-[150px] flex justify-center items-center h-[50px] !border-2 !rounded-[67px] !border-[#CA0000] hover:!bg-[#CA0000]">
                    <span>انتخاب کنید...</span>
                    <svg class="w-4 h-4 mr-2 text-white transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- لیست گزینه‌ها -->
                <ul x-show="open" class="absolute top-full left-0 w-full mt-1 bg-black !border-2 !border-[#CA0000] rounded-lg  z-10">
                    <li class="px-4 py-2 hover:bg-red-600 cursor-pointer !text-white rounded-lg !text-center">گزینه ۱</li>
                    <li class="px-4 py-2 hover:bg-red-600 cursor-pointer !text-white rounded-lg !text-center">گزینه ۲</li>
                    <li class="px-4 py-2 hover:bg-red-600 cursor-pointer !text-white rounded-lg !text-center">گزینه ۳</li>
                </ul>
            </div>
            <div class="relative w-[120px] sm:w-[150px]" x-data="{open:false}" x-on:click.away="open = false">
                <!-- دکمه انتخاب فعلی -->
                <button @click="open = !open"  class="text-[13px] sm:text-[14px]  !text-center !text-white w-[120px] sm:w-[150px] flex justify-center items-center h-[50px] !border-2 !rounded-[67px] !border-[#CA0000] !bg-black hover:!bg-[#CA0000]">
                    <span>انتخاب کنید...</span>
                    <svg class="w-4 h-4 mr-2 text-white transition-transform duration-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="3" d="M19 9l-7 7-7-7" />
                    </svg>
                </button>

                <!-- لیست گزینه‌ها -->
                <ul x-show="open" class="absolute top-full left-0 w-full mt-1 bg-black !border-2 !border-[#CA0000] rounded-lg  z-10">
                    <li class="px-4 py-2 hover:bg-red-600 cursor-pointer !text-white rounded-lg !text-center">گزینه ۱</li>
                    <li class="px-4 py-2 hover:bg-red-600 cursor-pointer !text-white rounded-lg !text-center">گزینه ۲</li>
                    <li class="px-4 py-2 hover:bg-red-600 cursor-pointer !text-white rounded-lg !text-center">گزینه ۳</li>
                </ul>
            </div>

            <div class="!text-white w-[120px] sm:w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[67px] !border-[#CA0000] bg-[#CA0000]">بیلیارد</div>
            <div class="!text-white w-[120px] sm:w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[67px] !border-[#CA0000]">اسنوکر</div>
            <div class="!text-white w-[120px] sm:w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[67px] !border-[#CA0000]">پاکت</div>
            <div class="!text-white w-[120px] sm:w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[67px] !border-[#CA0000]">هیبال</div>
            <div class="!text-white w-[120px] sm:w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[67px] !border-[#CA0000]">هیبال</div>

        </div>
        <div class=" grid items-center gap-10 justify-center pt-5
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
            <div class="bg-[#131313] w-[300px]  sm:!w-[389px] !rounded-lg pb-4">
                <div>
                    <img class="!rounded-t-lg !w-full md:!w-[100%]" src="<?= AS_DIR_VIEW_URL.'assets/images/Screenshot 2025-12-03 161047.png' ?>" alt="">
                </div>
                <div class="flex justify-start items-center mx-auto
            bg-gradient-to-l from-red-700 via-red-800  to-black
            text-white ">

                    <h1 class="sm:!text-[16px] !text-[12px] !font-bold ml-4 py-2 whitespace-nowrap px-2">
                        مسابقات اسنوکر آقایان تهران کاپ
                    </h1>

                    <span class="sm:text-white font-bold px-8 whitespace-nowrap !text-[12px]">
                        جوایز
                    </span>
                </div>

                <div class="mx-2 mt-3 w-[100%]">
                    <div class="!font-bold !text-white !border-b-2 !border-[#5c5c5c] pb-1 w-[93%]">لیست برنده ها</div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">
                            50 میلیون ریال
                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                </div>
                <div class="flex justify-center items-center mt-3">
                    <div class="!text-white w-[150px] flex justify-center items-center h-[35px] !border-2 rounded-[67px] !border-[#CA0000]">مشاهده بیشتر</div>
                </div>
            </div>
            <div class="bg-[#131313] w-[300px]  sm:!w-[389px] !rounded-lg pb-4">
                <div>
                    <img class="!rounded-t-lg !w-full md:!w-[100%]" src="<?= AS_DIR_VIEW_URL.'assets/images/Screenshot 2025-12-03 161047.png' ?>" alt="">
                </div>
                <div class="flex justify-start items-center mx-auto
            bg-gradient-to-l from-red-700 via-red-800  to-black
            text-white ">

                    <h1 class="sm:!text-[16px] !text-[12px] !font-bold ml-4 py-2 whitespace-nowrap px-2">
                        مسابقات اسنوکر آقایان تهران کاپ
                    </h1>

                    <span class="sm:text-white font-bold px-8 whitespace-nowrap !text-[12px]">
                        جوایز
                    </span>
                </div>

                <div class="mx-2 mt-3 w-[100%]">
                    <div class="!font-bold !text-white !border-b-2 !border-[#5c5c5c] pb-1 w-[93%]">لیست برنده ها</div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">
                            50 میلیون ریال
                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                </div>
                <div class="flex justify-center items-center mt-3">
                    <div class="!text-white w-[150px] flex justify-center items-center h-[35px] !border-2 rounded-[67px] !border-[#CA0000]">مشاهده بیشتر</div>
                </div>
            </div>
            <div class="bg-[#131313] w-[300px]  sm:!w-[389px] !rounded-lg pb-4">
                <div>
                    <img class="!rounded-t-lg !w-full md:!w-[100%]" src="<?= AS_DIR_VIEW_URL.'assets/images/Screenshot 2025-12-03 161047.png' ?>" alt="">
                </div>
                <div class="flex justify-start items-center mx-auto
            bg-gradient-to-l from-red-700 via-red-800  to-black
            text-white ">

                    <h1 class="sm:!text-[16px] !text-[12px] !font-bold ml-4 py-2 whitespace-nowrap px-2">
                        مسابقات اسنوکر آقایان تهران کاپ
                    </h1>

                    <span class="sm:text-white font-bold px-8 whitespace-nowrap !text-[12px]">
                        جوایز
                    </span>
                </div>

                <div class="mx-2 mt-3 w-[100%]">
                    <div class="!font-bold !text-white !border-b-2 !border-[#5c5c5c] pb-1 w-[93%]">لیست برنده ها</div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">
                            50 میلیون ریال
                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                </div>
                <div class="flex justify-center items-center mt-3">
                    <div class="!text-white w-[150px] flex justify-center items-center h-[35px] !border-2 rounded-[67px] !border-[#CA0000]">مشاهده بیشتر</div>
                </div>
            </div>
            <div class="bg-[#131313] w-[300px]  sm:!w-[389px] !rounded-lg pb-4">
                <div>
                    <img class="!rounded-t-lg !w-full md:!w-[100%]" src="<?= AS_DIR_VIEW_URL.'assets/images/Screenshot 2025-12-03 161047.png' ?>" alt="">
                </div>
                <div class="flex justify-start items-center mx-auto
            bg-gradient-to-l from-red-700 via-red-800  to-black
            text-white ">

                    <h1 class="sm:!text-[16px] !text-[12px] !font-bold ml-4 py-2 whitespace-nowrap px-2">
                        مسابقات اسنوکر آقایان تهران کاپ
                    </h1>

                    <span class="sm:text-white font-bold px-8 whitespace-nowrap !text-[12px]">
                        جوایز
                    </span>
                </div>

                <div class="mx-2 mt-3 w-[100%]">
                    <div class="!font-bold !text-white !border-b-2 !border-[#5c5c5c] pb-1 w-[93%]">لیست برنده ها</div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">
                            50 میلیون ریال
                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                </div>
                <div class="flex justify-center items-center mt-3">
                    <div class="!text-white w-[150px] flex justify-center items-center h-[35px] !border-2 rounded-[67px] !border-[#CA0000]">مشاهده بیشتر</div>
                </div>
            </div>
            <div class="bg-[#131313] w-[300px]  sm:!w-[389px] !rounded-lg pb-4">
                <div>
                    <img class="!rounded-t-lg !w-full md:!w-[100%]" src="<?= AS_DIR_VIEW_URL.'assets/images/Screenshot 2025-12-03 161047.png' ?>" alt="">
                </div>
                <div class="flex justify-start items-center mx-auto
            bg-gradient-to-l from-red-700 via-red-800  to-black
            text-white ">

                    <h1 class="sm:!text-[16px] !text-[12px] !font-bold ml-4 py-2 whitespace-nowrap px-2">
                        مسابقات اسنوکر آقایان تهران کاپ
                    </h1>

                    <span class="sm:text-white font-bold px-8 whitespace-nowrap !text-[12px]">
                        جوایز
                    </span>
                </div>

                <div class="mx-2 mt-3 w-[100%]">
                    <div class="!font-bold !text-white !border-b-2 !border-[#5c5c5c] pb-1 w-[93%]">لیست برنده ها</div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">
                            50 میلیون ریال
                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                </div>
                <div class="flex justify-center items-center mt-3">
                    <div class="!text-white w-[150px] flex justify-center items-center h-[35px] !border-2 rounded-[67px] !border-[#CA0000]">مشاهده بیشتر</div>
                </div>
            </div>
            <div class="bg-[#131313] w-[300px]  sm:!w-[389px] !rounded-lg pb-4">
                <div>
                    <img class="!rounded-t-lg !w-full md:!w-[100%]" src="<?= AS_DIR_VIEW_URL.'assets/images/Screenshot 2025-12-03 161047.png' ?>" alt="">
                </div>
                <div class="flex justify-start items-center mx-auto
            bg-gradient-to-l from-red-700 via-red-800  to-black
            text-white ">

                    <h1 class="sm:!text-[16px] !text-[12px] !font-bold ml-4 py-2 whitespace-nowrap px-2">
                        مسابقات اسنوکر آقایان تهران کاپ
                    </h1>

                    <span class="sm:text-white font-bold px-8 whitespace-nowrap !text-[12px]">
                        جوایز
                    </span>
                </div>

                <div class="mx-2 mt-3 w-[100%]">
                    <div class="!font-bold !text-white !border-b-2 !border-[#5c5c5c] pb-1 w-[93%]">لیست برنده ها</div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">
                            50 میلیون ریال
                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                </div>
                <div class="flex justify-center items-center mt-3">
                    <div class="!text-white w-[150px] flex justify-center items-center h-[35px] !border-2 rounded-[67px] !border-[#CA0000]">مشاهده بیشتر</div>
                </div>
            </div>
            <div class="bg-[#131313] w-[300px]  sm:!w-[389px] !rounded-lg pb-4">
                <div>
                    <img class="!rounded-t-lg !w-full md:!w-[100%]" src="<?= AS_DIR_VIEW_URL.'assets/images/Screenshot 2025-12-03 161047.png' ?>" alt="">
                </div>
                <div class="flex justify-start items-center mx-auto
            bg-gradient-to-l from-red-700 via-red-800  to-black
            text-white ">

                    <h1 class="sm:!text-[16px] !text-[12px] !font-bold ml-4 py-2 whitespace-nowrap px-2">
                        مسابقات اسنوکر آقایان تهران کاپ
                    </h1>

                    <span class="sm:text-white font-bold px-8 whitespace-nowrap !text-[12px]">
                        جوایز
                    </span>
                </div>

                <div class="mx-2 mt-3 w-[100%]">
                    <div class="!font-bold !text-white !border-b-2 !border-[#5c5c5c] pb-1 w-[93%]">لیست برنده ها</div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">
                            50 میلیون ریال
                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                </div>
                <div class="flex justify-center items-center mt-3">
                    <div class="!text-white w-[150px] flex justify-center items-center h-[35px] !border-2 rounded-[67px] !border-[#CA0000]">مشاهده بیشتر</div>
                </div>
            </div>
            <div class="bg-[#131313] w-[300px]  sm:!w-[389px] !rounded-lg pb-4">
                <div>
                    <img class="!rounded-t-lg !w-full md:!w-[100%]" src="<?= AS_DIR_VIEW_URL.'assets/images/Screenshot 2025-12-03 161047.png' ?>" alt="">
                </div>
                <div class="flex justify-start items-center mx-auto
            bg-gradient-to-l from-red-700 via-red-800  to-black
            text-white ">

                    <h1 class="sm:!text-[16px] !text-[12px] !font-bold ml-4 py-2 whitespace-nowrap px-2">
                        مسابقات اسنوکر آقایان تهران کاپ
                    </h1>

                    <span class="sm:text-white font-bold px-8 whitespace-nowrap !text-[12px]">
                        جوایز
                    </span>
                </div>

                <div class="mx-2 mt-3 w-[100%]">
                    <div class="!font-bold !text-white !border-b-2 !border-[#5c5c5c] pb-1 w-[93%]">لیست برنده ها</div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">
                            50 میلیون ریال
                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                    <div class="!text-[12px] !text-white !border-b-2 !border-[#5c5c5c] w-[93%] flex justify-between">
                        <div class="flex items-center  !border-l-2 w-[70%] !border-[#5c5c5c]">
                            <span class="!text-[12px] !font-bold bg-[#eaff00] flex items-center justify-center !w-[20px] !h-[20px] rounded-full ml-1">1</span>
                            امیر سرخوش
                        </div>

                        <div class="w-[30%] h-[30px] flex items-center  pr-2 bg-gradient-to-r from-black to-red-600">

                        </div>
                    </div>
                </div>
                <div class="flex justify-center items-center mt-3">
                    <div class="!text-white w-[150px] flex justify-center items-center h-[35px] !border-2 rounded-[67px] !border-[#CA0000]">مشاهده بیشتر</div>
                </div>
            </div>
        </div>

    </div>

</section>
