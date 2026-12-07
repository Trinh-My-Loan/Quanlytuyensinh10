<?php
require_once dirname(__FILE__).'/secretary_period_context.php';
function secretary_workflow_bootstrap(){global $secretary_period;$secretary_period=secretary_open_period();$_GET['dot_id']=$secretary_period?(string)$secretary_period['id']:'0';$_GET['ky_thi']=$secretary_period?(string)$secretary_period['ky_thi_id']:'0';}
function secretary_url($tab,$extra=array()){global $page;return ($page==='hoidongchamthi'?'hoidongchamthi.php':'trangchuthuky.php').'?'.http_build_query(array_merge(array('tab'=>$tab,'dot_id'=>isset($_GET['dot_id'])?$_GET['dot_id']:0,'ky_thi'=>isset($_GET['ky_thi'])?$_GET['ky_thi']:0),$extra));}
function secretary_bag($id,$lock=false){
    global $secretary_period;need($secretary_period,'Chưa có đợt tuyển sinh đang mở.');need(is_scalar($id)&&ctype_digit((string)$id),'Túi bài thi không hợp lệ.');
    $bag=one('SELECT t.*,m.ten_mon,p.ten_phong,p.dia_diem_id,dd.ten_dia_diem,dd.ky_thi_id FROM tui_bai_thi t JOIN mon_thi m ON m.id=t.mon_id JOIN phong_thi p ON p.id=t.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id JOIN dia_diem_dot cfg ON cfg.dia_diem_id=dd.id WHERE t.id=? AND cfg.dot_id=? AND dd.ky_thi_id=?'.($lock?' FOR UPDATE':''),array($id,$secretary_period['id'],$secretary_period['ky_thi_id']));need($bag,'Túi bài thi không thuộc đợt đang mở.');return $bag;
}
function secretary_action_scope($action){
    if($action==='logout')return;
    if($action==='council_appeal')need(marking_council_account($GLOBALS['account']['id']),'Không có quyền xử lý đơn phúc khảo.');
    if(in_array($action,array('secretary_create_bag','issue','cancel')))need(marking_council_account($GLOBALS['account']['id']),'Chức năng quản lý túi bài thi và phách thuộc Hội đồng chấm thi.');
    global $secretary_period,$account;need($account&&$account['role']==='thuky','Không có quyền thư ký.');need($secretary_period,'Chưa có đợt tuyển sinh đang mở.');
    if(isset($_POST['secretary_dot']))need(value('secretary_dot')===(string)$secretary_period['id'],'Đợt tuyển sinh đã thay đổi. Vui lòng tải lại trang.');
    if(in_array($action,array('issue','cancel','import_scores')))secretary_bag(value('tui_id'));
    if($action==='save_score'){$b=one('SELECT tui_id FROM bai_thi WHERE id=?',array(value('bai_thi_id')));need($b,'Bài thi không tồn tại.');secretary_bag($b['tui_id']);}
    if($action==='save_import_scores'){$pending=isset($_SESSION['pending_import'])?$_SESSION['pending_import']:false;need($pending,'Chưa có file điểm đang chờ xác nhận.');secretary_bag($pending['bag_id']);}
}
function secretary_create_bag(){
    global $account,$secretary_period;secretary_action_scope('secretary_create_bag');rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');
    $room=value('secretary_room');$subject=value('secretary_subject');need(ctype_digit($room)&&ctype_digit($subject),'Phòng hoặc môn thi không hợp lệ.');
    $r=one('SELECT p.* FROM phong_thi p JOIN dia_diem_dot cfg ON cfg.dia_diem_id=p.dia_diem_id WHERE p.id=? AND cfg.dot_id=? FOR UPDATE',array($room,$secretary_period['id']));need($r,'Phòng không thuộc đợt đang mở.');
    need(one('SELECT mon_id FROM ky_thi_mon WHERE ky_thi_id=? AND mon_id=?',array($secretary_period['ky_thi_id'],$subject)),'Môn thi không thuộc kỳ thi.');
    need(!one('SELECT id FROM tui_bai_thi WHERE phong_id=? AND mon_id=?',array($room,$subject)),'Phòng đã có túi bài thi cho môn này.');
    $students=rows('SELECT DISTINCT hs.id FROM phan_phong pp JOIN ho_so hs ON hs.id=pp.ho_so_id WHERE pp.phong_id=? AND hs.ky_thi_id=? ORDER BY hs.id',array($room,$secretary_period['ky_thi_id']));
    foreach($students as $student)need(!one('SELECT id FROM bai_thi WHERE ho_so_id=? AND mon_id=?',array($student['id'],$subject)),'Một thí sinh của phòng đã có bài thi môn này trong túi khác.');
    $used=array();foreach(rows('SELECT ma_tui FROM tui_bai_thi') as $b){$digits=preg_replace('/[^0-9]/','',$b['ma_tui']);if(strlen($digits)>=2)$used[substr($digits,0,2)]=true;}foreach(rows('SELECT so_phach FROM nhat_ky_phach UNION SELECT so_phach FROM bai_thi WHERE so_phach IS NOT NULL') as $code)$used[substr($code['so_phach'],0,2)]=true;
    $prefix=false;for($i=0;$i<100;$i++){$candidate=str_pad($i,2,'0',STR_PAD_LEFT);if(!isset($used[$candidate])){$prefix=$candidate;break;}}need($prefix!==false,'Không còn đầu mã túi khả dụng để cấp số phách 4 chữ số.');need(count($students)<=100,'Mỗi túi hỗ trợ tối đa 100 bài thi.');
    $next=one('SELECT COALESCE(MAX(id),0)+1 AS n FROM tui_bai_thi');$bagid=$next['n'];$code='TUI-'.$prefix.'-P'.$room.'-M'.$subject;need(strlen($code)<=30,'Mã túi vượt quá giới hạn.');
    run_sql("INSERT INTO tui_bai_thi(id,ma_tui,phong_id,mon_id,trang_thai) VALUES (?,?,?,?,'chua_cap')",array($bagid,$code,$room,$subject));$next=one('SELECT COALESCE(MAX(id),0)+1 AS n FROM bai_thi');$examid=$next['n'];
    foreach($students as $student)run_sql("INSERT INTO bai_thi(id,ma_bai_thi,ho_so_id,mon_id,tui_id,so_phach,trang_thai_phach,vang_thi) VALUES (?,?,?,?,?,NULL,'chua_cap',0)",array($examid++,'BT-'.$bagid.'-'.$student['id'],$student['id'],$subject,$bagid));return $bagid;
}
function secretary_subject_date($subject){global $secretary_period;if(!$secretary_period)return 'Chưa thiết lập ngày thi';$settings=period_configuration($secretary_period['id']);$dates=array();if(!empty($settings['schedule']))foreach($settings['schedule'] as $slot)if($slot['subject']==$subject)$dates[]=date('d/m/Y',strtotime($slot['date'])).' · '.($slot['session']==='sang'?'Sáng':'Chiều');return $dates?implode(', ',array_unique($dates)):'Chưa thiết lập ngày thi';}
