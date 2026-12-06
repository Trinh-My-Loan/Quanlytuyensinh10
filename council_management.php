<?php
function council_url($changes=array()){
    $query=array('panel'=>'hoidong');
    foreach(array('dot_id','council_q','council_status','council_area','council_per_page','council_page') as $key)if(sw_get($key)!=='')$query[$key]=sw_get($key);
    foreach($changes as $key=>$value){if($value===null)unset($query[$key]);else $query[$key]=$value;}
    return 'trangchucanbo.php?'.http_build_query($query);
}
function council_status($council,$today){
    if($council['ngay_ket_thuc']<$today)return 'ket_thuc';
    if(!$council['member_count'])return 'chua_phan_cong';
    return $council['ngay_bat_dau']>$today?'da_phan_cong':'hoat_dong';
}
function council_dashboard_data($period_id){
    $params=array();$where='';if($period_id!==''){$where=' WHERE cfg.dot_id=?';$params[]=$period_id;}
    $councils=rows('SELECT hd.id,hd.ten_hoi_dong,cfg.dot_id,cfg.quyet_dinh,cfg.ngay_bat_dau,cfg.ngay_ket_thuc,dt.ten_dot FROM hoi_dong hd JOIN hoi_dong_dot cfg ON cfg.hoi_dong_id=hd.id JOIN dot_tuyen_sinh dt ON dt.id=cfg.dot_id'.$where.' ORDER BY hd.id DESC',$params);
    $members=rows("SELECT pc.hoi_dong_id,u.id,u.hoten,pc.nhiem_vu,COALESCE(tv.trang_thai,'hoat_dong') AS trang_thai,COALESCE(cb.trang_thai,'hoat_dong') AS staff_status FROM phan_cong pc JOIN users u ON u.id=pc.user_id LEFT JOIN hoi_dong_thanh_vien tv ON tv.hoi_dong_id=pc.hoi_dong_id AND tv.user_id=pc.user_id LEFT JOIN can_bo_ho_so cb ON cb.user_id=u.id");
    $members_by_council=array();foreach($members as $member)if($member['trang_thai']==='hoat_dong'&&$member['staff_status']!=='da_xoa')$members_by_council[$member['hoi_dong_id']][]=$member;
    $places=rows('SELECT cfg.dot_id,dd.id,dd.ten_dia_diem,COUNT(p.id) AS room_count FROM dia_diem_dot cfg JOIN dia_diem_thi dd ON dd.id=cfg.dia_diem_id LEFT JOIN phong_thi p ON p.dia_diem_id=dd.id'.$where.' GROUP BY cfg.dot_id,dd.id,dd.ten_dia_diem ORDER BY dd.ten_dia_diem',$params);
    $by_period=array();$room_count=0;foreach($places as $place){$by_period[$place['dot_id']][]=$place;$room_count+=(int)$place['room_count'];}
    $people=array();$active=0;$unassigned=0;
    foreach($councils as $i=>$council){
        $council['members']=isset($members_by_council[$council['id']])?$members_by_council[$council['id']]:array();$council['member_count']=count($council['members']);$chairmen=array();
        foreach($council['members'] as $member){$people[$member['id']]=true;if($member['nhiem_vu']==='Chủ tịch')$chairmen[]=$member['hoten'];}
        $council['chairman']=implode(', ',$chairmen);$council['places']=isset($by_period[$council['dot_id']])?$by_period[$council['dot_id']]:array();$council['room_count']=0;
        foreach($council['places'] as $place)$council['room_count']+=(int)$place['room_count'];
        $council['status']=council_status($council,date('Y-m-d'));if($council['status']==='hoat_dong')$active++;if($council['status']==='chua_phan_cong')$unassigned++;$councils[$i]=$council;
    }
    $quick=one('SELECT COUNT(DISTINCT pc.user_id) AS invigilators FROM phong_thi_can_bo pc JOIN phong_thi p ON p.id=pc.phong_id JOIN dia_diem_dot cfg ON cfg.dia_diem_id=p.dia_diem_id'.$where,$params);
    $exam=one('SELECT kt.ngay_thi FROM ky_thi kt JOIN dot_tuyen_sinh cfg ON cfg.ky_thi_id=kt.id'.($period_id!==''?' WHERE cfg.id=?':'').' ORDER BY ABS(DATEDIFF(kt.ngay_thi,CURDATE())),kt.id DESC LIMIT 1',$params);
    return array('rows'=>$councils,'total'=>count($councils),'active'=>$active,'unassigned'=>$unassigned,'staff'=>count($people),'places'=>count($places),'rooms'=>$room_count,'invigilators'=>$quick?(int)$quick['invigilators']:0,'exam_date'=>$exam?$exam['ngay_thi']:null);
}
