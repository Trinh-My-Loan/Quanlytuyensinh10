<?php
// Tái sử dụng các thành phần dữ liệu bên trong bố cục HTML gốc.
if (!isset($page)) exit;
require_once dirname(__FILE__).'/khuvuc_ui.php';
ob_start();
require dirname(__FILE__).'/view.php';
$ui_rendered=ob_get_clean();
preg_match_all('/<section>(.*?)<\/section>/s',$ui_rendered,$ui_matches);
$ui_sections=$ui_matches[1];
function ui_part($heading, $title = false) {
    global $ui_sections;
    foreach ($ui_sections as $section) {
        if (strpos($section,'<h2>'.$heading.'</h2>')!==false) {
            global $page;
            if($page==='trangchucanbo' && isset($_GET['panel'])) $section=preg_replace('/(<form method="get"[^>]*>)/','$1<input type="hidden" name="panel" value="'.h($_GET['panel']).'">',$section);
            echo '<div class="data-content">'.($title?$section:str_replace('<h2>'.$heading.'</h2>','',$section)).'</div>';return;
        }
    }
}
function ui_messages() {
    global $notice,$error;
    if ($notice) echo '<div class="ui-message success" role="status">'.h($notice).'</div>';
    if ($error) echo '<div class="ui-message error" role="alert">'.h($error).'</div>';
}
function ui_import_preview() {
    global $page,$error,$account;
    if($error)return;
    $preview=isset($_SESSION['pending_import'])?$_SESSION['pending_import']:(isset($_SESSION['import_preview'])?$_SESSION['import_preview']:false);
    if(!$preview || $preview['page']!==$page)return;
    if(!isset($preview['user_id']) || $preview['user_id']!=$account['id'])return;
    foreach($preview['rows'] as $row)if(!preg_match('/^[0-9]{4}$/',$row['Số phách'])){
        unset($_SESSION['pending_import'],$_SESSION['import_preview']);
        echo '<p class="ui-message error">Số phách đã được đổi định dạng. Vui lòng tải mẫu mới và kiểm tra file lại.</p>';return;
    }
    $checked=isset($preview['stage'])&&$preview['stage']==='checked';
    echo '<div class="ui-detail" id="importPreview" data-stage="'.($checked?'checked':'saved').'" role="region" aria-labelledby="importPreviewTitle"><h3 id="importPreviewTitle" style="color:#0b438c;font-size:15px;margin-bottom:10px">'.($checked?'Kết quả kiểm tra — chưa lưu điểm':'Danh sách điểm đã lưu thành công').'</h3>';
    echo '<p class="ui-status">'.count($preview['rows']).' bài thi · '.h($preview['file']).' · '.h($preview['time']).'</p><div class="data-content">';
    if(isset($preview['total']))echo '<p><strong>'.(int)$preview['filled'].'/'.(int)$preview['total'].' bài có điểm trong file</strong></p>';
    if(!empty($preview['missing']))echo '<div class="ui-message error" role="alert">Thiếu '.count($preview['missing']).' bài trong file: <strong>'.h(implode(', ',$preview['missing'])).'</strong>. '.($checked?'Nếu nhấn Lưu, chỉ '.$preview['filled'].' bài có điểm sẽ được lưu.':'Chỉ các bài có điểm trong file đã được lưu.').' Những bài thiếu không bị thay đổi điểm trong database.</div>';
    table_data($preview['rows']);echo '</div>';
    if(!$checked){
        $exam_id=isset($preview['ky_thi_id'])?$preview['ky_thi_id']:0;
        if(!$exam_id && !empty($preview['rows'][0]['Túi bài thi'])){
            $context=one('SELECT dd.ky_thi_id FROM tui_bai_thi t JOIN phong_thi p ON p.id=t.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id WHERE t.ma_tui=?',array($preview['rows'][0]['Túi bài thi']));
            if($context)$exam_id=$context['ky_thi_id'];
        }
        $periods=rows('SELECT id,ten_dot FROM dot_tuyen_sinh WHERE ky_thi_id=? ORDER BY id',array($exam_id));
        foreach($periods as $period){
            echo '<p class="ui-message success">Điểm đã lưu thuộc đợt: <strong>'.h($period['ten_dot']).'</strong>. ';
            if(allowed(array('canbo','admin')))echo '<a href="xt.php?dot_id='.(int)$period['id'].'&amp;tab=0">Xem điểm trong bảng tổng hợp xét tuyển</a>';
            else echo 'Cán bộ chọn đúng đợt này trên trang Xét tuyển để xem điểm.';
            echo '</p>';
        }
    }
    if($checked){start_form('save_import_scores');echo '<input type="hidden" name="import_token" value="'.h($preview['token']).'"><button type="submit" class="ui-submit" id="saveImportScores">Lưu điểm vào túi</button></form>';}
    echo '</div>';
}
function ui_links() {
    global $account,$staff,$markers,$page;
    echo '<div class="ui-links"><a href="index.php">Trang chủ</a>';
    if (allowed($staff)) echo '<a href="trangchucanbo.php">Cán bộ</a><a href="xt.php?tab=0">Xét tuyển</a>';
    if (allowed($markers)) {
        if (!in_array($page,array('trangchucanbo','xt'))) echo '<a href="nhapdiem.php">Nhập điểm</a>';
        echo '<a href="trangchuthuky.php">Thư ký</a>';
        if (!in_array($page,array('trangchucanbo','xt'))) echo '<a href="demo_quan_ly_phach.php">Quản lý phách</a>';
    }
    if ($account) {start_form('logout');echo '<button type="submit">Đăng xuất</button></form>';}echo '</div>';
}
function ui_options($data,$selected,$blank=true) {
    if($blank)echo '<option value="">Chọn...</option>';
    foreach($data as $r)echo '<option value="'.h($r['id']).'"'.((string)$selected===(string)$r['id']?' selected':'').'>'.h($r['ten']).'</option>';
}
function ui_end() {
    echo '<script src="../JS/giaodien.js"></script>';
}
function ui_status($status){
    $labels=array('mo'=>'Đang nhận hồ sơ','khoa'=>'Đã khóa đợt','da_xet'=>'Đã xét tuyển','cong_bo'=>'Đã công bố','nhap'=>'Hồ sơ nháp','da_nop'=>'Đã nộp','da_duyet'=>'Đã duyệt','da_khoa'=>'Đã khóa','tu_choi'=>'Từ chối','trung_tuyen'=>'Đã trúng tuyển','cho_xet'=>'Đang chờ xét','khong_trung_tuyen'=>'Không trúng tuyển','khong_du_dieu_kien'=>'Không đủ điều kiện','chua_cap'=>'Chưa cấp','da_cap'=>'Đã cấp','da_huy'=>'Đã hủy','dang_cham'=>'Đang chấm','da_cham'=>'Đã chấm');
    return isset($labels[$status])?$labels[$status]:$status;
}
