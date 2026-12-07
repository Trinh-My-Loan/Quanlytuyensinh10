<?php
require_once dirname(__FILE__).'/../app.php';require dirname(__FILE__).'/../ui.php';
require dirname(__FILE__).'/../candidate_portal.php';
if($candidate_panel==='tongquan'&&$_SERVER['REQUEST_METHOD']==='GET'){header('Location: index.php');exit;}
$wish_settings=!empty($dot)?period_configuration($dot['id']):array();
$wish_max=isset($wish_settings['max_wishes'])?(int)$wish_settings['max_wishes']:3;
$wish_reason=wish_block_reason(!empty($dot)?$dot:false,!empty($profile)?$profile['trang_thai_ho_so']:'');
$school_data=!empty($dot)?candidate_wish_schools($did):array();
if($wish_reason===''&&!$school_data)$wish_reason='Chưa có trường THPT trong danh mục đăng ký. Vui lòng liên hệ cán bộ tuyển sinh.';
$wish_can_edit=$wish_reason==='';
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Đăng ký nguyện vọng - Tuyển sinh lớp 10</title><link rel="stylesheet" href="../CSS/dangkynguyenvong.css?v=20261130-blue-5"><link rel="stylesheet" href="../CSS/chucnang.css?v=20261130-blue-5"><link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css"><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet"><link rel="stylesheet" href="../CSS/theme.css?v=20261207-ui">
<link rel="stylesheet" href="../CSS/candidate-portal.css?v=20261130-blue-5"><link rel="stylesheet" href="../CSS/candidate-profile.css?v=20261130-blue-5"><link rel="stylesheet" href="../CSS/candidate-theme.css?v=20261207-ui"><link rel="stylesheet" href="../candidate-exam-ticket.css?v=20261207-ui"></head><body class="theme-page-dangkynguyenvong candidate-profile-page<?php echo $candidate_panel==='theduthi'?' candidate-ticket-active':''; ?>">
<header class="header"><div class="header-top"><div class="brand"><div class="brand-icon"><i class="fa-solid fa-graduation-cap"></i></div><div><h2>TUYỂN SINH LỚP 10</h2><p>SỞ GIÁO DỤC VÀ ĐÀO TẠO TP. HỒ CHÍ MINH</p></div></div><?php account_menu(); ?></div></header>
<?php candidate_navigation(); ?><main class="container candidate-main"><?php candidate_ticket_notice($account['id'],!empty($hid)?$hid:0,!empty($did)?$did:0);if($candidate_panel==='nguyenvong'): require dirname(__FILE__).'/../candidate_wishes_ui.php'; ?><?php else: candidate_content(); endif; ?><footer>© 2026 Hệ thống tuyển sinh lớp 10 - Sở Giáo dục và Đào tạo</footer></main><?php ui_end(); ?><script src="../candidate-exam-ticket.js?v=20261206-1" defer></script></body></html>
