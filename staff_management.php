<?php
require_once dirname(__FILE__).'/room_management.php';
require_once dirname(__FILE__).'/marking_management.php';
function staff_schema_ready(){return (bool)one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='can_bo_ho_so'");}
function staff_people($include_deleted=false){
    return rows("SELECT u.id,u.username,u.hoten,u.role,cb.ma_can_bo,cb.truong_id,cb.mon_id,cb.dia_chi,cb.dien_thoai,COALESCE(cb.vai_tro,'coi_thi,cham_thi') AS vai_tro,COALESCE(cb.trang_thai,'hoat_dong') AS trang_thai,COALESCE(cb.gioi_han_ca,10) AS gioi_han_ca,t.ma_truong,t.ten_truong,t.cap_hoc,m.ten_mon FROM users u LEFT JOIN can_bo_ho_so cb ON cb.user_id=u.id LEFT JOIN truong t ON t.id=cb.truong_id LEFT JOIN mon_thi m ON m.id=cb.mon_id WHERE u.role IN ('canbo','thuky','admin','coithi','chamthi')".($include_deleted?'':" AND (cb.trang_thai IS NULL OR cb.trang_thai<>'da_xoa')").' ORDER BY u.hoten');
}
function staff_label($p){return $p['hoten'].' · '.($p['ten_truong']?$p['ten_truong']:'Chưa có trường').' · '.($p['dia_chi']?$p['dia_chi']:'Chưa có địa chỉ').' · '.($p['dien_thoai']?$p['dien_thoai']:'Chưa có SĐT');}
function staff_eligible($user,$role,$subject=0){
    $p=one("SELECT u.id,cb.* FROM users u LEFT JOIN can_bo_ho_so cb ON cb.user_id=u.id WHERE u.id=? AND u.role IN ('canbo','thuky','admin','coithi','chamthi')",array($user));
    need($p&&($p['trang_thai']===null||$p['trang_thai']==='hoat_dong'),'Cán bộ không hoạt động hoặc không hợp lệ.');
    $roles=$p['vai_tro']===null?'coi_thi,cham_thi':$p['vai_tro'];
    need(in_array($role,explode(',',$roles)),'Cán bộ chưa được thiết lập vai trò phù hợp.');
    if($role==='cham_thi')need((int)$p['mon_id']===(int)$subject,'Môn giảng dạy của cán bộ không khớp môn chấm thi.');
}
function staff_validate_profile($data){
    foreach(array('ma_can_bo','hoten','truong_id','mon_id','dia_chi','dien_thoai','vai_tro','trang_thai','gioi_han_ca') as $k)need(isset($data[$k])&&is_scalar($data[$k]),'Thiếu thông tin cán bộ: '.$k);
    need(preg_match('/^[A-Za-z0-9_-]{1,40}$/',$data['ma_can_bo']),'Mã cán bộ chỉ gồm chữ, số, gạch ngang hoặc gạch dưới (tối đa 40 ký tự).');
    need(preg_match('/^.{1,100}$/us',$data['hoten']),'Nhập họ tên không quá 100 ký tự.');
    need(ctype_digit((string)$data['truong_id'])&&one("SELECT id FROM truong WHERE id=? AND cap_hoc IN ('THCS','THPT')",array($data['truong_id'])),'Chọn trường THCS/THPT công tác.');
    need(ctype_digit((string)$data['mon_id'])&&one('SELECT id FROM mon_thi WHERE id=?',array($data['mon_id'])),'Chọn môn giảng dạy.');
    need(preg_match('/^0[0-9]{9}$/',$data['dien_thoai']),'SĐT phải gồm 10 chữ số, bắt đầu bằng 0.');
    need(preg_match('/^.{1,250}$/us',$data['dia_chi']),'Nhập địa chỉ không quá 250 ký tự.');
    $roles=$data['vai_tro']===''?array():explode(',',$data['vai_tro']);need(!array_diff($roles,array('coi_thi','cham_thi','thu_ky','lanh_dao')),'Vai trò có thể đảm nhận không hợp lệ.');
    need(in_array($data['trang_thai'],array('hoat_dong','tam_ngung')),'Trạng thái cán bộ không hợp lệ.');
    need(ctype_digit((string)$data['gioi_han_ca'])&&$data['gioi_han_ca']>=1&&$data['gioi_han_ca']<=1000,'Giới hạn số ca phải từ 1 đến 1000.');
}
function staff_save_profile($data,$user_id=0){
    if(!isset($data['ma_can_bo'])||trim($data['ma_can_bo'])===''){
        $current=$user_id?one('SELECT ma_can_bo FROM can_bo_ho_so WHERE user_id=?',array($user_id)):false;
        if($current&&$current['ma_can_bo'])$data['ma_can_bo']=$current['ma_can_bo'];
        else{rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');$next=one('SELECT COALESCE(MAX(id),0)+1 AS next_id FROM users');$number=(int)$next['next_id'];do{$data['ma_can_bo']='CB-'.str_pad((string)$number++,4,'0',STR_PAD_LEFT);}while(one('SELECT user_id FROM can_bo_ho_so WHERE ma_can_bo=?',array($data['ma_can_bo']))||one('SELECT id FROM users WHERE username=?',array('cb_'.$data['ma_can_bo'])));}
    }
    staff_validate_profile($data);
    need(!one('SELECT user_id FROM can_bo_ho_so WHERE ma_can_bo=? AND user_id<>?',array($data['ma_can_bo'],$user_id)),'Mã cán bộ đã tồn tại.');
    if($user_id){need(one("SELECT id FROM users WHERE id=? AND role IN ('canbo','thuky','admin','coithi','chamthi') FOR UPDATE",array($user_id)),'Không tìm thấy cán bộ.');run_sql('UPDATE users SET hoten=? WHERE id=?',array($data['hoten'],$user_id));}
    else{
        need(!one('SELECT id FROM users WHERE username=?',array('cb_'.$data['ma_can_bo'])),'Mã cán bộ đã được sử dụng bởi tài khoản khác.');
        run_sql("INSERT INTO users (username,password,hoten,role) VALUES (?,?,?,'canbo')",array('cb_'.$data['ma_can_bo'],auth_password_hash(sha1(uniqid(mt_rand(),true))),$data['hoten']));
        global $conn;$user_id=$conn->lastInsertId();
    }
    run_sql('INSERT INTO can_bo_ho_so (user_id,ma_can_bo,truong_id,mon_id,dia_chi,dien_thoai,vai_tro,trang_thai,gioi_han_ca) VALUES (?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE ma_can_bo=VALUES(ma_can_bo),truong_id=VALUES(truong_id),mon_id=VALUES(mon_id),dia_chi=VALUES(dia_chi),dien_thoai=VALUES(dien_thoai),vai_tro=VALUES(vai_tro),trang_thai=VALUES(trang_thai),gioi_han_ca=VALUES(gioi_han_ca)',array($user_id,$data['ma_can_bo'],$data['truong_id'],$data['mon_id'],$data['dia_chi'],$data['dien_thoai'],$data['vai_tro'],$data['trang_thai'],$data['gioi_han_ca']));
    return $user_id;
}
function staff_schedule_rows(){
    $events=array();$people=array();foreach(staff_people(true) as $p)$people[$p['id']]=$p;
    $assignments=rows("SELECT cb.user_id,cb.mon_id,cfg.dot_id,dt.ten_dot,m.ten_mon,CONCAT(dd.ten_dia_diem,' / ',p.ten_phong) AS location,cb.vai_tro FROM phong_thi_can_bo cb JOIN phong_thi p ON p.id=cb.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id JOIN dia_diem_dot cfg ON cfg.dia_diem_id=dd.id JOIN dot_tuyen_sinh dt ON dt.id=cfg.dot_id JOIN mon_thi m ON m.id=cb.mon_id");
    foreach($assignments as $a){$settings=period_configuration($a['dot_id']);if(!empty($settings['schedule']))foreach($settings['schedule'] as $slot)if($slot['subject']==$a['mon_id']&&isset($people[$a['user_id']]))$events[]=array('person'=>$people[$a['user_id']],'dot_id'=>$a['dot_id'],'period'=>$a['ten_dot'],'kind'=>'coi_thi','subject'=>$a['ten_mon'],'location'=>$a['location'],'role'=>$a['vai_tro']==='chinh'?'Giám thị 1':'Giám thị 2','date'=>$slot['date'],'session'=>$slot['session'],'start_time'=>isset($slot['start_time'])?$slot['start_time']:'','end_time'=>isset($slot['end_time'])?$slot['end_time']:'');}
    $assignments=rows("SELECT pc.*,dt.ten_dot,m.ten_mon,ct.ten_to FROM cham_thi_phan_cong pc JOIN dot_tuyen_sinh dt ON dt.id=pc.dot_id JOIN mon_thi m ON m.id=pc.mon_id LEFT JOIN cham_thi_to ct ON ct.dot_id=pc.dot_id AND ct.mon_id=pc.mon_id AND ct.user_id=pc.user_id");
    require_once dirname(__FILE__).'/marking_venues.php';
    foreach($assignments as $a){$settings=period_configuration($a['dot_id']);$team_name=$a['ten_to']?$a['ten_to']:'Tổ 1';foreach(mv_schedule_entries($settings,$a['mon_id'],$team_name) as $slot)if(isset($people[$a['user_id']]))$events[]=array('person'=>$people[$a['user_id']],'dot_id'=>$a['dot_id'],'period'=>$a['ten_dot'],'kind'=>'cham_thi','subject'=>$a['ten_mon'],'location'=>$slot['place'],'role'=>$a['ten_to']?$a['ten_to']:'Chấm thi','date'=>$slot['date'],'session'=>$slot['session'],'start_time'=>isset($slot['start_time'])?$slot['start_time']:'','end_time'=>isset($slot['end_time'])?$slot['end_time']:'');}
    $counts=array();$slots=array();foreach($events as $e){$id=$e['person']['id'];$key=$id.':'.$e['dot_id'];$slot=$id.':'.$e['date'].':'.$e['session'];if(!isset($counts[$key]))$counts[$key]=0;if(!isset($slots[$slot]))$slots[$slot]=0;$counts[$key]++;$slots[$slot]++;}
    foreach($events as $i=>$e){$id=$e['person']['id'];$warnings=array();if($slots[$id.':'.$e['date'].':'.$e['session']]>1)$warnings[]='Trùng lịch';if($counts[$id.':'.$e['dot_id']]>$e['person']['gioi_han_ca'])$warnings[]='Vượt số ca ('.$counts[$id.':'.$e['dot_id']].'/'.$e['person']['gioi_han_ca'].')';$events[$i]['warning']=implode(' · ',$warnings);}
    return $events;
}
function staff_council_site_save($action,$dot,$user){
    $settings=period_configuration($dot);
    if($action==='council_remove'){
        if(isset($settings['council_member_places'][$user]))unset($settings['council_member_places'][$user]);else return;
    }else{
        if(!isset($_POST['member_place_id']))return;
        $place=value('member_place_id');
        if($place!==''){
            need(ctype_digit($place)&&one('SELECT dia_diem_id FROM dia_diem_dot WHERE dot_id=? AND dia_diem_id=?',array($dot,$place)),'Địa điểm không thuộc đợt tuyển sinh đang chọn.');
            need(in_array(value('member_role'),array('Chủ tịch','Phó chủ tịch','Thư ký')),'Chỉ phân công địa điểm cho lãnh đạo và thư ký hội đồng.');
            $settings['council_member_places'][$user]=(int)$place;
        }elseif(isset($settings['council_member_places'][$user]))unset($settings['council_member_places'][$user]);else return;
    }
    run_sql('INSERT INTO dot_cau_hinh(dot_id,cau_hinh) VALUES (?,?) ON DUPLICATE KEY UPDATE cau_hinh=VALUES(cau_hinh)',array($dot,json_encode($settings)));
}
function staff_manage_action($action){
    global $account,$staff;
    need(allowed($staff),'Chỉ cán bộ/admin được thực hiện.');need(staff_schema_ready(),'Chưa cài đặt dữ liệu cán bộ và hội đồng.');
    rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');
    if($action==='staff_save'&&value('site_assignment')==='1'){require_once dirname(__FILE__).'/staff_site_directory.php';sd_save();
    }elseif($action==='staff_password'){
        $user=one('SELECT password FROM users WHERE id=? FOR UPDATE',array($account['id']));need(auth_password_verify(value('current_password'),$user['password']),'Mật khẩu hiện tại không đúng.');
        need(strlen(value('new_password'))>=6&&strlen(value('new_password'))<=100,'Mật khẩu mới từ 6 đến 100 ký tự.');need(value('new_password')===value('confirm_password'),'Xác nhận mật khẩu không khớp.');need(!auth_password_verify(value('new_password'),$user['password']),'Mật khẩu mới phải khác mật khẩu hiện tại.');run_sql('UPDATE users SET password=? WHERE id=?',array(auth_password_hash(value('new_password')),$account['id']));$_SESSION['notice']='Đã đổi mật khẩu.';
    }elseif($action==='staff_save'){
        $data=array();foreach(array('ma_can_bo','hoten','truong_id','mon_id','dia_chi','dien_thoai','trang_thai','gioi_han_ca') as $k)$data[$k]=value($k);
        $existing_profile=(int)value('staff_id')?one('SELECT vai_tro FROM can_bo_ho_so WHERE user_id=?',array((int)value('staff_id'))):false;$roles=$existing_profile&&$existing_profile['vai_tro']!==''?explode(',',$existing_profile['vai_tro']):array();if(value('staff_roles_present')==='1')$roles=isset($_POST['staff_roles'])&&is_array($_POST['staff_roles'])?$_POST['staff_roles']:array();foreach($roles as $role)need(is_string($role),'Vai trò không hợp lệ.');$data['vai_tro']=implode(',',array_unique($roles));
        $login_role=value('login_role','canbo');
        need(in_array($login_role,array('canbo','coithi','chamthi')),'Vai trò tài khoản không hợp lệ.');
        if(!(int)value('staff_id')&&in_array($login_role,array('coithi','chamthi'))){
            need(strlen(value('initial_password'))>=6&&strlen(value('initial_password'))<=100,'Nhập mật khẩu đăng nhập từ 6 đến 100 ký tự.');
            
        }
        $saved_id=staff_save_profile($data,(int)value('staff_id'));
        if(!(int)value('staff_id')&&in_array($login_role,array('coithi','chamthi')))run_sql('UPDATE users SET role=?,password=? WHERE id=?',array($login_role,auth_password_hash(value('initial_password')),$saved_id));$_SESSION['notice']='Đã lưu thông tin cán bộ.';
    }elseif($action==='staff_delete'){
        $id=(int)value('staff_id');need($id!== (int)$account['id'],'Không thể xóa chính cán bộ đang đăng nhập.');need(value('confirmed')==='1','Vui lòng xác nhận xóa cán bộ.');
        $p=one("SELECT id FROM users WHERE id=? AND role IN ('canbo','thuky','admin','coithi','chamthi')",array($id));need($p,'Không tìm thấy cán bộ.');
        if(one('SELECT user_id FROM can_bo_ho_so WHERE user_id=?',array($id)))run_sql("UPDATE can_bo_ho_so SET trang_thai='da_xoa' WHERE user_id=?",array($id));
        else run_sql("INSERT INTO can_bo_ho_so (user_id,ma_can_bo,trang_thai) VALUES (?,?,'da_xoa')",array($id,'__removed_'.$id));$_SESSION['notice']='Đã xóa cán bộ khỏi danh sách hoạt động. Lịch sử phân công được giữ lại.';
    }elseif($action==='staff_import'){
        require_once dirname(__FILE__).'/staff_excel.php';$count=staff_import_excel();$_SESSION['notice']='Đã nhập '.$count.' cán bộ từ Excel.';
    }elseif($action==='council_save'){
        rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');
        rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');
        $period=one('SELECT * FROM dot_tuyen_sinh WHERE id=? FOR UPDATE',array(value('council_dot')));need($period,'Đợt tuyển sinh không hợp lệ.');
        need(preg_match('/^.{1,150}$/us',value('ten_hoi_dong')),'Nhập tên hội đồng không quá 150 ký tự.');need(preg_match('/^.{1,250}$/us',value('quyet_dinh')),'Nhập quyết định không quá 250 ký tự.');
        period_valid_date(value('ngay_bat_dau'),'Ngày bắt đầu');period_valid_date(value('ngay_ket_thuc'),'Ngày kết thúc');need(value('ngay_bat_dau')<=value('ngay_ket_thuc'),'Thời gian làm việc không hợp lệ.');
        $c=one('SELECT hoi_dong_id FROM hoi_dong_dot WHERE dot_id=?',array($period['id']));
        if(value('council_mode')==='create')need(!$c,'Đợt đã có hội đồng. Hãy chọn Sửa để cập nhật.');
        if(value('council_mode')==='edit')need($c&&(string)$c['hoi_dong_id']===value('council_id'),'Hội đồng cần sửa không thuộc đợt đang chọn.');
        if(value('council_mode')==='create')need(!$c,'Đợt đã có hội đồng. Hãy chọn Sửa để cập nhật.');
        if(value('council_mode')==='edit')need($c&&(string)$c['hoi_dong_id']===value('council_id'),'Hội đồng cần sửa không thuộc đợt đang chọn.');
        if($c){$id=$c['hoi_dong_id'];run_sql('UPDATE hoi_dong SET ten_hoi_dong=? WHERE id=?',array(value('ten_hoi_dong'),$id));}
        else{$seq=one('SELECT COALESCE(MAX(id),0)+1 AS n FROM hoi_dong');$id=$seq['n'];run_sql("INSERT INTO hoi_dong (id,ky_thi_id,ten_hoi_dong,loai) VALUES (?,?,?,'tuyen_sinh')",array($id,$period['ky_thi_id'],value('ten_hoi_dong')));}
        run_sql('INSERT INTO hoi_dong_dot (hoi_dong_id,dot_id,quyet_dinh,ngay_bat_dau,ngay_ket_thuc) VALUES (?,?,?,?,?) ON DUPLICATE KEY UPDATE quyet_dinh=VALUES(quyet_dinh),ngay_bat_dau=VALUES(ngay_bat_dau),ngay_ket_thuc=VALUES(ngay_ket_thuc)',array($id,$period['id'],value('quyet_dinh'),value('ngay_bat_dau'),value('ngay_ket_thuc')));$_SESSION['notice']='Đã lưu thông tin hội đồng tuyển sinh.';
    }elseif($action==='council_member'||$action==='council_remove'){
        $c=one('SELECT hoi_dong_id FROM hoi_dong_dot WHERE dot_id=?',array(value('council_dot')));need($c,'Tạo hội đồng của đợt trước khi thêm thành viên.');$id=$c['hoi_dong_id'];$uid=value('member_id');need(ctype_digit($uid),'Cán bộ không hợp lệ.');
        if($action==='council_remove'){need(value('confirmed')==='1','Vui lòng xác nhận gỡ thành viên.');run_sql('DELETE FROM hoi_dong_thanh_vien WHERE hoi_dong_id=? AND user_id=?',array($id,$uid));run_sql('DELETE FROM phan_cong WHERE hoi_dong_id=? AND user_id=?',array($id,$uid));$_SESSION['notice']='Đã gỡ thành viên khỏi hội đồng.';}
        else{need(one("SELECT u.id FROM users u LEFT JOIN can_bo_ho_so cb ON cb.user_id=u.id WHERE u.id=? AND u.role IN ('canbo','thuky','admin','coithi','chamthi') AND (cb.trang_thai IS NULL OR cb.trang_thai<>'da_xoa')",array($uid)),'Không tìm thấy cán bộ.');need(in_array(value('member_role'),array('Chủ tịch','Phó chủ tịch','Thư ký','Thành viên')),'Vai trò hội đồng không hợp lệ.');need(in_array(value('member_status'),array('hoat_dong','tam_ngung')),'Trạng thái không hợp lệ.');run_sql('INSERT INTO phan_cong (hoi_dong_id,user_id,nhiem_vu) VALUES (?,?,?) ON DUPLICATE KEY UPDATE nhiem_vu=VALUES(nhiem_vu)',array($id,$uid,value('member_role')));run_sql('INSERT INTO hoi_dong_thanh_vien (hoi_dong_id,user_id,trang_thai) VALUES (?,?,?) ON DUPLICATE KEY UPDATE trang_thai=VALUES(trang_thai)',array($id,$uid,value('member_status')));$_SESSION['notice']='Đã lưu thành viên và vai trò trong hội đồng.';}
        staff_council_site_save($action,value('council_dot'),$uid);
    }elseif($action==='staff_invigilate'){
        $ctx=room_context(value('room_dot_id'),value('room_place_id'),true);$room=room_record(value('room_id'),$ctx);$subject=value('subject_id');need(ctype_digit($subject),'Môn thi không hợp lệ.');$valid=false;foreach($ctx['subjects'] as $s)if($s['mon_id']==$subject)$valid=true;need($valid,'Môn thi không thuộc đợt.');
        $pair=array('chinh'=>value('invigilator1'),'du_phong'=>value('invigilator2'));need(($pair['chinh']==='')===($pair['du_phong']===''),'Chọn đủ giám thị 1 và giám thị 2, hoặc để trống cả hai để gỡ phân công.');foreach($pair as $uid)if($uid!=='')staff_eligible($uid,'coi_thi');
        $_POST['invigilators']=array();foreach(rows('SELECT * FROM phong_thi_can_bo WHERE phong_id=?',array($room['id'])) as $a)$_POST['invigilators'][$a['mon_id']][$a['vai_tro']]=$a['user_id'];$_POST['invigilators'][$subject]=$pair;room_staff_save();$_SESSION['notice']='Đã lưu phân công giám thị 1 / giám thị 2.';
    }elseif($action==='staff_mark'){
        $team_users=isset($_POST['marker_ids'])&&is_array($_POST['marker_ids'])?$_POST['marker_ids']:array();
        foreach($team_users as $team_user)need(is_scalar($team_user)&&ctype_digit((string)$team_user),'Cán bộ không hợp lệ.');
        need(count($team_users)===8&&count(array_unique(array_map('intval',$team_users)))===8,'Mỗi tổ chấm phải có đúng 8 giáo viên khác nhau.');
        $ctx=marking_context(value('room_dot_id'),value('room_place_id'),true);$subject=value('subject_id');need(ctype_digit($subject),'Môn thi không hợp lệ.');$valid=false;foreach($ctx['subjects'] as $s)if($s['mon_id']==$subject)$valid=true;need($valid,'Môn thi không thuộc đợt.');
        $users=isset($_POST['marker_ids'])&&is_array($_POST['marker_ids'])?$_POST['marker_ids']:array();foreach($users as $uid){need(is_scalar($uid)&&ctype_digit((string)$uid),'Cán bộ không hợp lệ.');staff_eligible($uid,'cham_thi',$subject);}need(preg_match('/^.{1,100}$/us',value('ten_to')),'Nhập tên tổ chấm không quá 100 ký tự.');
        // Các tổ khác của cùng môn được giữ nguyên khi lưu tổ đang chọn.
        $current=rows('SELECT pc.user_id,pc.mon_id,ct.ten_to FROM cham_thi_phan_cong pc LEFT JOIN cham_thi_to ct ON ct.dot_id=pc.dot_id AND ct.mon_id=pc.mon_id AND ct.user_id=pc.user_id WHERE pc.dot_id=?',array($ctx['period']['id']));
        $_POST['examiners']=array();foreach($current as $a){if($a['mon_id']==$subject&&($a['ten_to']===value('ten_to')||($a['ten_to']===null&&value('ten_to')==='Tổ 1')))continue;$_POST['examiners'][$a['mon_id']][]=$a['user_id'];if($a['mon_id']==$subject)need(!in_array($a['user_id'],$users),'Cán bộ đang thuộc tổ chấm khác của môn này.');}
        foreach($users as $uid)$_POST['examiners'][$subject][]=$uid;
        // Gỡ metadata tổ trước khi hàm cũ gỡ phân công, trong cùng transaction.
        run_sql('DELETE FROM cham_thi_to WHERE dot_id=? AND mon_id=? AND ten_to=?',array($ctx['period']['id'],$subject,value('ten_to')));
        marking_assignment_save();foreach($users as $uid)run_sql('INSERT INTO cham_thi_to (dot_id,mon_id,user_id,ten_to) VALUES (?,?,?,?) ON DUPLICATE KEY UPDATE ten_to=VALUES(ten_to)',array($ctx['period']['id'],$subject,$uid,value('ten_to')));$_SESSION['notice']='Đã lưu phân công tổ chấm thi.';
    }else need(false,'Thao tác không được hỗ trợ.');
}
