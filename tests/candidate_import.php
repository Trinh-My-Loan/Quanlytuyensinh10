<?php
if(PHP_SAPI!=='cli'||getenv('QL_DATABASE_NAME')!=='ql_tuyensinh10_integration')exit("Use isolated integration database\n");
chdir(dirname(__FILE__).'/..');error_reporting(E_ALL);set_error_handler(function($l,$m){throw new Exception($m);});session_start();require 'db.php';$u=$conn->query("SELECT id FROM users WHERE role='canbo' LIMIT 1")->fetch(PDO::FETCH_ASSOC);$_SESSION['user_id']=$u['id'];$_SERVER['SCRIPT_NAME']='/HTML/trangchucanbo.php';$_SERVER['REQUEST_METHOD']='GET';require 'app.php';require_once dirname(__FILE__).'/../candidate_import.php';
$checks=0;function ci_test($ok,$m){global $checks;need($ok,$m);$checks++;}function ci_test_next($t){$r=one('SELECT COALESCE(MAX(id),0)+1 AS n FROM '.$t);return $r['n'];}function ci_test_reject($fn,$args,$m){$caught=false;try{call_user_func_array($fn,$args);}catch(Exception $e){need(strpos($e->getMessage(),$m)!==false,'Unexpected: '.$e->getMessage());$caught=true;}ci_test($caught,'Missing rejection: '.$m);}
$before=one('SELECT COUNT(*) AS n FROM thi_sinh');$conn->beginTransaction();$tmp=false;
try{
    $exam=ci_test_next('ky_thi');run_sql('INSERT INTO ky_thi (id,ma_ky_thi,ten_ky_thi,nam_hoc,ngay_thi,trang_thai) VALUES (?,?,?,?,?,?)',array($exam,'CI-'.$exam,'Candidate import test','2026-2027','2026-12-01','nhan_ho_so'));
    $dot=ci_test_next('dot_tuyen_sinh');run_sql("INSERT INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES (?,?,?,?,?,1,'mo')",array($dot,$exam,'Import test period','2026-01-01','2027-12-31'));$period=ci_period($dot);$school=one("SELECT id,ma_truong FROM truong WHERE cap_hoc='THCS' ORDER BY id LIMIT 1");
    $region=one('SELECT id FROM khu_vuc ORDER BY id LIMIT 1');$row=array('Thí sinh nhập Excel A','03/05/2011','Nam','880000000001','0901234567','candidate@example.com',$school['ma_truong'],'KV'.$region['id']);$row2=$row;$row2[0]='Thí sinh nhập Excel B';$row2[3]='880000000002';$row2[1]='04/05/2011';$row2[2]='Nữ';$raw=array('rows'=>array($row,$row2),'numbers'=>array(2,3));
    $tmp=tempnam(sys_get_temp_dir(),'ci-xlsx');ex_write(array(array('Thi sinh',array_merge(array(ci_headers()),$raw['rows']))),$tmp);$parsed=ex_read($tmp,ci_headers());ci_test($parsed['rows'][0][3]==='880000000001','Identity digits changed');$data=ci_normalize($parsed);ci_test($data[1]['ngay_sinh']==='2011-05-04','Date conversion failed');ci_test(ci_date('40666')==='2011-05-03','Excel numeric date failed');
    foreach(array(',', ';') as $sep){$csv=fopen($tmp,'wb');fwrite($csv,chr(239).chr(187).chr(191));fputcsv($csv,ci_headers(),$sep);foreach($raw['rows'] as $r)fputcsv($csv,$r,$sep);fclose($csv);$csv_data=ci_read_csv($tmp);ci_test($csv_data['rows']===$raw['rows'],'CSV UTF-8 or delimiter round trip failed');ci_test(ci_normalize($csv_data)[0]['dien_thoai_1']==='0901234567','CSV phone leading zero lost');}
    $bad=$raw;$bad['rows'][0][2]='Other';ci_test_reject('ci_normalize',array($bad),'Giới tính');$bad=$raw;$bad['rows'][1][3]=$row[3];ci_test_reject('ci_normalize',array($bad),'bị trùng');$bad=$raw;$bad['rows'][0][3]='123';ci_test_reject('ci_normalize',array($bad),'12 chữ số');$bad=$raw;$bad['rows'][0][1]='31/02/2011';ci_test_reject('ci_normalize',array($bad),'không tồn tại');$bad=$raw;$bad['rows'][0][4]='1234';ci_test_reject('ci_normalize',array($bad),'Số điện thoại');$bad=$raw;$bad['rows'][0][7]='Tên khu vực';ci_test_reject('ci_normalize',array($bad),'mã KV');

    ci_test(count(ci_photo_headers())===9&&count(ci_guide_rows())===9,'Template and guide must have nine columns');
    ci_test(ci_date('1/1/2011')==='2011-01-01','Excel short date not accepted');
    $area_name=one('SELECT ten_khu_vuc FROM khu_vuc WHERE id=?',array($region['id']));
    $named_area=$raw;$named_area['rows'][0][7]=$area_name['ten_khu_vuc'];$named_data=ci_normalize($named_area);
    ci_test((int)$named_data[0]['khu_vuc_id']===(int)$region['id'],'Exact area name not accepted');
    $nine_rows=array();foreach($raw['rows'] as $r){$r[]='';$nine_rows[]=$r;}
    ex_write(array(array('Thi sinh',array_merge(array(ci_photo_headers()),$nine_rows))),$tmp);
    ci_test(ci_read_xlsx($tmp)['rows']===$nine_rows,'Nine-column Excel template not accepted');
    ex_write(array(array('Thi sinh',array_merge(array(ci_headers()),$raw['rows']))),$tmp);
    ci_test(ci_read_xlsx($tmp)['rows']===$raw['rows'],'Legacy Excel import broke');
    foreach(array(',', ';') as $sep){
        $csv=fopen($tmp,'wb');fwrite($csv,chr(239).chr(187).chr(191));
        $excel_header=ci_photo_headers();foreach($excel_header as $i=>$cell)$excel_header[$i]=' '.$cell.' ';$excel_header[]='';
        fputcsv($csv,$excel_header,$sep);foreach($nine_rows as $r){$r[]='';fputcsv($csv,$r,$sep);}fclose($csv);
        ci_test(ci_read_csv($tmp)['rows']===$nine_rows,'Trailing Excel columns or header spaces rejected');
    }

    $unicode_csv=implode(',',ci_photo_headers())."\r\n".implode(',',$nine_rows[0])."\r\n";
    foreach(array('UTF-16LE','UTF-16BE') as $encoding){
        $bytes=iconv('UTF-8',$encoding,$unicode_csv);file_put_contents($tmp,($encoding==='UTF-16LE'?chr(255).chr(254):chr(254).chr(255)).$bytes);
        ci_test(ci_read_csv($tmp)['rows'][0]===$nine_rows[0],'Excel Unicode CSV failed: '.$encoding);
    }
    $ansi_header=array('H? và tên','Ngày sinh','Gi?i tính','S? CCCD','S? đi?n tho?i','Email','M? trư?ng THCS','Khu v?c','?nh thí sinh');
    $ansi_data=implode(',',$ansi_header)."\r\n".implode(',',$nine_rows[0])."\r\n";
    $ansi_data=str_replace($nine_rows[0][0],'Candidate ANSI',$ansi_data);
    $ansi_bytes=iconv('UTF-8','Windows-1258',$ansi_data);ci_test($ansi_bytes!==false,'ANSI fixture conversion failed');file_put_contents($tmp,$ansi_bytes);
    ci_test(ci_read_csv($tmp)['rows'][0][0]==='Candidate ANSI','Excel ANSI CSV failed');
    $pending=ci_prepare($data,$period,'Candidate123');ci_test(one('SELECT COUNT(*) AS n FROM thi_sinh')['n']===$before['n'],'Preview wrote candidate data');ci_test(count($pending['plan'])===2,'Preview count wrong');ci_test(!$pending['plan'][0]['user_id']&&!$pending['plan'][0]['profile_id'],'Preview plan wrong');
    $_POST=array('dot_id'=>(string)$dot,'import_token'=>'bad');ci_test_reject('ci_confirm',array($pending),'không thuộc');$_POST['import_token']=$pending['token'];$expired=$pending;$expired['time']=time()-1801;ci_test_reject('ci_confirm',array($expired),'hết hạn');
    $summary=ci_confirm($pending);ci_test($summary['accounts']===2&&$summary['profiles']===2,'Confirm counts wrong');$first=one('SELECT ts.*,u.username,u.role,u.password,hs.id AS hid,hs.so_bao_danh,hs.trang_thai FROM thi_sinh ts JOIN users u ON u.id=ts.user_id JOIN ho_so hs ON hs.thi_sinh_id=ts.id WHERE ts.ma_hoc_sinh=? AND hs.ky_thi_id=?',array('TS880000000001',$exam));ci_test($first['username']===$row[3]&&$first['role']==='thisinh','Account link wrong');ci_test($first['gioi_tinh']==='Nam','Gender not saved');ci_test($first['password']==='Candidate123','Initial password wrong');ci_test($first['trang_thai']==='nhap'&&$first['so_bao_danh']===null,'New profile not draft without SBD');ci_test(!one('SELECT id FROM nguyen_vong WHERE ho_so_id=?',array($first['hid'])),'Import created wishes');
    $again=ci_prepare($data,$period,'Different123');$_POST=array('dot_id'=>(string)$dot,'import_token'=>$again['token']);$repeat=ci_confirm($again);ci_test($repeat['accounts']===0&&$repeat['profiles']===0&&$repeat['existing']===2,'Reimport duplicated records');ci_test(one('SELECT password FROM users WHERE id=?',array($first['user_id']))['password']==='Candidate123','Reimport changed password');

    ci_test((int)one('SELECT khu_vuc_id FROM ho_so WHERE id=?',array($first['hid']))['khu_vuc_id']===(int)$region['id'],'Imported area not saved');
    $blank=$raw;$blank['rows'][0][7]='';$blank['rows'][1][7]='';$blank_data=ci_normalize($blank);ci_test($blank_data[0]['khu_vuc_id']==='','Blank area must normalize');
    $school_area=one('SELECT khu_vuc_id FROM truong WHERE id=?',array($school['id']));
    run_sql('UPDATE truong SET khu_vuc_id=? WHERE id=?',array($region['id'],$school['id']));
    $fresh=$row;$fresh[0]='Candidate inferred area';$fresh[3]='880000000088';$fresh[7]='';$fresh_data=ci_normalize(array('rows'=>array($fresh),'numbers'=>array(2)));
    $inferred=ci_prepare($fresh_data,$period,'Candidate123');ci_test((int)$inferred['plan'][0]['khu_vuc_id']===(int)$region['id'],'School area not inferred');
    run_sql('UPDATE truong SET khu_vuc_id=NULL WHERE id=?',array($school['id']));
    ci_test_reject('ci_prepare',array($fresh_data,$period,'Candidate123'),'Chưa xác định được khu vực');
    run_sql('UPDATE truong SET khu_vuc_id=? WHERE id=?',array($school_area['khu_vuc_id'],$school['id']));
    run_sql("UPDATE ho_so SET khu_vuc_id=NULL,so_bao_danh='CI-KEEP-SBD',trang_thai='da_duyet' WHERE id=?",array($first['hid']));
    $fill=ci_prepare($data,$period,'ChangedPassword');ci_test($fill['plan'][0]['area_update']&&$fill['plan'][0]['ten_khu_vuc']!=='','Missing area not shown in preview');
    $_POST=array('dot_id'=>(string)$dot,'import_token'=>$fill['token']);$filled=ci_confirm($fill);ci_test($filled['regions_updated']===1&&$filled['accounts']===0&&$filled['profiles']===0,'Backfill created records or missed area');
    $filled_profile=one('SELECT * FROM ho_so WHERE id=?',array($first['hid']));ci_test((int)$filled_profile['khu_vuc_id']===(int)$region['id']&&$filled_profile['so_bao_danh']==='CI-KEEP-SBD'&&$filled_profile['trang_thai']==='da_duyet','Backfill changed profile/SBD');
    $other_area=one('SELECT id FROM khu_vuc WHERE id<>? LIMIT 1',array($region['id']));
    if($other_area){run_sql('UPDATE ho_so SET khu_vuc_id=? WHERE id=?',array($other_area['id'],$first['hid']));$preserved=ci_prepare($data,$period,'ChangedPassword');$_POST=array('dot_id'=>(string)$dot,'import_token'=>$preserved['token']);$preserved_result=ci_confirm($preserved);ci_test($preserved_result['regions_updated']===0&&(int)one('SELECT khu_vuc_id FROM ho_so WHERE id=?',array($first['hid']))['khu_vuc_id']===(int)$other_area['id'],'Reimport overwrote existing area');}
    $png=base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Wl6VYQAAAAASUVORK5CYII=');
    $photo_raw=$raw;$photo_raw['rows'][0][]='880000000001.png';$photo_raw['rows'][1][]='';
    $csv=fopen($tmp,'wb');fputcsv($csv,ci_photo_headers());foreach($photo_raw['rows'] as $r)fputcsv($csv,$r);fclose($csv);
    $photo_data=ci_normalize(ci_read_csv($tmp));ci_test($photo_data[0]['photo_filename']==='880000000001.png','Photo CSV column lost');$photo_csv=file_get_contents($tmp);
    $zip=new ZipArchive();ci_test($zip->open($tmp,ZipArchive::CREATE|ZipArchive::OVERWRITE)===true,'ZIP create failed');$zip->addFromString('880000000001.png',$png);$zip->addFromString('danh-sach.csv',$photo_csv);$zip->close();
    $bundle=ci_read_candidate_bundle($tmp);ci_test($bundle['data'][0]['photo_filename']==='880000000001.png'&&base64_decode($bundle['photos']['880000000001.png'])===$png,'Single ZIP must contain both parsed CSV and matching photo');
    $photos=ci_read_photos_zip($tmp,array('880000000001.png'));ci_test(base64_decode($photos['880000000001.png'])===$png,'ZIP photo bytes changed');
    $photo_pending=ci_prepare($photo_data,$period,'Different123',$photos);$_POST=array('dot_id'=>(string)$dot,'import_token'=>$photo_pending['token']);ci_confirm($photo_pending);
    $saved_photo=one('SELECT mime_type,noi_dung FROM thi_sinh_anh WHERE thi_sinh_id=?',array($first['id']));ci_test($saved_photo&&$saved_photo['mime_type']==='image/png'&&$saved_photo['noi_dung']===$png,'Staff import photo was not persisted');
    $unchanged=ci_prepare($data,$period,'Different123');$_POST=array('dot_id'=>(string)$dot,'import_token'=>$unchanged['token']);ci_confirm($unchanged);ci_test(one('SELECT noi_dung FROM thi_sinh_anh WHERE thi_sinh_id=?',array($first['id']))['noi_dung']===$png,'Blank photo column removed existing photo');
    ci_test_reject('ci_read_photos_zip',array($tmp,array('missing.png')),'Không tìm thấy');
    $bad_photo=$photo_raw;$bad_photo['rows'][0][8]='../outside.png';ci_test_reject('ci_normalize',array($bad_photo),'không chứa đường dẫn');
    $photo_role=$account['role'];$account['role']='thisinh';ci_test_reject('candidate_photo_import',array($first['id'],$png,'forged.png'),'Chỉ cán bộ');$account['role']=$photo_role;
    $bad_data=$data;$bad_data[0]['so_dinh_danh']='880000000099';ci_test_reject('ci_plan',array($bad_data,$period),'đã được sử dụng');$bad_data=$data;$bad_data[0]['ma_truong']='NO_SUCH_SCHOOL';ci_test_reject('ci_plan',array($bad_data,$period),'Mã trường THCS');$bad_data=$data;$bad_data[0]['ho_ten']='Different person';ci_test_reject('ci_plan',array($bad_data,$period),'Họ tên/ngày sinh');
    $third=$row;$third[0]='Third candidate';$third[3]='880000000003';run_sql("INSERT INTO users (username,password,hoten,role) VALUES (?,'NoAccess123','Occupied account','canbo')",array($third[3]));$data3=ci_normalize(array('rows'=>array($third),'numbers'=>array(2)));ci_test_reject('ci_plan',array($data3,$period),'tài khoản khác');
    run_sql("UPDATE dot_tuyen_sinh SET trang_thai='cong_bo' WHERE id=?",array($dot));ci_test_reject('ci_period',array($dot),'Không thể nhập');run_sql("UPDATE dot_tuyen_sinh SET trang_thai='mo' WHERE id=?",array($dot));$role=$account['role'];$account['role']='thisinh';ci_test_reject('ci_period',array($dot),'Chỉ cán bộ');$account['role']=$role;
    $conn->rollBack();ci_test(one('SELECT COUNT(*) AS n FROM thi_sinh')['n']===$before['n'],'Fixture leak');unlink($tmp);echo $checks." candidate import checks passed; fixtures rolled back.\n";
}catch(Exception $e){if($conn->inTransaction())$conn->rollBack();if($tmp&&file_exists($tmp))unlink($tmp);fwrite(STDERR,$e->getMessage()."\n".$e->getTraceAsString()."\n");exit(1);}
