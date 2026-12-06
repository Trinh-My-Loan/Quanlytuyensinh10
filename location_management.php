<?php
function location_info_ready(){static $ready=null;if($ready===null)$ready=(bool)one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='dia_diem_thong_tin'");return $ready;}
function location_is_operating($id){if(!location_info_ready())return true;$row=one('SELECT trang_thai FROM dia_diem_thong_tin WHERE dia_diem_id=?',array($id));return !$row||in_array($row['trang_thai'],array('active','preparing'));}
function location_open_period($period){
    return $period && $period['trang_thai']==='mo' && date('Y-m-d')>=$period['ngay_mo'] && date('Y-m-d')<=$period['ngay_dong'];
}
function location_period_context($dot_id,$lock=false){
    need(ctype_digit((string)$dot_id),'Đợt tuyển sinh không hợp lệ.');
    if($lock)rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');
    $period=one('SELECT dt.*,kt.trang_thai AS exam_status,kt.ten_ky_thi FROM dot_tuyen_sinh dt JOIN ky_thi kt ON kt.id=dt.ky_thi_id WHERE dt.id=?'.($lock?' FOR UPDATE':''),array($dot_id));
    need($period,'Không tìm thấy đợt tuyển sinh.');
    // Several admission periods may reuse one exam. Its advanced phase must
    // not freeze a new period that has not yet started its own exam work.
    $period['shared_exam_status']=$period['exam_status'];
    if($period['trang_thai']==='mo'&&in_array($period['exam_status'],array('dang_thi','cham_thi','hoan_tat'))
        &&one('SELECT id FROM dot_tuyen_sinh WHERE ky_thi_id=? AND id<>? LIMIT 1',array($period['ky_thi_id'],$period['id']))
        &&!one('SELECT t.id FROM tui_bai_thi t JOIN phong_thi p ON p.id=t.phong_id JOIN dia_diem_dot cfg ON cfg.dia_diem_id=p.dia_diem_id WHERE cfg.dot_id=? LIMIT 1',array($period['id']))
        &&!one('SELECT user_id FROM cham_thi_phan_cong WHERE dot_id=? LIMIT 1',array($period['id']))
        &&!one('SELECT ho_so_id FROM ket_qua_xet_tuyen WHERE dot_id=? LIMIT 1',array($period['id'])))$period['exam_status']='nhan_ho_so';
    return $period;
}
function location_record($location_id,$period){
    $row=one('SELECT dd.*,cfg.dot_id,cfg.truong_thpt_id,cfg.da_su_dung,t.ten_truong AS ten_thpt FROM dia_diem_thi dd LEFT JOIN dia_diem_dot cfg ON cfg.dia_diem_id=dd.id LEFT JOIN truong t ON t.id=cfg.truong_thpt_id WHERE dd.id=? AND dd.ky_thi_id=?',array($location_id,$period['ky_thi_id']));
    need($row,'Không tìm thấy địa điểm thi trong kỳ thi này.');
    need(!$row['dot_id'] || $row['dot_id']==$period['id'],'Địa điểm thuộc đợt tuyển sinh khác.');
    return $row;
}
function location_delete_reasons($row,$period){
    $reasons=array();
    if(!empty($row['da_su_dung'])||in_array($period['exam_status'],array('dang_thi','cham_thi','hoan_tat')))$reasons[]='Địa điểm đã được sử dụng hoặc kỳ thi đã bước vào giai đoạn tổ chức thi.';
    $rooms=one('SELECT COUNT(*) AS n FROM phong_thi WHERE dia_diem_id=?',array($row['id']));
    if($rooms['n'])$reasons[]='Địa điểm đã có '.$rooms['n'].' phòng thi.';
    $students=one('SELECT COUNT(DISTINCT pp.ho_so_id) AS n FROM phan_phong pp JOIN phong_thi p ON p.id=pp.phong_id WHERE p.dia_diem_id=?',array($row['id']));
    if($students['n'])$reasons[]='Đã có '.$students['n'].' thí sinh được phân vào địa điểm.';
    // The legacy schema assigns invigilators to an exam council, not individual sites.
    // Protect locations until those exam-wide assignments have been reviewed/removed.
    $staff=one('SELECT COUNT(*) AS n FROM phan_cong pc JOIN hoi_dong hd ON hd.id=pc.hoi_dong_id WHERE hd.ky_thi_id=? AND hd.loai=\'coi_thi\'',array($period['ky_thi_id']));
    if($staff['n'])$reasons[]='Kỳ thi đã có cán bộ coi thi được phân công. Cần kiểm tra phân công coi thi trước khi xóa địa điểm.';
    return $reasons;
}
function location_save(){
    global $staff;
    need(allowed($staff),'Chỉ cán bộ tuyển sinh/admin được quản lý địa điểm thi.');
    $period=location_period_context(value('location_dot_id'),true);
    need(location_open_period($period),'Chỉ được thay đổi địa điểm trong đợt đang mở và còn thời gian tuyển sinh.');
    need(value('location_confirmed')==='1','Vui lòng kiểm tra và xác nhận thông tin trước khi lưu.');
    $id=value('location_id');need($id===''||ctype_digit($id),'Mã địa điểm không hợp lệ.');
    $row=$id!==''?location_record($id,$period):false;
    need(ctype_digit(value('host_school')),'Vui lòng chọn trường THPT làm địa điểm thi.');
    $host=one('SELECT id,ten_truong FROM truong WHERE id=? AND cap_hoc=\'THPT\'',array(value('host_school')));
    need($host,'Trường được chọn phải là trường THPT hợp lệ.');
    need(preg_match('/^.{1,200}$/us',value('location_address')),'Địa chỉ phải đầy đủ và không vượt quá 200 ký tự.');
    need(preg_match('/^.{1,150}$/us',$host['ten_truong']),'Tên trường THPT vượt quá độ dài cho phép làm tên địa điểm.');
    $schools=isset($_POST['middle_schools'])&&is_array($_POST['middle_schools'])?array_values($_POST['middle_schools']):array();
    need(count($schools)===2,'Vui lòng chọn đúng 2 trường THCS.');
    foreach($schools as $school)need(is_scalar($school)&&ctype_digit((string)$school),'Trường THCS không hợp lệ.');
    need((int)$schools[0]!== (int)$schools[1],'Hai trường THCS phải khác nhau.');
    need(!one('SELECT dia_diem_id FROM dia_diem_dot WHERE dot_id=? AND truong_thpt_id=? AND dia_diem_id<>?',array($period['id'],$host['id'],$row?$row['id']:0)),'Địa điểm thi đã tồn tại.');
    $configuration=period_configuration($period['id']);
    foreach($schools as $school){
        need(one('SELECT id FROM truong WHERE id=? AND cap_hoc=\'THCS\'',array($school)),'Trường THCS được chọn không hợp lệ.');
        if(!empty($configuration['schools']))need(in_array($school,$configuration['schools']),'Trường THCS chưa được phép tham gia đợt tuyển sinh này.');
        $assigned=one('SELECT dd.ten_dia_diem FROM dia_diem_thcs ds JOIN dia_diem_thi dd ON dd.id=ds.dia_diem_id WHERE ds.dot_id=? AND ds.truong_thcs_id=? AND ds.dia_diem_id<>?',array($period['id'],$school,$row?$row['id']:0));
        need(!$assigned,'Một trường THCS đã được bố trí tại địa điểm khác'.($assigned?': '.$assigned['ten_dia_diem']:'').'.');
    }
    if($row){
        $occupied=one('SELECT COUNT(*) AS n FROM phong_thi WHERE dia_diem_id=?',array($row['id']));
        if($row['truong_thpt_id']&&$row['truong_thpt_id']!=$host['id'])need(!$occupied['n']&&!$row['da_su_dung'],'Không được đổi trường THPT khi địa điểm đã có phòng thi hoặc đã sử dụng.');
        $assigned_students=rows('SELECT ts.truong_thcs_id,t.ten_truong,COUNT(*) AS students FROM phan_phong pp JOIN phong_thi p ON p.id=pp.phong_id JOIN ho_so hs ON hs.id=pp.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN truong t ON t.id=ts.truong_thcs_id WHERE p.dia_diem_id=? GROUP BY ts.truong_thcs_id,t.ten_truong',array($row['id']));
        foreach($assigned_students as $student)need(in_array($student['truong_thcs_id'],$schools),'Không thể bỏ '.$student['ten_truong'].' vì có '.$student['students'].' thí sinh đã được phân phòng tại địa điểm này. Giữ trường hiện tại, hoặc gỡ phân phòng trước khi đổi trường THCS.');
        run_sql('UPDATE dia_diem_thi SET ten_dia_diem=?,dia_chi=? WHERE id=?',array($host['ten_truong'],value('location_address'),$row['id']));
        if($row['dot_id'])run_sql('UPDATE dia_diem_dot SET truong_thpt_id=? WHERE dia_diem_id=?',array($host['id'],$row['id']));
        else run_sql('INSERT INTO dia_diem_dot (dia_diem_id,dot_id,truong_thpt_id) VALUES (?,?,?)',array($row['id'],$period['id'],$host['id']));
        run_sql('DELETE FROM dia_diem_thcs WHERE dia_diem_id=?',array($row['id']));$id=(int)$row['id'];
    }else{
        $next=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM dia_diem_thi');$id=(int)$next['id'];$code='DD'.str_pad($id,6,'0',STR_PAD_LEFT);
        while(one('SELECT id FROM dia_diem_thi WHERE ma_dia_diem=?',array($code)))$code='DD'.str_pad(++$id,6,'0',STR_PAD_LEFT);
        run_sql('INSERT INTO dia_diem_thi (id,ky_thi_id,ma_dia_diem,ten_dia_diem,dia_chi) VALUES (?,?,?,?,?)',array($id,$period['ky_thi_id'],$code,$host['ten_truong'],value('location_address')));
        run_sql('INSERT INTO dia_diem_dot (dia_diem_id,dot_id,truong_thpt_id) VALUES (?,?,?)',array($id,$period['id'],$host['id']));
    }
    foreach($schools as $school)run_sql('INSERT INTO dia_diem_thcs (dot_id,truong_thcs_id,dia_diem_id) VALUES (?,?,?)',array($period['id'],$school,$id));
    return array('id'=>$id,'dot_id'=>$period['id'],'updated'=>(bool)$row);
}
function location_delete(){
    global $staff;
    need(allowed($staff),'Chỉ cán bộ tuyển sinh/admin được quản lý địa điểm thi.');
    $period=location_period_context(value('location_dot_id'),true);
    need(location_open_period($period),'Chỉ được xóa địa điểm trong đợt đang mở và còn thời gian tuyển sinh.');
    need(value('location_confirmed')==='1','Vui lòng xác nhận xóa địa điểm thi.');
    need(ctype_digit(value('location_id')),'Mã địa điểm không hợp lệ.');
    $row=location_record(value('location_id'),$period);
    need($row['dot_id']==$period['id'],'Gắn địa điểm vào đợt tuyển sinh trước khi thực hiện thao tác.');
    $reasons=location_delete_reasons($row,$period);need(!$reasons,implode(' ',$reasons));
    run_sql('DELETE FROM dia_diem_thcs WHERE dia_diem_id=?',array($row['id']));
    if(one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='dia_diem_thi_sinh'"))run_sql('DELETE FROM dia_diem_thi_sinh WHERE dia_diem_id=? AND dot_id=?',array($row['id'],$period['id']));
    run_sql('DELETE FROM dia_diem_dot WHERE dia_diem_id=?',array($row['id']));
    run_sql('DELETE FROM dia_diem_thi WHERE id=?',array($row['id']));
    return array('id'=>$row['id'],'dot_id'=>$period['id']);
}
