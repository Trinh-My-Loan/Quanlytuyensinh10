<?php
require_once dirname(__FILE__).'/../app.php';
require_once dirname(__FILE__).'/../candidate_documents.php';
if(!allowed(array('thisinh'))||!candidate_documents_ready()||!isset($_GET['id'])||!is_string($_GET['id'])||!ctype_digit($_GET['id'])){header('HTTP/1.1 404 Not Found');exit;}
$document=one('SELECT f.* FROM ho_so_tai_lieu f JOIN ho_so hs ON hs.id=f.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE f.id=? AND ts.user_id=?',array($_GET['id'],$account['id']));
if(!$document){header('HTTP/1.1 404 Not Found');exit;}
$extension=$document['mime_type']==='application/pdf'?'.pdf':($document['mime_type']==='image/jpeg'?'.jpg':'.png');
header('Content-Type: '.$document['mime_type']);
header('X-Content-Type-Options: nosniff');
header("Content-Security-Policy: sandbox; default-src 'none'");
$disposition=isset($_GET['download'])&&$_GET['download']==='1'?'attachment':'inline';
header('Content-Disposition: '.$disposition.'; filename="giay-to'.$extension.'"; filename*=UTF-8\'\''.rawurlencode($document['ten_tep']));
header('Content-Length: '.(int)$document['dung_luong']);
$statement=$conn->prepare('SELECT noi_dung FROM ho_so_tai_lieu_phan WHERE tai_lieu_id=? ORDER BY thu_tu');$statement->execute(array($document['id']));
while($chunk=$statement->fetch(PDO::FETCH_ASSOC))echo $chunk['noi_dung'];
