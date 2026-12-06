<?php
function invig_staff_gender_sql(){
    $col=one("SELECT TABLE_NAME,COLUMN_NAME FROM information_schema.COLUMNS WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('can_bo_ho_so','users') AND COLUMN_NAME IN ('gioi_tinh','gioitinh','gender') ORDER BY TABLE_NAME LIMIT 1");
    if(!$col)return "''";
    return ($col['TABLE_NAME']==='can_bo_ho_so'?'profile':'u').'.`'.$col['COLUMN_NAME'].'`';
}
function invig_staff_gender_label($value){
    $key=strtolower(trim((string)$value));$labels=array('nam'=>'Nam','male'=>'Nam','nu'=>'Nữ','nữ'=>'Nữ','female'=>'Nữ','khac'=>'Khác','khác'=>'Khác','other'=>'Khác');
    return isset($labels[$key])?$labels[$key]:($key===''?'Chưa cập nhật':(string)$value);
}
