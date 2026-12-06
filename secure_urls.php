<?php
function secure_id_keys(){return array('dot_id','enter_dot','ho_so_id','profile_id','school','area','location_id','dia_diem','room_id','phong','tui','bai','ky_thi','ky_thi_id','staff_id','user_id','council_id','staff_school','marking_bag_id','saved_location','sbd_room','sbd_profile','approval_school','run_school');}
function secure_url_secret(){static $secret=null;if($secret===null){$path=dirname(__FILE__).'/.security/id_secret.php';if(!is_file($path))throw new Exception('Chưa cài đặt khóa bảo vệ URL.');$secret=require $path;}return $secret;}
function secure_id_token($key,$value){
 $value=(string)$value;$owner=isset($_SESSION['user_id'])?$_SESSION['user_id']:'';$token='id_'.hash_hmac('sha256',session_id().'|'.$owner.'|'.$key.'|'.$value,secure_url_secret());
 $_SESSION['url_id_handles'][$token]=array('key'=>$key,'value'=>$value);return $token;
}
function secure_id_value($key,$token){
 if(!isset($_SESSION['url_id_handles'][$token]))throw new Exception('Mã ID không hợp lệ hoặc đã hết phiên đăng nhập.');$entry=$_SESSION['url_id_handles'][$token];
 if($entry['key']!==$key||!auth_equal(secure_id_token($key,$entry['value']),$token))throw new Exception('Mã ID đã bị thay đổi hoặc không đúng phạm vi.');return $entry['value'];
}
function secure_url_encode($url){
 if(empty($_SESSION['user_id'])||!is_string($url)||$url===''||$url[0]==='#')return $url;$parts=parse_url($url);if($parts===false||isset($parts['scheme'])||isset($parts['host'])||empty($parts['query']))return $url;
 $path=isset($parts['path'])?$parts['path']:'';if($path!==''&&strtolower(substr($path,-4))!=='.php')return $url;
 $query=array();parse_str($parts['query'],$query);$changed=false;foreach(secure_id_keys() as $key)if(isset($query[$key])&&is_scalar($query[$key])&&preg_match('/^(?:[0-9]+|[pr]:[0-9]+)$/D',(string)$query[$key])){$query[$key]=secure_id_token($key,$query[$key]);$changed=true;}
 if(!$changed)return $url;return $path.'?'.http_build_query($query).(isset($parts['fragment'])?'#'.$parts['fragment']:'');
}
function secure_url_attribute($match){$url=html_entity_decode($match[2],ENT_QUOTES,'UTF-8');return $match[1].htmlspecialchars(secure_url_encode($url),ENT_QUOTES,'UTF-8').$match[3];}
function secure_urls_output($html){
 foreach(headers_list() as $header){if(stripos($header,'Content-Disposition:')===0)return $html;if(stripos($header,'Content-Type:')===0&&stripos($header,'text/html')===false)return $html;}
 return preg_replace_callback('/(\b(?:href|action)=")([^"]*)(")/i','secure_url_attribute',$html);
}
function secure_urls_bootstrap(){
 if(PHP_SAPI==='cli')return;
 try{
  foreach(secure_id_keys() as $key)if(isset($_GET[$key])&&is_string($_GET[$key])&&strpos($_GET[$key],'id_')===0){if(empty($_SESSION['user_id'])){header('Location: dangnhap.php');exit;}$_GET[$key]=secure_id_value($key,$_GET[$key]);if(!isset($_POST[$key]))$_REQUEST[$key]=$_GET[$key];}
  if($_SERVER['REQUEST_METHOD']==='GET'&&!empty($_SESSION['user_id'])){$url=$_SERVER['SCRIPT_NAME'].(!empty($_SERVER['QUERY_STRING'])?'?'.$_SERVER['QUERY_STRING']:'');$encoded=secure_url_encode($url);if($encoded!==$url){header('Location: '.$encoded);exit;}}
  ob_start('secure_urls_output');
 }catch(Exception $e){header('HTTP/1.1 400 Bad Request');header('Content-Type: text/html; charset=UTF-8');echo '<p>'.htmlspecialchars($e->getMessage(),ENT_QUOTES,'UTF-8').'</p><p><a href="index.php">Về trang chủ</a></p>';exit;}
}
