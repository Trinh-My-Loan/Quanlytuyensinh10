<?php
$score=null;$checks=0;
function need($ok,$message){if(!$ok)throw new Exception($message);}
function check_wish($ok,$message){global $checks;need($ok,$message);$checks++;}
function period_configuration($id){return array();}
function one($sql,$params=array()){return isset($params[0])&&$params[0]==10?array('id'=>10):false;}
function rows($sql,$params=array()){
 global $score;
 if(strpos($sql,'AS ten,')!==false)return array(array('id'=>10,'ten'=>'School without quota','so_luong'=>null));
 if(strpos($sql,'SELECT km.mon_id')===0)return array(array('mon_id'=>1,'ten_mon'=>'Math','he_so'=>1));
 if(strpos($sql,'SELECT hs.id,hs.so_bao_danh')===0)return array(array('id'=>1,'trang_thai'=>'da_duyet','diem_uu_tien'=>0,'diem_khu_vuc'=>0),array('id'=>2,'trang_thai'=>'da_duyet','diem_uu_tien'=>0,'diem_khu_vuc'=>0));
 if(strpos($sql,'SELECT hs.id AS ho_so_id')===0)return array(array('ho_so_id'=>1,'mon_id'=>1,'vang_thi'=>0,'diem'=>$score),array('ho_so_id'=>2,'mon_id'=>1,'vang_thi'=>0,'diem'=>$score===null?null:9));
 if(strpos($sql,'SELECT nv.ho_so_id')===0)return array(array('ho_so_id'=>1,'thu_tu'=>1,'truong_id'=>10,'cap_hoc'=>'THPT','so_luong'=>null),array('ho_so_id'=>2,'thu_tu'=>1,'truong_id'=>10,'cap_hoc'=>'THPT','so_luong'=>null));
 throw new Exception('Unexpected query: '.$sql);
}
require dirname(__FILE__).'/../candidate_schools.php';
require dirname(__FILE__).'/../admission_engine.php';
$period=array('id'=>1,'ky_thi_id'=>1,'delta'=>0);
$schools=candidate_wish_schools(1);check_wish(count($schools)===1&&$schools[0]['so_luong']===null,'School without seats must be selectable');
check_wish(candidate_wish_school_valid('10'),'Unassigned THPT rejected');check_wish(!candidate_wish_school_valid('99'),'Invalid school accepted');
$blocked=false;try{candidate_require_scores_for_quota($period);}catch(Exception $e){$blocked=true;}check_wish($blocked,'Quota allowed before scores');
$score=7;candidate_require_scores_for_quota($period);$source=admission_source(1,1);
check_wish($source['candidates'][0]['id']===2,'Scores must be sorted descending');
check_wish($source['candidates'][0]['eligible']&&$source['candidates'][1]['eligible'],'Unassigned quota must not invalidate wishes');
$quotas=array(array('truong_id'=>10,'so_luong'=>1,'diem_chuan_nv1'=>0,'diem_chuan_nv2'=>0,'diem_chuan_nv3'=>0));
$result=admission_evaluate($source,$quotas,$period);
check_wish($result['won']===1&&$result['results'][0]['ho_so_id']===2&&$result['results'][0]['trang_thai']==='trung_tuyen','Highest score must fill the single seat');
check_wish($result['results'][1]['trang_thai']==='khong_trung_tuyen','Registration above quota must remain valid but not admitted');
echo 'PASS '.$checks." wishes before quota checks\n";
