<?php
$owned=true;$published=false;$fixture_result=array();
function one($sql,$params){
    global $owned,$published,$fixture_result;
    if(strpos($sql,'ts.user_id=?')!==false)return $owned?array('id'=>1,'ho_ten'=>'Test Student','so_bao_danh'=>'TEST001','nam_hoc'=>'2026-2027'):false;
    if(strpos($sql,'da_cong_bo=1')!==false)return $published?$fixture_result:false;
    throw new Exception('Unexpected query');
}
function rows($sql,$params){return array(array('thu_tu'=>1,'truong_id'=>10,'ten_truong'=>'School A'),array('thu_tu'=>2,'truong_id'=>20,'ten_truong'=>'School B'),array('thu_tu'=>3,'truong_id'=>30,'ten_truong'=>'School C'));}
function period_configuration($id){return array();}
function check_result($ok,$message){if(!$ok)throw new Exception($message);}
require dirname(__FILE__).'/../candidate_results.php';
$fixture_result=array('trang_thai'=>'trung_tuyen','thu_tu_trung_tuyen'=>2,'truong_trung_tuyen_id'=>20,'diem_xet_tuyen'=>'24.75','ten_truong'=>'School B','ma_truong'=>'B','ghi_chu'=>'Published note');
$private=candidate_result_data(1,1,1);check_result($private['result']===false,'Unpublished result leaked');
check_result(candidate_wish_result($private['wishes'][0],false)['style']==='waiting','Private wish result leaked');
$published=true;$data=candidate_result_data(1,1,1);
$first=candidate_wish_result($data['wishes'][0],$data['result']);$won=candidate_wish_result($data['wishes'][1],$data['result']);$last=candidate_wish_result($data['wishes'][2],$data['result']);
check_result($first['style']==='failed'&&$won['style']==='passed'&&$last['style']==='skipped','Wrong priority allocation display');
check_result(strpos($last['note'],'2')!==false,'Skipped wish needs winning priority');
$fixture_result['trang_thai']='khong_du_dieu_kien';$bad=candidate_wish_result($data['wishes'][0],$fixture_result);check_result($bad['label']==='Không đủ điều kiện','Ineligible state missing');
$owned=false;check_result(candidate_result_data(2,1,1)===false,'Unowned profile data leaked');$owned=true;
function h($value){return htmlspecialchars((string)$value,ENT_QUOTES,'UTF-8');}
function ui_messages(){}
function select_rows($label,$name,$rows,$selected,$blank){}
function render_results($is_published){
    global $published;$published=$is_published;
    $profile=array('id'=>1);$dot=array('id'=>1);$hid=1;$did=1;$profiles=array();$dots=array();
    ob_start();require dirname(__FILE__).'/../candidate_results_ui.php';return ob_get_clean();
}
$account=array('id'=>1);$fixture_result['trang_thai']='trung_tuyen';
$html=render_results(false);check_result(strpos($html,'24.75')===false&&strpos($html,'Published note')===false,'Private values in HTML');
$html=render_results(true);check_result(strpos($html,'24.75')!==false&&strpos($html,'School B')!==false,'Published values missing');
echo "PASS: ownership, publication, HTML privacy, winning wish, skipped lower wishes and ineligible state\n";
