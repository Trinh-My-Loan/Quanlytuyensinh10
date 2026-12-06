<?php
function candidate_home_data($user_id){
    $profiles=rows('SELECT hs.id,hs.ky_thi_id,hs.so_bao_danh,hs.trang_thai,ts.ho_ten,t.ten_truong AS school_name FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN truong t ON t.id=ts.truong_thcs_id WHERE ts.user_id=? ORDER BY hs.id DESC',array($user_id));
    $profile=$profiles?$profiles[0]:false;
    $preferred=candidate_default_profile($user_id);if($preferred)foreach($profiles as $row)if($row['id']==$preferred['id'])$profile=$row;
    if(isset($_GET['ho_so_id'])&&is_scalar($_GET['ho_so_id']))foreach($profiles as $row)if((string)$row['id']===(string)$_GET['ho_so_id'])$profile=$row;
    $periods=$profile?rows("SELECT * FROM dot_tuyen_sinh WHERE ky_thi_id=? ORDER BY CASE WHEN trang_thai='mo' AND CURDATE() BETWEEN ngay_mo AND ngay_dong THEN 0 WHEN trang_thai='mo' THEN 1 ELSE 2 END,ngay_mo DESC,id DESC",array($profile['ky_thi_id'])):array();
    $period=$periods?$periods[0]:false;
    if(isset($_GET['dot_id'])&&is_scalar($_GET['dot_id']))foreach($periods as $row)if((string)$row['id']===(string)$_GET['dot_id'])$period=$row;
    $published=$profile&&$period?one("SELECT ho_so_id FROM ket_qua_xet_tuyen WHERE ho_so_id=? AND dot_id=? AND da_cong_bo=1 AND trang_thai<>'cho_xet'",array($profile['id'],$period['id'])):false;
    return array('profile'=>$profile,'period'=>$period,'settings'=>$period?period_configuration($period['id']):array(),'published'=>(bool)$published,'notices'=>rows('SELECT id,tieu_de,noi_dung,ngay_dang FROM thong_bao WHERE ngay_dang<=CURDATE() ORDER BY ngay_dang DESC,id DESC LIMIT 20'));
}
