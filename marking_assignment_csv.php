<?php
function ma_export(){
    global $staff;need(allowed($staff),'Không có quyền xuất phân công.');require_once dirname(__FILE__).'/staff_management.php';
    $dot=isset($_GET['dot_id'])?$_GET['dot_id']:0;$subject=isset($_GET['subject_id'])?$_GET['subject_id']:0;$team=isset($_GET['ten_to'])?$_GET['ten_to']:'Tổ 1';
    $data=rows("SELECT m.ten_mon,COALESCE(ct.ten_to,'Tổ 1') AS ten_to,u.hoten,cb.ma_can_bo,cb.dien_thoai,t.ten_truong FROM cham_thi_phan_cong pc JOIN mon_thi m ON m.id=pc.mon_id JOIN users u ON u.id=pc.user_id LEFT JOIN can_bo_ho_so cb ON cb.user_id=u.id LEFT JOIN truong t ON t.id=cb.truong_id LEFT JOIN cham_thi_to ct ON ct.dot_id=pc.dot_id AND ct.mon_id=pc.mon_id AND ct.user_id=pc.user_id WHERE pc.dot_id=? AND pc.mon_id=? AND COALESCE(ct.ten_to,'Tổ 1')=? ORDER BY u.hoten",array($dot,$subject,$team));
    $slots=marking_slots(period_configuration($dot),$subject);header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="phan-cong-cham-thi.csv"');echo "\xEF\xBB\xBF";$out=fopen('php://output','w');fputcsv($out,array('MonThi','ToCham','NgayBuoi','MaCB','HoTen','TruongCongTac','DienThoai'));
    foreach($data as $r){$line=array($r['ten_mon'],$r['ten_to'],implode(' / ',$slots),$r['ma_can_bo'],$r['hoten'],$r['ten_truong'],$r['dien_thoai']);foreach($line as $i=>$v)if(preg_match('/^[=+@\-\t\r]/',(string)$v))$line[$i]="'".$v;fputcsv($out,$line);}fclose($out);exit;
}
