<?php
date_default_timezone_set('Asia/Ho_Chi_Minh');
$windows=array();$checks=0;
function one($sql,$params=array()){global $windows;if(strpos($sql,'information_schema')!==false)return array('TABLE_NAME'=>'workflow_time_config');return array('config'=>json_encode($windows));}
function check_time($condition){global $checks;$checks++;if(!$condition)throw new Exception('Failed timing check '.$checks);}
require dirname(__FILE__).'/../candidate_timing.php';
$dot=array('id'=>1,'trang_thai'=>'mo','ngay_mo'=>'2026-12-01','ngay_dong'=>'2026-12-05');
check_time(candidate_window_reason($dot,'wishes',strtotime('2026-12-05 23:59:59'))==='');
check_time(candidate_window_reason($dot,'wishes',strtotime('2026-12-06'))==='Đã hết thời gian đăng ký nguyện vọng.');
check_time(candidate_window_reason($dot,'wishes',strtotime('2026-11-30'))==='Chưa đến thời gian đăng ký nguyện vọng.');
check_time(candidate_window_reason($dot,'appeals')==='Chưa có lịch đăng ký phúc khảo.');
$windows['appeals']=array('start'=>'2026-12-10T08:00','end'=>'2026-12-12T17:00','locked'=>false);
check_time(candidate_window_reason($dot,'appeals',strtotime('2026-12-10 08:00'))==='');
check_time(candidate_window_reason($dot,'appeals',strtotime('2026-12-12 17:00:01'))==='Đã hết thời gian đăng ký phúc khảo.');
$windows['appeals']['locked']=true;
check_time(candidate_window_reason($dot,'appeals',strtotime('2026-12-11'))==='Đã khóa thời gian đăng ký phúc khảo.');
$windows['profile']=array('start'=>'2026-12-06T00:00','end'=>'2026-12-08T23:59','locked'=>false);
check_time(candidate_window_reason($dot,'profile',strtotime('2026-12-07'))==='');
check_time(candidate_window_reason($dot,'wishes',strtotime('2026-12-07'))!=='');
$dot['trang_thai']='khoa';check_time(candidate_window_reason($dot,'profile',strtotime('2026-12-07'))!=='');
echo 'Candidate timing: '.$checks." checks passed\n";
