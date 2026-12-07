<?php
$wish_reason=candidate_window_reason(!empty($dot)?$dot:false,'profile');
if(!empty($profile)&&in_array($profile['trang_thai_ho_so'],array('da_khoa','tu_choi')))$wish_reason='Hồ sơ đã khóa hoặc bị từ chối. Vui lòng liên hệ cán bộ tuyển sinh.';

function candidate_contact_input($key,$label,$required=false){
 global $profile;
 $phone=strpos($key,'dien_thoai')===0;
 echo '<label><span>'.h($label).($required?' <em>*</em>':'').'</span><input name="'.h($key).'" type="'.($phone?'tel':($key==='email'?'email':'text')).'" value="'.h(isset($_POST[$key])?value($key):$profile[$key]).'" maxlength="'.($phone?10:($key==='email'?150:($key==='dia_chi'?200:100))).'" '.($required?'required ':'').($phone?'pattern="0[0-9]{9}" inputmode="numeric" title="Số điện thoại gồm 10 chữ số, bắt đầu bằng 0"':'').'></label>';
}
$section=isset($_GET['section'])&&in_array($_GET['section'],array('education','documents'))?$_GET['section']:'personal';
$section_titles=array('personal'=>'Thông tin cá nhân','education'=>'Thông tin học tập','documents'=>'Giấy tờ minh chứng');
?>
<div class="breadcrumb"><i class="fa-solid fa-house"></i> Hồ sơ &amp; Nguyện vọng <span>›</span> <?php echo h($section_titles[$section]); ?></div>
<section class="page-heading"><h1><i class="fa-solid fa-user"></i> <?php echo h($section_titles[$section]); ?></h1></section>
<?php ui_messages(); if(empty($profile)){echo '<section class="info-card">Chưa có hồ sơ liên kết tài khoản. Vui lòng liên hệ cán bộ.</section>';return;} ?>
<nav class="profile-tabs" aria-label="Các phần hồ sơ">
<?php foreach(array('personal'=>'user','education'=>'book-open','documents'=>'file-lines') as $key=>$icon): ?><a class="<?php echo $section===$key?'current':''; ?>" href="<?php echo h(candidate_url('hoso').'&section='.$key); ?>" <?php echo $section===$key?'aria-current="page"':''; ?>><i class="fa-solid fa-<?php echo $icon; ?>"></i><?php echo h($section_titles[$key]); ?></a><?php endforeach; ?>
<a href="<?php echo h(candidate_url('nguyenvong')); ?>"><i class="fa-solid fa-paper-plane"></i> Đăng ký nguyện vọng</a></nav>
<details class="profile-selection"><summary>Hồ sơ: <?php echo h($profile['ho_ten']); ?> · SBD <?php echo h($profile['so_bao_danh']); ?> · <?php echo h($dot?$dot['ten_dot']:'Chưa có đợt tuyển sinh'); ?></summary><form method="get" class="candidate-filter"><input type="hidden" name="panel" value="hoso"><input type="hidden" name="section" value="<?php echo h($section); ?>"><?php select_rows('Hồ sơ','ho_so_id',$profiles,$hid,false);select_rows('Đợt tuyển sinh','dot_id',$dots,$did,false); ?><button class="btn btn-light">Xem</button></form></details>
<?php if($section==='education'): ?>
<?php require dirname(__FILE__).'/candidate_education_ui.php'; ?>
<?php elseif($section==='documents'): ?>
<?php require dirname(__FILE__).'/candidate_documents_ui.php'; ?>
<?php else: if($wish_reason)echo '<p class="ui-message error">'.h($wish_reason).'</p>'; start_form('candidate_profile'); ?>
<input type="hidden" name="ho_so_id" value="<?php echo h($hid); ?>"><input type="hidden" name="dot_id" value="<?php echo h($did); ?>">
<div class="identity-layout"><section class="profile-card identity-card"><h2><i class="fa-solid fa-book-open-reader"></i> Thông tin định danh</h2>
<?php
require_once dirname(__FILE__).'/candidate_photos.php';
$stored_photo=candidate_photos_ready()?one('SELECT cap_nhat_luc FROM thi_sinh_anh WHERE thi_sinh_id=?',array($profile['id'])):false;
$female_avatar=in_array(isset($profile['gioi_tinh'])?trim($profile['gioi_tinh']):'',array('nu','Nữ','nữ','Nu','NU'))&&is_file(dirname(__FILE__).'/assets/images/avatar-nu.png');
?>
<div class="identity-content"><div class="identity-photo"><div class="profile-avatar"><?php if($stored_photo): ?><img class="candidate-avatar-image" src="anhthisinh.php?v=<?php echo h(strtotime($stored_photo['cap_nhat_luc'])); ?>" alt="Ảnh thí sinh"><?php elseif($female_avatar): ?><img class="candidate-avatar-image" src="../assets/images/avatar-nu.png" alt="Ảnh đại diện mặc định cho thí sinh nữ"><span class="candidate-avatar-caption">Ảnh đại diện mặc định</span><?php else: ?><i class="fa-solid fa-user"></i><span>Chưa có ảnh</span><?php endif; ?></div><p class="candidate-photo-readonly">Ảnh đại diện</p></div><div class="identity-fields">
<?php foreach(array('ma_ho_so'=>'Mã hồ sơ','ho_ten'=>'Họ và tên','ngay_sinh'=>'Ngày sinh','gioi_tinh'=>'Giới tính','so_dinh_danh'=>'Số CCCD','so_bao_danh'=>'Số báo danh') as $key=>$label): $val=$key==='ma_ho_so'?'HS'.str_pad($hid,6,'0',STR_PAD_LEFT):(isset($profile[$key])?$profile[$key]:'');if($key==='ngay_sinh'&&$val)$val=date('d/m/Y',strtotime($val)); if($key==='gioi_tinh'){$genders=array('nu'=>'Nữ','nam'=>'Nam','khac'=>'Khác');if(isset($genders[$val]))$val=$genders[$val];if(trim($val)==='')$val='Chưa cập nhật';} ?>
<?php if($key==='so_bao_danh'&&trim((string)$val)==='')$val='Chờ cấp'; ?>
<label><span><?php echo h($label); ?></span><input readonly value="<?php echo h($val); ?>"></label>
<?php endforeach; ?></div></div><p class="profile-hint">Thông tin định danh do nhà trường quản lý. Liên hệ nhà trường nếu cần điều chỉnh.</p><span class="profile-status"><i class="fa-solid fa-circle-check"></i> <?php echo h(ui_status($profile['trang_thai_ho_so'])); ?></span></section>
<div class="identity-right"><section class="profile-card"><h2><i class="fa-solid fa-phone"></i> Thông tin liên hệ</h2><fieldset class="contact-fields" <?php echo $wish_reason?'disabled':''; ?>><?php candidate_contact_input('dien_thoai_1','Số điện thoại',true);candidate_contact_input('email','Email',true); ?><details class="extra-phones"><summary>Số điện thoại liên hệ bổ sung</summary><?php candidate_contact_input('dien_thoai_2','Số điện thoại 2');candidate_contact_input('dien_thoai_3','Số điện thoại 3'); ?></details></fieldset></section>
<section class="profile-card"><h2><i class="fa-solid fa-location-dot"></i> Địa chỉ thường trú</h2><fieldset class="contact-fields" <?php echo $wish_reason?'disabled':''; ?>><?php candidate_contact_input('tinh_thanh','Tỉnh/Thành phố',true);candidate_contact_input('phuong_xa','Phường/Xã',true);candidate_contact_input('dia_chi','Địa chỉ chi tiết'); ?></fieldset></section></div></div>
<div class="profile-bottom"><p><i class="fa-solid fa-circle-info"></i> Lưu ý: Vui lòng kiểm tra kỹ thông tin trước khi chuyển sang các bước tiếp theo.</p><button class="btn btn-primary" <?php echo $wish_reason?'disabled':''; ?>><i class="fa-solid fa-floppy-disk"></i> Lưu thông tin</button></div></form>

<?php endif; ?>
