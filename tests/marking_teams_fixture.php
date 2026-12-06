<?php
// Run inside staff_management.php's isolated transaction and fixtures.
require_once 'marking_teams.php';
$teamUsers=array();
for($i=1;$i<=9;$i++){
 $base['ma_can_bo']='MT_TEST_'.$i;$base['hoten']='Marking teacher '.$i;$base['mon_id']=$subject2;
 $base['vai_tro']='cham_thi';$base['trang_thai']='hoat_dong';$base['gioi_han_ca']='10';
 $teamUsers[]=(string)staff_save_profile($base);
}
$mtPost=array('room_dot_id'=>(string)$dot,'room_place_id'=>(string)$place,'subject_id'=>(string)$subject2,'ten_to'=>'Test eight teachers','marker_ids'=>array_slice($teamUsers,0,8));
function mt_test_reject($post){$_POST=$post;$rejected=false;try{mt_save();}catch(Exception $e){$rejected=true;}sw_assert($rejected,'Invalid marking team accepted');}
mt_test_reject(array_merge($mtPost,array('marker_ids'=>array_slice($teamUsers,0,7))));
mt_test_reject(array_merge($mtPost,array('marker_ids'=>$teamUsers)));
mt_test_reject(array_merge($mtPost,array('marker_ids'=>array_fill(0,8,$teamUsers[0]))));
mt_test_reject(array_merge($mtPost,array('subject_id'=>(string)$subject)));
$_POST=$mtPost;mt_save();
sw_assert((int)one('SELECT COUNT(*) n FROM cham_thi_to WHERE dot_id=? AND mon_id=? AND ten_to=?',array($dot,$subject2,$mtPost['ten_to']))['n']===8,'Eight teachers not saved');
sw_assert(one('SELECT dia_diem_id FROM cham_thi_to_diem WHERE dot_id=? AND mon_id=? AND ten_to=?',array($dot,$subject2,$mtPost['ten_to']))['dia_diem_id']==$place,'Team site not persisted');
sw_assert(one('SELECT user_id FROM cham_thi_phan_cong WHERE dot_id=? AND mon_id=? AND user_id=?',array($dot,$subject,$p1))!==false,'Existing team was changed');
mt_test_reject(array_merge($mtPost,array('ten_to'=>'Another team')));
run_sql("UPDATE can_bo_ho_so SET trang_thai='tam_ngung' WHERE user_id=?",array($teamUsers[0]));
mt_test_reject($mtPost);
run_sql("UPDATE can_bo_ho_so SET trang_thai='hoat_dong' WHERE user_id=?",array($teamUsers[0]));
$_POST=$mtPost;mt_save();
sw_assert((int)one('SELECT COUNT(*) n FROM cham_thi_to WHERE dot_id=? AND mon_id=? AND ten_to=?',array($dot,$subject2,$mtPost['ten_to']))['n']===8,'Saving twice duplicated team');
