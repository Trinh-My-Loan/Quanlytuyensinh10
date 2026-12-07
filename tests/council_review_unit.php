<?php
require dirname(__FILE__).'/../council_review.php';
function secretary_bag($id,$lock=false){if($id!=='10')throw new Exception('Invalid bag');}
function marking_council_data(){global $review_test_rows;return $review_test_rows;}
function check_review($ok){if(!$ok)throw new Exception('Review check failed');}
$base=array('id'=>'1','bag_id'=>'10','diem'=>'7.25','vang_thi'=>0,'so_phach'=>'1234','trang_thai_phach'=>'da_cap','review_status'=>'pending');
$review_test_rows=array($base);
foreach(array(array('id'=>'2','review_status'=>'approved'),array('id'=>'3','review_status'=>'returned'),array('id'=>'4','diem'=>null,'review_status'=>'unscored'),array('id'=>'5','vang_thi'=>1),array('id'=>'6','so_phach'=>null),array('id'=>'7','diem'=>11),array('id'=>'8','bag_id'=>'11'),array('id'=>'9','trang_thai_phach'=>'chua_cap')) as $changes)$review_test_rows[]=array_merge($base,$changes);
check_review(council_review_auto_ids('10')===array('1'));
check_review(council_review_badge(array('total'=>3,'approved'=>0))==='Chưa duyệt');
check_review(council_review_badge(array('total'=>3,'approved'=>1))==='Đã duyệt một phần');
check_review(council_review_badge(array('total'=>3,'approved'=>3))==='Đã duyệt đầy đủ');
$counts=council_review_counts($review_test_rows,'10');check_review($counts['total']===8&&$counts['approved']===1&&$counts['returned']===1&&$counts['unscored']===1);
check_review(!council_review_progress(array())['ready']);
check_review(council_review_progress(array($base))['ready']);
check_review(!council_review_progress(array($base,array_merge($base,array('diem'=>null))))['ready']);
check_review(council_review_progress(array($base,array_merge($base,array('vang_thi'=>1,'diem'=>null))))['ready']);
check_review(!council_review_progress(array(array_merge($base,array('diem'=>11))))['ready']);
check_review(council_review_auto_ids('all')===array('1','8'));
echo "PASS 11 council review checks\n";
