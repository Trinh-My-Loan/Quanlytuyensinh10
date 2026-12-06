<?php
// Controlled publication states; no database writes.
$state=array();$school_params=array();
function one($sql,$params){
    global $state;
    if(strpos($sql,'COUNT(*)')!==false)return $state;
    return array('ten_ky_thi'=>'Test','nam_hoc'=>'2026-2027','ngay_thi'=>'2026-06-01');
}
function rows($sql,$params){
    global $school_params;
    if(strpos($sql,'LEFT(kt.nam_hoc')!==false)return array();
    $school_params=$params;return array(array('id'=>1,'ten_truong'=>'THPT Test','so_luong'=>777,'diem_chuan_nv1'=>'24.50','diem_chuan_nv2'=>null,'diem_chuan_nv3'=>null));
}
function period_configuration($id){return array();}
function verify($ok,$message){if(!$ok)throw new Exception($message);}
require dirname(__FILE__).'/../candidate_admissions.php';
$period=array('id'=>1,'ky_thi_id'=>1,'trang_thai'=>'mo');
$cases=array(
    array(array('total'=>0,'pending'=>0,'published'=>0),false,'Chờ xét tuyển'),
    array(array('total'=>3,'pending'=>1,'published'=>0),false,'Chờ xét tuyển'),
    array(array('total'=>3,'pending'=>0,'published'=>0),false,'Chờ công bố'),
    array(array('total'=>3,'pending'=>0,'published'=>2),false,'Chờ công bố'),
    array(array('total'=>3,'pending'=>0,'published'=>3),true,'24.50'),
    array(array('total'=>3,'pending'=>1,'published'=>3),false,'Chờ xét tuyển')
);
foreach($cases as $case){
    $state=$case[0];$data=candidate_admission_data($period);
    verify($data['public']===$case[1],'Publication gate mismatch');
    verify(candidate_admission_cutoff('24.50',$data)===$case[2],'Cutoff leaked before publication');
}
$state=array('total'=>3,'pending'=>0,'published'=>3);$data=candidate_admission_data($period,"x' OR 1=1 --");
verify($school_params===array(1,"%x' OR 1=1 --%"),'Search must use bound parameters');
verify(candidate_admission_cutoff(null,$data)==='Chưa cập nhật','Missing cutoff is not zero');
verify(candidate_admission_cutoff('0',$data)==='0.00','A real zero cutoff stays zero');
echo "PASS: pending/private/partial/published states, search binding, null and zero cutoffs\n";
function h($value){return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}
function ui_messages(){}
function ui_status($value){return $value;}
function select_rows($label,$name,$rows,$selected,$blank){}
function candidate_url($panel){return '?panel='.$panel;}
function render_admission_page($result_state,$reveal){
    global $state;
    $state=$result_state;
    $_GET=$reveal?array('show_admission'=>'1'):array();
    $dot=array('id'=>1,'ky_thi_id'=>1,'ten_dot'=>'Test','trang_thai'=>'mo','ngay_mo'=>'2026-01-01','ngay_dong'=>'2026-12-31');
    $profile=array('id'=>1);$hid=1;$did=1;$profiles=array();$dots=array();
    ob_start();require dirname(__FILE__).'/../candidate_admissions_ui.php';return ob_get_clean();
}
$private=render_admission_page(array('total'=>3,'pending'=>0,'published'=>0),true);
verify(strpos($private,'admission-current-cutoff')===false,'Forged reveal exposed private table');
verify(strpos($private,'>777<')===false,'Private quota leaked into HTML');
$public=render_admission_page(array('total'=>3,'pending'=>0,'published'=>3),false);
verify(strpos($public,'admission-reveal')!==false,'Published page needs reveal button');
verify(strpos($public,'admission-current-cutoff')===false,'Published table opened without click');
$opened=render_admission_page(array('total'=>3,'pending'=>0,'published'=>3),true);
verify(strpos($opened,'admission-current-cutoff')!==false,'Published reveal must display table');
verify(strpos($opened,'>777<')!==false&&strpos($opened,'24.50')!==false,'Published table missing values');
echo "PASS: quota HTML hidden before publication and before click; published reveal works\n";
