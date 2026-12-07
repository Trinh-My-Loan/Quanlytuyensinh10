<?php
function mv_teams($dot){
    $result=array();foreach(rows("SELECT pc.mon_id,pc.user_id,COALESCE(ct.ten_to,'Tổ 1') AS ten_to,m.ten_mon FROM cham_thi_phan_cong pc LEFT JOIN cham_thi_to ct ON ct.dot_id=pc.dot_id AND ct.mon_id=pc.mon_id AND ct.user_id=pc.user_id JOIN mon_thi m ON m.id=pc.mon_id WHERE pc.dot_id=? ORDER BY m.id,ten_to,pc.user_id",array($dot)) as $row){$key=$row['mon_id'].'|'.$row['ten_to'];if(!isset($result[$key]))$result[$key]=array('key'=>$key,'mon_id'=>$row['mon_id'],'ten_to'=>$row['ten_to'],'ten_mon'=>$row['ten_mon'],'users'=>array());$result[$key]['users'][]=$row['user_id'];}return $result;
}
function mv_locations($dot,$settings){
    if(isset($settings['marking_venue_teams']))return $settings['marking_venue_teams'];
    $map=array();foreach(rows('SELECT mon_id,ten_to,dia_diem_id FROM cham_thi_to_diem WHERE dot_id=?',array($dot)) as $r)$map[$r['mon_id'].'|'.$r['ten_to']]=(int)$r['dia_diem_id'];return $map;
}
function mv_validate_team_schedule($row){
    need(isset($row['dates'])&&is_array($row['dates'])&&count($row['dates'])>0,'Chọn ít nhất một ngày chấm cho tổ.');
    need(isset($row['start_time'],$row['end_time'])&&is_string($row['start_time'])&&is_string($row['end_time'])&&preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/',$row['start_time'])&&preg_match('/^([01][0-9]|2[0-3]):[0-5][0-9]$/',$row['end_time']),'Nhập đầy đủ giờ bắt đầu và giờ kết thúc theo định dạng giờ:phút.');
    need($row['end_time']>$row['start_time'],'Giờ kết thúc phải sau giờ bắt đầu.');$dates=array();
    foreach($row['dates'] as $date){need(is_string($date),'Ngày chấm không hợp lệ.');period_valid_date($date,'Ngày chấm');need(!isset($dates[$date]),'Ngày chấm của một tổ không được trùng nhau.');$dates[$date]=true;}
    $dates=array_keys($dates);sort($dates);return array('dates'=>$dates,'start_time'=>$row['start_time'],'end_time'=>$row['end_time']);
}
function mv_day_label($date){if(!$date)return 'Chưa chọn ngày';$days=array('Chủ nhật','Thứ Hai','Thứ Ba','Thứ Tư','Thứ Năm','Thứ Sáu','Thứ Bảy');$time=strtotime($date);return $days[(int)date('w',$time)].', '.date('d/m/Y',$time);}
function mv_edit_schedule($settings,$subject,$team){
    $dates=array();$start='08:00';$end='17:00';foreach(mv_schedule_entries($settings,$subject,$team) as $slot){$dates[$slot['date']]=true;if(!empty($slot['start_time']))$start=$slot['start_time'];if(!empty($slot['end_time']))$end=$slot['end_time'];}
    $dates=array_keys($dates);sort($dates);return array('dates'=>$dates?$dates:array(''),'start_time'=>$start,'end_time'=>$end);
}
function mv_entries_overlap($first,$second){
    foreach($first as $a)foreach($second as $b)if($a['date']===$b['date']){$as=!empty($a['start_time'])?$a['start_time']:($a['session']==='sang'?'00:00':'12:00');$ae=!empty($a['end_time'])?$a['end_time']:($a['session']==='sang'?'12:00':'24:00');$bs=!empty($b['start_time'])?$b['start_time']:($b['session']==='sang'?'00:00':'12:00');$be=!empty($b['end_time'])?$b['end_time']:($b['session']==='sang'?'12:00':'24:00');if($as<$be&&$bs<$ae)return true;}return false;
}
function mv_schedule_entries($settings,$subject,$team){
    if(isset($settings['marking_team_schedules'][$subject][$team])){
        $row=$settings['marking_team_schedules'][$subject][$team];if(!isset($row['dates']))return marking_date_range_slots($row,$subject);
        $row=mv_validate_team_schedule($row);$slots=array();foreach($row['dates'] as $date)foreach(array('sang','chieu') as $session)if(($session==='sang'&&$row['start_time']<'12:00')||($session==='chieu'&&$row['end_time']>'12:00'))$slots[]=array('subject'=>(int)$subject,'date'=>$date,'session'=>$session,'place'=>'','start_time'=>$row['start_time'],'end_time'=>$row['end_time']);return $slots;
    }
    $slots=array();if(!empty($settings['marking_schedule']))foreach($settings['marking_schedule'] as $slot)if($slot['subject']==$subject)$slots[]=$slot;return $slots;
}
function mv_team_slots($settings,$subject,$team){$slots=array();foreach(mv_schedule_entries($settings,$subject,$team) as $slot)$slots[]=$slot['date'].' '.$slot['session'];return $slots;}
function mv_save($ctx){
    $dot=$ctx['period']['id'];$site=$ctx['place']['id'];$settings=$ctx['settings'];$op=value('marking_venue_action');
    need(one('SELECT dia_diem_id FROM dia_diem_dot WHERE dot_id=? AND dia_diem_id=?',array($dot,$site)),'Địa điểm chấm không thuộc đợt tuyển sinh.');
    if($op==='site_info'){
        $name=value('marking_site_name');$address=value('marking_site_address');$phone=value('marking_site_phone');
        need(preg_match('/^.{1,150}$/us',$name),'Nhập tên địa điểm chấm thi không quá 150 ký tự.');need(preg_match('/^.{1,200}$/us',$address),'Nhập địa chỉ không quá 200 ký tự.');need($phone===''||preg_match('/^0[0-9]{9,10}$/',$phone),'Số điện thoại không hợp lệ.');
        $settings['marking_site_info'][$site]=array('name'=>$name,'address'=>$address,'phone'=>$phone);
    }elseif($op==='site_teams'){
        $teams=mv_teams($dot);$map=mv_locations($dot,$settings);$chosen=isset($_POST['venue_teams'])?$_POST['venue_teams']:array();need(is_array($chosen),'Danh sách tổ không hợp lệ.');$valid=array();foreach($chosen as $key){need(is_string($key)&&isset($teams[$key]),'Tổ chấm không tồn tại trong đợt.');need(!isset($map[$key])||(int)$map[$key]===(int)$site,'Tổ đã thuộc địa điểm chấm khác. Gỡ khỏi địa điểm cũ trước khi thêm.');$valid[$key]=true;}
        foreach($map as $key=>$place)if((int)$place===(int)$site&&!isset($valid[$key]))unset($map[$key]);foreach($valid as $key=>$unused)$map[$key]=(int)$site;$settings['marking_venue_teams']=$map;
    }elseif($op==='team_schedule'){
        $teams=mv_teams($dot);$map=mv_locations($dot,$settings);$input=isset($_POST['venue_schedule'])?$_POST['venue_schedule']:array();need(is_array($input),'Lịch tổ chấm không hợp lệ.');$updated=array();
        foreach($input as $key=>$range){need(isset($teams[$key],$map[$key])&&(int)$map[$key]===(int)$site&&is_array($range),'Tổ chấm không thuộc địa điểm này.');$team=$teams[$key];
            if(isset($range['dates'])){$schedule=mv_validate_team_schedule($range);$dates=$schedule['dates'];}else{marking_date_range_slots($range,$team['mon_id']);$schedule=array('start_date'=>$range['start_date'],'end_date'=>$range['end_date']);$dates=array($range['start_date']);}
            foreach(room_subject_slots($settings,$team['mon_id']) as $slot)foreach($dates as $date)need($date>=substr($slot,0,10),'Ngày chấm phải từ ngày thi của môn trở đi.');
            $settings['marking_team_schedules'][$team['mon_id']][$team['ten_to']]=$schedule;$updated[$key]=true;
        }
        need(count($updated)>0,'Chọn tổ chấm vào địa điểm trước khi thiết lập lịch.');
        // Check all affected teachers against other teams and invigilation, including other periods.
        $invig=rows('SELECT cb.user_id,cb.mon_id,cfg.dot_id FROM phong_thi_can_bo cb JOIN phong_thi p ON p.id=cb.phong_id JOIN dia_diem_dot cfg ON cfg.dia_diem_id=p.dia_diem_id');
        $others=rows("SELECT pc.user_id,pc.mon_id,pc.dot_id,COALESCE(ct.ten_to,'Tổ 1') AS ten_to FROM cham_thi_phan_cong pc LEFT JOIN cham_thi_to ct ON ct.dot_id=pc.dot_id AND ct.mon_id=pc.mon_id AND ct.user_id=pc.user_id");$cache=array();$cache[$dot]=$settings;
        foreach($updated as $key=>$unused){$team=$teams[$key];$entries=mv_schedule_entries($settings,$team['mon_id'],$team['ten_to']);foreach($team['users'] as $uid){foreach($invig as $other)if($other['user_id']==$uid){if(!isset($cache[$other['dot_id']]))$cache[$other['dot_id']]=period_configuration($other['dot_id']);$exam_entries=array();if(!empty($cache[$other['dot_id']]['schedule']))foreach($cache[$other['dot_id']]['schedule'] as $exam_entry)if($exam_entry['subject']==$other['mon_id'])$exam_entries[]=$exam_entry;need(!mv_entries_overlap($entries,$exam_entries),'Giáo viên trong tổ có lịch coi thi trùng giờ chấm.');}foreach($others as $other)if($other['user_id']==$uid&&!($other['dot_id']==$dot&&$other['mon_id']==$team['mon_id']&&$other['ten_to']===$team['ten_to'])){if(!isset($cache[$other['dot_id']]))$cache[$other['dot_id']]=period_configuration($other['dot_id']);need(!mv_entries_overlap($entries,mv_schedule_entries($cache[$other['dot_id']],$other['mon_id'],$other['ten_to'])),'Giáo viên trong tổ có lịch chấm thi khác trùng giờ.');}}}
    }else need(false,'Thao tác địa điểm chấm thi không hợp lệ.');
    run_sql('INSERT INTO dot_cau_hinh(dot_id,cau_hinh) VALUES (?,?) ON DUPLICATE KEY UPDATE cau_hinh=VALUES(cau_hinh)',array($dot,json_encode($settings)));return $ctx;
}
