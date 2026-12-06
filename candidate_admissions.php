<?php
function candidate_admission_data($period,$search=''){
    $state=one("SELECT COUNT(*) AS total,SUM(CASE WHEN trang_thai='cho_xet' THEN 1 ELSE 0 END) AS pending,SUM(CASE WHEN da_cong_bo=1 THEN 1 ELSE 0 END) AS published FROM ket_qua_xet_tuyen WHERE dot_id=?",array($period['id']));
    // Publication is stored on result rows; the period may stay 'mo' after publishing.
    $public=$state&&(int)$state['total']>0&&(int)$state['pending']===0&&(int)$state['published']===(int)$state['total'];
    $waiting=$state&&(int)$state['total']>0&&(int)$state['pending']===0?'Chờ công bố':'Chờ xét tuyển';
    $exam=one('SELECT ten_ky_thi,nam_hoc,ngay_thi FROM ky_thi WHERE id=?',array($period['ky_thi_id']));
    $year=$exam&&preg_match('/^(\d{4})/',$exam['nam_hoc'],$match)?(int)$match[1]:0;
    $params=array($period['id']);
    $school_sql="SELECT t.id,t.ten_truong,ct.so_luong,ct.diem_chuan_nv1,ct.diem_chuan_nv2,ct.diem_chuan_nv3 FROM chi_tieu ct JOIN truong t ON t.id=ct.truong_id WHERE ct.dot_id=? AND t.cap_hoc='THPT'";
    if($search!==''){$school_sql.=' AND t.ten_truong LIKE ?';$params[]='%'.$search.'%';}
    $schools=rows($school_sql.' ORDER BY t.ten_truong,t.id',$params);
    $previous=array();
    if($year){
        $history=rows("SELECT ct.truong_id,ct.diem_chuan_nv1 FROM chi_tieu ct JOIN dot_tuyen_sinh dt ON dt.id=ct.dot_id JOIN ky_thi kt ON kt.id=dt.ky_thi_id WHERE LEFT(kt.nam_hoc,4)=? AND EXISTS (SELECT 1 FROM ket_qua_xet_tuyen k WHERE k.dot_id=dt.id AND k.da_cong_bo=1 AND k.trang_thai<>'cho_xet') AND NOT EXISTS (SELECT 1 FROM ket_qua_xet_tuyen k WHERE k.dot_id=dt.id AND (k.da_cong_bo<>1 OR k.trang_thai='cho_xet')) ORDER BY dt.id DESC",array((string)($year-1)));
        foreach($history as $row)if(!array_key_exists($row['truong_id'],$previous))$previous[$row['truong_id']]=$row['diem_chuan_nv1'];
    }
    return array('public'=>$public,'waiting'=>$waiting,'exam'=>$exam,'year'=>$year,'schools'=>$schools,'previous'=>$previous,'settings'=>period_configuration($period['id']));
}
function candidate_admission_cutoff($value,$data){
    if(!$data['public'])return $data['waiting'];
    return $value===null?'Chưa cập nhật':number_format((float)$value,2,'.','');
}
function candidate_school_reference($school_id,$period,$admission){
    $school=one("SELECT * FROM truong WHERE id=? AND cap_hoc='THPT'",array($school_id));
    if(!$school)return false;
    $records=rows("SELECT dt.id AS dot_id,kt.nam_hoc,ct.so_luong,ct.diem_chuan_nv1,r.total,r.pending,r.published,r.accepted FROM chi_tieu ct JOIN dot_tuyen_sinh dt ON dt.id=ct.dot_id JOIN ky_thi kt ON kt.id=dt.ky_thi_id LEFT JOIN (SELECT dot_id,COUNT(*) AS total,SUM(CASE WHEN trang_thai='cho_xet' THEN 1 ELSE 0 END) AS pending,SUM(CASE WHEN da_cong_bo=1 THEN 1 ELSE 0 END) AS published,SUM(CASE WHEN trang_thai='trung_tuyen' AND truong_trung_tuyen_id=? THEN 1 ELSE 0 END) AS accepted FROM ket_qua_xet_tuyen GROUP BY dot_id) r ON r.dot_id=dt.id WHERE ct.truong_id=? ORDER BY dt.id DESC",array($school_id,$school_id));
    $year=$admission['year'];$by_year=array();$current=null;
    foreach($records as $record){
        $record['public']=(int)$record['total']>0&&(int)$record['pending']===0&&(int)$record['published']===(int)$record['total'];
        if((int)$record['dot_id']===(int)$period['id']){$current=$record;continue;}
        if(!preg_match('/^(\d{4})/',$record['nam_hoc'],$match))continue;
        $record_year=(int)$match[1];
        if($record_year>=$year)continue;
        // For earlier years prefer the most recent published period over drafts.
        if(!isset($by_year[$record_year])||(!$by_year[$record_year]['public']&&$record['public']))$by_year[$record_year]=$record;
    }
    if($year&&!isset($by_year[$year-1]))$by_year[$year-1]=array('nam_hoc'=>($year-1).'-'.$year,'public'=>false,'so_luong'=>null,'diem_chuan_nv1'=>null,'accepted'=>null);
    $by_year[$year]=$current?$current:array('nam_hoc'=>$admission['exam']?$admission['exam']['nam_hoc']:'Năm hiện tại','public'=>false,'so_luong'=>null,'diem_chuan_nv1'=>null,'accepted'=>null);
    ksort($by_year);
    return array('school'=>$school,'years'=>$by_year);
}
