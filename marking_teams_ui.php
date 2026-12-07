<?php
require_once dirname(__FILE__).'/marking_teams.php';
$mt_subject=sw_get('subject_id');$mt_place=sw_get('dia_diem');$mt_team=sw_get('ten_to');
$mt_subjects=$sw_period?rows('SELECT m.id,m.ten_mon FROM ky_thi_mon km JOIN mon_thi m ON m.id=km.mon_id WHERE km.ky_thi_id=? ORDER BY m.id',array($sw_period['ky_thi_id'])):array();
$mt_places=$sw_period?rows('SELECT dd.id,dd.ten_dia_diem FROM dia_diem_dot cfg JOIN dia_diem_thi dd ON dd.id=cfg.dia_diem_id WHERE cfg.dot_id=? ORDER BY dd.ten_dia_diem',array($sw_dot)):array();
$mt_selected=false;foreach($mt_subjects as $s)if($s['id']==$mt_subject)$mt_selected=$s;
$mt_root=sw_url(3,array('dot_id'=>$sw_dot,'subject_id'=>'','dia_diem'=>'','ten_to'=>''));
?>
<link rel="stylesheet" href="../CSS/marking-teams.css?v=20261206-1">
<p class="mt-note">Số giáo viên trên thẻ môn và tổ tính theo người đã chọn. Lựa chọn chưa lưu được giữ tạm trên trình duyệt này; đủ 8 người và có lịch chấm thi mới lưu phân công chính thức.</p>
<section class="sw-card"><h2>Phân công chấm thi</h2><p>Chọn môn → chọn tổ chấm và địa điểm có bài thi → giáo viên đúng chuyên môn. Mỗi tổ gồm 8 giáo viên.</p></section>
<?php if(!$mt_selected){ ?>
<div class="mt-grid"><?php foreach($mt_subjects as $s){$teachers=rows('SELECT DISTINCT user_id FROM cham_thi_phan_cong WHERE dot_id=? AND mon_id=?',array($sw_dot,$s['id']));$bindings=mt_bindings($sw_dot,$s['id']); ?><a class="mt-tile" href="<?php echo h(sw_url(3,array('subject_id'=>$s['id'],'dia_diem'=>'','ten_to'=>''))); ?>"><i class="fa-solid fa-book-open" aria-hidden="true"></i><h2><?php echo h(mt_subject_name($s['ten_mon'])); ?></h2><strong data-mt-subject="<?php echo (int)$s['id']; ?>"><?php echo count($teachers); ?> giáo viên đã chọn chấm môn này</strong><span><?php echo count($bindings); ?> tổ đã gắn địa điểm</span><small>Xem các tổ chấm →</small></a><?php } ?></div>
<?php if(!$mt_subjects){ ?><section class="sw-card">Đợt này chưa có môn thi.</section><?php } ?>
<?php }else{
 $mt_teachers=mt_teachers($mt_subject);$mt_bindings=mt_bindings($sw_dot,$mt_subject);$mt_by_place=array();$mt_bound=array();
 $mt_members=array();$mt_assigned=array();foreach(rows("SELECT pc.user_id,COALESCE(ct.ten_to,'Tổ 1') AS ten_to FROM cham_thi_phan_cong pc LEFT JOIN cham_thi_to ct ON ct.dot_id=pc.dot_id AND ct.mon_id=pc.mon_id AND ct.user_id=pc.user_id WHERE pc.dot_id=? AND pc.mon_id=?",array($sw_dot,$mt_subject)) as $r){$mt_members[$r['ten_to']][]=$r['user_id'];$mt_assigned[$r['user_id']]=$r['ten_to'];}
 foreach($mt_bindings as $b){$mt_by_place[$b['dia_diem_id']][]=$b;$mt_bound[$b['ten_to']]=true;}
 ?><nav class="mt-crumb"><a href="<?php echo h($mt_root); ?>">← Chọn môn</a><strong><?php echo h(mt_subject_name($mt_selected['ten_mon'])); ?></strong><?php if($mt_team!==''){ ?><a href="<?php echo h(sw_url(3,array('subject_id'=>$mt_subject,'dia_diem'=>'','ten_to'=>''))); ?>">← Các tổ chấm</a><?php } ?></nav>
 <?php if($mt_team===''){ ?>
 <p class="mt-note">Hệ thống lọc giáo viên đang hoạt động, có nhiệm vụ chấm thi và đúng chuyên môn. Lựa chọn chưa lưu vẫn được hiển thị trên thẻ tổ; bấm Lưu khi đủ 8 người để xác nhận phân công.</p>
 <div class="mt-grid"><?php foreach($mt_places as $place){$teams=isset($mt_by_place[$place['id']])?$mt_by_place[$place['id']]:array();$next=1;while(isset($mt_bound['Tổ '.$next.' - DD'.$place['id']]))$next++;$teams[]=array('ten_to'=>'Tổ '.$next.' - DD'.$place['id'],'new'=>true);
 foreach($teams as $team){$members=isset($mt_members[$team['ten_to']])?$mt_members[$team['ten_to']]:array(); ?><a class="mt-tile" href="<?php echo h(sw_url(3,array('subject_id'=>$mt_subject,'dia_diem'=>$place['id'],'ten_to'=>$team['ten_to']))); ?>"><i class="fa-solid fa-users" aria-hidden="true"></i><h3><?php echo h($team['ten_to']); ?></h3><strong><?php echo h($place['ten_dia_diem']); ?></strong><span>Chấm bài môn <?php echo h(mt_subject_name($mt_selected['ten_mon'])); ?> của địa điểm này</span><b data-mt-team="<?php echo h($team['ten_to']); ?>"><?php echo count($members); ?> / 8 giáo viên</b><small><?php echo isset($team['new'])?'＋ Thiết lập tổ mới':'Xem giáo viên / sửa tổ →'; ?></small></a><?php }}
 foreach($mt_members as $name=>$members)if(!isset($mt_bound[$name])){ ?><a class="mt-tile" href="<?php echo h(sw_url(3,array('subject_id'=>$mt_subject,'dia_diem'=>$mt_places?$mt_places[0]['id']:'','ten_to'=>$name))); ?>"><h3><?php echo h($name); ?></h3><strong data-mt-team="<?php echo h($name); ?>"><?php echo count($members); ?> / 8 giáo viên</strong><span>Phân công hiện có · chưa gắn địa điểm</span><small>Mở để cập nhật →</small></a><?php } ?></div>
 <?php if(!$mt_places){ ?><section class="sw-card">Chưa có địa điểm thi trong đợt.</section><?php } ?>
 <?php }else{
 $mt_context=false;$mt_error='';try{$mt_context=marking_context($sw_dot,$mt_place);}catch(Exception $e){$mt_error=$e->getMessage();}
 $mt_available_teachers=array();foreach($mt_teachers as $mt_person)if(!isset($mt_assigned[$mt_person['id']])||$mt_assigned[$mt_person['id']]===$mt_team)$mt_available_teachers[]=$mt_person;$mt_teachers=$mt_available_teachers;
 $mt_chosen=isset($mt_members[$mt_team])?$mt_members[$mt_team]:array();$mt_suggested=false;

 if($_SERVER['REQUEST_METHOD']==='POST'&&value('action')==='staff_mark')$mt_chosen=isset($_POST['marker_ids'])&&is_array($_POST['marker_ids'])?$_POST['marker_ids']:array();
 ?>
 <section class="sw-card"><div class="mt-team-heading"><div><h2><?php echo h($mt_team); ?> · <?php echo h(mt_subject_name($mt_selected['ten_mon'])); ?></h2><p>Chấm bài địa điểm: <strong><?php echo $mt_context?h($mt_context['place']['ten_dia_diem']):'Không hợp lệ'; ?></strong></p></div><span class="mt-counter" id="mtCount"><?php echo count($mt_chosen); ?> / 8 giáo viên</span></div>
 <?php if(!$mt_context){ ?><p class="ui-message error"><?php echo h($mt_error); ?></p><?php }else{ ?>
 <?php if($mt_suggested){ ?><p class="mt-note">Danh sách được gợi ý tự động theo chuyên môn, chưa lưu. Bạn có thể đổi giáo viên trước khi lưu.</p><?php } ?>
 <?php if(count($mt_teachers)<8){ ?><p class="ui-message error">Chỉ có <?php echo count($mt_teachers); ?> giáo viên phù hợp. Cần bổ sung giáo viên đúng chuyên môn và nhiệm vụ chấm thi để đủ 8 người.</p><?php } ?>
 <?php if(!marking_slots($mt_context['settings'],$mt_subject)){ ?><p class="ui-message error">Chưa có lịch chấm thi môn này. <a href="<?php echo h('trangchucanbo.php?panel=lichthi&room_action=marking_schedule&dot_id='.$sw_dot.'&dia_diem='.$mt_place); ?>">Thiết lập lịch chấm thi</a> trước khi lưu.</p><?php } ?>
 <label class="mt-search">Tìm giáo viên<input type="search" id="mtSearch" placeholder="Nhập tên, mã cán bộ hoặc trường công tác..."></label>
 <?php start_form('staff_mark');sw_hidden('room_dot_id',$sw_dot);sw_hidden('room_place_id',$mt_place);sw_hidden('subject_id',$mt_subject);sw_hidden('ten_to',$mt_team); ?>
 <h3>Đã chọn cho tổ chấm</h3><div class="mt-grid mt-teachers" id="mtChosen"></div><h3>Cán bộ có thể chọn</h3><div class="mt-grid mt-teachers" id="mtAvailable"><?php foreach($mt_teachers as $p){$other=isset($mt_assigned[$p['id']])&&$mt_assigned[$p['id']]!==$mt_team; ?><label class="mt-teacher" data-mt-person><input type="checkbox" name="marker_ids[]" value="<?php echo (int)$p['id']; ?>" <?php echo in_array($p['id'],$mt_chosen)?'checked':''; ?> <?php echo $other?'disabled':''; ?>><strong><?php echo h($p['hoten']); ?></strong><span><?php echo h($p['ma_can_bo']); ?></span><span><?php echo h($p['ten_truong']); ?></span><b><?php echo h(mt_subject_name($p['ten_mon'])); ?></b><small><?php echo h($p['dien_thoai']); ?></small><?php if($other){ ?><em>Đã thuộc <?php echo h($mt_assigned[$p['id']]); ?></em><?php } ?></label><?php } ?></div>
 <p id="mtEmpty" hidden>Không tìm thấy giáo viên phù hợp.</p><div class="mt-footer"><span>Chọn đúng 8 giáo viên. Hệ thống kiểm tra chuyên môn, tổ khác và lịch trùng khi lưu.</span><button class="sw-primary" id="mtSave">Lưu tổ chấm · 8 giáo viên</button></div></form>
 <?php } ?></section>
 <?php }} ?>
<script src="../JS/marking-teams.js?v=20261205-1" defer></script>

<script src="../staff-duty-selection.js?v=20261206" defer></script>

<?php $mt_saved=array();foreach(rows("SELECT pc.mon_id,pc.user_id,COALESCE(ct.ten_to,'Tổ 1') AS ten_to FROM cham_thi_phan_cong pc LEFT JOIN cham_thi_to ct ON ct.dot_id=pc.dot_id AND ct.mon_id=pc.mon_id AND ct.user_id=pc.user_id WHERE pc.dot_id=?",array($sw_dot)) as $mt_r)$mt_saved[$mt_r['mon_id'].'|'.$mt_r['ten_to']][]=(string)$mt_r['user_id']; ?>
<script type="application/json" id="mtDraftContext"><?php echo json_encode(array('key'=>'marking-selection-v1-'.(int)$account['id'].'-'.(int)$sw_dot,'subject'=>(string)$mt_subject,'team'=>$mt_team,'saved'=>$mt_saved)); ?></script>
<script src="../marking-selection-drafts.js?v=20261206" defer></script>
