<?php
if(!$appeal_rows)return;
$at_scores=rows('SELECT km.mon_id,b.id,b.vang_thi,d.diem FROM ky_thi_mon km LEFT JOIN bai_thi b ON b.mon_id=km.mon_id AND b.ho_so_id=? LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE km.ky_thi_id=? ORDER BY km.mon_id',array($hid,$profile['ky_thi_id']));
$at_settings=period_configuration($did);$at_original=0;$at_after=0;$at_complete=true;$at_pending=false;$at_count=0;$at_map=array();
foreach($appeal_rows as $at_row){$at_map[$at_row['bai_thi_id']]=$at_row;if(!in_array($at_row['trang_thai'],array('hoan_tat','tu_choi')))$at_pending=true;}
foreach($at_scores as $at_score){
    if(!empty($at_settings['subjects'])&&!isset($at_settings['subjects'][$at_score['mon_id']]))continue;
    $at_count++;if($at_score['diem']===null||$at_score['vang_thi']){$at_complete=false;continue;}
    $at_appeal=isset($at_map[$at_score['id']])?$at_map[$at_score['id']]:false;
    $at_original+=(float)($at_appeal&&$at_appeal['diem_truoc']!==null?$at_appeal['diem_truoc']:$at_score['diem']);
    $at_after+=(float)($at_appeal&&$at_appeal['ket_qua_luc']!==null&&$at_appeal['diem_sau']!==null?$at_appeal['diem_sau']:$at_score['diem']);
}
?>
<div class="scroll" style="margin-top:18px"><table><thead><tr><th>Tổng điểm các môn ban đầu</th><th>Tổng điểm các môn sau phúc khảo</th></tr></thead><tbody><tr><td><strong><?php echo $at_complete&&$at_count?h(number_format($at_original,2,'.','')):'Chưa đủ điểm'; ?></strong></td><td><strong><?php echo !$at_complete||!$at_count?'Chưa đủ điểm':($at_pending?'Chờ hoàn tất phúc khảo':h(number_format($at_after,2,'.',''))); ?></strong></td></tr></tbody></table></div><p style="font-size:12px;color:#7286a2;margin-top:10px">Tổng điểm các môn không nhân hệ số, chưa cộng điểm ưu tiên.</p>
