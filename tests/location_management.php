<?php
// CLI only; database fixtures are always rolled back.
if(PHP_SAPI!=='cli'){header('HTTP/1.1 403 Forbidden');exit;}
chdir(dirname(__FILE__).'/..');error_reporting(E_ALL);
set_error_handler(function($l,$m){throw new Exception($m);});require 'db.php';
$u=$conn->query("SELECT id FROM users WHERE role='canbo' LIMIT 1")->fetch(PDO::FETCH_ASSOC);
session_id('location-tests');$_SESSION=array('user_id'=>$u['id'],'csrf'=>'test');$_SERVER['SCRIPT_NAME']='/HTML/trangchucanbo.php';$_SERVER['REQUEST_METHOD']='GET';require 'app.php';require_once dirname(__FILE__).'/../location_management.php';
function rejected_location($data,$message,$delete=false){$_POST=$data;$caught=false;try{if($delete)location_delete();else location_save();}catch(Exception $e){need(strpos($e->getMessage(),$message)!==false,'Unexpected error: '.$e->getMessage());$caught=true;}need($caught,'Invalid request accepted');}
$before=one('SELECT COUNT(*) AS n FROM dia_diem_thi');$checks=0;$conn->beginTransaction();
try{
 rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');$e=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM ky_thi');$eid=$e['id'];run_sql('INSERT INTO ky_thi VALUES (?,?,?,?,?,?)',array($eid,'LOC-TEST-'.$eid,'Location test','2026-2027',date('Y-m-d',strtotime('+60 days')),'nhan_ho_so'));
 $d=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM dot_tuyen_sinh');$did=(int)$d['id'];foreach(array($did,$did+1) as $id)run_sql('INSERT INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES (?,?,?,?,?,?,?)',array($id,$eid,'Location test',date('Y-m-d',strtotime('-1 day')),date('Y-m-d',strtotime('+30 days')),1,'mo'));
 $hosts=rows('SELECT id FROM truong WHERE cap_hoc=\'THPT\' ORDER BY id LIMIT 2');$schools=rows('SELECT id FROM truong WHERE cap_hoc=\'THCS\' ORDER BY id');while(count($schools)<4){$t=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM truong');run_sql('INSERT INTO truong (id,ma_truong,ten_truong,cap_hoc,phuong_xa) VALUES (?,?,?,?,?)',array($t['id'],'LTEST'.$t['id'],'Test middle','THCS','Test'));$schools[]=$t;}
 $base=array('location_dot_id'=>(string)$did,'location_id'=>'','location_confirmed'=>'1','host_school'=>(string)$hosts[0]['id'],'location_address'=>'01 Test address','middle_schools'=>array((string)$schools[0]['id'],(string)$schools[1]['id']));$_POST=$base;$saved=location_save();$id=$saved['id'];$period=location_period_context($did);$record=location_record($id,$period);need(one('SELECT COUNT(*) AS n FROM dia_diem_thcs WHERE dia_diem_id=?',array($id))['n']==2,'Wrong school count');$checks++;
 rejected_location($base,'Địa điểm thi đã tồn tại');$checks++;
 $other=array_merge($base,array('host_school'=>(string)$hosts[1]['id']));
 foreach(array(array(),array((string)$schools[0]['id']),array((string)$schools[0]['id'],(string)$schools[1]['id'],(string)$schools[2]['id'])) as $bad){rejected_location(array_merge($other,array('middle_schools'=>$bad)),'đúng 2');$checks++;}
 rejected_location(array_merge($other,array('middle_schools'=>array((string)$schools[2]['id'],(string)$schools[2]['id']))),'khác nhau');$checks++;
 rejected_location($other,'đã được bố trí');$checks++;
 rejected_location(array_merge($other,array('middle_schools'=>array((string)$hosts[0]['id'],(string)$schools[2]['id']))),'THCS được chọn không hợp lệ');$checks++;
 rejected_location(array_merge($other,array('host_school'=>(string)$schools[0]['id'])),'THPT hợp lệ');$checks++;
 $edit=array_merge($base,array('location_id'=>(string)$id,'location_address'=>'Updated','middle_schools'=>array((string)$schools[0]['id'],(string)$schools[2]['id'])));$_POST=$edit;location_save();need(location_record($id,$period)['dia_chi']==='Updated','Update failed');need(!one('SELECT * FROM dia_diem_thcs WHERE dot_id=? AND truong_thcs_id=?',array($did,$schools[1]['id'])),'Old school not released');$checks++;
 $_POST=array_merge($base,array('location_dot_id'=>(string)($did+1)));$second=location_save();need($second['id']!==$id,'Duplicate ID');$checks++;
 rejected_location(array_merge($edit,array('location_dot_id'=>(string)($did+1))),'đợt tuyển sinh khác');$checks++;
 rejected_location(array_merge($edit,array('location_confirmed'=>'0')),'xác nhận');$checks++;
 $role=$account['role'];$account['role']='thisinh';rejected_location($edit,'Chỉ cán bộ');$account['role']=$role;$checks++;
 run_sql('UPDATE dot_tuyen_sinh SET trang_thai=\'khoa\' WHERE id=?',array($did));rejected_location($edit,'đợt đang mở');run_sql('UPDATE dot_tuyen_sinh SET trang_thai=\'mo\' WHERE id=?',array($did));$checks++;
 run_sql('UPDATE dot_tuyen_sinh SET ngay_dong=? WHERE id=?',array(date('Y-m-d',strtotime('-1 day')),$did));rejected_location($edit,'đợt đang mở');run_sql('UPDATE dot_tuyen_sinh SET ngay_dong=? WHERE id=?',array(date('Y-m-d',strtotime('+30 days')),$did));$checks++;
 $delete=array('location_dot_id'=>(string)$did,'location_id'=>(string)$id,'location_confirmed'=>'1');run_sql('UPDATE dia_diem_dot SET da_su_dung=1 WHERE dia_diem_id=?',array($id));rejected_location($delete,'đã được sử dụng',true);run_sql('UPDATE dia_diem_dot SET da_su_dung=0 WHERE dia_diem_id=?',array($id));$checks++;
 $r=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM phong_thi');run_sql('INSERT INTO phong_thi VALUES (?,?,?,?)',array($r['id'],$id,'TESTROOM',30));rejected_location($delete,'phòng thi',true);run_sql('DELETE FROM phong_thi WHERE id=?',array($r['id']));$checks++;
 $c=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM hoi_dong');run_sql('INSERT INTO hoi_dong VALUES (?,?,?,?)',array($c['id'],$eid,'Test council','coi_thi'));run_sql('INSERT INTO phan_cong VALUES (?,?,?)',array($c['id'],$u['id'],'Test'));rejected_location($delete,'cán bộ coi thi',true);run_sql('DELETE FROM phan_cong WHERE hoi_dong_id=?',array($c['id']));run_sql('DELETE FROM hoi_dong WHERE id=?',array($c['id']));$checks++;
 $_POST=$delete;location_delete();need(!one('SELECT id FROM dia_diem_thi WHERE id=?',array($id)),'Delete failed');need(!one('SELECT dia_diem_id FROM dia_diem_thcs WHERE dia_diem_id=?',array($id)),'Assignments remain');$checks++;
 $conn->rollBack();need(one('SELECT COUNT(*) AS n FROM dia_diem_thi')['n']==$before['n'],'Fixture leak');echo $checks.' checks passed; all fixtures rolled back.'.PHP_EOL;
}catch(Exception $e){if($conn->inTransaction())$conn->rollBack();fwrite(STDERR,$e->getMessage().PHP_EOL);exit(1);}
