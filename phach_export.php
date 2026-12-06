<?php
if(!isset($_GET['phach_export']))return;
$pe_location=isset($_GET['dia_diem'])?$_GET['dia_diem']:'';
$pe_subject=isset($_GET['mon'])?$_GET['mon']:'';
$pe_bag=isset($_GET['tui'])?$_GET['tui']:'';
$pe_rows=rows("SELECT dd.ten_dia_diem,t.ma_tui,m.ten_mon,b.so_phach,hs.so_bao_danh,b.trang_thai_phach,d.diem FROM bai_thi b JOIN tui_bai_thi t ON t.id=b.tui_id JOIN phong_thi p ON p.id=t.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id JOIN mon_thi m ON m.id=t.mon_id JOIN ho_so hs ON hs.id=b.ho_so_id LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE (?='' OR dd.id=?) AND (?='' OR m.id=?) AND (?='' OR t.id=?) ORDER BY dd.id,t.id,b.id",array($pe_location,$pe_location,$pe_subject,$pe_subject,$pe_bag,$pe_bag));
header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="danh-sach-phach.csv"');
echo "\xEF\xBB\xBF";$pe_out=fopen('php://output','w');fputcsv($pe_out,array('DiaDiem','MaTui','MonThi','SoPhach','SBD_DaChe','TrangThaiPhach','Diem'));
foreach($pe_rows as $r){$r['so_bao_danh']=substr($r['so_bao_danh'],0,2).'****';$values=array_values($r);foreach($values as $i=>$v)if(preg_match('/^[=+@\-\t\r]/',(string)$v))$values[$i]="'".$v;fputcsv($pe_out,$values);}fclose($pe_out);exit;
