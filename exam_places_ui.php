<?php
if(!isset($page)||$page!=='trangchucanbo'||!allowed($staff))exit;
$place_exams=rows('SELECT id,ten_ky_thi FROM ky_thi ORDER BY id DESC');
$place_exam=isset($_GET['ky_thi'])&&ctype_digit((string)$_GET['ky_thi'])?(int)$_GET['ky_thi']:(!empty($dt)?(int)$dt['ky_thi_id']:($place_exams?(int)$place_exams[0]['id']:0));
$place_id=isset($_GET['dia_diem'])&&ctype_digit((string)$_GET['dia_diem'])?(int)$_GET['dia_diem']:0;
$place_options=rows('SELECT id,ten_dia_diem FROM dia_diem_thi WHERE ky_thi_id=? ORDER BY ten_dia_diem',array($place_exam));
?>
<h3><?php echo $panel==='diadiem'?'Quản lý địa điểm thi':'Quản lý phòng thi'; ?></h3>
<p style="font-size:12px;color:var(--theme-muted);margin:8px 0 18px"><?php echo $panel==='diadiem'?'Danh sách địa điểm tổ chức thi và tổng quan phòng thi.':'Danh sách phòng thi, sức chứa và số thí sinh đã xếp theo địa điểm.'; ?></p>
<div class="data-content"><form method="get" class="filters" style="margin-bottom:18px"><input type="hidden" name="panel" value="<?php echo h($panel); ?>"><label>Kỳ thi<select name="ky_thi"><?php foreach($place_exams as $exam): ?><option value="<?php echo (int)$exam['id']; ?>" <?php echo $place_exam===(int)$exam['id']?'selected':''; ?>><?php echo h($exam['ten_ky_thi']); ?></option><?php endforeach; ?></select></label>
<?php if($panel==='phong'): ?><label>Địa điểm thi<select name="dia_diem"><option value="">Tất cả địa điểm</option><?php foreach($place_options as $place): ?><option value="<?php echo (int)$place['id']; ?>" <?php echo $place_id===(int)$place['id']?'selected':''; ?>><?php echo h($place['ten_dia_diem']); ?></option><?php endforeach; ?></select></label><?php endif; ?><button type="submit">Xem danh sách</button></form>
<?php if($panel==='diadiem'):
$places=rows('SELECT dd.id,dd.ma_dia_diem,dd.ten_dia_diem,dd.dia_chi,(SELECT COUNT(*) FROM phong_thi p WHERE p.dia_diem_id=dd.id) AS so_phong,(SELECT COALESCE(SUM(p.suc_chua),0) FROM phong_thi p WHERE p.dia_diem_id=dd.id) AS suc_chua FROM dia_diem_thi dd WHERE dd.ky_thi_id=? ORDER BY dd.ma_dia_diem',array($place_exam)); ?>
<div class="scroll"><table><thead><tr><th>Mã địa điểm</th><th>Tên địa điểm thi</th><th>Địa chỉ</th><th>Số phòng thi</th><th>Tổng sức chứa</th><th>Thao tác</th></tr></thead><tbody><?php foreach($places as $place): ?><tr><td><?php echo h($place['ma_dia_diem']); ?></td><td><?php echo h($place['ten_dia_diem']); ?></td><td><?php echo h($place['dia_chi']); ?></td><td><?php echo (int)$place['so_phong']; ?></td><td><?php echo (int)$place['suc_chua']; ?></td><td><a href="trangchucanbo.php?panel=phong&amp;ky_thi=<?php echo (int)$place_exam; ?>&amp;dia_diem=<?php echo (int)$place['id']; ?>">Xem phòng thi →</a></td></tr><?php endforeach; ?><?php if(!$places): ?><tr><td colspan="6">Chưa có địa điểm thi trong kỳ thi này.</td></tr><?php endif; ?></tbody></table></div>
<?php else:
$room_params=array($place_exam);
$room_sql='SELECT dd.ten_dia_diem AS `Địa điểm thi`,p.ten_phong AS `Phòng thi`,p.suc_chua AS `Sức chứa`,COUNT(pp.ho_so_id) AS `Đã xếp`,GREATEST(p.suc_chua-COUNT(pp.ho_so_id),0) AS `Còn trống` FROM phong_thi p JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id LEFT JOIN phan_phong pp ON pp.phong_id=p.id WHERE dd.ky_thi_id=?';
if($place_id){$room_sql.=' AND dd.id=?';$room_params[]=$place_id;}
$room_sql.=' GROUP BY p.id,dd.ten_dia_diem,p.ten_phong,p.suc_chua ORDER BY dd.ten_dia_diem,p.ten_phong';
$place_rooms=rows($room_sql,$room_params);
if($place_rooms)table_data($place_rooms);else echo '<p class="ui-placeholder">Chưa có phòng thi phù hợp với bộ lọc.</p>';
endif; ?>
</div>
