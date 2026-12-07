<?php
if(PHP_SAPI!=='cli')exit;
require_once dirname(__FILE__).'/../password_security.php';
require_once dirname(__FILE__).'/../secure_urls.php';
$_SESSION=array('user_id'=>7);session_id('secure-url-regression');
$checks=0;
function url_check($ok,$message){global $checks;if(!$ok)throw new Exception($message);$checks++;}
foreach(secure_id_keys() as $key){
    $url=secure_url_encode('trangchuthuky.php?'.$key.'=9109&tab=1');
    parse_str(parse_url($url,PHP_URL_QUERY),$query);
    url_check(strpos($query[$key],'id_')===0,'Raw ID: '.$key);
    url_check(secure_id_value($key,$query[$key])==='9109','Decode failed: '.$key);
    url_check($query['tab']==='1','Navigation tab changed');
}
$fragment=secure_fragment('location-9109');
url_check(secure_url_encode('#location-9109')==='#'.$fragment,'Fragment link not encoded');
url_check(secure_url_encode('trangchuthuky.php#location-9109')==='trangchuthuky.php#'.$fragment,'Fragment-only page URL not encoded');
url_check(secure_url_encode('#bags')==='#bags','Static anchor changed');
url_check(secure_url_encode('https://example.com/?mon=1#location-9109')==='https://example.com/?mon=1#location-9109','External URL changed');
$script='<script>var example=\'<a href="?mon=1">\';</script>';
$html=secure_urls_output('<html><body><section id="location-9109"></section><a href="#location-9109">Open</a><a href=\'?mon=1\'>Subject</a>'.$script.'</body></html>');
url_check(strpos($html,'data-secure-anchor="'.$fragment.'"')!==false,'Missing anchor mapping');
url_check(strpos($html,'href="#'.$fragment.'"')!==false,'Raw anchor link');
url_check(strpos($html,"href='?mon=id_")!==false,'Single-quoted URL not encoded');
url_check(strpos($html,$script)!==false,'Inline JS was modified');
url_check(strpos($html,'secure-url-fragments.js')!==false,'Missing fragment handler');
$token=secure_id_token('mon','9');$rejected=false;try{secure_id_value('tui',$token);}catch(Exception $e){$rejected=true;}
url_check($rejected,'Token accepted for wrong key');
$_SESSION['user_id']=8;$rejected=false;try{secure_id_value('mon',$token);}catch(Exception $e){$rejected=true;}
url_check($rejected,'Token accepted for another account');
$_SESSION=array();url_check(secure_url_encode('?mon=1')==='?mon=1','Anonymous URL changed');
$_SESSION['user_id']=7;
$large_script='<script>'.str_repeat('var sample="<section>";',15000).'</script>';
$large_html='<html><body>'.$large_script.'<a href="xt.php?dot_id=9103">Open</a></body></html>';
$large_encoded=secure_urls_output($large_html);
url_check(is_string($large_encoded)&&strlen($large_encoded)>strlen($large_script),'Large page became blank');
url_check(strpos($large_encoded,$large_script)!==false,'Large script changed');
url_check(strpos($large_encoded,'dot_id=id_')!==false,'Large page links were not encoded');
echo $checks." URL checks passed.\n";
