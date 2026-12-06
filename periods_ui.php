<?php
// This view is rendered only inside the authenticated staff dashboard.
if (!isset($page) || $page!=='trangchucanbo' || !allowed($staff)) exit;
$period_search=isset($_GET['period_search'])?trim($_GET['period_search']):'';
$period_status=isset($_GET['period_status'])?$_GET['period_status']:'';
$period_school=isset($_GET['period_school'])&&ctype_digit((string)$_GET['period_school'])?(int)$_GET['period_school']:0;
$period_year=isset($_GET['period_year'])?trim($_GET['period_year']):'';
$period_exam=isset($_GET['period_exam'])&&ctype_digit((string)$_GET['period_exam'])?(int)$_GET['period_exam']:0;
$period_exams=rows('SELECT id,ten_ky_thi,nam_hoc FROM ky_thi ORDER BY id DESC');
$period_schools=rows('SELECT id,ten_truong FROM truong WHERE cap_hoc=\'THPT\' ORDER BY ten_truong');
$period_params=array();
$period_sql='SELECT dt.*,kt.ma_ky_thi,kt.nam_hoc,kt.ten_ky_thi,
(SELECT COALESCE(SUM(ct.so_luong),0) FROM chi_tieu ct WHERE ct.dot_id=dt.id'.($period_school?' AND ct.truong_id='.(int)$period_school:'').') AS chi_tieu,
(SELECT COUNT(DISTINCT nv.ho_so_id) FROM nguyen_vong nv WHERE nv.dot_id=dt.id'.($period_school?' AND nv.truong_id='.(int)$period_school:'').') AS da_dang_ky,
(SELECT COUNT(DISTINCT hs.id) FROM nguyen_vong nv JOIN ho_so hs ON hs.id=nv.ho_so_id WHERE nv.dot_id=dt.id AND hs.so_bao_danh IS NOT NULL AND hs.so_bao_danh<>\'\''.($period_school?' AND nv.truong_id='.(int)$period_school:'').') AS da_cap_sbd
FROM dot_tuyen_sinh dt JOIN ky_thi kt ON kt.id=dt.ky_thi_id WHERE 1=1';
if($period_search!==''){$period_sql.=' AND (dt.ten_dot LIKE ? OR kt.ma_ky_thi LIKE ? OR kt.ten_ky_thi LIKE ? OR CAST(dt.id AS CHAR)=?)';$period_params=array('%'.$period_search.'%','%'.$period_search.'%','%'.$period_search.'%',$period_search);}
if($period_year!==''){$period_sql.=' AND kt.nam_hoc=?';$period_params[]=$period_year;}
if($period_exam){$period_sql.=' AND dt.ky_thi_id=?';$period_params[]=$period_exam;}
if($period_school){$period_sql.=' AND EXISTS (SELECT 1 FROM chi_tieu ct WHERE ct.dot_id=dt.id AND ct.truong_id=?)';$period_params[]=$period_school;}
$period_sql.=' ORDER BY dt.ngay_mo DESC,dt.id DESC';
$period_rows=rows($period_sql,$period_params);
$period_filtered=array();
foreach($period_rows as $period_row){
    $period_display=$period_row['trang_thai'];
    if($period_display==='mo'){
        if(date('Y-m-d')<$period_row['ngay_mo'])$period_display='sap_mo';
        elseif(date('Y-m-d')>$period_row['ngay_dong'])$period_display='het_han';
    }
    $period_row['display_status']=$period_display;
    if($period_status===''||$period_status===$period_display)$period_filtered[]=$period_row;
}
$period_labels=array('mo'=>'Đang mở đăng ký','sap_mo'=>'Sắp diễn ra','het_han'=>'Đã hết hạn','khoa'=>'Đã khóa đợt','da_xet'=>'Đã xét tuyển','cong_bo'=>'Đã công bố');
?>
<section class="periods-page" aria-labelledby="periodsTitle">
<div class="periods-heading"><div><span class="periods-eyebrow">QUẢN LÝ TUYỂN SINH LỚP 10</span><h1 id="periodsTitle">Quản lý đợt tuyển sinh</h1><p>Danh sách các đợt tuyển sinh của nhà trường.</p></div><div class="periods-heading-actions"><a href="trangchucanbo.php?panel=taodot" class="period-primary"><i class="fa-solid fa-plus"></i> Tạo đợt tuyển sinh</a><a class="period-secondary" href="xt.php?tab=2"><i class="fa-solid fa-sliders"></i> Cấu hình chỉ tiêu</a></div></div>
<form method="get" class="period-filters"><input type="hidden" name="panel" value="dot">
<label>Tìm kiếm<div class="period-search-field"><i class="fa-solid fa-magnifying-glass"></i><input name="period_search" type="search" value="<?php echo h($period_search); ?>" placeholder="Tìm tên hoặc mã đợt..."></div></label>
<label>Trạng thái<select name="period_status"><option value="">Tất cả trạng thái</option><?php foreach($period_labels as $key=>$label): ?><option value="<?php echo h($key); ?>" <?php echo $period_status===$key?'selected':''; ?>><?php echo h($label); ?></option><?php endforeach; ?></select></label>
<label>Năm học<select name="period_year"><option value="">Tất cả năm học</option><?php $period_years=array();foreach($period_exams as $exam)$period_years[$exam['nam_hoc']]=$exam['nam_hoc'];foreach($period_years as $year): ?><option value="<?php echo h($year); ?>" <?php echo $period_year===$year?'selected':''; ?>><?php echo h($year); ?></option><?php endforeach; ?></select></label>
<label>Trường<select name="period_school"><option value="">Tất cả trường THPT</option><?php foreach($period_schools as $school): ?><option value="<?php echo (int)$school['id']; ?>" <?php echo $period_school===(int)$school['id']?'selected':''; ?>><?php echo h($school['ten_truong']); ?></option><?php endforeach; ?></select></label>
<button type="submit" class="period-primary">Áp dụng</button><a class="period-reset" href="trangchucanbo.php?panel=dot" aria-label="Xóa bộ lọc" title="Xóa bộ lọc"><i class="fa-solid fa-rotate-left"></i></a>
</form>
<div class="period-table-card"><div class="period-table-scroll"><table class="period-table"><thead><tr><th>Mã đợt</th><th>Tên đợt tuyển sinh</th><th>Năm học</th><th>Thời gian đăng ký</th><th>Chỉ tiêu</th><th>Đã đăng ký</th><th>SBD đã cấp</th><th>Trạng thái</th><th>Hành động</th></tr></thead><tbody>
<?php foreach($period_filtered as $period): ?>
<tr><td><span class="period-code">DTS-<?php echo str_pad($period['id'],3,'0',STR_PAD_LEFT); ?></span></td><td><strong><?php echo h($period['ten_dot']); ?></strong><small><?php echo h($period['ma_ky_thi']); ?></small></td><td><?php echo h($period['nam_hoc']); ?></td><td><span class="period-date-range"><?php echo h(date('d/m/Y',strtotime($period['ngay_mo']))); ?> –<br><?php echo h(date('d/m/Y',strtotime($period['ngay_dong']))); ?></span></td><td class="period-number"><?php echo number_format($period['chi_tieu']); ?></td><td class="period-number"><?php echo number_format($period['da_dang_ky']); ?></td><td class="period-number"><?php echo number_format($period['da_cap_sbd']); ?></td><td><span class="period-status status-<?php echo h($period['display_status']); ?>"><?php echo h(isset($period_labels[$period['display_status']])?$period_labels[$period['display_status']]:$period['display_status']); ?></span></td><td><div class="period-row-actions"><button type="button" class="edit-period" data-period="<?php echo h(json_encode($period)); ?>" title="Chỉnh sửa đợt" aria-label="Chỉnh sửa <?php echo h($period['ten_dot']); ?>"><i class="fa-regular fa-pen-to-square"></i></button><a href="xt.php?dot_id=<?php echo (int)$period['id']; ?>&amp;tab=2" title="Cấu hình chỉ tiêu" aria-label="Chỉ tiêu <?php echo h($period['ten_dot']); ?>"><i class="fa-solid fa-sliders"></i></a><a href="xt.php?dot_id=<?php echo (int)$period['id']; ?>" title="Xem dữ liệu đợt" aria-label="Xem <?php echo h($period['ten_dot']); ?>"><i class="fa-regular fa-eye"></i></a></div></td></tr>
<?php endforeach; ?>
<?php if(!$period_filtered): ?><tr><td colspan="9" class="period-empty"><i class="fa-regular fa-folder-open"></i><p>Không có đợt tuyển sinh phù hợp.</p><a href="trangchucanbo.php?panel=dot">Xóa bộ lọc</a></td></tr><?php endif; ?>
</tbody></table></div><div class="period-table-footer"><span>Hiển thị <strong><?php echo count($period_filtered); ?></strong> đợt tuyển sinh</span><span>Số đăng ký và SBD tính theo hồ sơ có nguyện vọng trong đợt.</span></div></div>
</section>
<dialog id="periodDialog" class="period-dialog" <?php echo $error&&isset($_POST['action'])&&$_POST['action']==='create_period'?'open':''; ?>><div class="period-dialog-heading"><div><h2 id="periodDialogTitle">Thêm đợt tuyển sinh mới</h2><p>Chọn kỳ thi và thời gian tiếp nhận hồ sơ.</p></div><button type="button" id="closePeriod" aria-label="Đóng">×</button></div>
<form method="post" action="trangchucanbo.php?panel=dot"><?php csrf_field(); ?><input type="hidden" name="action" value="create_period"><input type="hidden" name="dot_id" value=""><div class="period-form-grid"><label class="period-full">Tên đợt tuyển sinh<input name="ten_dot" maxlength="200" required value="<?php echo isset($_POST['ten_dot'])?h($_POST['ten_dot']):''; ?>" placeholder="Ví dụ: Đợt 1 - Tuyển sinh năm 2026"></label><label class="period-full">Kỳ thi<select name="ky_thi_id" required><option value="">Chọn kỳ thi</option><?php foreach($period_exams as $exam): ?><option value="<?php echo (int)$exam['id']; ?>" <?php echo isset($_POST['ky_thi_id'])&&(int)$_POST['ky_thi_id']===(int)$exam['id']?'selected':''; ?>><?php echo h($exam['ten_ky_thi'].' · '.$exam['nam_hoc']); ?></option><?php endforeach; ?></select></label><label>Ngày bắt đầu<input type="date" name="ngay_mo" required value="<?php echo isset($_POST['ngay_mo'])?h($_POST['ngay_mo']):''; ?>"></label><label>Ngày kết thúc<input type="date" name="ngay_dong" required value="<?php echo isset($_POST['ngay_dong'])?h($_POST['ngay_dong']):''; ?>"></label><label>Trạng thái<select name="trang_thai"><option value="khoa">Khóa để chuẩn bị</option><option value="mo" <?php echo isset($_POST['trang_thai'])&&$_POST['trang_thai']==='mo'?'selected':''; ?>>Mở nhận hồ sơ</option></select></label><label>Chênh lệch điểm (Delta)<input type="number" name="delta" min="0" max="10" step="0.1" required value="<?php echo isset($_POST['delta'])?h($_POST['delta']):'1'; ?>"></label></div><div class="period-dialog-actions"><button type="button" class="period-secondary" id="cancelPeriod">Hủy</button><button type="submit" class="period-primary" id="savePeriod">Lưu</button></div></form></dialog>
<script>
(function(){
var dialog=document.getElementById('periodDialog'),form=dialog.querySelector('form'),title=document.getElementById('periodDialogTitle');
function open(){if(dialog.open)dialog.close();dialog.showModal();}
document.querySelectorAll('.edit-period').forEach(function(button){button.addEventListener('click',function(){var period=JSON.parse(button.dataset.period);form.elements.action.value='config';form.elements.dot_id.value=period.id;['ten_dot','ky_thi_id','ngay_mo','ngay_dong','delta'].forEach(function(key){form.elements[key].value=period[key];});form.elements.ky_thi_id.disabled=true;form.elements.trang_thai.value=period.trang_thai==='mo'?'mo':'khoa';title.textContent='Chỉnh sửa đợt tuyển sinh';open();});});
form.addEventListener('submit',function(e){if(form.elements.action.value==='config'&&!confirm('Lưu cấu hình sẽ xóa kết quả xét tuyển cũ của đợt để xét lại. Tiếp tục?'))e.preventDefault();});
function close(){dialog.close();}document.getElementById('closePeriod').addEventListener('click',close);document.getElementById('cancelPeriod').addEventListener('click',close);
dialog.addEventListener('click',function(e){if(e.target===dialog){var r=dialog.getBoundingClientRect();if(e.clientX<r.left||e.clientX>r.right||e.clientY<r.top||e.clientY>r.bottom)close();}});
})();
</script>
