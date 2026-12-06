<?php
if(function_exists('sp_active')&&in_array($page,array('trangchucanbo','xt'))&&!sp_active())return;
$nav_panel=isset($_GET['panel'])?$_GET['panel']:'';
$nav_mode=isset($_GET['room_action'])?$_GET['room_action']:'';
$nav_page=basename($_SERVER['SCRIPT_NAME']);
$nav_key=$nav_page==='xt.php'?'xt'.(isset($_GET['tab'])?(int)$_GET['tab']:0):$nav_panel;
if($nav_panel==='taodot')$nav_key='dot';
if($nav_page==='congboketqua.php')$nav_key='xt3';
if(in_array($nav_panel,array('duyethoso','hosodaduyet')))$nav_key='hoso';
if(in_array($nav_panel,array('canbo','phancong','phancongcham','nhansu')))$nav_key='nhansu';
if($nav_panel==='phong'&&$nav_mode==='allocate')$nav_key='sbd';
$nav_groups=array(
 '1. Quản lý tuyển sinh'=>array(
 array('thoigian','Quản lý thời gian','trangchucanbo.php?panel=thoigian','clock'),
 array('truong','Danh sách trường THCS/THPT','trangchucanbo.php?panel=truong','school')),
 '2. Hồ sơ thí sinh'=>array(
 array('hoso','Hồ sơ thí sinh','trangchucanbo.php?panel=hoso','file-circle-check')),
 '3. Quản lý công tác thi'=>array(
 array('diadiem','Địa điểm thi','trangchucanbo.php?panel=diadiem','map-location-dot'),
 array('phong','Phòng thi','trangchucanbo.php?panel=phong','door-open'),
 array('lichthi','Lịch thi & Lịch công tác','trangchucanbo.php?panel=lichthi','calendar-check'),
 array('sbd','Cấp số báo danh (SBD)','trangchucanbo.php?panel=sbd','list-ol'),
 array('nhansu','Cán bộ & Phân công','trangchucanbo.php?panel=nhansu','users-gear')),
 '4. Quản lý xét tuyển'=>array(
 array('xt2','Xét tuyển','xt.php?tab=2','gears'),
 array('xt3','Công bố kết quả','congboketqua.php','bullhorn')));
?>
<aside class="staff-sidebar" aria-label="Menu chức năng cán bộ">
 <div class="sidebar-brand"><div class="logo-icon"><i class="fa-solid fa-graduation-cap"></i></div><h3>Hệ thống<br>Tuyển sinh<br><small>v2.0</small></h3></div>
 <ul class="sidebar-menu">
 <li><a href="<?php echo function_exists('sp_active')&&sp_active()?h(sp_scope_url('trangchucanbo.php?panel=workspace')):'trangchucanbo.php'; ?>" title="Tổng quan" <?php echo $nav_page==='trangchucanbo.php'&&in_array($nav_key,array('','workspace'))?'class="active" aria-current="page"':''; ?>><i class="fa-solid fa-house"></i><span>Tổng quan</span></a></li>
 <?php foreach($nav_groups as $nav_title=>$nav_items): ?>
 <li class="nav-group"><details open><summary><?php echo h($nav_title); ?></summary><ul>
 <?php foreach($nav_items as $nav_item): ?>
 <li><a href="<?php echo h($nav_item[2]); ?>" title="<?php echo h($nav_item[1]); ?>" <?php echo $nav_key===$nav_item[0]?'class="active" aria-current="page"':''; ?>><i class="fa-solid fa-<?php echo h($nav_item[3]); ?>"></i><span><?php echo h($nav_item[1]); ?></span></a></li>
 <?php endforeach; ?></ul></details></li>
 <?php endforeach; ?>
 </ul>
 <div class="sidebar-footer"><?php start_form('logout'); ?><button class="logout-btn" style="border:0;background:transparent;width:100%;cursor:pointer"><i class="fa-solid fa-right-from-bracket"></i><span>Đăng xuất</span></button></form></div>
</aside>
