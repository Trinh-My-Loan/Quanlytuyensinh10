<?php
function phach_prefix($ma_tui){
    $digits=preg_replace('/[^0-9]/','',$ma_tui);
    need(strlen($digits)>=2,'Mã túi phải có ít nhất hai chữ số để cấp phách.');
    return substr($digits,0,2);
}
function phach_generate($ma_tui){
    $prefix=phach_prefix($ma_tui);$used=array();
    foreach(rows('SELECT so_phach FROM bai_thi WHERE so_phach LIKE ? UNION SELECT so_phach FROM nhat_ky_phach WHERE so_phach LIKE ?',array($prefix.'%',$prefix.'%')) as $r)$used[$r['so_phach']]=true;
    $available=array();for($i=0;$i<100;$i++){$code=$prefix.str_pad($i,2,'0',STR_PAD_LEFT);if(!isset($used[$code]))$available[]=$code;}
    need(count($available)>0,'Đã hết 100 số phách cho đầu mã '.$prefix.'. Không thể cấp thêm số không trùng; hãy dùng mã túi có đầu số khác.');
    $index=function_exists('random_int')?random_int(0,count($available)-1):mt_rand(0,count($available)-1);
    return $available[$index];
}
