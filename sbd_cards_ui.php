<?php
$all_candidates=sb_candidates($sc,false,true,true);$places=array();$rooms=array();$codes=sb_room_codes();
foreach($room_options as $r){if(!isset($places[$r['place_id']]))$places[$r['place_id']]=array('name'=>$r['ten_dia_diem'],'rows'=>array(),'rooms'=>0);if($r['id']){$rooms[$r['id']]=array('name'=>$r['ten_phong'],'place'=>$r['place_id'],'rows'=>array());$places[$r['place_id']]['rooms']++;}}
$unassigned=0;foreach($all_candidates as $r){if(isset($r['place_id'])&&isset($places[$r['place_id']]))$places[$r['place_id']]['rows'][]=$r;if(isset($r['phong_id'])&&isset($rooms[$r['phong_id']]))$rooms[$r['phong_id']]['rows'][]=$r;if(empty($r['phong_id']))$unassigned++;}
$place_id=substr(sb_get('sbd_room'),0,2)==='p:'?substr(sb_get('sbd_room'),2):'';
$active=isset($places[$place_id]);
?>
<link rel="stylesheet" href="../CSS/room-dashboard.css"><link rel="stylesheet" href="../CSS/sbd-dashboard.css?v=<?php echo filemtime(dirname(__FILE__).'/CSS/sbd-dashboard.css'); ?>">
<section class="rd-workspace sb-workspace">
<div class="rd-breadcrumb">Quản lý công tác thi / Cấp số báo danh</div><h1><?php echo $active?'Phòng thi · '.h($places[$place_id]['name']):'Cấp số báo danh'; ?></h1>
<p class="sb-subtitle">Chọn địa điểm để cấp SBD trước, sau đó vào Phòng thi để phân phòng tự động theo sức chứa.</p>
<?php if(!function_exists('sp_active')||!sp_active()){ ?><form method="get" class="sb-card-period"><input type="hidden" name="panel" value="sbd"><label>Đợt tuyển sinh <select name="dot_id" onchange="this.form.submit()"><?php foreach($sc['periods'] as $p){ ?><option value="<?php echo (int)$p['id']; ?>" <?php echo $p['id']==$sc['id']?'selected':''; ?>><?php echo h($p['ten_dot']); ?></option><?php } ?></select></label><button class="rd-button rd-outline">Xem</button></form><?php } ?>
<?php if($active){ ?><p><a href="<?php echo h(sb_url(array('sbd_room'=>null,'sbd_q'=>null,'sbd_area'=>null,'sbd_status'=>null,'sbd_page'=>null))); ?>">← Tất cả địa điểm thi</a></p><?php } ?>
<?php require dirname(__FILE__).'/sbd_workflow_ui.php'; ?>
<h2><?php echo $active?'Chọn phòng thi':'Chọn địa điểm thi'; ?></h2>
<div class="sb-card-tools"><label>Tìm kiếm<input type="search" id="sbCardSearch" placeholder="<?php echo $active?'Tên hoặc mã phòng thi...':'Tên địa điểm thi...'; ?>"></label>

</div>
<div class="sb-card-grid">
<?php $cards=$active?$rooms:$places;$shown=0;foreach($cards as $id=>$card){if($active&&$card['place']!=$place_id)continue;$shown++;$cs=sb_stats($card['rows']);$percent=$cs['total']?(int)round(100*$cs['assigned']/$cs['total']):0;$target=sb_url(array('sbd_room'=>($active?'r:':'p:').$id,'sbd_q'=>null,'sbd_area'=>null,'sbd_status'=>null,'sbd_page'=>null)); ?>
<article class="sb-location-card"><label class="sb-site-choice"><input type="checkbox" name="sb_places[]" value="<?php echo (int)$id; ?>" form="sbBatchForm"> Chọn địa điểm</label><a class="sb-card-main" href="<?php echo h($target); ?>"><span class="sb-card-icon"><i class="fa-solid <?php echo $active?'fa-door-open':'fa-location-dot'; ?>"></i></span><h3><?php echo h($card['name']); ?></h3><small><?php echo $active?h(isset($codes[$id])?$codes[$id]:'P'.str_pad($id,6,'0',STR_PAD_LEFT)):count($card['rows']).' thí sinh tại địa điểm'; ?></small><strong><?php echo $cs['assigned'].' / '.$cs['total']; ?> đã cấp</strong><progress max="100" value="<?php echo $percent; ?>" aria-label="Tiến độ cấp SBD"></progress><span><?php echo $percent; ?>% hoàn tất · <?php echo $cs['pending']; ?> còn chờ</span><span class="sb-card-status"><?php echo !$cs['total']?'Chưa có thí sinh':($cs['pending']?'Đang chờ cấp SBD':'Đã cấp đầy đủ'); ?></span></a>
</article>
<?php } if(!$shown){ ?><p class="sb-empty"><?php echo $active?'Địa điểm chưa có phòng thi.':'Đợt tuyển sinh chưa có địa điểm thi.'; ?></p><?php } ?>
</div><p class="sb-note">SBD = mã địa điểm + 4 chữ số ngẫu nhiên (0000–9999). Giữ nguyên số đã cấp và tránh trùng trong kỳ thi.</p>
<?php if($unassigned){ ?><p class="sb-note"><?php echo $unassigned; ?> thí sinh chưa phân phòng. <a href="trangchucanbo.php?panel=phong">Phân phòng thi</a> sau khi cấp số báo danh tại địa điểm.</p><?php } ?>
</section>
<script>
(function(){var input=document.getElementById('sbCardSearch'),cards=Array.from(document.querySelectorAll('.sb-location-card')),empty=document.createElement('p');empty.className='sb-empty';empty.textContent='Không tìm thấy kết quả phù hợp.';empty.hidden=true;document.querySelector('.sb-card-grid').after(empty);function normalize(value){return value.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/đ/g,'d');}input.addEventListener('input',function(){var query=normalize(input.value.trim()),count=0;cards.forEach(function(card){var name=card.querySelector('h3').textContent,code=card.querySelector('small').textContent;card.hidden=normalize(name+' '+code).indexOf(query)===-1;if(!card.hidden)count++;});empty.hidden=count>0||cards.length===0;});})();
</script>
