<?php
function admission_priority_ready(){return (bool)one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='admission_profile_priority'");}
function ap_rules($dot){return admission_priority_ready()?rows('SELECT * FROM admission_priority_rule WHERE dot_id=? ORDER BY points DESC,code',array($dot)):array();}
function ap_profiles($dot){
    $map=array();if(admission_priority_ready())foreach(rows('SELECT a.ho_so_id,r.code,r.label,r.points FROM admission_profile_priority a JOIN admission_priority_rule r ON r.dot_id=a.dot_id AND r.code=a.rule_code WHERE a.dot_id=?',array($dot)) as $r)$map[$r['ho_so_id']]=$r;return $map;
}
function ap_profile($dot,$hid){$map=ap_profiles($dot);return isset($map[$hid])?$map[$hid]:array('code'=>'','label'=>'Không thuộc đối tượng ưu tiên','points'=>0);}
function admission_priority_action($action){
    global $staff;need(allowed($staff),'Chỉ cán bộ tuyển sinh được thiết lập ưu tiên.');need(admission_priority_ready(),'Chưa cài đặt dữ liệu ưu tiên.');
    $period=one('SELECT * FROM dot_tuyen_sinh WHERE id=? FOR UPDATE',array(value('dot_id')));need($period,'Không tìm thấy đợt tuyển sinh.');
    need(!in_array($period['trang_thai'],array('da_xet','cong_bo'))&&!one('SELECT k.ho_so_id FROM ket_qua_xet_tuyen k WHERE k.dot_id=? AND k.da_cong_bo=1 LIMIT 1',array($period['id'])),'Mở lại đợt đã xét/công bố trước khi sửa ưu tiên.');
    if($action==='priority_rule_save'){
        $code=strtoupper(value('priority_code'));$label=value('priority_label');$points=value('priority_points');
        need(preg_match('/^[A-Z0-9_\-]{1,30}$/',$code),'Mã đối tượng gồm tối đa 30 chữ, số, gạch ngang hoặc gạch dưới.');need(mb_strlen($label,'UTF-8')>0&&mb_strlen($label,'UTF-8')<=150,'Nhập tên đối tượng tối đa 150 ký tự.');
        need(is_numeric($points)&&$points>=0&&$points<=99.99&&abs($points*100-round($points*100))<0.00001,'Điểm ưu tiên từ 0 đến 99.99, tối đa hai chữ số thập phân.');
        run_sql('INSERT INTO admission_priority_rule(dot_id,code,label,points) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE label=VALUES(label),points=VALUES(points)',array($period['id'],$code,$label,$points));
        $_SESSION['notice']='Đã lưu mức ưu tiên. Hồ sơ thuộc đối tượng này tự áp dụng điểm mới.';
    }else{
        $profile=one('SELECT id FROM ho_so WHERE id=? AND ky_thi_id=? FOR UPDATE',array(value('ho_so_id'),$period['ky_thi_id']));need($profile,'Hồ sơ không thuộc kỳ thi của đợt này.');$code=value('priority_code');
        if($code==='')run_sql('DELETE FROM admission_profile_priority WHERE dot_id=? AND ho_so_id=?',array($period['id'],$profile['id']));
        else{need(one('SELECT code FROM admission_priority_rule WHERE dot_id=? AND code=?',array($period['id'],$code)),'Đối tượng ưu tiên không thuộc đợt này.');run_sql('INSERT INTO admission_profile_priority(dot_id,ho_so_id,rule_code) VALUES (?,?,?) ON DUPLICATE KEY UPDATE rule_code=VALUES(rule_code)',array($period['id'],$profile['id'],$code));}
        $_SESSION['notice']='Đã cập nhật đối tượng ưu tiên. Điểm được tính theo thiết lập xét tuyển.';
    }
    run_sql('DELETE FROM ket_qua_xet_tuyen WHERE dot_id=?',array($period['id']));
}
