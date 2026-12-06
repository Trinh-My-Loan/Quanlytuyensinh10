<?php
$ap_completed=array();$ap_saved=array();foreach($ap['results'] as $result)$ap_saved[$result['ho_so_id']]=true;
foreach($ap['schools'] as $sid=>$school){$complete=count($ap['results'])>0;foreach($admission_source['candidates'] as $candidate){foreach($candidate['nv'] as $wish)if($wish['truong_id']==$sid&&!isset($ap_saved[$candidate['id']]))$complete=false;}$ap_completed[$sid]=$complete;}
$ap_complete_count=count(array_filter($ap_completed));
?>
<section class="ap-section" id="apSchoolCardsSection">
<div class="ap-heading"><div><h2>Kiểm tra và phê duyệt theo trường</h2><p>Chọn một trường để xem bảng kết quả, kiểm tra và phê duyệt.</p></div></div>
<div class="ap-completion-stats">
<article><small>Tổng số trường</small><strong><?php echo count($ap['schools']); ?></strong></article>
<article><small>Đã hoàn thành xét tuyển</small><strong><?php echo $ap_complete_count; ?></strong></article>
<article><small>Đã phê duyệt</small><strong><?php echo $ap['approved']; ?></strong></article>
<article><small>Chưa phê duyệt</small><strong><?php echo count($ap['schools'])-$ap['approved']; ?></strong></article>
</div>
<p class="ap-note">Hoàn thành xét tuyển: đã lưu kết quả cho toàn bộ hồ sơ đăng ký vào trường. Trường vẫn cần kiểm tra và phê duyệt.</p>
<div class="ap-card-filters"><input id="apCardSearch" type="search" placeholder="Tìm mã hoặc tên trường..." aria-label="Tìm trường"><select id="apCardStatus" aria-label="Trạng thái trường"><option value="">Tất cả trường</option><option value="complete">Đã hoàn thành xét tuyển</option><option value="pending">Chưa hoàn thành xét tuyển</option><option value="da_duyet">Đã duyệt</option><option value="chua_duyet">Chưa duyệt</option></select></div>
<div class="ap-school-card-grid">
<?php foreach($ap['schools'] as $sid=>$school){$q=$school['quota'];$ratio=$q['so_luong']?round(100*$school['total']/$q['so_luong'],1):0; ?>
<button type="button" class="ap-school-card" data-ap-review="<?php echo (int)$sid; ?>" data-status="<?php echo h($school['status']); ?>" data-complete="<?php echo $ap_completed[$sid]?'1':'0'; ?>">
<span class="ap-card-icon"><i class="fa-solid fa-school"></i></span><small><?php echo h($q['ma_truong']); ?></small><h3><?php echo h($q['ten_truong']); ?></h3><strong><?php echo $school['total'].' / '.(int)$q['so_luong']; ?></strong><span>Trúng tuyển / Chỉ tiêu</span><progress max="100" value="<?php echo min(100,$ratio); ?>" aria-label="Tỷ lệ đạt chỉ tiêu"></progress><small><?php echo $ratio; ?>% chỉ tiêu · NV1: <?php echo $school['nv1'].' · NV2: '.$school['nv2'].' · NV3: '.$school['nv3']; ?></small>
<span class="ap-pill <?php echo $ap_completed[$sid]?'checked':''; ?>"><?php echo $ap_completed[$sid]?'Đã hoàn thành xét tuyển':'Chưa hoàn thành xét tuyển'; ?></span><span class="ap-pill <?php echo $school['status']==='da_duyet'?'ok':($school['status']==='tra_lai'?'danger':''); ?>"><?php echo h($ap_labels[$school['status']]); ?></span><span class="ap-card-link">Mở bảng phê duyệt →</span>
</button><?php } ?>
</div><p id="apCardEmpty" class="ap-note" <?php echo $ap['schools']?'hidden':''; ?>>Không có trường phù hợp.</p>
</section>
