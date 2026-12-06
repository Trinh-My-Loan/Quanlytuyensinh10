<?php
function ia_export(){
    global $staff;need(allowed($staff),'Không có quyền xuất phân công.');require_once dirname(__FILE__).'/staff_management.php';
    $dot=isset($_GET['dot_id'])?$_GET['dot_id']:0;$place=isset($_GET['dia_diem'])?$_GET['dia_diem']:0;$subject=isset($_GET['subject_id'])?$_GET['subject_id']:0;$room=isset($_GET['room_id'])?$_GET['room_id']:'';
    $ctx=room_context($dot,$place);$valid=false;foreach($ctx['subjects'] as $s)if($s['mon_id']==$subject)$valid=true;need($valid,'Môn thi không thuộc đợt đang chọn.');
    $data=rows("SELECT p.ten_phong,m.ten_mon,dd.ten_dia_diem,u.hoten,cb.ma_can_bo,cb.dien_thoai,cb.vai_tro AS roles,t.ten_truong,pc.vai_tro FROM phong_thi p JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id JOIN mon_thi m ON m.id=? LEFT JOIN phong_thi_can_bo pc ON pc.phong_id=p.id AND pc.mon_id=m.id LEFT JOIN users u ON u.id=pc.user_id LEFT JOIN can_bo_ho_so cb ON cb.user_id=u.id LEFT JOIN truong t ON t.id=cb.truong_id WHERE p.dia_diem_id=? AND (?='' OR p.id=?) ORDER BY p.id,pc.vai_tro",array($subject,$place,$room,$room));
    header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="phan-cong-coi-thi.csv"');echo "\xEF\xBB\xBF";$out=fopen('php://output','w');fputcsv($out,array('DiaDiem','PhongThi','MonThi','NgayBuoi','VaiTro','MaCB','HoTen','TruongCongTac','DienThoai'));
    foreach($data as $r){$line=array($r['ten_dia_diem'],$r['ten_phong'],$r['ten_mon'],implode(' / ',room_subject_slots($ctx['settings'],$subject)),$r['vai_tro']===null?'Chưa phân công':($r['vai_tro']==='chinh'?'Giám thị 1':'Giám thị 2'),$r['ma_can_bo'],$r['hoten'],$r['ten_truong'],$r['dien_thoai']);foreach($line as $i=>$v)if(preg_match('/^[=+@\-\t\r]/',(string)$v))$line[$i]="'".$v;fputcsv($out,$line);}fclose($out);exit;
}
