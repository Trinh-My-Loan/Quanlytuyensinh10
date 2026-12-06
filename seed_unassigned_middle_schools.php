<?php
// CLI only. Adds clearly marked test schools without assigning any exam site.
if(PHP_SAPI!=='cli'){header('HTTP/1.1 403 Forbidden');exit;}
require dirname(__FILE__).'/db.php';
$schools=array(
 array('TEST_THCS_01','THCS Kiểm thử 01','Phường Bến Thành'),
 array('TEST_THCS_02','THCS Kiểm thử 02','Phường Tân Định'),
 array('TEST_THCS_03','THCS Kiểm thử 03','Phường Bình Thạnh'),
 array('TEST_THCS_04','THCS Kiểm thử 04','Phường Phú Nhuận')
);
$conn->beginTransaction();try{
 $conn->query('SELECT id FROM truong ORDER BY id FOR UPDATE')->fetchAll(PDO::FETCH_ASSOC);
 $ids=array();foreach($schools as $s){
  $q=$conn->prepare('SELECT id FROM truong WHERE ma_truong=?');$q->execute(array($s[0]));$row=$q->fetch(PDO::FETCH_ASSOC);
  if($row){$ids[]=(int)$row['id'];continue;}
  $next=$conn->query('SELECT COALESCE(MAX(id),0)+1 AS id FROM truong')->fetch(PDO::FETCH_ASSOC);
  $q=$conn->prepare('INSERT INTO truong (id,ma_truong,ten_truong,cap_hoc,phuong_xa,tinh_thanh) VALUES (?,?,?,?,?,?)');$q->execute(array($next['id'],$s[0],$s[1],'THCS',$s[2],'TP. Hồ Chí Minh'));$ids[]=(int)$next['id'];
 }
 // Demo periods have a school whitelist. Make the new schools selectable there.
 $periods=$conn->query("SELECT dt.id,cfg.cau_hinh FROM dot_tuyen_sinh dt JOIN dot_cau_hinh cfg ON cfg.dot_id=dt.id JOIN ky_thi kt ON kt.id=dt.ky_thi_id WHERE kt.ma_ky_thi='DEMO-PHONG-CRUD' FOR UPDATE")->fetchAll(PDO::FETCH_ASSOC);
 foreach($periods as $p){$config=json_decode($p['cau_hinh'],true);if(!empty($config['schools'])&&is_array($config['schools'])){foreach($ids as $id)if(!in_array($id,$config['schools']))$config['schools'][]=$id;$q=$conn->prepare('UPDATE dot_cau_hinh SET cau_hinh=? WHERE dot_id=?');$q->execute(array(json_encode($config),$p['id']));}}
 $q=$conn->prepare('SELECT t.ma_truong,t.ten_truong,COUNT(ds.dia_diem_id) AS assigned_sites FROM truong t LEFT JOIN dia_diem_thcs ds ON ds.truong_thcs_id=t.id WHERE t.id IN ('.implode(',',array_fill(0,count($ids),'?')).') GROUP BY t.id,t.ma_truong,t.ten_truong ORDER BY t.ma_truong');$q->execute($ids);$result=$q->fetchAll(PDO::FETCH_ASSOC);
 $conn->commit();echo json_encode(array('database'=>$dbname,'schools'=>$result),JSON_UNESCAPED_UNICODE|JSON_PRETTY_PRINT)."\n";
}catch(Exception $e){if($conn->inTransaction())$conn->rollBack();fwrite(STDERR,$e->getMessage()."\n");exit(1);}
