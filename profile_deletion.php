<?php
require_once dirname(__FILE__).'/profile_management.php';
function pr_delete_reason($profile,$period){
    if(!pr_can_review($period))return 'Đợt đã xét hoặc có kết quả công bố.';
    foreach(array('bai_thi'=>'Hồ sơ đã có bài thi.','ket_qua_xet_tuyen'=>'Hồ sơ đã có kết quả xét tuyển.','don_phuc_khao'=>'Hồ sơ đã có đơn phúc khảo.') as $table=>$reason)if(one('SELECT ho_so_id FROM '.$table.' WHERE ho_so_id=? LIMIT 1',array($profile['id'])))return $reason;
    if(one('SELECT id FROM nguyen_vong WHERE ho_so_id=? AND dot_id<>? LIMIT 1',array($profile['id'],$period['id'])))return 'Hồ sơ đang được dùng trong đợt tuyển sinh khác.';
    return '';
}
function pr_delete_search($context,$term){
    global $staff;need(allowed($staff),'Chỉ cán bộ/admin được tìm hồ sơ để xóa.');
    if(!$context['period']||$term==='')return array();
    need(strlen($term)<=300,'Từ khóa tìm kiếm quá dài.');
    $query=pr_query($context);$pattern='%'.$term.'%';$profile_pattern='%'.preg_replace('/^HS0*/i','',$term).'%';
    $where=$query['where'].' AND (CAST(hs.id AS CHAR) LIKE ? OR ts.ho_ten LIKE ? OR ts.so_dinh_danh LIKE ? OR hs.so_bao_danh LIKE ?)';
    $params=array_merge($query['params'],array($profile_pattern,$pattern,$pattern,$pattern));
    $data=rows('SELECT hs.id,hs.so_bao_danh,hs.trang_thai,ts.ho_ten,ts.so_dinh_danh,kv.ten_khu_vuc'.$query['from'].$where.' ORDER BY hs.id DESC LIMIT 30',$params);
    foreach($data as $i=>$profile)$data[$i]['delete_reason']=pr_delete_reason($profile,$context['period']);
    return $data;
}
function pr_delete_profiles(){
    global $staff;need(allowed($staff),'Chỉ cán bộ/admin được xóa hồ sơ.');
    $context=pr_context();need($context['period'],'Chọn đợt tuyển sinh.');
    need(value('dot_id')===(string)$context['id'],'Đợt tuyển sinh không khớp.');
    need(value('delete_confirmed')==='1','Vui lòng xác nhận xóa hồ sơ đã chọn.');
    $input=isset($_POST['delete_ids'])?$_POST['delete_ids']:array();need(is_array($input)&&count($input)>0&&count($input)<=100,'Chọn từ 1 đến 100 hồ sơ để xóa.');
    $ids=array();foreach($input as $id){need(is_scalar($id)&&ctype_digit((string)$id)&&(int)$id>0,'Mã hồ sơ không hợp lệ.');$ids[(int)$id]=(int)$id;}sort($ids);
    rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');
    $period=one('SELECT * FROM dot_tuyen_sinh WHERE id=? FOR UPDATE',array($context['id']));need(pr_can_review($period),'Đợt không còn cho phép xóa hồ sơ.');$context['period']=$period;
    $query=pr_query($context);$marks=implode(',',array_fill(0,count($ids),'?'));
    $eligible=rows('SELECT hs.id'.$query['from'].$query['where'].' AND hs.id IN ('.$marks.')',array_merge($query['params'],$ids));
    need(count($eligible)===count($ids),'Hồ sơ đã chọn không còn thuộc bộ lọc, khu vực hoặc đợt đang xem. Vui lòng tìm lại.');
    foreach($ids as $id){$profile=one('SELECT * FROM ho_so WHERE id=? FOR UPDATE',array($id));need($profile,'Hồ sơ không còn tồn tại.');$reason=pr_delete_reason($profile,$period);need($reason==='','HS'.$id.': '.$reason);}
    foreach(array('ho_so_tai_lieu','ho_so_tiep_nhan','sbd_lich_su','phan_phong','nguyen_vong') as $table)run_sql('DELETE FROM '.$table.' WHERE ho_so_id IN ('.$marks.')',$ids);
    if(one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='dia_diem_thi_sinh'"))run_sql('DELETE FROM dia_diem_thi_sinh WHERE ho_so_id IN ('.$marks.')',$ids);
    if(admission_priority_ready())run_sql('DELETE FROM admission_profile_priority WHERE ho_so_id IN ('.$marks.')',$ids);
    if(admission_priority_ready())run_sql('DELETE FROM admission_profile_priority WHERE ho_so_id IN ('.$marks.')',$ids);
    $deleted=run_sql('DELETE FROM ho_so WHERE id IN ('.$marks.')',$ids);need($deleted->rowCount()===count($ids),'Số hồ sơ đã thay đổi. Vui lòng thử lại.');
    return count($ids);
}
