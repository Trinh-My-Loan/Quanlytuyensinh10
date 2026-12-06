<?php
require_once dirname(__FILE__).'/candidate_admissions.php';
$admission_search=isset($_GET['school_search'])&&is_string($_GET['school_search'])?trim($_GET['school_search']):'';
$admission=$dot?candidate_admission_data($dot,$admission_search):false;
$settings=$admission?$admission['settings']:array();
$school_year=$admission&&$admission['exam']?$admission['exam']['nam_hoc']:'';
$school_view=isset($_GET['info_view'])&&$_GET['info_view']==='school';
$reference_school_id=isset($_GET['school_id'])&&is_string($_GET['school_id'])&&ctype_digit($_GET['school_id'])?(int)$_GET['school_id']:0;
if($school_view&&$admission){
    if(!$reference_school_id&&$admission['schools'])$reference_school_id=(int)$admission['schools'][0]['id'];
    $school_reference=$reference_school_id?candidate_school_reference($reference_school_id,$dot,$admission):false;
    if($school_reference&&$admission_search==='')$admission_search=$school_reference['school']['ten_truong'];
}
?>
<div class="admission-portal">
<header class="admission-hero"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><div><h1>Xem thông tin xét tuyển</h1><p>Tra cứu thông tin tuyển sinh lớp 10<?php echo $school_year!==''?' năm học '.h($school_year):''; ?></p></div></header>
<?php ui_messages();if(empty($profile)){echo '<section class="profile-card">Chưa có hồ sơ liên kết tài khoản.</section></div>';return;} ?>
<form method="get" class="admission-search" role="search"><?php if($school_view): ?><input type="hidden" name="info_view" value="school"><?php endif; ?><input type="hidden" name="panel" value="thongtin"><input type="hidden" name="ho_so_id" value="<?php echo h($hid); ?>"><input type="hidden" name="dot_id" value="<?php echo h($did); ?>"><label for="admissionSchoolSearch"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i><input id="admissionSchoolSearch" name="school_search" value="<?php echo h($admission_search); ?>" placeholder="Nhập tên trường THPT cần tìm..." maxlength="150" type="search" aria-label="Tên trường THPT"></label><button class="btn btn-primary"><i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i> Tìm kiếm</button></form>
<details class="profile-selection admission-context"><summary>Chọn hồ sơ / đợt tuyển sinh<?php if($dot)echo ' · '.h($dot['ten_dot']); ?></summary><form method="get" class="candidate-filter"><input type="hidden" name="panel" value="thongtin"><?php select_rows('Hồ sơ','ho_so_id',$profiles,$hid,false);select_rows('Đợt tuyển sinh','dot_id',$dots,$did,false); ?><button class="btn btn-light">Xem</button></form></details>
<?php if(!$admission){echo '<section class="profile-card">Chưa có đợt tuyển sinh phù hợp.</section></div>';return;} ?>
<?php if($school_view){require dirname(__FILE__).'/candidate_school_reference_ui.php';echo '</div>';return;} ?>
<div class="admission-dashboard">
<section class="profile-card admission-intro"><h2><i class="fa-solid fa-circle-info"></i> Thông tin chung</h2><div class="admission-intro-body"><div><p><strong><?php echo h($dot['ten_dot']); ?></strong></p><p>Thông tin tuyển sinh được cập nhật theo kỳ thi và đợt tuyển sinh đang chọn.</p><ul class="admission-checklist"><li><i class="fa-solid fa-circle-check"></i><span>Kỳ thi: <?php echo h($admission['exam']?$admission['exam']['ten_ky_thi']:'Chưa cập nhật'); ?>.</span></li><li><i class="fa-solid fa-circle-check"></i><span>Thí sinh đăng ký nguyện vọng vào các trường THPT có chỉ tiêu trong đợt.</span></li><li><i class="fa-solid fa-circle-check"></i><span>Trạng thái đợt: <?php echo h(ui_status($dot['trang_thai'])); ?>.</span></li></ul></div><div class="admission-book-art" aria-hidden="true"><i class="fa-solid fa-graduation-cap"></i><i class="fa-solid fa-book-open"></i></div></div></section>
<section class="profile-card admission-timeline"><h2><i class="fa-regular fa-calendar-check"></i> Lịch xét tuyển</h2><dl>
<div><dt>Đăng ký nguyện vọng</dt><dd><?php echo h(date('d/m/Y',strtotime($dot['ngay_mo'])).' – '.date('d/m/Y',strtotime($dot['ngay_dong']))); ?></dd></div>
<div><dt>Thi tuyển</dt><dd><?php $exam_dates=array();if(!empty($settings['schedule']))foreach($settings['schedule'] as $slot)if(!empty($slot['date']))$exam_dates[$slot['date']]=date('d/m/Y',strtotime($slot['date']));if(!$exam_dates&&!empty($admission['exam']['ngay_thi']))$exam_dates[$admission['exam']['ngay_thi']]=date('d/m/Y',strtotime($admission['exam']['ngay_thi']));ksort($exam_dates);echo $exam_dates?h(implode(', ',$exam_dates)):'Chưa cập nhật'; ?></dd></div>
<div><dt>Công bố điểm chuẩn</dt><dd><?php echo $admission['public']?'Đã công bố':(!empty($settings['publish_date'])?'Dự kiến: '.h(date('d/m/Y',strtotime($settings['publish_date']))):h($admission['waiting'])); ?></dd></div>
<div><dt>Xác nhận nhập học</dt><dd>Chưa cập nhật lịch</dd></div></dl></section>
<section class="profile-card admission-quota" id="admissionQuota" data-published="<?php echo $admission['public']?'1':'0'; ?>"><h2><i class="fa-solid fa-school"></i> Chỉ tiêu tuyển sinh</h2>
<?php $admission_show=$admission['public']&&isset($_GET['show_admission'])&&$_GET['show_admission']==='1'; ?>
<?php if(!$admission['public']): ?>
<div class="admission-callout"><i class="fa-solid fa-circle-info"></i><p><?php echo h($admission['waiting']); ?>. Chỉ tiêu và điểm chuẩn sẽ được hiển thị sau khi cán bộ tuyển sinh hoàn tất xét tuyển và công bố kết quả.</p><i class="fa-solid fa-school admission-watermark" aria-hidden="true"></i></div>
<?php elseif(!$admission_show): ?>
<div class="admission-callout"><i class="fa-solid fa-circle-check"></i><p>Kết quả xét tuyển đã được công bố. Bấm nút bên dưới để xem chỉ tiêu và điểm chuẩn của các trường.</p></div>
<a class="btn btn-primary admission-reveal" href="<?php echo h(candidate_url('thongtin').'&show_admission=1&school_search='.rawurlencode($admission_search).'#admissionQuota'); ?>"><i class="fa-solid fa-eye"></i> Xem chỉ tiêu và điểm chuẩn</a>
<?php else: require dirname(__FILE__).'/candidate_admission_quota_ui.php'; endif; ?>
</section>
<section class="profile-card admission-reference"><h2><i class="fa-solid fa-trophy"></i> <a class="admission-reference-link" href="<?php echo h(candidate_url('thongtin').'&info_view=school&school_search='.rawurlencode($admission_search)); ?>">Điểm chuẩn tham khảo</a></h2>
<?php $reference_rows=array();foreach($admission['schools'] as $school)if(isset($admission['previous'][$school['id']]))$reference_rows[]=array('school'=>$school['ten_truong'],'score'=>$admission['previous'][$school['id']]);if($reference_rows): ?><div class="scroll"><table><thead><tr><th scope="col">Trường THPT</th><th scope="col">NV1 (<?php echo (int)$admission['year']-1; ?>)</th></tr></thead><tbody><?php foreach($reference_rows as $row): ?><tr><td><?php echo h($row['school']); ?></td><td><?php echo h(number_format((float)$row['score'],2,'.','')); ?></td></tr><?php endforeach; ?></tbody></table></div>
<?php else: ?><div class="admission-callout"><i class="fa-solid fa-circle-info"></i><p>Điểm chuẩn năm trước sẽ được cập nhật sau khi có dữ liệu chính thức.</p><i class="fa-solid fa-trophy admission-watermark" aria-hidden="true"></i></div><?php endif; ?>
<?php if($admission['schools']): ?><div class="admission-school-links"><?php foreach($admission['schools'] as $school): ?><a href="<?php echo h(candidate_url('thongtin').'&info_view=school&school_id='.(int)$school['id']); ?>"><i class="fa-solid fa-school"></i> <?php echo h($school['ten_truong']); ?></a><?php endforeach; ?></div><?php endif; ?></section>
<section class="profile-card admission-additional"><h2><i class="fa-solid fa-bullhorn"></i> Thông tin bổ sung</h2><ul class="admission-checklist"><li><i class="fa-solid fa-circle-check"></i><span>Thí sinh cần thường xuyên theo dõi thông tin trên hệ thống và các kênh thông báo chính thức của đơn vị tuyển sinh.</span></li><li><i class="fa-solid fa-circle-check"></i><span>Mọi thắc mắc vui lòng liên hệ trường THPT hoặc bộ phận tuyển sinh để được hỗ trợ.</span></li></ul></section>
<aside class="admission-warning"><h2><i class="fa-solid fa-triangle-exclamation"></i> Lưu ý</h2><p>Thông tin được cập nhật theo đợt đang chọn. Lịch chưa có dữ liệu sẽ hiển thị “Chưa cập nhật”. Điểm chuẩn tham khảo không thay thế điểm chuẩn chính thức của năm nay.</p><i class="fa-solid fa-bullhorn admission-warning-art" aria-hidden="true"></i></aside>
</div></div>
