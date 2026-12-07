<?php
require_once dirname(__FILE__).'/candidate_actions.php';
require_once dirname(__FILE__).'/candidate_exam_ticket.php';
$candidate_titles=array('tongquan'=>'Tổng quan','hoso'=>'Cập nhật hồ sơ','nguyenvong'=>'Đăng ký nguyện vọng','theduthi'=>'In thẻ dự thi','thongtin'=>'Xem thông tin xét tuyển','ketqua'=>'Kết quả xét tuyển','phuckhao'=>'Đăng ký phúc khảo','matkhau'=>'Đổi mật khẩu');
$candidate_panel=isset($_GET['panel'])?$_GET['panel']:'tongquan';
if(!isset($candidate_titles[$candidate_panel]))$candidate_panel='tongquan';
function candidate_url($panel){
    global $hid,$did;
    if($panel==='tongquan')return 'index.php';
    return 'dangkynguyenvong.php?panel='.$panel.'&ho_so_id='.(int)$hid.'&dot_id='.(int)$did;
}
function candidate_navigation(){
    global $candidate_titles,$candidate_panel;
    $section=isset($_GET['section'])?$_GET['section']:'personal';
    echo '<aside class="candidate-nav candidate-menu" aria-label="Chức năng thí sinh">';
    echo '<a href="'.h(candidate_url('tongquan')).'"'.($candidate_panel==='tongquan'?' class="active"':'').'><i class="fa-solid fa-house"></i> Tổng quan</a>';
    echo '<details open><summary><i class="fa-solid fa-notes-medical"></i> Hồ sơ &amp; Nguyện vọng <i class="fa-solid fa-chevron-down"></i></summary><div class="candidate-submenu">';
    foreach(array('personal'=>'Hồ sơ thí sinh','education'=>'Thông tin học tập','documents'=>'Giấy tờ minh chứng') as $key=>$title)echo '<a href="'.h(candidate_url('hoso').'&section='.$key).'"'.($candidate_panel==='hoso'&&$section===$key?' class="active" aria-current="page"':'').'>'.h($title).'</a>';
    echo '<a href="'.h(candidate_url('nguyenvong')).'"'.($candidate_panel==='nguyenvong'?' class="active" aria-current="page"':'').'>Đăng ký nguyện vọng</a><a href="'.h(candidate_url('theduthi')).'"'.($candidate_panel==='theduthi'?' class="active" aria-current="page"':'').'>In thẻ dự thi</a></div></details>';
    echo '<details open><summary><i class="fa-solid fa-table-cells-large"></i> Tra cứu &amp; Phúc khảo <i class="fa-solid fa-chevron-down"></i></summary><div class="candidate-submenu">';
    foreach(array('thongtin','ketqua','phuckhao') as $key)echo '<a href="'.h(candidate_url($key)).'"'.($candidate_panel===$key?' class="active" aria-current="page"':'').'>'.h($candidate_titles[$key]).'</a>';
    echo '</div></details><hr><a href="'.h(candidate_url('matkhau')).'"'.($candidate_panel==='matkhau'?' class="active"':'').'><i class="fa-solid fa-lock"></i> Đổi mật khẩu</a>';
    start_form('logout');echo '<button type="submit"><i class="fa-solid fa-right-from-bracket"></i> Đăng xuất</button></form></aside>';
}
function candidate_content(){
    global $candidate_titles,$candidate_panel,$profile,$dot,$hid,$did,$profiles,$dots,$wish_reason;
    if($candidate_panel==='theduthi'){global $account;require dirname(__FILE__).'/candidate_exam_ticket_ui.php';return;}
    if($candidate_panel==='hoso'){require dirname(__FILE__).'/candidate_profile_ui.php';return;}
    if($candidate_panel==='thongtin'){require dirname(__FILE__).'/candidate_admissions_ui.php';return;}
    if($candidate_panel==='phuckhao'){require dirname(__FILE__).'/candidate_appeals_ui.php';return;}
    if($candidate_panel==='ketqua'){require dirname(__FILE__).'/candidate_results_ui.php';return;}

    echo '<section class="page-heading"><h1>'.h($candidate_titles[$candidate_panel]).'</h1></section>';
    ui_messages();
    if($candidate_panel==='matkhau'){
        echo '<section class="info-card">';start_form('candidate_password');
        foreach(array('current_password'=>'Mật khẩu hiện tại','new_password'=>'Mật khẩu mới','confirm_password'=>'Xác nhận mật khẩu mới') as $key=>$label)field($label,$key,'','password','required minlength="6" maxlength="100" autocomplete="'.($key==='current_password'?'current-password':'new-password').'"');
        echo '<p>Mật khẩu mới từ 6 đến 100 ký tự.</p><button class="btn btn-primary">Đổi mật khẩu</button></form></section>';return;
    }
    if(empty($profile)){echo '<section class="info-card">Chưa có hồ sơ liên kết tài khoản. Vui lòng liên hệ cán bộ.</section>';return;}
    echo '<form method="get" class="candidate-filter"><input type="hidden" name="panel" value="'.h($candidate_panel).'">';
    select_rows('Hồ sơ','ho_so_id',$profiles,$hid,false);select_rows('Đợt tuyển sinh','dot_id',$dots,$did,false);echo '<button class="btn btn-light">Xem</button></form><section class="info-card">';
    if($candidate_panel==='tongquan'){
        echo '<h2>Xin chào, '.h($profile['ho_ten']).'</h2><p>Số báo danh: '.h($profile['so_bao_danh']).'</p><p>Trạng thái hồ sơ: '.h(ui_status($profile['trang_thai_ho_so'])).'</p><p>Đợt tuyển sinh: '.h($dot?$dot['ten_dot']:'Chưa có đợt phù hợp').'</p>';
        table_data(rows('SELECT nv.thu_tu AS `Nguyện vọng`,t.ten_truong AS `Trường đã đăng ký` FROM nguyen_vong nv JOIN truong t ON t.id=nv.truong_id WHERE nv.ho_so_id=? AND nv.dot_id=? ORDER BY nv.thu_tu',array($hid,$did)));
        echo '<a class="btn btn-primary" href="'.h(candidate_url('nguyenvong')).'">Đăng ký nguyện vọng</a>';
    } elseif($candidate_panel==='hoso'){
        ui_part('Thông tin thí sinh');
        if($wish_reason)echo '<p class="ui-message error">'.h($wish_reason).'</p>';
        start_form('candidate_profile');echo '<input type="hidden" name="ho_so_id" value="'.h($hid).'"><input type="hidden" name="dot_id" value="'.h($did).'"><fieldset class="wish-fields" '.($wish_reason?'disabled':'').'><div class="form-grid">';
        foreach(array('dien_thoai_1'=>'SĐT liên hệ 1','dien_thoai_2'=>'SĐT liên hệ 2','dien_thoai_3'=>'SĐT liên hệ 3','email'=>'Email','tinh_thanh'=>'Tỉnh / Thành','phuong_xa'=>'Phường / Xã','dia_chi'=>'Số nhà, đường') as $key=>$label)field($label,$key,isset($_POST[$key])?value($key):$profile[$key],$key==='email'?'email':'text',in_array($key,array('dien_thoai_1','email','tinh_thanh','phuong_xa'))?'required':'');
        echo '</div><button class="btn btn-primary">Lưu hồ sơ</button></fieldset></form>';
    } elseif($candidate_panel==='thongtin'){
        if($dot){echo '<h2>'.h($dot['ten_dot']).'</h2><p>Thời gian đăng ký: '.h($dot['ngay_mo']).' đến '.h($dot['ngay_dong']).'</p><p>Trạng thái: '.h(ui_status($dot['trang_thai'])).'</p>';
        table_data(rows('SELECT t.ten_truong AS `Trường THPT`,ct.so_luong AS `Chỉ tiêu`,ct.diem_chuan_nv1 AS `Điểm chuẩn NV1`,ct.diem_chuan_nv2 AS `Điểm chuẩn NV2`,ct.diem_chuan_nv3 AS `Điểm chuẩn NV3` FROM chi_tieu ct JOIN truong t ON t.id=ct.truong_id WHERE ct.dot_id=? ORDER BY t.ten_truong',array($did)));}else echo '<p>Chưa có đợt tuyển sinh phù hợp.</p>';
    } elseif($candidate_panel==='ketqua'){
        echo '<p>Chỉ hiển thị kết quả đã được công bố của hồ sơ đang chọn.</p>';ui_part('Kết quả đã công bố');
    } elseif($candidate_panel==='phuckhao'){
        if(!candidate_appeals_ready()){echo '<p>Chức năng phúc khảo chưa được cài đặt dữ liệu. Vui lòng liên hệ cán bộ.</p>';}else{
            $published=one('SELECT ho_so_id FROM ket_qua_xet_tuyen WHERE ho_so_id=? AND da_cong_bo=1',array($hid));
            if($published){$exams=rows('SELECT b.id,CONCAT(m.ten_mon,\' — Điểm: \',d.diem) AS ten FROM bai_thi b JOIN mon_thi m ON m.id=b.mon_id JOIN diem_thi d ON d.bai_thi_id=b.id LEFT JOIN don_phuc_khao pk ON pk.bai_thi_id=b.id WHERE b.ho_so_id=? AND b.vang_thi=0 AND pk.id IS NULL',array($hid));
                if($exams){start_form('candidate_appeal');echo '<input type="hidden" name="ho_so_id" value="'.h($hid).'">';select_rows('Môn đề nghị phúc khảo','bai_thi_id',$exams,value('bai_thi_id'));echo '<label>Lý do phúc khảo<textarea name="ly_do" required maxlength="1000">'.h(value('ly_do')).'</textarea></label><button class="btn btn-primary">Gửi đơn phúc khảo</button></form>';}else echo '<p>Không có bài thi có điểm chưa đăng ký phúc khảo.</p>';
            }else echo '<p>Chưa có kết quả công bố để đăng ký phúc khảo.</p>';
            echo '<h2>Đơn phúc khảo đã gửi</h2>';table_data(rows('SELECT m.ten_mon AS `Môn thi`,pk.ly_do AS `Lý do`,pk.ngay_gui AS `Ngày gửi`,CASE WHEN pk.trang_thai=\'cho_tiep_nhan\' THEN \'Chờ tiếp nhận\' ELSE pk.trang_thai END AS `Trạng thái` FROM don_phuc_khao pk JOIN bai_thi b ON b.id=pk.bai_thi_id JOIN mon_thi m ON m.id=b.mon_id WHERE pk.ho_so_id=? ORDER BY pk.id DESC',array($hid)));
        }
    }
    echo '</section>';
}
