<?php
// Khảo sát và mô phỏng chỉ đọc nguồn đã lưu; không ghi kết quả xét tuyển.
function survey_render($source,$dt){
    $school=isset($_GET['survey_school'])?(string)$_GET['survey_school']:'';
    $population=isset($_GET['survey_population'])?$_GET['survey_population']:'co_diem';
    if(!in_array($population,array('co_diem','du_dieu_kien','tat_ca')))$population='co_diem';
    $threshold=isset($_GET['survey_threshold'])?$_GET['survey_threshold']:'20';
    $capacity=isset($_GET['survey_capacity'])?$_GET['survey_capacity']:'';
    require_once dirname(__FILE__).'/survey_analysis.php';
    $analysis=survey_analysis($source,$school,$population,$threshold,$capacity);
    $invalid=$analysis['invalid'];$scope=$analysis['scope'];$missing=$analysis['missing'];$eligible=$analysis['eligible'];$scores=array();foreach($analysis['selected'] as $selected_candidate)$scores[]=(float)$selected_candidate['tong'];$passed=$analysis['passed'];
    $quotas=rows('SELECT t.id,t.ten_truong AS ten,ct.so_luong FROM chi_tieu ct JOIN truong t ON t.id=ct.truong_id WHERE ct.dot_id=?',array($dt['id']));
    sort($scores,SORT_NUMERIC);$n=count($scores);$mean=$n?array_sum($scores)/$n:0;$median=$n?($n%2?$scores[(int)floor($n/2)]:($scores[$n/2-1]+$scores[$n/2])/2):0;
    $variance=0;$freq=array();foreach($scores as $x){$variance+=pow($x-$mean,2);$key=number_format($x,2,'.','');if(!isset($freq[$key]))$freq[$key]=0;$freq[$key]++;}
    $max_freq=$freq?max($freq):0;$modes=array();foreach($freq as $key=>$v)if($v===$max_freq)$modes[]=$key;
    $bins=array(0,0,0,0,0);foreach($scores as $x){$j=$x<15?0:($x<20?1:($x<25?2:($x<30?3:4)));$bins[$j]++;}
    $labels=array('<15','15–<20','20–<25','25–<30','≥30');$peak=max(1,max($bins));
    echo '<div class="data-content" id="surveyPanel"><form method="get" class="grid"><input type="hidden" name="dot_id" value="'.(int)$dt['id'].'"><input type="hidden" name="tab" value="1"><input type="hidden" name="survey_open" value="1">';
    select_rows('Phạm vi khảo sát','survey_population',array(array('id'=>'co_diem','ten'=>'Tất cả hồ sơ đã đủ điểm'),array('id'=>'du_dieu_kien','ten'=>'Chỉ hồ sơ đủ điều kiện xét tuyển'),array('id'=>'tat_ca','ten'=>'Tất cả hồ sơ (kể cả thiếu điểm)')),$population,false);
    select_rows('Trường đăng ký trong NV1–NV3','survey_school',$quotas,$school);
    field('Ngưỡng điểm mô phỏng','survey_threshold',$threshold,'number','min="0" max="999" step="0.01" required');
    field('Chỉ tiêu mô phỏng (để trống: không giới hạn)','survey_capacity',$capacity,'number','min="0" max="100000" step="1"');
    echo '<div style="align-self:end;margin-bottom:12px"><button>Khảo sát & mô phỏng</button></div></form>';
    if($invalid)echo '<p class="ui-message error">Ngưỡng điểm hoặc chỉ tiêu mô phỏng không hợp lệ.</p>';
    if(!$invalid){
        $selected_count=count($analysis['selected']);$passed_count=count($passed);
        echo '<p id="surveySelectedResult" role="status" style="padding:18px;border:1px solid var(--theme-border);border-radius:10px;background:var(--theme-accent-soft);font-size:17px"><strong>Kết quả: '.$selected_count.' hồ sơ trúng tuyển mô phỏng</strong></p>';
        echo '<div class="stats-grid-3" id="surveySimulationStats" data-passed="'.$passed_count.'" data-selected="'.$selected_count.'"><div class="stat-box"><span>Trúng tuyển mô phỏng'.($capacity!==''?' / chỉ tiêu '.h($capacity):' (không giới hạn)').'</span><h3>'.$selected_count.'</h3></div><div class="stat-box"><span>Chỉ tiêu mô phỏng</span><h3>'.($capacity!==''?h($capacity):'Không giới hạn').'</h3></div><div class="stat-box"><span title="Hồ sơ trong phạm vi khảo sát không được chọn trong mô phỏng">Hồ sơ không trúng tuyển</span><h3 id="surveyNotSelected">'.$analysis['not_selected'].'</h3></div></div>';
    }
    echo '<div class="chart-container" id="surveyResultChart" data-count="'.$n.'"><strong>Phổ điểm trúng tuyển mô phỏng · '.$n.' hồ sơ được chọn</strong><div class="survey-bars">';
    foreach($bins as $i=>$v){$height=$v?max(12,round($v/$peak*150)):0;echo '<div class="survey-col"><span>'.$v.' ('.($n?number_format($v/$n*100,1):'0').'%)</span><div class="survey-track"><div class="survey-bar" style="height:'.$height.'px" title="'.h($labels[$i]).': '.$v.' hồ sơ"></div></div><small>'.h($labels[$i]).' điểm</small></div>';}
    echo '</div></div><div class="stats-grid-3" id="surveyResultStats">';
    $stats=array('Hồ sơ trúng tuyển mô phỏng'=>$n,'Điểm trung bình'=>$n?number_format($mean,2):'—','Trung vị'=>$n?number_format($median,2):'—','Độ lệch chuẩn'=>$n?number_format(sqrt($variance/$n),2):'—','Điểm thấp nhất'=>$n?number_format(min($scores),2):'—','Điểm cao nhất'=>$n?number_format(max($scores),2):'—','Điểm phổ biến nhất'=>$n?implode(', ',$modes):'—');
    foreach($stats as $label=>$v)echo '<div class="stat-box"><span>'.h($label).'</span><h3>'.h($v).'</h3></div>';
    echo '</div>';
    echo '</div>';
}
