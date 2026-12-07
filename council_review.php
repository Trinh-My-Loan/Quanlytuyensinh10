<?php
function council_review_eligible($r){return $r['diem']!==null&&is_numeric($r['diem'])&&$r['diem']>=0&&$r['diem']<=10&&!$r['vang_thi']&&$r['so_phach']!==null&&$r['so_phach']!==''&&$r['trang_thai_phach']==='da_cap';}
function council_review_auto_ids($bag){if($bag!=='all')secretary_bag($bag,true);$ids=array();foreach(marking_council_data() as $r)if(($bag==='all'||(string)$r['bag_id']===(string)$bag)&&$r['review_status']==='pending'&&council_review_eligible($r))$ids[]=$r['id'];return $ids;}
function council_review_progress($data){$total=0;$complete=0;foreach($data as $r){if($r['vang_thi'])continue;$total++;if(council_review_eligible($r))$complete++;}return array('total'=>$total,'complete'=>$complete,'ready'=>$total>0&&$complete===$total);}
function council_review_counts($data,$bag){$c=array('total'=>0,'approved'=>0,'pending'=>0,'returned'=>0,'unscored'=>0);foreach($data as $r)if($r['bag_id']==$bag){$c['total']++;$c[$r['review_status']]++;}return $c;}
function council_review_badge($c){return !$c['total']?'Chưa có bài thi':($c['approved']===$c['total']?'Đã duyệt đầy đủ':($c['approved']?'Đã duyệt một phần':'Chưa duyệt'));}
