<?php
$ra_appeals=rows("SELECT pk.*,b.mon_id FROM don_phuc_khao pk JOIN bai_thi b ON b.id=pk.bai_thi_id WHERE pk.ho_so_id=? AND pk.dot_id=? AND pk.ket_qua_luc IS NOT NULL AND pk.trang_thai='hoan_tat'",array($hid,$did));
if(!$ra_appeals)return;
$ra_map=array();foreach($ra_appeals as $ra)$ra_map[$ra['mon_id']]=$ra;
$ra_settings=period_configuration($did);
$ra_scores=rows('SELECT km.mon_id,km.he_so,d.diem,b.vang_thi FROM ky_thi_mon km LEFT JOIN bai_thi b ON b.mon_id=km.mon_id AND b.ho_so_id=? LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE km.ky_thi_id=?',array($hid,$profile['ky_thi_id']));
$ra_before=0;$ra_after=0;$ra_before_weighted=0;$ra_after_weighted=0;$ra_valid=true;$ra_count=0;
foreach($ra_scores as $ra_score){$mid=$ra_score['mon_id'];if(!empty($ra_settings['subjects'])&&!isset($ra_settings['subjects'][$mid]))continue;$ra_count++;if($ra_score['diem']===null||$ra_score['vang_thi']){$ra_valid=false;continue;}$weight=isset($ra_settings['subjects'][$mid])?(float)$ra_settings['subjects'][$mid]:(float)$ra_score['he_so'];$old=isset($ra_map[$mid])&&$ra_map[$mid]['diem_truoc']!==null?(float)$ra_map[$mid]['diem_truoc']:(float)$ra_score['diem'];$new=(float)$ra_score['diem'];$ra_before+=$old;$ra_after+=$new;$ra_before_weighted+=$old*$weight;$ra_after_weighted+=$new*$weight;}
$ra_priority=one('SELECT COALESCE(kv.diem_uu_tien,0) AS points FROM ho_so hs LEFT JOIN khu_vuc kv ON kv.id=hs.khu_vuc_id WHERE hs.id=?',array($hid));$ra_points=(float)$ra_priority['points'];
?>
<section class="profile-card"><h2><i class="fa-solid fa-calculator" aria-hidden="true"></i> Điểm trước và sau phúc khảo</h2><div class="scroll"><table class="results-summary"><thead><tr><th>Thành phần</th><th>Trước phúc khảo</th><th>Sau phúc khảo</th></tr></thead><tbody>
<tr><th>Tổng điểm các môn (chưa nhân hệ số)</th><td><?php echo $ra_valid&&$ra_count?h(number_format($ra_before,2,'.','')):'Chưa đủ điểm'; ?></td><td><?php echo $ra_valid&&$ra_count?h(number_format($ra_after,2,'.','')):'Chưa đủ điểm'; ?></td></tr>
<tr><th>Điểm ưu tiên khu vực</th><td><?php echo h(number_format($ra_points,2,'.','')); ?></td><td><?php echo h(number_format($ra_points,2,'.','')); ?></td></tr>
<tr><th>Điểm xét tuyển (hệ số + ưu tiên)</th><td><?php echo $ra_valid&&$ra_count?h(number_format($ra_before_weighted+$ra_points,2,'.','')):'Chưa đủ điểm'; ?></td><td><strong><?php echo $ra_valid&&$ra_count?h(number_format($ra_after_weighted+$ra_points,2,'.','')):'Chưa đủ điểm'; ?></strong></td></tr>
</tbody></table></div><p>Điểm xét tuyển được tính theo hệ số từng môn và cộng điểm ưu tiên khu vực.</p>
<?php if(!$result||($ra_valid&&$ra_count&&abs((float)$result['diem_xet_tuyen']-($ra_after_weighted+$ra_points))>0.005)){ ?><p class="ui-message" role="status">Điểm phúc khảo đã cập nhật. Kết quả xét tuyển chính thức cần được tổng hợp, phê duyệt và công bố lại.</p><?php } ?></section>
