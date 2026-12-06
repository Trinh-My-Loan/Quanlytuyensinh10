<?php
function mm_schema(){
    run_sql("CREATE TABLE IF NOT EXISTS ghep_phach (bai_thi_id INT NOT NULL PRIMARY KEY,so_phach VARCHAR(30) NOT NULL,nguoi_ghep INT NOT NULL,ghep_luc DATETIME NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8");
}
function mm_match(){
    global $markers,$account;
    need(allowed($markers),'Không có quyền ghép phách.');
    require_once dirname(__FILE__).'/marking_results.php';
    one('SELECT id FROM ky_thi ORDER BY id LIMIT 1 FOR UPDATE');
    one('SELECT id FROM ky_thi WHERE id=? FOR UPDATE',array(isset($_GET['ky_thi'])?$_GET['ky_thi']:1));
    $entries=mr_data();$count=0;$has_score=false;
    foreach($entries as $entry)if($entry['diem']!==null)$has_score=true;
    need($has_score,'Chưa có điểm thi trong phạm vi đang chọn. Vui lòng nhập điểm trước khi ghép phách.');
    foreach($entries as $entry){
        $exam=one('SELECT b.so_phach,b.trang_thai_phach,b.vang_thi,d.diem FROM bai_thi b LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE b.id=? FOR UPDATE',array($entry['id']));
        if(!$exam||$exam['diem']===null||$exam['vang_thi']||$exam['trang_thai_phach']!=='da_cap'||$exam['so_phach']===null)continue;
        run_sql('INSERT INTO ghep_phach (bai_thi_id,so_phach,nguoi_ghep,ghep_luc) VALUES (?,?,?,NOW()) ON DUPLICATE KEY UPDATE nguoi_ghep=IF(so_phach=VALUES(so_phach),nguoi_ghep,VALUES(nguoi_ghep)),ghep_luc=IF(so_phach=VALUES(so_phach),ghep_luc,VALUES(ghep_luc)),so_phach=VALUES(so_phach)',array($entry['id'],$exam['so_phach'],$account['id']));$count++;
    }
    need($count>0,'Không có bài đã nhập điểm và có phách hợp lệ để ghép.');
    $_SESSION['notice']='Đã ghi nhận ghép phách cho '.$count.' bài thi trong phạm vi đang chọn.';
}
