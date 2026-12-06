<?php
// Enforce publication on the server, including direct/forged reveal requests.
if(empty($admission['public'])||empty($admission_show))return;
?>
<?php if($admission['schools']): ?><div class="scroll"><table><thead><tr><th scope="col">Trường THPT</th><th scope="col">Chỉ tiêu</th><th scope="col">Điểm chuẩn năm nay<br><small>NV1</small></th></tr></thead><tbody><?php foreach($admission['schools'] as $school): ?><tr><td><?php echo h($school['ten_truong']); ?></td><td><?php echo (int)$school['so_luong']; ?></td><td class="admission-current-cutoff" data-school="<?php echo (int)$school['id']; ?>"><?php echo h(candidate_admission_cutoff($school['diem_chuan_nv1'],$admission)); ?></td></tr><?php endforeach; ?></tbody></table></div><p class="admission-fine-print">Chỉ tiêu và điểm chuẩn của đợt tuyển sinh đã công bố.</p>
<?php else: ?><div class="admission-callout"><i class="fa-solid fa-circle-info"></i><p><?php echo $admission_search!==''?'Không tìm thấy trường THPT phù hợp trong đợt tuyển sinh này.':'Chưa có dữ liệu chỉ tiêu của các trường trong đợt này.'; ?></p></div><?php endif; ?>
