<?php
// Isolated integration checks; every fixture is rolled back.
if(PHP_SAPI!=='cli')exit;
if(getenv('QL_DATABASE_NAME')!=='ql_tuyensinh10_integration')exit("Use QL_DATABASE_NAME=ql_tuyensinh10_integration\n");
chdir(dirname(__FILE__).'/..');error_reporting(E_ALL);set_error_handler(function($level,$message){throw new Exception($message);});
session_start();require 'db.php';$u=$conn->query("SELECT id FROM users WHERE role='canbo' LIMIT 1")->fetch(PDO::FETCH_ASSOC);$_SESSION['user_id']=$u['id'];$_SERVER['SCRIPT_NAME']='/HTML/trangchucanbo.php';$_SERVER['REQUEST_METHOD']='GET';require 'app.php';require 'staff_excel.php';
$checks=0;
function sw_assert($condition,$message){global $checks;need($condition,$message);$checks++;}
function sw_reject($action,$post,$message){$_POST=$post;$caught=false;try{staff_manage_action($action);}catch(Exception $e){need(strpos($e->getMessage(),$message)!==false,'Unexpected rejection: '.$e->getMessage());$caught=true;}sw_assert($caught,'Expected rejection: '.$message);}
function sw_next($table){$r=one('SELECT COALESCE(MAX(id),0)+1 AS n FROM '.$table);return $r['n'];}
$before=one('SELECT COUNT(*) AS n FROM users');$conn->beginTransaction();
try{
    $school=one("SELECT id FROM truong WHERE cap_hoc='THPT' LIMIT 1");$middle=rows("SELECT id FROM truong WHERE cap_hoc='THCS' LIMIT 2");$subjects=rows('SELECT id FROM mon_thi ORDER BY id LIMIT 2');$subject=$subjects[0]['id'];$subject2=$subjects[1]['id'];
    $base=array('ma_can_bo'=>'SW_TEST_1','hoten'=>'Cán bộ thử 1','truong_id'=>$school['id'],'mon_id'=>$subject,'dia_chi'=>'01 Nguyễn Văn A','dien_thoai'=>'0901234567','vai_tro'=>'coi_thi,cham_thi,thu_ky','trang_thai'=>'hoat_dong','gioi_han_ca'=>'1');
    $p1=staff_save_profile($base);$base['ma_can_bo']='SW_TEST_2';$base['hoten']='Cán bộ thử 2';$p2=staff_save_profile($base);$base['ma_can_bo']='SW_TEST_3';$base['hoten']='Cán bộ thử 3';$base['mon_id']=$subject2;$p3=staff_save_profile($base);
    sw_assert(one('SELECT user_id FROM can_bo_ho_so WHERE user_id=?',array($p1))!==false,'Create profile failed');
    $base['ma_can_bo']='SW_TEST_1';$base['hoten']='Cán bộ đã sửa';$base['mon_id']=$subject;staff_save_profile($base,$p1);sw_assert(one('SELECT hoten FROM users WHERE id=?',array($p1))['hoten']==='Cán bộ đã sửa','Edit failed');
    sw_reject('staff_save',array_merge($base,array('staff_id'=>$p1,'dien_thoai'=>'123','staff_roles'=>array('coi_thi'))),'SĐT');
    sw_reject('staff_save',array_merge($base,array('staff_id'=>$p1,'ma_can_bo'=>'SW_TEST_2','staff_roles'=>array('coi_thi'))),'đã tồn tại');
    $exam=sw_next('ky_thi');run_sql('INSERT INTO ky_thi (id,ma_ky_thi,ten_ky_thi,nam_hoc,ngay_thi,trang_thai) VALUES (?,?,?,?,?,?)',array($exam,'SW-TEST-'.$exam,'Staff test exam','2026-2027',date('Y-m-d',strtotime('+60 days')),'nhan_ho_so'));
    $dot=sw_next('dot_tuyen_sinh');run_sql('INSERT INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES (?,?,?,?,?,?,?)',array($dot,$exam,'Staff test period',date('Y-m-d',strtotime('-1 day')),date('Y-m-d',strtotime('+30 days')),1,'mo'));
    foreach($subjects as $s)run_sql('INSERT INTO ky_thi_mon (ky_thi_id,mon_id,he_so) VALUES (?,?,1)',array($exam,$s['id']));
    $day=date('Y-m-d',strtotime('+60 days'));$settings=array('subjects'=>array($subject=>1,$subject2=>1),'schedule'=>array(array('subject'=>$subject,'date'=>$day,'session'=>'sang'),array('subject'=>$subject2,'date'=>$day,'session'=>'chieu')),'marking_schedule'=>array(array('subject'=>$subject,'date'=>$day,'session'=>'chieu','place'=>'Test marking place'),array('subject'=>$subject2,'date'=>$day,'session'=>'sang','place'=>'Test marking place')));run_sql('INSERT INTO dot_cau_hinh (dot_id,cau_hinh) VALUES (?,?)',array($dot,json_encode($settings)));
    $_POST=array('location_dot_id'=>(string)$dot,'location_confirmed'=>'1','host_school'=>(string)$school['id'],'location_address'=>'Test site','middle_schools'=>array((string)$middle[0]['id'],(string)$middle[1]['id']));$saved=location_save();$place=$saved['id'];$room=sw_next('phong_thi');run_sql('INSERT INTO phong_thi (id,dia_diem_id,ten_phong,suc_chua) VALUES (?,?,?,30)',array($room,$place,'Staff test room'));$room2=$room+1;run_sql('INSERT INTO phong_thi (id,dia_diem_id,ten_phong,suc_chua) VALUES (?,?,?,30)',array($room2,$place,'Staff test room 2'));
    $post=array('council_dot'=>$dot,'ten_hoi_dong'=>'Hội đồng tuyển sinh thử','quyet_dinh'=>'QĐ 01','ngay_bat_dau'=>$day,'ngay_ket_thuc'=>$day);$_POST=$post;staff_manage_action('council_save');$c=one('SELECT * FROM hoi_dong_dot WHERE dot_id=?',array($dot));sw_assert($c!==false,'Council create failed');
    sw_reject('council_save',array_merge($post,array('council_mode'=>'create')),'Đợt đã có hội đồng');
    sw_reject('council_save',array_merge($post,array('council_mode'=>'edit','council_id'=>'999999999')),'không thuộc đợt');
    $_POST=array_merge($post,array('ten_hoi_dong'=>'Hội đồng đã sửa'));staff_manage_action('council_save');sw_assert(one('SELECT ten_hoi_dong FROM hoi_dong WHERE id=?',array($c['hoi_dong_id']))['ten_hoi_dong']==='Hội đồng đã sửa','Council update failed');
    $_POST=array('council_dot'=>$dot,'member_id'=>(string)$p1,'member_role'=>'Thư ký','member_status'=>'hoat_dong');staff_manage_action('council_member');$_POST['member_role']='Chủ tịch';staff_manage_action('council_member');sw_assert(one('SELECT nhiem_vu FROM phan_cong WHERE hoi_dong_id=? AND user_id=?',array($c['hoi_dong_id'],$p1))['nhiem_vu']==='Chủ tịch','Role transfer failed');
    $_POST['member_place_id']=(string)$place;staff_manage_action('council_member');
    $siteSettings=period_configuration($dot);sw_assert($siteSettings['council_member_places'][$p1]==$place,'Chairman site not saved');
    sw_assert(isset($siteSettings['schedule'],$siteSettings['marking_schedule']),'Site assignment removed schedules');
    sw_reject('council_member',array('council_dot'=>$dot,'member_id'=>(string)$p1,'member_role'=>'Thư ký','member_status'=>'hoat_dong','member_place_id'=>'999999999'),'không thuộc đợt');
    $_POST=array('council_dot'=>$dot,'member_id'=>(string)$p1,'member_role'=>'Thư ký','member_status'=>'hoat_dong','member_place_id'=>(string)$place);staff_manage_action('council_member');
    sw_assert(period_configuration($dot)['council_member_places'][$p1]==$place,'Secretary site not saved');
    $savedGet=$_GET;$_GET=array('panel'=>'hoidong','council_op'=>'assign','dot_id'=>(string)$dot,'council_id'=>(string)$c['hoi_dong_id']);
    $fixturePlace=$place;ob_start();require dirname(__FILE__).'/../staff_workspace_ui.php';$siteHtml=ob_get_clean();$_GET=$savedGet;$place=$fixturePlace;
    sw_assert(strpos($siteHtml,'name="member_place_id"')!==false,'Council site selector missing');
    sw_assert(strpos($siteHtml,'location_action=view')!==false&&strpos($siteHtml,'location_id='.$place)!==false,'Assigned site link missing');
    $_POST['confirmed']='1';staff_manage_action('council_remove');sw_assert(!one('SELECT * FROM phan_cong WHERE hoi_dong_id=? AND user_id=?',array($c['hoi_dong_id'],$p1)),'Member removal failed');
    $siteSettings=period_configuration($dot);sw_assert(!isset($siteSettings['council_member_places'][$p1]),'Removed council member kept site');
    // The account login role may differ from the staff duties configured in the profile.
    $roleColumn=one("SHOW COLUMNS FROM users LIKE 'role'");
    if(strpos($roleColumn['Type'],"'chamthi'")!==false)run_sql("UPDATE users SET role='chamthi' WHERE id=?",array($p2));
    $inv=array('room_dot_id'=>(string)$dot,'room_place_id'=>(string)$place,'room_id'=>(string)$room,'subject_id'=>(string)$subject,'invigilator1'=>(string)$p1,'invigilator2'=>(string)$p2);$_POST=$inv;staff_manage_action('staff_invigilate');sw_assert(count(rows('SELECT * FROM phong_thi_can_bo WHERE phong_id=?',array($room)))===2,'Invigilation pair not saved');
    sw_reject('staff_invigilate',array_merge($inv,array('room_id'=>(string)$room2)),'phòng khác');
    sw_reject('staff_invigilate',array_merge($inv,array('invigilator2'=>(string)$p1)),'phải khác nhau');
    $team1=array((string)$p1);$team2=array((string)$p2);
    for($i=0;$i<14;$i++){$extra=$base;$extra['ma_can_bo']='SW_EIGHT_'.$i;$extra['mon_id']=$subject;$extra['vai_tro']='cham_thi';$extra['gioi_han_ca']='10';$uid=(string)staff_save_profile($extra);if($i<7)$team1[]=$uid;else $team2[]=$uid;}
    $mark=array('room_dot_id'=>(string)$dot,'room_place_id'=>(string)$place,'subject_id'=>(string)$subject,'ten_to'=>'Tổ 1','marker_ids'=>$team1);
    sw_reject('staff_mark',array_merge($mark,array('marker_ids'=>array_slice($team1,0,7))),'đúng 8');
    sw_reject('staff_mark',array_merge($mark,array('marker_ids'=>array_merge($team1,array((string)$p2)))),'đúng 8');
    $_POST=$mark;staff_manage_action('staff_mark');sw_assert(one('SELECT ten_to FROM cham_thi_to WHERE dot_id=? AND user_id=?',array($dot,$p1))['ten_to']==='Tổ 1','Marking team not saved');
    $_POST=array_merge($mark,array('ten_to'=>'Tổ 2','marker_ids'=>$team2));staff_manage_action('staff_mark');sw_assert(count(rows('SELECT * FROM cham_thi_phan_cong WHERE dot_id=? AND mon_id=?',array($dot,$subject)))===16,'Other team lost');
    $wrongSubject=$team1;$wrongSubject[0]=(string)$p3;
    sw_reject('staff_mark',array_merge($mark,array('marker_ids'=>$wrongSubject)),'Môn giảng dạy');
    sw_reject('staff_mark',array_merge($mark,array('ten_to'=>'Tổ 2')),'tổ chấm khác');
    sw_reject('staff_mark',array_merge($mark,array('subject_id'=>(string)$subject2,'marker_ids'=>array_fill(0,8,(string)$p3))),'đúng 8');
    $events=staff_schedule_rows();$over=false;foreach($events as $e)if($e['person']['id']==$p1&&strpos($e['warning'],'Vượt số ca')!==false)$over=true;sw_assert($over,'Missing workload warning');
    // Legacy conflicting assignments must still be visible as warnings.
    run_sql('INSERT INTO phong_thi_can_bo (phong_id,mon_id,user_id,vai_tro) VALUES (?,?,?,?)',array($room2,$subject,$p1,'chinh'));$events=staff_schedule_rows();$conflict=false;foreach($events as $e)if($e['person']['id']==$p1&&strpos($e['warning'],'Trùng lịch')!==false)$conflict=true;sw_assert($conflict,'Missing conflict warning');
    $password=one('SELECT password FROM users WHERE id=?',array($account['id']));sw_reject('staff_password',array('current_password'=>'wrong','new_password'=>'newpass123','confirm_password'=>'newpass123'),'không đúng');$_POST=array('current_password'=>$password['password'],'new_password'=>'newpass123','confirm_password'=>'newpass123');staff_manage_action('staff_password');sw_assert(auth_password_verify('newpass123',one('SELECT password FROM users WHERE id=?',array($account['id']))['password']),'Password update failed');
    sw_reject('staff_delete',array('staff_id'=>$account['id'],'confirmed'=>'1'),'chính cán bộ');$_POST=array('staff_id'=>$p3,'confirmed'=>'1');staff_manage_action('staff_delete');sw_assert(one('SELECT trang_thai FROM can_bo_ho_so WHERE user_id=?',array($p3))['trang_thai']==='da_xoa','Delete failed');sw_reject('staff_invigilate',array_merge($inv,array('invigilator2'=>(string)$p3)),'không hoạt động');
    $old_role=$account['role'];$account['role']='thisinh';sw_reject('staff_save',array(),'Chỉ cán bộ');$account['role']=$old_role;
    require dirname(__FILE__).'/marking_teams_fixture.php';
    $conn->rollBack();sw_assert(one('SELECT COUNT(*) AS n FROM users')['n']===$before['n'],'Fixture leak');echo $checks." staff checks passed; all fixtures rolled back.\n";
}catch(Exception $e){if($conn->inTransaction())$conn->rollBack();fwrite(STDERR,$e->getMessage()."\n".$e->getTraceAsString()."\n");exit(1);}
