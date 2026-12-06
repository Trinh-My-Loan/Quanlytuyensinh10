<?php
require_once dirname(__FILE__).'/council_management.php';
require_once dirname(__FILE__).'/location_management.php';
if(!function_exists('sw_get')){function sw_get($key,$default=''){return isset($_GET[$key])&&is_scalar($_GET[$key])?trim((string)$_GET[$key]):$default;}}
function co_data(){
 global $staff;need(allowed($staff),'Chỉ cán bộ/admin được xem hội đồng tuyển sinh.');
 $data=council_dashboard_data(sw_get('dot_id'));$result=array();$areas=array();$places=array();$people=array();$active=0;
 foreach($data['rows'] as $row){
  $row['leaders']=array('Chủ tịch'=>array(),'Phó chủ tịch'=>array(),'Thư ký'=>array());foreach($row['members'] as $m){$people[$m['id']]=true;if(isset($row['leaders'][$m['nhiem_vu']]))$row['leaders'][$m['nhiem_vu']][]=$m['hoten'];}
  $row['areas']=array();if(location_info_ready())foreach(rows("SELECT DISTINCT info.quan_huyen FROM dia_diem_dot d JOIN dia_diem_thong_tin info ON info.dia_diem_id=d.dia_diem_id WHERE d.dot_id=? AND info.quan_huyen<>'' ORDER BY info.quan_huyen",array($row['dot_id'])) as $a){$row['areas'][]=$a['quan_huyen'];$areas[$a['quan_huyen']]=$a['quan_huyen'];}
  $n=one('SELECT COUNT(*) AS n FROM phan_phong pp JOIN phong_thi p ON p.id=pp.phong_id JOIN dia_diem_dot d ON d.dia_diem_id=p.dia_diem_id WHERE d.dot_id=?',array($row['dot_id']));$row['students']=(int)$n['n'];foreach($row['places'] as $p)$places[$p['id']]=true;if($row['status']==='hoat_dong')$active++;
  $result[]=$row;
 }
 $filtered=array();foreach($result as $row){if(sw_get('council_status')!==''&&sw_get('council_status')!==$row['status'])continue;if(sw_get('council_area')!==''&&!in_array(sw_get('council_area'),$row['areas']))continue;if(sw_get('council_q')!==''&&mb_stripos('HD'.str_pad($row['id'],3,'0',STR_PAD_LEFT).' '.$row['ten_hoi_dong'].' '.$row['ten_dot'],sw_get('council_q'),0,'UTF-8')===false)continue;$filtered[]=$row;}
 sort($areas);return array('rows'=>$filtered,'areas'=>$areas,'total'=>count($result),'places'=>count($places),'staff'=>count($people),'active'=>$active);
}
function co_labels(){return array('hoat_dong'=>'Đang hoạt động','da_phan_cong'=>'Đã phân công','chua_phan_cong'=>'Chờ phân công','ket_thuc'=>'Hoàn tất');}
function co_export(){
 $data=co_data();$labels=co_labels();header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="hoi-dong-tuyen-sinh.csv"');echo "\xEF\xBB\xBF";$out=fopen('php://output','w');fputcsv($out,array('Mã hội đồng','Tên hội đồng','Đợt tuyển sinh','Khu vực','Chủ tịch','Phó chủ tịch','Thư ký','Điểm thi','Thí sinh đã xếp','Cán bộ','Từ ngày','Đến ngày','Trạng thái'));
 foreach($data['rows'] as $r){$line=array('HD'.str_pad($r['id'],3,'0',STR_PAD_LEFT),$r['ten_hoi_dong'],$r['ten_dot'],implode(', ',$r['areas']),implode(', ',$r['leaders']['Chủ tịch']),implode(', ',$r['leaders']['Phó chủ tịch']),implode(', ',$r['leaders']['Thư ký']),count($r['places']),$r['students'],$r['member_count'],$r['ngay_bat_dau'],$r['ngay_ket_thuc'],$labels[$r['status']]);foreach($line as $k=>$v)if(preg_match('/^[=+@\-\t\r]/',(string)$v))$line[$k]="'".$v;fputcsv($out,$line);}fclose($out);exit;
}
