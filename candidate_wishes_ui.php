<?php
$wish_initial=array();
for($i=1;$i<=3;$i++){
    $choice=isset($_POST['nv'.$i])?value('nv'.$i):(isset($selected[$i])?$selected[$i]:'');
    if($choice!=='')$wish_initial[]=(int)$choice;
}
?>
<div class="breadcrumb"><i class="fa-solid fa-house"></i> Hồ sơ &amp; Nguyện vọng <span>›</span> Đăng ký nguyện vọng</div>
<section class="page-heading"><h1><i class="fa-solid fa-paper-plane"></i> Đăng ký nguyện vọng</h1></section>
<nav class="profile-tabs" aria-label="Các phần hồ sơ">
<?php foreach(array('personal'=>array('user','Thông tin cá nhân'),'education'=>array('book-open','Thông tin học tập'),'documents'=>array('file-lines','Giấy tờ minh chứng')) as $key=>$tab): ?><a href="<?php echo h(candidate_url('hoso').'&section='.$key); ?>"><i class="fa-solid fa-<?php echo $tab[0]; ?>" aria-hidden="true"></i><?php echo h($tab[1]); ?></a><?php endforeach; ?>
<a class="current" aria-current="page" href="<?php echo h(candidate_url('nguyenvong')); ?>"><i class="fa-solid fa-paper-plane" aria-hidden="true"></i> Đăng ký nguyện vọng</a>
</nav>

<?php ui_messages(); if($wish_reason&&$wish_reason!==$error)echo '<div class="ui-message error" role="status">'.h($wish_reason).'</div>';if(empty($profile)){echo '<section class="profile-card">Chưa có hồ sơ liên kết tài khoản. Vui lòng liên hệ nhà trường.</section>';return;} ?>

<details class="wish-context-details"><summary>Chọn hồ sơ / đợt tuyển sinh</summary><form method="get" class="candidate-filter wish-context-filter"><input type="hidden" name="panel" value="nguyenvong"><?php select_rows('Hồ sơ','ho_so_id',$profiles,$hid,false);select_rows('Đợt tuyển sinh','dot_id',$dots,$did,false); ?><button class="btn btn-light">Xem</button></form></details><form method="post" id="wishForm" class="wish-registration-form wish-compact"><?php csrf_field(); ?><input type="hidden" name="action" value="save_nv"><input type="hidden" name="ho_so_id" value="<?php echo h($hid); ?>"><input type="hidden" name="dot_id" value="<?php echo h($did); ?>">
<div class="wish-workspace"><div class="wish-workspace-left"><section class="profile-card wish-entry-card"><h2><i class="fa-solid fa-circle-info"></i> Đăng ký nguyện vọng</h2><fieldset class="wish-fields" <?php echo $wish_can_edit?'':'disabled'; ?>>
<label class="wish-entry" for="wishSchool"><span>Trường THPT <em>*</em></span><select id="wishSchool"><option value="">Chọn trường THPT</option><?php foreach($school_data as $school): ?><option value="<?php echo (int)$school['id']; ?>"><?php echo h($school['ten']); ?></option><?php endforeach; ?></select></label>
<label class="wish-entry" for="wishPriority"><span>Thứ tự nguyện vọng <em>*</em></span><select id="wishPriority"><option value="">-- Chọn thứ tự --</option><?php for($i=1;$i<=$wish_max;$i++): ?><option value="<?php echo $i; ?>">Nguyện vọng <?php echo $i; ?></option><?php endfor; ?></select></label>
<div class="wish-add-row"><button type="button" id="addWish" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Thêm nguyện vọng</button></div></fieldset></section>
<aside class="wish-rules"><h2><i class="fa-solid fa-circle-info"></i> Quy định &amp; Lưu ý</h2><ul><li>Số lượng nguyện vọng tối đa: <?php echo (int)$wish_max; ?> nguyện vọng.</li><li>Nguyện vọng được sắp xếp theo thứ tự ưu tiên từ 1 đến <?php echo (int)$wish_max; ?>.</li><li>Không được đăng ký trùng một trường ở nhiều nguyện vọng.</li><li>Bạn có thể điều chỉnh nguyện vọng trong thời gian hệ thống mở đăng ký.</li><li>Không giới hạn số hồ sơ đăng ký vào mỗi trường. Chỉ tiêu được giao sau khi có điểm xét tuyển.</li><li>Bấm “Xác nhận đăng ký” để lưu các thay đổi.</li></ul></aside>
<details class="wish-contact-details"><summary>Kiểm tra thông tin liên hệ</summary><fieldset class="wish-fields" <?php echo $wish_can_edit?'':'disabled'; ?>><div class="form-grid">
<?php $inputs=array('dien_thoai_1'=>array('phone','SĐT liên hệ 1 *','tel'),'dien_thoai_2'=>array('phone2','SĐT liên hệ 2','tel'),'dien_thoai_3'=>array('phone3','SĐT liên hệ 3','tel'),'email'=>array('email','Email *','email'),'tinh_thanh'=>array('city','Tỉnh / Thành *','text'),'phuong_xa'=>array('ward','Phường / Xã *','text'),'dia_chi'=>array('address','Số nhà, đường','text'));foreach($inputs as $key=>$input): ?><div class="form-group"><label for="<?php echo $input[0]; ?>"><?php echo h($input[1]); ?></label><input id="<?php echo $input[0]; ?>" name="<?php echo $key; ?>" type="<?php echo $input[2]; ?>" value="<?php echo h(isset($_POST[$key])?value($key):$profile[$key]); ?>" maxlength="<?php echo $input[2]==='tel'?10:($key==='email'?150:($key==='dia_chi'?200:100)); ?>" <?php echo $input[2]==='tel'?'pattern="0[0-9]{9}" inputmode="numeric" title="Số điện thoại gồm 10 chữ số, bắt đầu bằng 0"':''; ?> <?php echo in_array($key,array('dien_thoai_1','email','tinh_thanh','phuong_xa'))?'required':''; ?>></div><?php endforeach; ?>
</div></fieldset></details></div>
<div class="wish-workspace-right"><section class="profile-card"><div class="wish-registration-status"><h2><i class="fa-regular fa-file-lines"></i> Trạng thái đăng ký <span id="registrationBadge" class="registration-badge"></span></h2><p id="registrationDescription" role="status"></p><?php if($dot): ?><small><?php echo h($dot['ten_dot']).' · '.h(date('d/m/Y',strtotime($dot['ngay_mo'])).' – '.date('d/m/Y',strtotime($dot['ngay_dong']))); ?></small><?php endif; ?></div></section><section class="profile-card wish-choices"><h2><i class="fa-regular fa-calendar-check"></i> Danh sách nguyện vọng đã đăng ký <span id="countText"></span></h2><div class="scroll"><table class="wish-choices-table"><thead><tr><th scope="col">Thứ tự</th><th scope="col">Loại NV</th><th scope="col">Trường THPT</th><th scope="col">Thao tác</th></tr></thead><tbody id="selectedList" aria-live="polite"></tbody></table></div><p id="wishSaveStatus" class="wish-save-status" role="status"></p><div id="wishInputs"></div></section>
<div class="wish-bottom-actions"><button type="button" id="clearWishes" class="btn btn-light" <?php echo $wish_can_edit?'':'disabled'; ?>><i class="fa-regular fa-trash-can"></i> Xóa tất cả</button><button type="button" id="printWishes" class="btn btn-light"><i class="fa-solid fa-print"></i> In phiếu đăng ký</button><button type="submit" id="saveWishes" class="btn btn-primary" <?php echo $wish_can_edit?'':'disabled'; ?>><i class="fa-solid fa-check"></i> Xác nhận đăng ký</button></div><p class="wish-clear-hint">“Xóa tất cả” chỉ xóa danh sách đang chỉnh sửa, chưa hủy nguyện vọng đã lưu.</p></div></div></form>
<div id="message" class="message" role="alert"></div><noscript><p class="ui-message error">Vui lòng bật JavaScript để chọn và sắp xếp nguyện vọng.</p></noscript>
<script>
var schools=<?php echo str_replace('</','<\/',json_encode($school_data)); ?>;
var nguyenVong=<?php echo json_encode($wish_initial); ?>;
var wishMax=<?php echo (int)$wish_max; ?>;
var wishCanEdit=<?php echo $wish_can_edit?'true':'false'; ?>;
var wishHasSaved=<?php echo !empty($selected)?'true':'false'; ?>;
var wishPostFailed=<?php echo $error?'true':'false'; ?>;
</script><script src="../JS/wish-registration.js?v=20261205-no-quota-column"></script>
