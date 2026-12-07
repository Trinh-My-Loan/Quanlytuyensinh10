<?php
require_once dirname(__FILE__).'/location_management.php';
require_once dirname(__FILE__).'/location_roster.php';
function sb_get($key,$default=''){return isset($_GET[$key])&&is_scalar($_GET[$key])?trim((string)$_GET[$key]):$default;}
function sb_url($changes=array()){$q=array('panel'=>'sbd');foreach(array('dot_id','sbd_q','sbd_room','sbd_status','sbd_page') as $key)if(sb_get($key)!=='')$q[$key]=sb_get($key);foreach($changes as $key=>$value){if($value===null)unset($q[$key]);else $q[$key]=$value;}return 'trangchucanbo.php?'.http_build_query($q);}
function sb_context($write=false){
 global $staff;need(allowed($staff),'Chỉ cán bộ/admin được quản lý số báo danh.');$periods=rows("SELECT dt.*,kt.trang_thai AS exam_status FROM dot_tuyen_sinh dt JOIN ky_thi kt ON kt.id=dt.ky_thi_id ORDER BY CASE WHEN dt.trang_thai IN ('mo','khoa') AND kt.trang_thai IN ('nhan_ho_so','khoa_ho_so') THEN 0 ELSE 1 END,CASE WHEN EXISTS (SELECT 1 FROM nguyen_vong nv JOIN ho_so hs ON hs.id=nv.ho_so_id WHERE nv.dot_id=dt.id AND hs.ky_thi_id=dt.ky_thi_id AND hs.trang_thai IN ('da_duyet','da_khoa')) THEN 0 ELSE 1 END,dt.id");$id=$write?value('sbd_dot_id'):sb_get('dot_id',$periods?(string)$periods[0]['id']:'0');need(ctype_digit((string)$id),'Đợt tuyển sinh không hợp lệ.');$period=false;foreach($periods as $p)if($p['id']==$id)$period=$p;
 if($period)$period=location_period_context($id);
 if($write){need($period,'Không tìm thấy đợt.');one('SELECT id FROM ky_thi WHERE id=? FOR UPDATE',array($period['ky_thi_id']));$period=location_period_context($id,true);need(sb_editable($period),'Không thể đổi SBD khi kỳ thi đã diễn ra hoặc đợt đã xét/công bố.');need(one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='sbd_lich_su'"),'Cần cài database/sbd_lich_su.sql.');}
 return array('id'=>$id,'period'=>$period,'periods'=>$periods);
}
function sb_editable($p){return $p&&in_array($p['trang_thai'],array('mo','khoa'))&&in_array($p['exam_status'],array('nhan_ho_so','khoa_ho_so'));}
function sb_valid($sbd){return (bool)preg_match('/^[A-Z0-9][A-Z0-9_-]{0,99}$/D',$sbd);}
function sb_candidates($ctx,$filter=true,$status=true,$include_ineligible=false){
 if(!$ctx['period'])return array();$kid=$ctx['period']['ky_thi_id'];$lr_enabled=lr_ready();$lr_join=$lr_enabled?' LEFT JOIN dia_diem_thi_sinh lr ON lr.ho_so_id=hs.id AND lr.dot_id='.(int)$ctx['id'].' ':'';$lr_place=$lr_enabled?'CASE WHEN lr.ho_so_id IS NOT NULL THEN lr.dia_diem_id ELSE ds.dia_diem_id END':'ds.dia_diem_id';$data=rows("SELECT hs.id,hs.so_bao_danh,hs.trang_thai,hs.diem_uu_tien,hs.khu_vuc_id,kv.ten_khu_vuc,ts.ho_ten,ts.ngay_sinh,t.ten_truong AS middle_school,pp.phong_id,pp.so_ghe,p.ten_phong,p.dia_diem_id AS room_place_id,dd.id AS place_id,dd.ma_dia_diem,dd.ten_dia_diem,cfg.dot_id AS place_dot,dd.ky_thi_id AS place_exam FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN truong t ON t.id=ts.truong_thcs_id LEFT JOIN khu_vuc kv ON kv.id=hs.khu_vuc_id LEFT JOIN phan_phong pp ON pp.ho_so_id=hs.id LEFT JOIN phong_thi p ON p.id=pp.phong_id LEFT JOIN dia_diem_thcs ds ON ds.truong_thcs_id=ts.truong_thcs_id AND ds.dot_id=? ".$lr_join." LEFT JOIN dia_diem_thi dd ON dd.id=COALESCE(".$lr_place.",p.dia_diem_id) LEFT JOIN dia_diem_dot cfg ON cfg.dia_diem_id=dd.id WHERE hs.ky_thi_id=? AND (?=1 OR (hs.trang_thai IN ('da_duyet','da_khoa') AND EXISTS (SELECT 1 FROM nguyen_vong nv WHERE nv.ho_so_id=hs.id AND nv.dot_id=?))) ORDER BY ts.ho_ten,hs.id",array($ctx['id'],$kid,$include_ineligible?1:0,$ctx['id']));
 $duplicates=array();foreach(rows("SELECT UPPER(TRIM(so_bao_danh)) AS number,COUNT(*) AS n FROM ho_so WHERE ky_thi_id=? AND so_bao_danh IS NOT NULL AND TRIM(so_bao_danh)<>'' GROUP BY UPPER(TRIM(so_bao_danh)) HAVING COUNT(*)>1",array($kid)) as $r)$duplicates[$r['number']]=true;
 $source=admission_source($kid,$ctx['id']);$scores=array();foreach($source['candidates'] as $c)$scores[$c['id']]=$c;$result=array();
 foreach($data as $i=>$row)$data[$i]['diem_uu_tien']=isset($scores[$row['id']])?$scores[$row['id']]['diem_khu_vuc']:0;
 foreach($data as $row){$number=(string)$row['so_bao_danh'];$row['warnings']=array();if($number!==''&&!sb_valid($number))$row['warnings'][]='SBD sai định dạng';if($number!==''&&isset($duplicates[strtoupper(trim($number))]))$row['warnings'][]='SBD bị trùng trong kỳ thi';if($row['phong_id']&&($row['room_place_id']!=$row['place_id']||$row['place_exam']!=$kid||($row['place_dot']&&$row['place_dot']!=$ctx['id'])))$row['warnings'][]='Phòng thi không thuộc kỳ/đợt đang chọn';$row['number_status']=$number!==''?'assigned':'pending';$row['score']=isset($scores[$row['id']])?$scores[$row['id']]['tong']:null;$row['wishes']=isset($scores[$row['id']])?$scores[$row['id']]['nv']:array();$row['can_issue']=in_array($row['trang_thai'],array('da_duyet','da_khoa'))&&count($row['wishes'])>0;$row['eligibility_reason']=$row['can_issue']?'':(!in_array($row['trang_thai'],array('da_duyet','da_khoa'))?'Hồ sơ chưa được duyệt':'Chưa đăng ký nguyện vọng trong đợt');
  if($filter){if(sb_get('sbd_q')!==''&&mb_stripos('HS'.$row['id'].' '.$row['id'].' '.$row['ho_ten'].' '.$number,sb_get('sbd_q'),0,'UTF-8')===false)continue;$room=sb_get('sbd_room');if($room==='unassigned'&&$row['phong_id'])continue;if(substr($room,0,2)==='p:'&&(string)$row['place_id']!==substr($room,2))continue;if(substr($room,0,2)==='r:'&&(string)$row['phong_id']!==substr($room,2))continue;if($status&&sb_get('sbd_status')!==''&&sb_get('sbd_status')!==$row['number_status'])continue;}$result[]=$row;
 }return $result;
}
function sb_stats($rows){$s=array('total'=>count($rows),'assigned'=>0,'pending'=>0,'error'=>0);foreach($rows as $r){if((string)$r['so_bao_danh']!=='')$s['assigned']++;else $s['pending']++;if($r['warnings'])$s['error']++;}return $s;}
function sb_selected($ctx,$required=false){
 $posted=isset($_POST['sbd_ids'])?$_POST['sbd_ids']:array();need(is_array($posted),'Danh sách chọn không hợp lệ.');need(count($posted)<=500,'Chọn tối đa 500 hồ sơ mỗi lần.');$ids=array();foreach($posted as $id){need(is_scalar($id)&&ctype_digit((string)$id),'Mã hồ sơ không hợp lệ.');$ids[(string)$id]=true;}if($required)need($ids,'Chọn ít nhất một hồ sơ.');$candidates=sb_candidates($ctx,true);if(!$ids)return $candidates;$selected=array();foreach($candidates as $r)if(isset($ids[(string)$r['id']])){$selected[]=$r;unset($ids[(string)$r['id']]);}need(!$ids,'Hồ sơ đã chọn không còn đủ điều kiện hoặc không thuộc bộ lọc/đợt.');return $selected;
}
function sb_change_allowed($row){need(!one('SELECT id FROM bai_thi WHERE ho_so_id=? LIMIT 1',array($row['id'])),'Hồ sơ #'.$row['id'].' đã có bài thi, không được đổi/xóa SBD.');need(!one('SELECT ho_so_id FROM ket_qua_xet_tuyen WHERE ho_so_id=? LIMIT 1',array($row['id'])),'Hồ sơ #'.$row['id'].' đã có kết quả xét tuyển, không được đổi/xóa SBD.');need(!$row['warnings']||!in_array('Phòng thi không thuộc kỳ/đợt đang chọn',$row['warnings']),'Kiểm tra lại phòng thi của hồ sơ trước khi đổi SBD.');}
function sb_write($ctx,$row,$number,$action){global $account;run_sql('UPDATE ho_so SET so_bao_danh=? WHERE id=?',array($number,$row['id']));run_sql('INSERT INTO sbd_lich_su (ho_so_id,dot_id,user_id,sbd_cu,sbd_moi,thao_tac) VALUES (?,?,?,?,?,?)',array($row['id'],$ctx['id'],$account['id'],$row['so_bao_danh'],$number,$action));}
function sb_auto(){
 $ctx=sb_context(true);need(value('sbd_confirmed')==='1','Xác nhận cấp SBD tự động.');
 need(preg_match('/^[rp]:[0-9]+$/D',sb_get('sbd_room')),'Chọn địa điểm hoặc phòng thi để cấp SBD.');
 $pending=array();foreach(sb_selected($ctx) as $r)if((string)$r['so_bao_danh']===''){$pending[]=$r;sb_change_allowed($r);}
 need($pending,'Không có hồ sơ chưa cấp SBD trong phạm vi đã chọn.');
 $used=array();foreach(rows("SELECT so_bao_danh FROM ho_so WHERE ky_thi_id=? AND so_bao_danh IS NOT NULL",array($ctx['period']['ky_thi_id'])) as $r)$used[strtoupper(trim($r['so_bao_danh']))]=true;
 $plan=array();foreach($pending as $r){
  need($r['place_id']&&$r['place_exam']==$ctx['period']['ky_thi_id']&&$r['place_dot']==$ctx['id'],'Thí sinh chưa được gắn địa điểm thi hợp lệ trong đợt. Hãy bố trí trường THCS vào địa điểm trước.');
  $prefix=strtoupper($r['ma_dia_diem']);
  need(sb_valid($prefix.'0000'),'Mã địa điểm không hợp lệ.');
  $available=array();for($i=0;$i<10000;$i++){$candidate=$prefix.str_pad($i,4,'0',STR_PAD_LEFT);if(!isset($used[$candidate]))$available[]=$candidate;}
  need($available,'Đã hết 10.000 SBD cho mã địa điểm này.');
  $random_index=function_exists('random_int')?random_int(0,count($available)-1):mt_rand(0,count($available)-1);
  $sbd=$available[$random_index];$used[$sbd]=true;$plan[]=array($r,$sbd);
 }
 foreach($plan as $item)sb_write($ctx,$item[0],$item[1],'auto');return array('dot_id'=>$ctx['id'],'count'=>count($pending));
}
function sb_manual(){
 $ctx=sb_context(true);$id=value('sbd_profile');need(ctype_digit($id),'Chọn hồ sơ hợp lệ.');$found=false;foreach(sb_candidates($ctx,false) as $row)if((string)$row['id']===$id)$found=$row;need($found,'Hồ sơ chưa được duyệt hoặc chưa đăng ký nguyện vọng trong đợt.');need((string)$found['so_bao_danh']===value('sbd_expected'),'SBD đã thay đổi; tải lại trang trước khi sửa.');$number=strtoupper(trim(value('sbd_number')));need(sb_valid($number),'SBD gồm 1–100 chữ cái không dấu, chữ số, gạch ngang hoặc gạch dưới.');need(!one('SELECT id FROM ho_so WHERE ky_thi_id=? AND id<>? AND so_bao_danh=? LIMIT 1',array($ctx['period']['ky_thi_id'],$id,$number)),'SBD đã được sử dụng trong kỳ thi.');need($number!==(string)$found['so_bao_danh'],'SBD mới trùng SBD hiện tại.');sb_change_allowed($found);sb_write($ctx,$found,$number,'manual');return array('dot_id'=>$ctx['id'],'count'=>1);
}
function sb_clear(){
 $ctx=sb_context(true);need(value('sbd_confirmed')==='1','Xác nhận xóa SBD đã chọn.');$selected=sb_selected($ctx,true);$expected=isset($_POST['sbd_expected'])&&is_array($_POST['sbd_expected'])?$_POST['sbd_expected']:array();$count=0;foreach($selected as $r)if((string)$r['so_bao_danh']!==''){need(isset($expected[$r['id']])&&is_scalar($expected[$r['id']])&&(string)$r['so_bao_danh']===(string)$expected[$r['id']],'SBD đã thay đổi; tải lại trang trước khi xóa.');sb_change_allowed($r);sb_write($ctx,$r,null,'clear');$count++;}need($count>0,'Các hồ sơ đã chọn chưa có SBD.');return array('dot_id'=>$ctx['id'],'count'=>$count);
}
function sb_export(){
 $ctx=sb_context();$data=sb_candidates($ctx,true,true,true);header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="danh-sach-so-bao-danh.csv"');echo "\xEF\xBB\xBF";$out=fopen('php://output','w');fputcsv($out,array('Mã hồ sơ','Họ tên','Ngày sinh','Trường THCS','Điểm xét tuyển','Nguyện vọng','Địa điểm thi','Phòng thi','Ghế','Khu vực','Điểm ưu tiên','SBD','Trạng thái','Cảnh báo'));foreach($data as $r){$wishes=array();foreach($r['wishes'] as $order=>$nv)$wishes[]='NV'.$order.': '.$nv['ten_truong'];$line=array('HS'.$r['id'],$r['ho_ten'],$r['ngay_sinh'],$r['middle_school'],$r['score'],implode('; ',$wishes),$r['ten_dia_diem'],$r['ten_phong'],$r['so_ghe'],$r['ten_khu_vuc'],$r['diem_uu_tien'],$r['so_bao_danh'],$r['number_status'],implode('; ',$r['warnings']));foreach($line as $k=>$v)if(preg_match('/^[=+@\-\t\r]/',(string)$v))$line[$k]="'".$v;fputcsv($out,$line);}fclose($out);exit;
}

function sb_room_codes(){
 $codes=array();if(one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='phong_thi_bo_sung'"))foreach(rows('SELECT phong_id,ma_phong FROM phong_thi_bo_sung') as $r)$codes[$r['phong_id']]=$r['ma_phong'];return $codes;
}
