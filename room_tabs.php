<?php
function room_tabs($active,$dot,$place=0,$room=0){
    if(!$room)return;
    if(!$room)return;
    $base=array('panel'=>'phong','dot_id'=>$dot);if($place)$base['dia_diem']=$place;$diagram=$base;$diagram['room_tab']='seating';if($room)$diagram['room_id']=$room;
    if($room){$base['room_id']=$room;$base['room_action']='view';}
    echo '<nav class="rd-page-tabs" aria-label="Chức năng phòng thi"><a href="trangchucanbo.php?'.h(http_build_query($base)).'"'.($active==='rooms'?' class="active" aria-current="page"':'').'><i class="fa-solid fa-door-open"></i> Phòng thi</a><a href="trangchucanbo.php?'.h(http_build_query($diagram)).'"'.($active==='seating'?' class="active" aria-current="page"':'').'><i class="fa-solid fa-table-cells"></i> Sơ đồ phòng thi</a></nav>';
}
