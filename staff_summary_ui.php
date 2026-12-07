<?php
require_once dirname(__FILE__).'/staff_site_directory.php';
$ss_people=array();foreach($sw_people as $ss_person)$ss_people[$ss_person['id']]=true;
$ss_groups=isset($sd_groups)?$sd_groups:sd_load($sw_dot);
$ss_assigned=array();$ss_invigilators=array();$ss_markers=array();$ss_secretaries=array();$ss_chairs=array();
foreach($ss_groups as $ss_kind=>$ss_places)foreach($ss_places as $ss_members)foreach($ss_members as $ss_uid=>$ss_role){
    if(!isset($ss_people[$ss_uid]))continue;$ss_assigned[$ss_uid]=true;
    if($ss_role==='can_bo'){if($ss_kind==='coi_thi')$ss_invigilators[$ss_uid]=true;else $ss_markers[$ss_uid]=true;}
    if($ss_role==='thu_ky')$ss_secretaries[$ss_uid]=true;
    if($ss_role==='lanh_dao')$ss_chairs[$ss_uid]=true;
}
foreach(rows('SELECT DISTINCT user_id FROM cham_thi_phan_cong WHERE dot_id=?',array($sw_dot)) as $ss_row)if(isset($ss_people[$ss_row['user_id']])){$ss_markers[$ss_row['user_id']]=true;$ss_assigned[$ss_row['user_id']]=true;}
foreach(rows("SELECT pc.user_id,pc.nhiem_vu FROM phan_cong pc JOIN hoi_dong_dot hd ON hd.hoi_dong_id=pc.hoi_dong_id LEFT JOIN hoi_dong_thanh_vien tv ON tv.hoi_dong_id=pc.hoi_dong_id AND tv.user_id=pc.user_id WHERE hd.dot_id=? AND (tv.trang_thai IS NULL OR tv.trang_thai='hoat_dong')",array($sw_dot)) as $ss_row){
    $ss_uid=$ss_row['user_id'];if(!isset($ss_people[$ss_uid]))continue;$ss_assigned[$ss_uid]=true;
    if($ss_row['nhiem_vu']==='Thư ký')$ss_secretaries[$ss_uid]=true;

}
$ss_counts=array('Tổng cán bộ'=>count($ss_people),'Cán bộ coi thi'=>count($ss_invigilators),'Cán bộ chấm thi'=>count($ss_markers),'Cán bộ chưa phân công'=>count(array_diff_key($ss_people,$ss_assigned)),'Thư ký'=>count($ss_secretaries),'Trưởng điểm thi'=>count($ss_chairs));
?>
<div class="staff-summary" aria-label="Thống kê cán bộ trong đợt tuyển sinh">
<?php foreach($ss_counts as $ss_label=>$ss_count){ ?><div class="staff-summary-item"><span><?php echo h($ss_label); ?></span><strong><?php echo (int)$ss_count; ?></strong></div><?php } ?>
</div>
<style>.staff-summary{display:grid;grid-template-columns:repeat(6,minmax(0,1fr));gap:12px;margin:-8px 0 24px}.staff-summary-item{padding:17px 15px;background:#fff;border:1px solid #dce6f4;border-radius:12px;display:flex;flex-direction:column;gap:12px;min-width:0}.staff-summary-item span{font-size:12px;color:#607795;line-height:1.5}.staff-summary-item strong{font-size:27px;color:#1764cc;line-height:1}.staff-summary-item:nth-child(4){background:#fffaf0;border-color:#f3e2b8}.staff-summary-item:nth-child(4) strong{color:#b97712}@media(max-width:1150px){.staff-summary{grid-template-columns:repeat(3,minmax(0,1fr))}}@media(max-width:600px){.staff-summary{grid-template-columns:repeat(2,minmax(0,1fr))}}</style>
