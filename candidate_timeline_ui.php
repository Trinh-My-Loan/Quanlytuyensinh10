<?php
$timeline_labels=array('profile'=>array('Cập nhật hồ sơ','hoso'),'wishes'=>array('Đăng ký nguyện vọng','nguyenvong'),'appeals'=>array('Đăng ký phúc khảo','phuckhao'),'publication'=>array('Xem kết quả xét tuyển','ketqua'));
?>
<section class="home-card" style="margin-bottom:20px" aria-label="Thời gian tuyển sinh"><h2><?php echo h($home_period?$home_period['ten_dot']:'Chưa có đợt tuyển sinh phù hợp'); ?></h2><div class="scroll"><table><thead><tr><th>Chức năng</th><th>Thời gian</th><th>Trạng thái</th><th>Thao tác</th></tr></thead><tbody>
<?php foreach($timeline_labels as $stage=>$info):$window=candidate_window($home_period,$stage); ?>
<tr><td><?php echo h($info[0]); ?></td><td><?php if($window)echo h(date('d/m/Y H:i',strtotime($window['start'])).' – '.date('d/m/Y H:i',strtotime($window['end'])));elseif($stage==='publication'&&!empty($home_settings['publish_date']))echo 'Dự kiến: '.h(date('d/m/Y',strtotime($home_settings['publish_date'])));else echo 'Chưa cập nhật lịch'; ?></td><td><?php if($stage==='publication')echo $home['published']?'Đã có kết quả xét tuyển':'Chưa có kết quả xét tuyển';else{$reason=candidate_window_reason($home_period,$stage);echo h($reason===''?'Đang mở':$reason);} ?></td><td><a class="btn btn-light" href="<?php echo h(candidate_url($info[1])); ?>"><?php echo h($info[0]); ?></a></td></tr>
<?php endforeach; ?></tbody></table></div></section>
