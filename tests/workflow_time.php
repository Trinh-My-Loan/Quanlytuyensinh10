<?php
require dirname(__FILE__).'/../db.php';
$test_user=$conn->query("SELECT id FROM users WHERE role='canbo' ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if(!$test_user)die("No staff fixture available.\n");
session_start();$_SESSION['user_id']=$test_user['id'];$_GET=array('panel'=>'thoigian');$_SERVER['SCRIPT_NAME']='/HTML/trangchucanbo.php';$_SERVER['REQUEST_METHOD']='GET';
require dirname(__FILE__).'/../app.php';
function wt_assert($ok,$message){if(!$ok)throw new Exception($message);}
$dot=one('SELECT id FROM dot_tuyen_sinh ORDER BY id LIMIT 1');wt_assert($dot,'Missing period fixture.');
$conn->beginTransaction();
try{
    $before=one('SELECT revision FROM workflow_time_config WHERE dot_id=?',array($dot['id']));$version=$before?(int)$before['revision']:0;
    $_POST=array('time_dot'=>(string)$dot['id'],'time_revision'=>(string)$version,'windows'=>array());$stamp=strtotime('2027-01-01T08:00');
    foreach(wt_stages() as $key=>$label){$_POST['windows'][$key]=array('start'=>date('Y-m-d\TH:i',$stamp),'end'=>date('Y-m-d\TH:i',$stamp+3600),'note'=>'Test rollback '.$key);$stamp+=7200;}
    $_POST['windows']['wishes']['locked']='1';
    wt_save();$saved=wt_read($dot['id']);wt_assert(count($saved)===7,'All seven stages must be saved.');
    wt_assert($saved['scores']['note']==='Test rollback scores','Saved configuration differs.');
    $log=one('SELECT COUNT(*) AS n FROM workflow_time_log WHERE dot_id=?',array($dot['id']));wt_assert($log['n']>=6,'Audit entries missing.');
    $rejected=false;try{wt_save();}catch(Exception $e){$rejected=true;}wt_assert($rejected,'Stale version must be rejected.');
    $_POST['time_revision']=(string)($version+1);$_POST['windows']['profile']['start']=$_POST['windows']['wishes']['start'];$rejected=false;try{wt_save();}catch(Exception $e){$rejected=true;}wt_assert($rejected,'Overlapping stages must be rejected.');
    $_POST['time_stage']='appeals';$_POST['windows']=array('appeals'=>$saved['appeals']);$_POST['windows']['appeals']['note']='Changed appeals only';wt_save();$partial=wt_read($dot['id']);wt_assert($partial['appeals']['note']==='Changed appeals only','Appeals stage must save independently.');foreach($saved as $key=>$row)if($key!=='appeals')wt_assert($partial[$key]===$row,'Other stages must remain unchanged.');
    $rejected=false;try{wt_date('2026-02-30T08:00');}catch(Exception $e){$rejected=true;}wt_assert($rejected,'Invalid calendar date must be rejected.');
    wt_assert(wt_status(array('start'=>'2027-01-01T00:00','end'=>'2027-01-02T00:00','locked'=>true))==='Đã khóa lịch','Manual lock status incorrect.');
    $account['role']='thuky';$rejected=false;try{wt_save();}catch(Exception $e){$rejected=true;}wt_assert($rejected,'Unauthorized role must not save.');
    $conn->rollBack();echo "PASS six-stage save, audit, revision conflict, chronology, dates and permissions. All writes rolled back.\n";
}catch(Exception $e){$conn->rollBack();throw $e;}
