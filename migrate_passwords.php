<?php
// Run with PHP 8 CLI. No endpoint is exposed to the browser.
if(PHP_SAPI!=='cli'){header('HTTP/1.1 404 Not Found');exit;}
require dirname(__FILE__).'/db.php';require dirname(__FILE__).'/password_security.php';
$users=$conn->query('SELECT id,username,password FROM users ORDER BY id')->fetchAll(PDO::FETCH_ASSOC);$signature=hash('sha256',json_encode($users));$mode=isset($argv[1])?$argv[1]:'inspect';
if($mode==='backup'){
 $secret=require dirname(__FILE__).'/.security/id_secret.php';$iv=random_bytes(12);$tag='';$ciphertext=openssl_encrypt(json_encode(array('database'=>$dbname,'users'=>$users)),'aes-256-gcm',hex2bin($secret),OPENSSL_RAW_DATA,$iv,$tag,'password-migration-backup');if($ciphertext===false)throw new Exception('Cannot encrypt backup');
 echo json_encode(array('algorithm'=>'AES-256-GCM','iv'=>base64_encode($iv),'tag'=>base64_encode($tag),'ciphertext'=>base64_encode($ciphertext),'aad'=>'password-migration-backup','signature'=>$signature,'count'=>count($users)));exit;
}
if($mode!=='apply'){$hashed=0;foreach($users as $user)if(auth_password_is_hashed($user['password']))$hashed++;echo json_encode(array('total'=>count($users),'hashed'=>$hashed,'pending'=>count($users)-$hashed));exit;}
if(!isset($argv[2])||!auth_equal($argv[2],$signature))throw new Exception('User data changed; take another encrypted backup');
$conn->beginTransaction();try{$locked=$conn->query('SELECT id,username,password FROM users ORDER BY id FOR UPDATE')->fetchAll(PDO::FETCH_ASSOC);if(!auth_equal(hash('sha256',json_encode($locked)),$signature))throw new Exception('Concurrent account update detected');$updated=0;foreach($locked as $user){if(auth_password_is_hashed($user['password']))continue;$stored=preg_match('/^[a-f0-9]{32}$/Di',$user['password'])?'md5$'.strtolower($user['password']):auth_password_hash($user['password']);$query=$conn->prepare('UPDATE users SET password=? WHERE id=? AND password=?');$query->execute(array($stored,$user['id'],$user['password']));if($query->rowCount()!==1)throw new Exception('Account changed');$updated++;}$conn->commit();echo json_encode(array('updated'=>$updated,'total'=>count($locked)));}catch(Exception $e){$conn->rollBack();throw $e;}
