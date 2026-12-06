<?php
// School choices are independent of seats assigned later for admission.
function candidate_wish_schools($dot_id){
    return rows("SELECT t.id,t.ten_truong AS ten,t.phuong_xa,t.khu_vuc_id,kv.ten_khu_vuc AS khu_vuc,ct.so_luong FROM truong t LEFT JOIN khu_vuc kv ON kv.id=t.khu_vuc_id LEFT JOIN chi_tieu ct ON ct.truong_id=t.id AND ct.dot_id=? WHERE t.cap_hoc='THPT' ORDER BY t.id",array($dot_id));
}
function candidate_wish_school_valid($school_id){
    return ctype_digit((string)$school_id)&&one("SELECT id FROM truong WHERE id=? AND cap_hoc='THPT'",array($school_id));
}
function candidate_has_scores_for_quota($period){
    require_once dirname(__FILE__).'/xettuyen_data.php';
    $source=admission_source($period['ky_thi_id'],$period['id']);
    foreach($source['candidates'] as $candidate)if($candidate['nv']&&$candidate['tong']!==null)return true;
    return false;
}
function candidate_require_scores_for_quota($period){
    need(candidate_has_scores_for_quota($period),'Chưa có điểm xét tuyển của thí sinh đăng ký trong đợt. Chỉ giao chỉ tiêu sau khi có điểm xét tuyển.');
}
