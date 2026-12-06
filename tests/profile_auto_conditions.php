<?php
$test_wishes=array(array('thu_tu'=>1,'truong_id'=>10,'cap_hoc'=>'THPT','so_luong'=>null));
function rows($sql,$params=array()){global $test_wishes;return $test_wishes;}
function period_configuration($id){return array('max_wishes'=>3,'schools'=>array(1));}
function check_auto($ok,$message){if(!$ok)throw new Exception($message);}
require dirname(__FILE__).'/../profile_management.php';
$profile=array('id'=>1,'trang_thai'=>'nhap','ho_ten'=>'Test','so_dinh_danh'=>'099000000001','ngay_sinh'=>'2011-01-01','dien_thoai_1'=>'0912345678','email'=>'student@example.test','tinh_thanh'=>'Test city','phuong_xa'=>'Test ward','truong_thcs_id'=>1);$period=array('id'=>1);
check_auto(pr_auto_reason($profile,$period)!=='','Draft automatically approved');
$profile['trang_thai']='da_nop';check_auto(pr_auto_reason($profile,$period)==='','Submitted valid profile blocked by unassigned quota');
$test_wishes=array();check_auto(pr_auto_reason($profile,$period)!=='','Missing wishes accepted');
$test_wishes=array(array('thu_tu'=>1,'truong_id'=>10,'cap_hoc'=>'THCS','so_luong'=>null));check_auto(pr_auto_reason($profile,$period)!=='','Invalid wish school accepted');
$profile['trang_thai']='tu_choi';check_auto(pr_auto_reason($profile,$period)!=='','Rejected profile automatically approved');
echo "PASS: draft/submitted/rejected states, no-quota wishes and invalid wishes\n";
