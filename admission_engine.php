<?php
// Shared evaluation for previews and the existing authoritative three-pass run.
function admission_evaluate($source,$quotas,$period,$max_priority=3){
 need(in_array((int)$max_priority,array(1,2,3)),'Vòng nguyện vọng không hợp lệ.');$schools=array();$filled=array();foreach($quotas as $q){$schools[$q['truong_id']]=$q;$filled[$q['truong_id']]=0;}$results=array();$won=array();
 foreach($source['candidates'] as $c)$results[$c['id']]=array('ho_so_id'=>$c['id'],'diem_xet_tuyen'=>$c['tong'],'truong_trung_tuyen_id'=>null,'thu_tu_trung_tuyen'=>null,'trang_thai'=>$c['eligible']?'khong_trung_tuyen':'khong_du_dieu_kien','ghi_chu'=>$c['eligible']?'Chưa đạt nguyện vọng':$c['reason']);
 for($priority=1;$priority<=$max_priority;$priority++)foreach($source['candidates'] as $c){if(!$c['eligible']||isset($won[$c['id']]))continue;$nv=isset($c['nv'][$priority])?$c['nv'][$priority]:false;if(!$nv||!isset($schools[$nv['truong_id']]))continue;$sid=$nv['truong_id'];$q=$schools[$sid];$cut=$q['diem_chuan_nv'.$priority];if($cut===null)$cut=$q['diem_chuan_nv1']===null?0:$q['diem_chuan_nv1']+($priority-1)*$period['delta'];if($filled[$sid]<$q['so_luong']&&$c['tong']>=$cut){$results[$c['id']]['truong_trung_tuyen_id']=$sid;$results[$c['id']]['thu_tu_trung_tuyen']=$priority;$results[$c['id']]['trang_thai']='trung_tuyen';$results[$c['id']]['ghi_chu']='Đã xét theo chỉ tiêu và điểm chuẩn';$filled[$sid]++;$won[$c['id']]=true;}}
 return array('results'=>array_values($results),'won'=>count($won));
}
