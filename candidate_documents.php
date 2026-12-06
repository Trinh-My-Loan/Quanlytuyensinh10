<?php
function candidate_documents_ready(){
    $tables=rows("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME IN ('ho_so_tai_lieu','ho_so_tai_lieu_phan')");
    return count($tables)===2;
}
function candidate_document_types($period_id){
    $names=array('hoc_ba'=>'Học bạ THCS','khai_sinh'=>'Giấy khai sinh','tot_nghiep'=>'Giấy chứng nhận tốt nghiệp THCS','uu_tien'=>'Giấy tờ ưu tiên','anh'=>'Ảnh thẻ 3×4','khac'=>'Giấy tờ khác');
    $settings=$period_id?period_configuration($period_id):array();
    $types=array('hoc_ba'=>'Học bạ THCS','khai_sinh'=>'Giấy khai sinh','anh'=>'Ảnh thẻ 3×4','uu_tien'=>'Giấy tờ ưu tiên');
    if(!empty($settings['documents'])){$types=array();foreach($settings['documents'] as $key)if(isset($names[$key]))$types[$key]=$names[$key];}
    return $types;
}
function candidate_document_ini_bytes($value){
    $value=trim($value);$unit=strtolower(substr($value,-1));$bytes=(float)$value;
    if($unit==='g')$bytes*=1024*1024*1024;elseif($unit==='m')$bytes*=1024*1024;elseif($unit==='k')$bytes*=1024;
    return (int)$bytes;
}
function candidate_document_limit(){
    $limit=5*1024*1024;
    foreach(array('upload_max_filesize','post_max_size') as $key){$configured=candidate_document_ini_bytes(ini_get($key));if($configured>0)$limit=min($limit,$key==='post_max_size'?max(0,$configured-16384):$configured);}
    return $limit;
}
function candidate_document_size($bytes){return $bytes>=1024*1024?number_format($bytes/1024/1024,1,',','').' MB':number_format($bytes/1024,0,',','').' KB';}
function candidate_document_save($profile,$period){
    global $conn;
    need(candidate_documents_ready(),'Chưa cài đặt chức năng lưu giấy tờ.');
    $types=candidate_document_types($period['id']);$type=value('document_type');
    need(isset($types[$type]),'Loại giấy tờ không hợp lệ hoặc không thuộc đợt tuyển sinh.');
    need(isset($_FILES['document_file'])&&$_FILES['document_file']['error']===UPLOAD_ERR_OK,'Vui lòng chọn tệp hợp lệ, tối đa '.candidate_document_size(candidate_document_limit()).'.');
    $file=$_FILES['document_file'];need(is_uploaded_file($file['tmp_name']),'Tệp tải lên không hợp lệ.');
    $size=filesize($file['tmp_name']);need($size>0&&$size<=candidate_document_limit(),'Tệp vượt quá dung lượng cho phép.');
    $image=@getimagesize($file['tmp_name']);$mime='';
    if($image&&in_array($image[2],array(IMAGETYPE_JPEG,IMAGETYPE_PNG))){
        need($image[0]<=10000&&$image[1]<=10000,'Kích thước ảnh tối đa 10000 × 10000 pixel.');
        $mime=$image[2]===IMAGETYPE_JPEG?'image/jpeg':'image/png';
    }else{
        $content=file_get_contents($file['tmp_name']);
        if(substr($content,0,5)==='%PDF-'&&strpos(substr($content,-2048),'%%EOF')!==false)$mime='application/pdf';
    }
    need($mime!==''&&($type!=='anh'||$mime!=='application/pdf'),'Chỉ nhận PDF, JPG, PNG hợp lệ; ảnh thẻ phải là JPG hoặc PNG.');
    $filename=basename(str_replace('\\','/',$file['name']));$filename=preg_replace('/[\x00-\x1f\x7f]/','',$filename);
    if($filename===''||strlen($filename)>180||!preg_match('//u',$filename))$filename=$type.($mime==='application/pdf'?'.pdf':($mime==='image/jpeg'?'.jpg':'.png'));
    $old=one('SELECT id FROM ho_so_tai_lieu WHERE ho_so_id=? AND dot_id=? AND loai=? FOR UPDATE',array($profile['id'],$period['id'],$type));
    if($old){
        $id=(int)$old['id'];run_sql("UPDATE ho_so_tai_lieu SET ten_tep=?,mime_type=?,dung_luong=?,trang_thai='cho_tiep_nhan',ngay_tai=NOW() WHERE id=?",array($filename,$mime,$size,$id));
        run_sql('DELETE FROM ho_so_tai_lieu_phan WHERE tai_lieu_id=?',array($id));
    }else{
        run_sql('INSERT INTO ho_so_tai_lieu (ho_so_id,dot_id,loai,ten_tep,mime_type,dung_luong,ngay_tai) VALUES (?,?,?,?,?,?,NOW())',array($profile['id'],$period['id'],$type,$filename,$mime,$size));
        $id=(int)$conn->lastInsertId();
    }
    // Small chunks support the legacy MySQL max_allowed_packet=1 MB. All are in
    // the existing transaction, so a failed upload restores the previous file.
    $handle=fopen($file['tmp_name'],'rb');need($handle!==false,'Không thể đọc tệp tải lên.');$index=0;
    try{while(!feof($handle)){$chunk=fread($handle,128*1024);need($chunk!==false,'Không thể đọc đầy đủ tệp.');if($chunk!=='')run_sql('INSERT INTO ho_so_tai_lieu_phan (tai_lieu_id,thu_tu,noi_dung) VALUES (?,?,?)',array($id,$index++,$chunk));}}catch(Exception $error){fclose($handle);throw $error;}
    fclose($handle);return $types[$type];
}
