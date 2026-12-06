<?php
function sh_delete(){
 sh_guard();$id=value('school_id');need(ctype_digit($id),'Mã trường không hợp lệ.');
 need(value('school_delete_confirmed')==='1','Vui lòng xác nhận xóa trường.');
 $school=one('SELECT * FROM truong WHERE id=? FOR UPDATE',array($id));need($school,'Trường không còn tồn tại.');
 $references=rows("SELECT TABLE_NAME,COLUMN_NAME FROM information_schema.KEY_COLUMN_USAGE WHERE REFERENCED_TABLE_SCHEMA=DATABASE() AND REFERENCED_TABLE_NAME='truong' AND REFERENCED_COLUMN_NAME='id'");
 foreach($references as $ref){
  if($ref['TABLE_NAME']==='truong_thong_tin')continue;
  need(preg_match('/^[a-zA-Z0-9_]+$/D',$ref['TABLE_NAME'])&&preg_match('/^[a-zA-Z0-9_]+$/D',$ref['COLUMN_NAME']),'Không thể kiểm tra dữ liệu liên quan.');
  need(!one('SELECT `'.$ref['COLUMN_NAME'].'` FROM `'.$ref['TABLE_NAME'].'` WHERE `'.$ref['COLUMN_NAME'].'`=? LIMIT 1',array($id)),'Không thể xóa trường đang có hồ sơ, nguyện vọng, chỉ tiêu hoặc dữ liệu liên quan.');
 }
 foreach(rows('SELECT cau_hinh FROM dot_cau_hinh') as $row){$config=json_decode($row['cau_hinh'],true);need(empty($config['schools'])||!in_array($id,$config['schools']),'Không thể xóa trường đang tham gia cấu hình đợt tuyển sinh.');}
 if(sh_ready())run_sql('DELETE FROM truong_thong_tin WHERE truong_id=?',array($id));
 run_sql('DELETE FROM truong WHERE id=?',array($id));return $school['ten_truong'];
}
