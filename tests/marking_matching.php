<?php
// Every test write is rolled back, including the matching records.
require dirname(__FILE__).'/../db.php';
$test_user=$conn->query("SELECT id FROM users WHERE role='thuky' ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if(!$test_user)die("No secretary fixture available.\n");
session_start();$_SESSION['user_id']=$test_user['id'];
$_SERVER['SCRIPT_NAME']='/HTML/trangchuthuky.php';$_SERVER['REQUEST_METHOD']='GET';
require dirname(__FILE__).'/../app.php';
require_once dirname(__FILE__).'/../marking_results.php';
function mm_test_assert($value,$message){if(!$value)throw new Exception($message);}
$test_bag=one("SELECT b.tui_id,hs.ky_thi_id FROM bai_thi b JOIN ho_so hs ON hs.id=b.ho_so_id JOIN diem_thi d ON d.bai_thi_id=b.id WHERE b.vang_thi=0 AND b.trang_thai_phach='da_cap' AND b.so_phach IS NOT NULL LIMIT 1");
mm_test_assert($test_bag,'No graded exam fixture available.');
$_GET=array('ky_thi'=>$test_bag['ky_thi_id'],'result_bag'=>$test_bag['tui_id']);
$conn->beginTransaction();
try{
    mm_match();$test_rows=mr_data();$test_matched=0;$test_expected=0;
    foreach($test_rows as $r){$eligible=$r['diem']!==null&&!$r['vang_thi']&&$r['so_phach']!==null&&$r['trang_thai_phach']==='da_cap';if($eligible)$test_expected++;if($r['matched'])$test_matched++;mm_test_assert((bool)$r['matched']===$eligible,'Incorrect matching eligibility.');}
    mm_test_assert($test_expected>0&&$test_matched===$test_expected,'Incorrect matched count.');
    $test_log=rows('SELECT * FROM ghep_phach WHERE bai_thi_id IN (SELECT id FROM bai_thi WHERE tui_id=?) ORDER BY bai_thi_id',array($test_bag['tui_id']));
    mm_match();$test_log_again=rows('SELECT * FROM ghep_phach WHERE bai_thi_id IN (SELECT id FROM bai_thi WHERE tui_id=?) ORDER BY bai_thi_id',array($test_bag['tui_id']));
    mm_test_assert($test_log===$test_log_again,'Repeated matching must preserve existing records.');
    run_sql("UPDATE ghep_phach SET so_phach='STALE' WHERE bai_thi_id=?",array($test_log[0]['bai_thi_id']));
    foreach(mr_data() as $r)if($r['id']==$test_log[0]['bai_thi_id'])mm_test_assert(!$r['matched'],'Stale phach must not count as matched.');
    $test_role=$account['role'];$account['role']='thisinh';$test_denied=false;try{mm_match();}catch(Exception $e){$test_denied=true;}$account['role']=$test_role;mm_test_assert($test_denied,'Matching must require staff permission.');
    $conn->rollBack();echo "PASS persisted counts, eligibility, idempotency, stale phach and permissions. All writes rolled back.\n";
}catch(Exception $e){$conn->rollBack();throw $e;}
