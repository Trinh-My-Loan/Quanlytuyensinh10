<?php
function candidate_ticket_table($name){return (bool)one('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?',array($name));}
function candidate_ticket_compare($a,$b){$first=$a['date'].' '.($a['session']==='sang'?'0':'1');$second=$b['date'].' '.($b['session']==='sang'?'0':'1');return strcmp($first,$second);}
function candidate_ticket_data($user,$hid,$did){
    $result=array('ready'=>false,'profile'=>false,'period'=>false,'room'=>false,'schedule'=>array(),'missing'=>array(),'photo'=>false);
    if(!$hid||!$did)return $result;
    $profile=one('SELECT hs.id AS ho_so_id,hs.ky_thi_id,hs.so_bao_danh,ts.id AS thi_sinh_id,ts.ho_ten,ts.ngay_sinh,ts.gioi_tinh,ts.ma_hoc_sinh FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE hs.id=? AND ts.user_id=?',array($hid,$user));if(!$profile)return $result;$result['profile']=$profile;
    $period=one('SELECT dt.*,kt.nam_hoc FROM dot_tuyen_sinh dt JOIN ky_thi kt ON kt.id=dt.ky_thi_id WHERE dt.id=? AND dt.ky_thi_id=?',array($did,$profile['ky_thi_id']));if(!$period)return $result;$result['period']=$period;
    if(trim((string)$profile['so_bao_danh'])==='')$result['missing'][]='Chưa được cấp số báo danh.';
    $room=one('SELECT p.id,p.ten_phong,dd.ten_dia_diem,dd.dia_chi,pp.so_ghe FROM phan_phong pp JOIN phong_thi p ON p.id=pp.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id JOIN dia_diem_dot cfg ON cfg.dia_diem_id=dd.id WHERE pp.ho_so_id=? AND cfg.dot_id=? AND dd.ky_thi_id=?',array($hid,$did,$profile['ky_thi_id']));if(!$room)$result['missing'][]='Chưa được phân phòng thi.';$result['room']=$room;
    $subjects=rows('SELECT km.mon_id,m.ten_mon FROM ky_thi_mon km JOIN mon_thi m ON m.id=km.mon_id WHERE km.ky_thi_id=? ORDER BY m.id',array($profile['ky_thi_id']));$settings=period_configuration($did);$required=0;$seen=array();
    foreach($subjects as $subject){if(!empty($settings['subjects'])&&!isset($settings['subjects'][$subject['mon_id']]))continue;$required++;$found=false;if(!empty($settings['schedule']))foreach($settings['schedule'] as $slot){if(!isset($slot['subject'],$slot['date'],$slot['session'])||$slot['subject']!=$subject['mon_id'])continue;if(!is_string($slot['date'])||!preg_match('/^\d{4}-\d{2}-\d{2}$/',$slot['date'])||date('Y-m-d',strtotime($slot['date']))!==$slot['date']||!in_array($slot['session'],array('sang','chieu')))continue;$key=$subject['mon_id'].'|'.$slot['date'].'|'.$slot['session'];if(isset($seen[$key]))continue;$seen[$key]=true;$found=true;$minutes=null;if(!empty($slot['start_time'])&&!empty($slot['end_time'])&&preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/',$slot['start_time'])&&preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/',$slot['end_time'])&&$slot['end_time']>$slot['start_time'])$minutes=(strtotime($slot['end_time'])-strtotime($slot['start_time']))/60;$result['schedule'][]=array('date'=>$slot['date'],'session'=>$slot['session'],'subject'=>$subject['ten_mon'],'start_time'=>isset($slot['start_time'])?$slot['start_time']:'','end_time'=>isset($slot['end_time'])?$slot['end_time']:'','minutes'=>$minutes);}
        if(!$found)$result['missing'][]='Chưa có lịch thi môn '.$subject['ten_mon'].'.';
    }
    if(!$required)$result['missing'][]='Chưa cấu hình danh sách môn thi.';
    usort($result['schedule'],'candidate_ticket_compare');$result['ready']=count($result['missing'])===0;
    if($result['ready']&&candidate_ticket_table('thi_sinh_anh'))$result['photo']=one('SELECT cap_nhat_luc FROM thi_sinh_anh WHERE thi_sinh_id=?',array($profile['thi_sinh_id']));return $result;
}
function candidate_ticket_url($hid,$did){return 'dangkynguyenvong.php?'.http_build_query(array('panel'=>'theduthi','ho_so_id'=>$hid,'dot_id'=>$did));}
function candidate_ticket_notice($user,$hid,$did){
    if(!$hid||!$did)return;$ticket=candidate_ticket_data($user,$hid,$did);if(!$ticket['profile']||!$ticket['period'])return;
    echo '<div class="ct-notification" data-ticket-notice data-ticket-status="'.h('theduthi_status.php?'.http_build_query(array('ho_so_id'=>$hid,'dot_id'=>$did))).'" '.(!$ticket['ready']?'hidden':'').' role="status"><div><strong>Bạn có thể in thẻ dự thi</strong><span>Số báo danh, phòng thi và lịch thi đã được cập nhật đầy đủ.</span></div><a href="'.h(candidate_ticket_url($hid,$did)).'">Xem và in thẻ dự thi →</a></div>';
}
function candidate_ticket_gender($value){$gender=mb_strtolower(trim((string)$value),'UTF-8');return $gender==='nam'?'Nam':(in_array($gender,array('nữ','nu'))?'Nữ':($value?$value:'Chưa cập nhật'));}
