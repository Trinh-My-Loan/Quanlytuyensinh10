<?php
function wt_stages(){return array('profile'=>'Cập nhật hồ sơ thí sinh','wishes'=>'Đăng ký nguyện vọng','scores'=>'Nhập điểm','results'=>'Thống kê kết quả chấm thi','admission'=>'Xét tuyển','publication'=>'Công bố kết quả','appeals'=>'Đăng ký phúc khảo');}
function wt_schema(){
    run_sql('CREATE TABLE IF NOT EXISTS workflow_time_config (dot_id INT NOT NULL PRIMARY KEY,config TEXT NOT NULL,revision INT NOT NULL DEFAULT 1,updated_by INT NOT NULL,updated_at DATETIME NOT NULL) ENGINE=InnoDB DEFAULT CHARSET=utf8');
    run_sql('CREATE TABLE IF NOT EXISTS workflow_time_log (id INT NOT NULL AUTO_INCREMENT PRIMARY KEY,dot_id INT NOT NULL,stage_key VARCHAR(30) NOT NULL,user_id INT NOT NULL,change_text TEXT NOT NULL,created_at DATETIME NOT NULL,INDEX idx_wt_dot (dot_id)) ENGINE=InnoDB DEFAULT CHARSET=utf8');
}
function wt_read($dot){$r=one('SELECT * FROM workflow_time_config WHERE dot_id=?',array($dot));return $r?json_decode($r['config'],true):array();}
function wt_date($date){
    need(preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/',$date),'Ngày giờ không hợp lệ.');
    $stamp=strtotime($date);need($stamp!==false&&date('Y-m-d\TH:i',$stamp)===$date,'Ngày giờ không tồn tại.');return $stamp;
}
function wt_status($r){if(!$r||empty($r['start'])||empty($r['end']))return 'Chưa cấu hình';if(!empty($r['locked']))return 'Đã khóa lịch';$now=time();if($now<strtotime($r['start']))return 'Sắp mở';if($now>strtotime($r['end']))return 'Đã hết hạn';return strtotime($r['end'])-$now<=86400?'Sắp hết hạn':'Đang mở';}
function wt_save(){
    global $staff,$account;
    need(allowed($staff),'Chỉ cán bộ hoặc quản trị viên được cấu hình thời gian.');
    $dot=one('SELECT * FROM dot_tuyen_sinh WHERE id=? FOR UPDATE',array(value('time_dot')));need($dot,'Đợt tuyển sinh không tồn tại.');
    $existing=one('SELECT * FROM workflow_time_config WHERE dot_id=? FOR UPDATE',array($dot['id']));$revision=$existing?(int)$existing['revision']:0;
    need((string)$revision===value('time_revision'),'Cấu hình đã được người khác cập nhật. Tải lại trang trước khi lưu.');
    $old=$existing?json_decode($existing['config'],true):array();
    $input=isset($_POST['windows'])&&is_array($_POST['windows'])?$_POST['windows']:array();$config=array();$previous=null;$stage=value('time_stage');$stages=wt_stages();
    need($stage===''||isset($stages[$stage]),'Khâu cấu hình không hợp lệ.');
    if($stage!==''){need(isset($input[$stage])&&is_array($input[$stage]),'Thiếu cấu hình khâu đang chọn.');$selected=$input[$stage];$input=is_array($old)?$old:array();$input[$stage]=$selected;}
    foreach($stages as $key=>$label){if(!isset($input[$key]))continue;need(is_array($input[$key]),'Cấu hình khâu không hợp lệ.');$r=$input[$key];$start=isset($r['start'])?trim($r['start']):'';$end=isset($r['end'])?trim($r['end']):'';$note=isset($r['note'])?trim($r['note']):'';
        if($stage!==$key&&$start===''&&$end==='')continue;
        $a=wt_date($start);$b=wt_date($end);need($a<$b,'Khâu '.$label.': hạn xử lý phải sau thời gian bắt đầu.');need($previous===null||$a>=$previous,'Khâu '.$label.' phải bắt đầu sau khi khâu trước kết thúc.');need(strlen($note)<=1500,'Ghi chú không được quá 500 ký tự.');$previous=$b;
        $config[$key]=array('start'=>$start,'end'=>$end,'note'=>$note,'locked'=>isset($r['locked'])&&(string)$r['locked']==='1');
    }
    need(count($config)>0,'Nhập thời gian cho ít nhất một khâu.');
    foreach($config as $key=>$r){if(isset($old[$key])&&$old[$key]==$r)continue;$change=json_encode(array('before'=>isset($old[$key])?$old[$key]:null,'after'=>$r));run_sql('INSERT INTO workflow_time_log (dot_id,stage_key,user_id,change_text,created_at) VALUES (?,?,?,?,NOW())',array($dot['id'],$key,$account['id'],$change));}
    run_sql('INSERT INTO workflow_time_config (dot_id,config,revision,updated_by,updated_at) VALUES (?,?,1,?,NOW()) ON DUPLICATE KEY UPDATE config=VALUES(config),revision=revision+1,updated_by=VALUES(updated_by),updated_at=NOW()',array($dot['id'],json_encode($config),$account['id']));
    $_SESSION['notice']='Đã lưu '.($stage!==''?'khung giờ '.$stages[$stage]:'các khung giờ').' cho đợt '.$dot['ten_dot'].'.';
}
function wt_export(){
    $dot=isset($_GET['dot_id'])?$_GET['dot_id']:0;$config=wt_read($dot);
    header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="khung-gio-tuyen-sinh.csv"');echo "\xEF\xBB\xBF";$out=fopen('php://output','w');fputcsv($out,array('DotID','Khau','BatDau','KetThuc','TrangThai','GhiChu'));
    foreach(wt_stages() as $key=>$label){$r=isset($config[$key])?$config[$key]:array();$line=array($dot,$label,isset($r['start'])?$r['start']:'',isset($r['end'])?$r['end']:'',wt_status($r),isset($r['note'])?$r['note']:'');foreach($line as $i=>$v)if(preg_match('/^[=+@\-\t\r]/',(string)$v))$line[$i]="'".$v;fputcsv($out,$line);}fclose($out);exit;
}
