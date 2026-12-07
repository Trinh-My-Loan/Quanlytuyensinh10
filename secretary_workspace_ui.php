<?php require dirname(__FILE__).'/secretary_collection.php';if(!in_array($secretary_tab,array(0,3,4)))$secretary_tab=0; ?>
<div class="sec-workspace">
<nav class="sec-menu" aria-label="Chức năng thư ký"><?php $sec_menu_number=0;foreach(array(0=>'Tổng quan',3=>'Nhập điểm thi',4=>'Thống kê kết quả chấm thi') as $sec_index=>$sec_label){ ?><a class="<?php echo $secretary_tab===$sec_index?'active':''; ?>" href="<?php echo h(secretary_url($sec_index)); ?>" <?php echo $secretary_tab===$sec_index?'aria-current="page"':''; ?>><span><?php echo ++$sec_menu_number; ?></span><?php echo h($sec_label); ?></a><?php } ?></nav>
<section class="sec-content">
<?php if(!$secretary_period){ ?><h1>Chưa có đợt tuyển sinh đang mở</h1><p>Mở đợt tuyển sinh để nhập điểm và thống kê kết quả chấm thi.</p>
<?php }elseif($secretary_tab===0){
$sec_total=0;$sec_assigned=0;$sec_marked=0;foreach($sec_bags as $sec_item){$sec_total+=(int)$sec_item['total'];$sec_assigned+=(int)$sec_item['assigned'];$sec_marked+=(int)$sec_item['marked'];}
?><div class="sec-heading"><span>THƯ KÝ HỘI ĐỒNG CHẤM THI</span><h1>Tổng quan</h1><p><?php echo h($secretary_period['ten_dot']); ?></p></div>
<div class="sec-overview"><?php foreach(array('Địa điểm thi'=>count($sec_sites),'Túi bài thi'=>count($sec_bags),'Bài thi'=>$sec_total,'Bài đã cấp phách'=>$sec_assigned,'Bài đã nhập điểm'=>$sec_marked,'Bài chưa nhập điểm'=>$sec_total-$sec_marked) as $sec_label=>$sec_count){ ?><div><span><?php echo h($sec_label); ?></span><strong><?php echo $sec_count; ?></strong></div><?php } ?></div>
<div class="sec-grid"><?php foreach(array(3=>array('Nhập điểm thi','Tải mẫu Excel theo phách, điền điểm rồi tải lên.'),4=>array('Thống kê kết quả chấm thi','Theo dõi điểm thi và tổng hợp kết quả theo túi, môn và địa điểm.')) as $sec_index=>$sec_info){ ?><a class="sec-tile" href="<?php echo h(secretary_url($sec_index)); ?>"><i class="fa-solid <?php echo $sec_index===1?'fa-folder-open':($sec_index===2?'fa-barcode':'fa-file-excel'); ?>" aria-hidden="true"></i><h2><?php echo h($sec_info[0]); ?></h2><p><?php echo h($sec_info[1]); ?></p><small>Mở chức năng →</small></a><?php } ?></div>
<?php }elseif($secretary_tab===3){require dirname(__FILE__).'/secretary_score_entry_ui.php';
}else{require dirname(__FILE__).'/marking_results_ui.php';} ?>
</section></div>
