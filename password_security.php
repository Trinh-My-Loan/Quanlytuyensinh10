<?php
// MD5 is retained only for the requested PHP 5.2 deployment compatibility.
function auth_equal($a,$b){$a=(string)$a;$b=(string)$b;if(strlen($a)!==strlen($b))return false;$difference=0;for($i=0;$i<strlen($a);$i++)$difference|=ord($a[$i])^ord($b[$i]);return $difference===0;}
function auth_password_hash($password){return 'md5$'.md5((string)$password);}
function auth_password_is_hashed($stored){return preg_match('/^md5\$[a-f0-9]{32}$/D',(string)$stored)||preg_match('/^\$(2[aby]|argon2)/',(string)$stored);}
function auth_password_verify($password,$stored){
 $stored=(string)$stored;if(preg_match('/^md5\$([a-f0-9]{32})$/D',$stored,$match))return auth_equal(md5((string)$password),$match[1]);
 if(preg_match('/^\$(2[aby]|argon2)/',$stored))return function_exists('password_verify')&&password_verify($password,$stored);
 if(preg_match('/^[a-f0-9]{32}$/Di',$stored))return auth_equal(md5((string)$password),strtolower($stored));
 // Transitional support for an unmigrated installation; login upgrades it immediately.
 return auth_equal((string)$password,$stored);
}
function auth_password_upgrade($connection,$user,$password){
 if(auth_password_is_hashed($user['password']))return;
 $query=$connection->prepare('UPDATE users SET password=? WHERE id=? AND password=?');$query->execute(array(auth_password_hash($password),$user['id'],$user['password']));
}
