<?php
// Read-only reporting for the secretary workspace.
function mr_url($location,$subject,$bag){global $page;$council=$page==='hoidongchamthi';return ($council?'hoidongchamthi.php':'trangchuthuky.php').'?'.http_build_query(array('tab'=>$council?5:4,'dot_id'=>isset($_GET['dot_id'])?(int)$_GET['dot_id']:'','ky_thi'=>isset($_GET['ky_thi'])?$_GET['ky_thi']:1,'result_location'=>$location,'result_subject'=>$subject,'result_bag'=>$bag));}
function mr_data(){
    $kid=isset($_GET['ky_thi'])?$_GET['ky_thi']:1;
    $location=isset($_GET['result_location'])?$_GET['result_location']:'';
    $subject=isset($_GET['result_subject'])?$_GET['result_subject']:'';
    $bag=isset($_GET['result_bag'])?$_GET['result_bag']:'';
    $period_scope=isset($_GET['dot_id'])&&$_GET['dot_id']!==''?' AND EXISTS (SELECT 1 FROM dia_diem_dot cfg WHERE cfg.dia_diem_id=dd.id AND cfg.dot_id='.(int)$_GET['dot_id'].')':'';
    return rows("SELECT b.id,b.so_phach,b.vang_thi,b.trang_thai_phach,t.id AS bag_id,t.ma_tui,m.id AS subject_id,m.ten_mon,dd.id AS location_id,dd.ten_dia_diem,p.ten_phong,hs.so_bao_danh,ts.ho_ten,d.diem,g.bai_thi_id AS matched FROM bai_thi b JOIN tui_bai_thi t ON t.id=b.tui_id JOIN phong_thi p ON p.id=t.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id JOIN mon_thi m ON m.id=b.mon_id JOIN ho_so hs ON hs.id=b.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id LEFT JOIN diem_thi d ON d.bai_thi_id=b.id LEFT JOIN ghep_phach g ON g.bai_thi_id=b.id AND g.so_phach=b.so_phach AND b.trang_thai_phach='da_cap' AND d.diem IS NOT NULL AND b.vang_thi=0 WHERE hs.ky_thi_id=?".$period_scope." AND (?='' OR dd.id=?) AND (?='' OR m.id=?) AND (?='' OR t.id=?) ORDER BY dd.id,m.id,t.id,b.id",array($kid,$location,$location,$subject,$subject,$bag,$bag));
}
if(isset($_GET['marking_export'])&&$_SERVER['REQUEST_METHOD']!=='POST'){
    need(allowed($markers),'Không có quyền xem kết quả chấm thi.');
    $mr_export=mr_data();$mr_reveal=isset($_GET['reveal'])&&$_GET['reveal']==='1';
    header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="ket-qua-cham-thi.csv"');echo "\xEF\xBB\xBF";
    $mr_out=fopen('php://output','w');fputcsv($mr_out,array('DiaDiem','MonThi','MaTui','SBD','HoTen','SoPhach','Diem'));
    foreach($mr_export as $r){$line=array($r['ten_dia_diem'],$r['ten_mon'],$r['ma_tui'],$mr_reveal&&$r['matched']?$r['so_bao_danh']:'Đã che',$mr_reveal&&$r['matched']?$r['ho_ten']:'Đã che',$r['so_phach'],$r['diem']);foreach($line as $i=>$v)if(preg_match('/^[=+@\-\t\r]/',(string)$v))$line[$i]="'".$v;fputcsv($mr_out,$line);}fclose($mr_out);exit;
}
