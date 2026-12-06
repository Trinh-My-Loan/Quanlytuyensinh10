<?php
function sh_enroll_period_schools($school_ids,$dot_id){
 sh_guard();if(!$school_ids||$dot_id==='')return;
 need(ctype_digit((string)$dot_id),'Đợt tuyển sinh không hợp lệ.');
 $period=one('SELECT * FROM dot_tuyen_sinh WHERE id=? FOR UPDATE',array($dot_id));need($period&&$period['trang_thai']==='mo','Chỉ thêm trường tham gia vào đợt tuyển sinh đang mở.');
 $row=one('SELECT cau_hinh FROM dot_cau_hinh WHERE dot_id=? FOR UPDATE',array($dot_id));$config=$row?json_decode($row['cau_hinh'],true):array();
 // An empty allow-list already permits all THCS; keep that existing meaning.
 if(empty($config['schools']))return;
 foreach($school_ids as $id){need(one("SELECT id FROM truong WHERE id=? AND cap_hoc='THCS'",array($id)),'Trường tham gia phải là THCS.');if(!in_array((int)$id,$config['schools']))$config['schools'][]=(int)$id;}
 run_sql('UPDATE dot_cau_hinh SET cau_hinh=? WHERE dot_id=?',array(json_encode($config),$dot_id));
}
