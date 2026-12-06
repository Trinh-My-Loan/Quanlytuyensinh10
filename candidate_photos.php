<?php
function candidate_photos_ready(){
    return (bool)one("SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME='thi_sinh_anh'");
}
function candidate_photo_save($student_id){
    need(allowed(array('canbo','admin')),'Chỉ cán bộ tuyển sinh được cập nhật ảnh định danh.');
    need(candidate_photos_ready(),'Chưa cài đặt chức năng ảnh thí sinh.');
    need(isset($_FILES['candidate_photo'])&&$_FILES['candidate_photo']['error']===UPLOAD_ERR_OK,'Vui lòng chọn ảnh JPG hoặc PNG, tối đa 2 MB.');
    $file=$_FILES['candidate_photo'];
    need(is_uploaded_file($file['tmp_name']),'Tệp tải lên không hợp lệ.');
    $size=filesize($file['tmp_name']);
    need($size>0&&$size<=2*1024*1024,'Ảnh phải có dung lượng tối đa 2 MB.');
    $info=@getimagesize($file['tmp_name']);
    need($info&&in_array($info[2],array(IMAGETYPE_JPEG,IMAGETYPE_PNG)),'Chỉ chấp nhận ảnh JPG hoặc PNG hợp lệ.');
    need($info[0]<=6000&&$info[1]<=6000,'Kích thước ảnh tối đa 6000 × 6000 pixel.');
    $mime=$info[2]===IMAGETYPE_JPEG?'image/jpeg':'image/png';
    $name=basename(str_replace('\\','/',$file['name']));
    if(strlen($name)>180)$name='anh-thi-sinh'.($info[2]===IMAGETYPE_JPEG?'.jpg':'.png');
    run_sql('INSERT INTO thi_sinh_anh (thi_sinh_id,mime_type,ten_tep,noi_dung,cap_nhat_luc) VALUES (?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE mime_type=VALUES(mime_type),ten_tep=VALUES(ten_tep),noi_dung=VALUES(noi_dung),cap_nhat_luc=VALUES(cap_nhat_luc)',array($student_id,$mime,$name,file_get_contents($file['tmp_name'])));
}
function candidate_photo_validate_import($content){
    need(strlen($content)>0&&strlen($content)<=500*1024,'Mỗi ảnh nhập tối đa 500 KB.');
    if(function_exists('getimagesizefromstring'))$info=@getimagesizefromstring($content);
    else{$tmp=tempnam(sys_get_temp_dir(),'candidate-photo');need($tmp!==false,'Không tạo được tệp tạm kiểm tra ảnh.');file_put_contents($tmp,$content);$info=@getimagesize($tmp);unlink($tmp);}
    need($info&&in_array($info[2],array(IMAGETYPE_JPEG,IMAGETYPE_PNG)),'Ảnh nhập phải là JPG hoặc PNG hợp lệ.');
    need($info[0]<=6000&&$info[1]<=6000,'Kích thước ảnh tối đa 6000 × 6000 pixel.');
    return $info[2]===IMAGETYPE_JPEG?'image/jpeg':'image/png';
}
function candidate_photo_import($student_id,$content,$filename){
    need(allowed(array('canbo','admin')),'Chỉ cán bộ tuyển sinh được cập nhật ảnh định danh.');
    need(candidate_photos_ready(),'Cần chạy database/thi_sinh_anh.sql trước khi nhập ảnh.');
    $mime=candidate_photo_validate_import($content);
    run_sql('INSERT INTO thi_sinh_anh (thi_sinh_id,mime_type,ten_tep,noi_dung,cap_nhat_luc) VALUES (?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE mime_type=VALUES(mime_type),ten_tep=VALUES(ten_tep),noi_dung=VALUES(noi_dung),cap_nhat_luc=VALUES(cap_nhat_luc)',array($student_id,$mime,$filename,$content));
}
