<?php
if(!function_exists('sd_save')){
function sd_save(){
    $dot=value('directory_dot');$site=value('directory_site');$kind=value('directory_kind');$uid=value('directory_user');$role=value('directory_role');
    need(in_array($kind,array('coi_thi','cham_thi'))&&in_array($role,array('thu_ky','lanh_dao')),'Chỉ được thêm thư ký hoặc trưởng điểm thi tại đây.');
    need(ctype_digit($uid)&&one('SELECT dia_diem_id FROM dia_diem_dot WHERE dot_id=? AND dia_diem_id=?',array($dot,$site)),'Địa điểm hoặc cán bộ không hợp lệ.');
    $person=one("SELECT u.id FROM users u LEFT JOIN can_bo_ho_so cb ON cb.user_id=u.id WHERE u.id=? AND u.role IN ('canbo','admin','thuky','coithi','chamthi') AND (cb.trang_thai IS NULL OR cb.trang_thai='hoat_dong')",array($uid));need($person,'Cán bộ không hoạt động.');
    $groups=sd_load($dot);foreach($groups[$kind] as $members)need(!isset($members[$uid]),'Cán bộ đã có phân công trong danh sách này.');
    $settings=period_configuration($dot);$settings['staff_site_duties'][$kind][$site][$uid]=$role;
    run_sql('INSERT INTO dot_cau_hinh(dot_id,cau_hinh) VALUES (?,?) ON DUPLICATE KEY UPDATE cau_hinh=VALUES(cau_hinh)',array($dot,json_encode($settings)));
    $_SESSION['notice']='Đã thêm thư ký / trưởng điểm thi tại địa điểm.';
}
function sd_load($dot){
    $settings=period_configuration($dot);$groups=isset($settings['staff_site_duties'])?$settings['staff_site_duties']:array();
    foreach(array('coi_thi','cham_thi') as $kind)if(!isset($groups[$kind]))$groups[$kind]=array();
    foreach(rows('SELECT DISTINCT cb.user_id,p.dia_diem_id FROM phong_thi_can_bo cb JOIN phong_thi p ON p.id=cb.phong_id JOIN dia_diem_dot cfg ON cfg.dia_diem_id=p.dia_diem_id WHERE cfg.dot_id=?',array($dot)) as $r)if(!isset($groups['coi_thi'][$r['dia_diem_id']][$r['user_id']]))$groups['coi_thi'][$r['dia_diem_id']][$r['user_id']]='can_bo';
    foreach(rows('SELECT DISTINCT pc.user_id,b.dia_diem_id FROM cham_thi_phan_cong pc JOIN cham_thi_to ct ON ct.dot_id=pc.dot_id AND ct.mon_id=pc.mon_id AND ct.user_id=pc.user_id JOIN cham_thi_to_diem b ON b.dot_id=ct.dot_id AND b.mon_id=ct.mon_id AND b.ten_to=ct.ten_to WHERE pc.dot_id=?',array($dot)) as $r)if(!isset($groups['cham_thi'][$r['dia_diem_id']][$r['user_id']]))$groups['cham_thi'][$r['dia_diem_id']][$r['user_id']]='can_bo';
    foreach(rows("SELECT pc.user_id,pc.nhiem_vu FROM phan_cong pc JOIN hoi_dong_dot hd ON hd.hoi_dong_id=pc.hoi_dong_id LEFT JOIN hoi_dong_thanh_vien tv ON tv.hoi_dong_id=pc.hoi_dong_id AND tv.user_id=pc.user_id WHERE hd.dot_id=? AND pc.nhiem_vu IN ('Chủ tịch','Phó chủ tịch','Thư ký') AND (tv.trang_thai IS NULL OR tv.trang_thai='hoat_dong')",array($dot)) as $r)if(isset($settings['council_member_places'][$r['user_id']]))foreach(array('coi_thi','cham_thi') as $kind)$groups[$kind][$settings['council_member_places'][$r['user_id']]][$r['user_id']]=$r['nhiem_vu']==='Thư ký'?'thu_ky':'lanh_dao';
    return $groups;
}
}
if(isset($sw_tab)&&$sw_tab==='1'){
$sd_sites=rows('SELECT dd.id,dd.ten_dia_diem FROM dia_diem_dot cfg JOIN dia_diem_thi dd ON dd.id=cfg.dia_diem_id WHERE cfg.dot_id=? ORDER BY dd.ten_dia_diem',array($sw_dot));
$sd_groups=sd_load($sw_dot);$sd_assigned=array();$sd_people=array();foreach($sw_people as $sd_person)$sd_people[$sd_person['id']]=$sd_person;
foreach($sd_groups as $sd_places)foreach($sd_places as $sd_members)foreach($sd_members as $sd_id=>$sd_role)$sd_assigned[$sd_id]=true;
}
