<?php require_once dirname(__FILE__).'/../app.php';
if(isset($_GET['tab']) && $_GET['tab']==='2'){header('Location: demo_quan_ly_phach.php');exit;}
require_once dirname(__FILE__).'/../marking_results.php';
require dirname(__FILE__).'/../ui.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phân hệ Thư ký Hội đồng Chấm thi - Tuyển sinh Lớp 10</title>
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
            grid-template-columns: 280px 1fr;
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
        }

        .panel-title {
            font-size: 13.5px;
            font-weight: 700;
            color: var(--theme-primary);
            margin-bottom: 16px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        /* Menu chức năng thư ký bên trái */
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

        /* Content Sections bên phải */
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        .section-header {
            font-size: 15px; font-weight: 700; color: var(--theme-primary);
            margin-bottom: 16px; display: flex; justify-content: space-between; align-items: center;
        }

        /* Form Controls & Filter */
        .filter-row {
            display: grid;
            grid-template-columns: 1fr 2fr;
            gap: 12px;
            margin-bottom: 16px;
        }
        .form-group { margin-bottom: 14px; }
        .form-label { display: block; font-size: 12.5px; font-weight: 600; color: #334155; margin-bottom: 5px; }
        .form-control {
            width: 100%; height: 40px; padding: 0 12px;
            border: 1px solid var(--theme-input-border); border-radius: 8px; font-size: 13px; background: var(--theme-surface-soft); outline: none;
        }

        /* Download box template */
        .download-box {
            background: var(--theme-surface-soft);
            border: 1px solid var(--theme-border);
            border-radius: 10px;
            padding: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 16px;
        }
        .btn-download {
            background: #10b981; color: white; border: none;
            padding: 0 16px; height: 38px; border-radius: 8px;
            font-size: 13px; font-weight: 700; cursor: pointer;
            display: flex; align-items: center; gap: 8px; text-decoration: none;
        }
        .btn-download:hover { background: #059669; }

        /* Upload Dropzone */
        .upload-dropzone {
            border: 2px dashed var(--theme-input-border); border-radius: 12px; padding: 30px 20px;
            text-align: center; background: var(--theme-surface-soft); cursor: pointer; transition: all 0.2s; margin-bottom: 16px;
        }
        .upload-dropzone:hover { border-color: var(--theme-primary); background: var(--theme-accent-soft); }
        .upload-dropzone i { font-size: 36px; color: var(--theme-primary); margin-bottom: 10px; }

        table { width: 100%; border-collapse: collapse; font-size: 13.5px; margin-top: 10px; }
        th { background: var(--theme-surface-soft); color: #475569; font-weight: 700; padding: 10px 12px; text-align: left; border-bottom: 1px solid var(--theme-border); }
        td { padding: 12px; border-bottom: 1px solid var(--theme-surface-soft); color: #1e293b; }
        tr:hover td { background: var(--theme-surface-soft); }

        .badge { padding: 4px 10px; border-radius: 20px; font-size: 11.5px; font-weight: 700; }
        .badge-success { background: #e6f6ee; color: #16794d; }
        .badge-warning { background: #fef3c7; color: #b45309; }
    </style>
<link rel="stylesheet" href="../CSS/chucnang.css?v=20261130-blue-5">
<link rel="stylesheet" href="../CSS/theme.css?v=20261203-blue-6">
<link rel="stylesheet" href="../CSS/secretary-scores.css?v=20261203-1">
<link rel="stylesheet" href="../CSS/marking-results.css?v=20261203-2">
</head>
<body class="theme-page-trangchuthuky">

    <!-- Top Navigation -->
    <div class="top-navbar">
        <div class="navbar-brand">
            <i class="fa-solid fa-graduation-cap"></i> PHÂN HỆ THƯ KÝ HỘI ĐỒNG CHẤM THI
        </div>
        <?php account_menu(); ?>
    </div>

<div style="padding:12px 30px 0"><?php ui_links();ui_messages(); ?></div>
    <!-- Main Layout -->
    <div class="main-layout">
        
        <!-- Cột Trái: Menu chức năng thư ký -->
        <div class="panel-card workflow-menu">
            <div class="panel-title">Chức Năng Thư Ký</div>
            <div class="tab-menu">
                <button class="tab-btn" onclick="switchTab(0)"><span>1</span> Xem danh sách thi</button>
                <button class="tab-btn active" onclick="switchTab(1)"><span>2</span> Nhập điểm thi (Excel)</button>
                <button class="tab-btn" onclick="window.location.href='demo_quan_ly_phach.php'"><span>3</span> Quản lý phách</button>
                <button class="tab-btn" onclick="window.location.href='trangchuthuky.php?tab=3&amp;ky_thi=<?php echo h(isset($_GET['ky_thi'])?(int)$_GET['ky_thi']:1); ?>'"><span>4</span> Thống kê kết quả chấm thi</button>
            </div>
        </div>

        <!-- Cột Phải: Nội dung chi tiết chức năng Nhập điểm -->
        <div class="panel-card"><div class="secretary-panel" id="secretary-0" hidden><div class="section-header">Danh sách bài thi</div><?php ui_part('Danh sách bài thi và điểm'); ?></div><div class="secretary-panel" id="secretary-1">
            <?php require dirname(__FILE__).'/../secretary_scores_ui.php'; ?>
            </div><div class="secretary-panel" id="secretary-2" hidden></div><div class="secretary-panel" id="secretary-3" hidden><?php require dirname(__FILE__).'/../marking_results_ui.php'; ?></div>
        </div>
    </div>
    <script>function switchTab(index){document.querySelectorAll('.tab-btn').forEach(function(b,i){b.classList.toggle('active',i===index);});document.querySelectorAll('.secretary-panel').forEach(function(p,i){p.hidden=i!==index;});}switchTab(<?php echo isset($_GET['tab'])?max(0,min(3,(int)$_GET['tab'])):1; ?>);</script>
<?php ui_end(); ?>
<script src="../JS/secretary-scores.js?v=20261203-1"></script>
<script src="../JS/marking-results.js?v=20261203-2"></script>
</body>
</html>
