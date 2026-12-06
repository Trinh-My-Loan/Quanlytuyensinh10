<?php
if(PHP_SAPI!=='cli'||getenv('QL_DATABASE_NAME')!=='ql_tuyensinh10_integration')exit("Use isolated integration database\n");
chdir(dirname(__FILE__).'/..');session_start();error_reporting(E_ALL);
set_error_handler(function($level,$message){throw new Exception($message);});
require 'db.php';
$user=$conn->query("SELECT id FROM users WHERE role='canbo' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$_SESSION['user_id']=$user['id'];$_SERVER['SCRIPT_NAME']='/HTML/trangchucanbo.php';$_SERVER['REQUEST_METHOD']='GET';require 'app.php';
require_once dirname(__FILE__).'/../room_management.php';require_once dirname(__FILE__).'/../planning_crud.php';
$checks=0;
function ps_check($condition,$message){global $checks;need($condition,$message);$checks++;}
function ps_reject($callback){$caught=false;try{call_user_func($callback);}catch(Exception $e){$caught=true;}ps_check($caught,'Invalid schedule accepted');}
$conn->beginTransaction();
try{
    $eid=one('SELECT MAX(id)+1 AS id FROM ky_thi')['id'];
    run_sql('INSERT INTO ky_thi VALUES (?,?,?,?,?,?)',array($eid,'SCHEDULE-TEST-'.$eid,'Schedule test','2026-2027','2027-06-01','nhan_ho_so'));
    $did=one('SELECT MAX(id)+1 AS id FROM dot_tuyen_sinh')['id'];
    run_sql("INSERT INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES (?,?,?,?,?,1,'mo')",array($did,$eid,'Schedule without sites','2027-01-01','2027-02-01'));
    $subjects=rows('SELECT id FROM mon_thi ORDER BY id LIMIT 2');need(count($subjects)===2,'Need two subjects');$weights=array();$slots=array();
    foreach($subjects as $i=>$subject){$id=$subject['id'];run_sql('INSERT INTO ky_thi_mon (ky_thi_id,mon_id,he_so) VALUES (?,?,1)',array($eid,$id));$weights[$id]=1;$slots[$id]=array('date'=>'2027-06-0'.($i+1),'session'=>'sang','start_time'=>'07:30','end_time'=>'09:30');}
    run_sql('INSERT INTO dot_cau_hinh (dot_id,cau_hinh) VALUES (?,?)',array($did,json_encode(array('subjects'=>$weights,'documents'=>array('hoc_ba'),'schedule'=>array()))));
    $context=room_schedule_context((string)$did);ps_check($context['place']['id']===0&&count($context['subjects'])===2,'Context requires site');
    $_GET=array('panel'=>'lichthi','dot_id'=>(string)$did);$_POST=array();
    ob_start();require 'room_management_ui.php';$html=ob_get_clean();
    ps_check(strpos($html,'name="subject_schedule[')!==false&&strpos($html,'Lưu lịch thi')!==false,'No editor without site');
    ps_check(strpos($html,'planning-readonly')===false,'Empty schedule defaulted to read-only');
    $_POST=array('room_dot_id'=>(string)$did,'subject_schedule'=>$slots);room_schedule_save();
    $saved=period_configuration($did);ps_check(count($saved['schedule'])===2&&$saved['documents']===array('hoc_ba'),'Schedule lost configuration');
    ps_check($saved['schedule'][0]['start_time']==='07:30','Hours not saved');
    $base=$_POST;$_POST['subject_schedule'][$subjects[1]['id']]['date']='2027-06-01';ps_reject('room_schedule_save');
    $_POST=$base;$_POST['subject_schedule'][$subjects[0]['id']]['end_time']='06:00';ps_reject('room_schedule_save');
    $_POST=$base;run_sql("UPDATE dot_tuyen_sinh SET trang_thai='khoa' WHERE id=?",array($did));ps_reject('room_schedule_save');run_sql("UPDATE dot_tuyen_sinh SET trang_thai='mo' WHERE id=?",array($did));
    $_POST=array('room_dot_id'=>(string)$did,'planning_resource'=>'student_schedule','planning_confirmed'=>'1','planning_subject'=>(string)$subjects[0]['id']);planning_delete_item();
    ps_check(count(period_configuration($did)['schedule'])===1,'Delete requires site');
    $conn->rollBack();echo "PASS $checks period schedule checks (rolled back)\n";
}catch(Exception $e){if($conn->inTransaction())$conn->rollBack();fwrite(STDERR,$e->getMessage()."\n");exit(1);}
