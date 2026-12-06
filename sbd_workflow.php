<?php
require_once dirname(__FILE__).'/sbd_dashboard.php';
function sb_workflow_signature($ctx,$candidates){return sha1(serialize(array($ctx['period'],$candidates,rows('SELECT id,so_bao_danh FROM ho_so WHERE ky_thi_id=? ORDER BY id',array($ctx['period']['ky_thi_id'])))));}
function sb_workflow_pending($dot){global $account;$p=isset($_SESSION['sbd_workflow'][$dot])?$_SESSION['sbd_workflow'][$dot]:false;return $p&&$p['user_id']==$account['id']&&time()-$p['created']<=1800?$p:false;}
function sb_workflow_prepare($cancel=false){
 global $account;$ctx=sb_context(true);$candidates=sb_candidates($ctx,false,true,true);$valid=array();foreach(rows('SELECT dia_diem_id FROM dia_diem_dot WHERE dot_id=?',array($ctx['id'])) as $site)$valid[(string)$site['dia_diem_id']]=true;
 $input=isset($_POST['sb_places'])?$_POST['sb_places']:array();need(is_array($input),'Danh sách địa điểm không hợp lệ.');$places=array();foreach($input as $id){need(is_scalar($id)&&isset($valid[(string)$id]),'Địa điểm không thuộc đợt.');$places[(string)$id]=true;}if(!$places)$places=$valid;
 $used=array();foreach(rows('SELECT so_bao_danh FROM ho_so WHERE ky_thi_id=? AND so_bao_danh IS NOT NULL',array($ctx['period']['ky_thi_id'])) as $row)$used[strtoupper(trim($row['so_bao_danh']))]=true;
 $changes=array();$skipped=0;foreach($candidates as $row){if(!isset($places[(string)$row['place_id']]))continue;$old=trim((string)$row['so_bao_danh']);if($cancel?$old==='':($old!==''||!$row['can_issue']))continue;
  try{sb_change_allowed($row);need(!$cancel||!$row['phong_id'],'Thí sinh đã phân phòng.');need($row['place_dot']==$ctx['id']&&$row['place_exam']==$ctx['period']['ky_thi_id'],'Địa điểm không hợp lệ.');}catch(Exception $e){$skipped++;continue;}
  $number=null;if(!$cancel){$prefix=strtoupper($row['ma_dia_diem']);need(sb_valid($prefix.'0000'),'Mã địa điểm không hợp lệ.');$available=array();for($n=0;$n<10000;$n++){$value=$prefix.str_pad($n,4,'0',STR_PAD_LEFT);if(!isset($used[$value]))$available[]=$value;}need($available,'Địa điểm đã hết 10.000 SBD.');$index=function_exists('random_int')?random_int(0,count($available)-1):mt_rand(0,count($available)-1);$number=$available[$index];$used[$number]=true;}
  $changes[]=array('id'=>$row['id'],'name'=>$row['ho_ten'],'site'=>$row['ten_dia_diem'],'site_id'=>$row['place_id'],'old'=>$row['so_bao_danh'],'number'=>$number);
 }
 need($changes,$cancel?'Không có SBD có thể hủy tại các địa điểm đã chọn. SBD đã phân phòng, có bài thi hoặc kết quả được giữ nguyên.':'Không có hồ sơ đủ điều kiện chưa cấp SBD tại các địa điểm đã chọn.');
 $preview=array('dot_id'=>$ctx['id'],'user_id'=>$account['id'],'created'=>time(),'token'=>sha1(uniqid(mt_rand(),true)),'kind'=>$cancel?'cancel':'issue','changes'=>$changes,'skipped'=>$skipped,'signature'=>sb_workflow_signature($ctx,$candidates));
 $_SESSION['sbd_workflow'][$ctx['id']]=$preview;return array('dot_id'=>$ctx['id'],'count'=>count($changes),'kind'=>'preview');
}
function sb_workflow_save(){
 $ctx=sb_context(true);$preview=sb_workflow_pending($ctx['id']);need($preview&&value('sbd_preview_token')===$preview['token'],'Bản xem trước không còn hợp lệ. Vui lòng cấp SBD tự động lại.');need(value('sbd_save_confirmed')==='1','Vui lòng xác nhận lưu SBD vào đợt thi.');
 $candidates=sb_candidates($ctx,false,true,true);need(sb_workflow_signature($ctx,$candidates)===$preview['signature'],'Danh sách đã thay đổi. Vui lòng tạo lại bản xem trước trước khi lưu.');$by_id=array();foreach($candidates as $row)$by_id[$row['id']]=$row;
 foreach($preview['changes'] as $change){need(isset($by_id[$change['id']]),'Hồ sơ không còn trong danh sách.');$row=$by_id[$change['id']];need((string)$row['so_bao_danh']===(string)$change['old'],'SBD đã thay đổi.');sb_change_allowed($row);
  if($preview['kind']==='issue'){need($row['can_issue']&&trim((string)$row['so_bao_danh'])==='','Hồ sơ không còn đủ điều kiện cấp SBD.');need(!one('SELECT id FROM ho_so WHERE ky_thi_id=? AND so_bao_danh=? LIMIT 1',array($ctx['period']['ky_thi_id'],$change['number'])),'SBD đã được sử dụng. Vui lòng tạo lại bản xem trước.');}else need(!$row['phong_id'],'Thí sinh đã phân phòng, không thể hủy SBD.');
  sb_write($ctx,$row,$change['number'],$preview['kind']==='issue'?'auto':'clear');
 }
 unset($_SESSION['sbd_workflow'][$ctx['id']]);return array('dot_id'=>$ctx['id'],'count'=>count($preview['changes']),'kind'=>$preview['kind']);
}
function sb_workflow_discard(){global $account,$staff;need(allowed($staff),'Không có quyền.');$dot=value('sbd_dot_id');$preview=sb_workflow_pending($dot);need($preview,'Không có bản xem trước.');unset($_SESSION['sbd_workflow'][$dot]);return array('dot_id'=>$dot,'count'=>0,'kind'=>'discard');}
