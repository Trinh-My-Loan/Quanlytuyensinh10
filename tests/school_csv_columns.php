<?php
if(PHP_SAPI!=='cli'||getenv('QL_DATABASE_NAME')!=='ql_tuyensinh10_integration')exit("Use isolated integration database\n");
chdir(dirname(__FILE__).'/..');session_start();require 'db.php';$u=$conn->query("SELECT id FROM users WHERE role='canbo' LIMIT 1")->fetch(PDO::FETCH_ASSOC);$_SESSION['user_id']=$u['id'];$_SERVER['SCRIPT_NAME']='/HTML/trangchucanbo.php';$_SERVER['REQUEST_METHOD']='GET';require 'app.php';require_once dirname(__FILE__).'/../school_dashboard.php';
$conn->beginTransaction();$tmp=null;try{
 need(count(sh_columns())===9&&!in_array('loai_hinh',sh_columns()),'New format still has type column');
 need(sh_import_headers(sh_csv_headers())===sh_columns(),'New headers rejected');$legacy=sh_columns();array_splice($legacy,7,0,array('loai_hinh'));need(sh_import_headers($legacy)===$legacy,'Old files rejected');
 $seq=one('SELECT MAX(id)+1 AS id FROM truong');$code='CSV9_'.$seq['id'];$tmp=tempnam(sys_get_temp_dir(),'csv9');$f=fopen($tmp,'w');fputcsv($f,sh_csv_headers());fputcsv($f,array($code,'CSV nine column test','Test ward','Test city','Test address','Test principal','','','Đang hoạt động'));fclose($f);
 $_POST=array('school_import_confirmed'=>'1','school_import_level'=>'THCS');$_FILES=array('school_file'=>array('error'=>UPLOAD_ERR_OK,'size'=>filesize($tmp),'name'=>'test.csv','tmp_name'=>$tmp));need(sh_import()===1,'Nine column import failed');$row=one('SELECT t.id,i.loai_hinh FROM truong t JOIN truong_thong_tin i ON i.truong_id=t.id WHERE t.ma_truong=?',array($code));need($row&&$row['loai_hinh']==='unknown','Default classification wrong');
 run_sql("UPDATE truong_thong_tin SET loai_hinh='cong_lap' WHERE truong_id=?",array($row['id']));$_POST['school_update_existing']='1';need(sh_import()===1,'Nine column sync failed');$saved=one('SELECT loai_hinh FROM truong_thong_tin WHERE truong_id=?',array($row['id']));need($saved['loai_hinh']==='cong_lap','Sync erased existing classification');
 $period=one("SELECT id FROM dot_tuyen_sinh WHERE trang_thai='mo' LIMIT 1");need($period,'Need open fixture period');
 $settings=array('schools'=>array(999999),'max_wishes'=>3,'subjects'=>array(1=>2));run_sql('INSERT INTO dot_cau_hinh (dot_id,cau_hinh) VALUES (?,?) ON DUPLICATE KEY UPDATE cau_hinh=VALUES(cau_hinh)',array($period['id'],json_encode($settings)));
 sh_enroll_period_schools(array($row['id']),(string)$period['id']);sh_enroll_period_schools(array($row['id']),(string)$period['id']);
 $config=one('SELECT cau_hinh FROM dot_cau_hinh WHERE dot_id=?',array($period['id']));$config=json_decode($config['cau_hinh'],true);need(count($config['schools'])===2&&in_array($row['id'],$config['schools'])&&$config['subjects']==$settings['subjects'],'Imported school enrollment lost settings or duplicated school');
 $conn->rollBack();unlink($tmp);echo "PASS: 9-column import and sync, old headers, preserved classification, period enrollment (rolled back)\n";
}catch(Exception $e){$conn->rollBack();if($tmp)unlink($tmp);fwrite(STDERR,$e->getMessage()."\n");exit(1);}
