<?php
function lr_ready(){return (bool)one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='dia_diem_thi_sinh'");}
function lr_schema(){run_sql('CREATE TABLE IF NOT EXISTS dia_diem_thi_sinh (dot_id INT NOT NULL,ho_so_id INT NOT NULL,dia_diem_id INT NULL,updated_by INT NOT NULL,updated_at DATETIME NOT NULL,PRIMARY KEY(dot_id,ho_so_id),INDEX idx_lr_site(dot_id,dia_diem_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8');}
function lr_rows($period,$site_id=0){
 if(!$period)return array();$override=lr_ready();
 $place=$override?'CASE WHEN lr.ho_so_id IS NOT NULL THEN lr.dia_diem_id ELSE ds.dia_diem_id END':'ds.dia_diem_id';
 $sql="SELECT hs.id,hs.so_bao_danh,hs.trang_thai,ts.ho_ten,ts.ngay_sinh,t.ten_truong AS middle_school,dd.id AS place_id,dd.ten_dia_diem,EXISTS(SELECT 1 FROM nguyen_vong nv WHERE nv.ho_so_id=hs.id AND nv.dot_id=?) AS has_wishes FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN truong t ON t.id=ts.truong_thcs_id LEFT JOIN dia_diem_thcs ds ON ds.truong_thcs_id=t.id AND ds.dot_id=? ".($override?'LEFT JOIN dia_diem_thi_sinh lr ON lr.ho_so_id=hs.id AND lr.dot_id=ds.dot_id ':'');
 // Overrides also cover candidates whose school has not been assigned yet.
 if($override)$sql=str_replace('lr.dot_id=ds.dot_id','lr.dot_id='.(int)$period['id'],$sql);
 $sql.=' LEFT JOIN dia_diem_dot cfg ON cfg.dia_diem_id='.$place.' AND cfg.dot_id='.(int)$period['id'].' LEFT JOIN dia_diem_thi dd ON dd.id=cfg.dia_diem_id WHERE hs.ky_thi_id=?';
 $params=array($period['id'],$period['id'],$period['ky_thi_id']);if($site_id){$sql.=' AND dd.id=?';$params[]=$site_id;}
 return rows($sql.' ORDER BY ts.ho_ten,hs.id',$params);
}
function lr_save(){
 global $staff,$account;need(allowed($staff),'Chỉ cán bộ/admin được cập nhật danh sách địa điểm.');
 $period=location_period_context(value('location_dot_id'),true);need(location_open_period($period),'Đợt đã đóng, không thể điều chỉnh danh sách.');need(in_array($period['exam_status'],array('nhan_ho_so','khoa_ho_so')),'Kỳ thi đã diễn ra, không thể điều chỉnh địa điểm.');
 $site=location_record(value('location_id'),$period);need($site['dot_id']==$period['id'],'Địa điểm không thuộc đợt.');$id=value('roster_profile');need(ctype_digit($id),'Chọn hồ sơ hợp lệ.');
 $profile=one('SELECT id,so_bao_danh FROM ho_so WHERE id=? AND ky_thi_id=? FOR UPDATE',array($id,$period['ky_thi_id']));need($profile,'Hồ sơ không thuộc kỳ thi.');
 need(trim((string)$profile['so_bao_danh'])==='','Thí sinh đã được cấp SBD, không thể thay đổi địa điểm.');
 need(!one('SELECT ho_so_id FROM phan_phong WHERE ho_so_id=?',array($id))&&!one('SELECT id FROM bai_thi WHERE ho_so_id=? LIMIT 1',array($id))&&!one('SELECT ho_so_id FROM ket_qua_xet_tuyen WHERE ho_so_id=? LIMIT 1',array($id)),'Thí sinh đã phân phòng, có bài thi hoặc kết quả xét tuyển, không thể đổi địa điểm.');
 $mode=value('roster_mode');need(in_array($mode,array('add','move','remove')),'Thao tác không hợp lệ.');
 if($mode!=='add'){$found=false;foreach(lr_rows($period,$site['id']) as $row)if($row['id']==$id)$found=true;need($found,'Thí sinh không còn trong địa điểm này.');}
 if($mode==='remove'){need(value('roster_confirmed')==='1','Xác nhận gỡ thí sinh khỏi địa điểm.');$target=null;}else{$target=$mode==='add'?$site['id']:value('roster_target');need(ctype_digit((string)$target),'Chọn địa điểm thi.');$destination=location_record($target,$period);need($destination['dot_id']==$period['id'],'Địa điểm đích không thuộc đợt.');}
 run_sql('INSERT INTO dia_diem_thi_sinh (dot_id,ho_so_id,dia_diem_id,updated_by,updated_at) VALUES (?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE dia_diem_id=VALUES(dia_diem_id),updated_by=VALUES(updated_by),updated_at=NOW()',array($period['id'],$id,$target,$account['id']));
 return array('dot_id'=>$period['id'],'id'=>$site['id']);
}
