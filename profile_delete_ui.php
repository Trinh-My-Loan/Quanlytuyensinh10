<?php
if(!isset($page)||$page!=='trangchucanbo'||!allowed($staff))return;
require_once dirname(__FILE__).'/profile_deletion.php';
$delete_error=$_SERVER['REQUEST_METHOD']==='POST'&&value('action')==='profile_delete'&&$error!=='';
$delete_open=pr_get('profile_delete')==='open'||$delete_error;
$delete_term=isset($_POST['delete_q'])?value('delete_q'):pr_get('delete_q');
$delete_rows=array();$delete_problem='';if($delete_open){try{$delete_rows=pr_delete_search($pr_context,$delete_term);}catch(Exception $e){$delete_problem=$e->getMessage();}}
$delete_query=array();parse_str(parse_url(pr_url(array('profile_id'=>null)),PHP_URL_QUERY),$delete_query);
?>
<link rel="stylesheet" href="../CSS/profile-delete.css?v=20261205">
<div class="profile-delete-entry"><a class="profile-delete-button" href="<?php echo h(pr_url(array('profile_delete'=>'open','profile_id'=>null))); ?>"><i class="fa-regular fa-trash-can" aria-hidden="true"></i> Xóa hồ sơ</a></div>
<dialog id="profileDeleteDialog" class="profile-delete-dialog" <?php echo $delete_open?'data-open="1"':''; ?> aria-labelledby="profileDeleteTitle">
<div class="profile-delete-heading"><h2 id="profileDeleteTitle">Tìm và xóa hồ sơ</h2><button type="button" data-profile-delete-close aria-label="Đóng">×</button></div>
<p>Tìm trong đợt tuyển sinh và khu vực đang xem. Hồ sơ có bài thi, kết quả xét tuyển hoặc dùng ở đợt khác sẽ không được xóa.</p>
<?php if($delete_error)echo '<p class="profile-delete-error" role="alert">'.h($error).'</p>';if($delete_problem)echo '<p class="profile-delete-error" role="alert">'.h($delete_problem).'</p>'; ?>
<form method="get" class="profile-delete-search"><?php foreach($delete_query as $key=>$val)echo '<input type="hidden" name="'.h($key).'" value="'.h($val).'">'; ?><input type="hidden" name="profile_delete" value="open"><label for="profileDeleteSearch">Mã hồ sơ, họ tên, CCCD hoặc SBD</label><div><input id="profileDeleteSearch" name="delete_q" value="<?php echo h($delete_term); ?>" maxlength="100" required placeholder="Ví dụ: HS9278 hoặc Nguyễn Minh Anh"><button type="submit">Tìm kiếm hồ sơ</button></div></form>
<?php if($delete_term===''): ?><p class="profile-delete-empty">Nhập từ khóa và bấm Tìm kiếm hồ sơ để chọn dữ liệu cần xóa.</p><?php elseif(!$delete_rows): ?><p class="profile-delete-empty">Không tìm thấy hồ sơ phù hợp trong khu vực và bộ lọc hiện tại.</p><?php else: ?>
<form method="post" action="<?php echo h(pr_url(array('profile_delete'=>'open','profile_id'=>null))); ?>"><?php csrf_field(); ?><input type="hidden" name="action" value="profile_delete"><input type="hidden" name="dot_id" value="<?php echo (int)$pr_id; ?>"><input type="hidden" name="delete_q" value="<?php echo h($delete_term); ?>">
<p>Hiển thị tối đa 30 hồ sơ. Thu hẹp từ khóa nếu chưa thấy hồ sơ cần xóa.</p><div class="profile-delete-scroll"><table><thead><tr><th><input type="checkbox" id="profileDeleteAll" aria-label="Chọn tất cả hồ sơ được phép xóa"></th><th>Hồ sơ / Họ tên</th><th>CCCD / SBD</th><th>Khu vực</th><th>Trạng thái</th></tr></thead><tbody>
<?php foreach($delete_rows as $row): ?><tr><td><input type="checkbox" name="delete_ids[]" value="<?php echo (int)$row['id']; ?>" <?php echo $row['delete_reason']!==''?'disabled':''; ?> aria-label="Chọn hồ sơ <?php echo (int)$row['id']; ?>"></td><td><strong><?php echo h('HS'.$row['id']); ?></strong><br><?php echo h($row['ho_ten']); ?></td><td><?php echo h($row['so_dinh_danh']); ?><br><?php echo h($row['so_bao_danh']?$row['so_bao_danh']:'Chưa có SBD'); ?></td><td><?php echo h($row['ten_khu_vuc']?$row['ten_khu_vuc']:'Chưa cập nhật'); ?></td><td><?php echo h(pr_status($row['trang_thai'])); ?><?php if($row['delete_reason']!=='')echo '<small>'.h($row['delete_reason']).'</small>'; ?></td></tr><?php endforeach; ?>
</tbody></table></div><p id="profileDeleteCount" aria-live="polite">Chưa chọn hồ sơ</p><label class="profile-delete-confirm"><input type="checkbox" name="delete_confirmed" value="1" required> Tôi xác nhận xóa các hồ sơ đã chọn cùng nguyện vọng, phân phòng và lịch sử SBD liên quan.</label>
<div class="profile-delete-actions"><button type="button" data-profile-delete-close>Hủy</button><button type="submit" id="profileDeleteSubmit" class="profile-delete-danger" disabled>Xóa hồ sơ đã chọn</button></div></form><?php endif; ?>
</dialog><script src="../JS/profile-delete.js?v=20261205"></script>
