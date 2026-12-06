<?php
if(!isset($room_planning_page)||!$room_planning_page||!isset($planning_op)||$planning_op==='delete'||empty($planning_capture_started))return;
$planning_content=ob_get_clean();
if($planning_op==='view'){
    // Search is a read action and must remain available outside the disabled editor.
    if(preg_match('/<form method="get" class="invig-lookup".*?<\/form>/s',$planning_content,$lookup)){
        echo '<section class="location-card">'.$lookup[0].'</section>';
        $planning_content=str_replace($lookup[0],'',$planning_content);
    }
    echo '<fieldset class="planning-readonly" disabled aria-label="Thông tin chỉ xem">'.$planning_content.'</fieldset>';
}
else echo $planning_content;
