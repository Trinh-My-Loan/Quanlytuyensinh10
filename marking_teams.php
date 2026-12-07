<?php
require_once dirname(__FILE__).'/staff_management.php';
function mt_subject_name($name){return str_replace(array('Ngoại Ngữ','Ngoại ngữ','Ngữ Văn','Ngữ văn'),array('Tiếng Anh','Tiếng Anh','Văn','Văn'),$name);}
function mt_teachers($subject){$out=array();foreach(staff_people() as $p)if($p['mon_id']==$subject&&$p['trang_thai']==='hoat_dong'&&in_array('cham_thi',explode(',',$p['vai_tro'])))$out[]=$p;return $out;}
function mt_bindings($dot,$subject){return rows('SELECT b.*,dd.ten_dia_diem FROM cham_thi_to_diem b JOIN dia_diem_thi dd ON dd.id=b.dia_diem_id WHERE b.dot_id=? AND b.mon_id=? ORDER BY b.dia_diem_id,b.ten_to',array($dot,$subject));}
function mt_save(){
 global $staff;need(allowed($staff),'Không có quyền phân công chấm thi.');
 $ctx=marking_context(value('room_dot_id'),value('room_place_id'),true);$subject=value('subject_id');
 $users=isset($_POST['marker_ids'])&&is_array($_POST['marker_ids'])?$_POST['marker_ids']:array();
 foreach($users as $uid)need(is_scalar($uid)&&ctype_digit((string)$uid),'Cán bộ không hợp lệ.');
 need(count($users)===8&&count(array_unique(array_map('intval',$users)))===8,'Mỗi tổ chấm phải có đúng 8 giáo viên khác nhau.');
 $team=value('ten_to');need(preg_match('/^.{1,100}$/us',$team),'Tên tổ chấm không hợp lệ.');
 $binding=one('SELECT * FROM cham_thi_to_diem WHERE dot_id=? AND mon_id=? AND ten_to=? FOR UPDATE',array($ctx['period']['id'],$subject,$team));
 need(!$binding||$binding['dia_diem_id']==$ctx['place']['id'],'Tổ chấm đã được gắn với địa điểm khác.');
 staff_manage_action('staff_mark');
 run_sql('INSERT INTO cham_thi_to_diem(dot_id,mon_id,ten_to,dia_diem_id) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE dia_diem_id=VALUES(dia_diem_id)',array($ctx['period']['id'],$subject,$team,$ctx['place']['id']));
}
