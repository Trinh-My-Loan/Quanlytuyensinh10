<?php
require_once dirname(__FILE__).'/marking_management.php';
function marking_bag_record($ctx,$bag_id){
    need(ctype_digit((string)$bag_id),'Mã túi bài thi không hợp lệ.');
    $bag=one('SELECT t.*,m.ten_mon,p.ten_phong,dd.ten_dia_diem,(SELECT COUNT(*) FROM bai_thi b WHERE b.tui_id=t.id) AS papers,(SELECT COUNT(*) FROM diem_thi d JOIN bai_thi b ON b.id=d.bai_thi_id WHERE b.tui_id=t.id AND d.diem IS NOT NULL) AS scores FROM tui_bai_thi t JOIN mon_thi m ON m.id=t.mon_id JOIN phong_thi p ON p.id=t.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id WHERE t.id=? AND p.dia_diem_id=? AND dd.ky_thi_id=?',array($bag_id,$ctx['place']['id'],$ctx['period']['ky_thi_id']));
    need($bag,'Túi bài thi không thuộc địa điểm hoặc kỳ thi đang chọn.');$valid=false;foreach($ctx['subjects'] as $subject)if($subject['mon_id']==$bag['mon_id'])$valid=true;need($valid,'Môn của túi không thuộc danh sách môn thi của đợt.');return $bag;
}
function marking_bag_change_allowed($bag){need(!in_array($bag['trang_thai'],array('dang_cham','da_cham'))&&!$bag['scores'],'Không thể sửa/xóa phân công của túi đã bắt đầu chấm hoặc đã có điểm.');}
function marking_remove_unused_groups($dot_id,$mon_id,$users){foreach($users as $user)if(!one('SELECT tui_id FROM cham_thi_tui WHERE dot_id=? AND mon_id=? AND user_id=? LIMIT 1',array($dot_id,$mon_id,$user)))run_sql('DELETE FROM cham_thi_phan_cong WHERE dot_id=? AND mon_id=? AND user_id=?',array($dot_id,$mon_id,$user));}
function marking_bag_save(){
    $ctx=marking_context(value('room_dot_id'),value('room_place_id'),true);$bag=marking_bag_record($ctx,value('marking_bag_id'));marking_bag_change_allowed($bag);
    need(!one('SELECT dot_id FROM cham_thi_tui WHERE tui_id=? AND dot_id<>? LIMIT 1',array($bag['id'],$ctx['period']['id'])),'Túi bài thi đã được phân công ở một đợt khác.');
    $users=isset($_POST['bag_examiners'])&&is_array($_POST['bag_examiners'])?array_values($_POST['bag_examiners']):array();need(count($users)>0,'Chọn ít nhất một cán bộ chấm túi bài thi. Dùng chức năng Xóa nếu muốn gỡ phân công.');
    foreach($users as $user)need(is_scalar($user)&&ctype_digit((string)$user),'Cán bộ chấm thi không hợp lệ.');need(count($users)===count(array_unique($users)),'Không được chọn trùng cán bộ.');
    $old=rows('SELECT user_id FROM cham_thi_tui WHERE dot_id=? AND tui_id=?',array($ctx['period']['id'],$bag['id']));$old_users=array();foreach($old as $row)$old_users[]=$row['user_id'];
    run_sql('DELETE FROM cham_thi_tui WHERE dot_id=? AND tui_id=?',array($ctx['period']['id'],$bag['id']));marking_remove_unused_groups($ctx['period']['id'],$bag['mon_id'],array_diff($old_users,$users));
    $groups=rows('SELECT mon_id,user_id FROM cham_thi_phan_cong WHERE dot_id=?',array($ctx['period']['id']));$input=array();foreach($groups as $row)$input[$row['mon_id']][]=$row['user_id'];foreach($users as $user){if(!isset($input[$bag['mon_id']]))$input[$bag['mon_id']]=array();if(!in_array($user,$input[$bag['mon_id']]))$input[$bag['mon_id']][]=$user;}
    $saved_post=$_POST;$_POST['examiners']=$input;
    try{marking_assignment_save();}catch(Exception $e){$_POST=$saved_post;throw $e;}$_POST=$saved_post;
    foreach($users as $user)run_sql('INSERT INTO cham_thi_tui (dot_id,tui_id,mon_id,user_id) VALUES (?,?,?,?)',array($ctx['period']['id'],$bag['id'],$bag['mon_id'],$user));return $ctx;
}
function marking_bag_delete(){
    $ctx=marking_context(value('room_dot_id'),value('room_place_id'),true);need(value('bag_confirmed')==='1','Vui lòng xác nhận xóa phân công túi.');$bag=marking_bag_record($ctx,value('marking_bag_id'));marking_bag_change_allowed($bag);
    $assigned=rows('SELECT user_id FROM cham_thi_tui WHERE dot_id=? AND tui_id=?',array($ctx['period']['id'],$bag['id']));need($assigned,'Túi bài thi chưa có phân công để xóa.');$users=array();foreach($assigned as $row)$users[]=$row['user_id'];
    run_sql('DELETE FROM cham_thi_tui WHERE dot_id=? AND tui_id=?',array($ctx['period']['id'],$bag['id']));marking_remove_unused_groups($ctx['period']['id'],$bag['mon_id'],$users);return $ctx;
}
function marking_subject_delete_allowed($dot_id,$subject){
    $bags=rows('SELECT DISTINCT t.id,t.ma_tui,t.trang_thai,(SELECT COUNT(*) FROM diem_thi d JOIN bai_thi b ON b.id=d.bai_thi_id WHERE b.tui_id=t.id AND d.diem IS NOT NULL) AS scores FROM cham_thi_tui ct JOIN tui_bai_thi t ON t.id=ct.tui_id WHERE ct.dot_id=? AND ct.mon_id=?',array($dot_id,$subject));foreach($bags as $bag)marking_bag_change_allowed($bag);
}
function planning_slot_text($slot){
    $text=date('d/m/Y',strtotime($slot['date'])).' · '.($slot['session']==='sang'?'Sáng':'Chiều');
    return $text.(!empty($slot['start_time'])&&!empty($slot['end_time'])?' · '.$slot['start_time'].'–'.$slot['end_time']:' · Chưa thiết lập giờ');
}
