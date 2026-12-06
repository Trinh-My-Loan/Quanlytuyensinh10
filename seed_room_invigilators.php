<?php
// CLI only: additive, repeatable sample personnel for DEMO-PHONG-CRUD.
if(PHP_SAPI!=='cli'){header('HTTP/1.1 403 Forbidden');exit;}
chdir(dirname(__FILE__));require_once 'db.php';
$actor=$conn->query("SELECT id FROM users WHERE role='canbo' ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC);
if(!$actor)exit("Không tìm thấy tài khoản cán bộ.\n");
session_id('room-invigilator-demo-seed');$_SESSION=array('user_id'=>$actor['id'],'csrf'=>'demo-seed');$_SERVER['SCRIPT_NAME']='/HTML/trangchucanbo.php';$_SERVER['REQUEST_METHOD']='GET';
require_once 'app.php';require_once 'staff_management.php';
$dry_run=in_array('--dry-run',$_SERVER['argv']);$conn->beginTransaction();
try{
    rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');
    $sites=rows("SELECT dt.id AS dot_id,cfg.dia_diem_id FROM ky_thi kt JOIN dot_tuyen_sinh dt ON dt.ky_thi_id=kt.id JOIN dia_diem_dot cfg ON cfg.dot_id=dt.id WHERE kt.ma_ky_thi='DEMO-PHONG-CRUD' ORDER BY dt.id,cfg.dia_diem_id");
    need($sites,'Chưa có đợt DEMO-PHONG-CRUD. Tạo dữ liệu phòng thi DEMO trước.');
    $names=array('Nguyễn Văn An','Trần Thị Bình','Lê Hoàng Nam','Phạm Minh Thu','Vũ Quốc Bảo','Đặng Ngọc Linh');$person_index=0;$created=0;$assigned=0;$result=array();$maintenance=room_maintenance_map();
    foreach($sites as $site){
        $ctx=room_context($site['dot_id'],$site['dia_diem_id'],true);
        foreach(room_list($site['dia_diem_id']) as $room){
            if(isset($maintenance[$room['id']]))continue;
            $pair=array();foreach(array('chinh','du_phong') as $role){
                $index=$person_index++;$code='DEMO_GT_'.str_pad($index+1,3,'0',STR_PAD_LEFT);$name=isset($names[$index])?$names[$index]:'Giám thị DEMO '.($index+1);
                $person=one('SELECT u.id,u.hoten,u.role,cb.vai_tro,cb.trang_thai FROM can_bo_ho_so cb JOIN users u ON u.id=cb.user_id WHERE cb.ma_can_bo=?',array($code));
                if(!$person){
                    $username='cb_'.$code;need(!one('SELECT id FROM users WHERE username=?',array($username)),'Tài khoản trùng mã DEMO: '.$username);
                    run_sql("INSERT INTO users (username,password,hoten,role) VALUES (?,?,?,'canbo')",array($username,auth_password_hash(sha1(uniqid(mt_rand(),true))),$name));$uid=$conn->lastInsertId();
                    $school=$ctx['schools'][$index%count($ctx['schools'])];$subject=$ctx['subjects'][$index%count($ctx['subjects'])];
                    run_sql("INSERT INTO can_bo_ho_so (user_id,ma_can_bo,truong_id,mon_id,dia_chi,dien_thoai,vai_tro,trang_thai,gioi_han_ca) VALUES (?,?,?,?,?,'','coi_thi','hoat_dong',10)",array($uid,$code,$school['id'],$subject['mon_id'],'Dữ liệu nhân sự DEMO'));
                    $person=array('id'=>$uid,'hoten'=>$name,'role'=>'canbo','vai_tro'=>'coi_thi','trang_thai'=>'hoat_dong');$created++;
                }
                need($person['hoten']===$name&&$person['role']==='canbo'&&$person['trang_thai']==='hoat_dong'&&in_array('coi_thi',explode(',',$person['vai_tro'])),'Mã nhân sự DEMO đã có dữ liệu khác. Dừng để giữ nguyên dữ liệu: '.$code);
                $pair[$role]=$person;
            }
            $input=array();foreach(rows('SELECT mon_id,user_id,vai_tro FROM phong_thi_can_bo WHERE phong_id=?',array($room['id'])) as $old)$input[$old['mon_id']][$old['vai_tro']]=$old['user_id'];
            $missing=0;foreach($ctx['subjects'] as $subject)foreach($pair as $role=>$person)if(empty($input[$subject['mon_id']][$role])){$input[$subject['mon_id']][$role]=$person['id'];$missing++;}
            if($missing){$_POST=array('room_dot_id'=>(string)$site['dot_id'],'room_place_id'=>(string)$site['dia_diem_id'],'room_id'=>(string)$room['id'],'invigilators'=>$input);room_staff_save();$assigned+=$missing;}
            $people=rows('SELECT DISTINCT u.hoten FROM phong_thi_can_bo cb JOIN users u ON u.id=cb.user_id WHERE cb.phong_id=? ORDER BY u.hoten',array($room['id']));$labels=array();foreach($people as $person)$labels[]=$person['hoten'];
            $result[]=array('room'=>room_code($room),'name'=>$room['ten_phong'],'invigilators'=>$labels);
        }
    }
    if($dry_run)$conn->rollBack();else $conn->commit();
    echo json_encode(array('dry_run'=>$dry_run,'created_demo_staff'=>$created,'added_assignments'=>$assigned,'rooms'=>$result),JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT).PHP_EOL;
}catch(Exception $e){if($conn->inTransaction())$conn->rollBack();fwrite(STDERR,$e->getMessage().PHP_EOL);exit(1);}
