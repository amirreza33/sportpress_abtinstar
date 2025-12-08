<script src="<?= AS_URl_assets . '/js/tailwindcss@4.min.js' ?>"></script>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . 'assets/css/shortcodes/home.css' ?>">
<script defer src="<?php echo AS_DIR_VIEW_URL ?>assets/js/alpine.min.js"></script>
<section class="mb-50" x-data="{ active: 'ranking' }">
    <div class="relative w-full h-[413px]">
        <img
                src="<?= AS_DIR_VIEW_URL ?>/assets/images/list_of_games"
                class="w-full h-[413px] object-cover object-[50%_60%]"
        />
        <div class="absolute inset-0 bg-black/80"></div>
        <h2 class="absolute top-[80px] font-[Inria Sans] !text-white w-full
        font-bold
        md:!text-[48px]
        !text-[40px]
        leading-[126%]
        tracking-normal
        !text-center">لیست بازی ها</h2>
        <div class="absolute
            md:bottom-[80px]
            bottom-[30px]
            left-1/2
            -translate-x-1/2
            w-[80%]
            md:w-[60%]
            lg:max-w-[500px]
            grid
            grid-cols-1 md:grid-cols-3
            justify-items-center gap-4">

            <div class="!text-white cursor-pointer  w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000]" :class="active === 'games' ? 'bg-[#CA0000]' : ''"  @click="active = (active === 'games' ? '' : 'games')">بازی ها</div>
            <div class="!text-white cursor-pointer  w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000]" :class="active === 'bracket' ? 'bg-[#CA0000]' : ''"  @click="active = (active === 'bracket' ? '' : 'bracket')">جدول حذفی</div>
            <div class="!text-white cursor-pointer  w-[150px] flex justify-center items-center h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000]" :class="active === 'ranking' ? 'bg-[#CA0000]' : ''" @click="active = (active === 'ranking' ? '' : 'ranking')">رنکینگ</div>
        </div>
    </div>
   <div class=" lg:px-auto !mb-10" x-show="active === 'games'">
       <h3 class="!mt-15
        !font-bold
        !text-white
        md:!text-[40px]
        !text-[38px]
        !leading-[100%]
        !tracking-[0%]
        !text-center">بازی ها</h3>

       <div class="!border-b-1 !border-b-[#CA0000] px-4 !py-15">
           <div class="!text-white text-center leading-[1]">
               <div>
                   سه شنبه 19 آذر
               </div>
               <div>14:30</div>
               <div>بازی 1</div>
           </div>

           <div class="flex justify-center mt-3 gap-4">
               <div class="
            flex justify-center items-center w-[150px]
            md:h-[100px]
            h-[80px]
           !border-[#CA0000]
            rounded-[10px]
            !border
            !border-[1px]
            relative

        ">
                   <img class="absolute !bottom-[0px]  !w-full h-[109px]  md:h-[129px] object-contain" src="<?= AS_DIR_VIEW_URL ?>/assets/images/user1.png" alt="">
               </div>
               <div class="flex justify-center items-center">
                   <div class="flex p-1 justify-around items-center w-[70px] h-[39px] !border-[#CA0000] rounded-[5px] !font-bold !text-white !border !border-[1px] ">
                       <span class="">4</span>
                       <span class="h-[80%] my-auto border-l-[#CA0000] !border-l"></span>
                       <span>6</span>
                   </div>

               </div>
               <div class="
            flex justify-center items-center w-[150px]
            md:h-[100px]
            h-[80px]
           !border-[#CA0000]
            rounded-[10px]
            !border
            !border-[1px]
            relative

        ">
                   <img class="absolute !bottom-[0px]  !w-full h-[109px]  md:h-[129px] object-contain" src="<?= AS_DIR_VIEW_URL ?>/assets/images/user2.png" alt="">
               </div>
           </div>

           <div class="flex justify-center items-center mt-5">
               <div class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000]">پخش زنده</div>
           </div>

       </div>
       <div class="!border-b-1 !border-b-[#CA0000] px-4 !py-15">
           <div class="!text-white text-center leading-[1]">
               <div>
                   سه شنبه 19 آذر
               </div>
               <div>14:30</div>
               <div>بازی 1</div>
           </div>

           <div class="flex justify-center mt-3 gap-4">
               <div class="
            flex justify-center items-center w-[150px]
            md:h-[100px]
            h-[80px]
           !border-[#CA0000]
            rounded-[10px]
            !border
            !border-[1px]
            relative

        ">
                   <img class="absolute !bottom-[0px]  !w-full h-[109px]  md:h-[129px] object-contain" src="<?= AS_DIR_VIEW_URL ?>/assets/images/user1.png" alt="">
               </div>
               <div class="flex justify-center items-center">
                   <div class="flex p-1 justify-around items-center w-[70px] h-[39px] !border-[#CA0000] rounded-[5px] !font-bold !text-white !border !border-[1px] ">
                       <span class="">4</span>
                       <span class="h-[80%] my-auto border-l-[#CA0000] !border-l"></span>
                       <span>6</span>
                   </div>

               </div>
               <div class="
            flex justify-center items-center w-[150px]
            md:h-[100px]
            h-[80px]
           !border-[#CA0000]
            rounded-[10px]
            !border
            !border-[1px]
            relative

        ">
                   <img class="absolute !bottom-[0px]  !w-full h-[109px]  md:h-[129px] object-contain" src="<?= AS_DIR_VIEW_URL ?>/assets/images/user2.png" alt="">
               </div>
           </div>

           <div class="flex justify-center items-center mt-5">
               <div class="text-center flex justify-center items-center !text-white w-[120px] sm:w-[150px] h-[50px] !border-2 rounded-[10px] !font-bold !border-[#CA0000] bg-[#CA0000]">پخش زنده</div>
           </div>

       </div>
   </div>

    <div class=" relative mx-auto md:px-auto !mb-10" x-show="active === 'ranking'">
        <!-- تصویر پشت محتوا -->
        <div class="absolute flex justify-end w-[70%] sm:w-[50%] lg:w-[40%] xl:w-auto left-[0px] sm:-left-[10px] -top-[50px]  sm:-top-[100px] -z-10 lg:z-999">
            <img class="opacity-[50%] lg:opacity-[100%] w-full" src="<?= AS_DIR_VIEW_URL ?>/assets/images/ranking.png" alt="">
        </div>
        <h3 class="!mt-15
        !font-bold
        !text-white
        lg:!text-[40px]
        !text-[38px]
        !leading-[100%]
        !tracking-[0%]
        !text-center">رنکینگ</h3>
        <div class=" sm:!px-10 xl:!px-20 2xl:!px-50 !mt-15 sm:!mt-30 w-[95%]  [@media(max-width:797px)]:!mx-auto  md:w-[80%] lg:w-[70%] relative !z-1000">
            <div class="bg-white h-[80px] sm:h-[100px] w-[100%] rounded-2xl flex   items-center !border-2 !border-[#fffb00] mt-1">
               <div class=" !w-[60%] flex h-full gap-6 items-center over">
                   <div class="!w-[50px] !bg-[#fffb00] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">1</div>
                   <div class=" h-[120%] md:h-[200%]">
                       <img class="mt-[-9%] md:mt-[-25%] h-full w-auto" src="<?= AS_DIR_VIEW_URL ?>/assets/images/user2.png" alt="">
                   </div>
               </div>
                <div class="!w-[40%] !text-black !text-right !text-[18px] sm:!text-[20px] md:!text-[30px] lg:!text-[35px]  ">حامد ذره دوست</div>
            </div>
            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#939393] mt-1">
                <div class="w-[60%] flex h-full gap-9 items-center over">
                    <div class="!w-[50px] !bg-[#939393] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">2</div>
                    <div class="h-[90%]">
                        <img class="mt-[6%] h-full w-auto" src="<?= AS_DIR_VIEW_URL ?>/assets/images/user1.png" alt="">
                    </div>
                </div>
                <div class="w-[40%] !text-right !text-[15px] md:!text-[20px] !text-bold">شاهین سبزی</div>
            </div>
            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#e06100] mt-1">
                <div class="w-[60%] flex h-full gap-9 items-center over">
                    <div class="!w-[50px] !bg-[#e06100] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">3</div>
                    <div class="h-[90%]">
                        <img class="mt-[6%] h-full w-auto" src="<?= AS_DIR_VIEW_URL ?>/assets/images/user1.png" alt="">
                    </div>
                </div>
                <div class="w-[40%] !text-right text-[15px] md:text-[20px] !text-bold">شاهین سبزی</div>
            </div>
            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
                <div class="w-[60%] flex h-full gap-9 items-center over">
                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">4</div>
                    <div class="h-[90%]">
                        <img class="mt-[6%] h-full w-auto" src="<?= AS_DIR_VIEW_URL ?>/assets/images/user1.png" alt="">
                    </div>
                </div>
                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px]">شاهین سبزی</div>
            </div>
            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
                <div class="w-[60%] flex h-full gap-9 items-center over">
                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">5</div>
                    <div class="h-[90%]">
                        <img class="mt-[6%] h-full w-auto" src="" alt="">
                    </div>
                </div>
                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px] !ml-2 md:!ml-[90px]"></div>
            </div>
            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
                <div class="w-[60%] flex h-full gap-9 items-center over">
                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">6</div>
                    <div class="h-[90%]">
                        <img class="mt-[6%] h-full w-auto" src="" alt="">
                    </div>
                </div>
                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px]"></div>
            </div>
            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
                <div class="w-[60%] flex h-full gap-9 items-center over">
                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">7</div>
                    <div class="h-[90%]">
                        <img class="mt-[6%] h-full w-auto" src="" alt="">
                    </div>
                </div>
                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px] !ml-2 md:!ml-[90px]"></div>
            </div>
            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
                <div class="w-[60%] flex h-full gap-9 items-center over">
                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">8</div>
                    <div class="h-[90%]">
                        <img class="mt-[6%] h-full w-auto" src="" alt="">
                    </div>
                </div>
                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px]"></div>
            </div>
            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#ca0000] mt-1">
                <div class="w-[60%] flex h-full gap-9 items-center over">
                    <div class="!w-[50px] !bg-[#ca0000] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">9</div>
                    <div class="h-[90%]">
                        <img class="mt-[6%] h-full w-auto" src="" alt="">
                    </div>
                </div>
                <div class="!text-bold w-[40%] !text-right text-[15px] md:text-[20px] "></div>
            </div>
            <div class="bg-white h-[60px] sm:h-[70px] w-full rounded-2xl flex justify-between  items-center  !border-2 !border-[#4e9fa0] mt-1">
                <div class="w-[60%] flex h-full gap-9 items-center over">
                    <div class="!w-[50px] !bg-[#4e9fa0] !h-[100%] rounded-r-2xl !text-bold flex justify-center items-center !text-[30px] !text-white">10</div>
                    <div class="h-[90%]">
                        <img class="mt-[6%] h-full w-auto" src="" alt="">
                    </div>
                </div>
                <div class="!text-bold w-[40%] !text-right !text-[15px] md:!text-[20px] "></div>
            </div>

            <div class="flex justify-center items-center gap-4 !mt-10">
                <!-- براکت‌ها به‌صورت استایل شده نمایش داده می‌شوند -->

                <span class="text-4xl !text-[#ca0000]">&#10094;</span>

                <div class="relative">
                    <div class="inline-flex items-center justify-center !text-white from-indigo-100 to-indigo-50 border border-indigo-200">
                        <span class="text-3xl font-bold">1</span>
                    </div>
                </div>
                <span class="text-4xl !text-[#ca0000]">&#10095;</span>
            </div>
        </div>


    </div>

</section>







