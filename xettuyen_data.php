<?php
// Một nguồn tổng hợp dùng chung cho màn hình và thuật toán xét tuyển.
function admission_compare($a,$b){
    $av=$a['tong']===null?-1:(float)$a['tong'];$bv=$b['tong']===null?-1:(float)$b['tong'];
    if($av==$bv)return $a['id']==$b['id']?0:($a['id']<$b['id']?-1:1);
    return $av>$bv?-1:1;
}
function admission_subject_score($candidate,$subject){
    $exam=isset($candidate['scores'][$subject['mon_id']])?$candidate['scores'][$subject['mon_id']]:false;
    if($exam&&$exam['vang_thi'])return 'Vắng thi';
    return $exam&&$exam['diem']!==null?number_format($exam['diem'],2,'.',''):'Chưa nhập';
}
function admission_source($ky_id,$dot_id){
    $subjects=rows('SELECT km.mon_id,m.ten_mon,km.he_so FROM ky_thi_mon km JOIN mon_thi m ON m.id=km.mon_id WHERE km.ky_thi_id=? ORDER BY km.mon_id',array($ky_id));
    $period_config=period_configuration($dot_id);
    if(!empty($period_config['subjects'])){
        $period_subjects=array();foreach($subjects as $subject)if(isset($period_config['subjects'][$subject['mon_id']])){$subject['he_so']=$period_config['subjects'][$subject['mon_id']];$period_subjects[]=$subject;}
        $subjects=$period_subjects;
    }
    $profiles=rows('SELECT hs.id,hs.so_bao_danh,hs.trang_thai,hs.diem_uu_tien,hs.khu_vuc_id,kv.ten_khu_vuc,COALESCE(kv.diem_uu_tien,0) AS diem_khu_vuc,ts.ho_ten FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id LEFT JOIN khu_vuc kv ON kv.id=hs.khu_vuc_id WHERE hs.ky_thi_id=? ORDER BY hs.id',array($ky_id));
    $by_id=array();
    foreach($profiles as $p){$p['diem_uu_tien']=0;$p['scores']=array();$p['nv']=array();$p['tong']=null;$p['eligible']=false;$p['reason']='';$by_id[$p['id']]=$p;}
    $exams=rows('SELECT hs.id AS ho_so_id,km.mon_id,km.he_so,b.vang_thi,d.diem FROM ho_so hs JOIN ky_thi_mon km ON km.ky_thi_id=hs.ky_thi_id LEFT JOIN bai_thi b ON b.ho_so_id=hs.id AND b.mon_id=km.mon_id LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE hs.ky_thi_id=?',array($ky_id));
    foreach($exams as $e)$by_id[$e['ho_so_id']]['scores'][$e['mon_id']]=$e;
    $wishes=rows('SELECT nv.ho_so_id,nv.thu_tu,nv.truong_id,t.ten_truong,t.cap_hoc,ct.so_luong FROM nguyen_vong nv JOIN ho_so hs ON hs.id=nv.ho_so_id JOIN truong t ON t.id=nv.truong_id LEFT JOIN chi_tieu ct ON ct.dot_id=nv.dot_id AND ct.truong_id=nv.truong_id WHERE nv.dot_id=? AND hs.ky_thi_id=? ORDER BY nv.thu_tu',array($dot_id,$ky_id));
    foreach($wishes as $nv)$by_id[$nv['ho_so_id']]['nv'][$nv['thu_tu']]=$nv;
    $candidates=array();
    foreach($by_id as $c){
        $reasons=array();$total=(float)$c['diem_uu_tien']+(float)$c['diem_khu_vuc'];$complete=count($subjects)>0;$missing=array();$absent=array();$zero=array();$invalid=array();
        if(!in_array($c['trang_thai'],array('da_duyet','da_khoa')))$reasons[]='Hồ sơ chưa được duyệt hoặc đã bị từ chối';
        if(!$c['nv'])$reasons[]='Chưa đăng ký nguyện vọng trong đợt';
        $priority=1;foreach($c['nv'] as $n){if($n['thu_tu']!=$priority||$n['cap_hoc']!=='THPT'){$reasons[]='Nguyện vọng không hợp lệ';break;}$priority++;}
        if(!$subjects)$reasons[]='Kỳ thi chưa cấu hình môn thi';
        foreach($subjects as $m){
            $e=isset($c['scores'][$m['mon_id']])?$c['scores'][$m['mon_id']]:false;
            if($e && $e['vang_thi']){$absent[]=$m['ten_mon'];$complete=false;continue;}
            if(!$e||$e['diem']===null){$missing[]=$m['ten_mon'];$complete=false;continue;}
            if($e['diem']<0||$e['diem']>10||$m['he_so']<=0){$invalid[]=$m['ten_mon'];$complete=false;continue;}
            if((float)$e['diem']==0)$zero[]=$m['ten_mon'];
            $total+=(float)$e['diem']*(float)$m['he_so'];
        }
        if($missing)$reasons[]='Chưa có điểm: '.implode(', ',$missing);
        if($absent)$reasons[]='Vắng thi: '.implode(', ',$absent);
        if($zero)$reasons[]='Điểm 0: '.implode(', ',$zero);
        if($invalid)$reasons[]='Điểm hoặc hệ số không hợp lệ: '.implode(', ',$invalid);
        $c['tong']=$complete?round($total,2):null;$c['eligible']=!$reasons;$c['reason']=$reasons?implode('; ',$reasons):'Đủ điều kiện xét tuyển';
        $candidates[]=$c;
    }
    usort($candidates,'admission_compare');
    return array('subjects'=>$subjects,'candidates'=>$candidates);
}
function admission_table($source){
    $data=array();foreach($source['candidates'] as $c){
        $r=array('SBD'=>$c['so_bao_danh'],'Họ tên'=>$c['ho_ten']);
        foreach($source['subjects'] as $m)$r[$m['ten_mon'].' (×'.$m['he_so'].')']=admission_subject_score($c,$m);
        $r['Điểm ưu tiên KV']=number_format($c['diem_khu_vuc'],2,'.','');$r['Tổng điểm XT']=$c['tong']===null?null:number_format($c['tong'],2,'.','');
        for($i=1;$i<=3;$i++)$r['NV'.$i]=isset($c['nv'][$i])?$c['nv'][$i]['ten_truong']:null;
        $r['Điều kiện']=$c['reason'];$data[]=$r;
    }table_data($data);
}
function admission_result_rows($source,$dot_id,$has_results){
    $results=rows('SELECT k.*,t.ten_truong FROM ket_qua_xet_tuyen k LEFT JOIN truong t ON t.id=k.truong_trung_tuyen_id WHERE k.dot_id=?',array($dot_id));$by_id=array();foreach($results as $k)$by_id[$k['ho_so_id']]=$k;
    foreach($source['candidates'] as $c){
        $k=$has_results&&isset($by_id[$c['id']])?$by_id[$c['id']]:false;
        $status=$k?$k['trang_thai']:($c['eligible']?'cho_xet':'khong_du_dieu_kien');
        $nvs=array();$labels=array();foreach($c['nv'] as $priority=>$n){$nvs[]='nv'.$priority;$labels[]='NV'.$priority.': '.$n['ten_truong'];}
        $shown=$k&&$k['thu_tu_trung_tuyen']?'NV'.$k['thu_tu_trung_tuyen'].': '.$k['ten_truong']:implode(' | ',$labels);
        $filter_nv=$k&&$k['thu_tu_trung_tuyen']?'nv'.$k['thu_tu_trung_tuyen']:implode(' ',$nvs);
        $score=$k?$k['diem_xet_tuyen']:$c['tong'];
        echo '<tr data-nvs="'.h($filter_nv).'" data-status="'.h($status).'"><td>'.h($c['so_bao_danh']).'</td><td>'.h($c['ho_ten']).'</td>';
        foreach($source['subjects'] as $subject)echo '<td>'.h(admission_subject_score($c,$subject)).'</td>';
        echo '<td>'.($score===null?'Chưa đủ điểm':h(number_format($score,2,'.',''))).'</td><td>'.h($shown?$shown:'Chưa đăng ký NV').'</td><td><span class="badge '.($status==='trung_tuyen'?'badge-pass':'badge-wait').'">'.h(ui_status($status)).'</span><small style="display:block;margin-top:6px">'.h($k?$k['ghi_chu']:$c['reason']).'</small></td></tr>';
    }
}
