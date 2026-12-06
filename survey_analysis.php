<?php
// Survey counts and simulation share the exact same selected population.
function survey_analysis($source,$school,$population,$threshold,$capacity){
    $invalid=!is_numeric($threshold)||$threshold<0||$threshold>999||($capacity!==''&&(!ctype_digit((string)$capacity)||$capacity>100000));
    $result=array('invalid'=>$invalid,'registered'=>0,'missing'=>0,'excluded'=>0,'below_threshold'=>0,'scope'=>array(),'scores'=>array(),'eligible'=>0,'passed'=>array(),'selected'=>array());
    foreach($source['candidates'] as $c){
        if($school!==''){$match=false;foreach($c['nv'] as $nv)if((string)$nv['truong_id']===(string)$school)$match=true;if(!$match)continue;}
        $result['registered']++;if($c['tong']===null)$result['missing']++;
        if(($population==='co_diem'&&$c['tong']===null)||($population==='du_dieu_kien'&&!$c['eligible'])){$result['excluded']++;continue;}
        $result['scope'][]=$c;if($c['eligible'])$result['eligible']++;
        if($c['tong']===null)continue;$result['scores'][]=(float)$c['tong'];
        if(is_numeric($threshold)&&(float)$c['tong']<(float)$threshold)$result['below_threshold']++;
        if(!$invalid&&$c['eligible']&&(float)$c['tong']>=(float)$threshold)$result['passed'][]=$c;
    }
    usort($result['passed'],'admission_compare');
    if(!$invalid)$result['selected']=$capacity===''?$result['passed']:array_slice($result['passed'],0,(int)$capacity);
    $result['not_selected']=count($result['scope'])-count($result['selected']);
    $result['not_selected']=count($result['scope'])-count($result['selected']);
    return $result;
}
