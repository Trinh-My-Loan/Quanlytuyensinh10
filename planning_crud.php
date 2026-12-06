<?php
require_once dirname(__FILE__).'/marking_management.php';
function planning_delete_item(){
    need(value('planning_confirmed')==='1','Vui lòng xác nhận trước khi xóa.');
    $resource=value('planning_resource');need(in_array($resource,array('student_schedule','invig_assignments','marking_schedule','marking_assignments')),'Loại dữ liệu lịch/phân công không hợp lệ.');
    $marking=in_array($resource,array('marking_schedule','marking_assignments'));
    $ctx=$resource==='student_schedule'?room_schedule_context(value('room_dot_id'),true):($marking?marking_context(value('room_dot_id'),value('room_place_id'),true):room_context(value('room_dot_id'),value('room_place_id'),true,false));
    need(ctype_digit(value('planning_subject')),'Vui lòng chọn môn thi cần xóa.');$subject=(int)value('planning_subject');$valid=false;foreach($ctx['subjects'] as $s)if($s['mon_id']==$subject)$valid=true;need($valid,'Môn thi không thuộc đợt tuyển sinh.');
    if($resource==='invig_assignments'){
        $room=room_record(value('room_id'),$ctx);need(one('SELECT user_id FROM phong_thi_can_bo WHERE phong_id=? AND mon_id=? LIMIT 1',array($room['id'],$subject)),'Phòng này chưa có phân công cho môn đã chọn.');
        $target_user=value('planning_user');if($target_user!==''){need(ctype_digit($target_user),'Cán bộ cần xóa không hợp lệ.');need(one('SELECT user_id FROM phong_thi_can_bo WHERE phong_id=? AND mon_id=? AND user_id=?',array($room['id'],$subject,$target_user)),'Cán bộ không thuộc phân công của phòng và môn đã chọn.');run_sql('DELETE FROM phong_thi_can_bo WHERE phong_id=? AND mon_id=? AND user_id=?',array($room['id'],$subject,$target_user));}else run_sql('DELETE FROM phong_thi_can_bo WHERE phong_id=? AND mon_id=?',array($room['id'],$subject));
    }elseif($resource==='marking_assignments'){
        require_once dirname(__FILE__).'/marking_bags.php';marking_subject_delete_allowed($ctx['period']['id'],$subject);
        need(one('SELECT user_id FROM cham_thi_phan_cong WHERE dot_id=? AND mon_id=? LIMIT 1',array($ctx['period']['id'],$subject)),'Môn này chưa có phân công chấm thi.');
        run_sql('DELETE FROM cham_thi_phan_cong WHERE dot_id=? AND mon_id=?',array($ctx['period']['id'],$subject));
    }else{
        $settings=$ctx['settings'];$key=$resource==='student_schedule'?'schedule':'marking_schedule';$remaining=array();$found=false;
        if(!empty($settings[$key]))foreach($settings[$key] as $slot){if($slot['subject']==$subject)$found=true;else $remaining[]=$slot;}need($found,'Không có lịch của môn đã chọn để xóa.');
        if($resource==='student_schedule'){
            need(!one('SELECT cb.phong_id FROM phong_thi_can_bo cb JOIN phong_thi p ON p.id=cb.phong_id JOIN dia_diem_dot cfg ON cfg.dia_diem_id=p.dia_diem_id WHERE cfg.dot_id=? AND cb.mon_id=? LIMIT 1',array($ctx['period']['id'],$subject)),'Không thể xóa lịch thi khi môn đã có phân công coi thi. Hãy xóa phân công liên quan trước.');
            need(!marking_slots($settings,$subject),'Không thể xóa lịch thi khi môn đã có lịch chấm thi. Hãy xóa lịch chấm liên quan trước.');
        }else need(!one('SELECT user_id FROM cham_thi_phan_cong WHERE dot_id=? AND mon_id=? LIMIT 1',array($ctx['period']['id'],$subject)),'Không thể xóa lịch chấm khi môn đã có cán bộ được phân công. Hãy xóa phân công chấm thi trước.');
        $settings[$key]=$remaining;run_sql('UPDATE dot_cau_hinh SET cau_hinh=? WHERE dot_id=?',array(json_encode($settings),$ctx['period']['id']));
    }
    $modes=array('student_schedule'=>'schedule','invig_assignments'=>'assignments','marking_schedule'=>'marking_schedule','marking_assignments'=>'marking_assignments');
    return array('context'=>$ctx,'mode'=>$modes[$resource],'room_id'=>0);
}
