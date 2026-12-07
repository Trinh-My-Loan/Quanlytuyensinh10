<?php
require_once dirname(__FILE__).'/../app.php';require_once dirname(__FILE__).'/../candidate_exam_ticket.php';
header('Content-Type: application/json; charset=UTF-8');if(!allowed(array('thisinh'))){header('HTTP/1.1 403 Forbidden');echo json_encode(array('ready'=>false));exit;}
$ticket_hid=isset($_GET['ho_so_id'])&&is_scalar($_GET['ho_so_id'])?$_GET['ho_so_id']:0;$ticket_did=isset($_GET['dot_id'])&&is_scalar($_GET['dot_id'])?$_GET['dot_id']:0;$ticket=candidate_ticket_data($account['id'],$ticket_hid,$ticket_did);echo json_encode(array('ready'=>$ticket['ready'],'url'=>$ticket['ready']?candidate_ticket_url($ticket_hid,$ticket_did):''));
