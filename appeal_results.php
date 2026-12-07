<?php
function appeal_complete_score($appeal,$exam,$score){
    global $account,$secretary_period;
    need($account&&marking_council_account($account['id']),'Không có quyền xử lý phúc khảo.');
    need($secretary_period&&$appeal['dot_id']==$secretary_period['id']&&$appeal['bai_thi_id']==$exam['id']&&$appeal['ho_so_id']==$exam['ho_so_id'],'Đơn phúc khảo không khớp bài thi hoặc đợt.');
    need(!in_array($appeal['trang_thai'],array('hoan_tat','tu_choi')),'Đơn đã kết thúc xử lý.');
    need(!$exam['vang_thi']&&$exam['so_phach']!==null&&$exam['trang_thai_phach']==='da_cap'&&$exam['diem']!==null,'Bài thi chưa đủ điều kiện phúc khảo.');
    need(is_numeric($score)&&$score>=0&&$score<=10&&abs($score*4-round($score*4))<0.00001,'Điểm từ 0 đến 10, bước 0.25.');
    $changed=(float)$exam['diem']!==(float)$score;
    if($changed){
        run_sql("UPDATE diem_thi SET diem=?,nguoi_nhap=?,nguon='phuc_khao',ghi_chu=?,cap_nhat_luc=NOW() WHERE bai_thi_id=?",array($score,$account['id'],'Kết quả phúc khảo đơn #'.$appeal['id'],$exam['id']));
        marking_council_invalidate_score($exam['id']);
        run_sql('DELETE FROM xet_tuyen_duyet_dot WHERE dot_id=?',array($appeal['dot_id']));
        run_sql('UPDATE ket_qua_xet_tuyen SET da_cong_bo=0 WHERE dot_id=?',array($appeal['dot_id']));
    }
    run_sql("UPDATE don_phuc_khao SET diem_truoc=?,diem_sau=?,ket_qua_luc=NOW(),nguoi_xu_ly=?,trang_thai='hoan_tat' WHERE id=?",array($exam['diem'],$score,$account['id'],$appeal['id']));
    return $changed;
}
function candidate_appeal_result_notice($user){
    $results=rows("SELECT pk.id,pk.diem_truoc,pk.diem_sau,m.ten_mon FROM don_phuc_khao pk JOIN ho_so hs ON hs.id=pk.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN bai_thi b ON b.id=pk.bai_thi_id JOIN mon_thi m ON m.id=b.mon_id WHERE ts.user_id=? AND pk.trang_thai='hoan_tat' AND pk.ket_qua_luc IS NOT NULL ORDER BY pk.ket_qua_luc DESC",array($user));
    foreach($results as $r){echo '<div class="ui-message success" role="status"><strong>Đã có kết quả phúc khảo môn '.h($r['ten_mon']).'</strong><p>'.((float)$r['diem_truoc']===(float)$r['diem_sau']?'Kết quả không thay đổi. Điểm: '.h(number_format($r['diem_sau'],2,'.','')):'Điểm đã cập nhật từ '.h(number_format($r['diem_truoc'],2,'.','')).' thành '.h(number_format($r['diem_sau'],2,'.',''))).'.</p></div>';}
}
