<?php
$sec_room_students=rows("SELECT hs.id,hs.so_bao_danh,ts.ho_ten,pp.so_ghe,(SELECT COUNT(DISTINCT b.mon_id) FROM bai_thi b JOIN tui_bai_thi t ON t.id=b.tui_id WHERE b.ho_so_id=hs.id AND t.phong_id=pp.phong_id AND b.so_phach IS NOT NULL AND b.so_phach<>'' AND b.trang_thai_phach='da_cap') AS phach_count FROM phan_phong pp JOIN ho_so hs ON hs.id=pp.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE pp.phong_id=? AND hs.ky_thi_id=? ORDER BY pp.so_ghe,hs.id",array($sec_room['id'],$secretary_period['ky_thi_id']));
?>
<details class="sec-roster" open>
<summary><span>Danh sách thí sinh trong phòng <small>(<?php echo count($sec_room_students); ?> thí sinh)</small></span><span class="sec-roster-toggle"><span class="sec-roster-collapse">Thu gọn</span><span class="sec-roster-expand">Mở danh sách</span> <i class="fa-solid fa-chevron-down" aria-hidden="true"></i></span></summary>
<p class="sec-roster-note">Số phách đã nhận được tính theo các môn đã cấp phách trong phòng này.</p>
<div class="sec-table-wrap"><table class="sec-table"><thead><tr><th>STT</th><th>Số ghế</th><th>Số báo danh</th><th>Họ tên thí sinh</th><th>Số lượng phách đã nhận</th></tr></thead><tbody>
<?php $sec_student_number=0;foreach($sec_room_students as $sec_student){ ?><tr><td><?php echo ++$sec_student_number; ?></td><td><?php echo (int)$sec_student['so_ghe']; ?></td><td><?php echo h($sec_student['so_bao_danh']?$sec_student['so_bao_danh']:'Chưa cấp'); ?></td><td><?php echo h($sec_student['ho_ten']); ?></td><td><?php echo (int)$sec_student['phach_count']; ?> / <?php echo count($sec_subjects); ?></td></tr><?php }if(!$sec_room_students){ ?><tr><td colspan="5">Chưa có thí sinh được xếp vào phòng. Hãy phân phòng trước khi tạo túi bài thi.</td></tr><?php } ?>
</tbody></table></div></details>
