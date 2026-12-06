<?php
function staff_csv_parse($path){
    $input=fopen($path,'r');need($input!==false,'Không đọc được file CSV.');$first=fgets($input);need($first!==false,'File CSV rỗng.');$delimiter=strpos($first,';')!==false&&strpos($first,',')===false?';':',';rewind($input);
    $header=fgetcsv($input,8192,$delimiter);$header[0]=str_replace("\xEF\xBB\xBF",'',$header[0]);need($header===staff_excel_headers(),'Tiêu đề không khớp. Hãy tải mẫu CSV mới.');$result=array();$line=1;
    while(($row=fgetcsv($input,8192,$delimiter))!==false){$line++;if(count($row)===1&&trim($row[0])==='')continue;need(count($row)===count($header),'Sai số cột tại dòng '.$line.'.');$result[]=$row;need(count($result)<=1000,'Tối đa 1000 cán bộ mỗi lần nhập.');}fclose($input);need($result,'File chưa có cán bộ.');return $result;
}
function staff_csv_people($role){
    need(in_array($role,array('all','coi_thi','cham_thi')),'Loại danh sách cán bộ không hợp lệ.');
    $result=array();
    foreach(staff_people() as $p){
        if($role!=='all'&&!in_array($role,explode(',',$p['vai_tro'])))continue;
        if(isset($_GET['staff_school'])&&$_GET['staff_school']!==''&&$p['truong_id']!=$_GET['staff_school'])continue;
        if(isset($_GET['staff_subject'])&&$_GET['staff_subject']!==''&&$p['mon_id']!=$_GET['staff_subject'])continue;
        if(isset($_GET['staff_q'])&&trim($_GET['staff_q'])!==''&&mb_stripos($p['hoten'].' '.$p['ma_can_bo'].' '.$p['dien_thoai'],trim($_GET['staff_q']),0,'UTF-8')===false)continue;
        $result[]=$p;
    }
    return $result;
}
function staff_csv_download($role){
    global $staff;need(allowed($staff)&&staff_schema_ready(),'Không có quyền hoặc chưa cài đặt dữ liệu cán bộ.');
    if(in_array($role,array('all','csv_template'))){
        require_once dirname(__FILE__).'/staff_excel.php';
        $people=$role==='csv_template'?array():staff_csv_people('all');
        header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="'.($role==='csv_template'?'mau-can-bo':'danh-sach-can-bo').'.csv"');echo "\xEF\xBB\xBF";
        $out=fopen('php://output','w');fputcsv($out,staff_excel_headers());
        if($role==='csv_template')foreach(rows("SELECT ma_truong,ten_truong FROM truong WHERE cap_hoc IN ('THCS','THPT') ORDER BY ma_truong") as $school){$line=array('','',$school['ma_truong'],$school['ten_truong'],'','','','','','');foreach($line as $i=>$v)if(preg_match('/^[=+@\-\t\r]/',(string)$v))$line[$i]="'".$v;fputcsv($out,$line);}
        foreach($people as $p){$line=array($p['ma_can_bo']?$p['ma_can_bo']:'CB-'.$p['id'],$p['hoten'],$p['ma_truong'],$p['ten_truong'],$p['mon_id'],$p['dia_chi'],$p['dien_thoai'],$p['vai_tro'],$p['trang_thai'],$p['gioi_han_ca']);foreach($line as $i=>$v)if(preg_match('/^[=+@\-\t\r]/',(string)$v))$line[$i]="'".$v;fputcsv($out,$line);}fclose($out);exit;
    }
    $people=staff_csv_people($role);
    header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="can-bo-'.($role==='coi_thi'?'coi-thi':'cham-thi').'.csv"');echo "\xEF\xBB\xBF";
    $out=fopen('php://output','w');fputcsv($out,array('MaCB','HoTen','TruongCongTac','MonGiangDay','DiaChi','DienThoai','VaiTro','TrangThai','GioiHanCa'));
    foreach($people as $p){$line=array($p['ma_can_bo']?$p['ma_can_bo']:'CB-'.$p['id'],$p['hoten'],$p['ten_truong'],$p['ten_mon'],$p['dia_chi'],$p['dien_thoai'],$role==='coi_thi'?'Coi thi':'Chấm thi',$p['trang_thai']==='hoat_dong'?'Hoạt động':'Tạm ngưng',$p['gioi_han_ca']);foreach($line as $i=>$v)if(preg_match('/^[=+@\-\t\r]/',(string)$v))$line[$i]="'".$v;fputcsv($out,$line);}
    fclose($out);exit;
}
