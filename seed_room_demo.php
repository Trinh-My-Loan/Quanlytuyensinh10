<?php
// CLI-only, additive demo data for manually exercising room CRUD.
if(PHP_SAPI!=='cli'){header('HTTP/1.1 403 Forbidden');exit;}
chdir(dirname(__FILE__));require 'db.php';
function demo_room_one($sql,$args=array()){global $conn;$s=$conn->prepare($sql);$s->execute($args);return $s->fetch(PDO::FETCH_ASSOC);}
$actor=demo_room_one('SELECT id FROM users WHERE role=\'canbo\' LIMIT 1');session_id('room-demo-seed');$_SESSION=array('user_id'=>$actor['id'],'csrf'=>'room-demo');$_SERVER['SCRIPT_NAME']='/HTML/trangchucanbo.php';$_SERVER['REQUEST_METHOD']='GET';require 'app.php';require 'room_management.php';
$existing=one('SELECT kt.id AS exam_id,dt.id AS dot_id,dd.dia_diem_id AS place_id FROM ky_thi kt JOIN dot_tuyen_sinh dt ON dt.ky_thi_id=kt.id JOIN dia_diem_dot dd ON dd.dot_id=dt.id WHERE kt.ma_ky_thi=\'DEMO-PHONG-CRUD\' LIMIT 1');
if($existing){echo json_encode($existing).PHP_EOL;exit;}
$conn->beginTransaction();
try{
 rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');
 need(!one('SELECT id FROM ky_thi WHERE ma_ky_thi=\'DEMO-PHONG-CRUD\''),'Demo exam already exists without complete setup.');
 $next=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM ky_thi');$exam_id=(int)$next['id'];$year=(int)date('Y');
 run_sql('INSERT INTO ky_thi (id,ma_ky_thi,ten_ky_thi,nam_hoc,ngay_thi,trang_thai) VALUES (?,?,?,?,?,?)',array($exam_id,'DEMO-PHONG-CRUD','DEMO - Kiểm thử quản lý phòng thi',$year.'-'.($year+1),date('Y-m-d',strtotime('+60 days')),'nhan_ho_so'));
 $next=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM dot_tuyen_sinh');$dot_id=(int)$next['id'];run_sql('INSERT INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES (?,?,?,?,?,?,?)',array($dot_id,$exam_id,'DEMO - Thêm, cập nhật, xóa phòng thi',date('Y-m-d',strtotime('-1 day')),date('Y-m-d',strtotime('+30 days')),1,'mo'));
 $subjects=rows('SELECT id FROM mon_thi ORDER BY id LIMIT 3');need(count($subjects)>0,'No subjects available.');$schedule=array();$weights=array();foreach($subjects as $i=>$subject){run_sql('INSERT INTO ky_thi_mon (ky_thi_id,mon_id,he_so) VALUES (?,?,?)',array($exam_id,$subject['id'],1));$weights[$subject['id']]=1;$schedule[]=array('subject'=>(int)$subject['id'],'date'=>date('Y-m-d',strtotime('+'.(60+$i).' days')),'session'=>'sang');}
 $schools=rows('SELECT id FROM truong WHERE cap_hoc=\'THCS\' ORDER BY id LIMIT 2');$host=one('SELECT id FROM truong WHERE cap_hoc=\'THPT\' ORDER BY id LIMIT 1');need(count($schools)===2&&$host,'Need two THCS and one THPT.');
 $settings=array('subjects'=>$weights,'schedule'=>$schedule,'max_wishes'=>3,'schools'=>array((int)$schools[0]['id'],(int)$schools[1]['id']),'documents'=>array());run_sql('INSERT INTO dot_cau_hinh (dot_id,cau_hinh) VALUES (?,?)',array($dot_id,json_encode($settings)));
 $_POST=array('location_dot_id'=>(string)$dot_id,'location_id'=>'','location_confirmed'=>'1','host_school'=>(string)$host['id'],'location_address'=>'Địa điểm DEMO kiểm thử phòng thi','middle_schools'=>array((string)$schools[0]['id'],(string)$schools[1]['id']));$location=location_save();
 run_sql('INSERT INTO chi_tieu (dot_id,truong_id,so_luong,diem_chuan_nv1,diem_chuan_nv2,diem_chuan_nv3) VALUES (?,?,?,?,?,?)',array($dot_id,$host['id'],100,0,0,0));
 $ts=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM thi_sinh');$hs=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM ho_so');$nv=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM nguyen_vong');
 for($i=0;$i<12;$i++){$tid=$ts['id']+$i;$hid=$hs['id']+$i;run_sql('INSERT INTO thi_sinh (id,ma_hoc_sinh,ho_ten,ngay_sinh,so_dinh_danh,lop,truong_thcs_id) VALUES (?,?,?,?,?,?,?)',array($tid,'DEMO_ROOM_'.$tid,'Thí sinh DEMO phòng thi '.str_pad($i+1,2,'0',STR_PAD_LEFT),'2011-01-01',(string)(600000000000+$tid),'9A1',$schools[$i%2]['id']));run_sql('INSERT INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,trang_thai) VALUES (?,?,?,?,?)',array($hid,$tid,$exam_id,$i===0?'':'DEMO'.str_pad($i+1,4,'0',STR_PAD_LEFT),'da_duyet'));run_sql('INSERT INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (?,?,?,?,?)',array($nv['id']+$i,$hid,$dot_id,$host['id'],1));}
 $conn->commit();echo json_encode(array('exam_id'=>$exam_id,'dot_id'=>$dot_id,'place_id'=>$location['id'],'candidates'=>12)).PHP_EOL;
}catch(Exception $e){if($conn->inTransaction())$conn->rollBack();fwrite(STDERR,$e->getMessage().PHP_EOL);exit(1);}
