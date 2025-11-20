<?php
$controller = new \App\controller\automatic_match_time();
?>
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>plugins/select2/select2.min.css">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>assets/css/automatic_match_time.css">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>assets/css/jalalidatepicker.min.css">
<link rel="stylesheet" href="<?= AS_DIR_VIEW_URL ?>assets/css/select2-custom.css">

<style>
    :root{
        --bg:#ffffff;
        --muted:#6b7280;
        --accent:#0f172a;
        --primary:#0ea5a4;
        --success:#10b981;
        --danger:#ef4444;
        --card:#f8fafc;
        --border:#e6e9ee;
    }


    .card{
        background: var(--card);
        border: 1px solid var(--border);
        border-radius: 12px;
        padding: 16px;
        box-shadow: 0 6px 20px rgba(18,38,63,0.06);
        max-width: 1100px;
        margin: 0 auto;
    }

    h2{ margin: 0 0 12px 0; font-size: 18px; }

    .table-wrap{
        overflow-x:auto;
        border-radius:8px;
    }

    table{
        width:100%;
        border-collapse:collapse;
        min-width:720px;
        background:var(--bg);
    }

    thead th{
        text-align:right;
        padding:12px 16px;
        font-size:13px;
        color:var(--muted);
        border-bottom:1px solid var(--border);
        white-space:nowrap;
    }

    tbody td{
        text-align:right;
        padding:14px 16px;
        font-size:14px;
        vertical-align:middle;
        border-bottom:1px solid #f1f4f8;
    }

    tbody tr:hover td{ background: linear-gradient(90deg, rgba(14,165,164,0.03), rgba(14,165,164,0.01)); }

    .status{
        display:inline-block;
        padding:6px 10px;
        font-size:13px;
        border-radius:999px;
        color:#fff;
    }
    .status.active{ background:var(--success); }
    .status.pending{ background:#f59e0b; } /* amber */
    .status.offline{ background:var(--danger); }

    .btn{
        font-size:13px;
        padding:6px 10px;
        border-radius:8px;
        border:1px solid transparent;
        cursor:pointer;
        background:transparent;
    }
    .btn.primary{ color:var(--primary); border-color: rgba(14,165,164,0.12); }
    .btn.ghost{ color:var(--muted); }

    .avatar{
        display:inline-flex;
        align-items:center;
        gap:10px;
    }
    .avatar .circle{
        width:36px; height:36px; border-radius:50%;
        background:#c7f0ee; color:var(--accent); display:inline-grid; place-items:center;
        font-weight:600;
    }

    /* responsive: stack smaller screens */
    @media (max-width:640px){
        thead th:nth-child(3), tbody td:nth-child(3) { display:none; } /* hide email */
        thead th:nth-child(5), tbody td:nth-child(5) { display:none; } /* hide status */
    }
</style>

<div class="row">
    <section class="col-lg-12">
        <?php echo $data["display_notice"]; ?>
    </section>
</div>

<div class="container mt-5">

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title"><?= $data['title'] ?? "ثبت اتوماتیک زمان مسابقات" ?></h3>
                </div>
                <div class="card-body">
                    <form method="post" action="" id="registerCompetitionForm" class="mb-4">
                        <div class="row g-3">

                            <!-- نام مسابقه -->
                            <div class="col-md-4">
                                <label for="competitionId" class="form-label">نام مسابقه</label>
                                <select class="form-control select2" id="competitionId" name="competition_id" dir="rtl" required>
                                    <option value="">انتخاب مسابقه...</option>
                                    <?php
                                    foreach ($data['matches'] as $match){
                                    ?>
                                        <option value="<?= $match['ID'] ?>"><?= $match['title'] ?? '' ?></option>
                                    <?php } ?>
                                </select>
                            </div>

                            <!-- تعداد میز -->
                            <div class="col-md-4">
                                <label for="competitionTableCount" class="form-label">تعداد میز</label>
                                <input type="number" class="form-control" id="competitionTableCount" name="competition_table_count" placeholder="تعداد میز را وارد کنید" required
                                       value="<?php echo isset($data['formData']['competition_table_count']) ? htmlspecialchars($data['formData']['competition_table_count']) : ''; ?>">
                            </div>

                            <!-- مدت زمان هر بازی -->
                            <div class="col-md-4">
                                <label for="competitionDuration" class="form-label">مدت زمان هر بازی(دقیقه)</label>
                                <input type="number" class="normal-example form-control" id="competitionDuration" placeholder="30" name="competition_duration" required
                                       value="<?php echo isset($data['formData']['competition_duration']) ? htmlspecialchars($data['formData']['competition_duration']) : ''; ?>">
                            </div>
                        </div>

                        <div class="row g-3 mt-3 time-row">
                            <!-- تاریخ شروع مسابقه -->
                            <div class="col-md-4">
                                <label for="startDate" class="form-label">تاریخ شروع مسابقه</label>
                                <input autocomplete="off" data-jdp class="form-control" id="startDate" name="start_date" placeholder="تاریخ شروع مسابقه" required
                                       value="<?php echo isset($data['formData']['start_date']) ? intval($data['formData']['start_date']) : ''; ?>">
                            </div>

                            <!-- تاریخ پایان مسابقه -->
                            <div class="col-md-4">
                                <label for="endDate" class="form-label">تاریخ پایان مسابقه</label>
                                <input autocomplete="off" data-jdp class="form-control" id="endDate" name="end_date" placeholder="تاریخ پایان مسابقه" required
                                       value="<?php echo isset($data['formData']['end_date']) ? intval($data['formData']['end_date']) : ''; ?>">
                            </div>

                        </div>

                        <div id="timeSectionsContainer">
                            <div class="row g-3 mt-3 time-row">
                                <!-- ساعت شروع مسابقه -->
                                <div class="col-md-4">
                                    <label for="startDate" class="form-label">ساعت شروع مسابقه</label>
                                    <input autocomplete="off" data-jdp data-jdp-only-time class="form-control" id="startTime" name="time[0][start_time]" placeholder="ساعت شروع مسابقه" required
                                           value="">
                                </div>

                                <!-- تاریخ پایان مسابقه -->
                                <div class="col-md-4">
                                    <label for="endTime" class="form-label">ساعت پایان مسابقه</label>
                                    <input data-jdp data-jdp-only-time class="form-control" id="endTime" name="time[0][end_time]" placeholder="ساعت پایان مسابقه" required
                                           value="" autocomplete="off">
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label">  </label>
                                    <div class="btn-action ak-btn-action">+</div>
                                </div>


                            </div>
                        </div>

                        <div class="row g-3 mt-3">
                            <!-- دکمه ثبت -->
                            <div class="col-md-4 d-flex align-items-end">
                                <button type="submit" name="insertmatch" value="1" class="btn btn-primary w-100">ثبت</button>
                            </div>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <div class="card" role="region" aria-label="نمونه جدول">
        <h2>لیست کاربران — نمونه</h2>

        <div class="table-wrap">
           <table>
                <thead>
                <tr>
                    <th>round_number</th>
                    <th>position 1 </th>
                    <th>position 1</th>
                    <th>start date</th>
                    <th>end date</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($data['games'] as $game){  ?>
                    <tr>
                    <td>
                        <?php echo $game['round_number'] ?>
                    </td>
                    <td><?php echo $game['player_1_position'] ?></td>
                    <td><?php echo $game['player_2_position'] ?></td>
                    <td><span class="status active"><?php echo $game['start_date'] ?></span></td>
                    <td><span class="status active"><?php echo $game['end_date'] ?></span></td>
                </tr>
                <?php } ?>
                </tbody>
            </table>

</div>

<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>plugins/jquery/jquery.min.js"></script>
<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>assets/js/jalalidatepicker.min.js"></script>
<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>assets/js/automatic_match_time.js"></script>
<script type="text/javascript" src="<?= AS_DIR_VIEW_URL ?>assets/js/customizejalalidate.js"></script>