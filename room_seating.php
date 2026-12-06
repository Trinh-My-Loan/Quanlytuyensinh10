<?php
require_once dirname(__FILE__).'/room_dashboard.php';
function ss_students($room_id){return rows('SELECT pp.ho_so_id,pp.so_ghe,hs.so_bao_danh,hs.ky_thi_id,ts.ho_ten,ts.ngay_sinh,ts.gioi_tinh,ts.so_dinh_danh,t.ten_truong FROM phan_phong pp JOIN ho_so hs ON hs.id=pp.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id LEFT JOIN truong t ON t.id=ts.truong_thcs_id WHERE pp.phong_id=? ORDER BY pp.so_ghe',array($room_id));}
function ss_url($changes=array()){$q=array('panel'=>'phong','room_tab'=>'seating');foreach(array('dot_id','dia_diem','room_id','seat_mon','seat_q','seat_page') as $key)if(rd_get($key)!=='')$q[$key]=rd_get($key);foreach($changes as $key=>$value){if($value===null)unset($q[$key]);else $q[$key]=$value;}return 'trangchucanbo.php?'.http_build_query($q);}
function ss_context(){
    $selection=rd_context();$place=(int)$selection['place_id'];if(!$place&&$selection['places'])$place=(int)$selection['places'][0]['id'];$ctx=false;$rooms=array();$room=false;
    if($place&&$selection['period']){$ctx=room_context($selection['id'],$place);$rooms=room_list($place);$room_id=rd_get('room_id',$rooms?(string)$rooms[0]['id']:'0');if($room_id==='')$room_id=$rooms?(string)$rooms[0]['id']:'0';if($room_id!=='0')$room=room_record($room_id,$ctx);}
    return array('selection'=>$selection,'context'=>$ctx,'rooms'=>$rooms,'room'=>$room,'place_id'=>$place);
}
function ss_write_reason($ctx,$room){
    if(!$ctx||!$room)return 'Chọn phòng thi trước khi xếp chỗ.';
    if(!rd_can_write($ctx))return 'Kỳ thi hoặc cấu hình địa điểm chưa cho phép thay đổi chỗ ngồi.';
    $maintenance=room_maintenance_map();if(isset($maintenance[$room['id']]))return 'Phòng đang bảo trì, chỉ được xem sơ đồ.';
    if(one('SELECT id FROM tui_bai_thi WHERE phong_id=? LIMIT 1',array($room['id'])))return 'Phòng đã có túi bài thi, chỉ được xem sơ đồ.';
    if(one('SELECT k.ho_so_id FROM ket_qua_xet_tuyen k JOIN dot_tuyen_sinh dt ON dt.id=k.dot_id WHERE dt.ky_thi_id=? AND k.da_cong_bo=1 LIMIT 1',array($ctx['period']['ky_thi_id'])))return 'Kỳ thi đã có kết quả công bố, chỉ được xem sơ đồ.';
    return '';
}
function ss_signature($ctx,$room,$students){$seats=array();foreach($students as $s)$seats[]=array((string)$s['ho_so_id'],(string)$s['so_ghe'],(string)$s['so_bao_danh']);$maintenance=room_maintenance_map();return sha1(serialize(array((string)$room['id'],(string)$room['suc_chua'],$seats,$ctx['period']['trang_thai'],$ctx['period']['exam_status'],isset($maintenance[$room['id']]))));}
function ss_action($action){
    global $staff;need(allowed($staff),'Chỉ cán bộ/admin được sắp xếp chỗ ngồi.');$ctx=room_context(value('room_dot_id'),value('room_place_id'),true);$room=room_record(value('room_id'),$ctx);$reason=ss_write_reason($ctx,$room);need($reason==='',$reason);need(value('seat_confirmed')==='1','Vui lòng xác nhận sắp xếp chỗ ngồi.');
    rows('SELECT ho_so_id FROM phan_phong WHERE phong_id=? FOR UPDATE',array($room['id']));$students=ss_students($room['id']);need(value('seat_signature')===ss_signature($ctx,$room,$students),'Sơ đồ đã thay đổi ở phiên khác. Tải lại trang trước khi sắp xếp.');need($students,'Phòng chưa có thí sinh được phân. Hãy phân phòng trước khi xếp chỗ.');
    $map=array();foreach($students as $s){need($s['ky_thi_id']==$ctx['period']['ky_thi_id'],'Có hồ sơ không thuộc kỳ thi.');need($s['so_ghe']>=1&&$s['so_ghe']<=$room['suc_chua'],'Dữ liệu ghế vượt sức chứa, cần kiểm tra trước khi sắp xếp.');$map[(int)$s['so_ghe']]=$s;}
    if($action==='room_seat_swap'){
        $from=value('seat_from');$to=value('seat_to');need(ctype_digit($from)&&ctype_digit($to)&&$from>=1&&$to>=1&&$from<=$room['suc_chua']&&$to<=$room['suc_chua']&&(int)$from!==(int)$to,'Vị trí ghế không hợp lệ.');need(isset($map[(int)$from]),'Ghế nguồn chưa có thí sinh.');$a=$map[(int)$from];$b=isset($map[(int)$to])?$map[(int)$to]:false;
        run_sql('DELETE FROM phan_phong WHERE phong_id=? AND so_ghe IN (?,?)',array($room['id'],$from,$to));run_sql('INSERT INTO phan_phong (ho_so_id,phong_id,so_ghe) VALUES (?,?,?)',array($a['ho_so_id'],$room['id'],$to));if($b)run_sql('INSERT INTO phan_phong (ho_so_id,phong_id,so_ghe) VALUES (?,?,?)',array($b['ho_so_id'],$room['id'],$from));$_SESSION['notice']='Đã đổi chỗ ngồi. Số báo danh được giữ nguyên.';
    }else{
        need($action==='room_seat_auto','Thao tác không được hỗ trợ.');$ordered=rows('SELECT pp.ho_so_id FROM phan_phong pp JOIN ho_so hs ON hs.id=pp.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE pp.phong_id=? ORDER BY CASE WHEN hs.so_bao_danh IS NULL OR hs.so_bao_danh=\'\' THEN 1 ELSE 0 END,hs.so_bao_danh,ts.ho_ten,hs.id',array($room['id']));need(count($ordered)<=$room['suc_chua'],'Số thí sinh vượt sức chứa phòng.');run_sql('DELETE FROM phan_phong WHERE phong_id=?',array($room['id']));foreach($ordered as $i=>$s)run_sql('INSERT INTO phan_phong (ho_so_id,phong_id,so_ghe) VALUES (?,?,?)',array($s['ho_so_id'],$room['id'],$i+1));$_SESSION['notice']='Đã xếp chỗ theo SBD cho '.count($ordered).' thí sinh trong phòng. SBD được giữ nguyên.';
    }
    return array('dot_id'=>$ctx['period']['id'],'place_id'=>$ctx['place']['id'],'room_id'=>$room['id']);
}
