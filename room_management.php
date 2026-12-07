<?php
require_once dirname(__FILE__).'/location_management.php';
require_once dirname(__FILE__).'/location_roster.php';
function room_code($row){return !empty($row['ma_phong'])?$row['ma_phong']:'P'.str_pad($row['id'],6,'0',STR_PAD_LEFT);}
function room_maintenance_ready(){static $ready=null;if($ready===null)$ready=(bool)one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='phong_thi_van_hanh'");return $ready;}
function room_maintenance_map(){$map=array();if(room_maintenance_ready())foreach(rows("SELECT phong_id FROM phong_thi_van_hanh WHERE trang_thai='maintenance'") as $r)$map[$r['phong_id']]=true;return $map;}
function room_operating_rooms($place_id){$maintenance=room_maintenance_map();$rooms=array();foreach(room_list($place_id) as $room)if(!isset($maintenance[$room['id']]))$rooms[]=$room;return $rooms;}
function room_context($dot_id,$place_id,$write=false,$schedule=true){
    global $staff;
    need(allowed($staff),'Chỉ cán bộ tuyển sinh/admin được quản lý phòng thi.');
    $period=location_period_context($dot_id,$write);
    need(ctype_digit((string)$place_id),'Địa điểm thi không hợp lệ.');
    $place=location_record($place_id,$period);
    $settings=period_configuration($period['id']);
    $subjects=rows('SELECT km.mon_id,m.ten_mon,km.he_so FROM ky_thi_mon km JOIN mon_thi m ON m.id=km.mon_id WHERE km.ky_thi_id=? ORDER BY km.mon_id',array($period['ky_thi_id']));
    if(!empty($settings['subjects'])){$chosen=array();foreach($subjects as $m)if(isset($settings['subjects'][$m['mon_id']])){$m['he_so']=$settings['subjects'][$m['mon_id']];$chosen[]=$m;}$subjects=$chosen;}
    $schools=rows('SELECT t.id,t.ten_truong FROM dia_diem_thcs ds JOIN truong t ON t.id=ds.truong_thcs_id WHERE ds.dia_diem_id=? AND ds.dot_id=? ORDER BY t.ten_truong',array($place['id'],$period['id']));
    if($write){
        need(location_is_operating($place['id']),'Điểm thi đang tạm ngưng hoặc bảo trì.');
        need($place['dot_id']==$period['id']&&count($schools)===2,'Địa điểm phải được gắn vào đợt và bố trí đúng 2 trường THCS.');
        need(in_array($period['trang_thai'],array('mo','khoa'))&&!in_array($period['exam_status'],array('dang_thi','cham_thi','hoan_tat')),'Không thể thay đổi phòng thi khi kỳ thi đã diễn ra hoặc đợt đã xét/công bố.');
        need(count($subjects)>0,'Đợt tuyển sinh chưa thiết lập môn thi.');
        if($schedule)need(room_schedule_complete($subjects,$settings),'Chưa thiết lập đầy đủ lịch thi. Vui lòng chọn Thiết lập lịch thi.');
    }
    return array('period'=>$period,'place'=>$place,'settings'=>$settings,'subjects'=>$subjects,'schools'=>$schools);
}
function room_schedule_complete($subjects,$settings){
    if(empty($settings['schedule']))return false;
    foreach($subjects as $subject){$found=false;foreach($settings['schedule'] as $slot)if($slot['subject']==$subject['mon_id'])$found=true;if(!$found)return false;}return true;
}
function room_list($place_id){return rows('SELECT p.*,b.ma_phong,(SELECT COUNT(*) FROM phan_phong pp WHERE pp.phong_id=p.id) AS students,(SELECT COALESCE(MAX(so_ghe),0) FROM phan_phong pp WHERE pp.phong_id=p.id) AS last_seat,(SELECT COUNT(DISTINCT cb.user_id) FROM phong_thi_can_bo cb WHERE cb.phong_id=p.id) AS staff_count FROM phong_thi p LEFT JOIN phong_thi_bo_sung b ON b.phong_id=p.id WHERE p.dia_diem_id=? ORDER BY p.id',array($place_id));}
function room_record($id,$context){
    need(ctype_digit((string)$id),'Mã phòng thi không hợp lệ.');
    $r=one('SELECT p.*,b.ma_phong,(SELECT COUNT(*) FROM phan_phong pp WHERE pp.phong_id=p.id) AS students,(SELECT COALESCE(MAX(so_ghe),0) FROM phan_phong pp WHERE pp.phong_id=p.id) AS last_seat FROM phong_thi p LEFT JOIN phong_thi_bo_sung b ON b.phong_id=p.id WHERE p.id=? AND p.dia_diem_id=?',array($id,$context['place']['id']));need($r,'Không tìm thấy phòng thi tại địa điểm đã chọn.');return $r;
}
function room_candidates($context){
    if(lr_ready())return rows("SELECT hs.id,hs.so_bao_danh,hs.trang_thai,ts.ho_ten,ts.truong_thcs_id,t.ten_truong,pp.phong_id,pp.so_ghe FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN truong t ON t.id=ts.truong_thcs_id LEFT JOIN dia_diem_thcs ds ON ds.truong_thcs_id=ts.truong_thcs_id AND ds.dot_id=? LEFT JOIN dia_diem_thi_sinh lr ON lr.ho_so_id=hs.id AND lr.dot_id=".(int)$context['period']['id']." LEFT JOIN phan_phong pp ON pp.ho_so_id=hs.id WHERE (CASE WHEN lr.ho_so_id IS NOT NULL THEN lr.dia_diem_id ELSE ds.dia_diem_id END)=? AND hs.ky_thi_id=? AND hs.trang_thai IN ('da_nop','da_duyet','da_khoa') AND EXISTS (SELECT 1 FROM nguyen_vong nv WHERE nv.ho_so_id=hs.id AND nv.dot_id=?) ORDER BY ts.ho_ten,hs.id",array($context['period']['id'],$context['place']['id'],$context['period']['ky_thi_id'],$context['period']['id']));
    return rows('SELECT hs.id,hs.so_bao_danh,hs.trang_thai,ts.ho_ten,ts.truong_thcs_id,t.ten_truong,pp.phong_id,pp.so_ghe FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN truong t ON t.id=ts.truong_thcs_id JOIN dia_diem_thcs ds ON ds.truong_thcs_id=ts.truong_thcs_id AND ds.dot_id=? AND ds.dia_diem_id=? LEFT JOIN phan_phong pp ON pp.ho_so_id=hs.id WHERE hs.ky_thi_id=? AND hs.trang_thai IN (\'da_nop\',\'da_duyet\',\'da_khoa\') AND EXISTS (SELECT 1 FROM nguyen_vong nv WHERE nv.ho_so_id=hs.id AND nv.dot_id=?) ORDER BY ts.ho_ten,hs.id',array($context['period']['id'],$context['place']['id'],$context['period']['ky_thi_id'],$context['period']['id']));
}
function room_capacity($value){need(ctype_digit((string)$value)&&(float)$value>0&&(float)$value<=2147483647,'Thông báo sức chứa không hợp lệ. Nhập số nguyên lớn hơn 0.');return (int)$value;}
function room_auto_create(){
    $ctx=room_context(value('room_dot_id'),value('room_place_id'),true);
    $capacity=room_capacity(value('room_capacity'));$pending=0;foreach(room_candidates($ctx) as $c)if(!$c['phong_id']&&in_array($c['trang_thai'],array('da_duyet','da_khoa'))&&preg_match('/^'.preg_quote(strtoupper($ctx['place']['ma_dia_diem']),'/').'[0-9]{4}$/D',(string)$c['so_bao_danh']))$pending++;
    $free=0;foreach(room_operating_rooms($ctx['place']['id']) as $r)$free+=max(0,$r['suc_chua']-$r['students']);
    $count=(int)ceil(max(0,$pending-$free)/$capacity);need($count>0,'Các phòng hiện có đã đủ chỗ hoặc chưa có thí sinh đã được cấp SBD đúng địa điểm để phân phòng.');
    $next=one('SELECT GREATEST(COALESCE((SELECT MAX(id) FROM phong_thi),0),COALESCE((SELECT MAX(phong_id) FROM phong_thi_nhat_ky),0)) AS n');$id=(int)$next['n'];$sequence=1;
    for($i=0;$i<$count;$i++){
        do{$name='Phòng '.str_pad($sequence++,3,'0',STR_PAD_LEFT);}while(one('SELECT id FROM phong_thi WHERE dia_diem_id=? AND ten_phong=?',array($ctx['place']['id'],$name)));
        do{$code='P'.str_pad(++$id,6,'0',STR_PAD_LEFT);}while(one('SELECT phong_id FROM phong_thi_bo_sung WHERE ma_phong=?',array($code)));
        run_sql('INSERT INTO phong_thi (id,dia_diem_id,ten_phong,suc_chua) VALUES (?,?,?,?)',array($id,$ctx['place']['id'],$name,$capacity));run_sql('INSERT INTO phong_thi_bo_sung (phong_id,ma_phong) VALUES (?,?)',array($id,$code));
    }
    return array('count'=>$count,'context'=>$ctx);
}
function room_update(){
    $ctx=room_context(value('room_dot_id'),value('room_place_id'),true);$room=room_record(value('room_id'),$ctx);
    try{$capacity=room_capacity(value('room_capacity'));}catch(Exception $e){throw new Exception('Cập nhật thất bại. '.$e->getMessage());}
    need($capacity>=$room['students']&&$capacity>=$room['last_seat'],'Cập nhật thất bại. Sức chứa mới không được nhỏ hơn số thí sinh hoặc số ghế đang sử dụng.');
    need(preg_match('/^.{1,30}$/us',value('room_name')),'Tên phòng thực tế phải có từ 1 đến 30 ký tự.');
    need(!one('SELECT id FROM phong_thi WHERE dia_diem_id=? AND ten_phong=? AND id<>?',array($ctx['place']['id'],value('room_name'),$room['id'])),'Tên phòng đã tồn tại tại địa điểm này.');
    run_sql('UPDATE phong_thi SET ten_phong=?,suc_chua=? WHERE id=?',array(value('room_name'),$capacity,$room['id']));return $ctx;
}
function room_delete_reasons($room){
    $reasons=array();if($room['students'])$reasons[]='Phòng đã có thí sinh.';
    if(one('SELECT phong_id FROM phong_thi_can_bo WHERE phong_id=? LIMIT 1',array($room['id'])))$reasons[]='Phòng đã phân công cán bộ coi thi.';
    if(one('SELECT id FROM tui_bai_thi WHERE phong_id=? LIMIT 1',array($room['id'])))$reasons[]='Phòng đã có túi bài thi liên quan.';
    return $reasons;
}
function room_delete(){
    global $account;$ctx=room_context(value('room_dot_id'),value('room_place_id'),true);$room=room_record(value('room_id'),$ctx);
    need(value('room_confirmed')==='1','Vui lòng xác nhận xóa phòng thi.');need(value('delete_reason')!=='','Vui lòng nhập lý do xóa');need(preg_match('/^.{1,500}$/us',value('delete_reason')),'Lý do xóa không được vượt quá 500 ký tự.');
    $reasons=room_delete_reasons($room);need(!$reasons,'Không thể xóa. Vui lòng chuyển cán bộ/thí sinh trước khi xóa. '.implode(' ',$reasons));
    run_sql('INSERT INTO phong_thi_nhat_ky (phong_id,dia_diem_id,ma_phong,ten_phong,user_id,ly_do) VALUES (?,?,?,?,?,?)',array($room['id'],$ctx['place']['id'],room_code($room),$room['ten_phong'],$account['id'],value('delete_reason')));
    run_sql('DELETE FROM phong_thi_bo_sung WHERE phong_id=?',array($room['id']));run_sql('DELETE FROM phong_thi WHERE id=?',array($room['id']));return $ctx;
}
function room_preview_signature($ctx){
    $maintenance=room_maintenance_map();
    $seats=rows('SELECT pp.* FROM phan_phong pp JOIN phong_thi p ON p.id=pp.phong_id WHERE p.dia_diem_id=? ORDER BY pp.phong_id,pp.so_ghe',array($ctx['place']['id']));
    $numbers=rows('SELECT id,so_bao_danh FROM ho_so WHERE ky_thi_id=? ORDER BY id',array($ctx['period']['ky_thi_id']));
    $papers=rows('SELECT b.ho_so_id,t.phong_id FROM bai_thi b JOIN tui_bai_thi t ON t.id=b.tui_id JOIN ho_so hs ON hs.id=b.ho_so_id WHERE hs.ky_thi_id=? ORDER BY b.id',array($ctx['period']['ky_thi_id']));
    return sha1(serialize(array('sbd-first-v2',room_list($ctx['place']['id']),$maintenance,room_candidates($ctx),$seats,$numbers,$papers,$ctx['settings'],$ctx['schools'],$ctx['period']['trang_thai'],$ctx['period']['exam_status'])));
}
function room_allocation_preview($ctx){
    global $account;
    $rooms=room_operating_rooms($ctx['place']['id']);$pending=array();$without_number=0;
    foreach(room_candidates($ctx) as $candidate)if(!$candidate['phong_id']&&in_array($candidate['trang_thai'],array('da_duyet','da_khoa'))){
        if(trim((string)$candidate['so_bao_danh'])===''){$without_number++;continue;}
        need(preg_match('/^'.preg_quote(strtoupper($ctx['place']['ma_dia_diem']),'/').'[0-9]{4}$/D',(string)$candidate['so_bao_danh']),'SBD '.$candidate['so_bao_danh'].' không đúng mã địa điểm + 4 chữ số. Cập nhật SBD trước khi phân phòng.');
        $duplicate=one('SELECT COUNT(*) AS n FROM ho_so WHERE ky_thi_id=? AND so_bao_danh=?',array($ctx['period']['ky_thi_id'],$candidate['so_bao_danh']));
        need((int)$duplicate['n']===1,'SBD bị trùng trong kỳ thi. Kiểm tra lại trước khi phân phòng.');
        $pending[]=$candidate;
    }
    need(count($pending)>0,'Không có thí sinh đã có SBD và chưa phân phòng. Vui lòng cấp SBD tại địa điểm thi trước.');
    usort($pending,'room_compare_candidate_sbd');
    $free=0;foreach($rooms as $room)$free+=max(0,$room['suc_chua']-$room['students']);
    need($free>=count($pending),'Tổng số thí sinh quá sức chứa. Cần thêm phòng thi');
    $occupied=array();foreach(rows('SELECT pp.phong_id,pp.so_ghe FROM phan_phong pp JOIN phong_thi p ON p.id=pp.phong_id WHERE p.dia_diem_id=?',array($ctx['place']['id'])) as $seat)$occupied[$seat['phong_id']][$seat['so_ghe']]=true;
    $paper_rooms=array();foreach(rows('SELECT b.ho_so_id,t.phong_id FROM bai_thi b JOIN tui_bai_thi t ON t.id=b.tui_id JOIN ho_so hs ON hs.id=b.ho_so_id WHERE hs.ky_thi_id=?',array($ctx['period']['ky_thi_id'])) as $paper)$paper_rooms[$paper['ho_so_id']][]=$paper['phong_id'];
    $plan=array();$ri=0;$seat=1;
    foreach($pending as $candidate){
        while($ri<count($rooms)){while($seat<=$rooms[$ri]['suc_chua']&&isset($occupied[$rooms[$ri]['id']][$seat]))$seat++;if($seat<=$rooms[$ri]['suc_chua'])break;$ri++;$seat=1;}
        need(isset($rooms[$ri]),'Tổng số thí sinh quá sức chứa. Cần thêm phòng thi');
        if(isset($paper_rooms[$candidate['id']]))foreach($paper_rooms[$candidate['id']] as $paper_room)need($paper_room==$rooms[$ri]['id'],'Hồ sơ '.$candidate['so_bao_danh'].' đã có bài thi ở phòng khác.');
        $plan[]=array('ho_so_id'=>$candidate['id'],'ho_ten'=>$candidate['ho_ten'],'truong'=>$candidate['ten_truong'],'phong_id'=>$rooms[$ri]['id'],'ma_phong'=>room_code($rooms[$ri]),'ten_phong'=>$rooms[$ri]['ten_phong'],'so_ghe'=>$seat++,'sbd'=>$candidate['so_bao_danh'],'new_sbd'=>false);
    }
    return array('token'=>sha1(uniqid(mt_rand(),true)),'user_id'=>$account['id'],'dot_id'=>$ctx['period']['id'],'place_id'=>$ctx['place']['id'],'time'=>time(),'signature'=>room_preview_signature($ctx),'plan'=>$plan,'without_number'=>$without_number);
}
function room_compare_candidate_sbd($a,$b){return strcmp($a['so_bao_danh'],$b['so_bao_danh']);}
function room_allocation_save($preview){
    global $account;$ctx=room_context(value('room_dot_id'),value('room_place_id'),true);
    need(is_array($preview)&&isset($preview['token'],$preview['plan']),'Không tìm thấy bản dự kiến. Vui lòng tạo lại.');
    need($preview['user_id']==$account['id']&&$preview['dot_id']==$ctx['period']['id']&&$preview['place_id']==$ctx['place']['id']&&$preview['token']===value('preview_token'),'Bản dự kiến không thuộc phiên hoặc địa điểm này.');
    need(time()-$preview['time']<=1800,'Bản dự kiến đã hết hạn. Vui lòng tạo lại.');
    need($preview['signature']===room_preview_signature($ctx),'Dữ liệu đã thay đổi. Vui lòng tạo lại bản dự kiến trước khi lưu.');
    foreach($preview['plan'] as $row)run_sql('INSERT INTO phan_phong (ho_so_id,phong_id,so_ghe) VALUES (?,?,?)',array($row['ho_so_id'],$row['phong_id'],$row['so_ghe']));
    return $ctx;
}
function room_subject_slots($settings,$subject){$slots=array();if(!empty($settings['schedule']))foreach($settings['schedule'] as $s)if($s['subject']==$subject)$slots[]=$s['date'].' '.$s['session'];return $slots;}
function room_staff_save(){
    $maintenance=room_maintenance_map();need(!isset($maintenance[value('room_id')]),'Phòng đang bảo trì, không thể phân công giám thị.');
    $ctx=room_context(value('room_dot_id'),value('room_place_id'),true);$room=room_record(value('room_id'),$ctx);$proposed=array();
    $input=isset($_POST['invigilators'])&&is_array($_POST['invigilators'])?$_POST['invigilators']:array();
    foreach($ctx['subjects'] as $subject){$id=$subject['mon_id'];$pair=isset($input[$id])&&is_array($input[$id])?$input[$id]:array();$main=isset($pair['chinh'])?(string)$pair['chinh']:'';$backup=isset($pair['du_phong'])?(string)$pair['du_phong']:'';if($main===''&&$backup==='')continue;need($main!==''&&$backup!=='','Chọn đầy đủ giám thị chính và cán bộ dự phòng cho môn '.$subject['ten_mon'].'.');need($main!==$backup,'Giám thị chính và cán bộ dự phòng phải khác nhau.');foreach(array('chinh'=>$main,'du_phong'=>$backup) as $role=>$user){need(ctype_digit($user)&&one('SELECT u.id FROM users u LEFT JOIN can_bo_ho_so cb ON cb.user_id=u.id WHERE u.id=? AND u.role IN (\'canbo\',\'thuky\',\'admin\',\'coithi\',\'chamthi\') AND (cb.trang_thai IS NULL OR cb.trang_thai=\'hoat_dong\') AND (cb.vai_tro IS NULL OR FIND_IN_SET(\'coi_thi\',cb.vai_tro)>0)',array($user)),'Cán bộ được chọn không hợp lệ.');$proposed[]=array('mon_id'=>$id,'user_id'=>$user,'vai_tro'=>$role,'slots'=>room_subject_slots($ctx['settings'],$id));}}
    $existing=rows('SELECT cb.*,cfg.dot_id,dd.ky_thi_id FROM phong_thi_can_bo cb JOIN phong_thi p ON p.id=cb.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id JOIN dia_diem_dot cfg ON cfg.dia_diem_id=dd.id WHERE cb.phong_id<>?',array($room['id']));$cache=array();
    foreach($proposed as $i=>$assignment){foreach($proposed as $j=>$other)if($i<$j&&$assignment['user_id']==$other['user_id'])need(!array_intersect($assignment['slots'],$other['slots']),'Một cán bộ không thể được phân công hai nhiệm vụ trùng buổi thi.');foreach($existing as $other)if($assignment['user_id']==$other['user_id']){if(!isset($cache[$other['dot_id']]))$cache[$other['dot_id']]=period_configuration($other['dot_id']);$slots=room_subject_slots($cache[$other['dot_id']],$other['mon_id']);need(!array_intersect($assignment['slots'],$slots),'Cán bộ đã được phân công tại phòng khác trong cùng buổi thi.');}}
    require_once dirname(__FILE__).'/marking_management.php';
    $marking_assignments=rows('SELECT dot_id,mon_id,user_id FROM cham_thi_phan_cong');
    foreach($proposed as $assignment)foreach($marking_assignments as $marking)if($assignment['user_id']==$marking['user_id']){if(!isset($cache[$marking['dot_id']]))$cache[$marking['dot_id']]=period_configuration($marking['dot_id']);need(!array_intersect($assignment['slots'],marking_slots($cache[$marking['dot_id']],$marking['mon_id'])),'Cán bộ đã có lịch chấm thi trong cùng buổi.');}
    run_sql('DELETE FROM phong_thi_can_bo WHERE phong_id=?',array($room['id']));foreach($proposed as $assignment)run_sql('INSERT INTO phong_thi_can_bo (phong_id,mon_id,user_id,vai_tro) VALUES (?,?,?,?)',array($room['id'],$assignment['mon_id'],$assignment['user_id'],$assignment['vai_tro']));return $ctx;
}
function room_schedule_context($dot_id,$write=false){
    global $staff;
    need(allowed($staff),'Chỉ cán bộ tuyển sinh/admin được quản lý lịch thi.');
    $period=location_period_context($dot_id,$write);
    $settings=period_configuration($period['id']);
    $subjects=rows('SELECT km.mon_id,m.ten_mon,km.he_so FROM ky_thi_mon km JOIN mon_thi m ON m.id=km.mon_id WHERE km.ky_thi_id=? ORDER BY km.mon_id',array($period['ky_thi_id']));
    if(!empty($settings['subjects'])){$chosen=array();foreach($subjects as $subject)if(isset($settings['subjects'][$subject['mon_id']])){$subject['he_so']=$settings['subjects'][$subject['mon_id']];$chosen[]=$subject;}$subjects=$chosen;}
    if($write){need($period['trang_thai']==='mo'&&!in_array($period['exam_status'],array('dang_thi','cham_thi','hoan_tat')),'Chỉ được sắp lịch khi đợt đang mở và kỳ thi chưa diễn ra.');need(count($subjects)>0,'Đợt tuyển sinh chưa thiết lập môn thi.');}
    return array('period'=>$period,'settings'=>$settings,'subjects'=>$subjects,'schools'=>array(),'place'=>array('id'=>0,'dot_id'=>$period['id']));
}
function room_schedule_invig_conflict_message($dot_id){
    $assigned=rows('SELECT d.ten_dia_diem,p.id AS phong_id,p.ten_phong,b.ma_phong,m.ten_mon,u.hoten,cb.vai_tro FROM phong_thi_can_bo cb JOIN phong_thi p ON p.id=cb.phong_id LEFT JOIN phong_thi_bo_sung b ON b.phong_id=p.id JOIN dia_diem_thi d ON d.id=p.dia_diem_id JOIN dia_diem_dot dd ON dd.dia_diem_id=d.id JOIN mon_thi m ON m.id=cb.mon_id JOIN users u ON u.id=cb.user_id WHERE dd.dot_id=? ORDER BY d.ten_dia_diem,p.id,cb.mon_id,cb.vai_tro',array($dot_id));
    if(!$assigned)return '';
    $groups=array();
    foreach($assigned as $row){
        $key=$row['phong_id'].'-'.$row['ten_mon'];
        if(!isset($groups[$key]))$groups[$key]=array('label'=>$row['ten_dia_diem'].' · '.room_code(array('id'=>$row['phong_id'],'ma_phong'=>$row['ma_phong'])).' ('.$row['ten_phong'].') · Môn '.$row['ten_mon'],'staff'=>array());
        $groups[$key]['staff'][]=$row['hoten'].' ('.($row['vai_tro']==='chinh'?'Giám thị chính':'Dự phòng').')';
    }
    $items=array();
    foreach(array_slice(array_values($groups),0,5) as $group)$items[]=$group['label'].': '.implode(', ',$group['staff']);
    $extra=count($groups)>5?' … và '.(count($groups)-5).' phòng/môn khác':'';
    return 'Gỡ phân công cán bộ coi thi của đợt trước khi thay đổi lịch thi để tránh trùng buổi. Hiện còn '.count($assigned).' lượt phân công tại '.count($groups).' phòng/môn: '.implode('; ',$items).$extra.'. Vào mục "Cán bộ & Phân công → Phân công coi thi" để gỡ.';
}
function room_schedule_save(){
    $ctx=room_schedule_context(value('room_dot_id'),true);$settings=$ctx['settings'];
    $conflict=room_schedule_invig_conflict_message($ctx['period']['id']);
    need($conflict==='',$conflict);
    $input=isset($_POST['subject_schedule'])&&is_array($_POST['subject_schedule'])?$_POST['subject_schedule']:array();$schedule=array();$seen=array();
    foreach($ctx['subjects'] as $subject){$id=$subject['mon_id'];need(isset($input[$id])&&is_array($input[$id]),'Thiếu lịch thi môn '.$subject['ten_mon'].'.');$row=$input[$id];need(isset($row['date'],$row['session']),'Lịch thi không hợp lệ.');period_valid_date($row['date'],'Ngày thi');need(in_array($row['session'],array('sang','chieu')),'Buổi thi không hợp lệ.');$slot=$row['date'].' '.$row['session'];need(!isset($seen[$slot]),'Hai môn thi không được xếp cùng một buổi.');$seen[$slot]=true;$schedule[]=array_merge(array('subject'=>(int)$id,'date'=>$row['date'],'session'=>$row['session']),room_slot_hours($row));}
    $settings['schedule']=$schedule;run_sql('INSERT INTO dot_cau_hinh (dot_id,cau_hinh) VALUES (?,?) ON DUPLICATE KEY UPDATE cau_hinh=VALUES(cau_hinh)',array($ctx['period']['id'],json_encode($settings)));return $ctx;
}

function room_slot_hours($row){
    $start=isset($row['start_time'])?trim($row['start_time']):'';$end=isset($row['end_time'])?trim($row['end_time']):'';
    need(($start==='')===($end===''),'Nhập đầy đủ giờ bắt đầu và kết thúc.');
    if($start!==''){need(preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/',$start)&&preg_match('/^(?:[01][0-9]|2[0-3]):[0-5][0-9]$/',$end)&&$start<$end,'Giờ bắt đầu/kết thúc không hợp lệ.');}
    return array('start_time'=>$start,'end_time'=>$end);
}
