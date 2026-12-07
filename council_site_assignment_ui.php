<?php
$cs_settings=period_configuration($selected_council['dot_id']);
$cs_sites=rows('SELECT dd.id,dd.ten_dia_diem AS ten FROM dia_diem_dot cfg JOIN dia_diem_thi dd ON dd.id=cfg.dia_diem_id WHERE cfg.dot_id=? ORDER BY dd.ten_dia_diem',array($selected_council['dot_id']));
$cs_names=array();foreach($cs_sites as $cs_site)$cs_names[$cs_site['id']]=$cs_site['ten'];
?>
<section class="sw-card"><h2>Địa điểm của lãnh đạo và thư ký hội đồng</h2>
<p>Chọn địa điểm trong đợt để phân công chủ tịch, phó chủ tịch và thư ký. Bấm tên địa điểm để mở thông tin điểm thi.</p>
<?php $cs_count=0;foreach($council_members as $cs_member){if(!in_array($cs_member['nhiem_vu'],array('Chủ tịch','Phó chủ tịch','Thư ký')))continue;$cs_count++;
$cs_place=isset($cs_settings['council_member_places'][$cs_member['id']])?$cs_settings['council_member_places'][$cs_member['id']]:'';
?>
<article class="sw-card"><h3><?php echo h($cs_member['hoten'].' · '.$cs_member['nhiem_vu']); ?></h3>
<?php if(isset($cs_names[$cs_place])){ ?><p><a class="sw-secondary" href="<?php echo h('trangchucanbo.php?panel=diadiem&location_action=view&dot_id='.(int)$selected_council['dot_id'].'&location_id='.(int)$cs_place); ?>">Mở địa điểm: <?php echo h($cs_names[$cs_place]); ?> →</a></p><?php }else{ ?><p>Chưa phân công địa điểm.</p><?php } ?>
<?php if($council_op==='assign'){start_form('council_member');sw_hidden('council_dot',$selected_council['dot_id']);sw_hidden('member_id',$cs_member['id']);sw_hidden('member_role',$cs_member['nhiem_vu']);sw_hidden('member_status',$cs_member['trang_thai']); ?>
<div class="sw-grid"><?php sw_options('Địa điểm được phân công','member_place_id',$cs_sites,$cs_place,'Chưa phân công'); ?></div>
<button class="sw-primary">Lưu địa điểm</button></form><?php } ?></article>
<?php }if(!$cs_count){ ?><p>Thêm thành viên với vai trò chủ tịch, phó chủ tịch hoặc thư ký ở phía trên để phân công địa điểm.</p><?php }if(!$cs_sites){ ?><p>Đợt này chưa có địa điểm. Tạo địa điểm trong mục Địa điểm thi trước khi phân công.</p><?php } ?>
</section>
