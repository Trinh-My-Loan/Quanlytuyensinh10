<?php
require_once dirname(__FILE__).'/council_review.php';
function marking_council_table_ready($table){global $conn;$q=$conn->prepare('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=?');$q->execute(array($table));return (bool)$q->fetchColumn();}
function marking_council_account($id){global $conn;if(!$id||!marking_council_table_ready('hoi_dong_cham_thi_tai_khoan'))return false;$q=$conn->prepare('SELECT user_id FROM hoi_dong_cham_thi_tai_khoan WHERE user_id=?');$q->execute(array($id));return (bool)$q->fetchColumn();}
function marking_council_invalidate_score($id){if(marking_council_table_ready('diem_thi_duyet'))run_sql('DELETE FROM diem_thi_duyet WHERE bai_thi_id=?',array($id));}
function marking_council_review(){
    global $account;need(marking_council_account($account['id']),'Không có quyền duyệt điểm thi.');secretary_action_scope('council_review');$review_progress=council_review_progress(marking_council_data());need($review_progress['ready'],'Chưa hoàn tất nhập điểm toàn đợt. Chỉ được duyệt khi tất cả bài thi không vắng có phách và điểm hợp lệ.');$ids=value('review_one')!==''?array(value('review_one')):(isset($_POST['review_ids'])?$_POST['review_ids']:array());$decision=value('review_decision','approve');$note=value('review_note');need(in_array($decision,array('approve','return')),'Quyết định duyệt không hợp lệ.');if(value('review_auto')!==''){$ids=council_review_auto_ids(value('review_auto'));$decision='approve';$note='';}need(is_array($ids)&&count($ids)>0,'Chọn ít nhất một bài thi để duyệt.');need(mb_strlen($note,'UTF-8')<=255,'Ghi chú không quá 255 ký tự.');need($decision!=='return'||$note!=='','Nhập lý do yêu cầu cập nhật lại điểm.');$count=0;
    foreach(array_unique($ids) as $id){need(is_scalar($id)&&ctype_digit((string)$id),'Bài thi không hợp lệ.');$exam=one('SELECT b.id,b.tui_id,b.vang_thi,b.trang_thai_phach,b.so_phach,d.diem,d.cap_nhat_luc FROM bai_thi b LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE b.id=? FOR UPDATE',array($id));need($exam,'Bài thi không tồn tại.');secretary_bag($exam['tui_id']);need(!$exam['vang_thi']&&$exam['so_phach']!==null&&$exam['trang_thai_phach']==='da_cap'&&$exam['diem']!==null,'Chỉ duyệt bài có phách hợp lệ và đã nhập điểm.');run_sql('INSERT INTO diem_thi_duyet(bai_thi_id,diem_da_duyet,cap_nhat_diem,trang_thai,ghi_chu,nguoi_duyet,duyet_luc) VALUES (?,?,?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE diem_da_duyet=VALUES(diem_da_duyet),cap_nhat_diem=VALUES(cap_nhat_diem),trang_thai=VALUES(trang_thai),ghi_chu=VALUES(ghi_chu),nguoi_duyet=VALUES(nguoi_duyet),duyet_luc=VALUES(duyet_luc)',array($id,$exam['diem'],$exam['cap_nhat_luc'],$decision==='approve'?'approved':'returned',$note,$account['id']));$count++;}
    $_SESSION['notice']=$decision==='approve'?'Đã duyệt '.$count.' điểm thi.':'Đã yêu cầu cập nhật lại '.$count.' điểm thi.';
}
function marking_council_data(){global $secretary_period;if(!$secretary_period)return array();return rows("SELECT b.id,b.so_phach,b.vang_thi,b.trang_thai_phach,t.id AS bag_id,t.ma_tui,m.ten_mon,m.id AS mon_id,p.ten_phong,dd.ten_dia_diem,d.diem,d.cap_nhat_luc,d.ghi_chu,CASE WHEN d.diem IS NULL THEN 'unscored' WHEN ap.diem_da_duyet=d.diem AND ap.cap_nhat_diem=d.cap_nhat_luc AND ap.trang_thai='approved' THEN 'approved' WHEN ap.diem_da_duyet=d.diem AND ap.cap_nhat_diem=d.cap_nhat_luc AND ap.trang_thai='returned' THEN 'returned' ELSE 'pending' END AS review_status,ap.ghi_chu AS review_note FROM bai_thi b JOIN tui_bai_thi t ON t.id=b.tui_id JOIN mon_thi m ON m.id=t.mon_id JOIN phong_thi p ON p.id=t.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id JOIN dia_diem_dot cfg ON cfg.dia_diem_id=dd.id LEFT JOIN diem_thi d ON d.bai_thi_id=b.id LEFT JOIN diem_thi_duyet ap ON ap.bai_thi_id=b.id WHERE cfg.dot_id=? ORDER BY t.id,b.so_phach,b.id",array($secretary_period['id']));}

function marking_council_icon($name){
    $paths=array(
      'fa-graduation-cap'=>'<path d="m2 8 10-5 10 5-10 5z"/><path d="M6 10v6c3 3 9 3 12 0v-6M22 8v8"/>',
      'fa-house'=>'<path d="m3 10 9-7 9 7M5 9v12h14V9M9 21v-8h6v8"/>',
      'fa-folder-open'=>'<path d="M3 7V5h7l2 3h9v12H3zM3 11h18"/>',
      'fa-building-columns'=>'<path d="m2 7 10-5 10 5zM3 22h18M5 10v9m7-9v9m7-9v9M3 19h18"/>',
      'fa-pen'=>'<path d="m4 16 12-12 4 4L8 20l-5 1zM13 7l4 4"/>',
      'fa-circle-check'=>'<circle cx="12" cy="12" r="9"/><path d="m7 12 3 3 7-7"/>',
      'fa-file-lines'=>'<path d="M5 2h9l5 5v15H5zM14 2v6h5M8 12h8M8 16h8"/>',
      'fa-building'=>'<path d="M5 22V3h14v19M9 22v-5h6v5M8 7h1m6 0h1M8 11h1m6 0h1"/>',
      'fa-barcode'=>'<path d="M3 4v16M7 4v16M10 4v16M14 4v16M17 4v16M21 4v16"/>',
      'fa-users'=>'<circle cx="9" cy="7" r="3"/><path d="M2 21v-4c0-6 14-6 14 0v4M17 4c5 0 5 6 0 6M18 13c4 1 4 3 4 8"/>',
      'fa-clock'=>'<circle cx="12" cy="12" r="9"/><path d="M12 6v7l4 2"/>',
      'fa-bars'=>'<path d="M3 6h18M3 12h18M3 18h18"/>',
      'fa-download'=>'<path d="M12 2v13m-5-5 5 5 5-5M3 17v5h18v-5"/>',
      'fa-plus'=>'<path d="M12 3v18M3 12h18"/>',
      'fa-check'=>'<path d="m4 12 5 5L21 5"/>',
      'fa-arrow-right-from-bracket'=>'<path d="M9 3H3v18h6M8 12h14m-5-5 5 5-5 5"/>'
    );return '<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">'.(isset($paths[$name])?$paths[$name]:$paths['fa-file-lines']).'</svg>';
}
