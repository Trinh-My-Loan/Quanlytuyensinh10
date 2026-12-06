<?php
// Shared candidate deadlines. Workflow hours override the period's date-only defaults.
function candidate_window($dot,$stage){
    if(!$dot)return array();
    $exists=one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='workflow_time_config'");
    $row=$exists?one('SELECT config FROM workflow_time_config WHERE dot_id=?',array($dot['id'])):false;
    $config=$row?json_decode($row['config'],true):array();
    if(isset($config[$stage])&&!empty($config[$stage]['start'])&&!empty($config[$stage]['end']))return $config[$stage];
    if($stage==='wishes'||$stage==='profile')return array('start'=>$dot['ngay_mo'].'T00:00','end'=>$dot['ngay_dong'].'T23:59:59','locked'=>false);
    return array();
}
function candidate_window_reason($dot,$stage,$now=null){
    $labels=array('wishes'=>'đăng ký nguyện vọng','appeals'=>'đăng ký phúc khảo','profile'=>'cập nhật hồ sơ');
    $label=$labels[$stage];$window=candidate_window($dot,$stage);if($now===null)$now=time();
    if(!$dot)return 'Chưa có đợt tuyển sinh phù hợp với hồ sơ.';
    if(!$window)return 'Chưa có lịch '.$label.'.';
    if($now>strtotime($window['end']))return 'Đã hết thời gian '.$label.'.';
    if($now<strtotime($window['start']))return 'Chưa đến thời gian '.$label.'.';
    if(!empty($window['locked']))return 'Đã khóa thời gian '.$label.'.';
    if($stage!=='appeals'&&$dot['trang_thai']!=='mo')return 'Đợt tuyển sinh đã khóa. Bạn chỉ có thể xem thông tin đã lưu.';
    return '';
}
function candidate_default_profile($user_id){
    return one("SELECT hs.id,dt.id AS dot_id FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN dot_tuyen_sinh dt ON dt.ky_thi_id=hs.ky_thi_id WHERE ts.user_id=? ORDER BY CASE WHEN dt.trang_thai='mo' AND CURDATE() BETWEEN dt.ngay_mo AND dt.ngay_dong THEN 0 WHEN dt.trang_thai='mo' THEN 1 ELSE 2 END,dt.ngay_mo DESC,dt.id DESC,hs.id DESC LIMIT 1",array($user_id));
}
