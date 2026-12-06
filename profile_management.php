<?php
function pr_get($key,$default=''){return isset($_GET[$key])&&is_scalar($_GET[$key])?trim((string)$_GET[$key]):$default;}
function pr_metadata_ready(){return (bool)one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='ho_so_tiep_nhan'");}
function pr_types(){return array('NV1'=>'NV1','NV2'=>'NV2','NV3'=>'NV3');}
function pr_status($status){$labels=array('nhap'=>'Chưa duyệt','da_nop'=>'Chưa duyệt','da_duyet'=>'Đã duyệt','da_khoa'=>'Đã duyệt','tu_choi'=>'Từ chối');return isset($labels[$status])?$labels[$status]:$status;}
function pr_url($changes=array()){
    $q=array('panel'=>'hoso');foreach(array('dot_id','q','review_filter','school','area','wish_type','registration','date_from','date_to','group','profile_tab','sort','direction','per_page','p') as $key)if(pr_get($key)!=='')$q[$key]=pr_get($key);
    foreach($changes as $key=>$value){if($value===null)unset($q[$key]);else $q[$key]=$value;}return 'trangchucanbo.php?'.http_build_query($q);
}
function pr_context(){
    $periods=rows('SELECT id,ten_dot AS ten FROM dot_tuyen_sinh ORDER BY id DESC');$id=pr_get('dot_id',$periods?(string)$periods[0]['id']:'0');$period=one('SELECT * FROM dot_tuyen_sinh WHERE id=?',array($id));
    return array('periods'=>$periods,'period'=>$period,'id'=>$id);
}
function pr_query($context,$omit=array()){
    $meta=pr_metadata_ready();$period=$context['period'];$id=$period?$period['id']:0;
    $from=" FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id LEFT JOIN truong thcs ON thcs.id=ts.truong_thcs_id LEFT JOIN nguyen_vong nv ON nv.ho_so_id=hs.id AND nv.dot_id=? AND nv.thu_tu=1 LEFT JOIN truong t ON t.id=nv.truong_id LEFT JOIN khu_vuc kv ON kv.id=hs.khu_vuc_id";
    if($meta)$from.=' LEFT JOIN ho_so_tiep_nhan meta ON meta.ho_so_id=hs.id AND meta.dot_id='.(int)$id;
    $where=' WHERE hs.ky_thi_id=?';$params=array($id,$period?$period['ky_thi_id']:0);
    $q=pr_get('q');if($q!==''){$q=preg_replace('/^HS0*/i','',$q);$where.=' AND (CAST(hs.id AS CHAR) LIKE ? OR ts.ho_ten LIKE ? OR ts.so_dinh_danh LIKE ? OR hs.so_bao_danh LIKE ?)';for($i=0;$i<4;$i++)$params[]='%'.$q.'%';}
    if(pr_get('profile_tab')==='middle_schools'&&pr_get('school')!==''&&!in_array('school',$omit)){need(ctype_digit(pr_get('school')),'Invalid school.');$where.=' AND ts.truong_thcs_id=?';$params[]=pr_get('school');$omit[]='school';}
    if(pr_get('profile_tab')==='schools'&&pr_get('school')!==''&&!in_array('school',$omit)){need(ctype_digit(pr_get('school')),'Invalid school.');$where.=' AND EXISTS (SELECT 1 FROM nguyen_vong sn WHERE sn.ho_so_id=hs.id AND sn.dot_id=? AND sn.truong_id=?)';$params[]=$id;$params[]=pr_get('school');$omit[]='school';}
    foreach(array('school'=>'nv.truong_id','area'=>'hs.khu_vuc_id') as $key=>$column)if(!in_array($key,$omit)&&pr_get($key)!==''&& !($key==='area'&&pr_get($key)==='all')){if(pr_get($key)==='unknown')$where.=' AND '.$column.' IS NULL';else{$where.=' AND '.$column.'=?';$params[]=pr_get($key);}}
    if(pr_get('registration')!==''){need(in_array(pr_get('registration'),array('registered','pending')),'Trạng thái đăng ký không hợp lệ.');$where.=pr_get('registration')==='registered'?' AND EXISTS (SELECT 1 FROM nguyen_vong rn WHERE rn.ho_so_id=hs.id AND rn.dot_id=?)':' AND NOT EXISTS (SELECT 1 FROM nguyen_vong rn WHERE rn.ho_so_id=hs.id AND rn.dot_id=?)';$params[]=$id;}
    if(!in_array('review_filter',$omit)){
        $filter=pr_get('review_filter','all');if($filter==='approved')$where.=" AND hs.trang_thai IN ('da_duyet','da_khoa')";elseif($filter==='pending')$where.=" AND hs.trang_thai IN ('nhap','da_nop')";elseif($filter==='submitted')$where.=" AND hs.trang_thai='da_nop'";elseif($filter==='rejected')$where.=" AND hs.trang_thai='tu_choi'";
    }
    if(pr_get('wish_type')!==''){
        if(pr_get('wish_type')==='unknown'){$where.=' AND NOT EXISTS (SELECT 1 FROM nguyen_vong wn WHERE wn.ho_so_id=hs.id AND wn.dot_id=?)';$params[]=$id;}
        else{$types=pr_types();need(isset($types[pr_get('wish_type')]),'Loại nguyện vọng không hợp lệ.');$where.=' AND EXISTS (SELECT 1 FROM nguyen_vong wn WHERE wn.ho_so_id=hs.id AND wn.dot_id=? AND wn.thu_tu=?)';$params[]=$id;$params[]=(int)substr(pr_get('wish_type'),2);}
    }
    foreach(array('date_from'=>'>=','date_to'=>'<=') as $key=>$op)if(pr_get($key)!==''){
        period_valid_date(pr_get($key),'Ngày lọc hồ sơ');if($meta){$where.=' AND meta.ngay_nop '.$op.' ?';$params[]=pr_get($key).($key==='date_from'?' 00:00:00':' 23:59:59');}else $where.=' AND 1=0';
    }
    if(pr_get('date_from')!==''&&pr_get('date_to')!=='')need(pr_get('date_from')<=pr_get('date_to'),'Ngày bắt đầu phải trước ngày kết thúc.');
    return array('from'=>$from,'where'=>$where,'params'=>$params,'meta'=>$meta);
}
function pr_data($context,$all=false){
    $query=pr_query($context);$columns='hs.id,hs.so_bao_danh,hs.trang_thai,hs.ky_thi_id,ts.ho_ten,ts.so_dinh_danh,ts.ngay_sinh,ts.dien_thoai_1,ts.email,ts.dia_chi,ts.phuong_xa,ts.tinh_thanh,thcs.ten_truong AS truong_thcs,nv.truong_id,t.ten_truong,kv.ten_khu_vuc';
    $columns.=",(SELECT GROUP_CONCAT(CONCAT('NV',wn.thu_tu) ORDER BY wn.thu_tu SEPARATOR ', ') FROM nguyen_vong wn WHERE wn.ho_so_id=hs.id AND wn.dot_id=".(int)$context['id'].") AS loai_nguyen_vong";
    $columns.=pr_get('profile_tab')==='schools'&&ctype_digit(pr_get('school'))?',(SELECT sn.thu_tu FROM nguyen_vong sn WHERE sn.ho_so_id=hs.id AND sn.dot_id='.(int)$context['id'].' AND sn.truong_id='.(int)pr_get('school').' LIMIT 1) AS registered_priority':',NULL AS registered_priority';
    $columns.=$query['meta']?',meta.ngay_nop':',NULL AS ngay_nop';
    $total=one('SELECT COUNT(*) AS n'.$query['from'].$query['where'],$query['params']);$total=(int)$total['n'];
    $per=(int)pr_get('per_page','10');if(!in_array($per,array(10,20,50,100)))$per=10;$pages=max(1,(int)ceil($total/$per));$page=max(1,min($pages,(int)pr_get('p','1')));
    $sorts=array('id'=>'hs.id','name'=>'ts.ho_ten','school'=>'t.ten_truong','area'=>'kv.ten_khu_vuc','status'=>'hs.trang_thai','type'=>'loai_nguyen_vong');if($query['meta'])$sorts['date']='meta.ngay_nop';
    $sort=pr_get('sort','id');$sort=isset($sorts[$sort])?$sorts[$sort]:'hs.id';$direction=pr_get('direction','desc')==='asc'?'ASC':'DESC';
    $sql='SELECT '.$columns.$query['from'].$query['where'].' ORDER BY '.$sort.' '.$direction.',hs.id DESC';if(!$all)$sql.=' LIMIT '.$per.' OFFSET '.(($page-1)*$per);
    return array('rows'=>rows($sql,$query['params']),'total'=>$total,'per_page'=>$per,'page'=>$page,'pages'=>$pages);
}
function pr_can_review($period){
    if(!$period||!in_array($period['trang_thai'],array('mo','khoa')))return false;
    return !one('SELECT k.ho_so_id FROM ket_qua_xet_tuyen k JOIN dot_tuyen_sinh dt ON dt.id=k.dot_id WHERE dt.ky_thi_id=? AND k.da_cong_bo=1 LIMIT 1',array($period['ky_thi_id']));
}
function pr_auto_reason($profile,$period){
    if($profile['trang_thai']!=='da_nop')return 'Chỉ duyệt tự động hồ sơ đã nộp.';
    if(!$profile['ho_ten']||!$profile['so_dinh_danh']||!$profile['ngay_sinh'])return 'Thiếu thông tin định danh.';
    if(!preg_match('/^0[0-9]{9}$/',$profile['dien_thoai_1'])||!filter_var($profile['email'],FILTER_VALIDATE_EMAIL)||!$profile['tinh_thanh']||!$profile['phuong_xa'])return 'Thông tin liên hệ chưa đầy đủ hoặc không hợp lệ.';
    $settings=period_configuration($period['id']);if(!empty($settings['schools'])&&!in_array($profile['truong_thcs_id'],$settings['schools']))return 'Trường THCS chưa được phép tham gia đợt.';
    $wishes=rows('SELECT nv.thu_tu,nv.truong_id,t.cap_hoc,ct.so_luong FROM nguyen_vong nv JOIN truong t ON t.id=nv.truong_id LEFT JOIN chi_tieu ct ON ct.dot_id=nv.dot_id AND ct.truong_id=nv.truong_id WHERE nv.ho_so_id=? AND nv.dot_id=? ORDER BY nv.thu_tu',array($profile['id'],$period['id']));
    $limit=isset($settings['max_wishes'])?(int)$settings['max_wishes']:3;if(!$wishes||count($wishes)>$limit)return 'Số nguyện vọng không hợp lệ.';$seen=array();foreach($wishes as $i=>$w){if((int)$w['thu_tu']!==$i+1||in_array($w['truong_id'],$seen)||$w['cap_hoc']!=='THPT')return 'Nguyện vọng không hợp lệ.';$seen[]=$w['truong_id'];}return '';
}
function pr_action($action){
    global $staff;need(allowed($staff),'Chỉ cán bộ/admin được duyệt hồ sơ.');
    $period=one('SELECT * FROM dot_tuyen_sinh WHERE id=?',array(value('dot_id')));need($period,'Không tìm thấy đợt tuyển sinh.');one('SELECT id FROM ky_thi WHERE id=? FOR UPDATE',array($period['ky_thi_id']));$period=one('SELECT * FROM dot_tuyen_sinh WHERE id=? FOR UPDATE',array($period['id']));need(pr_can_review($period),'Kỳ thi đã xét hoặc có kết quả công bố. Mở lại đợt trước khi duyệt hồ sơ.');
    if($action==='profile_metadata'){
        need(pr_metadata_ready(),'Chưa cài đặt dữ liệu tiếp nhận hồ sơ.');need(one('SELECT id FROM ho_so WHERE id=? AND ky_thi_id=? FOR UPDATE',array(value('ho_so_id'),$period['ky_thi_id'])),'Hồ sơ không thuộc kỳ thi của đợt.');if(value('submitted_date')!=='')period_valid_date(value('submitted_date'),'Ngày nộp hồ sơ');
        run_sql('INSERT INTO ho_so_tiep_nhan (ho_so_id,dot_id,ngay_nop) VALUES (?,?,?) ON DUPLICATE KEY UPDATE ngay_nop=VALUES(ngay_nop)',array(value('ho_so_id'),$period['id'],value('submitted_date')===''?null:value('submitted_date').' 00:00:00'));$_SESSION['notice']='Đã lưu thông tin tiếp nhận hồ sơ.';return;
    }
    need(value('review_confirmed')==='1','Vui lòng xác nhận trước khi duyệt hồ sơ.');
    $ids=isset($_POST['profile_ids'])&&is_array($_POST['profile_ids'])?$_POST['profile_ids']:array();need($ids&&count($ids)<=100,'Chọn từ 1 đến 100 hồ sơ.');foreach($ids as $id)need(is_scalar($id)&&ctype_digit((string)$id),'Mã hồ sơ không hợp lệ.');$ids=array_values(array_unique($ids));
    $profiles=rows('SELECT hs.*,ts.ho_ten,ts.so_dinh_danh,ts.ngay_sinh,ts.dien_thoai_1,ts.email,ts.tinh_thanh,ts.phuong_xa,ts.truong_thcs_id FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE hs.ky_thi_id=? AND hs.id IN ('.implode(',',array_fill(0,count($ids),'?')).') FOR UPDATE',array_merge(array($period['ky_thi_id']),$ids));need(count($profiles)===count($ids),'Có hồ sơ không thuộc kỳ thi của đợt đang chọn.');
    $status=value('review_status');need($action==='profile_auto'||in_array($status,array('da_duyet','tu_choi')),'Trạng thái duyệt không hợp lệ.');$changed=0;$skipped=0;
    foreach($profiles as $p){if($action==='profile_auto'){if(pr_auto_reason($p,$period)!==''){$skipped++;continue;}$status='da_duyet';}if($p['trang_thai']==='da_khoa'){$skipped++;continue;}if($p['trang_thai']===$status)continue;run_sql('UPDATE ho_so SET trang_thai=? WHERE id=?',array($status,$p['id']));$changed++;}
    if($changed)invalidate_admission($period['ky_thi_id']);$_SESSION['notice']='Đã '.(($action==='profile_auto'||$status==='da_duyet')?'duyệt':'từ chối').' '.$changed.' hồ sơ.'.($skipped?' Bỏ qua '.$skipped.' hồ sơ không đủ điều kiện hoặc đã khóa.':'');
}
function pr_export($context){
    $data=pr_data($context,true);$types=pr_types();header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="ho-so-thi-sinh.csv"');echo "\xEF\xBB\xBF";$out=fopen('php://output','w');fputcsv($out,array('Mã hồ sơ','Họ và tên','SBD','Trường NV1','Khu vực','Loại NV','Ngày nộp','Trạng thái','SĐT','Email'));
    foreach($data['rows'] as $p){$row=array('HS'.str_pad($p['id'],6,'0',STR_PAD_LEFT),$p['ho_ten'],$p['so_bao_danh'],$p['ten_truong'],$p['ten_khu_vuc'],$p['loai_nguyen_vong']?$p['loai_nguyen_vong']:'Chưa đăng ký',$p['ngay_nop']?date('d/m/Y',strtotime($p['ngay_nop'])):'',pr_status($p['trang_thai']),$p['dien_thoai_1'],$p['email']);foreach($row as $i=>$v)if(preg_match('/^[=+@\-\t\r]/',(string)$v))$row[$i]="'".$v;fputcsv($out,$row);}fclose($out);exit;
}
