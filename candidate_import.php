<?php
require_once dirname(__FILE__).'/excel_exchange.php';
require_once dirname(__FILE__).'/candidate_photos.php';
function ci_headers(){return array('Họ và tên','Ngày sinh','Giới tính','Số CCCD','Số điện thoại','Email','Mã trường THCS','Khu vực');}
function ci_photo_headers(){return array_merge(ci_headers(),array('Ảnh thí sinh'));}
function ci_keys(){return array('ho_ten','ngay_sinh','gioi_tinh','so_dinh_danh','dien_thoai_1','email','ma_truong','khu_vuc_id');}
function ci_guide_rows(){return array(array('Họ và tên','Họ và tên thí sinh đầy đủ, có dấu.'),array('Ngày sinh','Ngày sinh theo định dạng DD/MM/YYYY (ví dụ: 05/11/2011).'),array('Giới tính','Nam hoặc Nữ.'),array('Số CCCD','Số căn cước công dân / số định danh cá nhân gồm đúng 12 chữ số.'),array('Số điện thoại','Số điện thoại liên hệ gồm 10 chữ số, bắt đầu bằng 0.'),array('Email','Địa chỉ email nếu có; có thể để trống.'),array('Mã trường THCS','Mã trường THCS theo danh mục của hệ thống; tải danh mục mã trường THCS.'),array('Khu vực','Nhập mã KV hoặc tên khu vực đúng danh mục; để trống để lấy khu vực của trường THCS.'),array('Ảnh thí sinh','Tên tệp JPG/PNG, ví dụ 099049103001.jpg. Có ảnh: nén danh sách CSV cùng ảnh vào ZIP. Không có ảnh: để trống.'));}
function ci_period($id){
    global $staff;need(allowed($staff),'Chỉ cán bộ/admin được nhập thí sinh.');$period=one('SELECT * FROM dot_tuyen_sinh WHERE id=?',array($id));need($period,'Chọn đợt tuyển sinh để nhập danh sách.');need(pr_can_review($period),'Không thể nhập thí sinh khi đợt đã xét hoặc kỳ thi có kết quả công bố.');return $period;
}
function ci_date($value){
    if(preg_match('/^([0-9]{1,2})\/([0-9]{1,2})\/([0-9]{4})$/',$value,$m))$value=$m[3].'-'.str_pad($m[2],2,'0',STR_PAD_LEFT).'-'.str_pad($m[1],2,'0',STR_PAD_LEFT);
    elseif(preg_match('/^[0-9]+(?:\.0+)?$/',$value)){need((float)$value>=61&&(float)$value<=80000,'Ngày sinh Excel không hợp lệ.');$value=gmdate('Y-m-d',gmmktime(0,0,0,12,30,1899)+(int)$value*86400);}
    period_valid_date($value,'Ngày sinh');need($value<=date('Y-m-d'),'Ngày sinh không được ở tương lai.');return $value;
}
function ci_normalize($raw){
    $result=array();$seen_codes=array();$seen_ids=array();$seen_sbd=array();
    foreach($raw['rows'] as $i=>$row){$line=$raw['numbers'][$i];try{
        need(in_array(count($row),array(8,9)),'File mẫu phải có 8 cột hoặc thêm cột thứ 9: Ảnh thí sinh.');$d=array_combine(ci_keys(),array_slice($row,0,8));$d['photo_filename']=count($row)===9?trim($row[8]):'';
        if($d['photo_filename']!=='')need(ci_photo_filename_valid($d['photo_filename']),'Tên ảnh phải là tên tệp JPG/PNG trong ZIP, không chứa đường dẫn.');
        need(strpos($d['ho_ten'],'?')===false,'Họ tên đã bị mất ký tự thành dấu ?. Vui lòng lấy lại tên có dấu từ danh sách gốc.');
        need(preg_match('/^[0-9]{12}$/',$d['so_dinh_danh']),'Số CCCD phải có đúng 12 chữ số; đặt cột ở dạng Text để giữ số 0 đầu.');
        $d['ma_hoc_sinh']='TS'.$d['so_dinh_danh'];$d['lop']='';$d['tinh_thanh']='';$d['phuong_xa']='';$d['dia_chi']='';$d['so_bao_danh']='';
        need(in_array(mb_strtolower($d['gioi_tinh'],'UTF-8'),array('nam','nữ')),'Giới tính phải là Nam hoặc Nữ.');$d['gioi_tinh']=mb_strtolower($d['gioi_tinh'],'UTF-8')==='nam'?'Nam':'Nữ';
        foreach(array('ho_ten'=>100,'ma_truong'=>20) as $k=>$max)need(preg_match('/^.{1,'.$max.'}$/us',$d[$k]),'Thiếu hoặc sai độ dài thông tin '.$k.'.');$d['ngay_sinh']=ci_date($d['ngay_sinh']);
        foreach(array('email'=>150,'tinh_thanh'=>100,'phuong_xa'=>100,'dia_chi'=>200,'so_bao_danh'=>100) as $k=>$max)need(preg_match('/^.{0,'.$max.'}$/us',$d[$k]),'Thông tin '.$k.' quá dài hoặc không hợp lệ.');
        need(preg_match('/^0[0-9]{9}$/',$d['dien_thoai_1']),'Số điện thoại phải có 10 chữ số, bắt đầu bằng 0.');need($d['email']===''||filter_var($d['email'],FILTER_VALIDATE_EMAIL),'Email không hợp lệ.');$d['khu_vuc_id']=trim($d['khu_vuc_id']);if($d['khu_vuc_id']!==''){if(preg_match('/^KV([1-9][0-9]*)$/i',$d['khu_vuc_id'],$region))$d['khu_vuc_id']=$region[1];else{$areas=rows('SELECT id FROM khu_vuc WHERE ten_khu_vuc=?',array($d['khu_vuc_id']));need(count($areas)===1,'Khu vực phải là mã KV hoặc tên khu vực đúng danh mục.');$d['khu_vuc_id']=(string)$areas[0]['id'];}}
        $key=strtolower($d['ma_hoc_sinh']);need(!isset($seen_ids[$d['so_dinh_danh']]),'Số CCCD bị trùng trong file.');$seen_codes[$key]=true;$seen_ids[$d['so_dinh_danh']]=true;$d['line']=$line;$result[]=$d;
    }catch(Exception $e){throw new Exception('Dòng '.$line.': '.$e->getMessage());}}
    return $result;
}
function ci_plan($data,$period){
    $plan=array();$settings=period_configuration($period['id']);
    foreach($data as $d){try{
        $school=one("SELECT id,ten_truong,khu_vuc_id FROM truong WHERE ma_truong=? AND cap_hoc='THCS'",array($d['ma_truong']));need($school,'Mã trường THCS không tồn tại. Tra mã trong danh mục trường THCS.');if(!empty($settings['schools']))need(in_array($school['id'],$settings['schools']),'Trường THCS chưa được phép tham gia đợt này.');
        $d['truong_thcs_id']=$school['id'];$d['ten_truong']=$school['ten_truong'];if($d['khu_vuc_id']==='')$d['khu_vuc_id']=$school['khu_vuc_id'];if($d['khu_vuc_id']!==null&&$d['khu_vuc_id']!=='')need(one('SELECT id FROM khu_vuc WHERE id=?',array($d['khu_vuc_id'])),'Khu vực không tồn tại.');else $d['khu_vuc_id']=null;
        $matches=rows('SELECT * FROM thi_sinh WHERE ma_hoc_sinh=? OR so_dinh_danh=?',array($d['ma_hoc_sinh'],$d['so_dinh_danh']));need(count($matches)<=1,'Mã học sinh và số định danh đang thuộc hai thí sinh khác nhau.');$old=$matches?$matches[0]:false;
        if($old){need($old['so_dinh_danh']===$d['so_dinh_danh'],'Mã học sinh hoặc số định danh đã được sử dụng bởi hồ sơ khác.');$d['ma_hoc_sinh']=$old['ma_hoc_sinh'];need($old['ngay_sinh']===$d['ngay_sinh']&&$old['ho_ten']===$d['ho_ten'],'Họ tên/ngày sinh khác với thí sinh đã có. Kiểm tra danh sách gốc.');need((int)$old['truong_thcs_id']===(int)$school['id'],'Trường THCS khác với hồ sơ đã có.');}
        $d['candidate_id']=$old?$old['id']:0;$user=$old&&$old['user_id']?one('SELECT id,username,role FROM users WHERE id=?',array($old['user_id'])):false;
        if($user)need($user['role']==='thisinh','Tài khoản liên kết không có vai trò thí sinh.');else need(!one('SELECT id FROM users WHERE username=?',array($d['so_dinh_danh'])),'Tên đăng nhập theo số định danh đã tồn tại ở tài khoản khác.');
        $d['user_id']=$user?$user['id']:0;$d['username']=$user?$user['username']:$d['so_dinh_danh'];
        $profile=$old?one('SELECT * FROM ho_so WHERE thi_sinh_id=? AND ky_thi_id=?',array($old['id'],$period['ky_thi_id'])):false;$d['profile_id']=$profile?$profile['id']:0;
        $d['area_update']=false;
        if($profile&&$profile['khu_vuc_id']!==null&&$profile['khu_vuc_id']!=='')$d['khu_vuc_id']=$profile['khu_vuc_id'];
        need($d['khu_vuc_id']!==null&&$d['khu_vuc_id']!=='','Chưa xác định được khu vực. Nhập mã KV trong file hoặc cập nhật khu vực cho trường THCS trước khi nhập.');
        $area=one('SELECT id,ten_khu_vuc FROM khu_vuc WHERE id=?',array($d['khu_vuc_id']));need($area,'Khu vực không tồn tại.');$d['ten_khu_vuc']=$area['ten_khu_vuc'];
        if($profile&&($profile['khu_vuc_id']===null||$profile['khu_vuc_id']==='')){
            need(!one('SELECT ho_so_id FROM ket_qua_xet_tuyen WHERE ho_so_id=? LIMIT 1',array($profile['id'])),'Hồ sơ đã có kết quả xét tuyển. Mở lại xét tuyển trước khi bổ sung khu vực.');
            $d['area_update']=true;
        }
        if($profile&&$d['so_bao_danh']!==''&&$profile['so_bao_danh'])need($profile['so_bao_danh']===$d['so_bao_danh'],'Số báo danh khác với hồ sơ đã có.');
        if(!$profile&&$d['so_bao_danh']!=='')need(!one('SELECT id FROM ho_so WHERE ky_thi_id=? AND so_bao_danh=?',array($period['ky_thi_id'],$d['so_bao_danh'])),'Số báo danh đã có trong kỳ thi.');
        $d['operation']=$profile?($d['area_update']?'Bổ sung khu vực hồ sơ đã có':'Giữ hồ sơ đã có'):'Tạo hồ sơ nháp';$plan[]=$d;
    }catch(Exception $e){throw new Exception('Dòng '.$d['line'].': '.$e->getMessage());}}
    return $plan;
}
function ci_prepare($data,$period,$password,$photos=array()){
    need(one("SHOW COLUMNS FROM thi_sinh LIKE 'gioi_tinh'"),'Cần chạy database/gioitinh_thisinh.sql trước khi nhập danh sách mới.');
    global $account;need(strlen($password)>=6&&strlen($password)<=100,'Mật khẩu khởi tạo phải từ 6 đến 100 ký tự.');$plan=ci_plan($data,$period);$schema=one("SHOW COLUMNS FROM ho_so LIKE 'so_bao_danh'");foreach($plan as $row)if(!$row['profile_id']&&$row['so_bao_danh']==='')need($schema['Null']==='YES','Cần chạy database/hoso_chua_cap_sbd.sql để tạo hồ sơ chưa cấp số báo danh.');
    return array('format'=>2,'token'=>sha1(uniqid(mt_rand(),true)),'user_id'=>$account['id'],'dot_id'=>$period['id'],'time'=>time(),'password'=>$password,'data'=>$data,'plan'=>$plan,'photos'=>$photos);
}
function ci_upload(){
    $period=ci_period(value('dot_id'));
    need(isset($_FILES['candidate_excel'])&&$_FILES['candidate_excel']['error']===UPLOAD_ERR_OK,'Chọn một tệp CSV, Excel hoặc ZIP trong giới hạn tải của máy chủ.');
    $f=$_FILES['candidate_excel'];$ext=strtolower(pathinfo($f['name'],PATHINFO_EXTENSION));
    need(is_uploaded_file($f['tmp_name'])&&$f['size']>0,'File tải lên không hợp lệ.');
    need(in_array($ext,array('csv','xlsx','zip')),'Chỉ nhận .csv, .xlsx hoặc ZIP chứa CSV và ảnh.');
    need($f['size']<=($ext==='zip'?20*1024*1024:2000000),'CSV/Excel tối đa 2 MB; gói ZIP tối đa 20 MB trong giới hạn tải của máy chủ.');
    if($ext==='zip'){$bundle=ci_read_candidate_bundle($f['tmp_name']);$data=$bundle['data'];$photos=$bundle['photos'];}
    else{
        $data=ci_normalize($ext==='csv'?ci_read_csv($f['tmp_name']):ci_read_xlsx($f['tmp_name']));$photos=array();
        foreach($data as $row)need($row['photo_filename']==='','Danh sách có ảnh: nén CSV và các ảnh vào cùng một ZIP, rồi chọn tệp ZIP đó.');
    }
    return ci_prepare($data,$period,value('initial_password','123456'),$photos);
}
function ci_read_candidate_bundle($path){
    need(allowed(array('canbo','admin')),'Chỉ cán bộ tuyển sinh được nhập gói danh sách.');
    need(class_exists('ZipArchive'),'Máy chủ cần bật ZipArchive để đọc ZIP.');
    $zip=new ZipArchive();need($zip->open($path)===true,'Gói ZIP không hợp lệ.');
    try{
        need($zip->numFiles<=2000,'Gói ZIP có quá nhiều tệp.');$csv_indexes=array();$total=0;
        for($i=0;$i<$zip->numFiles;$i++){
            $stat=$zip->statIndex($i);$total+=$stat['size'];need($total<=20*1024*1024,'Tổng dung lượng sau giải nén tối đa 20 MB.');
            if(strtolower(pathinfo($stat['name'],PATHINFO_EXTENSION))==='csv'&&substr($stat['name'],-1)!=='/'){
                need($stat['size']>0&&$stat['size']<=2000000,'CSV trong ZIP phải có dung lượng tối đa 2 MB.');$csv_indexes[]=$i;
            }
        }
        need(count($csv_indexes)===1,'ZIP phải chứa đúng một file CSV danh sách thí sinh.');
        $csv=$zip->getFromIndex($csv_indexes[0]);need($csv!==false,'Không đọc được CSV trong ZIP.');
    }catch(Exception $error){$zip->close();throw $error;}
    $zip->close();$tmp=tempnam(sys_get_temp_dir(),'candidate-list');need($tmp!==false,'Không tạo được tệp tạm.');
    try{need(file_put_contents($tmp,$csv)!==false,'Không đọc được danh sách.');$data=ci_normalize(ci_read_csv($tmp));}catch(Exception $error){unlink($tmp);throw $error;}
    unlink($tmp);$required=array();foreach($data as $row)if($row['photo_filename']!=='')$required[$row['photo_filename']]=true;
    if($required)need(candidate_photos_ready(),'Cần cài đặt bảng ảnh thí sinh trước khi nhập ảnh.');
    return array('data'=>$data,'photos'=>$required?ci_read_photos_zip($path,array_keys($required)):array());
}
function ci_photo_filename_valid($name){return strlen($name)<=160&&preg_match('//u',$name)&&!preg_match('/[\\\\\/\x00-\x1f\x7f:]/',$name)&&preg_match('/\.(jpe?g|png)$/i',$name);}
function ci_read_photos_zip($path,$required){
    need(allowed(array('canbo','admin')),'Chỉ cán bộ tuyển sinh được nhập ZIP ảnh.');
    need(class_exists('ZipArchive'),'Máy chủ cần bật ZipArchive để nhập ảnh.');
    $zip=new ZipArchive();need($zip->open($path)===true,'Gói ZIP ảnh không hợp lệ.');
    try{
        need($zip->numFiles<=2000,'Gói ZIP có quá nhiều tệp.');$entries=array();$total=0;
        for($i=0;$i<$zip->numFiles;$i++){$stat=$zip->statIndex($i);$total+=$stat['size'];need($total<=20*1024*1024,'Tổng dung lượng ZIP sau giải nén tối đa 20 MB.');if(substr($stat['name'],-1)==='/')continue;$name=basename(str_replace('\\','/',$stat['name']));if(in_array($name,$required,true)){need(!isset($entries[$name]),'Tên ảnh bị trùng trong ZIP: '.$name);need($stat['size']>0&&$stat['size']<=500*1024,'Ảnh '.$name.' vượt quá 500 KB.');$entries[$name]=$i;}}
        $photos=array();foreach($required as $name){need(isset($entries[$name]),'Không tìm thấy ảnh trong ZIP: '.$name);$content=$zip->getFromIndex($entries[$name]);need($content!==false,'Không đọc được ảnh: '.$name);candidate_photo_validate_import($content);$photos[$name]=base64_encode($content);}
    }catch(Exception $error){$zip->close();throw $error;}
    $zip->close();return $photos;
}
function ci_read_xlsx($path){
    try{return ex_read($path,ci_photo_headers());}catch(Exception $e){
        if(strpos($e->getMessage(),'Tiêu đề cột không khớp')===false)throw $e;
        return ex_read($path,ci_headers());
    }
}
function ci_csv_row($stream,$delimiter){
    if(version_compare(PHP_VERSION,'5.3.0','>='))return fgetcsv($stream,0,$delimiter,'"','\\');
    return fgetcsv($stream,0,$delimiter,'"');
}
function ci_csv_write($stream,$row){
    if(version_compare(PHP_VERSION,'5.5.4','>='))return fputcsv($stream,$row,',','"','\\');
    return fputcsv($stream,$row,',','"');
}
function ci_match_csv_header($header){
    if(!is_array($header))return false;
    foreach($header as $i=>$cell)$header[$i]=trim(str_replace(array("\xEF\xBB\xBF","\xC2\xA0"),array('',' '),(string)$cell));
    while(count($header)>8&&end($header)==='')array_pop($header);
    foreach(array(ci_headers(),ci_photo_headers()) as $expected){
        if(count($header)!==count($expected))continue;$matched=true;
        foreach($expected as $i=>$label){
            if($header[$i]===$label)continue;
            // Excel ANSI may replace a Vietnamese header character with '?'.
            // Restore only a known label at its exact column position.
            if(strpos($header[$i],'?')===false||!preg_match('/^'.str_replace('\\?','.',preg_quote($header[$i],'/')).'$/uD',$label)){$matched=false;break;}
        }
        if($matched)return $expected;
    }
    return false;
}
function ci_csv_utf8($bytes){
    if(preg_match('//u',$bytes)&&strpos($bytes,"\x00")===false)return $bytes;
    need(function_exists('iconv'),'File CSV cần chuyển sang UTF-8. Máy chủ chưa có iconv để chuyển mã Excel.');
    $encodings=array('Windows-1258','Windows-1252');
    if(substr($bytes,0,2)==="\xFF\xFE"){$encodings=array('UTF-16LE');$bytes=substr($bytes,2);}
    elseif(substr($bytes,0,2)==="\xFE\xFF"){$encodings=array('UTF-16BE');$bytes=substr($bytes,2);}
    foreach($encodings as $encoding){
        $converted=@iconv($encoding,'UTF-8',$bytes);if($converted===false||!preg_match('//u',$converted))continue;
        $stream=fopen('php://temp','w+b');fwrite($stream,$converted);
        $matched=false;foreach(array(',', ';',"\t") as $separator){rewind($stream);if(ci_match_csv_header(ci_csv_row($stream,$separator))!==false){$matched=true;break;}}
        fclose($stream);if($matched)return $converted;
    }
    need(false,'Không nhận diện được mã hóa CSV. Hãy dùng file mẫu và lưu CSV UTF-8 hoặc chọn file Excel .xlsx.');
}
function ci_read_csv($path){
    $csv_bytes=file_get_contents($path);need($csv_bytes!==false,'Không đọc được file CSV.');
    $csv_bytes=ci_csv_utf8($csv_bytes);$f=fopen('php://temp','w+b');need($f!==false,'Không đọc được file CSV.');fwrite($f,$csv_bytes);rewind($f);
    $prefix=fread($f,3);$start=$prefix==="\xEF\xBB\xBF"?3:0;$delimiter=false;
    foreach(array(',', ';',"\t") as $sep){
        fseek($f,$start);$header=ci_match_csv_header(ci_csv_row($f,$sep));
        if($header!==false){$delimiter=$sep;break;}
    }
    if($delimiter===false){fclose($f);need(false,'Tiêu đề CSV không khớp mẫu. Tải mẫu 9 cột có “Ảnh thí sinh” và lưu bằng CSV UTF-8.');}
    $column_count=count($header);$rows=array();$numbers=array();$line=1;
    while(($row=ci_csv_row($f,$delimiter))!==false){
        $line++;if(count($row)===1&&trim((string)$row[0])==='')continue;
        foreach($row as $i=>$cell){need(preg_match('//u',(string)$cell),'Dòng '.$line.': lưu file bằng CSV UTF-8 để giữ tiếng Việt.');$row[$i]=trim((string)$cell);}
        while(count($row)>$column_count&&end($row)==='')array_pop($row);
        if($column_count===9&&count($row)===8)$row[]='';
        need(count($row)===$column_count,'Dòng '.$line.': CSV phải có đúng '.$column_count.' cột theo tiêu đề; không đổi tên các cột.');
        $rows[]=$row;$numbers[]=$line;need(count($rows)<=1000,'Mỗi lần nhập tối đa 1000 thí sinh.');
    }
    fclose($f);need($rows,'File chưa có danh sách thí sinh.');return array('rows'=>$rows,'numbers'=>$numbers);
}
function ci_confirm($pending){
    need(is_array($pending)&&isset($pending['format'])&&$pending['format']===2,'Mẫu Excel đã được cập nhật. Vui lòng tải lại file và kiểm tra danh sách.');
    global $account,$conn;need(is_array($pending)&&isset($pending['token'],$pending['data'],$pending['password']),'Không còn bản xem trước. Hãy chọn lại file.');need($pending['user_id']==$account['id']&&$pending['token']===value('import_token')&&(string)$pending['dot_id']===value('dot_id'),'Bản xem trước không thuộc phiên hoặc đợt này.');need(time()-$pending['time']<=1800,'Bản xem trước đã hết hạn 30 phút. Hãy tải file lại.');
    rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');$period=ci_period($pending['dot_id']);$plan=ci_plan($pending['data'],$period);$next_ts=one('SELECT COALESCE(MAX(id),0)+1 AS n FROM thi_sinh');$next_hs=one('SELECT COALESCE(MAX(id),0)+1 AS n FROM ho_so');$ts_id=$next_ts['n'];$hs_id=$next_hs['n'];$summary=array('accounts'=>0,'profiles'=>0,'existing'=>0,'regions_updated'=>0,'dot_id'=>$period['id'],'rows'=>array());
    foreach($plan as $d){$uid=$d['user_id'];if(!$uid){run_sql("INSERT INTO users (username,password,hoten,role) VALUES (?,?,?,'thisinh')",array($d['username'],auth_password_hash($pending['password']),$d['ho_ten']));$uid=$conn->lastInsertId();$summary['accounts']++;}
        $tid=$d['candidate_id'];if(!$tid){$tid=$ts_id++;run_sql('INSERT INTO thi_sinh (id,user_id,ma_hoc_sinh,ho_ten,ngay_sinh,so_dinh_danh,lop,truong_thcs_id,dien_thoai_1,email,tinh_thanh,phuong_xa,dia_chi) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?)',array($tid,$uid,$d['ma_hoc_sinh'],$d['ho_ten'],$d['ngay_sinh'],$d['so_dinh_danh'],$d['lop'],$d['truong_thcs_id'],$d['dien_thoai_1'],$d['email'],$d['tinh_thanh'],$d['phuong_xa'],$d['dia_chi']));}elseif(!$d['user_id'])run_sql('UPDATE thi_sinh SET user_id=? WHERE id=? AND user_id IS NULL',array($uid,$tid));
        if(!$d['candidate_id'])run_sql('UPDATE thi_sinh SET gioi_tinh=? WHERE id=?',array($d['gioi_tinh'],$tid));
        if(!empty($d['photo_filename'])){
            need(isset($pending['photos'][$d['photo_filename']]),'Thiếu ảnh của dòng '.$d['line'].'. Hãy kiểm tra lại CSV và ZIP.');
            $photo=base64_decode($pending['photos'][$d['photo_filename']],true);need($photo!==false,'Ảnh trong bản xem trước không hợp lệ.');
            candidate_photo_import($tid,$photo,$d['photo_filename']);
        }
        $hid=$d['profile_id'];if(!$hid){$hid=$hs_id++;run_sql("INSERT INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,trang_thai,khu_vuc_id,ghi_chu) VALUES (?,?,?,?,'nhap',?,'Tạo từ danh sách Excel')",array($hid,$tid,$period['ky_thi_id'],$d['so_bao_danh']===''?null:$d['so_bao_danh'],$d['khu_vuc_id']));$summary['profiles']++;}else{$summary['existing']++;if($d['area_update']){run_sql('UPDATE ho_so SET khu_vuc_id=? WHERE id=? AND khu_vuc_id IS NULL',array($d['khu_vuc_id'],$hid));$summary['regions_updated']++;}}
        $summary['rows'][]=array('id'=>$hid,'username'=>$d['username'],'ho_ten'=>$d['ho_ten'],'ma_hoc_sinh'=>$d['ma_hoc_sinh'],'ten_truong'=>$d['ten_truong'],'new_account'=>!$d['user_id']);
    }
    return $summary;
}
function ci_template(){
    global $staff;need(allowed($staff),'Không có quyền tải mẫu danh sách thí sinh.');
    $kind=pr_get('candidate_template','1');if($kind!=='xlsx'){
        $filename='mau-danh-sach-thi-sinh.csv';$data=array(ci_photo_headers());
        if($kind==='photos'){$filename='mau-thi-sinh-kem-anh.csv';$data=array(ci_photo_headers());}
        if($kind==='schools'){$filename='danh-muc-truong-thcs.csv';$data=array(array('Mã trường THCS','Tên trường','Phường / Xã'));foreach(rows("SELECT ma_truong,ten_truong,phuong_xa FROM truong WHERE cap_hoc='THCS' ORDER BY ten_truong") as $s)$data[]=array_values($s);}
        elseif($kind==='high_schools'){$filename='danh-muc-truong-thpt.csv';$data=array(array('Mã trường THPT','Tên trường','Phường / Xã'));foreach(rows("SELECT ma_truong,ten_truong,phuong_xa FROM truong WHERE cap_hoc='THPT' ORDER BY ten_truong") as $s)$data[]=array_values($s);}
        elseif($kind==='areas'){$filename='danh-muc-khu-vuc.csv';$data=array(array('Mã khu vực','Tên khu vực'));foreach(rows('SELECT id,ten_khu_vuc FROM khu_vuc ORDER BY id') as $a)$data[]=array('KV'.$a['id'],$a['ten_khu_vuc']);}
        header('Content-Type: text/csv; charset=UTF-8');header('Content-Disposition: attachment; filename="'.$filename.'"');echo "\xEF\xBB\xBF";$out=fopen('php://output','w');foreach($data as $r)ci_csv_write($out,$r);fclose($out);exit;
    }
    global $staff;need(allowed($staff),'Không có quyền tải mẫu danh sách thí sinh.');$school_rows=array(array('Mã trường THCS','Tên trường','Phường / Xã'));foreach(rows("SELECT ma_truong,ten_truong,phuong_xa FROM truong WHERE cap_hoc='THCS' ORDER BY ten_truong") as $s)$school_rows[]=array_values($s);$areas=array(array('Mã khu vực','Tên khu vực'));foreach(rows('SELECT id,ten_khu_vuc FROM khu_vuc ORDER BY id') as $a)$areas[]=array('KV'.$a['id'],$a['ten_khu_vuc']);
    $guide=array(array('Tên cột','Mô tả / Dữ liệu yêu cầu'));foreach(ci_guide_rows() as $g)$guide[]=$g;$guide[]=array('Thông tin ban đầu','Không chứa nguyện vọng, điểm thi, SBD hoặc kết quả xét tuyển.');$guide[]=array('Quy tắc','Sử dụng mã trường THCS và mã khu vực, không nhập tên tự do.');$guide[]=array('Định dạng Text','CCCD và SĐT phải giữ số 0 đầu.');$guide[]=array('Tài khoản','Tên đăng nhập mới là số CCCD. Mật khẩu khởi tạo do cán bộ nhập trên form.');$guide[]=array('Nhập lại','Đối chiếu CCCD; không tạo trùng, không đổi mật khẩu hay nguyện vọng đã có.');
    $path=tempnam(sys_get_temp_dir(),'candidates');need($path!==false,'Không tạo được file mẫu.');ex_write(array(array('Thi sinh',array(ci_photo_headers())),array('Truong THCS',$school_rows),array('Khu vuc',$areas),array('Huong dan',$guide)),$path);header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');header('Content-Disposition: attachment; filename="mau-danh-sach-thi-sinh.xlsx"');readfile($path);unlink($path);exit;
}
