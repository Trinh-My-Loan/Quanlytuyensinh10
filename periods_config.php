<?php
function period_configuration($dot_id){
    static $ready=null;
    if($ready===null)$ready=(bool)one('SELECT TABLE_NAME FROM information_schema.TABLES WHERE TABLE_SCHEMA=DATABASE() AND TABLE_NAME=\'dot_cau_hinh\'');
    if(!$ready)return array();
    $row=one('SELECT cau_hinh FROM dot_cau_hinh WHERE dot_id=?',array($dot_id));
    $data=$row?json_decode($row['cau_hinh'],true):array();
    return is_array($data)?$data:array();
}
function period_valid_date($date,$label,$optional=false){
    if($optional&&$date==='')return;
    need(preg_match('/^\d{4}-\d{2}-\d{2}$/',$date),$label.' không hợp lệ.');
    $parts=explode('-',$date);need(checkdate((int)$parts[1],(int)$parts[2],(int)$parts[0]),$label.' không tồn tại.');
}
function period_read_configuration(){
    $data=array('max_wishes'=>(int)value('max_wishes'),'adjust_start'=>value('adjust_start'),'adjust_end'=>value('adjust_end'),'publish_date'=>value('publish_date'),'subjects'=>array(),'schedule'=>array(),'schools'=>array(),'documents'=>array());
    need(in_array(value('max_wishes'),array('1','2','3')),'Số nguyện vọng tối đa phải từ 1 đến 3.');
    foreach(array('adjust_start'=>'Ngày bắt đầu điều chỉnh','adjust_end'=>'Ngày kết thúc điều chỉnh','publish_date'=>'Ngày công bố') as $key=>$label)period_valid_date($data[$key],$label,true);
    need(($data['adjust_start']==='')===($data['adjust_end']===''),'Nhập đầy đủ khoảng thời gian điều chỉnh nguyện vọng.');
    if($data['adjust_start']!=='')need($data['adjust_start']>value('ngay_dong')&&$data['adjust_start']<=$data['adjust_end'],'Thời gian điều chỉnh phải sau hạn đăng ký và đúng thứ tự.');
    if($data['publish_date']!=='')need($data['publish_date']>=($data['adjust_end']!==''?$data['adjust_end']:value('ngay_dong')),'Ngày công bố phải sau thời gian đăng ký và điều chỉnh.');
    $subjects=isset($_POST['subjects'])&&is_array($_POST['subjects'])?$_POST['subjects']:array();
    foreach($subjects as $id=>$weight){need(ctype_digit((string)$id)&&one('SELECT id FROM mon_thi WHERE id=?',array($id)),'Môn thi không hợp lệ.');need(is_numeric($weight)&&$weight>0&&$weight<=10,'Hệ số môn thi phải lớn hơn 0 và không quá 10.');need(one('SELECT mon_id FROM ky_thi_mon WHERE ky_thi_id=? AND mon_id=?',array(value('ky_thi_id'),$id)),'Môn thi chưa thuộc kỳ thi đã chọn.');$data['subjects'][(int)$id]=(float)$weight;}
    need(count($data['subjects'])>0,'Chọn ít nhất một môn thi.');
    $schedule=isset($_POST['schedule'])&&is_array($_POST['schedule'])?$_POST['schedule']:array();
    foreach($schedule as $row){need(is_array($row)&&isset($row['date'],$row['session'],$row['subject']),'Lịch thi không hợp lệ.');period_valid_date($row['date'],'Ngày thi');need($row['date']>value('ngay_dong'),'Ngày thi phải sau thời gian đăng ký.');need(in_array($row['session'],array('sang','chieu')),'Buổi thi không hợp lệ.');need(isset($data['subjects'][(int)$row['subject']]),'Môn trong lịch thi chưa được chọn xét tuyển.');if($data['publish_date']!=='')need($row['date']<=$data['publish_date'],'Ngày thi phải trước ngày công bố.');foreach($data['schedule'] as $saved)need(!($saved['date']===$row['date']&&$saved['session']===$row['session']),'Một buổi thi chỉ được xếp một môn.');$data['schedule'][]=array('date'=>$row['date'],'session'=>$row['session'],'subject'=>(int)$row['subject']);}
    $schools=isset($_POST['schools'])&&is_array($_POST['schools'])?$_POST['schools']:array();
    foreach($schools as $id){need(ctype_digit((string)$id)&&one('SELECT id FROM truong WHERE id=? AND cap_hoc=\'THCS\'',array($id)),'Trường THCS không hợp lệ.');$data['schools'][]=(int)$id;}$data['schools']=array_values(array_unique($data['schools']));
    $documents=isset($_POST['documents'])&&is_array($_POST['documents'])?$_POST['documents']:array();
    foreach($documents as $key){need(in_array($key,array('hoc_ba','khai_sinh','tot_nghiep','uu_tien','anh','khac')),'Loại hồ sơ không hợp lệ.');$data['documents'][]=$key;}
    if(value('trang_thai')==='mo'){need(count($data['schools'])>0,'Chọn ít nhất một trường THCS trước khi kích hoạt.');}
    return $data;
}
