<!DOCTYPE html>
<html lang="fa">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>چسباندن اسکرول به پایین صفحه</title>
    <style>
        body, html {
            margin: 0; padding: 0; height: 100%;
            overflow-x: hidden; /* جلوگیری از اسکرول افقی صفحه */
        }
        .container {
            position: relative;
            height: calc(100vh - 30px); /* ارتفاع صفحه منهای ارتفاع نوار اسکرول */
            overflow-x: hidden; /* مخفی کردن اسکرول افقی */
            padding: 10px;
        }
        .bracket {
            display: flex;
            gap: 20px;
            /* عرض بزرگتر از صفحه برای فعال شدن اسکرول */
            width: max-content;
            height: 100%;
            overflow-x: hidden; /* اسکرول خود را مخفی می‌کنیم */
        }
        /* نوار اسکرول پایین صفحه */
        .scrollbar {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            height: 30px;
            overflow-x: auto;
            overflow-y: hidden;
            background: #f0f0f0;
            box-shadow: 0 -2px 5px rgba(0,0,0,0.1);
            z-index: 1000;
        }
        .scrollbar-content {
            height: 1px; /* فقط برای فعال کردن اسکرول افقی */
            width: 3000px; /* عرض بزرگتر از صفحه (باید برابر یا بیشتر از عرض .bracket باشد) */
        }
    </style>
</head>
<body>

<div class="container">
    <div class="bracket" id="bracket">
        <!-- محتوای مسابقات شما اینجا -->
        <div class="round round-1">
            <?php
            for ($i = 1; $i <= 256; $i++) {
                ?>
                <div class="match-group" style="position: relative;">
                    <div class="match"><?= $i ?> تیم یک </div>
                    <?php
                    if ($i % 2 == 0) {
                        ?>
                        <div class="connector-vertical" style="top: 9px; height: 17px; right: 244px;"></div>
                        <?php
                    }else {
                        ?>
                        <div class="connector-vertical" style="top: 25px; height: 40px; right: 244px;"></div>
                        <?php
                    }
                    ?>
                </div>
                <?php
            }
            ?>
        </div>
        <!-- سایر راندها ... -->
    </div>
</div>

<!-- نوار اسکرول چسبیده به پایین -->
<div class="scrollbar" id="scrollbar">
    <div class="scrollbar-content"></div>
</div>

<script>
    const bracket = document.getElementById('bracket');
    const scrollbar = document.getElementById('scrollbar');

    // تنظیم عرض scrollbar-content برابر با عرض bracket
    const scrollbarContent = scrollbar.querySelector('.scrollbar-content');
    function syncWidth() {
        scrollbarContent.style.width = bracket.scrollWidth + 'px';
    }
    syncWidth();
    window.addEventListener('resize', syncWidth);

    // همگام سازی اسکرول دو دیو
    scrollbar.addEventListener('scroll', () => {
        bracket.scrollLeft = scrollbar.scrollLeft;
    });
    bracket.addEventListener('scroll', () => {
        scrollbar.scrollLeft = bracket.scrollLeft;
    });
</script>

</body>
</html>
