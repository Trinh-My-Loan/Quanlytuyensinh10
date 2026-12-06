<?php require_once dirname(__FILE__).'/../app.php'; require dirname(__FILE__).'/../ui.php'; ?>
<?php if(allowed(array('thisinh'))){require dirname(__FILE__).'/../candidate_home_ui.php';exit;} ?>
<?php if(allowed(array('thisinh'))){require dirname(__FILE__).'/../candidate_home_ui.php';exit;} ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cổng Thông Tin Tuyển Sinh Lớp 10 THPT</title>
    <!-- Font Awesome Icons & Google Fonts -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <!-- Đường dẫn CSS liên kết đúng cấu trúc thư mục -->
    <link rel="stylesheet" href="../CSS/trangchu.css?v=20261130-blue-5">
<link rel="stylesheet" href="../CSS/chucnang.css?v=20261130-blue-5">
<link rel="stylesheet" href="../CSS/theme.css?v=20261203-blue-6">
</head>
<body class="theme-page-index">

    <!-- Thanh Menu Đầu Trang -->
    <nav class="navbar">
        <div class="logo-section">
            <div class="logo-icon"><i class="fa-solid fa-graduation-cap"></i></div>
            <div class="logo-text">
                <h3>SỞ GIÁO DỤC VÀ ĐÀO TẠO</h3>
                <h2>THÀNH PHỐ HỒ CHÍ MINH</h2>
            </div>
        </div>
        <ul class="nav-links">
            <li><a href="index.php" class="active"><i class="fa-solid fa-house"></i> Trang chủ</a></li>
            <li><a href="#vanban">Văn bản - Thông báo</a></li>
            <li><a href="#truong">Thông tin trường THPT</a></li>
            <li><a href="#diadiem">Địa điểm thi</a></li>
            <li><a href="#vanban">Hướng dẫn đăng ký</a></li>
            <li><a href="#lienhe">Liên hệ</a></li>
            <?php if($account): $home_pages=array('thisinh'=>'dangkynguyenvong.php?panel=hoso','canbo'=>'trangchucanbo.php','thuky'=>'trangchuthuky.php','admin'=>'demo_quan_ly_phach.php');$account_home=isset($home_pages[$account['role']])?$home_pages[$account['role']]:'index.php'; ?>
            <li><?php account_menu(); ?></li>
            <?php else: ?><li><a href="dangnhap.php" class="btn-login-nav"><i class="fa-solid fa-user"></i> Đăng nhập</a></li><?php endif; ?>
        </ul>
    </nav>

    <!-- Phần Banner Trung Tâm -->
    <div class="hero-banner">
        <h1 class="hero-title">Cổng thông tin <span>tuyển sinh lớp 10</span></h1>

        <!-- Các Thẻ Chức Năng Nhanh -->
        <div class="grid-container">
            <a href="#lich" class="card-action">
                <div class="card-icon"><i class="fa-solid fa-calendar-days"></i></div>
                <div class="card-content">
                    <strong>Lịch trình kỳ thi lớp 10</strong>
                    <?php $schedule=one('SELECT * FROM dot_tuyen_sinh ORDER BY id LIMIT 1'); echo $schedule?'Thời gian đăng ký: '.h($schedule['ngay_mo']).' đến '.h($schedule['ngay_dong']):'Chưa có lịch đăng ký'; ?>
                </div>
            </a>

            <a href="#tracuu" class="card-action">
                <div class="card-icon"><i class="fa-solid fa-magnifying-glass"></i></div>
                <div class="card-content">
                    <strong>Tra cứu điểm thi</strong>
                    Xem chi tiết điểm số các môn Toán, Văn, Ngoại ngữ và môn Chuyên
                </div>
            </a>

            <a href="<?php echo allowed(array('thisinh'))?'dangkynguyenvong.php?panel=ketqua':'#tracuu'; ?>" class="card-action">
                <div class="card-icon"><i class="fa-solid fa-chart-line"></i></div>
                <div class="card-content">
                    <strong>Tra cứu kết quả xét tuyển</strong>
                    Xem điểm chuẩn NV1, NV2, NV3 và danh sách trúng tuyển chính thức
                </div>
            </a>

            <a href="dangkynguyenvong.php?panel=nguyenvong" class="card-action">
                <div class="card-icon"><i class="fa-solid fa-pen-to-square"></i></div>
                <div class="card-content">
                    <strong>Đăng ký nguyện vọng</strong>
                    Đăng ký và sắp xếp nguyện vọng tuyển sinh lớp 10
                </div>
            </a>
        </div>
    </div>

    <!-- PHẦN BỔ SUNG: VĂN BẢN TUYỂN SINH -->
    <div class="section-container" id="vanban"><?php ui_messages(); ?>
        <h3 class="section-title">Văn Bản Tuyển Sinh Lớp 10</h3>
        <div class="vb-grid">
            <div class="vb-card">
                <div class="vb-icon" style="background-color: #f59e0b;"><i class="fa-solid fa-file-lines"></i></div>
                <h4>Thông báo văn bản</h4>
                <p>Thông tin chi tiết các văn bản, quy chế mới nhất của Sở GD&ĐT về tuyển sinh.</p>
            </div>
            <div class="vb-card">
                <div class="vb-icon" style="background-color: #38bdf8;"><i class="fa-solid fa-graduation-cap"></i></div>
                <h4>Đăng ký tuyển sinh lớp 10</h4>
                <p>Công cụ hỗ trợ việc đăng ký thi tuyển sinh vào lớp 10 THPT công lập và chuyên.</p>
            </div>
            <div class="vb-card">
                <div class="vb-icon" style="background-color: #5c94f6;"><i class="fa-solid fa-school"></i></div>
                <h4>Thông tin trường THPT</h4>
                <p>Thông tin chi tiết về các trường THPT bao gồm chỉ tiêu, môn chuyên, địa chỉ đào tạo.</p>
            </div>
            <div class="vb-card">
                <div class="vb-icon" style="background-color: #10b981;"><i class="fa-solid fa-address-card"></i></div>
                <h4>Tra cứu thông tin</h4>
                <p>Công cụ hỗ trợ tra cứu thông tin đăng ký, kết quả tuyển sinh lớp 10 nhanh chóng.</p>
            </div>
        </div>

        <!-- PHẦN BỔ SUNG: TIN TỨC - THÔNG BÁO MỚI NHẤT -->
        <h3 class="section-title">Tin Tức - Thông Báo Mới Nhất</h3>
<div class="news-grid"><?php foreach(rows('SELECT * FROM thong_bao ORDER BY ngay_dang DESC') as $news): ?><div class="news-card"><div class="news-icon"><i class="fa-solid fa-bullhorn"></i></div><div class="news-content"><h5><?php echo h($news['tieu_de']); ?></h5><span>Cập nhật: <?php echo h($news['ngay_dang']); ?></span><p style="font-size:12px;margin-top:8px"><?php echo h($news['noi_dung']); ?></p></div></div><?php endforeach; ?></div>
<div id="lich" class="ui-detail"><h3 class="section-title">Lịch tuyển sinh</h3><div class="data-content"><?php table_data(rows('SELECT ten_dot AS "Đợt",ngay_mo AS "Ngày mở",ngay_dong AS "Ngày đóng",trang_thai AS "Trạng thái" FROM dot_tuyen_sinh')); ?></div></div>
<div id="truong" class="ui-detail"><h3 class="section-title">Trường THPT và chỉ tiêu</h3><?php ui_part('Trường THPT và chỉ tiêu'); ?></div>
<div id="tracuu" class="ui-detail"><h3 class="section-title">Tra cứu kết quả đã công bố</h3><?php ui_part('Tra cứu kết quả đã công bố'); ?></div>
<div id="diadiem" class="ui-detail"><h3 class="section-title">Địa điểm thi</h3><div class="data-content"><?php table_data(rows('SELECT ten_dia_diem AS "Địa điểm",dia_chi AS "Địa chỉ" FROM dia_diem_thi')); ?></div></div>
<p id="lienhe" class="ui-status">Liên hệ trường THCS hoặc cán bộ tuyển sinh để được hỗ trợ hồ sơ.</p>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>© 2026 Cổng Thông Tin Tuyển Sinh Lớp 10 THPT · Sở Giáo dục và Đào tạo Thành phố Hồ Chí Minh</p>
    </div>

<?php ui_end(); ?>
</body>
</html>
