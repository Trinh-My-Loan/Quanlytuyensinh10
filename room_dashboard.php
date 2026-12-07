<?php
require_once dirname(__FILE__).'/room_management.php';
function rd_get($key,$default=''){return isset($_GET[$key])&&is_scalar($_GET[$key])?trim((string)$_GET[$key]):$default;}
function rd_url($changes=array()){
    $query=array('panel'=>'phong');foreach(array('dot_id','dia_diem','room_status','room_q','room_page','room_per_page','room_tab') as $key)if(rd_get($key)!=='')$query[$key]=rd_get($key);
    foreach($changes as $key=>$value){if($value===null)unset($query[$key]);else $query[$key]=$value;}return 'trangchucanbo.php?'.http_build_query($query);
}
function rd_context(){
    global $staff;need(allowed($staff),'Chỉ cán bộ/admin được xem phòng thi.');
    $periods=rows("SELECT dt.* FROM dot_tuyen_sinh dt JOIN ky_thi kt ON kt.id=dt.ky_thi_id ORDER BY CASE WHEN dt.trang_thai IN ('mo','khoa') AND kt.trang_thai IN ('nhan_ho_so','khoa_ho_so') AND EXISTS (SELECT 1 FROM dia_diem_dot cfg WHERE cfg.dot_id=dt.id) THEN 0 ELSE 1 END,dt.id");
    $place=rd_get('dia_diem','0');need(ctype_digit($place),'Địa điểm thi không hợp lệ.');$linked=$place!=='0'?one('SELECT dot_id FROM dia_diem_dot WHERE dia_diem_id=?',array($place)):false;
    $id=rd_get('dot_id',$linked?(string)$linked['dot_id']:($periods?(string)$periods[0]['id']:'0'));need(ctype_digit($id),'Đợt tuyển sinh không hợp lệ.');$period=false;foreach($periods as $p)if($p['id']==$id)$period=$p;
    $places=$period?rows('SELECT dd.*,cfg.dot_id FROM dia_diem_thi dd LEFT JOIN dia_diem_dot cfg ON cfg.dia_diem_id=dd.id WHERE dd.ky_thi_id=? AND (cfg.dot_id=? OR cfg.dot_id IS NULL) ORDER BY dd.ten_dia_diem',array($period['ky_thi_id'],$id)):array();
    if($place!=='0'){$found=false;foreach($places as $p)if($p['id']==$place)$found=true;need($found,'Địa điểm không thuộc đợt tuyển sinh đang chọn.');}
    return array('id'=>$id,'period'=>$period,'periods'=>$periods,'place_id'=>$place,'places'=>$places);
}
function rd_rooms($context,$filtered=true){
    if(!$context['period'])return array();
    $sql="SELECT p.*,b.ma_phong,dd.ma_dia_diem,dd.ten_dia_diem,cfg.dot_id,(SELECT COUNT(*) FROM phan_phong pp WHERE pp.phong_id=p.id) AS students,(SELECT COUNT(DISTINCT cb.user_id) FROM phong_thi_can_bo cb WHERE cb.phong_id=p.id) AS staff_count,(SELECT GROUP_CONCAT(DISTINCT u.hoten ORDER BY u.hoten SEPARATOR ', ') FROM phong_thi_can_bo cb JOIN users u ON u.id=cb.user_id WHERE cb.phong_id=p.id) AS invigilators,(SELECT COUNT(*) FROM tui_bai_thi t WHERE t.phong_id=p.id) AS bag_count FROM phong_thi p JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id LEFT JOIN dia_diem_dot cfg ON cfg.dia_diem_id=dd.id LEFT JOIN phong_thi_bo_sung b ON b.phong_id=p.id WHERE dd.ky_thi_id=? AND (cfg.dot_id=? OR cfg.dot_id IS NULL)";
    $params=array($context['period']['ky_thi_id'],$context['id']);if((int)$context['place_id']>0){$sql.=' AND p.dia_diem_id=?';$params[]=$context['place_id'];}
    $maintenance=room_maintenance_map();$rooms=rows($sql.' ORDER BY dd.ten_dia_diem,p.id',$params);$result=array();foreach($rooms as $r){$r['status']=isset($maintenance[$r['id']])?'maintenance':($r['students']>=$r['suc_chua']?'full':((int)$r['students']===0?'empty':'partial'));
        if($filtered){$state=rd_get('room_status');if($state==='available'){if(!in_array($r['status'],array('empty','partial')))continue;}elseif($state!==''&&$state!=='all'&&$r['status']!==$state)continue;$q=rd_get('room_q');if($q!==''&&mb_stripos(room_code($r).' '.$r['ten_phong'],$q,0,'UTF-8')===false)continue;}$result[]=$r;
    }return $result;
}
function rd_statistics($rooms){$stats=array('rooms'=>count($rooms),'capacity'=>0,'students'=>0,'available'=>0);foreach($rooms as $r){$stats['capacity']+=(int)$r['suc_chua'];$stats['students']+=(int)$r['students'];if($r['status']!=='maintenance'&&$r['students']<$r['suc_chua'])$stats['available']++;}return $stats;}
function rd_candidate_statistics($context){
    $result=array('total'=>0,'pending'=>0,'sites'=>array());if(!$context['period'])return $result;
    foreach($context['places'] as $place){if((int)$context['place_id']>0&&$place['id']!=$context['place_id'])continue;$result['sites'][$place['id']]=array('name'=>$place['ten_dia_diem'],'total'=>0,'pending'=>0,'schools'=>array());}
    $schools=rows('SELECT ds.dia_diem_id,t.id,t.ten_truong FROM dia_diem_thcs ds JOIN truong t ON t.id=ds.truong_thcs_id WHERE ds.dot_id=?',array($context['id']));
    foreach($schools as $school)if(isset($result['sites'][$school['dia_diem_id']]))$result['sites'][$school['dia_diem_id']]['schools'][$school['ten_truong']]=0;
    $assigned=array();foreach(rows('SELECT DISTINCT pp.ho_so_id FROM phan_phong pp JOIN ho_so hs ON hs.id=pp.ho_so_id WHERE hs.ky_thi_id=?',array($context['period']['ky_thi_id'])) as $r)$assigned[$r['ho_so_id']]=true;
    $seen=array();foreach(lr_rows($context['period'],(int)$context['place_id']) as $candidate){if(isset($seen[$candidate['id']])||!isset($result['sites'][$candidate['place_id']]))continue;$seen[$candidate['id']]=true;$site=&$result['sites'][$candidate['place_id']];$site['total']++;$result['total']++;$school=$candidate['middle_school'];if(!isset($site['schools'][$school]))$site['schools'][$school]=0;$site['schools'][$school]++;if(!isset($assigned[$candidate['id']])){$site['pending']++;$result['pending']++;}unset($site);}
    return $result;
}
function rd_status_label($status){$labels=array('full'=>'Đã đủ','partial'=>'Còn chỗ','empty'=>'Còn chỗ','maintenance'=>'Bảo trì');return isset($labels[$status])?$labels[$status]:'Còn chỗ';}
function rd_operating_status($id,$status,$context){
    need(in_array($status,array('ready','maintenance')),'Trạng thái vận hành không hợp lệ.');if(!room_maintenance_ready()){need($status==='ready','Cần chạy database/phong_thi_van_hanh.sql để quản lý phòng bảo trì.');return;}
    $room=room_record($id,$context);if($status==='maintenance')need(!room_delete_reasons($room),'Phòng đã có thí sinh, giám thị hoặc túi bài thi. Gỡ các phân công trước khi chuyển sang bảo trì.');
    run_sql('INSERT INTO phong_thi_van_hanh (phong_id,trang_thai) VALUES (?,?) ON DUPLICATE KEY UPDATE trang_thai=VALUES(trang_thai)',array($id,$status));
}
function rd_update_room(){$context=room_update();rd_operating_status(value('room_id'),value('room_operating_status','ready'),$context);return $context;}
function rd_write_reasons($context){
    $reasons=array();
    if(!location_is_operating($context['place']['id']))$reasons[]='Địa điểm đang tạm ngưng hoặc bảo trì.';
    if($context['place']['dot_id']!=$context['period']['id'])$reasons[]='Địa điểm chưa được gắn vào đợt tuyển sinh.';
    if(count($context['schools'])!==2)$reasons[]='Địa điểm cần có đúng hai trường THCS.';
    if(!in_array($context['period']['trang_thai'],array('mo','khoa')))$reasons[]='Đợt đã xét tuyển hoặc công bố kết quả.';
    if(in_array($context['period']['exam_status'],array('dang_thi','cham_thi','hoan_tat')))$reasons[]='Đợt đã bước vào tổ chức thi, chấm thi hoặc hoàn tất.';
    if(!count($context['subjects']))$reasons[]='Đợt chưa có danh sách môn thi.';
    elseif(!room_schedule_complete($context['subjects'],$context['settings']))$reasons[]='Chưa có đủ lịch thi cho các môn. Vào Lịch thi & Lịch công tác để sắp lịch.';
    return $reasons;
}
function rd_can_write($context){return count(rd_write_reasons($context))===0;}
function rd_create_room(){
    $context=room_context(value('room_dot_id'),value('room_place_id'),true);$capacity=room_capacity(value('room_capacity'));need(preg_match('/^.{1,30}$/us',value('room_name')),'Tên phòng phải có từ 1 đến 30 ký tự.');need(!one('SELECT id FROM phong_thi WHERE dia_diem_id=? AND ten_phong=?',array($context['place']['id'],value('room_name'))),'Tên phòng đã tồn tại tại địa điểm này.');
    $last=one('SELECT GREATEST(COALESCE((SELECT MAX(id) FROM phong_thi),0),COALESCE((SELECT MAX(phong_id) FROM phong_thi_nhat_ky),0)) AS n');$id=(int)$last['n'];do{$code='P'.str_pad(++$id,6,'0',STR_PAD_LEFT);}while(one('SELECT phong_id FROM phong_thi_bo_sung WHERE ma_phong=?',array($code)));
    run_sql('INSERT INTO phong_thi (id,dia_diem_id,ten_phong,suc_chua) VALUES (?,?,?,?)',array($id,$context['place']['id'],value('room_name'),$capacity));run_sql('INSERT INTO phong_thi_bo_sung (phong_id,ma_phong) VALUES (?,?)',array($id,$code));rd_operating_status($id,value('room_operating_status','ready'),$context);return $context;
}
function rd_export(){
    $context=rd_context();$rooms=rd_rooms($context);$labels=array('full'=>'Đã đủ','empty'=>'Còn chỗ','partial'=>'Còn chỗ','maintenance'=>'Bảo trì');header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="danh-sach-phong-thi.csv"');echo "\xEF\xBB\xBF";$out=fopen('php://output','w');fputcsv($out,array('Mã phòng','Tên phòng','Địa điểm thi','Sức chứa','Thí sinh đã xếp','Giám thị phụ trách','Trạng thái'));foreach($rooms as $r){$line=array(room_code($r),$r['ten_phong'],$r['ten_dia_diem'],$r['suc_chua'],$r['students'],$r['invigilators'],$labels[$r['status']]);foreach($line as $i=>$value)if(preg_match('/^[=+@\-\t\r]/',(string)$value))$line[$i]="'".$value;fputcsv($out,$line);}fclose($out);exit;
}
