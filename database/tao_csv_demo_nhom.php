<?php
// Chạy sau khi cấp phách cả 3 túi. Chỉ đọc database, không lưu điểm.
if(PHP_SAPI!=='cli'){header('HTTP/1.1 403 Forbidden');exit;}
require dirname(__FILE__).'/../db.php';
$scores=array(9101=>array(1=>9,2=>9,3=>9),9102=>array(1=>8,2=>8,3=>8),9103=>array(1=>7,2=>7,3=>7),9104=>array(1=>0,2=>8,3=>8),9105=>array(1=>8,2=>8,3=>null),9106=>array(1=>8,2=>8,3=>null));
$query=$conn->query('SELECT t.id,t.ma_tui,b.ho_so_id,b.mon_id,b.so_phach,b.trang_thai_phach FROM tui_bai_thi t JOIN bai_thi b ON b.tui_id=t.id WHERE t.id BETWEEN 9101 AND 9103 AND b.vang_thi=0 ORDER BY t.id,b.ho_so_id');
$bags=array();$count=0;
foreach($query->fetchAll(PDO::FETCH_ASSOC) as $row){
    if(!$row['so_phach'] || $row['trang_thai_phach']!=='da_cap')die("Chua cap phach du 3 tui DEMO NHOM. Hay cap phach roi chay lai. Khong tao file.\n");
    $bags[$row['ma_tui']][]=$row;$count++;
}
if(count($bags)!==3 || $count!==17)die("Thieu du lieu DEMO NHOM. Import demo_nhom_4_chuc_nang.sql truoc.\n");
$directory=getenv('QL_DATABASE_NAME')==='ql_tuyensinh10_integration'?dirname(__FILE__).'/../tests/runtime/demo_nhom':dirname(__FILE__).'/../demo_nhom';
if(!is_dir($directory))mkdir($directory,0777,true);
foreach($bags as $name=>$records){
    $file=fopen($directory.'/diem-'.$name.'.csv','wb');fwrite($file,"\xEF\xBB\xBF");fputcsv($file,array('SoPhach','Diem'));
    foreach($records as $row)fputcsv($file,array($row['so_phach'],$scores[$row['ho_so_id']][$row['mon_id']]));
    fclose($file);echo 'Created demo_nhom/diem-'.$name.".csv\n";
}
echo "File dung so phach hien tai. Sau khi huy/cap lai phach, chay lai lenh nay. Upload va bam Luu diem vao tui de ghi database.\n";
