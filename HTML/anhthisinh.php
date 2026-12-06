<?php
require_once dirname(__FILE__).'/../app.php';
require_once dirname(__FILE__).'/../candidate_photos.php';
if(!allowed(array('thisinh'))||!candidate_photos_ready()){
    header('HTTP/1.1 404 Not Found');exit;
}
$photo=one('SELECT a.mime_type,a.noi_dung FROM thi_sinh_anh a JOIN thi_sinh ts ON ts.id=a.thi_sinh_id WHERE ts.user_id=?',array($account['id']));
if(!$photo){header('HTTP/1.1 404 Not Found');exit;}
header('Content-Type: '.$photo['mime_type']);
header('X-Content-Type-Options: nosniff');
header('Content-Disposition: inline; filename="anh-thi-sinh'.($photo['mime_type']==='image/jpeg'?'.jpg':'.png').'"');
header('Content-Length: '.strlen($photo['noi_dung']));
echo $photo['noi_dung'];
