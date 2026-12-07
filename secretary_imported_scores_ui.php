<?php
$sec_imported=rows("SELECT b.so_phach,d.diem,d.ghi_chu,d.cap_nhat_luc FROM bai_thi b JOIN diem_thi d ON d.bai_thi_id=b.id WHERE b.tui_id=? AND d.nguon='excel' ORDER BY d.cap_nhat_luc DESC,b.so_phach",array($sec_bag['id']));
if($sec_imported){ ?>
<section class="sec-imported-results" style="margin:24px 0;padding:20px;background:#f5fbf8;border:1px solid #cce9dc;border-radius:12px">
<h2 style="font-size:18px;color:#226443;margin-bottom:10px">Danh sách điểm đã nhập từ file</h2><p style="font-size:13px;color:#537365"><?php echo count($sec_imported); ?> điểm đã lưu trong túi <?php echo h($sec_bag['ma_tui']); ?>.</p>
<div class="sec-table-wrap"><table class="sec-table"><thead><tr><th>STT</th><th>Số phách</th><th>Điểm đã nhập</th><th>Ghi chú</th><th>Thời gian lưu</th></tr></thead><tbody>
<?php foreach($sec_imported as $sec_index=>$sec_result){ ?><tr><td><?php echo $sec_index+1; ?></td><td><code><?php echo h($sec_result['so_phach']); ?></code></td><td><strong><?php echo h(number_format($sec_result['diem'],2,'.','')); ?></strong></td><td><?php echo h($sec_result['ghi_chu']); ?></td><td><?php echo h(date('d/m/Y H:i:s',strtotime($sec_result['cap_nhat_luc']))); ?></td></tr><?php } ?>
</tbody></table></div></section><?php } ?>
