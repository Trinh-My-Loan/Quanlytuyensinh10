<?php
if(getenv('QL_DATABASE_NAME')!=='ql_tuyensinh10_integration')exit("Use the integration database only.\n");
require dirname(__FILE__).'/../db.php';
function rows($sql,$params=array()){global $conn;$s=$conn->prepare($sql);$s->execute($params);return $s->fetchAll(PDO::FETCH_ASSOC);}
function one($sql,$params=array()){$r=rows($sql,$params);return $r?$r[0]:false;}
function run_sql($sql,$params=array()){global $conn;$s=$conn->prepare($sql);$s->execute($params);return $s;}
function value($key){return isset($_POST[$key])?trim((string)$_POST[$key]):'';}
function need($ok,$message){if(!$ok)throw new Exception($message);}
function allowed($roles){global $account;return in_array($account['role'],$roles);}
require dirname(__FILE__).'/../candidate_actions.php';
function rejected($data,$expected){$_POST=$data;try{candidate_action('candidate_appeal');}catch(Exception $e){need(strpos($e->getMessage(),$expected)!==false,'Wrong rejection: '.$e->getMessage());return;}throw new Exception('Expected rejection');}
$conn->beginTransaction();
try{
    $fixture=one("SELECT b.id AS exam_id,hs.id AS profile_id,hs.ky_thi_id,u.id AS user_id,u.role FROM bai_thi b JOIN ho_so hs ON hs.id=b.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN users u ON u.id=ts.user_id WHERE u.role='thisinh' ORDER BY b.id LIMIT 1");
    need($fixture,'No scored-exam fixture available');
    $period=one('SELECT id FROM dot_tuyen_sinh WHERE ky_thi_id=? ORDER BY id LIMIT 1',array($fixture['ky_thi_id']));need($period,'No matching period');
    $account=array('id'=>$fixture['user_id'],'role'=>'thisinh');$_SESSION=array();
    run_sql('UPDATE bai_thi SET vang_thi=0 WHERE id=?',array($fixture['exam_id']));
    run_sql("INSERT INTO diem_thi (bai_thi_id,diem,nguoi_nhap,nguon,cap_nhat_luc) VALUES (?,7,?,'thu_cong',NOW()) ON DUPLICATE KEY UPDATE diem=7",array($fixture['exam_id'],$fixture['user_id']));
    run_sql("INSERT INTO ket_qua_xet_tuyen (ho_so_id,dot_id,diem_xet_tuyen,trang_thai,da_cong_bo) VALUES (?,?,21,'khong_trung_tuyen',1) ON DUPLICATE KEY UPDATE trang_thai='khong_trung_tuyen',da_cong_bo=1",array($fixture['profile_id'],$period['id']));
    run_sql('DELETE FROM don_phuc_khao WHERE bai_thi_id=?',array($fixture['exam_id']));
    $data=array('ho_so_id'=>$fixture['profile_id'],'dot_id'=>$period['id'],'bai_thi_id'=>$fixture['exam_id'],'ly_do'=>str_repeat('ữ',200),'appeal_confirmed'=>'1');
    $invalid=$data;$invalid['appeal_confirmed']='0';rejected($invalid,'xác nhận');
    $invalid=$data;$invalid['ly_do']=str_repeat('ữ',201);rejected($invalid,'200 ký tự');
    $invalid=$data;$invalid['dot_id']='999999999';rejected($invalid,'không khớp');
    $invalid=$data;$invalid['ho_so_id']='999999999';rejected($invalid,'Không tìm thấy hồ sơ');
    run_sql('UPDATE ket_qua_xet_tuyen SET da_cong_bo=0 WHERE ho_so_id=? AND dot_id=?',array($fixture['profile_id'],$period['id']));rejected($data,'Chưa có kết quả công bố');
    run_sql('UPDATE ket_qua_xet_tuyen SET da_cong_bo=1 WHERE ho_so_id=? AND dot_id=?',array($fixture['profile_id'],$period['id']));
    $_POST=$data;candidate_action('candidate_appeal');
    $saved=one('SELECT ly_do,trang_thai FROM don_phuc_khao WHERE bai_thi_id=?',array($fixture['exam_id']));need($saved&&$saved['ly_do']===$data['ly_do']&&$saved['trang_thai']==='cho_tiep_nhan','Appeal not saved correctly');
    need(isset($_SESSION['candidate_appeal_success']),'Completion flash missing');
    rejected($data,'đã đăng ký');
    echo "PASS: confirmation, Unicode limit, period/ownership, publication, persisted appeal, duplicate prevention\n";
}catch(Exception $error){$conn->rollBack();throw $error;}
$conn->rollBack();echo "All database changes rolled back.\n";
