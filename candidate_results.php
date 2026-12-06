<?php
function candidate_result_data($profile_id,$period_id,$user_id){
    $student=one('SELECT hs.id,hs.so_bao_danh,ts.ho_ten,kt.nam_hoc FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN ky_thi kt ON kt.id=hs.ky_thi_id JOIN dot_tuyen_sinh dt ON dt.ky_thi_id=hs.ky_thi_id WHERE hs.id=? AND dt.id=? AND ts.user_id=?',array($profile_id,$period_id,$user_id));
    if(!$student)return false;
    // Private results are not loaded into the view, even if a period remains open.
    $result=one("SELECT k.*,t.ten_truong,t.ma_truong FROM ket_qua_xet_tuyen k LEFT JOIN truong t ON t.id=k.truong_trung_tuyen_id WHERE k.ho_so_id=? AND k.dot_id=? AND k.da_cong_bo=1 AND k.trang_thai<>'cho_xet'",array($profile_id,$period_id));
    $wishes=rows('SELECT nv.thu_tu,nv.truong_id,t.ten_truong FROM nguyen_vong nv JOIN truong t ON t.id=nv.truong_id WHERE nv.ho_so_id=? AND nv.dot_id=? ORDER BY nv.thu_tu',array($profile_id,$period_id));
    return array('student'=>$student,'result'=>$result,'wishes'=>$wishes,'settings'=>period_configuration($period_id));
}
function candidate_wish_result($wish,$result){
    if(!$result)return array('label'=>'Chưa công bố','note'=>'Vui lòng chờ thông báo chính thức.','style'=>'waiting');
    if($result['trang_thai']==='khong_du_dieu_kien')return array('label'=>'Không đủ điều kiện','note'=>$result['ghi_chu'],'style'=>'failed');
    if($result['trang_thai']==='trung_tuyen'){
        $priority=(int)$result['thu_tu_trung_tuyen'];
        if((int)$wish['thu_tu']===$priority&&(int)$wish['truong_id']===(int)$result['truong_trung_tuyen_id'])return array('label'=>'Trúng tuyển','note'=>'Trúng tuyển nguyện vọng '.$priority.'.','style'=>'passed');
        if((int)$wish['thu_tu']>$priority)return array('label'=>'Không xét','note'=>'Đã trúng tuyển nguyện vọng '.$priority.'.','style'=>'skipped');
    }
    // The database stores one final allocation, not a rejection reason for each NV.
    return array('label'=>'Không trúng tuyển','note'=>'Không được phân bổ vào nguyện vọng này.','style'=>'failed');
}
