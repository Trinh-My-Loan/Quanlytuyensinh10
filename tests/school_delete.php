<?php
if(PHP_SAPI!=='cli'||getenv('QL_DATABASE_NAME')!=='ql_tuyensinh10_integration')exit("Use isolated integration database\n");
chdir(dirname(__FILE__).'/..');session_start();require 'db.php';$u=$conn->query("SELECT id FROM users WHERE role='canbo' LIMIT 1")->fetch(PDO::FETCH_ASSOC);$_SESSION['user_id']=$u['id'];$_SERVER['SCRIPT_NAME']='/HTML/trangchucanbo.php';$_SERVER['REQUEST_METHOD']='GET';require 'app.php';require_once dirname(__FILE__).'/../school_dashboard.php';require_once dirname(__FILE__).'/../school_actions.php';
$conn->beginTransaction();try{
 $id=one('SELECT MAX(id)+1 AS id FROM truong');$id=$id['id'];
 run_sql("INSERT INTO truong (id,ma_truong,ten_truong,cap_hoc,phuong_xa,tinh_thanh) VALUES (?,?,?,'THPT',?,?)",array($id,'DELTEST'.$id,'Delete fixture','Test ward','Test city'));
 $_POST=array('school_id'=>(string)$id);$blocked=false;try{sh_delete();}catch(Exception $e){$blocked=true;}need($blocked,'Unconfirmed delete accepted');
 $_POST['school_delete_confirmed']='1';$period=one('SELECT id FROM dot_tuyen_sinh LIMIT 1');run_sql('INSERT INTO chi_tieu (dot_id,truong_id,so_luong) VALUES (?,?,1)',array($period['id'],$id));
 $blocked=false;try{sh_delete();}catch(Exception $e){$blocked=true;}need($blocked&&one('SELECT id FROM truong WHERE id=?',array($id)),'Referenced school removed');
 run_sql('DELETE FROM chi_tieu WHERE dot_id=? AND truong_id=?',array($period['id'],$id));
 $saved_account=$account;$account=false;$blocked=false;try{sh_delete();}catch(Exception $e){$blocked=true;}need($blocked,'Unauthorized deletion accepted');$account=$saved_account;
 need(sh_delete()==='Delete fixture'&&!one('SELECT id FROM truong WHERE id=?',array($id)),'Unused school was not deleted');
 $conn->rollBack();echo "PASS school deletion: confirmation, references, permissions, unused school (rolled back)\n";
}catch(Exception $e){$conn->rollBack();fwrite(STDERR,$e->getMessage()."\n");exit(1);}
