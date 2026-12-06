<?php
require dirname(__FILE__).'/../xettuyen_data.php';
require dirname(__FILE__).'/../survey_analysis.php';
function survey_assert($value,$message){if(!$value)throw new Exception($message);}
function survey_fixture($id,$score,$eligible,$school){return array('id'=>$id,'tong'=>$score,'eligible'=>$eligible,'nv'=>array(1=>array('truong_id'=>$school)));}
$source=array('candidates'=>array(survey_fixture(3,22,true,1),survey_fixture(4,27,true,1),survey_fixture(2,22,true,1),survey_fixture(5,0,false,1),survey_fixture(6,null,false,1),survey_fixture(1,30,true,2)));
$zero=survey_analysis($source,'1','co_diem','20','0');
survey_assert($zero['below_threshold']===1,'Below-threshold count includes zero scores but excludes missing scores.');
survey_assert($zero['registered']===5&&$zero['missing']===1&&count($zero['scope'])===4,'Registered and missing counts must be independent of population filter.');
survey_assert(count($zero['passed'])===3&&count($zero['selected'])===0,'Capacity zero must select no candidates.');
survey_assert($zero['not_selected']===4,'No selected candidates means every candidate in the survey population is unsuccessful.');
survey_assert(in_array(0.0,$zero['scores'],true),'Score zero must remain in real score distribution.');
$limited=survey_analysis($source,'1','co_diem','20','2');survey_assert($limited['selected'][0]['id']===4&&$limited['selected'][1]['id']===2,'Selection must sort scores descending and use deterministic tie order.');
survey_assert($limited['not_selected']===2,'Unsuccessful count must include below-threshold and over-capacity candidates.');
$all=survey_analysis($source,'1','tat_ca','20','');survey_assert(count($all['scope'])===5&&count($all['selected'])===3,'Blank capacity is unlimited; missing scores do not qualify.');
$eligible=survey_analysis($source,'1','du_dieu_kien','23','');survey_assert(count($eligible['scope'])===3&&count($eligible['selected'])===1,'Eligibility and threshold must both apply.');
survey_assert($eligible['below_threshold']===2,'Below-threshold count must respect population and threshold.');
$boundary=survey_analysis($source,'1','tat_ca','22','1');survey_assert($boundary['below_threshold']===1,'Scores exactly at threshold must not be counted below it; capacity must not affect the count.');
$empty=survey_analysis($source,'999','co_diem','20','');survey_assert($empty['registered']===0&&!$empty['selected'],'School filter must not leak other schools.');
$invalid=survey_analysis($source,'1','co_diem','20','-1');survey_assert($invalid['invalid']&&!$invalid['selected'],'Negative capacity must be rejected.');
echo "PASS survey scope, missing/zero scores, capacity 0/blank/limited, threshold, tie order and school filtering.\n";
