<?php
// Chỉ chạy bằng CLI: php database/doidang_phach.php
if(php_sapi_name()!=='cli'){header('HTTP/1.1 403 Forbidden');exit;}
require dirname(__FILE__).'/../db.php';
function rows($sql,$params=array()){global $conn;$s=$conn->prepare($sql);$s->execute($params);return $s->fetchAll(PDO::FETCH_ASSOC);}
function one($sql,$params=array()){$r=rows($sql,$params);return $r?$r[0]:false;}
function need($ok,$message){if(!$ok)throw new Exception($message);}
function migrate_run($sql,$params){global $conn;$s=$conn->prepare($sql);$s->execute($params);}
require dirname(__FILE__).'/../phach.php';
$preferred=require dirname(__FILE__).'/phach_seed_map.php';
try{
    $conn->beginTransaction();one('SELECT id FROM ky_thi ORDER BY id LIMIT 1 FOR UPDATE');
    $items=rows('SELECT b.id,b.so_phach,t.ma_tui FROM bai_thi b JOIN tui_bai_thi t ON t.id=b.tui_id WHERE b.so_phach IS NOT NULL ORDER BY b.id FOR UPDATE');
    $history=rows('SELECT DISTINCT n.bai_thi_id AS id,n.so_phach,t.ma_tui FROM nhat_ky_phach n JOIN bai_thi b ON b.id=n.bai_thi_id JOIN tui_bai_thi t ON t.id=b.tui_id ORDER BY n.bai_thi_id');
    $map=array();$changed=0;
    foreach(array_merge($items,$history) as $item){
        $old=$item['so_phach'];$prefix=phach_prefix($item['ma_tui']);
        if(preg_match('/^[0-9]{4}$/',$old)&&substr($old,0,2)===$prefix)continue;
        if(isset($map[$old]))continue;
        $new=isset($preferred[$old])?$preferred[$old]:false;
        if($new){
            $conflict=one('SELECT id FROM bai_thi WHERE so_phach=? AND id<>? UNION SELECT bai_thi_id AS id FROM nhat_ky_phach WHERE so_phach=? AND bai_thi_id<>?',array($new,$item['id'],$new,$item['id']));
            if($conflict)$new=false;
        }
        if(!$new)$new=phach_generate($item['ma_tui']);
        migrate_run('UPDATE bai_thi SET so_phach=? WHERE so_phach=?',array($new,$old));
        migrate_run('UPDATE nhat_ky_phach SET so_phach=? WHERE so_phach=?',array($new,$old));
        $map[$old]=$new;$changed++;
    }
    $conn->commit();echo 'Updated '.$changed.' codes in '.$dbname.'. Scores preserved.'.PHP_EOL;
}catch(Exception $e){$conn->rollBack();fwrite(STDERR,$e->getMessage().PHP_EOL);exit(1);}
