<?php
if(!$account){header('Location: dangnhap.php');exit;}
if(empty($_SESSION['csrf']))$_SESSION['csrf']=sha1(uniqid(mt_rand(),true));
$account_error='';$account_message='';
if($_SERVER['REQUEST_METHOD']==='POST'){
    try{
        need(isset($_POST['csrf'])&&is_string($_POST['csrf'])&&$_POST['csrf']===$_SESSION['csrf'],'Phiên thao tác không hợp lệ.');
        if(value('action')==='logout'){session_destroy();header('Location: dangnhap.php');exit;}
        need(value('action')==='account_password','Thao tác không hợp lệ.');
        $existing=one('SELECT password FROM users WHERE id=?',array($account['id']));
        need(auth_password_verify(value('current_password'),$existing['password']),'Mật khẩu hiện tại không đúng.');
        need(strlen(value('new_password'))>=6&&strlen(value('new_password'))<=100,'Mật khẩu mới từ 6 đến 100 ký tự.');
        need(value('new_password')===value('confirm_password'),'Xác nhận mật khẩu không khớp.');
        need(!auth_password_verify(value('new_password'),$existing['password']),'Mật khẩu mới phải khác mật khẩu hiện tại.');
        run_sql('UPDATE users SET password=? WHERE id=?',array(auth_password_hash(value('new_password')),$account['id']));$account_message='Đã đổi mật khẩu.';
    }catch(Exception $e){$account_error=$e->getMessage();}
}
$homes=array('thisinh'=>'index.php','canbo'=>'trangchucanbo.php','admin'=>'demo_quan_ly_phach.php','thuky'=>'trangchuthuky.php','coithi'=>'trangchucoithi.php','chamthi'=>'trangchuchamthi.php');
$role_names=array('thisinh'=>'Thí sinh','canbo'=>'Cán bộ tuyển sinh','admin'=>'Quản trị viên','thuky'=>'Thư ký','coithi'=>'Cán bộ coi thi','chamthi'=>'Cán bộ chấm thi');
if(marking_council_account($account['id'])){$homes[$account['role']]='hoidongchamthi.php';$role_names[$account['role']]='Hội đồng chấm thi';}
$password_panel=isset($_GET['panel'])&&$_GET['panel']==='matkhau';
?><!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Tài khoản cá nhân</title><link rel="stylesheet" href="../CSS/staff-actor.css"></head><body><header class="actor-header"><a class="brand" href="<?php echo h(isset($homes[$account['role']])?$homes[$account['role']]:'index.php'); ?>">TUYỂN SINH 10</a><?php account_menu(); ?></header><main style="max-width:860px;margin:32px auto;padding:0 18px"><a href="<?php echo h(isset($homes[$account['role']])?$homes[$account['role']]:'index.php'); ?>">← Về trang làm việc</a><section class="card"><h1><?php echo $password_panel?'Đổi mật khẩu':'Thông tin cá nhân'; ?></h1><?php if($account_error)echo '<p class="error" role="alert">'.h($account_error).'</p>';if($account_message)echo '<p class="notice" role="status">'.h($account_message).'</p>';if($password_panel){start_form('account_password');field('Mật khẩu hiện tại','current_password','','password','required autocomplete="current-password"');field('Mật khẩu mới','new_password','','password','required minlength="6" maxlength="100" autocomplete="new-password"');field('Xác nhận mật khẩu mới','confirm_password','','password','required minlength="6" maxlength="100" autocomplete="new-password"');echo '<button>Lưu mật khẩu</button></form>';}else{echo '<dl>';foreach(array('Họ tên'=>$account['hoten'],'Tên đăng nhập'=>$account['username'],'Vai trò'=>isset($role_names[$account['role']])?$role_names[$account['role']]:$account['role']) as $label=>$v)echo '<div><dt>'.h($label).'</dt><dd>'.h($v).'</dd></div>';echo '</dl><a href="taikhoan.php?panel=matkhau">Đổi mật khẩu</a>';} ?></section></main></body></html><?php exit; ?>
