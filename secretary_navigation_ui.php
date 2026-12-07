<?php
$sec_nav_tab=isset($_GET['tab'])&&is_scalar($_GET['tab'])?(int)$_GET['tab']:0;
if(!in_array($sec_nav_tab,array(0,3,4)))$sec_nav_tab=0;
?>
<aside class="sec-sidebar" aria-label="Điều hướng thư ký">
    <a class="sec-sidebar-brand" href="trangchuthuky.php"><i class="fa-solid fa-graduation-cap" aria-hidden="true"></i><span>Hệ thống<br>Tuyển sinh</span></a>
    <nav class="sec-sidebar-menu" aria-label="Chức năng thư ký">
    <?php foreach(array(0=>array('Tổng quan','fa-house'),3=>array('Nhập điểm thi','fa-file-pen'),4=>array('Thống kê kết quả chấm thi','fa-chart-column')) as $sec_nav_index=>$sec_nav_item){
        $sec_nav_query=array('tab'=>$sec_nav_index);
        if($secretary_period){$sec_nav_query['dot_id']=$secretary_period['id'];$sec_nav_query['ky_thi']=$secretary_period['ky_thi_id'];}
        if($sec_nav_index===3){ ?><p class="sec-sidebar-label">Thư ký hội đồng chấm thi</p><?php }
    ?><a href="<?php echo h('trangchuthuky.php?'.http_build_query($sec_nav_query)); ?>"<?php echo $sec_nav_tab===$sec_nav_index?' class="active" aria-current="page"':''; ?>><i class="fa-solid <?php echo h($sec_nav_item[1]); ?>" aria-hidden="true"></i><span><?php echo h($sec_nav_item[0]); ?></span></a><?php } ?>
    </nav>
    <div class="sec-sidebar-bottom"><?php start_form('logout'); ?><button type="submit"><i class="fa-solid fa-right-from-bracket" aria-hidden="true"></i><span>Đăng xuất</span></button></form></div>
</aside>
