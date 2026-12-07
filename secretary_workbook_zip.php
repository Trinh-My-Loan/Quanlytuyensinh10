<?php
// Minimal XLSX ZIP container, compatible with PHP 5.2 without the ZIP extension.
class SecretaryWorkbookZip {
    var $numFiles=0;var $entries=array();var $data='';var $path='';var $writing=false;
    function open($path,$writing=false){
        $this->path=$path;$this->writing=(bool)$writing;$this->entries=array();$this->numFiles=0;
        if($writing)return true;
        need(is_file($path)&&filesize($path)<=2097152,'File Excel không hợp lệ hoặc vượt quá 2 MB.');$this->data=file_get_contents($path);$length=strlen($this->data);$end=strrpos($this->data,"PK\x05\x06");need($end!==false&&$end+22<=$length,'File XLSX không hợp lệ.');
        $e=unpack('vdisk/vstart/vdiskcount/vcount/Vsize/Voffset/vcomment',substr($this->data,$end+4,18));need($e['disk']===0&&$e['start']===0&&$e['count']===$e['diskcount']&&$e['count']<=200&&$e['offset']+$e['size']===$end&&$end+22+$e['comment']===$length,'Cấu trúc file XLSX không hợp lệ.');
        $cursor=$e['offset'];$total=0;$names=array();
        for($i=0;$i<$e['count'];$i++){
            need($cursor+46<=$end&&substr($this->data,$cursor,4)==="PK\x01\x02",'Danh mục XLSX không hợp lệ.');$r=unpack('vmade/vneed/vflags/vmethod/vtime/vdate/Vcrc/Vcompressed/Vsize/vname/vextra/vcomment/vdisk/vinternal/Vexternal/Voffset',substr($this->data,$cursor+4,42));$next=$cursor+46+$r['name']+$r['extra']+$r['comment'];need($next<=$end&&($r['flags']&1)===0&&$r['disk']===0&&in_array($r['method'],array(0,8)),'File Excel mã hóa hoặc nén không được hỗ trợ.');$name=substr($this->data,$cursor+46,$r['name']);need(!isset($names[$name]),'File Excel có thành phần trùng tên.');$names[$name]=true;$total+=$r['size'];need($r['size']>=0&&$r['compressed']>=0&&$total<=20000000,'File Excel quá lớn sau giải nén.');$r['filename']=$name;$this->entries[]=$r;$cursor=$next;
        }
        need($cursor===$end,'Danh mục XLSX bị hỏng.');$this->numFiles=count($this->entries);return true;
    }
    function statIndex($index){return array('size'=>$this->entries[$index]['size']);}
    function getFromName($name){
        foreach($this->entries as $r)if($r['filename']===$name){$o=$r['offset'];need($o>=0&&$o+30<=strlen($this->data)&&substr($this->data,$o,4)==="PK\x03\x04",'Thành phần XLSX bị hỏng.');$h=unpack('vneed/vflags/vmethod/vtime/vdate/Vcrc/Vcompressed/Vsize/vname/vextra',substr($this->data,$o+4,26));$start=$o+30+$h['name']+$h['extra'];need($h['method']===$r['method']&&($h['flags']&1)===0&&substr($this->data,$o+30,$h['name'])===$name&&$start+$r['compressed']<=strlen($this->data),'Dữ liệu XLSX không hợp lệ.');$bytes=substr($this->data,$start,$r['compressed']);if($r['method']===8){need(function_exists('gzinflate'),'Máy chủ chưa có zlib để đọc file Excel nén.');$bytes=@gzinflate($bytes,min($r['size']+1,20000001));}need($bytes!==false&&strlen($bytes)===$r['size']&&pack('V',crc32($bytes))===pack('V',$r['crc']),'Dữ liệu Excel bị hỏng hoặc không đầy đủ.');return $bytes;}return false;
    }
    function addFromString($name,$bytes){$this->entries[$name]=$bytes;return true;}
    function close(){
        if(!$this->writing){$this->data='';return true;}$body='';$directory='';foreach($this->entries as $name=>$bytes){$offset=strlen($body);$len=strlen($bytes);$crc=crc32($bytes);$n=strlen($name);$body.=pack('VvvvvvVVVvv',0x04034b50,20,0,0,0,33,$crc,$len,$len,$n,0).$name.$bytes;$directory.=pack('VvvvvvvVVVvvvvvVV',0x02014b50,20,20,0,0,0,33,$crc,$len,$len,$n,0,0,0,0,0,$offset).$name;}$count=count($this->entries);$archive=$body.$directory.pack('VvvvvVVv',0x06054b50,0,0,$count,$count,strlen($directory),strlen($body),0);need(file_put_contents($this->path,$archive)!==false,'Không ghi được file Excel.');return true;
    }
}
