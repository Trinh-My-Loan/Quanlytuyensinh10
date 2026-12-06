<?php
if($_SERVER['REQUEST_METHOD']==='GET'&&isset($_GET['staff_download'])&&in_array($_GET['staff_download'],array('all','csv_template','coi_thi','cham_thi'))){header('Location: taicanbo_csv.php?'.http_build_query($_GET));exit;}
require_once dirname(__FILE__).'/../app.php';
if($_SERVER['REQUEST_METHOD']==='GET'&&isset($_GET['marking_assignment_csv'])){require_once dirname(__FILE__).'/../marking_assignment_csv.php';try{ma_export();}catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());exit;}}
if($_SERVER['REQUEST_METHOD']==='GET'&&isset($_GET['invigilation_csv'])){require_once dirname(__FILE__).'/../invigilation_csv.php';try{ia_export();}catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());exit;}}
if($_SERVER['REQUEST_METHOD']==='GET'&&isset($_GET['panel'])){
    if(in_array($_GET['panel'],array('canbo','phancong','phancongcham'))){
        $legacy_query=$_GET;$legacy_query['panel']='nhansu';$legacy_query['staff_tab']=$_GET['panel']==='canbo'?'1':((isset($_GET['room_action'])&&$_GET['room_action']==='marking_assignments')||$_GET['panel']==='phancongcham'?'3':'2');unset($legacy_query['room_action']);header('Location: trangchucanbo.php?'.http_build_query($legacy_query));exit;
    }
    $navigation_panel=$_GET['panel'];$navigation_mode=isset($_GET['room_action'])?$_GET['room_action']:'';$navigation_target=$navigation_panel;
    if($navigation_panel==='phancongcham'){$navigation_target='phancong';if($navigation_mode==='')$navigation_mode='marking_assignments';}
    if($navigation_panel==='lichthi'&&in_array($navigation_mode,array('assignments','staff','view','list','marking_assignments')))$navigation_target='phancong';
    if(in_array($navigation_panel,array('phancong','phancongcham'))&&in_array($navigation_mode,array('schedule','invig_schedule','marking_schedule')))$navigation_target='lichthi';
    if($navigation_target!==$navigation_panel){$navigation_query=$_GET;$navigation_query['panel']=$navigation_target;if($navigation_mode!=='')$navigation_query['room_action']=$navigation_mode;header('Location: trangchucanbo.php?'.http_build_query($navigation_query));exit;}
}
if(isset($_GET['panel'])&&$_GET['panel']==='thoigian'&&isset($_GET['time_export'])&&$_SERVER['REQUEST_METHOD']==='GET'){wt_export();}
require dirname(__FILE__).'/../ui.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Trang chủ Cán bộ tuyển sinh - Hệ thống Tuyển sinh Lớp 10</title>
    <!-- Font Awesome Icons & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            background-color: var(--theme-surface-soft);
            color: #1e293b;
            display: flex;
            min-height: 100vh;
        }

        /* 1. Sidebar Menu Bên Trái (Tone Xanh Dương Sáng) */
        sidebar {
            width: 280px;
            background: #ffffff;
            border-right: 1px solid var(--theme-border);
            display: flex;
            flex-direction: column;
            position: fixed;
            height: 100vh;
            z-index: 100;
        }

        .sidebar-brand {
            padding: 24px 20px;
            display: flex;
            align-items: center;
            gap: 14px;
            border-bottom: 1px solid var(--theme-surface-soft);
        }

        .sidebar-brand .logo-icon {
            width: 42px;
            height: 42px;
            background: linear-gradient(135deg, var(--theme-primary), var(--theme-primary-light));
            color: #ffffff;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            box-shadow: 0 4px 12px rgba(72, 121, 205, 0.2);
        }

        .sidebar-brand h3 {
            font-size: 13px;
            font-weight: 700;
            color: var(--theme-primary);
            line-height: 1.3;
        }

        .sidebar-menu {
            list-style: none;
            padding: 20px 12px;
            flex: 1;
            display: flex;
            flex-direction: column;
            gap: 6px;
            overflow-y: auto;
        }

        .sidebar-menu a {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 16px;
            color: #475569;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
            border-radius: 10px;
            transition: all 0.2s;
        }

        .sidebar-menu a:hover, .sidebar-menu a.active {
            background: var(--theme-accent-soft);
            color: var(--theme-primary);
        }

        .sidebar-menu a i {
            font-size: 16px;
            width: 20px;
            color: var(--theme-primary);
        }

        .sidebar-footer {
            padding: 16px 20px;
            border-top: 1px solid var(--theme-surface-soft);
        }

        .logout-btn {
            display: flex;
            align-items: center;
            gap: 10px;
            color: #ef4444;
            text-decoration: none;
            font-size: 13.5px;
            font-weight: 600;
        }

        /* 2. Main Content Bên Phải */
        .main-content {
            margin-left: 280px;
            flex: 1;
            display: flex;
            flex-direction: column;
        }

        /* Header Top */
        header {
            background: #ffffff;
            padding: 18px 30px;
            border-bottom: 1px solid var(--theme-border);
            display: flex;
            justify-content: space-between;
            align-items: center;
            position: sticky;
            top: 0;
            z-index: 99;
        }

        .header-title h2 {
            font-size: 20px;
            font-weight: 700;
            color: var(--theme-primary);
        }

        .header-title p {
            font-size: 12.5px;
            color: #64748b;
        }

        .user-profile {
            display: flex;
            align-items: center;
            gap: 12px;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            background: var(--theme-primary);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 700;
            font-size: 14px;
            box-shadow: 0 2px 8px rgba(72, 121, 205, 0.2);
        }

        .user-info h4 {
            font-size: 13.5px;
            color: #1e293b;
        }

        .user-info p {
            font-size: 11.5px;
            color: #64748b;
        }

        /* Dashboard Body */
        .dashboard-body {
            padding: 30px;
        }

        /* Thẻ Thống Kê Tổng Quan (4 Cột) */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: #ffffff;
            padding: 22px;
            border-radius: 16px;
            border: 1px solid var(--theme-border);
            box-shadow: 0 4px 15px rgba(0,0,0,0.02);
            display: flex;
            align-items: center;
            gap: 16px;
        }

        .stat-icon {
            width: 52px;
            height: 52px;
            border-radius: 14px;
            background: var(--theme-accent-soft);
            color: var(--theme-primary);
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 22px;
        }

        .stat-info span {
            font-size: 12px;
            color: #64748b;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .stat-info h3 {
            font-size: 24px;
            font-weight: 800;
            color: #1e293b;
            margin-top: 4px;
        }

        /* Grid Chức Năng Nhanh (Theo Use Case của Cán bộ) */
        .section-title {
            font-size: 16px;
            font-weight: 700;
            color: var(--theme-primary);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modules-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .module-card {
            background: #ffffff;
            border: 1px solid var(--theme-border);
            border-radius: 16px;
            padding: 24px;
            text-decoration: none;
            color: inherit;
            box-shadow: 0 4px 12px rgba(0,0,0,0.02);
            transition: all 0.25s ease;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .module-card:hover {
            transform: translateY(-4px);
            border-color: var(--theme-primary);
            box-shadow: 0 10px 30px rgba(72, 121, 205, 0.1);
        }

        .module-card-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            margin-bottom: 16px;
        }

        .module-icon {
            width: 48px;
            height: 48px;
            background: var(--theme-accent-soft);
            color: var(--theme-primary);
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
        }

        .module-card h4 {
            font-size: 16px;
            font-weight: 700;
            color: #1e293b;
            margin-bottom: 8px;
        }

        .module-card p {
            font-size: 13px;
            color: #64748b;
            line-height: 1.5;
        }

        .module-link {
            margin-top: 16px;
            font-size: 13px;
            font-weight: 700;
            color: var(--theme-primary);
            display: flex;
            align-items: center;
            gap: 6px;
        }

        /* Responsive Mobile */
        @media(max-width: 1024px) {
            .stats-grid { grid-template-columns: repeat(2, 1fr); }
            .modules-grid { grid-template-columns: 1fr; }
            sidebar { width: 80px; }
            .sidebar-brand h3, .sidebar-menu span, .sidebar-footer span { display: none; }
            .main-content { margin-left: 80px; }
        }
    </style>
<link rel="stylesheet" href="../CSS/chucnang.css?v=20261130-blue-5">
<link rel="stylesheet" href="../CSS/canbo-dashboard.css?v=20261130-blue-5">
<link rel="stylesheet" href="../CSS/staff-workspace.css?v=20261130-blue-5">
<link rel="stylesheet" href="../CSS/theme.css?v=20261205-centered-modals"><link rel="stylesheet" href="../CSS/periods.css?v=20261130-blue-5">
<link rel="stylesheet" href="../CSS/staff-navigation.css?v=20261130-blue-5">
<link rel="stylesheet" href="../CSS/staff-theme.css?v=20261203-blue-6"><link rel="stylesheet" href="../CSS/workflow-time.css?v=20261203-2">
<link rel="stylesheet" href="../CSS/invigilation-assignment.css?v=20261203-1">
</head>
<body class="theme-page-trangchucanbo">

    <!-- 1. Sidebar Menu -->
    <?php require dirname(__FILE__).'/../staff_sidebar.php'; ?>

    <!-- 2. Main Content -->
    <div class="main-content">
        <!-- Header -->
        <header>
            <div class="header-title">
                <h2>Cổng Quản Trị Tuyển Sinh Lớp 10</h2>
                <p>Năm học 2026-2027 · Sở Giáo dục và Đào tạo TP.HCM</p>
            </div>
            <?php account_menu(); ?>
        </header>

        <!-- Dashboard Body -->
        <div class="dashboard-body"><?php ui_messages(); ?>
<?php if(sp_landing()): require dirname(__FILE__).'/../staff_periods_ui.php'; elseif(isset($_GET['panel'])&&$_GET['panel']==='workspace'): require dirname(__FILE__).'/../staff_period_workspace_ui.php'; elseif(isset($_GET['panel'])&&$_GET['panel']==='thoigian'): require dirname(__FILE__).'/../workflow_time_ui.php'; elseif(isset($_GET['panel'])&&$_GET['panel']==='truong'): require dirname(__FILE__).'/../school_dashboard_ui.php'; elseif(isset($_GET['panel'])&&$_GET['panel']==='sbd'): require dirname(__FILE__).'/../sbd_dashboard_ui.php'; elseif(isset($_GET['panel'])&&$_GET['panel']==='chitieu'): require dirname(__FILE__).'/../quota_dashboard_ui.php'; elseif(isset($_GET['panel'])&&in_array($_GET['panel'],array('hoso','duyethoso','hosodaduyet'))): $panel=$_GET['panel'];require dirname(__FILE__).'/../profile_dashboard_ui.php'; elseif(isset($_GET['panel'])&&in_array($_GET['panel'],array('nhansu','hoidong','matkhau'))): require dirname(__FILE__).'/../staff_workspace_ui.php'; elseif(isset($_GET['panel'])&&in_array($_GET['panel'],array('phong','lichthi','phancong','phancongcham'))): require dirname(__FILE__).'/../room_management_ui.php'; elseif(isset($_GET['panel'])&&$_GET['panel']==='diadiem'): require dirname(__FILE__).'/../location_management_ui.php'; elseif(isset($_GET['panel'])&&$_GET['panel']==='taodot'): require dirname(__FILE__).'/../period_create_ui.php'; elseif(isset($_GET['panel'])&&$_GET['panel']==='dot'): require dirname(__FILE__).'/../periods_ui.php'; else: ?>
<?php
$dashboard_periods=rows('SELECT id,ten_dot,ngay_mo,ngay_dong,trang_thai FROM dot_tuyen_sinh ORDER BY id DESC');
$dashboard_statuses=rows('SELECT trang_thai AS status,COUNT(*) AS total FROM ho_so GROUP BY trang_thai');
$dashboard_total=0;foreach($dashboard_statuses as $item){$dashboard_total+=(int)$item['total'];}
?>
<section class="welcome-banner">
<div class="welcome-symbol"><i class="fa-solid fa-graduation-cap"></i><div class="book book-one"></div><div class="book book-two"></div><div class="book book-three"></div></div>
<div class="welcome-copy"><span>CHÀO MỪNG CÁN BỘ TUYỂN SINH</span><h1>Chào mừng, <?php echo h($account['hoten']); ?>!</h1><p>Chúc bạn một ngày làm việc hiệu quả cùng Hệ thống Tuyển sinh.</p><div class="welcome-date"><i class="fa-regular fa-calendar"></i> <?php echo date('d/m/Y'); ?></div></div>
<div class="campus-art" aria-hidden="true"><div class="campus-roof"></div><div class="campus-building"></div><div class="campus-tree tree-one"></div><div class="campus-tree tree-two"></div></div>
<div class="welcome-motto">Vững bước<br>cùng tương lai</div>
</section>
            <!-- Thống kê tổng quan -->
            <div class="stats-grid">
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-file-invoice"></i></div>
                    <div class="stat-info">
                        <span>Hồ sơ tiếp nhận</span>
                        <h3><?php $count=one('SELECT COUNT(*) AS n FROM ho_so');echo number_format($count['n']); ?></h3>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-school-flag"></i></div>
                    <div class="stat-info">
                        <span>Tổng chỉ tiêu công lập</span>
                        <h3><?php $count=one('SELECT COALESCE(SUM(so_luong),0) AS n FROM chi_tieu');echo number_format($count['n']); ?></h3>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-building-columns"></i></div>
                    <div class="stat-info">
                        <span>Trường THPT / THCS</span>
                        <h3><?php $count=one('SELECT COUNT(*) AS n FROM truong');echo $count['n']; ?> cơ sở</h3>
                    </div>
                </div>
                <div class="stat-card">
                    <div class="stat-icon"><i class="fa-solid fa-clock-rotate-left"></i></div>
                    <div class="stat-info">
                        <span>Trạng thái đợt thi</span>
                        <h3 style="color: #16794d; font-size: 18px; margin-top: 4px;"><?php $state=one('SELECT trang_thai FROM dot_tuyen_sinh ORDER BY id LIMIT 1');echo h($state?ui_status($state['trang_thai']):'Chưa có đợt'); ?></h3>
                    </div>
                </div>
            </div>


<?php if(empty($_GET['panel'])): ?>
<div class="overview-grid">
<section class="dashboard-panel"><div class="panel-heading"><h3><i class="fa-solid fa-bolt"></i> Tiến độ tuyển sinh</h3><a href="trangchucanbo.php?panel=dot">Quản lý đợt <i class="fa-solid fa-arrow-right"></i></a></div>
<div class="admission-timeline">
<?php $dashboard_steps=array(array('Mở đăng ký tuyển sinh','fa-user-plus','trangchucanbo.php?panel=dot'),array('Duyệt hồ sơ thí sinh','fa-file-circle-check','trangchucanbo.php?panel=hoso'),array('Phân phòng thi','fa-school','trangchucanbo.php?panel=phong'),array('Nhập điểm thi','fa-pen','nhapdiem.php'),array('Xét tuyển','fa-list-check','xt.php?tab=2'),array('Công bố kết quả','fa-bullhorn','xt.php?tab=3'));foreach($dashboard_steps as $step): ?>
<a class="timeline-step" href="<?php echo h($step[2]); ?>"><span><i class="fa-solid <?php echo h($step[1]); ?>"></i></span><strong><?php echo h($step[0]); ?></strong><small>Truy cập nghiệp vụ</small></a>
<?php endforeach; ?>
</div><p class="period-caption"><?php echo $dashboard_periods?'Đợt gần nhất: '.h($dashboard_periods[0]['ten_dot']).' · '.h(ui_status($dashboard_periods[0]['trang_thai'])):'Chưa có đợt tuyển sinh'; ?></p></section>
<section class="dashboard-panel quick-panel"><div class="panel-heading"><h3><i class="fa-solid fa-bolt"></i> Thao tác nhanh</h3></div><div class="quick-actions"><a href="trangchucanbo.php?panel=hoso"><i class="fa-solid fa-id-card"></i> Quản lý hồ sơ <i class="fa-solid fa-angle-right"></i></a><a href="xt.php?tab=2"><i class="fa-solid fa-graduation-cap"></i> Xét tuyển <i class="fa-solid fa-angle-right"></i></a><a href="xt.php?tab=3"><i class="fa-solid fa-chart-simple"></i> Kết quả tuyển sinh <i class="fa-solid fa-angle-right"></i></a></div></section></div>
<div class="details-grid"><section class="dashboard-panel"><div class="panel-heading"><h3><i class="fa-solid fa-chart-column"></i> Thống kê hồ sơ</h3></div><div class="status-chart">
<?php foreach($dashboard_statuses as $item): ?><div class="chart-column"><strong><?php echo (int)$item['total']; ?></strong><div class="chart-track"><div style="height:<?php echo $dashboard_total?max(3,round(100*$item['total']/$dashboard_total)):0; ?>%"></div></div><span><?php echo h(ui_status($item['status'])); ?></span></div><?php endforeach; ?>
<?php if(!$dashboard_statuses): ?><p class="empty-dashboard">Chưa có hồ sơ để thống kê.</p><?php endif; ?>
</div></section>
<section class="dashboard-panel"><div class="panel-heading"><h3><i class="fa-regular fa-clock"></i> Các đợt tuyển sinh gần đây</h3><a href="xt.php">Xem tất cả →</a></div><div class="dashboard-table-wrap"><table class="dashboard-table"><thead><tr><th>Đợt tuyển sinh</th><th>Ngày mở</th><th>Ngày đóng</th><th>Trạng thái</th></tr></thead><tbody><?php foreach(array_slice($dashboard_periods,0,4) as $period): ?><tr><td><a href="xt.php?dot_id=<?php echo (int)$period['id']; ?>"><?php echo h($period['ten_dot']); ?></a></td><td><?php echo h(date('d/m/Y',strtotime($period['ngay_mo']))); ?></td><td><?php echo h(date('d/m/Y',strtotime($period['ngay_dong']))); ?></td><td><span class="period-badge"><?php echo h(ui_status($period['trang_thai'])); ?></span></td></tr><?php endforeach; ?><?php if(!$dashboard_periods): ?><tr><td colspan="4">Chưa có đợt tuyển sinh.</td></tr><?php endif; ?></tbody></table></div></section>
<section class="dashboard-panel"><div class="panel-heading"><h3><i class="fa-regular fa-calendar-check"></i> Lịch tuyển sinh</h3><a href="xt.php">Xem chi tiết →</a></div><div class="schedule-list"><?php foreach(array_slice($dashboard_periods,0,3) as $period): ?><a href="xt.php?dot_id=<?php echo (int)$period['id']; ?>"><span class="schedule-dot"></span><time><?php echo h(date('d/m/Y',strtotime($period['ngay_mo']))); ?></time><div><strong><?php echo h($period['ten_dot']); ?></strong><small>Nhận hồ sơ đến <?php echo h(date('d/m/Y',strtotime($period['ngay_dong']))); ?></small></div></a><?php endforeach; ?><?php if(!$dashboard_periods): ?><p class="empty-dashboard">Chưa có lịch tuyển sinh.</p><?php endif; ?></div></section>
</div>
<?php endif; ?>
<?php if(!empty($_GET['panel'])): ?><div class="panel-card" style="background:white;padding:24px;border-radius:12px;margin-bottom:24px"><?php
$panel=$_GET['panel'];
if(in_array($panel,array('hoso','duyethoso','hosodaduyet'))){require dirname(__FILE__).'/../profile_dashboard_ui.php';}
elseif($panel==='chitieu'){require dirname(__FILE__).'/../quota_dashboard_ui.php';}
elseif($panel==='canbo'){echo '<h3>Danh sách cán bộ</h3><div class="data-content">';table_data(rows("SELECT id AS ID,username AS `Tài khoản`,hoten AS `Họ tên`,role AS `Vai trò` FROM users WHERE role IN ('canbo','thuky','admin') ORDER BY hoten"));echo '</div>';}
elseif($panel==='hoidong'){echo '<h3>Hội đồng & Phân công</h3>';ui_part('Hội đồng và phân công');}
elseif($panel==='phong'||$panel==='diadiem'){require dirname(__FILE__).'/../exam_places_ui.php';}
elseif($panel==='truong'){echo '<h3>Danh sách trường</h3><div class="data-content">';table_data(rows('SELECT ma_truong,ten_truong,cap_hoc,phuong_xa FROM truong'));echo '</div>';}
?></div><?php endif; ?>
            <!-- Các phân hệ chức năng chính bám sát Use Case -->
            <h3 class="section-title"><i class="fa-solid fa-cubes"></i> Các phân hệ nghiệp vụ quản lý tuyển sinh</h3>
            
            <div class="modules-grid">
                <!-- Chức năng 1 -->
                <a href="trangchucanbo.php?panel=dot" class="module-card">
                    <div>
                        <div class="module-card-top">
                            <div class="module-icon"><i class="fa-solid fa-calendar-plus"></i></div>
                            <span style="font-size: 12px; font-weight: 700; color: #16794d; background: #e6f6ee; padding: 4px 10px; border-radius: 20px;">Hoạt động</span>
                        </div>
                        <h4>Quản lý Kỳ thi & Đợt</h4>
                        <p>Tạo đợt tuyển sinh mới, gia hạn thời gian tuyển sinh và cấu hình lịch trình kỳ thi.</p>
                    </div>
                    <div class="module-link">Truy cập phân hệ <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <!-- Chức năng 2 -->
                <a href="trangchucanbo.php?panel=hoso" class="module-card">
                    <div>
                        <div class="module-card-top">
                            <div class="module-icon"><i class="fa-solid fa-users-gear"></i></div>
                        </div>
                        <h4>Quản lý Hồ sơ Thí sinh</h4>
                        <p>Kiểm tra, cập nhật trạng thái, duyệt hồ sơ, sửa đổi thông tin thí sinh đăng ký dự thi.</p>
                    </div>
                    <div class="module-link">Truy cập phân hệ <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <!-- Chức năng 3 -->
                <a href="xt.php?tab=2" class="module-card">
                    <div>
                        <div class="module-card-top">
                            <div class="module-icon"><i class="fa-solid fa-chart-line"></i></div>
                        </div>
                        <h4>Giao Chỉ Tiêu & Xét Tuyển</h4>
                        <p>Giao chỉ tiêu tuyển sinh cho các trường THPT và thực thi thuật toán xét tuyển NV1 -> NV3.</p>
                    </div>
                    <div class="module-link">Truy cập phân hệ <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <!-- Chức năng 4 -->

                <!-- Chức năng 5 -->
                <a href="trangchucanbo.php?panel=diadiem" class="module-card">
                    <div><div class="module-card-top"><div class="module-icon"><i class="fa-solid fa-map-location-dot"></i></div></div><h4>Quản lý địa điểm thi</h4><p>Xem địa chỉ các điểm thi, số phòng và tổng sức chứa theo từng kỳ thi.</p></div><div class="module-link">Truy cập phân hệ <i class="fa-solid fa-arrow-right"></i></div>
                </a>
                <a href="trangchucanbo.php?panel=phong" class="module-card">
                    <div><div class="module-card-top"><div class="module-icon"><i class="fa-solid fa-door-open"></i></div></div><h4>Quản lý phòng thi</h4><p>Xem phòng thi theo địa điểm, sức chứa và số thí sinh đã xếp phòng.</p></div><div class="module-link">Truy cập phân hệ <i class="fa-solid fa-arrow-right"></i></div>
                </a>

                <!-- Chức năng 6 -->
                <a href="xt.php?tab=3" class="module-card">
                    <div>
                        <div class="module-card-top">
                            <div class="module-icon"><i class="fa-solid fa-bullhorn"></i></div>
                            <span style="font-size: 12px; font-weight: 700; color: #b45309; background: #fef3c7; padding: 4px 10px; border-radius: 20px;">Sắp diễn ra</span>
                        </div>
                        <h4>Công Bố Kết Quả Tuyển Sinh</h4>
                        <p>Kiểm tra điểm chuẩn, phê duyệt kết quả xét tuyển toàn đợt và công bố danh sách trúng tuyển.</p>
                    </div>
                    <div class="module-link">Truy cập phân hệ <i class="fa-solid fa-arrow-right"></i></div>
                </a>
            </div>
<?php endif; ?>
        </div>
    </div>

<script>
(function(){
var input=document.getElementById('dashboardSearch');if(!input)return;
input.addEventListener('input',function(){var term=input.value.toLocaleLowerCase('vi');document.querySelectorAll('.module-card').forEach(function(card){card.hidden=card.textContent.toLocaleLowerCase('vi').indexOf(term)===-1;});if(term){var target=document.querySelector('.modules-grid');if(target)target.scrollIntoView({block:'nearest'});}});
document.addEventListener('keydown',function(e){if((e.ctrlKey||e.metaKey)&&e.key.toLowerCase()==='k'){e.preventDefault();input.focus();}});
})();
</script>
<?php ui_end(); ?>
<script src="../JS/workflow-time.js?v=20261203-2"></script>
<script src="../JS/invigilation-assignment.js?v=20261203-1"></script>
</body>
</html>
