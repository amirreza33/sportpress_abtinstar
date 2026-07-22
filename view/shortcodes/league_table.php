
<script src="https://cdn.tailwindcss.com"></script>
<link rel="preconnect" href="https://fonts.googleapis.com">
<link href="https://fonts.googleapis.com/css2?family=Anton&family=Vazirmatn:wght@400;500;600;700;800;900&family=JetBrains+Mono:wght@500;600;700&display=swap" rel="stylesheet">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL . '/assets/css/shortcodes/general.css' ?>">
<style>
  :root{
    --bg: #0c0a0a;
    --card: #161313;
    --card-2: #1d1919;
    --border: rgba(255,255,255,0.07);
    --red: #ca0000;
    --red-deep: #5c0000;
    --red-bright: #ff2b2b;
    --gold: #e2a63c;
    --ink: #f2ecec;
    --ink-dim: #8f7f7c;
  }
  *{ font-family: 'Vazirmatn', sans-serif; }
  .f-display{ font-family: 'Vazirmatn', sans-serif; font-weight: 800; }
  .f-num{ font-family: 'Anton', sans-serif; font-style: normal; }
  .f-mono{ font-family: 'JetBrains Mono', monospace; font-variant-numeric: tabular-nums; }

  body{ background: var(--bg); color: var(--ink); }

  /* ---------- Ticket card base (from site reference) ---------- */
  .ticket{
    position: relative;
    background: var(--card);
    border: 1px solid var(--border);
    border-radius: 18px;
    overflow: visible;
  }
  .ticket-accent{
    position: absolute; top:0; left: 14px; right: 14px; height: 3px;
    background: linear-gradient(90deg, transparent, var(--gold), transparent);
    border-radius: 0 0 3px 3px;
  }
  .ticket-accent.red{
    background: linear-gradient(90deg, transparent, var(--red-bright), transparent);
  }
  .ticket-notch{ position: absolute; width: 16px; height: 16px; background: var(--bg); border-radius: 50%; top: 50%; transform: translateY(-50%); }
  .ticket-notch.right{ right: -8px; }
  .ticket-notch.left{ left: -8px; }
  .ticket-dash{ border-top: 1.5px dashed rgba(255,255,255,0.14); }

  /* status pill */
  .status-pill{ background: rgba(226,166,60,0.10); border: 1px solid rgba(226,166,60,0.28); color: var(--gold); }
  .status-pill .dot{ background: var(--gold); }
  .status-pill.red{ background: rgba(202,0,0,0.12); border-color: rgba(255,43,43,0.35); color: var(--red-bright); }
  .status-pill.red .dot{ background: var(--red-bright); }
  .status-pill.muted{ background: rgba(255,255,255,0.04); border-color: rgba(255,255,255,0.12); color: var(--ink-dim); }
  .status-pill.muted .dot{ background: var(--ink-dim); }

  .icon-btn{ width: 28px; height: 28px; background: var(--card-2); border: 1px solid var(--border); color: var(--ink-dim); transition: color .15s ease, border-color .15s ease; }
  .icon-btn:hover{ color: var(--ink); border-color: rgba(255,255,255,0.2); }

  .avatar{
    width: 52px; height: 52px; border-radius: 9999px;
    display:flex; align-items:center; justify-content:center;
    font-family:'Anton',sans-serif; font-size: 19px; color:#fff;
    background: linear-gradient(155deg, var(--red) 0%, var(--red-deep) 100%);
    border: 2px solid rgba(255,255,255,0.06);
  }

  .btn-primary{ background: var(--red); color:#fff; transition: background .15s ease, transform .1s ease; }
  .btn-primary:hover{ background: var(--red-bright); }
  .btn-primary:active{ transform: scale(0.98); }
  .btn-outline{ background: transparent; border: 1px solid var(--border); color: var(--ink-dim); transition: border-color .15s ease, color .15s ease; }
  .btn-outline:hover{ border-color: rgba(255,255,255,0.22); color: var(--ink); }

  /* filters */
  .pill{ background: var(--card-2); border: 1px solid var(--border); color: var(--ink-dim); transition: all .18s ease; }
  .pill:hover{ border-color: var(--red); color: var(--ink); }
  .pill-active{ background: var(--red); border-color: var(--red); color: #fff; }
  .pill-active:hover{ color:#fff; }

  .tab-underline{ position: relative; color: var(--ink-dim); }
  .tab-underline.active{ color: var(--ink); }
  .tab-underline.active::after{
    content:""; position:absolute; right:0; left:0; bottom:-1px; height:3px;
    background: var(--red); box-shadow: 0 0 10px var(--red-bright);
  }

  /* zone pennant on table rows */
  .pennant{ position: relative; width: 10px; }
  .pennant::before{
    content:""; position: absolute; top:0; bottom:0; right:0; width: 10px;
    clip-path: polygon(0 0, 100% 0, 100% 50%, 100% 100%, 0 100%, 45% 50%);
  }
  .pennant.ucl::before{ background: var(--red); }
  .pennant.rel::before{ background: #4a2020; }
  .pennant.none::before{ background: transparent; }

  .row_tr{ opacity:0; transform: translateY(6px); animation: rise .4s ease forwards; cursor:pointer; }
  @keyframes rise{ to{ opacity:1; transform: translateY(0);} }
  @media (prefers-reduced-motion: reduce){ .row_tr{ animation:none; opacity:1; transform:none; } }
  .row_tr:hover{ background: linear-gradient(90deg, rgba(202,0,0,0.08), transparent 65%); }
  .row_tr:hover .squad-badge{ transform: rotate(-6deg) scale(1.05); }
  .row_tr .chevron{ opacity:0; transition: opacity .15s ease, transform .15s ease; transform: translateX(4px); }
  .row_tr:hover .chevron{ opacity:1; transform: translateX(0); }
  .squad-badge{ transition: transform .2s ease; background: linear-gradient(155deg, var(--red) 0%, var(--red-deep) 100%); }

  .profile-scroll{ scroll-snap-type: x proximity; scrollbar-width: none; }
  .profile-scroll::-webkit-scrollbar{ display:none; }
  .profile-card{ scroll-snap-align: start; }

  /* ---------- Banner ---------- */
  .banner{
    position: relative;
    background:
      radial-gradient(120% 140% at 85% -10%, rgba(202,0,0,0.35), transparent 55%),
      radial-gradient(80% 120% at 10% 120%, rgba(202,0,0,0.16), transparent 60%),
      var(--card);
    border: 1px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
  }
  .banner-pitch{
    position: absolute; inset: 0; opacity: 0.5;
    background-image:
      repeating-linear-gradient(90deg, rgba(255,255,255,0.035) 0 1px, transparent 1px 46px);
    mask-image: linear-gradient(180deg, black, transparent 85%);
  }
  .banner-arc{
    position: absolute; left: 50%; top: -140px; width: 320px; height: 320px;
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 9999px;
    transform: translateX(-50%);
  }
  .banner-ring{
    position: absolute; left: 50%; top: -220px; width: 480px; height: 480px;
    border: 1px solid rgba(255,255,255,0.035);
    border-radius: 9999px;
    transform: translateX(-50%);
  }
  .banner-stat{ border-inline-start: 1px solid var(--border); }
  .banner-stat:first-child{ border-inline-start: none; }
  .banner-cta{
    background: var(--red);
    color: #fff;
    transition: background .15s ease, transform .1s ease, box-shadow .2s ease;
    box-shadow: 0 8px 24px -8px rgba(202,0,0,0.55);
  }
  .banner-cta:hover{ background: var(--red-bright); }
  .banner-cta:active{ transform: scale(0.98); }
  .banner-badge{
    background: rgba(226,166,60,0.10);
    border: 1px solid rgba(226,166,60,0.28);
    color: var(--gold);
  }

  ::-webkit-scrollbar{ height:6px; width:6px; }
  ::-webkit-scrollbar-thumb{ background: var(--red-deep); border-radius: 3px; }
  ::-webkit-scrollbar-track{ background: var(--card-2); }
  a:focus-visible, button:focus-visible, .row_tr:focus-visible{ outline: 2px solid var(--red-bright); outline-offset: 2px; }
</style>




  
  <!-- ============ BANNER ============ -->
  <section class=" mx-auto px-5 pt-6">
    <div class="banner px-6 py-8 md:px-10 md:py-10 mb-7">
      <div class="banner-ring"></div>
      <div class="banner-arc"></div>
      <div class="banner-pitch"></div>
      


      <div class="relative flex flex-col md:flex-row md:items-center md:justify-between gap-7">
        <div class="max-w-md">
         
         
          <h1 class="f-display text-[1.9rem] md:text-[2.5rem] leading-[1.15] text-white mb-2">
            نبرد قهرمانی از همین‌جا شروع می‌شود
          </h1>
          <p class="text-[13px] md:text-sm text-[var(--ink-dim)] leading-7">
            جدول رده‌بندی، آمار زنده و مسیر صعود و سقوط ۲۰ تیم را دنبال کن.
          </p>
          <button class="banner-cta rounded-xl px-6 py-3 text-[13px] font-bold mt-5">مشاهده جدول کامل</button>
        </div>

        <!--<div class="flex items-stretch gap-6 md:gap-8 shrink-0">-->
        <!--  <div class="banner-stat px-0 md:px-6 text-center md:text-right">-->
        <!--    <div class="f-num text-3xl text-white">۲۰</div>-->
        <!--    <div class="f-mono text-[10px] text-[var(--ink-dim)] mt-1 tracking-wide">تیم</div>-->
        <!--  </div>-->
        <!--  <div class="banner-stat px-6 text-center md:text-right">-->
        <!--    <div class="f-num text-3xl text-white">۳۸</div>-->
        <!--    <div class="f-mono text-[10px] text-[var(--ink-dim)] mt-1 tracking-wide">هفته</div>-->
        <!--  </div>-->
        <!--  <div class="banner-stat px-6 text-center md:text-right">-->
        <!--    <div class="f-num text-3xl text-[var(--red-bright)]">۰۰</div>-->
        <!--    <div class="f-mono text-[10px] text-[var(--ink-dim)] mt-1 tracking-wide">هفته جاری</div>-->
        <!--  </div>-->
        <!--</div>-->
      </div>
    </div>
  </section>

  <!-- ============ FILTERS ============ -->
  <section class=" mx-auto px-5">
    <div class="flex flex-wrap gap-2 mb-6">
      <button class="pill pill-active px-4 py-2 text-xs font-medium flex items-center gap-2">
        لیگ برتر
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
      </button>
      <button class="pill px-4 py-2 text-xs font-medium flex items-center gap-2">
        فصل ۲۰۲۶/۲۷
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
      </button>
      <button class="pill px-4 py-2 text-xs font-medium flex items-center gap-2">
          
        همه هفته‌ها
        <svg width="11" height="11" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M6 9l6 6 6-6"/></svg>
      </button>
      
    </div>
    
    

    <!--<div class="flex gap-6 border-b border-[var(--border)] mb-1 text-sm f-display font-normal">-->
    <!--  <button class="tab-underline active pb-2.5">خلاصه</button>-->
    <!--  <button class="tab-underline pb-2.5">کامل</button>-->
    <!--  <button class="tab-underline pb-2.5">فرم اخیر</button>-->
    <!--</div>-->
  </section>

  <!-- ============ TABLE (ticket card) ============ -->
  <section class=" mx-auto px-5 pt-4 pb-10">
    <div class="ticket">
      <div class="ticket-accent red"></div>
      <div class="overflow-x-auto">
        <table class="w-full min-w-[620px] border-collapse border-none">
          <thead>
            <tr class="text-[var(--ink-dim)] text-[10px] f-mono tracking-wider border-b border-[var(--border)]">
              <th class="w-[10px]"></th>
              <th class="text-right px-3 py-3 font-medium">#</th>
              <th class="!text-right px-2 py-3 font-medium">تیم</th>
              <th class="!text-center px-2 py-3 font-medium"> تعداد بازی ها</th>
              <th class="!text-center px-2 py-3 font-medium">برد</th>
              <th class="!text-center px-2 py-3 font-medium">باخت</th>
              <th class="!text-center px-3 py-3 font-medium">امتیاز</th>
              <th class="w-6"></th>
            </tr>
          </thead>
          <tbody id="table-body" class="divide-y divide-[var(--border)]"></tbody>
        </table>
      </div>
    </div>

    <!-- Legend -->
    <div class="flex flex-wrap items-center gap-5 mt-4 f-mono text-[10px] text-[var(--ink-dim)]">
      <div class="flex items-center gap-2">
        <span class="inline-block w-2.5 h-2.5" style="background:var(--red); clip-path: polygon(0 0,100% 50%,0 100%)"></span>
        صعود به لیگ قهرمانان
      </div>
      <div class="flex items-center gap-2">
        <span class="inline-block w-2.5 h-2.5" style="background:#4a2020; clip-path: polygon(0 0,100% 50%,0 100%)"></span>
        سقوط
      </div>
    </div>
  </section>
  

  <script>
    const teams = [
      "آرسنال","استون ویلا","بورنموث","برنتفورد","برایتون","چلسی",
      "کریستال پالاس","اورتون","فولام","لیدز","لیورپول","منچسترسیتی",
      "منچستریونایتد","نیوکاسل","ناتینگهام","سوندرلند","تاتنهام","وستهم",
      "ولورهمپتون","برنلی"
    ];

    const iconCopy = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="9" y="9" width="13" height="13" rx="2"/><path d="M5 15H4a2 2 0 01-2-2V4a2 2 0 012-2h9a2 2 0 012 2v1"/></svg>`;
    const iconShare = `<svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 3.9M15.4 6.6L8.6 10.5"/></svg>`;

    function statusFor(pos){
      if (pos <= 4) return { cls: "red", label: "کاندید صعود" };
      if (pos >= 18) return { cls: "muted", label: "منطقه سقوط" };
      return { cls: "", label: "میان‌جدول" };
    }

    // ---- Standings table ----
    const tbody = document.getElementById('table-body');
    teams.forEach((name, i) => {
      const pos = i + 1;
      const zone = pos <= 4 ? "ucl" : pos >= 18 ? "rel" : "none";
      const tr = document.createElement('tr');
      tr.className = "row_tr";
      
      tr.tabIndex = 0;
      tr.style.animationDelay = (i * 0.03) + "s";
      
      tr.innerHTML = `
        <td class="pennant ${zone} p-0"></td>
        <td class="px-3 py-3 f-num text-lg text-[var(--ink-dim)] align-middle">${String(pos).padStart(2,'0')}</td>
        <td class="px-2 py-3">
          <div class="flex items-center gap-3">
            <div class="squad-badge w-7 h-7 flex items-center justify-center f-num text-sm text-white shrink-0" style="clip-path: polygon(15% 0,100% 0,85% 100%,0 100%)">
              ${name.slice(0,1)}
            </div>
            <span class="text-[13.5px] font-medium text-white">${name}</span>
          </div>
        </td>
        <td class="text-center px-2 py-3 f-mono text-sm text-[var(--ink-dim)]">0</td>
        <td class="text-center px-2 py-3 f-mono text-sm text-[var(--ink-dim)]">0</td>
        <td class="text-center px-2 py-3 f-mono text-sm text-[var(--ink-dim)]">0</td>
        <td class="text-center px-3 py-3 f-num text-lg text-white">0</td>
        <td class="px-2 chevron text-[var(--red-bright)]">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M15 6l-6 6 6 6"/></svg>
        </td>
      `;
      tbody.appendChild(tr);
    });
  </script>

