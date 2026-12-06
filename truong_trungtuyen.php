<?php
if(!isset($dt)||!$dt||!allowed(array('canbo','admin'))||!isset($_GET['admitted_school']))return;
$school_id=is_scalar($_GET['admitted_school'])&&ctype_digit((string)$_GET['admitted_school'])?(int)$_GET['admitted_school']:0;
$school=one('SELECT t.id,t.ten_truong,ct.so_luong FROM chi_tieu ct JOIN truong t ON t.id=ct.truong_id WHERE ct.dot_id=? AND t.id=?',array($did,$school_id));
$return_params=$_GET;unset($return_params['admitted_school']);$return_params['dot_id']=$did;$return_params['tab']=3;
$return_url='xt.php?'.http_build_query($return_params).'#schoolLink'.$school_id;
$admitted=$school?rows('SELECT hs.so_bao_danh,ts.ho_ten,k.thu_tu_trung_tuyen,k.diem_xet_tuyen FROM ket_qua_xet_tuyen k JOIN ho_so hs ON hs.id=k.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE k.dot_id=? AND k.truong_trung_tuyen_id=? AND k.trang_thai=\'trung_tuyen\' AND hs.ky_thi_id=? ORDER BY k.diem_xet_tuyen DESC,hs.so_bao_danh ASC,hs.id ASC',array($did,$school_id,$dt['ky_thi_id'])):array();
?>
<div class="ui-modal open" id="schoolAdmittedModal" role="dialog" aria-modal="true" aria-labelledby="schoolAdmittedTitle" data-return-url="<?php echo h($return_url); ?>">
<div class="ui-modal-box school-admitted-box"><h2 id="schoolAdmittedTitle" style="color:#0b438c;font-size:20px">Danh sách thí sinh trúng tuyển</h2>
<?php if($school): ?>
<h3 style="margin:12px 0"><?php echo h($school['ten_truong']); ?></h3>
<p class="ui-status"><?php echo h($dt['ten_dot']); ?> · <?php echo count($admitted).' / '.(int)$school['so_luong']; ?> thí sinh đạt/chỉ tiêu · Điểm cao xuống thấp</p>
<div class="data-content" id="schoolAdmittedResults"><?php
$admitted_rows=array();foreach($admitted as $i=>$student)$admitted_rows[]=array('STT'=>$i+1,'SBD'=>$student['so_bao_danh'],'Tên thí sinh'=>$student['ho_ten'],'Nguyện vọng trúng tuyển'=>$student['thu_tu_trung_tuyen']===null?'—':'NV'.$student['thu_tu_trung_tuyen'],'Điểm xét tuyển'=>$student['diem_xet_tuyen']===null?'—':number_format($student['diem_xet_tuyen'],2,'.',''));
if($admitted_rows)table_data($admitted_rows);else echo '<p class="ui-placeholder">Trường chưa có thí sinh trúng tuyển trong đợt này.</p>';
?></div>
<?php else: ?><p class="ui-message error">Không tìm thấy trường trong đợt tuyển sinh đang chọn.</p><?php endif; ?>
<a class="ui-submit" id="closeSchoolAdmitted" href="<?php echo h($return_url); ?>" style="display:inline-block;text-decoration:none;margin-top:18px">Đóng danh sách</a></div></div>
<script>(function(){var modal=document.getElementById('schoolAdmittedModal');document.body.style.overflow='hidden';document.getElementById('closeSchoolAdmitted').focus();function close(){location.href=modal.dataset.returnUrl;}modal.addEventListener('click',function(e){if(e.target===modal)close();});document.addEventListener('keydown',function(e){if(e.key==='Escape')close();});})();</script>
