<?php require_once dirname(__FILE__).'/../app.php';
require dirname(__FILE__).'/../ui.php';
// An explicit period in the URL keeps the same context throughout all five steps.
$workflow_selected=!empty($_GET['dot_id']) && $dt && (int)$_GET['dot_id']===(int)$did;
if($workflow_selected){$_GET['summary_open']=1;$_GET['survey_open']=1;$_GET['run_open']=1;}
$admission_source=$dt?admission_source($dt['ky_thi_id'],$did):array('subjects'=>array(),'candidates'=>array());
require_once dirname(__FILE__).'/../admission_summary.php';
$admission_summary=$dt?as_summary($admission_source,$dt):array();
if(isset($_GET['summary_download'])&&$dt){as_export($admission_summary,$dt);}
require_once dirname(__FILE__).'/../admission_run.php';
$admission_run_view=$dt?ar_view($dt,$admission_source):array();
$quotas=$dt?$admission_run_view['quotas']:array();
if(isset($_GET['run_download'])&&$dt){ar_export($admission_run_view,$dt);}
$admission_ready=0;foreach($admission_source['candidates'] as $candidate)if($candidate['eligible'])$admission_ready++;
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Hệ Thống Xét Tuyển Lớp 10 - Luồng Chuẩn Cán Bộ</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--theme-surface-soft); color: #1e293b; display: flex; flex-direction: column; min-height: 100vh; }

        /* Top Header */
        .top-navbar {
            background: linear-gradient(135deg, var(--theme-primary), var(--theme-primary-light));
            color: white;
            padding: 14px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; font-size: 17px; font-weight: 700; }
        .user-badge { background: rgba(255,255,255,0.2); padding: 5px 14px; border-radius: 20px; font-size: 13px; font-weight: 600; }

        /* Main Layout 2 Cột */
        .main-layout {
            padding: 24px;
            display: grid;
            grid-template-columns: 320px 1fr;
            gap: 20px;
            flex: 1;
        }

        .panel-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--theme-border);
            padding: 20px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
            height: fit-content;
            margin-bottom: 20px;
        }

        .panel-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--theme-primary);
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Menu các bước xét tuyển bên trái */
        .tab-menu { display: flex; flex-direction: column; gap: 8px; }
        .tab-btn {
            display: flex; align-items: center; gap: 12px;
            padding: 12px 14px; border-radius: 10px;
            background: var(--theme-surface-soft); color: #475569;
            font-size: 13px; font-weight: 600; border: 1px solid var(--theme-border);
            cursor: pointer; text-align: left; transition: all 0.2s;
        }
        .tab-btn:hover, .tab-btn.active {
            background: var(--theme-primary); color: white; border-color: var(--theme-primary);
        }
        .tab-btn span {
            width: 24px; height: 24px; background: rgba(0,0,0,0.08);
            border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 12px;
        }
        .tab-btn.active span { background: rgba(255,255,255,0.25); color: white; }

        /* Form Controls */
        .form-group { margin-bottom: 12px; }
        .form-label { display: block; font-size: 12px; font-weight: 600; color: #334155; margin-bottom: 4px; }
        .form-control {
            width: 100%; height: 38px; padding: 0 12px;
            border: 1px solid var(--theme-input-border); border-radius: 8px; font-size: 13px; background: var(--theme-surface-soft); outline: none;
        }
        .btn-primary-custom {
            width: 100%; height: 42px; background: var(--theme-primary); color: white; border: none;
            border-radius: 8px; font-size: 13.5px; font-weight: 700; cursor: pointer;
            display: flex; align-items: center; justify-content: center; gap: 8px; margin-top: 10px;
        }
        .btn-primary-custom:hover { background: var(--theme-primary-hover); }

        /* Content Sections bên phải */
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        .section-header {
            font-size: 15px; font-weight: 700; color: var(--theme-primary);
            margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center;
        }

        /* Biểu đồ phổ điểm */
        .chart-container {
            background: var(--theme-surface-soft); border: 1px solid var(--theme-border); border-radius: 10px; padding: 16px; margin-bottom: 16px;
        }
        .chart-bars {
            height: 140px; display: flex; align-items: flex-end; justify-content: space-around;
            padding-top: 15px; border-bottom: 2px solid var(--theme-input-border);
        }
        .bar-col { display: flex; flex-direction: column; align-items: center; gap: 6px; }
        .bar { width: 40px; background: var(--theme-primary); border-radius: 6px 6px 0 0; display: flex; justify-content: center; color: white; font-size: 10.5px; font-weight: 700; padding-top: 6px; }
        
        .stats-grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 12px; margin-bottom: 16px; }
        .stat-box { background: var(--theme-surface-soft); border: 1px solid var(--theme-border); padding: 12px; border-radius: 8px; text-align: center; }
        .stat-box span { font-size: 11px; color: #64748b; font-weight: 600; }
        .stat-box h3 { font-size: 16px; color: var(--theme-primary); font-weight: 800; margin-top: 4px; }

        /* Toolbar & Tables */
        .filter-toolbar { display: flex; gap: 10px; margin-bottom: 16px; align-items: center; flex-wrap: wrap; }
        .search-box { flex: 1; position: relative; display: flex; align-items: center; }
        .search-box i { position: absolute; left: 12px; color: #94a3b8; }
        .search-input {
            width: 100%; height: 38px; padding: 0 12px 0 36px;
            border: 1px solid var(--theme-input-border); border-radius: 8px; font-size: 13px; outline: none;
        }
        .filter-select { height: 38px; padding: 0 10px; border: 1px solid var(--theme-input-border); border-radius: 8px; font-size: 13px; background: white; color: #334155; }

        table { width: 100%; border-collapse: collapse; font-size: 13.5px; margin-top: 10px; }
        th { background: var(--theme-surface-soft); color: #475569; font-weight: 700; padding: 10px 12px; text-align: left; border-bottom: 1px solid var(--theme-border); }
        td { padding: 12px; border-bottom: 1px solid var(--theme-surface-soft); color: #1e293b; }
        tr:hover td { background: var(--theme-surface-soft); }

        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; }
        .badge-pass { background: #e6f6ee; color: #16794d; }
        .badge-wait { background: #fef3c7; color: #b45309; }
        
        .btn-sm {
            padding: 6px 12px; background: var(--theme-primary); color: white; border: none;
            border-radius: 6px; font-size: 12px; font-weight: 600; cursor: pointer;
        }
        .btn-sm:hover { background: var(--theme-primary-hover); }

        .sub-section-title {
            font-size: 14px;
            font-weight: 700;
            color: var(--theme-primary);
            margin: 20px 0 10px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }
    </style>
<link rel="stylesheet" href="../CSS/chucnang.css?v=20261130-blue-5">
<link rel="stylesheet" href="../CSS/theme.css?v=20261203-blue-6">
<link rel="stylesheet" href="../CSS/staff-navigation.css?v=20261130-blue-5">
<link rel="stylesheet" href="../CSS/staff-theme.css?v=20261203-blue-6"><link rel="stylesheet" href="../CSS/admission-summary.css?v=<?php echo filemtime(dirname(__FILE__).'/../CSS/admission-summary.css'); ?>"><link rel="stylesheet" href="../CSS/admission-run.css?v=20261203-balanced-3"><link rel="stylesheet" href="../CSS/admission-approval.css?v=<?php echo filemtime(dirname(__FILE__).'/../CSS/admission-approval.css'); ?>"><link rel="stylesheet" href="../CSS/admission-workflow-steps.css?v=20261203-2">
<link rel="stylesheet" href="../CSS/survey-periods.css?v=20261203-3">
</head>
<body data-run-picker="<?php echo empty($_GET['run_open'])?'true':'false'; ?>" data-summary-picker="<?php echo empty($_GET['summary_open'])?'true':'false'; ?>" data-survey-picker="<?php echo empty($_GET['survey_open'])?'true':'false'; ?>" class="theme-page-xt as-page">
<?php require dirname(__FILE__).'/../staff_sidebar.php'; ?>
<div class="staff-page-content">

    <!-- Top Navigation -->
    <div class="top-navbar">
        <div class="navbar-brand">
            <i class="fa-solid fa-graduation-cap"></i> HỆ THỐNG QUẢN TRỊ XÉT TUYỂN LỚP 10 - TOÀN DIỆN
        </div>
        <?php account_menu(); ?>
    </div>

<?php if(!$workflow_selected){ ?><main class="admission-period-entry" style="padding:28px 24px"><?php require dirname(__FILE__).'/../admission_period_cards_ui.php'; ?></main></div><?php ui_end(); ?></body></html><?php exit; } ?>
<div class="as-intro" style="padding:12px 30px 0"><?php ui_links();ui_messages();
if($dt){
    $other_periods=rows('SELECT DISTINCT dt.id,dt.ten_dot FROM dot_tuyen_sinh dt JOIN ho_so hs ON hs.ky_thi_id=dt.ky_thi_id JOIN bai_thi b ON b.ho_so_id=hs.id JOIN diem_thi d ON d.bai_thi_id=b.id WHERE dt.ky_thi_id<>? ORDER BY dt.id',array($dt['ky_thi_id']));
    if($other_periods&&!sp_active()){echo '<div class="ui-message" style="background:#fff7df;color:#785a13">Bảng dưới chỉ hiển thị điểm của <strong>'.h($dt['ten_dot']).'</strong>. Có điểm đã lưu ở đợt khác: ';foreach($other_periods as $other)echo '<a style="margin-right:12px" href="xt.php?dot_id='.(int)$other['id'].'&amp;tab=0">'.h($other['ten_dot']).' — Xem điểm</a>';echo '</div>';}
}
?></div>
<?php if(!$dt){echo '<p>Không tìm thấy đợt.</p>';echo '</div></body></html>';ui_end();exit;} ?>
    <!-- Main Layout -->
    <div class="main-layout">
        
        <!-- CỘT TRÁI: Menu tiến trình & Thiết lập đợt -->
        <div>
            <div class="panel-card workflow-menu">
                <div class="panel-title">Tiến Trình Xét Tuyển</div>
                <div class="tab-menu">
                    <button class="tab-btn active" onclick="window.location.href='xt.php?tab=0&amp;dot_id=<?php echo (int)$did; ?>'"><span>1</span> Kết quả tổng hợp dữ liệu</button>
                    <button class="tab-btn" onclick="window.location.href='xt.php?tab=1&amp;dot_id=<?php echo (int)$did; ?>'"><span>2</span> Khảo sát & Mô phỏng phổ điểm</button>
                    <a class="admission-quota-step" href="trangchucanbo.php?panel=chitieu&amp;dot_id=<?php echo (int)$did; ?>"><span>3</span> Giao chỉ tiêu</a>
                    <button class="tab-btn" onclick="window.location.href='xt.php?tab=2&amp;dot_id=<?php echo (int)$did; ?>'"><span>4</span> Tiến hành xét tuyển & Lọc NV</button>
                    <button class="tab-btn" onclick="switchTab(3)"><span>5</span> Thống kê kết quả xét tuyển</button>
                </div>
            </div>

            <!-- Form Thiết lập đợt tuyển sinh mới -->
            <div class="panel-card as-config">
                <div class="panel-title"><i class="fa-solid fa-gears"></i> Cấu Hình Xét Tuyển</div><strong class="admission-selected-period"><?php echo h($dt['ten_dot']); ?></strong>
                <details class="ui-detail" id="regionSettings"><summary>Khu vực & điểm ưu tiên</summary><?php region_settings($dt['ky_thi_id']); ?></details>
                <details class="as-settings-extra"><summary>Thiết lập đợt tuyển sinh</summary><?php ui_part('Cấu hình đợt'); ?></details><?php require dirname(__FILE__).'/../admission_summary_controls.php'; require dirname(__FILE__).'/../admission_run_config.php'; ?>
            </div>
        </div>

        <!-- CỘT PHẢI: Nội dung chi tiết từng tab -->
        <div class="panel-card">
            
            <!-- TAB 1: KẾT QUẢ TỔNG HỢP DỮ LIỆU -->
            <div class="tab-content active" id="func-0"><?php if(empty($_GET['summary_open'])){require dirname(__FILE__).'/../summary_period_cards_ui.php';} ?><div id="asSummaryDetail" <?php echo empty($_GET['summary_open'])?'hidden':''; ?>><?php if(!empty($_GET['summary_open'])){ ?><a class="sp-back" href="trangchucanbo.php">← Đổi đợt tuyển sinh</a><?php } require dirname(__FILE__).'/../admission_summary_ui.php'; ?></div></div>

            <!-- TAB 2: KHẢO SÁT & MÔ PHỎNG PHỔ ĐIỂM -->
            <div class="tab-content" id="func-1">
                <?php if(empty($_GET['survey_open'])){require dirname(__FILE__).'/../survey_period_cards_ui.php';}else{ ?>
                <a class="sp-back" href="trangchucanbo.php">← Đổi đợt tuyển sinh</a><div class="section-header"><span>2. Phổ điểm xét tuyển · <?php echo h($dt['ten_dot']); ?></span></div>
                <?php require_once dirname(__FILE__).'/../khaosat.php';survey_render($admission_source,$dt); } ?>
            </div>
            <!-- TAB 3: TIẾN HÀNH XÉT TUYỂN & LỌC THEO NGUYỆN VỌNG 1, 2, 3 -->
            <div class="tab-content" id="func-2"><?php if(empty($_GET['run_open'])){require dirname(__FILE__).'/../run_period_cards_ui.php';}else{ ?><a class="sp-back" href="trangchucanbo.php">← Đổi đợt tuyển sinh</a><?php require dirname(__FILE__).'/../admission_run_ui.php'; } ?></div>

            <!-- TAB 4: KIỂM TRA & PHÊ DUYỆT KẾT QUẢ -->
            <div class="tab-content" id="func-3"><?php require dirname(__FILE__).'/../admission_statistics_ui.php'; ?>
            </div>

        </div>

    </div>

    <script>
        function switchTab(index) {
            document.body.dataset.admissionTab=String(index);document.dispatchEvent(new CustomEvent('admission:tab',{detail:index}));var tabUrl=new URL(location.href);tabUrl.searchParams.set('tab',index);history.replaceState(null,'',tabUrl.toString());
            const tabs = document.querySelectorAll('.tab-btn');
            const contents = document.querySelectorAll('.tab-content');
            
            tabs.forEach((t, i) => {
                if(i === index) t.classList.add('active');
                else t.classList.remove('active');
            });

            contents.forEach((c, i) => {
                if(i === index) c.classList.add('active');
                else c.classList.remove('active');
            });
        }
    </script>
<script>function filterCandidates(){var q=document.getElementById('searchCandidate').value.toLowerCase(),nv=document.getElementById('filterNV').value,st=document.getElementById('filterStatus').value;document.querySelectorAll('#tableThiSinh tr').forEach(function(r){r.hidden=!(r.textContent.toLowerCase().includes(q)&&(nv==='all'||(r.dataset.nvs||'').split(' ').includes(nv))&&(!st||(r.dataset.status||'cho_xet')===st));});}switchTab(<?php echo isset($_GET['tab'])?max(0,min(3,(int)$_GET['tab'])):0; ?>);</script><?php require dirname(__FILE__).'/../truong_trungtuyen.php';ui_end(); ?>
</div>
<script src="../JS/admission-summary.js?v=<?php echo filemtime(dirname(__FILE__).'/../JS/admission-summary.js'); ?>"></script>
<script src="../JS/admission-run.js?v=20261203-clean-2"></script>
<script src="../JS/admission-approval.js?v=<?php echo filemtime(dirname(__FILE__).'/../JS/admission-approval.js'); ?>"></script>
</body>
</html>
