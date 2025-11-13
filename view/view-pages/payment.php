<?php

?>
<div class="card !border-b-2">

        <form method="post" action="">
            <div class="mt-1 mb-8 p-4 flex items-center">
                <a href="<?= \AsInc\Helper::route('playerHome') ?>" class="btn-icon-gray">
                    <i class="fa fa-long-arrow-right"></i>
                </a>
                <h2 class="mr-2 text-lg lg:text-xl font-semibold">پرداخت مسابقه</h2>

                <?php
                echo $data['notice']->show_notices_bootrtrap($data['notice']);
                ?>
            </div>



            <div class="grid grid-cols-1  p-4 lg:grid-cols-2 gap-6">
                <div>
                    <div class="mt-8">
                        <h3 class="font-semibold mb-2 text-xl">لیست درگاه پرداخت</h3>
                        <div class="text-gray-500 mb-2 text-sm">درگاه مورد نظر را انتخاب کنید</div>
                        <div class="text-gray-500 text-sm">
                            مبلغ قابل پرداخت شما
                            <span class="text-gray-900 text-xl"><?= number_format($data['match_cost']) ?></span>
                            <span>تومان</span>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 mt-2">
                        <?php
                        $ind = 0;
                        foreach ($data['gatways'] as $gatway) {
                            ?>
                            <div class="float-right">
                                <input class="float-right" <?php if ($ind == 0) { echo "checked"; } ?> type="radio" id="<?= get_class($gatway) ?>" value="<?= $gatway->name ?>" name="selectedgatway">
                                <label class="inline" for="<?= get_class($gatway) ?>">
                                    <img class="float-right" src="<?= $gatway->logo ?>" style="height: 70px">
                                    <p class="mt-5 float-right"><?= $gatway->persian_name ?></p>
                                    <?php if (isset($gatway->description) && $gatway->description): ?>
                                        <p class="mt-2 float-right"> مبلغ را کارت به کارت کنید و کد رهگیری را در ورودی زیر ثبت کنید و سپس دکمه پرداخت وجه را بفشارید. </p>
                                        <p class="mt-5 mb-2 float-right"><?= $gatway->description ?></p>
                                        <input type="text" class="mt-3 float-right" placeholder="کد رهگیری پیگیری" name="cart_to_cart">
                                    <?php endif; ?>
                                </label>
                            </div>
                            <?php
                            $ind++;
                        }
                        ?>

                        <?php
                        if($data["payment"] != false){
                            ?>
                        <button class="mt-3 btn btn-green" name="paymoney" type="submit">پرداخت وجه</button>
                        <?php
                        }
                        ?>

                    </div>
                </div>
            </div>
        </form>


</div>
