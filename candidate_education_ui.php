<?php
// Read only: academic records are supplied by the school, never sample values.
$education_region=one('SELECT kv.ten_khu_vuc,COALESCE(kv.diem_uu_tien,0) AS points FROM ho_so hs LEFT JOIN khu_vuc kv ON kv.id=hs.khu_vuc_id WHERE hs.id=? AND hs.thi_sinh_id=?',array($hid,$profile['id']));
$education_wishes=$dot?rows('SELECT nv.thu_tu,t.ten_truong FROM nguyen_vong nv JOIN truong t ON t.id=nv.truong_id WHERE nv.ho_so_id=? AND nv.dot_id=? ORDER BY nv.thu_tu',array($hid,$did)):array();
$education_fields=array(
    array('nam_tot_nghiep','Năm tốt nghiệp THCS',true),
    array('ten_truong','Trường THCS',true),
    array('hoc_luc_9','Học lực lớp 9',true),
    array('hanh_kiem_9','Hạnh kiểm lớp 9',true),
    array('diem_trung_binh_9','Điểm trung bình lớp 9',true),
    array('ten_khu_vuc','Khu vực tuyển sinh',true),
    array('doi_tuong_uu_tien','Đối tượng ưu tiên',false),
    array('diem_uu_tien','Điểm ưu tiên',false)
);
?>
<div class="education-layout">
<section class="profile-card education-results"><h2><i class="fa-solid fa-book-open"></i> Kết quả học tập lớp 9</h2>
<div class="education-fields">
<?php foreach($education_fields as $field):
    $key=$field[0];$val=isset($profile[$key])&&$profile[$key]!==''?$profile[$key]:'';
    if($key==='doi_tuong_uu_tien')$val=$education_region&&$education_region['ten_khu_vuc']?$education_region['ten_khu_vuc']:'Chưa cập nhật khu vực';
    if($key==='diem_uu_tien')$val=number_format($education_region?(float)$education_region['points']:0,2,',','');
?>
<label><span><?php echo h($field[1]); ?><?php if($field[2]): ?><em> *</em><?php endif; ?></span><input readonly value="<?php echo h($val); ?>" placeholder="Chưa có dữ liệu" aria-label="<?php echo h($field[1]); ?>"></label>
<?php endforeach; ?>
</div><p class="profile-hint">Thông tin học tập do nhà trường cung cấp và cập nhật. Điểm ưu tiên tự áp dụng theo khu vực trong hồ sơ và mức điểm cán bộ thiết lập tại Xét tuyển → Khu vực &amp; điểm ưu tiên.</p></section>
<div class="education-side"><section class="profile-card education-wishes"><h2><i class="fa-solid fa-star"></i> Nguyện vọng đăng ký</h2>
<div class="scroll"><table><thead><tr><th scope="col">Thứ tự</th><th scope="col">Trường THPT</th><th scope="col">Ngành học</th><th scope="col">Tổ hợp môn</th></tr></thead><tbody>
<?php if($education_wishes): foreach($education_wishes as $wish): ?><tr><td><?php echo (int)$wish['thu_tu']; ?></td><td><?php echo h($wish['ten_truong']); ?></td><td>—</td><td>—</td></tr><?php endforeach; else: ?><tr><td colspan="4" class="education-empty"><?php echo $dot?'Chưa đăng ký nguyện vọng trong đợt này.':'Chưa có đợt tuyển sinh phù hợp với hồ sơ.'; ?></td></tr><?php endif; ?>
</tbody></table></div>
<?php if($education_wishes): ?><p class="profile-hint">Ngành học và tổ hợp môn chưa được quản lý trong hồ sơ nguyện vọng hiện tại.</p><?php endif; ?></section>
<aside class="education-note"><h3><i class="fa-solid fa-circle-info"></i> Lưu ý</h3><p><i class="fa-solid fa-check"></i> Thông tin học tập được lấy từ hồ sơ đã đăng ký.</p><p><i class="fa-solid fa-check"></i> Vui lòng kiểm tra kỹ thông tin trước khi đăng ký nguyện vọng.</p></aside></div>
</div>
