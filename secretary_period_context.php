<?php
function secretary_open_period(){
    if(isset($_GET['dot_id'])&&is_scalar($_GET['dot_id'])&&ctype_digit((string)$_GET['dot_id'])){
        $period=one("SELECT * FROM dot_tuyen_sinh WHERE id=? AND trang_thai='mo'",array($_GET['dot_id']));if($period)return $period;
    }
    if(isset($_GET['ky_thi'])&&is_scalar($_GET['ky_thi'])&&ctype_digit((string)$_GET['ky_thi'])){
        $period=one("SELECT * FROM dot_tuyen_sinh WHERE ky_thi_id=? AND trang_thai='mo' ORDER BY id DESC LIMIT 1",array($_GET['ky_thi']));if($period)return $period;
    }
    return one("SELECT * FROM dot_tuyen_sinh WHERE trang_thai='mo' ORDER BY id DESC LIMIT 1");
}
