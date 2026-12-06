<?php
$csv_kind=isset($_GET['staff_download'])?$_GET['staff_download']:'csv_template';
unset($_GET['staff_download']);
require_once dirname(__FILE__).'/../app.php';
require_once dirname(__FILE__).'/../staff_management.php';
require_once dirname(__FILE__).'/../staff_csv.php';
if(!allowed($staff)){header('HTTP/1.1 403 Forbidden');exit('Không có quyền tải danh sách cán bộ.');}
try{need(in_array($csv_kind,array('all','csv_template','coi_thi','cham_thi')),'Loại file CSV không hợp lệ.');staff_csv_download($csv_kind);}
catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());}
