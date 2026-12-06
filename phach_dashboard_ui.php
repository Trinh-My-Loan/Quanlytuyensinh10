<?php
// Counts describe the currently selected bag, using the same records as the table.
$phach_total=count($exam_list);$phach_assigned=0;
foreach($exam_list as $phach_exam){if($phach_exam['so_phach']!==null)$phach_assigned++;}
$phach_percent=$phach_total?round($phach_assigned*100/$phach_total):0;
$phach_states=array('chua_cham'=>'Chưa chấm','dang_cham'=>'Đang chấm','da_cham'=>'Đã chấm','da_niem_phong'=>'Đã niêm phong','niem_phong'=>'Đã niêm phong','dang_mo'=>'Đang mở','chua_cap'=>'Chưa cấp phách','da_cap'=>'Đã cấp phách','moi_tao'=>'Mới tạo');
$phach_state=$bag?(isset($phach_states[$bag['trang_thai']])?$phach_states[$bag['trang_thai']]:$bag['trang_thai']):'Chưa chọn túi';
?>
<div class="phach-heading">
    <span class="phach-eyebrow">NGHIỆP VỤ BAN LÀM PHÁCH · MÃ HÓA BÀI THI</span>
    <h1>Quản lý phách &amp; túi bài thi</h1>
    <p>Đánh số phách tự động theo từng túi bài thi, theo dõi trạng thái và lịch sử xử lý.</p>
    <div class="phach-quick-actions">
        <button type="button" class="btn" data-tab="issue"><i class="fa-solid fa-plus" aria-hidden="true"></i> Cấp phách tự động</button>
        <button type="button" class="btn secondary" data-tab="view"><i class="fa-solid fa-list" aria-hidden="true"></i> Danh sách phách</button>
        <button type="button" class="btn secondary" data-tab="cancel"><i class="fa-solid fa-rotate-left" aria-hidden="true"></i> Kiểm tra hủy phách</button>
    </div>
</div>
<div class="phach-stats" aria-label="Thống kê túi bài thi đang chọn">
    <div class="phach-stat"><div><span>Tổng bài thi trong túi</span><strong><?php echo $phach_total; ?></strong><small><?php echo $bag?h($bag['ma_tui']):'Chọn túi bài thi để xem dữ liệu'; ?></small></div><i class="fa-solid fa-file-lines" aria-hidden="true"></i></div>
    <div class="phach-stat"><div><span>Số túi theo bộ lọc</span><strong><?php echo count($bags); ?> túi</strong><small>Theo địa điểm, phòng và môn thi</small></div><i class="fa-solid fa-folder" aria-hidden="true"></i></div>
    <div class="phach-stat phach-stat-success"><div><span>Đã cấp phách trong túi</span><strong><?php echo $phach_assigned.'/'.$phach_total.' · '.$phach_percent; ?>%</strong><small><?php echo $phach_total-$phach_assigned; ?> bài chưa có số phách</small></div><i class="fa-solid fa-circle-check" aria-hidden="true"></i></div>
    <div class="phach-stat"><div><span>Trạng thái túi bài thi</span><strong class="phach-status"><?php echo h($phach_state); ?></strong><small>Cấp / hủy phách được lưu vào lịch sử</small></div><i class="fa-solid fa-shield-halved" aria-hidden="true"></i></div>
</div>
