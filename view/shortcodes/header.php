<style>
    @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700;900&display=swap');
    *{margin:0;padding:0;box-sizing:border-box}
    #bsHeader{
        width:100%;height:64px;
        display:flex;align-items:center;justify-content:space-between;
        padding:0 48px;
        background:rgba(7,7,13,0.95);
        backdrop-filter:blur(20px);-webkit-backdrop-filter:blur(20px);
        border-bottom:1px solid rgba(200,168,75,0.12);
        font-family:'Vazirmatn',sans-serif;
        direction:rtl;
    }


    #bsHeader a{text-decoration:none}
    .bsLogo{display:flex;align-items:center;gap:8px;font-size:20px;font-weight:900;color:#F4EFE6}
    .bsLogo .bsDot{color:#CA0000}
    .bsLogo .bsBadge{font-size:9px;font-weight:700;letter-spacing:1.5px;background:#CA0000;color:#07070D;padding:2px 7px;border-radius:3px}
    .bsNav{display:flex;align-items:center;gap:2px;list-style:none}
    .bsNav a{color:rgba(244,239,230,0.88);font-size:13px;font-weight:500;padding:6px 13px;border-radius:6px;transition:all 0.2s;font-family:'Vazirmatn',sans-serif}
    .bsNav a:hover{color:#CA0000 !important;background:rgba(200,168,75,0.07)}
    .bsActions{display:flex;align-items:center;gap:8px}
    .bsLogin{color:rgba(244,239,230,0.92);font-size:13px;font-weight:600;border:1px solid rgba(244,239,230,0.15);padding:7px 16px;border-radius:6px;transition:all 0.2s}
    .bsLogin:hover{border-color:#CA0000;color:#CA0000}
    .bsRegister{background:#CA0000;color:#fff;font-size:13px;font-weight:700;padding:7px 18px;border-radius:6px;transition:all 0.2s;display:inline-block}
    .bsRegister:hover{background:#E2383A}
    .bsHamburger{display:none;flex-direction:column;gap:5px;cursor:pointer;padding:4px;background:none;border:none}
    .bsHamburger span{width:22px;height:2px;background:#F4EFE6;border-radius:2px;display:block;transition:all 0.3s}
    #bsMobMenu{display:none;position:fixed;top:64px;left:0;right:0;z-index:9999;background:rgba(7,7,13,0.98);backdrop-filter:blur(20px);border-bottom:1px solid rgba(200,168,75,0.12);padding:20px 24px;flex-direction:column;gap:4px;direction:rtl;font-family:'Vazirmatn',sans-serif}
    #bsMobMenu.open{display:flex}
    #bsMobMenu a{color:rgba(244,239,230,0.92);font-size:14px;font-weight:500;padding:11px 14px;border-radius:8px;transition:all 0.2s;border-bottom:1px solid rgba(255,255,255,0.04);text-decoration:none}
    #bsMobMenu a:hover{color:#CA0000;background:rgba(200,168,75,0.07)}
    .bsMobBtns{display:flex;gap:8px;margin-top:8px;padding-top:8px}
    .bsMobBtns a{flex:1;text-align:center}
    .bsRegister{
        background:#CA0000;
        color:#fff;
        font-size:13px;font-weight:700;
        padding:8px 22px;border-radius:7px;
        display:inline-block;
        box-shadow:0 2px 10px rgba(202,0,0,0.28);
        transition:background .2s ease,box-shadow .2s ease,transform .15s ease;
    }
    .bsRegister:hover{
        background:#E2383A;
        box-shadow:0 4px 16px rgba(226,56,58,0.4);
        transform:translateY(-1px);
    }
    .bsLogin{
        color:rgba(244,239,230,0.85);
        font-size:13px;font-weight:600;
        background:transparent;
        border:1px solid rgba(244,239,230,0.18);
        padding:8px 20px;border-radius:7px;
        transition:border-color .2s ease,color .2s ease,background .2s ease;
    }
    .bsLogin:hover{
        transform:translateY(-1px);
    }
    @media(max-width:1024px){
        #bsHeader{padding:0 24px}
        .bsNav{display:none}
        .bsHamburger{display:flex}
    }
    @media(max-width:640px){
        #bsHeader{height:58px;padding:0 16px}
        .bsLogo{font-size:14px}
        #bsMobMenu{top:58px}
        .hiddenDesktop
        {
            display: none;
        }

        .bsMobBtns {
            display: flex;
            flex-direction: column;
            gap: 14px;
            width: 100%;
            margin-top: 8px;
            padding-top: 8px;
        }
        #bsMobMenu
        {
            width: 100%;
            justify-content: center;
            align-items: center;
        }

    }
</style>

<?php
    $page_id          = get_option('as_ranking_page_id');
    $ranking_page_url         = get_permalink($page_id);

    $page_id        = get_option('as_news_page_id');
    $news_page_url         = get_permalink($page_id);

    $page_id        = get_option('as_main_home_page_id');
    $main_home_page_url         = get_permalink($page_id);

    $page_id         = get_option('as_matches_page_id');
    $matches_page_url         = get_permalink($page_id);

    $page_id         = get_option('as_player_game_details_page_id');
    $players_page_url         = get_permalink($page_id);

    $shop_link = get_option('shop_link');
?>
<header id="bsHeader">
    <a href="https://billiardscore.com/" class="bsLogo">
        <span class="bsDot">●</span>
        <span>بیلیارد اسکور</span>
    </a>
    <ul class="bsNav">
        <a href="https://billiardscore.com/home-page/">خانه</a>
        <li><a href="https://billiardscore.com/%d8%a8%d8%b1%da%af%d9%87-%d9%85%d8%b3%d8%a7%d8%a8%d9%82%d8%a7%d8%aa/">مسابقات</a></li>
        <li><a href="https://billiardscore.com/news/">اخبار</a></li>
        <li><a href="https://billiardscore.com/%d9%84%db%8c%d8%b3%d8%aa-%d8%a8%d8%a7%d8%b2%db%8c%da%a9%d9%86%d8%a7%d9%86-2/">بازیکنان</a></li>
        <li><a href="https://billiardscore.com/rankings/">رنکینگ</a></li>
        <li><a href="https://billiardscore.com/%da%af%d8%a7%d9%84%d8%b1%db%8c-%d9%85%d8%b3%d8%a7%d8%a8%d9%82%d8%a7%d8%aa/">پخش زنده و گالری</a></li>
        <li><a href="https://billiard.market/">فروشگاه</a></li>
    </ul>
    <div class="bsActions">
        <a href="https://billiardscore.com/?mehr_panel_param=login" class="bsLogin hiddenDesktop">ورود</a>
        <a href="https://billiardscore.com/?mehr_panel_param=register" class="bsRegister hiddenDesktop">ثبت‌نام</a>
        <button class="bsHamburger" onclick="bsToggle()">
            <span></span><span></span><span></span>
        </button>
    </div>
</header>

<div id="bsMobMenu">

    <a href="<?= $main_home_page_url ?>">خانه</a>
    <a href="<?= $matches_page_url ?>">مسابقات</a>
    <a href="<?= $news_page_url ?>">اخبار</a>
    <a href=<?= $players_page_url ?>">بازیکنان</a>
    <a href="<?= $ranking_page_url ?>">رنکینگ</a>
    <a href="https://billiardscore.com/%da%af%d8%a7%d9%84%d8%b1%db%8c-%d9%85%d8%b3%d8%a7%d8%a8%d9%82%d8%a7%d8%aa/">پخش زنده و گالری</a>
    <a href="<?= $shop_link ?>">فروشگاه</a>
    <div class="bsMobBtns">
        <a href="https://billiardscore.com/?mehr_panel_param=login" class="bsLogin">ورود</a>
        <a href="https://billiardscore.com/?mehr_panel_param=register" class="bsRegister">ثبت‌نام</a>
    </div>
</div>

<script>
    function bsToggle(){document.getElementById('bsMobMenu').classList.toggle('open')}
    document.addEventListener('click',function(e){
        if(!e.target.closest('.bsHamburger')&&!e.target.closest('#bsMobMenu'))
            document.getElementById('bsMobMenu').classList.remove('open');
    });
</script>

