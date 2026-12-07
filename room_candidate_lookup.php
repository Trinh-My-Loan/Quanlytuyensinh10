<?php
function rd_lookup_candidate($context,$code){
    $code=strtoupper(preg_replace('/[\s-]+/','',trim($code)));need(preg_match('/^(?:HS)?([0-9]{1,10})$/',$code,$match),'Nhập mã hồ sơ dạng HS000001.');if(!$context['period'])return false;
    $candidate=one('SELECT hs.id,hs.so_bao_danh,ts.ho_ten,t.ten_truong FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id LEFT JOIN truong t ON t.id=ts.truong_thcs_id WHERE hs.id=? AND hs.ky_thi_id=?',array((int)$match[1],$context['period']['ky_thi_id']));if(!$candidate)return false;
    $candidate['place_name']='';$candidate['room_name']='';$candidate['room_code']='';$candidate['goto']='';
    $assigned=rows('SELECT p.*,b.ma_phong,dd.ten_dia_diem,pp.so_ghe FROM phan_phong pp JOIN phong_thi p ON p.id=pp.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id LEFT JOIN phong_thi_bo_sung b ON b.phong_id=p.id WHERE pp.ho_so_id=? AND dd.ky_thi_id=? ORDER BY p.id',array($candidate['id'],$context['period']['ky_thi_id']));
    $allowed=array();foreach($context['places'] as $place)$allowed[$place['id']]=true;
    foreach($assigned as $room)if(isset($allowed[$room['dia_diem_id']])){$candidate['place_name']=$room['ten_dia_diem'];$candidate['room_name']=$room['ten_phong'];$candidate['room_code']=room_code($room);$candidate['goto']='trangchucanbo.php?'.http_build_query(array('panel'=>'phong','dot_id'=>$context['id'],'dia_diem'=>$room['dia_diem_id'],'room_id'=>$room['id'],'room_tab'=>'seating','seat_profile'=>$candidate['id'])).'#ssDiagram';break;}
    if($candidate['place_name']==='')foreach(lr_rows($context['period']) as $row)if($row['id']==$candidate['id']){$candidate['place_name']=$row['ten_dia_diem'];break;}
    return $candidate;
}
