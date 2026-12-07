<?php
function candidate_appeals_ready(){
    return (bool)one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='don_phuc_khao'");
}
function candidate_action($action){
    global $account;
    need(allowed(array('thisinh')),'Chức năng chỉ dành cho thí sinh.');
    need($action!=='candidate_photo','Ảnh định danh chỉ do cán bộ tuyển sinh cập nhật từ danh sách nhập.');
    if($action==='candidate_password'){
        $user=one('SELECT password FROM users WHERE id=? FOR UPDATE',array($account['id']));
        need(auth_password_verify(value('current_password'),$user['password']),'Mật khẩu hiện tại không đúng.');
        need(strlen(value('new_password'))>=6 && strlen(value('new_password'))<=100,'Mật khẩu mới phải từ 6 đến 100 ký tự.');
        need(value('new_password')===value('confirm_password'),'Xác nhận mật khẩu không khớp.');
        need(!auth_password_verify(value('new_password'),$user['password']),'Mật khẩu mới phải khác mật khẩu hiện tại.');
        run_sql('UPDATE users SET password=? WHERE id=?',array(auth_password_hash(value('new_password')),$account['id']));
        $_SESSION['notice']='Đã đổi mật khẩu.';return;
    }
    $hs=one('SELECT hs.*,ts.id AS ts_id FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE hs.id=? AND ts.user_id=? FOR UPDATE',array(value('ho_so_id'),$account['id']));
    need($hs,'Không tìm thấy hồ sơ của bạn.');
    if($action==='candidate_document'){
        $document_period=one('SELECT * FROM dot_tuyen_sinh WHERE id=? AND ky_thi_id=? FOR UPDATE',array(value('dot_id'),$hs['ky_thi_id']));
        $blocked=candidate_window_reason($document_period,'profile');if(in_array($hs['trang_thai'],array('da_khoa','tu_choi')))$blocked='Hồ sơ đã khóa hoặc bị từ chối.';need($blocked==='',$blocked);
        require_once dirname(__FILE__).'/candidate_documents.php';
        $document_label=candidate_document_save($hs,$document_period);
        $_SESSION['notice']='Đã tải lên '. $document_label.'. Tệp đang chờ tiếp nhận.';return;
    }
    if($action==='candidate_document'){
        $document_period=one('SELECT * FROM dot_tuyen_sinh WHERE id=? AND ky_thi_id=? FOR UPDATE',array(value('dot_id'),$hs['ky_thi_id']));
        $blocked=candidate_window_reason($document_period,'profile');if(in_array($hs['trang_thai'],array('da_khoa','tu_choi')))$blocked='Hồ sơ đã khóa hoặc bị từ chối.';need($blocked==='',$blocked);
        require_once dirname(__FILE__).'/candidate_documents.php';
        $document_label=candidate_document_save($hs,$document_period);
        $_SESSION['notice']='Đã tải lên '. $document_label.'. Tệp đang chờ tiếp nhận.';return;
    }
    if($action==='candidate_photo'){
        $dot=one('SELECT * FROM dot_tuyen_sinh WHERE id=? AND ky_thi_id=? FOR UPDATE',array(value('dot_id'),$hs['ky_thi_id']));
        $blocked=wish_block_reason($dot,$hs['trang_thai']);need($blocked==='',$blocked);
        require_once dirname(__FILE__).'/candidate_photos.php';
        candidate_photo_save($hs['ts_id']);
        $_SESSION['notice']='Đã cập nhật ảnh thí sinh.';return;
    }
    if($action==='candidate_profile'){
        $dot=one('SELECT * FROM dot_tuyen_sinh WHERE id=? AND ky_thi_id=? FOR UPDATE',array(value('dot_id'),$hs['ky_thi_id']));
        $blocked=wish_block_reason($dot,$hs['trang_thai']);need($blocked==='',$blocked);
        foreach(array('dien_thoai_1','dien_thoai_2','dien_thoai_3') as $key)need(($key!=='dien_thoai_1'&&value($key)==='')||preg_match('/^0[0-9]{9}$/',value($key)),'Số điện thoại phải gồm 10 chữ số, bắt đầu bằng 0.');
        need(filter_var(value('email'),FILTER_VALIDATE_EMAIL),'Email không hợp lệ.');
        need(value('tinh_thanh')!==''&&value('phuong_xa')!=='','Nhập tỉnh/thành và phường/xã.');
        foreach(array('email'=>150,'tinh_thanh'=>100,'phuong_xa'=>100,'dia_chi'=>200) as $key=>$limit){$chars=array();need(preg_match_all('/./us',value($key),$chars)<=$limit,'Thông tin liên hệ quá dài.');}
        run_sql('UPDATE thi_sinh SET dien_thoai_1=?,dien_thoai_2=?,dien_thoai_3=?,email=?,tinh_thanh=?,phuong_xa=?,dia_chi=? WHERE id=?',array(value('dien_thoai_1'),value('dien_thoai_2'),value('dien_thoai_3'),value('email'),value('tinh_thanh'),value('phuong_xa'),value('dia_chi'),$hs['ts_id']));
        $_SESSION['notice']='Đã cập nhật hồ sơ.';return;
    }
    need(candidate_appeals_ready(),'Chưa cài đặt bảng đơn phúc khảo. Vui lòng liên hệ cán bộ.');
    $appeal_dot=one('SELECT * FROM dot_tuyen_sinh WHERE id=? AND ky_thi_id=? FOR UPDATE',array(value('dot_id'),$hs['ky_thi_id']));
    need($appeal_dot,'Đợt tuyển sinh không khớp hồ sơ.');
    $appeal_reason=candidate_window_reason($appeal_dot,'appeals');need($appeal_reason==='',$appeal_reason);
    need(one("SELECT ho_so_id FROM ket_qua_xet_tuyen WHERE ho_so_id=? AND dot_id=? AND da_cong_bo=1 AND trang_thai<>'cho_xet'",array($hs['id'],$appeal_dot['id'])),'Chưa có kết quả công bố để đăng ký phúc khảo.');
    $exam=one('SELECT b.id FROM bai_thi b JOIN diem_thi d ON d.bai_thi_id=b.id WHERE b.id=? AND b.ho_so_id=? AND b.vang_thi=0 FOR UPDATE',array(value('bai_thi_id'),$hs['id']));
    need($exam,'Bài thi không hợp lệ hoặc chưa có điểm.');
    $reason_chars=array();$reason_length=preg_match_all('/./us',value('ly_do'),$reason_chars);
    need($reason_length!==false&&$reason_length>=1&&$reason_length<=200,'Nhập lý do phúc khảo từ 1 đến 200 ký tự.');
    need(value('appeal_confirmed')==='1','Vui lòng kiểm tra và xác nhận thông tin phúc khảo trước khi gửi.');
    need(!one('SELECT id FROM don_phuc_khao WHERE bai_thi_id=?',array($exam['id'])),'Bạn đã đăng ký phúc khảo môn này.');
    run_sql('INSERT INTO don_phuc_khao (ho_so_id,bai_thi_id,ly_do,dot_id) VALUES (?,?,?,?)',array($hs['id'],$exam['id'],value('ly_do'),$appeal_dot['id']));
    $_SESSION['candidate_appeal_success']=array('ho_so_id'=>(int)$hs['id']);
    $_SESSION['notice']='Đã gửi đơn phúc khảo. Vui lòng theo dõi trạng thái xử lý.';
}
