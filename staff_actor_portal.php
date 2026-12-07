<?php
// This controller runs before the shared management actions and exports.
$actor_role=$page==='trangchucoithi'?'coithi':'chamthi';
if(!$account||$account['role']!==$actor_role){header('HTTP/1.1 403 Forbidden');exit('Không có quyền truy cập.');}
require_once dirname(__FILE__).'/staff_management.php';
$profile=one('SELECT cb.*,t.ten_truong,m.ten_mon FROM can_bo_ho_so cb LEFT JOIN truong t ON t.id=cb.truong_id LEFT JOIN mon_thi m ON m.id=cb.mon_id WHERE cb.user_id=?',array($account['id']));
if(!$profile||$profile['trang_thai']!=='hoat_dong'){header('HTTP/1.1 403 Forbidden');exit('Tài khoản chưa có hồ sơ hoạt động. Vui lòng liên hệ cán bộ quản lý.');}
if(empty($_SESSION['csrf']))$_SESSION['csrf']=sha1(uniqid(mt_rand(),true));
$message='';$actor_error='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    try{
        need(isset($_POST['csrf'])&&is_string($_POST['csrf'])&&$_POST['csrf']===$_SESSION['csrf'],'Phiên thao tác không hợp lệ. Hãy tải lại trang.');
        $action=value('action');
        if($action==='logout'){session_destroy();header('Location: dangnhap.php');exit;}
        need($action==='actor_password','Thao tác không được phép.');
        $current=one('SELECT password FROM users WHERE id=?',array($account['id']));
        need(auth_password_verify(value('current_password'),$current['password']),'Mật khẩu hiện tại không đúng.');
        need(strlen(value('new_password'))>=6&&strlen(value('new_password'))<=100,'Mật khẩu mới từ 6 đến 100 ký tự.');
        need(value('new_password')===value('confirm_password'),'Xác nhận mật khẩu không khớp.');
        run_sql('UPDATE users SET password=? WHERE id=?',array(auth_password_hash(value('new_password')),$account['id']));$message='Đã đổi mật khẩu.';
    }catch(Exception $e){$actor_error=$e->getMessage();}
}
$title=$actor_role==='coithi'?'Cán bộ coi thi':'Cán bộ chấm thi';
$events=array();foreach(staff_schedule_rows() as $event)if($event['person']['id']==$account['id']&&$event['kind']===($actor_role==='coithi'?'coi_thi':'cham_thi'))$events[]=$event;
$periods=array();foreach($events as $event)$periods[$event['dot_id']]=$event['period'];
$duties=$actor_role==='coithi'
    ?rows("SELECT dt.id AS dot_id,dt.ten_dot,m.ten_mon,dd.ten_dia_diem AS dia_diem,p.ten_phong AS nhom,IF(pc.vai_tro='chinh','Giám thị 1','Giám thị 2') AS nhiem_vu FROM phong_thi_can_bo pc JOIN phong_thi p ON p.id=pc.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id JOIN dia_diem_dot cfg ON cfg.dia_diem_id=dd.id JOIN dot_tuyen_sinh dt ON dt.id=cfg.dot_id JOIN mon_thi m ON m.id=pc.mon_id WHERE pc.user_id=? ORDER BY dt.id DESC,p.ten_phong,m.id",array($account['id']))
    :rows("SELECT pc.dot_id,dt.ten_dot,m.ten_mon,COALESCE(ct.ten_to,'Chưa xếp tổ') AS nhom,pc.nhiem_vu FROM cham_thi_phan_cong pc JOIN dot_tuyen_sinh dt ON dt.id=pc.dot_id JOIN mon_thi m ON m.id=pc.mon_id LEFT JOIN cham_thi_to ct ON ct.dot_id=pc.dot_id AND ct.mon_id=pc.mon_id AND ct.user_id=pc.user_id WHERE pc.user_id=? ORDER BY dt.id DESC,m.id",array($account['id']));
foreach($duties as $duty)$periods[$duty['dot_id']]=$duty['ten_dot'];
$bags=array();
if($actor_role==='chamthi'){
    $bags=rows('SELECT ct.dot_id,dt.ten_dot,t.ma_tui,m.ten_mon,t.trang_thai,COUNT(b.id) AS so_bai FROM cham_thi_tui ct JOIN dot_tuyen_sinh dt ON dt.id=ct.dot_id JOIN tui_bai_thi t ON t.id=ct.tui_id JOIN mon_thi m ON m.id=ct.mon_id LEFT JOIN bai_thi b ON b.tui_id=t.id WHERE ct.user_id=? GROUP BY ct.dot_id,dt.ten_dot,t.id,t.ma_tui,m.ten_mon,t.trang_thai ORDER BY dt.id DESC,t.ma_tui',array($account['id']));
    foreach(rows('SELECT pc.dot_id,dt.ten_dot FROM cham_thi_phan_cong pc JOIN dot_tuyen_sinh dt ON dt.id=pc.dot_id WHERE pc.user_id=?',array($account['id'])) as $p)$periods[$p['dot_id']]=$p['ten_dot'];
}
require_once dirname(__FILE__).'/staff_actor_period.php';
foreach($bags as $bag)$periods[$bag['dot_id']]=$bag['ten_dot'];
$assigned_periods=$periods;
$actor_period_options=rows("SELECT * FROM dot_tuyen_sinh ORDER BY CASE WHEN trang_thai='mo' AND CURDATE() BETWEEN ngay_mo AND ngay_dong THEN 0 WHEN trang_thai='mo' THEN 1 ELSE 2 END,ngay_mo DESC,id DESC");
$actor_default=actor_default_period($actor_period_options,$assigned_periods);
if(!$assigned_periods&&$actor_default!=='')foreach($actor_period_options as $p)if((string)$p['id']===$actor_default)$periods[$p['id']]=$p['ten_dot'];
$selected=isset($_GET['dot_id'])&&is_scalar($_GET['dot_id'])?(string)$_GET['dot_id']:'';
if($selected==='')$selected=$actor_default;
if($selected!==''&&!isset($periods[$selected])){header('HTTP/1.1 403 Forbidden');exit('Bạn chưa được phân công trong đợt này.');}
$schedule=array();foreach($events as $event)if($selected===''||$event['dot_id']==$selected)$schedule[]=array('Đợt'=>$event['period'],'Ngày'=>$event['date'],'Buổi'=>$event['session']==='sang'?'Sáng':($event['session']==='chieu'?'Chiều':$event['session']),'Giờ bắt đầu'=>!empty($event['start_time'])?$event['start_time']:'Chưa thiết lập','Giờ kết thúc'=>!empty($event['end_time'])?$event['end_time']:'Chưa thiết lập','Môn'=>$event['subject'],'Địa điểm'=>$event['location'],'Nhiệm vụ'=>$event['role']);
$bag_rows=array();foreach($bags as $bag)if($selected===''||$bag['dot_id']==$selected)$bag_rows[]=array('Đợt'=>$bag['ten_dot'],'Túi bài'=>$bag['ma_tui'],'Môn'=>$bag['ten_mon'],'Số bài'=>$bag['so_bai'],'Trạng thái'=>$bag['trang_thai']);
$duty_rows=array();foreach($duties as $duty)if($selected===''||$duty['dot_id']==$selected){$r=array('Đợt'=>$duty['ten_dot'],'Môn'=>$duty['ten_mon']);if(isset($duty['dia_diem']))$r['Địa điểm']=$duty['dia_diem'];$r[$actor_role==='coithi'?'Phòng thi':'Tổ chấm']=$duty['nhom'];$r['Nhiệm vụ']=$duty['nhiem_vu'];$duty_rows[]=$r;}
?>
<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title><?php echo h($title); ?> · Tuyển sinh 10</title><link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&amp;display=swap" rel="stylesheet"><link rel="stylesheet" href="../CSS/staff-actor.css?v=20261207-2"><link rel="stylesheet" href="../CSS/staff-actor-layout.css?v=20261207-1"></head><body>
<header class="actor-header"><a class="brand" href="<?php echo h($page); ?>.php">TUYỂN SINH 10</a><?php account_menu(); ?></header>
<div class="layout"><aside><a class="actor-sidebar-brand" href="<?php echo h($page); ?>.php"><span>🎓</span><strong>Hệ thống<br>Tuyển sinh</strong></a><div class="actor-sidebar-content"><div class="avatar"><?php echo $actor_role==='coithi'?'CT':'CH'; ?></div><h2><?php echo h($title); ?></h2><p><?php echo h($profile['ma_can_bo']); ?></p><nav><a href="#schedule">Lịch làm việc</a><?php if($actor_role==='chamthi'): ?><a href="#bags">Túi bài được giao</a><?php endif; ?><a href="#profile">Thông tin cá nhân</a><a href="#password">Đổi mật khẩu</a></nav></div><div class="actor-sidebar-logout"><?php start_form('logout'); ?><button>Đăng xuất</button></form></div></aside>
<main><div class="intro"><small>CỔNG LÀM VIỆC CÁ NHÂN</small><h1>Xin chào, <?php echo h($account['hoten']); ?></h1><p><?php echo $actor_role==='coithi'?'Theo dõi lịch coi thi, phòng thi và nhiệm vụ của bạn.':'Theo dõi lịch chấm thi, tổ chấm và túi bài được phân công.'; ?></p></div>
<?php if($message!=='')echo '<p class="notice">'.h($message).'</p>';if($actor_error!=='')echo '<p class="error">'.h($actor_error).'</p>'; ?>
<div class="actor-period"><small>ĐỢT TUYỂN SINH ĐANG LÀM VIỆC</small><strong><?php echo isset($periods[$selected])?h($periods[$selected]):'Chưa có đợt tuyển sinh'; ?></strong></div><form class="filter" method="get"><label>Đợt tuyển sinh <select name="dot_id"><?php foreach($periods as $id=>$name)echo '<option value="'.(int)$id.'"'.((string)$id===$selected?' selected':'').'>'.h($name).'</option>'; ?></select></label><button>Xem lịch</button></form>
<div class="stats"><section><strong><?php echo count($schedule); ?></strong><span>Ca làm việc</span></section><section><strong><?php echo count($assigned_periods); ?></strong><span>Đợt được phân công</span></section><?php if($actor_role==='chamthi'): ?><section><strong><?php echo count($bag_rows); ?></strong><span>Túi bài được giao</span></section><?php endif; ?></div>
<section class="card" id="schedule"><h2><?php echo $actor_role==='coithi'?'Lịch coi thi của tôi':'Lịch chấm thi của tôi'; ?></h2><?php if($schedule)table_data($schedule);else echo '<p class="empty">Chưa có lịch làm việc trong đợt đã chọn. Lịch sẽ hiển thị khi cán bộ quản lý hoàn tất phân công và thiết lập thời gian.</p>'; ?></section>
<section class="card"><h2>Phân công của tôi</h2><?php if($duty_rows)table_data($duty_rows);else echo '<p class="empty">Bạn chưa có phân công trong đợt đã chọn.</p>'; ?></section>
<?php if($actor_role==='chamthi'): ?><section class="card" id="bags"><h2>Túi bài được giao</h2><?php if($bag_rows)table_data($bag_rows);else echo '<p class="empty">Bạn chưa được giao túi bài trong đợt đã chọn.</p>'; ?><p class="muted">Điểm thi được tổng hợp và nhập bởi bộ phận thư ký theo quy trình hiện hành.</p></section><?php endif; ?>
<section class="card" id="profile"><h2>Thông tin cá nhân</h2><dl><?php foreach(array('Tài khoản'=>$account['username'],'Mã cán bộ'=>$profile['ma_can_bo'],'Trường công tác'=>$profile['ten_truong'],'Môn giảng dạy'=>$profile['ten_mon'],'Điện thoại'=>$profile['dien_thoai'],'Địa chỉ'=>$profile['dia_chi']) as $label=>$v)echo '<div><dt>'.h($label).'</dt><dd>'.h($v?$v:'Chưa cập nhật').'</dd></div>'; ?></dl></section>
<section class="card" id="password"><h2>Đổi mật khẩu</h2><?php start_form('actor_password');field('Mật khẩu hiện tại','current_password','','password','required autocomplete="current-password"');field('Mật khẩu mới','new_password','','password','required minlength="6" maxlength="100" autocomplete="new-password"');field('Xác nhận mật khẩu mới','confirm_password','','password','required minlength="6" maxlength="100" autocomplete="new-password"'); ?><button>Lưu mật khẩu</button></form></section>
</main></div></body></html>
<?php exit; ?>
