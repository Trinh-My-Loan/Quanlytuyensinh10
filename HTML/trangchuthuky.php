<?php require_once dirname(__FILE__).'/../app.php';
require_once dirname(__FILE__).'/../secretary_period_context.php';
$secretary_period=secretary_open_period();
if($secretary_period){
    $secretary_needs_context=!isset($_GET['dot_id'],$_GET['ky_thi'])||(string)$_GET['dot_id']!==(string)$secretary_period['id']||(string)$_GET['ky_thi']!==(string)$secretary_period['ky_thi_id'];
    $_GET['dot_id']=(string)$secretary_period['id'];$_GET['ky_thi']=(string)$secretary_period['ky_thi_id'];
    if($_SERVER['REQUEST_METHOD']==='GET'&&$secretary_needs_context){header('Location: trangchuthuky.php?'.http_build_query($_GET));exit;}
}else{$_GET['dot_id']='0';$_GET['ky_thi']='0';}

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
<link rel="stylesheet" href="../secretary-workflow.css?v=20261207-4">
<link rel="stylesheet" href="../CSS/secretary-layout.css?v=20261207-1">
</head>
<body class="theme-page-trangchuthuky">
<?php require dirname(__FILE__).'/../secretary_navigation_ui.php'; ?>

    <!-- Top Navigation -->
    <div class="top-navbar">
        <div class="navbar-brand">
            <i class="fa-solid fa-graduation-cap"></i> PHÂN HỆ THƯ KÝ HỘI ĐỒNG CHẤM THI
        </div>
        <?php account_menu(); ?>
    </div>

<div class="sec-messages"><?php ui_messages(); ?></div>
<?php if($secretary_period){ ?><div class="sec-period"><small>ĐỢT TUYỂN SINH ĐANG LÀM VIỆC</small><strong><?php echo h($secretary_period['ten_dot']); ?></strong></div><?php } ?>
<?php require dirname(__FILE__).'/../secretary_workspace_ui.php'; ?>
<?php ui_end(); ?>

<script src="../JS/marking-results.js?v=20261203-2"></script>
</body>
</html>
