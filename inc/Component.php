<?php

namespace App\inc;

class Component
{
    /**
     * Escape کردن متن قبل از چاپ در HTML (جلوگیری از XSS)
     */
    public static function escape( string $text ): string {
        return htmlspecialchars( $text, ENT_QUOTES, 'UTF-8' );
    }
    public function category_and_time( string $category, string $time , string $categoryColor = 'var(--primary-red)', string $color='var(--primary-white)',$opacity = 50): void {
        ?>
        <p class="text-sm flex items-center !mb-3">
            <span class="m-0 mr-2 px-2 text-[<?= $categoryColor ?>] text-[14px] font-normal"><?php echo self::escape( $category ); ?></span>
            <span class="inline-block w-[2px] h-3 bg-[<?= $color ?>] opacity-<?= $opacity ?>"></span>
            <span class="!font-bold p-0 text-[<?= $color ?>] font-bold text-[14px] font-light opacity-<?= $opacity ?> px-2"><?php echo self::escape( $time ); ?></span>
        </p>
        <?php
    }

    public function render_category_features()
    { ?>
        <div class="container w-[100%] !max-w-[1560px] !p-0 rounded-none md:rounded-lg !mt-10">
            <div class="w-[98%] md:w-[70%] mx-auto !mt-[50px] !mb-[70px]">
                <img class="w-full" src="https://images.gc.wstservices.co.uk/fit-in/750x750/35cffa90-a2a9-11ef-b938-4fd90517f107.png" alt="">
            </div>
            <div class="flex flex-col-reverse md:flex-row w-[100%] mt-4">
                <div class="w-[100%] md:w-[40%] flex flex-col justify-between gap-2">
                    <?php for($i=0;$i<4;$i++){ ?>
                        <div class="flex w-full justify-center">
                        <div class="w-[47%] !bg-[var(--surface-box)] flex flex-col !text-black justify-between !text-4 !p-[12px]">
                            <h3 class="!text-[16px] !text-[var(--primary-white)]">روز سوم مسابقات مقدماتی اوپن ووهان</h3>
                            <?= $this->category_and_time('تورنومنت','3 روز قبل') ?>
                        </div>
                        <img class="w-[47%] rounded-lg rounded-r-none" src="https://images.gc.wstservices.co.uk/fit-in/600x400/76c26040-6a64-11f1-89af-5161d47144ee.webp" alt="">
                    </div>
                    <?php } ?>
                </div>

                <!-- بخش اصلی عکس -->
                <div class="relative w-[100%] md:w-[60%] mb-2">
                    <!-- عکس -->
                    <img src="https://images.gc.wstservices.co.uk/fit-in/1000x1000/fb462f90-6b2c-11f1-a66b-855bf7094bac.jpg" alt="" class="!rounded-lg w-full h-full block">

                    <!-- لایه Overlay (برده یا پوشش) -->
                    <div class="absolute inset-0 bg-[var(--surface-box)] rounded-none md:!rounded-lg"></div>

                    <!-- متن (باید بعد از overlay باشد تا روی آن قرار بگیرد) -->
                    <div class="absolute bottom-2 left-[5%] !text-[var(--primary-white)] z-10 ">
                        <h3>
                        روز چهارم مسابقات مقدماتی اوپن ووهان
                        </h3>
                        <?= $this->category_and_time('تورنومنت','3 روز قبل','var(--primary-white)','var(--primary-white)') ?>
                    </div>
                </div>
            </div>

            <div>

            </div>
        </div>
    <?php }

    public function render_season_stats()
    { ?>
        <div  class="flex flex-col items-center justify-center gap-4 mb-8 ">
            <svg  width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path data-v-501d6328="" fill-rule="evenodd" clip-rule="evenodd" d="M14.32 11.9L23.74 1.66002C24.1 1.27002 24.09 0.660017 23.71 0.290017C23.34 -0.0899828 22.73 -0.0999829 22.34 0.260017L12 9.77002L1.67002 0.260017C1.28002 -0.0999829 0.670017 -0.0899828 0.290017 0.290017C-0.0899828 0.670017 -0.0999829 1.27002 0.260017 1.66002L9.68002 11.9L0.720017 20.15C-0.209983 21 -0.239983 22.46 0.650017 23.35C1.54002 24.24 3.00002 24.21 3.85002 23.28L12 14.42L20.16 23.28C21.01 24.21 22.46 24.24 23.35 23.35C24.24 22.46 24.21 21 23.29 20.15L14.32 11.9ZM22.78 0.740017C22.91 0.610017 23.12 0.620017 23.25 0.740017C23.38 0.870017 23.38 1.07002 23.26 1.21002L13.84 11.45L12.48 10.2L22.78 0.740017ZM3.37002 22.84C2.77002 23.49 1.74002 23.51 1.11002 22.89C0.480017 22.26 0.510017 21.23 1.16002 20.63L5.00002 17.09L6.91002 18.99L3.37002 22.84ZM7.35002 18.51L5.48002 16.65L8.85002 13.56L10.44 15.15L7.35002 18.51ZM10.88 14.67L9.33002 13.11L10.13 12.38L11.56 13.94L10.88 14.67ZM12.45 13.94L12 13.46L10.61 11.94L10.16 11.46L0.740017 1.22002C0.620017 1.08002 0.630017 0.880017 0.750017 0.750017C0.880017 0.620017 1.09002 0.610017 1.23002 0.750017L11.52 10.22L12 10.66L13.4 11.95L13.88 12.39L14.68 13.12L13.12 14.68L12.45 13.95V13.94ZM13.56 15.15L15.16 13.56L18.52 16.65L16.66 18.51L13.56 15.15ZM22.89 22.89C22.26 23.51 21.24 23.49 20.64 22.84L17.1 18.99L19 17.09L22.85 20.63C23.5 21.23 23.52 22.26 22.89 22.89Z" fill="var(--primary-white)"></path>
                <circle  cx="12.5" cy="1.5" r="1.5" fill="var(--primary-white)"></circle></svg>
            <p class="pb-12 !text-4xl !font-bold text-center font-primary !text-[var(--primary-white)] lg:pb-0">
                آمار فصل
            </p>
        </div>
    <?php }

    public function render_player()
    { ?>
        <div class="image-container h-[86px] flex items-end justify-center relative rounded-2xl duration-300 border  lg:border-none bg-transparent lg:bg-[var(--surface-section)] w-[128px] h-[86px] lg:w-[292px] lg:h-[200px] rounded-lg w-[128px] image-container-left scale-x-[-1]  hover:bg-[var(--primary-red)] ">
            <img decoding="async" src="https://images.gc.wstservices.co.uk/fit-in/250x250/bc92b5a0-9b7e-11ee-b817-916de7e0a6fb.png" alt="Neil" class="object-contain object-bottom image w-[160px] h-[160px] lg:h-[250px] lg:w-[250px] image-left">
        </div>

        <div class="!my-3 text-xl !font-bold lg:text-3xl lg:leading10 font-primary text-clear !text-[var(--primary-white)] !text-[26px] !text-right">روبرت سون</div>

        <div class="flex w-full flag-container justify-right">
            <span  class="relative flex flag-icon flag-icon flag-icon-au mt-2 flex"></span>
        </div>
   <?php }
}