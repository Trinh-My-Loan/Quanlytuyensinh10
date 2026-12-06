<?php
if(!isset($page) || $page!=='dangkynguyenvong')exit;
$wish_initial=array();
for($i=1;$i<=3;$i++){
    $chosen=isset($_POST['nv'.$i])?value('nv'.$i):(isset($selected[$i])?$selected[$i]:'');
    if($chosen!=='')$wish_initial[]=(int)$chosen;
}
?>
<script>
var schools=<?php echo str_replace('</','<\/',json_encode($school_data)); ?>;
var nguyenVong=<?php echo json_encode($wish_initial); ?>;
var wishCanEdit=<?php echo $wish_can_edit?'true':'false'; ?>;
var wishHasSaved=<?php echo $selected?'true':'false'; ?>;
var wishPostFailed=<?php echo $error?'true':'false'; ?>;
</script><script src="../JS/nguyenvong.js"></script>
