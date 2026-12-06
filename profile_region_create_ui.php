<?php
if(!isset($page)||$page!=='trangchucanbo'||!allowed($staff))return;
$region_create_error=$_SERVER['REQUEST_METHOD']==='POST'&&value('action')==='save_region'&&value('region_origin')==='profiles'&&$error!=='';
?>
<dialog id="profileRegionDialog" class="pac-region-dialog" <?php echo $region_create_error?'data-open="1"':''; ?> aria-labelledby="profileRegionTitle">
<form method="post" action="<?php echo h(pr_url(array('profile_tab'=>'areas','area'=>null,'school'=>null,'profile_id'=>null,'registration'=>null))); ?>">
<div class="pac-region-heading"><h2 id="profileRegionTitle">Thêm khu vực</h2><button type="button" data-region-close aria-label="Đóng">×</button></div>
<?php csrf_field(); ?><input type="hidden" name="action" value="save_region"><input type="hidden" name="region_origin" value="profiles"><input type="hidden" name="khu_vuc_id" value=""><input type="hidden" name="diem_khu_vuc" value="0">
<?php if($region_create_error): ?><p class="pac-region-error" role="alert"><?php echo h($error); ?></p><?php endif; ?>
<label for="profileRegionName">Tên khu vực <span aria-hidden="true">*</span></label>
<input id="profileRegionName" name="ten_khu_vuc" required maxlength="100" value="<?php echo $region_create_error?h(value('ten_khu_vuc')):''; ?>" placeholder="Ví dụ: Phường An Khánh" autocomplete="off">
<p>Khu vực mới được cấp mã KV tự động và có thể dùng ngay trong danh sách nhập hồ sơ thí sinh.</p>
<div class="pac-region-actions"><button type="button" class="pac-button" data-region-close>Hủy</button><button type="submit" class="pac-button pac-primary">Lưu khu vực</button></div>
</form></dialog><script src="../JS/profile-region.js?v=20261205"></script>
