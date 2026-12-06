<h1>Tạo đợt tuyển sinh</h1><p>Đợt mới được tạo ở trạng thái khóa. Dùng màn hình cấu hình hiện tại để bổ sung chỉ tiêu, lịch thi và điều kiện trước khi mở.</p>
<?php if($error!==''): ?><p class="error" role="alert"><?php echo mvc_h($error); ?></p><?php endif; ?>
<form method="post" action="<?php echo mvc_h(mvc_url('periods.store')); ?>" class="create-form"><input type="hidden" name="csrf" value="<?php echo mvc_h(mvc_csrf_token()); ?>">
<label>Tên đợt<input name="ten_dot" maxlength="200" required value="<?php echo mvc_h($old['ten_dot']); ?>"></label>
<label>Kỳ thi<select name="ky_thi_id" required><option value="">Chọn kỳ thi</option><?php foreach($exams as $exam): ?><option value="<?php echo (int)$exam['id']; ?>" <?php echo (string)$old['ky_thi_id']===(string)$exam['id']?'selected':''; ?>><?php echo mvc_h($exam['ten_ky_thi']); ?></option><?php endforeach; ?></select></label>
<label>Ngày mở<input type="date" name="ngay_mo" required value="<?php echo mvc_h($old['ngay_mo']); ?>"></label>
<label>Ngày đóng<input type="date" name="ngay_dong" required value="<?php echo mvc_h($old['ngay_dong']); ?>"></label>
<label>Delta<input type="number" name="delta" min="0" max="10" step="0.01" required value="<?php echo mvc_h($old['delta']); ?>"></label>
<div><button>Lưu đợt</button> <a href="<?php echo mvc_h(mvc_url('periods.index')); ?>">Quay lại</a></div></form>
