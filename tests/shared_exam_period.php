<?php
if(PHP_SAPI!=='cli'||getenv('QL_DATABASE_NAME')!=='ql_tuyensinh10_integration')exit("Use isolated integration database\n");
chdir(dirname(__FILE__).'/..');session_start();error_reporting(E_ALL);set_error_handler(function($level,$message){throw new Exception($message);});require 'db.php';
$u=$conn->query("SELECT id FROM users WHERE role='canbo' LIMIT 1")->fetch(PDO::FETCH_ASSOC);$_SESSION['user_id']=$u['id'];$_SERVER['SCRIPT_NAME']='/HTML/trangchucanbo.php';$_SERVER['REQUEST_METHOD']='GET';require 'app.php';require_once dirname(__FILE__).'/../room_dashboard.php';
$checks=0;function se_check($ok,$message){global $checks;need($ok,$message);$checks++;}
$conn->beginTransaction();
try{
    $eid=one('SELECT MAX(id)+1 AS id FROM ky_thi')['id'];run_sql('INSERT INTO ky_thi VALUES (?,?,?,?,?,?)',array($eid,'SHARED-TEST-'.$eid,'Shared exam test','2026-2027','2027-06-01','cham_thi'));
    $did=one('SELECT MAX(id)+1 AS id FROM dot_tuyen_sinh')['id'];foreach(array($did,$did+1) as $id)run_sql("INSERT INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES (?,?,?,?,?,1,'mo')",array($id,$eid,'Shared period '.$id,date('Y-m-d',strtotime('-1 day')),date('Y-m-d',strtotime('+30 days'))));
    $subject=one('SELECT id FROM mon_thi ORDER BY id LIMIT 1')['id'];run_sql('INSERT INTO ky_thi_mon (ky_thi_id,mon_id,he_so) VALUES (?,?,1)',array($eid,$subject));
    $settings=array('subjects'=>array($subject=>1),'schedule'=>array(array('subject'=>(int)$subject,'date'=>'2027-06-01','session'=>'sang')));run_sql('INSERT INTO dot_cau_hinh (dot_id,cau_hinh) VALUES (?,?)',array($did,json_encode($settings)));
    se_check(location_period_context((string)$did)['exam_status']==='nhan_ho_so','New shared period inherited exam phase');
    $host=one("SELECT id FROM truong WHERE cap_hoc='THPT' LIMIT 1")['id'];$schools=rows("SELECT id FROM truong WHERE cap_hoc='THCS' ORDER BY id LIMIT 2");
    $_POST=array('location_dot_id'=>(string)$did,'location_id'=>'','location_confirmed'=>'1','host_school'=>(string)$host,'location_address'=>'Shared exam site','middle_schools'=>array((string)$schools[0]['id'],(string)$schools[1]['id']));$site=location_save();
    $context=room_context((string)$did,(string)$site['id']);se_check(rd_can_write($context),'New site cannot create rooms');
    $_POST=array('room_dot_id'=>(string)$did,'room_place_id'=>(string)$site['id'],'room_name'=>'New shared room','room_capacity'=>'24','room_operating_status'=>'ready');rd_create_room();
    $room=one('SELECT id FROM phong_thi WHERE dia_diem_id=?',array($site['id']));se_check($room!==false,'Room not created');
    $bag=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM tui_bai_thi')['id'];run_sql("INSERT INTO tui_bai_thi (id,ma_tui,phong_id,mon_id,trang_thai) VALUES (?,?,?,?,'chua_cap')",array($bag,'SHARED-BAG-'.$bag,$room['id'],$subject));
    $context=room_context((string)$did,(string)$site['id']);se_check($context['period']['exam_status']==='cham_thi'&&!rd_can_write($context),'Started period lost phase protection');
    se_check(one('SELECT trang_thai FROM ky_thi WHERE id=?',array($eid))['trang_thai']==='cham_thi','Shared exam status changed');
    $conn->rollBack();echo "PASS $checks shared exam period checks (rolled back)\n";
}catch(Exception $e){if($conn->inTransaction())$conn->rollBack();fwrite(STDERR,$e->getMessage()."\n");exit(1);}
