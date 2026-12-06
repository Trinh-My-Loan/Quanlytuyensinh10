<?php
// Chạy CLI: php database/capnhat_sbd.php
if (PHP_SAPI !== 'cli') { header('HTTP/1.1 403 Forbidden'); exit; }
require dirname(__FILE__).'/../db.php';
$profiles=$conn->query('SELECT hs.id,hs.ky_thi_id,pp.phong_id,pp.so_ghe FROM ho_so hs LEFT JOIN phan_phong pp ON pp.ho_so_id=hs.id ORDER BY hs.id')->fetchAll(PDO::FETCH_ASSOC);
$rooms=$conn->query('SELECT p.*,dd.ky_thi_id,dd.ma_dia_diem FROM phong_thi p JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id ORDER BY p.id')->fetchAll(PDO::FETCH_ASSOC);
$occupied=array();
foreach($profiles as $hs)if($hs['phong_id']!==null)$occupied[$hs['phong_id']][$hs['so_ghe']]=true;
$sql="SET NAMES utf8;\nUSE ql_tuyensinh10;\nALTER TABLE ho_so MODIFY so_bao_danh VARCHAR(100) NOT NULL;\nSTART TRANSACTION;\n";
foreach($profiles as $hs){
    if($hs['phong_id']!==null)continue;
    $q=$conn->prepare('SELECT DISTINCT t.phong_id FROM bai_thi b JOIN tui_bai_thi t ON t.id=b.tui_id WHERE b.ho_so_id=?');$q->execute(array($hs['id']));$bagrooms=$q->fetchAll(PDO::FETCH_COLUMN);
    $found=false;
    foreach($rooms as $room){
        if($room['ky_thi_id']!=$hs['ky_thi_id'] || ($bagrooms&&!in_array($room['id'],$bagrooms)))continue;
        for($seat=1;$seat<=$room['suc_chua'];$seat++){
            if(isset($occupied[$room['id']][$seat]))continue;
            $occupied[$room['id']][$seat]=true;$found=true;
            $sql.='INSERT IGNORE INTO phan_phong (ho_so_id,phong_id,so_ghe) SELECT hs.id,p.id,'.$seat.' FROM ho_so hs JOIN phong_thi p ON p.id='.(int)$room['id'].' JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id WHERE hs.id='.(int)$hs['id'].";\n";
            break;
        }
        if($found)break;
    }
    if(!$found)die('No available room for profile '.$hs['id'].". No data changed.\n");
}
// MySQL 5.0 chưa có REGEXP_REPLACE; bỏ chữ và dấu phân cách của mã.
function sbd_digits_sql($column){
    $expression='UPPER('.$column.')';
    foreach(str_split('ABCDEFGHIJKLMNOPQRSTUVWXYZ-_ ') as $character)$expression="REPLACE(".$expression.",'".$character."','')";
    return $expression;
}
$format="UPDATE dia_diem_thi SET ma_dia_diem='DD91' WHERE ma_dia_diem='DD-TEST-PHACH';\n";
$format.="UPDATE ho_so hs JOIN phan_phong pp ON pp.ho_so_id=hs.id JOIN phong_thi p ON p.id=pp.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id AND dd.ky_thi_id=hs.ky_thi_id SET hs.so_bao_danh=CONCAT(LPAD(RIGHT(".sbd_digits_sql('dd.ma_dia_diem').",2),2,'0'),".sbd_digits_sql('p.ten_phong').",LPAD(pp.so_ghe,GREATEST(3,LENGTH(pp.so_ghe)),'0'));\n";
$sql.=$format."COMMIT;\n";
file_put_contents(dirname(__FILE__).'/dinhdang_sbd_so.sql',"SET NAMES utf8;\nUSE ql_tuyensinh10;\nSTART TRANSACTION;\n".$format."COMMIT;\n");
file_put_contents(dirname(__FILE__).'/capnhat_sbd.sql',$sql);
// SQL file is also usable in phpMyAdmin. Preserve all profile/exam primary keys.
$conn->exec('ALTER TABLE ho_so MODIFY so_bao_danh VARCHAR(100) NOT NULL');
$conn->exec('START TRANSACTION');
try {
    foreach(explode(";\n",$sql) as $statement){
        $statement=trim($statement);
        if(strpos($statement,'INSERT IGNORE INTO phan_phong')===0 || strpos($statement,'UPDATE ho_so hs')===0 || strpos($statement,'UPDATE dia_diem_thi')===0)$conn->exec($statement);
    }
    $invalid=$conn->query('SELECT hs.id FROM ho_so hs LEFT JOIN phan_phong pp ON pp.ho_so_id=hs.id WHERE pp.ho_so_id IS NULL')->fetchAll(PDO::FETCH_ASSOC);
    $duplicate=$conn->query('SELECT ky_thi_id,so_bao_danh FROM ho_so GROUP BY ky_thi_id,so_bao_danh HAVING COUNT(*)>1')->fetchAll(PDO::FETCH_ASSOC);
    if($invalid||$duplicate)throw new Exception('Missing room assignment or duplicate SBD.');
    $conn->exec('COMMIT');echo "Updated SBD. Profile IDs, grades and wishes preserved.\n";
} catch(Exception $e){$conn->exec('ROLLBACK');throw $e;}
