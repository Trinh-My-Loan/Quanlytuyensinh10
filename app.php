<?php
// Dùng cú pháp tương thích PHP 5.2 của WAMP hiện tại.
if (session_id() === '') session_start();
require_once dirname(__FILE__).'/password_security.php';
require_once dirname(__FILE__).'/secure_urls.php';
secure_urls_bootstrap();
require_once dirname(__FILE__).'/portal_footer.php';
portal_footer_bootstrap();
header('Content-Type: text/html; charset=UTF-8');
header('Cache-Control: no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: Thu, 01 Jan 1970 00:00:00 GMT');
date_default_timezone_set('Asia/Ho_Chi_Minh');
require_once dirname(__FILE__) . '/db.php';
require_once dirname(__FILE__).'/marking_council.php';
require_once dirname(__FILE__).'/marking_council_appeals.php';
require_once dirname(__FILE__) . '/periods_config.php';
require_once dirname(__FILE__).'/candidate_schools.php';
if (getenv('QL_DATABASE_NAME') === 'ql_tuyensinh10_integration') header('X-Test-Database: ql_tuyensinh10_integration');
function h($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
require_once dirname(__FILE__).'/account_menu.php';
// Explicit CSV escape avoids PHP 8.4 deprecations; retain legacy WAMP support.
function score_csv_write($stream, $fields) {
    if (version_compare(PHP_VERSION, '5.5.4', '>=')) return fputcsv($stream, $fields, ',', '"', '\\');
    return fputcsv($stream, $fields, ',', '"');
}
function score_csv_read($stream, $delimiter) {
    if (version_compare(PHP_VERSION, '5.3.0', '>=')) return fgetcsv($stream, 4096, $delimiter, '"', '\\');
    return fgetcsv($stream, 4096, $delimiter, '"');
}
function rows($sql, $params = array()) {
    global $conn;
    $s = $conn->prepare($sql); $s->execute($params); return $s->fetchAll(PDO::FETCH_ASSOC);
}
function one($sql, $params = array()) { $r = rows($sql, $params); return $r ? $r[0] : false; }
function run_sql($sql, $params = array()) {
    global $conn; $s = $conn->prepare($sql); $s->execute($params); return $s;
}
function need($condition, $message) { if (!$condition) throw new Exception($message); }
function invalidate_admission($ky_id){
    global $admission_invalidated;
    $s=run_sql('DELETE k FROM ket_qua_xet_tuyen k JOIN dot_tuyen_sinh dt ON dt.id=k.dot_id WHERE dt.ky_thi_id=?',array($ky_id));
    if($s->rowCount()>0)$admission_invalidated=true;
}
require_once dirname(__FILE__).'/candidate_timing.php';
function wish_block_reason($dot,$status) {
    if(!$dot)return 'Chưa có đợt tuyển sinh phù hợp với hồ sơ.';
    if(in_array($status,array('da_khoa','tu_choi')))return 'Hồ sơ '.($status==='da_khoa'?'đã khóa':'bị từ chối').'. Vui lòng liên hệ cán bộ tuyển sinh.';
    return candidate_window_reason($dot,'wishes');
}
function value($key, $default = '') { return isset($_POST[$key]) ? trim((string)$_POST[$key]) : $default; }
function allowed($roles) { global $account; return $account && in_array($account['role'], $roles); }
function csrf_field() { echo '<input type="hidden" name="csrf" value="'.h($_SESSION['csrf']).'">'; }
function start_form($action) {
    echo '<form method="post">'; csrf_field();
    echo '<input type="hidden" name="action" value="'.h($action).'">';
}
function field($label, $name, $value, $type = 'text', $extra = '') {
    echo '<label>'.h($label).'<input type="'.h($type).'" name="'.h($name).'" value="'.h($value).'" '.$extra.'></label>';
}
function table_data($data) {
    if (!$data) { echo '<p class="muted">Không tìm thấy dữ liệu tương ứng.</p>'; return; }
    echo '<div class="scroll"><table><thead><tr>';
    foreach ($data[0] as $k=>$v) echo '<th>'.h($k).'</th>';
    echo '</tr></thead><tbody>';
    foreach ($data as $r) { echo '<tr>'; foreach ($r as $v) echo '<td>'.($v === null ? '—' : h($v)).'</td>'; echo '</tr>'; }
    echo '</tbody></table></div>';
}
function select_rows($label, $name, $data, $selected, $blank = true) {
    echo '<label>'.h($label).'<select name="'.h($name).'">';
    if ($blank) echo '<option value="">Chọn...</option>';
    foreach ($data as $r) echo '<option value="'.h($r['id']).'"'.((string)$selected === (string)$r['id'] ? ' selected' : '').'>'.h($r['ten']).'</option>';
    echo '</select></label>';
}
function score_validate($exam, $score) {
    need($exam && !$exam['vang_thi'] && $exam['trang_thai_phach']==='da_cap', 'Bài thi vắng hoặc chưa có phách hợp lệ.');
    need(is_numeric($score) && $score>=0 && $score<=10 && abs($score*4-round($score*4))<0.00001, 'Điểm phải từ 0–10, bước 0.25.');
    $state = one('SELECT trang_thai FROM dot_tuyen_sinh WHERE ky_thi_id=? AND trang_thai IN (\'da_xet\',\'cong_bo\') FOR UPDATE',array($exam['ky_thi_id']));
    need(!$state, 'Đợt đã xét tuyển hoặc công bố. Mở lại đợt trước khi sửa điểm.');
}
function score_save($exam, $score, $note, $source = 'thu_cong') {
    global $account;
    score_validate($exam,$score);
    run_sql('INSERT INTO diem_thi (bai_thi_id,diem,nguoi_nhap,nguon,ghi_chu,cap_nhat_luc) VALUES (?,?,?,?,?,NOW()) ON DUPLICATE KEY UPDATE diem=VALUES(diem),nguoi_nhap=VALUES(nguoi_nhap),nguon=VALUES(nguon),ghi_chu=VALUES(ghi_chu),cap_nhat_luc=NOW()',array($exam['id'],$score,$account['id'],$source,$note));
    run_sql('UPDATE tui_bai_thi SET trang_thai=\'dang_cham\' WHERE id=?',array($exam['tui_id']));
    marking_council_invalidate_score($exam['id']);
    invalidate_admission($exam['ky_thi_id']);
}

require_once dirname(__FILE__).'/admission_priority.php';
require_once dirname(__FILE__).'/xettuyen_data.php';
require_once dirname(__FILE__).'/phach.php';
$page = basename($_SERVER['SCRIPT_NAME'], '.php');
$public = $page === 'index';
$account = isset($_SESSION['user_id']) ? one('SELECT id,username,hoten,role FROM users WHERE id=?',array($_SESSION['user_id'])) : false;
$council_actor=$account&&marking_council_account($account['id']);
if($council_actor&&in_array($page,array('trangchuthuky','nhapdiem','demo_quan_ly_phach'))){$council_query=$_GET;if($page==='demo_quan_ly_phach')$council_query['tab']=2;if($page==='nhapdiem')$council_query['tab']=3;header('Location: hoidongchamthi.php'.($council_query?'?'.http_build_query($council_query):''));exit;}
if($account&&$account['role']==='thuky'&&!$council_actor&&$page==='demo_quan_ly_phach'){header('Location: trangchuthuky.php');exit;}
if($page==='hoidongchamthi'&&$account&&!$council_actor){header('HTTP/1.1 403 Forbidden');exit('Tài khoản không có quyền Hội đồng chấm thi.');}
if($page==='trangchuthuky'&&(!$account||$account['role']!=='thuky')){
    header('Location: dangnhap.php?required_role=thuky');exit;
}
if (!$public && !$account) { header('Location: dangnhap.php'); exit; }
$staff = array('canbo','admin'); $markers = array('canbo','thuky','admin');
$access = array('dangkynguyenvong'=>array('thisinh'),'demo_quan_ly_phach'=>$markers,'nhapdiem'=>$markers,'trangchuthuky'=>array('thuky'),'trangchucanbo'=>$staff,'xt'=>$staff);
$access['congboketqua']=$staff;
if (isset($access[$page]) && !allowed($access[$page])) {
    header('HTTP/1.1 403 Forbidden');
    $home_pages=array('thisinh'=>'dangkynguyenvong.php','thuky'=>'trangchuthuky.php','canbo'=>'trangchucanbo.php','admin'=>'demo_quan_ly_phach.php');
    $home=isset($home_pages[$account['role']])?$home_pages[$account['role']]:'index.php';
    echo '<!DOCTYPE html><html lang="vi"><head><meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Không có quyền truy cập</title></head><body style="font-family:Arial,sans-serif;background:#f1f5f9;color:#16365c;padding:32px"><main style="max-width:640px;margin:auto;background:white;padding:28px;border-radius:12px"><h1>Không có quyền truy cập</h1><p>Bạn đang đăng nhập bằng tài khoản <strong>'.h($account['username']).'</strong> ('.h($account['hoten']).'). Tài khoản này không có quyền sử dụng chức năng đang mở.</p><p>Các tab trong cùng trình duyệt dùng chung phiên đăng nhập. Nếu bạn vừa đăng nhập tài khoản khác ở tab khác, hãy đăng nhập lại tài khoản có quyền phù hợp.</p>';
    if($page==='xt')echo '<p>Chức năng xét tuyển dành cho cán bộ hoặc quản trị viên.</p>';
    echo '<p><a href="'.h($home).'">Về trang của tài khoản</a> · <a href="dangnhap.php">Đăng nhập tài khoản khác</a></p></main></body></html>';
    exit;
}
$actor_pages=array('coithi'=>'trangchucoithi','chamthi'=>'trangchuchamthi');
if($page==='taikhoan'){require dirname(__FILE__).'/account_settings.php';exit;}
if($account&&isset($actor_pages[$account['role']])){
    if($page!==$actor_pages[$account['role']]){header('Location: '.$actor_pages[$account['role']].'.php');exit;}
    require dirname(__FILE__).'/staff_actor_portal.php';exit;
}
if(in_array($page,array('trangchucoithi','trangchuchamthi'))){header('HTTP/1.1 403 Forbidden');exit('Không có quyền truy cập.');}
require_once dirname(__FILE__).'/staff_period_context.php';
if($page==='trangchucanbo'&&$_SERVER['REQUEST_METHOD']==='GET'&&isset($_GET['panel'])&&$_GET['panel']==='hoidong'){
    $removed_period=isset($_GET['dot_id'])&&ctype_digit((string)$_GET['dot_id'])?'&dot_id='.(int)$_GET['dot_id']:'';
    header('Location: trangchucanbo.php?panel=workspace'.$removed_period);exit;
}
if($page==='trangchucanbo'&&isset($_GET['council_download'])){header('HTTP/1.1 410 Gone');echo 'Chức năng Hội đồng tuyển sinh đã được gỡ bỏ.';exit;}
try{sp_bootstrap();}catch(Exception $context_error){if(PHP_SAPI==='cli')throw $context_error;$_SESSION['notice']=$context_error->getMessage();header('Location: trangchucanbo.php');exit;}
if($page==='trangchucanbo'&&isset($_GET['panel'])&&in_array($_GET['panel'],array('diadiem','sbd','phong'))){require_once dirname(__FILE__).'/location_roster.php';lr_schema();}
if($page==='trangchucanbo'&&isset($_GET['panel'])&&$_GET['panel']==='thoigian'){require_once dirname(__FILE__).'/workflow_time.php';wt_schema();}
if(in_array($page,array('trangchuthuky','hoidongchamthi'))){require_once dirname(__FILE__).'/marking_matching.php';mm_schema();}
if(in_array($page,array('trangchuthuky','hoidongchamthi'))){
    require_once dirname(__FILE__).'/secretary_workflow.php';
    secretary_workflow_bootstrap();
    if($page==='hoidongchamthi'&&isset($_GET['appeal_count'])){header('Content-Type: application/json; charset=UTF-8');echo json_encode(array('pending'=>council_appeal_pending_count(),'revision'=>council_appeal_revision()));exit;}
    if(isset($_GET['secretary_download'])&&$_GET['secretary_download']==='scores_excel'){
        try{require_once dirname(__FILE__).'/secretary_score_excel.php';secretary_download_score_excel();}
        catch(Exception $download_error){header('HTTP/1.1 400 Bad Request');echo h($download_error->getMessage());exit;}
    }
}
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = sha1(uniqid(mt_rand(),true));
$notice = isset($_SESSION['notice']) ? $_SESSION['notice'] : ''; unset($_SESSION['notice']);
$error = '';
if($page==='trangchucanbo'){
    if(isset($_GET['school_download'])){try{require_once dirname(__FILE__).'/school_dashboard.php';sh_export($_GET['school_download']==='template');}catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());exit;}}
    if(isset($_GET['sbd_download'])){try{require_once dirname(__FILE__).'/sbd_dashboard.php';sb_export();}catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());exit;}}
    if(isset($_GET['quota_download'])){try{require_once dirname(__FILE__).'/quota_dashboard.php';qd_export();}catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());exit;}}
    if(isset($_GET['council_download'])){try{require_once dirname(__FILE__).'/staff_management.php';require_once dirname(__FILE__).'/council_overview.php';co_export();}catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());exit;}}
    if(isset($_GET['location_download'])){try{require_once dirname(__FILE__).'/location_dashboard.php';ld_export();}catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());exit;}}
    require_once dirname(__FILE__).'/staff_management.php';
    if(isset($_GET['room_download'])){
        try{require_once dirname(__FILE__).'/room_dashboard.php';rd_export();}
        catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());exit;}
    }
    require_once dirname(__FILE__).'/profile_management.php';
    if(isset($_GET['candidate_template'])){
        require_once dirname(__FILE__).'/candidate_import.php';
        try{ci_template();}catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());exit;}
    }
    if(isset($_GET['profile_download'])){
        try{need(allowed($staff),'Không có quyền xuất hồ sơ.');pr_export(pr_context());}
        catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());exit;}
    }
    if(isset($_GET['staff_download'])){
        try{need(allowed($staff)&&staff_schema_ready(),'Không có quyền hoặc chưa cài đặt dữ liệu cán bộ.');if(in_array($_GET['staff_download'],array('all','csv_template','coi_thi','cham_thi'))){require_once dirname(__FILE__).'/staff_csv.php';staff_csv_download($_GET['staff_download']);}require_once dirname(__FILE__).'/staff_excel.php';staff_excel_download($_GET['staff_download']==='template');}
        catch(Exception $e){header('HTTP/1.1 400 Bad Request');echo h($e->getMessage());exit;}
    }
}
if (isset($_GET['lookup_scores'])) {
    header('Content-Type: application/json; charset=utf-8');
    if (!allowed($markers)) { header('HTTP/1.1 403 Forbidden'); echo json_encode(array('error'=>'Không có quyền tra cứu điểm.'));exit; }
    $identifier=trim($_GET['lookup_scores']);
    $candidate=one('SELECT hs.id,hs.so_bao_danh,ts.ho_ten FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE hs.ky_thi_id=? AND (hs.so_bao_danh=? OR ts.so_dinh_danh=? OR ts.ma_hoc_sinh=?)',array(isset($_GET['ky_thi'])?$_GET['ky_thi']:1,$identifier,$identifier,$identifier));
    if ($candidate) $candidate['bai_thi']=rows('SELECT b.mon_id,b.vang_thi,b.trang_thai_phach,d.diem FROM bai_thi b LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE b.ho_so_id=?',array($candidate['id']));
    echo json_encode($candidate);exit;
}
if (isset($_GET['download']) && $_GET['download']==='scores') {
    if (!allowed($markers)) { header('HTTP/1.1 403 Forbidden'); exit('Không có quyền tải file điểm.'); }
    $bag=one('SELECT * FROM tui_bai_thi WHERE id=?',array(isset($_GET['tui'])?$_GET['tui']:0));
    if (!$bag) { header('HTTP/1.1 404 Not Found'); exit('Chọn túi bài thi trước khi tải.'); }
    if(in_array($page,array('trangchuthuky','hoidongchamthi'))){try{secretary_bag($bag['id']);}catch(Exception $e){header('HTTP/1.1 403 Forbidden');exit(h($e->getMessage()));}}
    $export_rows=rows('SELECT b.so_phach,d.diem FROM bai_thi b LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE b.tui_id=? AND b.vang_thi=0 AND b.trang_thai_phach=\'da_cap\' AND b.so_phach IS NOT NULL ORDER BY b.id',array($bag['id']));
    if (!$export_rows) { header('HTTP/1.1 409 Conflict'); exit('Túi chưa có bài thi được cấp phách. Vui lòng cấp phách hoặc chọn túi TUI-DEMO theo môn để nhập điểm.'); }
    header('Content-Type: text/csv; charset=UTF-8');
    header('Content-Disposition: attachment; filename="diem-'.preg_replace('/[^A-Za-z0-9_-]/','',$bag['ma_tui']).'.csv"');
    echo "\xEF\xBB\xBF";
    $out=fopen('php://output','w');score_csv_write($out,array('SoPhach','Diem'));
    foreach($export_rows as $r) score_csv_write($out,array($r['so_phach'],$r['diem']));
    fclose($out);exit;
}
require_once dirname(__FILE__).'/publication.php';pub_sync();
if ($_SERVER['REQUEST_METHOD']==='POST') {
    try {
        need($account && isset($_POST['csrf']) && $_POST['csrf']===$_SESSION['csrf'], 'Phiên thao tác không hợp lệ. Hãy tải lại trang.');
        $action = value('action');
        if(in_array($page,array('trangchuthuky','hoidongchamthi')))secretary_action_scope($action);
        if($action===''&&$page==='trangchucanbo'&&value('location_operation')==='location_save')$action='location_save';
        need(!in_array($action,array('council_save','council_member','council_remove')),'Chức năng Hội đồng tuyển sinh đã được gỡ bỏ.');
        sp_assert_scope($action);
        if ($action==='logout') { session_destroy(); header('Location: dangnhap.php'); exit; }
        $transaction_open=false;
        // Session-only admission previews do not write database records.
        if(!in_array($action,array('admission_preview','admission_preview_reset'))){$conn->beginTransaction();$transaction_open=true;}
        if(in_array($action,array('priority_rule_save','priority_profile_save'))){admission_priority_action($action);
        } elseif($action==='publication_save'){pub_action();
        } elseif($action==='workflow_time_save'){need($page==='trangchucanbo'&&isset($_GET['panel'])&&$_GET['panel']==='thoigian','Trang thao tác không hợp lệ.');wt_save();
        } elseif($action==='marking_match'){need(in_array($page,array('trangchuthuky','hoidongchamthi')),'Trang thao tác không hợp lệ.');mm_match();
        } elseif($action==='council_review'){need($page==='hoidongchamthi','Trang thao tác không hợp lệ.');marking_council_review();
        } elseif($action==='council_appeal'){need($page==='hoidongchamthi','Trang thao tác không hợp lệ.');council_appeal_save();
        } elseif($action==='council_candidate_scores'){need($page==='hoidongchamthi','Trang thao tác không hợp lệ.');require_once dirname(__FILE__).'/marking_council_candidates.php';mc_candidate_save_scores();
        } elseif(in_array($action,array('room_seat_swap','room_seat_auto'))){
            require_once dirname(__FILE__).'/room_seating.php';$seating_result=ss_action($action);
        } elseif(in_array($action,array('candidate_import_preview','candidate_import_confirm','candidate_import_cancel'))){
            need(allowed($staff),'Chỉ cán bộ/admin được nhập thí sinh.');require_once dirname(__FILE__).'/candidate_import.php';
            if($action==='candidate_import_preview'){unset($_SESSION['candidate_import_pending']);$candidate_import_preview=ci_upload();}
            elseif($action==='candidate_import_confirm'){$candidate_import_result=ci_confirm(isset($_SESSION['candidate_import_pending'])?$_SESSION['candidate_import_pending']:false);}
            else unset($_SESSION['candidate_import_pending']);
        } elseif($action==='profile_delete'){
            require_once dirname(__FILE__).'/profile_deletion.php';$deleted_profiles=pr_delete_profiles();$_SESSION['notice']='Đã xóa '.$deleted_profiles.' hồ sơ.';
        } elseif(in_array($action,array('profile_batch','profile_auto','profile_metadata'))){
            require_once dirname(__FILE__).'/profile_management.php';pr_action($action);
        } elseif(in_array($action,array('staff_save','staff_delete','staff_import','staff_password','staff_invigilate','staff_mark','council_save','council_member','council_remove'))){
            require_once dirname(__FILE__).'/staff_management.php';
            if($action==='staff_mark'){require_once dirname(__FILE__).'/marking_teams.php';mt_save();}else staff_manage_action($action);
        } elseif(in_array($action,array('candidate_profile','candidate_password','candidate_appeal','candidate_photo','candidate_document'))){
            require_once dirname(__FILE__).'/candidate_actions.php';
            candidate_action($action);
        } elseif($action==='planning_delete'){
            need(allowed($staff),'Chỉ cán bộ tuyển sinh/admin được xóa lịch và phân công.');
            require_once dirname(__FILE__).'/room_management.php';
            require_once dirname(__FILE__).'/planning_crud.php';
            $room_result=planning_delete_item();$_SESSION['notice']='Đã xóa mục lịch/phân công được chọn.';
        } elseif (in_array($action,array('room_dashboard_update','room_create','room_generate','room_update','room_delete','room_preview','room_allocate','room_staff','room_schedule','marking_schedule','marking_assign','marking_bag_save','marking_bag_delete'))) {
            need(allowed($staff),'Chỉ cán bộ tuyển sinh/admin được quản lý phòng thi.');
            require_once dirname(__FILE__).'/room_management.php';
            $room_result=array('mode'=>'list','room_id'=>0);
            if($action==='room_create'){require_once dirname(__FILE__).'/room_dashboard.php';$room_result['context']=rd_create_room();$_SESSION['notice']='Đã thêm phòng thi.';}
            elseif($action==='room_dashboard_update'){require_once dirname(__FILE__).'/room_dashboard.php';$room_result['context']=rd_update_room();$_SESSION['notice']='Đã cập nhật phòng thi và trạng thái vận hành.';}
            elseif($action==='room_generate'){$generated=room_auto_create();$room_result['context']=$generated['context'];$_SESSION['notice']='Thông báo tạo phòng thành công: '.$generated['count'].' phòng thi.';}
            elseif($action==='room_update'){$room_result['context']=room_update();$_SESSION['notice']='Cập nhật thông tin thành công.';}
            elseif($action==='room_delete'){$room_result['context']=room_delete();$_SESSION['notice']='Xóa thành công. Lý do xóa đã được lưu.';}
            elseif($action==='room_preview'){$room_result['context']=room_context(value('room_dot_id'),value('room_place_id'),true);$room_preview_to_store=room_allocation_preview($room_result['context']);$room_result['mode']='allocate';}
            elseif($action==='room_allocate'){$preview_key=(int)value('room_place_id');$preview=isset($_SESSION['room_previews'][$preview_key])?$_SESSION['room_previews'][$preview_key]:false;$room_result['context']=room_allocation_save($preview);$_SESSION['notice']='Phân phòng theo SBD thành công.';}
            elseif($action==='room_staff'){$room_result['context']=room_staff_save();$room_result['mode']='view';$room_result['room_id']=(int)value('room_id');$_SESSION['notice']='Đã lưu phân công giám thị chính và cán bộ dự phòng.';}
            elseif($action==='room_schedule'){$room_result['context']=room_schedule_save();$_SESSION['notice']='Đã lưu lịch thi của đợt tuyển sinh.';}
            elseif(in_array($action,array('marking_bag_save','marking_bag_delete'))){require_once dirname(__FILE__).'/marking_bags.php';$room_result['context']=$action==='marking_bag_save'?marking_bag_save():marking_bag_delete();if($action==='marking_bag_save')$room_result['bag_id']=(int)value('marking_bag_id');$_SESSION['notice']=$action==='marking_bag_save'?'Đã lưu phân công cán bộ theo túi bài thi.':'Đã xóa phân công của túi đã chọn.';}
            else{require_once dirname(__FILE__).'/marking_management.php';$room_result['context']=$action==='marking_schedule'?marking_schedule_save():marking_assignment_save();$_SESSION['notice']=$action==='marking_schedule'?'Đã lưu lịch chấm thi.':'Đã lưu phân công chấm thi.';}
        } elseif(in_array($action,array('staff_period_update','staff_period_toggle','staff_period_delete','staff_period_lock'))) {
            $staff_period_result=sp_management_action();$_SESSION['notice']=$staff_period_result;
        } elseif($action==='admission_approval') {
            require_once dirname(__FILE__).'/admission_approval.php';$approval_result=ap_action();$_SESSION['notice']=$approval_result['message'];
        } elseif($action==='admission_preview') {
            require_once dirname(__FILE__).'/admission_run.php';$admission_preview_result=ar_preview();$_SESSION['notice']='Đã mô phỏng đến NV'.$admission_preview_result['round'].'. Kết quả đã lưu giữ nguyên.';
        } elseif($action==='admission_preview_reset') {
            need(allowed($staff),'Chỉ cán bộ/admin được đặt lại mô phỏng.');need(ctype_digit(value('dot_id')),'Đợt không hợp lệ.');$admission_preview_reset=value('dot_id');
        } elseif($action==='school_delete') {
            require_once dirname(__FILE__).'/school_dashboard.php';require_once dirname(__FILE__).'/school_actions.php';$deleted_school=sh_delete();$school_result=1;$_SESSION['notice']='Đã xóa trường '.$deleted_school.'.';
        } elseif($action==='school_save'||$action==='school_import') {
            require_once dirname(__FILE__).'/school_dashboard.php';$school_result=$action==='school_save'?sh_save():sh_import();$_SESSION['notice']='Đã cập nhật '.$school_result.' trường.';
        } elseif(in_array($action,array('sbd_manual','sbd_clear'))) {
            need(false,'Chức năng gán SBD thủ công và xóa SBD đã được gỡ bỏ. Vui lòng dùng cấp SBD tự động.');
        } elseif(in_array($action,array('sbd_generate_preview','sbd_cancel_preview','sbd_save_preview','sbd_discard_preview'))) {
            require_once dirname(__FILE__).'/sbd_workflow.php';$sbd_result=$action==='sbd_save_preview'?sb_workflow_save():($action==='sbd_discard_preview'?sb_workflow_discard():sb_workflow_prepare($action==='sbd_cancel_preview'));$_SESSION['notice']=$sbd_result['kind']==='preview'?'Đã tạo bản xem trước cho '.$sbd_result['count'].' hồ sơ. Chưa lưu vào đợt thi.':($sbd_result['kind']==='discard'?'Đã bỏ bản xem trước. SBD đã lưu được giữ nguyên.':'Đã lưu thay đổi SBD cho '.$sbd_result['count'].' hồ sơ.');
        } elseif($action==='sbd_auto') {
            need(false,'Vui lòng cấp SBD ở trang danh sách địa điểm, xem trước rồi bấm Lưu.');
        } elseif ($action==='quota_dashboard_save'||$action==='quota_dashboard_allocate') {
            require_once dirname(__FILE__).'/quota_dashboard.php';$quota_dashboard_result=$action==='quota_dashboard_save'?qd_save():qd_allocate();$_SESSION['notice']=$action==='quota_dashboard_save'?'Đã lưu chỉ tiêu và lịch sử cập nhật.':'Đã phân bổ chỉ tiêu; các trường chuyển sang trạng thái Điều chỉnh.';
        } elseif ($action==='location_roster_save') {
            require_once dirname(__FILE__).'/location_management.php';require_once dirname(__FILE__).'/location_roster.php';$location_roster_result=lr_save();$_SESSION['notice']='Đã cập nhật danh sách thí sinh tại địa điểm.';
        } elseif ($action==='location_info_save') {
            require_once dirname(__FILE__).'/location_dashboard.php';$location_info_result=ld_save_info();$_SESSION['notice']='Đã cập nhật thông tin điểm thi.';
        } elseif ($action==='location_save'||$action==='location_delete') {
            need(allowed($staff),'Chỉ cán bộ tuyển sinh/admin được quản lý địa điểm thi.');
            require_once dirname(__FILE__).'/location_management.php';
            $location_result=$action==='location_save'?location_save():location_delete();
            $_SESSION['notice']=$action==='location_delete'?'Đã xóa địa điểm thi thành công.':($location_result['updated']?'Đã cập nhật địa điểm thi thành công.':'Đã thêm địa điểm thi thành công.');
        } elseif ($action==='create_period') {
            need(allowed($staff), 'Chỉ cán bộ/admin được thực hiện.');
            require_once dirname(__FILE__).'/periods.php';
            $created_period_id=create_admission_period();
            $_SESSION['notice']='Đã tạo đợt tuyển sinh mới. Bạn có thể cấu hình chỉ tiêu cho đợt.';
        } elseif ($action==='save_nv') {
            need(allowed(array('thisinh')), 'Chỉ thí sinh được đăng ký nguyện vọng.');
            // Khóa chung để cấp id nguyện vọng an toàn trên schema MySQL cũ.
            one('SELECT id FROM ky_thi ORDER BY id LIMIT 1 FOR UPDATE');
            $hs = one('SELECT hs.*,ts.id AS ts_id,ts.truong_thcs_id FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE ts.user_id=? AND hs.id=? FOR UPDATE',array($account['id'],value('ho_so_id')));
            need($hs, 'Không tìm thấy hồ sơ của bạn.');
            $dot = one('SELECT * FROM dot_tuyen_sinh WHERE id=? FOR UPDATE',array(value('dot_id')));
            need($dot && $dot['ky_thi_id']==$hs['ky_thi_id'], 'Đợt tuyển sinh không khớp hồ sơ.');
            $blocked=wish_block_reason($dot,$hs['trang_thai']);need($blocked==='',$blocked);
            $limits=array('email'=>150,'tinh_thanh'=>100,'phuong_xa'=>100,'dia_chi'=>200);
            foreach($limits as $key=>$limit){$chars=array();need(preg_match_all('/./us',value($key),$chars)<=$limit,'Thông tin '.$key.' vượt quá '.$limit.' ký tự.');}
            need(preg_match('/^0[0-9]{9}$/',value('dien_thoai_1')), 'SĐT liên hệ 1 phải gồm 10 chữ số, bắt đầu bằng 0.');
            need(filter_var(value('email'),FILTER_VALIDATE_EMAIL), 'Email không hợp lệ.');
            need(value('tinh_thanh')!=='' && value('phuong_xa')!=='', 'Nhập tỉnh/thành và phường/xã.');
            foreach (array('dien_thoai_2','dien_thoai_3') as $k) need(value($k)==='' || preg_match('/^0[0-9]{9}$/',value($k)), 'Số điện thoại phụ không hợp lệ.');
            $period_settings=period_configuration($dot['id']);
            $wish_limit=isset($period_settings['max_wishes'])?(int)$period_settings['max_wishes']:3;
            if(isset($period_settings['schools'])&&$period_settings['schools'])need(in_array($hs['truong_thcs_id'],$period_settings['schools']),'Trường THCS chưa được phép tham gia đợt này.');
            $choices = array();
            for ($i=1;$i<=3;$i++) {
                $id=value('nv'.$i);
                if ($id==='') { need($i!==1, 'Phải chọn nguyện vọng 1.'); continue; }
                need(count($choices)===$i-1 && !in_array($id,$choices), 'Nguyện vọng phải liên tiếp và không trùng trường.');
                need(candidate_wish_school_valid($id), 'Trường THPT không hợp lệ.');
                need($i<=$wish_limit,'Đợt này cho phép tối đa '.$wish_limit.' nguyện vọng.');
                $choices[]=$id;
            }
            run_sql('UPDATE thi_sinh SET dien_thoai_1=?,dien_thoai_2=?,dien_thoai_3=?,email=?,tinh_thanh=?,phuong_xa=?,dia_chi=? WHERE id=?',array(value('dien_thoai_1'),value('dien_thoai_2'),value('dien_thoai_3'),value('email'),value('tinh_thanh'),value('phuong_xa'),value('dia_chi'),$hs['ts_id']));
            run_sql('DELETE FROM nguyen_vong WHERE ho_so_id=? AND dot_id=?',array($hs['id'],$dot['id']));
            $seq=one('SELECT COALESCE(MAX(id),0) AS n FROM nguyen_vong'); $id=$seq['n'];
            foreach ($choices as $idx=>$school) run_sql('INSERT INTO nguyen_vong (id,ho_so_id,dot_id,truong_id,thu_tu) VALUES (?,?,?,?,?)',array(++$id,$hs['id'],$dot['id'],$school,$idx+1));
            if($hs['trang_thai']==='nhap'){
                require_once dirname(__FILE__).'/profile_management.php';
                if(pr_metadata_ready())run_sql('INSERT INTO ho_so_tiep_nhan (ho_so_id,dot_id,ngay_nop) VALUES (?,?,NOW()) ON DUPLICATE KEY UPDATE ngay_nop=COALESCE(ngay_nop,VALUES(ngay_nop))',array($hs['id'],$dot['id']));
            }
            run_sql('UPDATE ho_so SET trang_thai=\'da_nop\' WHERE id=? AND trang_thai=\'nhap\'',array($hs['id']));
            invalidate_admission($hs['ky_thi_id']);
            $_SESSION['notice']='Đã lưu thông tin liên hệ và nguyện vọng.';
        } elseif ($action==='issue' || $action==='cancel') {
            need(allowed($markers), 'Không có quyền quản lý phách.');
            if($account['role']==='thuky')need(marking_council_account($account['id']),'Chức năng quản lý phách thuộc Hội đồng chấm thi.');
            // Khóa chung vì các kỳ thi/túi có thể dùng chung hai số đầu.
            one('SELECT id FROM ky_thi ORDER BY id LIMIT 1 FOR UPDATE');
            $bag0=one('SELECT dd.ky_thi_id FROM tui_bai_thi t JOIN phong_thi p ON p.id=t.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id WHERE t.id=?',array(value('tui_id')));
            need($bag0,'Không tìm thấy túi bài thi.');
            one('SELECT id FROM ky_thi WHERE id=? FOR UPDATE',array($bag0['ky_thi_id']));
            $bag=one('SELECT * FROM tui_bai_thi WHERE id=? FOR UPDATE',array(value('tui_id')));
            need(!in_array($bag['trang_thai'],array('dang_cham','da_cham')), 'Túi đang hoặc đã chấm, không thể thay đổi phách.');
            $exams=rows('SELECT b.*,d.bai_thi_id AS da_nhap FROM bai_thi b LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE b.tui_id=? FOR UPDATE',array($bag['id']));
            $count=0;
            if ($action==='cancel') need(value('ly_do')!=='', 'Vui lòng nhập lý do hủy phách.');
            foreach ($exams as $b) {
                if ($b['vang_thi']) continue;
                need(!$b['da_nhap'], 'Túi đã có bản ghi điểm, không thể cấp/hủy phách.');
                if ($action==='issue' && $b['so_phach']===null) {
                    // Không tái sử dụng phách đã hủy: kiểm tra cả lịch sử.
                    $phach=phach_generate($bag['ma_tui']);
                    run_sql('UPDATE bai_thi SET so_phach=?,trang_thai_phach=\'da_cap\' WHERE id=?',array($phach,$b['id']));
                    run_sql('INSERT INTO nhat_ky_phach (bai_thi_id,thao_tac,so_phach,ly_do,nguoi_thuc_hien,thoi_gian) VALUES (?,\'cap\',?,\'Cấp tự động\',?,NOW())',array($b['id'],$phach,$account['id'])); $count++;
                } elseif ($action==='cancel' && $b['so_phach']!==null) {
                    run_sql('INSERT INTO nhat_ky_phach (bai_thi_id,thao_tac,so_phach,ly_do,nguoi_thuc_hien,thoi_gian) VALUES (?,\'huy\',?,?,?,NOW())',array($b['id'],$b['so_phach'],value('ly_do'),$account['id']));
                    run_sql('UPDATE bai_thi SET so_phach=NULL,trang_thai_phach=\'da_huy\' WHERE id=?',array($b['id'])); $count++;
                }
            }
            need($count>0,'Không có bài thi đủ điều kiện thao tác.');
            run_sql('UPDATE tui_bai_thi SET trang_thai=? WHERE id=?',array($action==='issue'?'da_cap':'da_huy',$bag['id']));
            $_SESSION['notice']='Đã '.($action==='issue'?'cấp':'hủy').' phách cho '.$count.' bài thi.';
        } elseif ($action==='secretary_create_bag') {
            require_once dirname(__FILE__).'/secretary_workflow.php';
            secretary_create_bag();
            $_SESSION['notice']='Đã thêm túi bài thi và danh sách bài của phòng.';
        } elseif ($action==='import_scores') {
            need(allowed($markers),'Không có quyền nhập điểm.');
            if(in_array($page,array('trangchuthuky','hoidongchamthi'))){require_once dirname(__FILE__).'/secretary_score_excel.php';secretary_prepare_score_upload();}
            unset($_SESSION['pending_import'],$_SESSION['import_preview']);
            need(isset($_FILES['csv']) && $_FILES['csv']['error']===UPLOAD_ERR_OK && $_FILES['csv']['size']<=2097152,'Chọn file CSV không quá 2 MB.');
            need(strtolower(pathinfo($_FILES['csv']['name'],PATHINFO_EXTENSION))==='csv','Chỉ nhận file CSV UTF-8 xuất từ Excel.');
            $bag=one('SELECT t.id,t.ma_tui,m.ten_mon,dd.ky_thi_id FROM tui_bai_thi t JOIN mon_thi m ON m.id=t.mon_id JOIN phong_thi p ON p.id=t.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id WHERE t.id=?',array(value('tui_id')));
            need($bag,'Chọn túi bài thi hợp lệ.');
            one('SELECT id FROM ky_thi WHERE id=? FOR UPDATE',array($bag['ky_thi_id']));
            one('SELECT id FROM tui_bai_thi WHERE id=? FOR UPDATE',array($bag['id']));
            $input=fopen($_FILES['csv']['tmp_name'],'r');
            $first=fgets($input,4096);need($first!==false,'File rỗng.');
            $delimiter=strpos($first,';')!==false&&strpos($first,',')===false?';':',';rewind($input);
            $head=score_csv_read($input,$delimiter); need($head,'File rỗng.'); $head[0]=str_replace("\xEF\xBB\xBF",'',$head[0]);
            need((count($head)===2||count($head)===3) && $head[0]==='SoPhach' && $head[1]==='Diem' && (count($head)===2||$head[2]==='GhiChu'),'Cột CSV phải là SoPhach,Diem; cột GhiChu có thể thêm ở cuối.');
            $seen=array();$count=0;$line=1;$import_preview_rows=array();$checked_entries=array();$file_scores=array();
            while (($r=score_csv_read($input,$delimiter))!==false) {
                $line++; if (count($r)===1 && trim($r[0])==='') continue;
                need(count($r)===count($head),'Sai số cột tại dòng '.$line);
                $phach=trim($r[0]);
                need(preg_match('/^[0-9]{1,4}$/',$phach),'Số phách phải gồm 4 chữ số. Vui lòng tải lại mẫu mới, dòng '.$line);
                $phach=str_pad($phach,4,'0',STR_PAD_LEFT); // Excel có thể bỏ số 0 đầu.
                need(!isset($seen[$phach]),'Trùng số phách tại dòng '.$line);$seen[$phach]=true;
                $exam=one('SELECT b.*,hs.ky_thi_id FROM bai_thi b JOIN ho_so hs ON hs.id=b.ho_so_id WHERE b.so_phach=? AND b.tui_id=? FOR UPDATE',array($phach,$bag['id']));
                need($exam,'Số phách không thuộc túi, dòng '.$line);
                if(trim($r[1])==='')continue;
                $score=trim($r[1]);
                if(preg_match('/^[0-9]{1,2},[0-9]{1,2}$/',$score))$score=str_replace(',','.',$score);
                score_validate($exam,$score);$count++;need($count<=5000,'Tối đa 5000 dòng mỗi lần nhập.');
                $checked_entries[]=array('id'=>$exam['id'],'phach'=>$phach,'score'=>$score,'note'=>isset($r[2])?trim($r[2]):'');
                $file_scores[$phach]=number_format((float)$score,2,'.','');
            }
            fclose($input);need($count>0,'Không có dòng điểm để nhập.');
            $expected=rows('SELECT so_phach FROM bai_thi WHERE tui_id=? AND vang_thi=0 AND trang_thai_phach=\'da_cap\' AND so_phach IS NOT NULL ORDER BY id',array($bag['id']));
            $missing=array();
            foreach($expected as $item){
                $has_score=isset($file_scores[$item['so_phach']]);
                if(!$has_score)$missing[]=$item['so_phach'];
                $import_preview_rows[]=array('Môn thi'=>$bag['ten_mon'],'Túi bài thi'=>$bag['ma_tui'],'Số phách'=>$item['so_phach'],'Điểm được nhập'=>$has_score?$file_scores[$item['so_phach']]:null,'Trạng thái'=>$has_score?'Có điểm trong file':'Chưa nhập điểm trong file');
            }
            $pending_to_store=array('user_id'=>$account['id'],'page'=>$page,'bag_id'=>$bag['id'],'ky_thi_id'=>$bag['ky_thi_id'],'rows'=>$import_preview_rows,'entries'=>$checked_entries,'file'=>basename($_FILES['csv']['name']),'time'=>date('d/m/Y H:i:s'),'token'=>sha1(uniqid(mt_rand(),true)),'stage'=>'checked');
            if(in_array($page,array('trangchuthuky','hoidongchamthi'))&&isset($GLOBALS['secretary_upload_original_name']))$pending_to_store['file']=$GLOBALS['secretary_upload_original_name'];
            $pending_to_store['filled']=$count;$pending_to_store['total']=count($expected);$pending_to_store['missing']=$missing;
            $_SESSION['notice']='Đã kiểm tra '.$count.'/'.count($expected).' bài có điểm trong file. Chưa lưu vào database.'.($missing?' Còn thiếu '.count($missing).' bài, xem chi tiết bên dưới.':' Nhấn Lưu điểm vào túi để hoàn tất.');
        } elseif ($action==='save_import_scores') {
            need(allowed($markers),'Không có quyền nhập điểm.');
            $pending=isset($_SESSION['pending_import'])?$_SESSION['pending_import']:false;
            need($pending && $pending['user_id']==$account['id'] && $pending['page']===$page && value('import_token')===$pending['token'],'Chưa có file đã kiểm tra hoặc phiên kiểm tra đã thay đổi. Vui lòng kiểm tra file lại.');
            one('SELECT id FROM ky_thi WHERE id=? FOR UPDATE',array($pending['ky_thi_id']));
            one('SELECT id FROM tui_bai_thi WHERE id=? FOR UPDATE',array($pending['bag_id']));
            foreach($pending['entries'] as $entry){
                $exam=one('SELECT b.*,hs.ky_thi_id FROM bai_thi b JOIN ho_so hs ON hs.id=b.ho_so_id WHERE b.id=? AND b.tui_id=? AND b.so_phach=? FOR UPDATE',array($entry['id'],$pending['bag_id'],$entry['phach']));
                need($exam && $exam['ky_thi_id']==$pending['ky_thi_id'],'Số phách hoặc túi đã thay đổi. Vui lòng kiểm tra file lại.');
                score_save($exam,$entry['score'],$entry['note'],'excel');
            }
            $saved_preview_to_store=array('user_id'=>$account['id'],'page'=>$page,'bag_id'=>$pending['bag_id'],'ky_thi_id'=>$pending['ky_thi_id'],'rows'=>$pending['rows'],'file'=>$pending['file'],'time'=>date('d/m/Y H:i:s'),'stage'=>'saved');
            if(isset($pending['missing'])){$saved_preview_to_store['missing']=$pending['missing'];$saved_preview_to_store['filled']=$pending['filled'];$saved_preview_to_store['total']=$pending['total'];}
            $_SESSION['notice']='Đã nhập '.count($pending['entries']).' điểm vào túi. Tất cả các dòng đã được lưu vào database.';
        } elseif ($action==='save_candidate_scores') {
            need(allowed($markers),'Không có quyền nhập điểm.');
            $identifier=value('identifier');
            $candidate=one('SELECT hs.* FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE hs.ky_thi_id=? AND (hs.so_bao_danh=? OR ts.so_dinh_danh=? OR ts.ma_hoc_sinh=?)',array(value('ky_thi_id'),$identifier,$identifier,$identifier));
            need($candidate,'Không tìm thấy thí sinh trong kỳ thi đã chọn.');
            one('SELECT id FROM ky_thi WHERE id=? FOR UPDATE',array($candidate['ky_thi_id']));
            $exams=rows('SELECT b.*,hs.ky_thi_id FROM bai_thi b JOIN ho_so hs ON hs.id=b.ho_so_id WHERE hs.id=? ORDER BY b.tui_id FOR UPDATE',array($candidate['id']));
            $saved=0;
            foreach($exams as $exam) {
                $score=value('diem_'.$exam['mon_id']);
                if($exam['vang_thi'] || $exam['trang_thai_phach']!=='da_cap') {need($score==='','Bài vắng/chưa có phách phải để trống điểm.');continue;}
                need($score!=='','Vui lòng nhập đủ điểm các bài đã có phách.');
                one('SELECT id FROM tui_bai_thi WHERE id=? FOR UPDATE',array($exam['tui_id']));
                score_save($exam,$score,value('ghi_chu'));$saved++;
            }
            need($saved>0,'Thí sinh chưa có bài đủ điều kiện nhập điểm.');
            $_SESSION['notice']='Đã lưu '.$saved.' điểm cho thí sinh '.$candidate['so_bao_danh'].'.';
        } elseif ($action==='save_score') {
            need(allowed($markers), 'Không có quyền nhập điểm.');
            $exam=one('SELECT b.*,hs.ky_thi_id FROM bai_thi b JOIN ho_so hs ON hs.id=b.ho_so_id WHERE b.id=?',array(value('bai_thi_id')));
            need($exam,'Không tìm thấy bài thi.');
            one('SELECT id FROM ky_thi WHERE id=? FOR UPDATE',array($exam['ky_thi_id']));
            one('SELECT id FROM tui_bai_thi WHERE id=? FOR UPDATE',array($exam['tui_id']));
            $exam=one('SELECT b.*,hs.ky_thi_id FROM bai_thi b JOIN ho_so hs ON hs.id=b.ho_so_id WHERE b.id=? FOR UPDATE',array($exam['id']));
            score_save($exam,value('diem'),value('ghi_chu'));
            $_SESSION['notice']='Đã lưu điểm bài thi.';
        } elseif (in_array($action,array('save_region','assign_school_region','assign_profile_region'))) {
            need(allowed($staff),'Chỉ cán bộ/admin được cấu hình khu vực.');
            rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');
            if($action==='save_region'){
                $region_chars=array();$region_length=preg_match_all('/./us',value('ten_khu_vuc'),$region_chars);
                need(value('ten_khu_vuc')!=='' && $region_length!==false && $region_length<=100,'Nhập tên khu vực hợp lệ (tối đa 100 ký tự).');
                need(is_numeric(value('diem_khu_vuc'))&&value('diem_khu_vuc')>=0&&value('diem_khu_vuc')<=99.99&&abs(value('diem_khu_vuc')*100-round(value('diem_khu_vuc')*100))<0.00001,'Điểm khu vực phải từ 0 đến 99.99, tối đa hai chữ số thập phân.');
                $region_id=(int)value('khu_vuc_id');
                need(!one('SELECT id FROM khu_vuc WHERE ten_khu_vuc=? AND id<>? LIMIT 1',array(value('ten_khu_vuc'),$region_id)),'Tên khu vực đã tồn tại. Vui lòng chọn khu vực hiện có hoặc nhập tên khác.');
                if($region_id){
                    need(one('SELECT id FROM khu_vuc WHERE id=? FOR UPDATE',array($region_id)),'Khu vực không tồn tại.');
                    need(!one('SELECT dt.id FROM dot_tuyen_sinh dt JOIN ho_so hs ON hs.ky_thi_id=dt.ky_thi_id WHERE hs.khu_vuc_id=? AND dt.trang_thai IN (\'da_xet\',\'cong_bo\')',array($region_id)),'Có đợt đã xét/công bố dùng khu vực này. Mở lại đợt trước khi sửa điểm khu vực.');
                    run_sql('UPDATE khu_vuc SET ten_khu_vuc=?,diem_uu_tien=? WHERE id=?',array(value('ten_khu_vuc'),value('diem_khu_vuc'),$region_id));
                    foreach(rows('SELECT DISTINCT ky_thi_id FROM ho_so WHERE khu_vuc_id=?',array($region_id)) as $affected)invalidate_admission($affected['ky_thi_id']);
                }else run_sql('INSERT INTO khu_vuc (ten_khu_vuc,diem_uu_tien) VALUES (?,?)',array(value('ten_khu_vuc'),value('diem_khu_vuc')));
                $_SESSION['notice']='Đã lưu khu vực và điểm ưu tiên.';
                if(value('region_origin')==='profiles'&&!$region_id)$_SESSION['notice']='Đã thêm khu vực '.value('ten_khu_vuc').' (KV'.$conn->lastInsertId().').';
            }else{
                need(one('SELECT id FROM khu_vuc WHERE id=?',array(value('khu_vuc_id'))),'Chọn khu vực hợp lệ.');
                if($action==='assign_school_region'){
                    need(one('SELECT id FROM truong WHERE id=?',array(value('truong_id'))),'Trường không tồn tại.');
                    run_sql('UPDATE truong SET khu_vuc_id=? WHERE id=?',array(value('khu_vuc_id'),value('truong_id')));
                    $_SESSION['notice']='Đã cập nhật khu vực của trường.';
                }else{
                    $profile=one('SELECT * FROM ho_so WHERE id=? FOR UPDATE',array(value('ho_so_id')));need($profile,'Hồ sơ không tồn tại.');
                    need(!one('SELECT id FROM dot_tuyen_sinh WHERE ky_thi_id=? AND trang_thai IN (\'da_xet\',\'cong_bo\')',array($profile['ky_thi_id'])),'Mở lại đợt đã xét/công bố trước khi đổi khu vực thí sinh.');
                    run_sql('UPDATE ho_so SET khu_vuc_id=? WHERE id=?',array(value('khu_vuc_id'),$profile['id']));
                    invalidate_admission($profile['ky_thi_id']);
                    $_SESSION['notice']='Đã cập nhật khu vực ưu tiên của thí sinh.';
                }
            }
        } elseif ($action==='config' || $action==='quota' || $action==='review' || $action==='admit' || $action==='publish') {
            need(allowed($staff), 'Chỉ cán bộ/admin được thực hiện.');
            $dt0=one('SELECT ky_thi_id FROM dot_tuyen_sinh WHERE id=?',array(value('dot_id'))); need($dt0,'Không tìm thấy đợt.');
            one('SELECT id FROM ky_thi WHERE id=? FOR UPDATE',array($dt0['ky_thi_id']));
            $dt=one('SELECT * FROM dot_tuyen_sinh WHERE id=? FOR UPDATE',array(value('dot_id')));
            if ($action==='config') {
                need(in_array(value('trang_thai'),array('mo','khoa')), 'Chỉ được mở hoặc khóa đợt bằng cấu hình.');
                need(preg_match('/^\d{4}-\d{2}-\d{2}$/',value('ngay_mo')) && preg_match('/^\d{4}-\d{2}-\d{2}$/',value('ngay_dong')) && value('ngay_mo')<=value('ngay_dong'), 'Ngày mở/đóng không hợp lệ.');
                foreach (array('ngay_mo','ngay_dong') as $date_key) {
                    $parts=explode('-',value($date_key));
                    need(checkdate((int)$parts[1],(int)$parts[2],(int)$parts[0]),'Ngày không tồn tại.');
                }
                need(is_numeric(value('delta')) && value('delta')>=0 && value('delta')<=10,'Delta phải từ 0 đến 10.');
                need(value('ten_dot')!=='','Nhập tên đợt.');
                run_sql('UPDATE dot_tuyen_sinh SET ten_dot=?,ngay_mo=?,ngay_dong=?,delta=?,trang_thai=? WHERE id=?',array(value('ten_dot'),value('ngay_mo'),value('ngay_dong'),value('delta'),value('trang_thai'),$dt['id']));
                run_sql('DELETE FROM ket_qua_xet_tuyen WHERE dot_id=?',array($dt['id']));
                $_SESSION['notice']='Đã lưu cấu hình và xóa kết quả cũ để xét lại.';
            } elseif ($action==='quota') {
                candidate_require_scores_for_quota($dt);
                need(in_array($dt['trang_thai'],array('mo','khoa')),'Mở lại đợt trước khi sửa chỉ tiêu.');
                need(ctype_digit(value('so_luong')) && value('so_luong')>0,'Chỉ tiêu phải là số nguyên dương.');
                need(one('SELECT id FROM truong WHERE id=? AND cap_hoc=\'THPT\'',array(value('truong_id'))),'Trường không hợp lệ.');
                foreach (array('dc1','dc2','dc3') as $k) need(is_numeric(value($k)) && value($k)>=0 && value($k)<=99,'Điểm chuẩn không hợp lệ.');
                run_sql('INSERT INTO chi_tieu (dot_id,truong_id,so_luong,diem_chuan_nv1,diem_chuan_nv2,diem_chuan_nv3) VALUES (?,?,?,?,?,?) ON DUPLICATE KEY UPDATE so_luong=VALUES(so_luong),diem_chuan_nv1=VALUES(diem_chuan_nv1),diem_chuan_nv2=VALUES(diem_chuan_nv2),diem_chuan_nv3=VALUES(diem_chuan_nv3)',array($dt['id'],value('truong_id'),value('so_luong'),value('dc1'),value('dc2'),value('dc3')));
                run_sql('DELETE FROM ket_qua_xet_tuyen WHERE dot_id=?',array($dt['id']));
                $_SESSION['notice']='Đã lưu chỉ tiêu và điểm chuẩn.';
            } elseif ($action==='review') {
                need(in_array($dt['trang_thai'],array('mo','khoa')),'Đợt đã xét/công bố, không thể duyệt hồ sơ.');
                need(in_array(value('status'),array('da_duyet','tu_choi','da_khoa')),'Trạng thái hồ sơ không hợp lệ.');
                need(one('SELECT id FROM ho_so WHERE id=? AND ky_thi_id=? FOR UPDATE',array(value('ho_so_id'),$dt['ky_thi_id'])),'Không tìm thấy hồ sơ trong kỳ thi của đợt đang chọn.');
                run_sql('UPDATE ho_so SET trang_thai=? WHERE id=? AND ky_thi_id=?',array(value('status'),value('ho_so_id'),$dt['ky_thi_id']));
                invalidate_admission($dt['ky_thi_id']);
                $_SESSION['notice']='Đã cập nhật trạng thái hồ sơ.';
            } elseif ($action==='publish') {
                require_once dirname(__FILE__).'/admission_approval.php';$published_approval=ap_assert_publish($dt);
                $result_count=one('SELECT COUNT(*) AS n FROM ket_qua_xet_tuyen WHERE dot_id=?',array($dt['id']));
                $profile_count=one('SELECT COUNT(*) AS n FROM ho_so WHERE ky_thi_id=?',array($dt['ky_thi_id']));
                need($result_count['n']>0&&$result_count['n']==$profile_count['n'],'Cần chạy xét tuyển trước khi công bố.');
                run_sql('UPDATE ket_qua_xet_tuyen SET da_cong_bo=1 WHERE dot_id=?',array($dt['id']));
                if(one("SHOW TABLES LIKE 'admission_publication'"))run_sql("UPDATE admission_publication SET mode='live',opens_at=NULL,closes_at=NULL,auto_open=0 WHERE dot_id=?",array($dt['id']));
                run_sql('UPDATE dot_tuyen_sinh SET trang_thai=\'mo\' WHERE id=?',array($dt['id']));
                ap_log($published_approval,'cong_bo','Công bố kết quả đã chốt duyệt cho thí sinh.');$_SESSION['notice']='Đã công bố kết quả.';
            } else {
                need(in_array($dt['trang_thai'],array('mo','khoa','da_xet')), 'Đợt đã công bố. Mở lại đợt trước khi chạy xét tuyển lại.');
                // Nút chạy tự chốt đợt trong cùng transaction; lỗi sẽ khôi phục trạng thái mở.
                if($dt['trang_thai']==='mo')run_sql('UPDATE dot_tuyen_sinh SET trang_thai=\'khoa\' WHERE id=?',array($dt['id']));
                $source=admission_source($dt['ky_thi_id'],$dt['id']);$candidates=$source['candidates'];
                need(count($source['subjects'])>0,'Kỳ thi chưa cấu hình môn thi.');
                $quotas=rows('SELECT * FROM chi_tieu WHERE dot_id=?',array($dt['id'])); $schools=array(); $filled=array();
                foreach ($quotas as $q) { $schools[$q['truong_id']]=$q; $filled[$q['truong_id']]=0; }
                need(count($schools)>0,'Đợt chưa có chỉ tiêu.');
                run_sql('DELETE FROM ket_qua_xet_tuyen WHERE dot_id=?',array($dt['id']));
                $eligible=array(); $won=array();
                foreach ($candidates as $c) {
                    $ok=$c['eligible'];
                    $eligible[$c['id']]=$ok;
                    run_sql('INSERT INTO ket_qua_xet_tuyen (ho_so_id,dot_id,diem_xet_tuyen,trang_thai,ghi_chu) VALUES (?,?,?,?,?)',array($c['id'],$dt['id'],$c['tong'],$ok?'khong_trung_tuyen':'khong_du_dieu_kien',$ok?'Chưa đạt nguyện vọng':$c['reason']));
                }
                require_once dirname(__FILE__).'/admission_engine.php';
                $evaluation=admission_evaluate($source,$quotas,$dt,3);
                foreach($evaluation['results'] as $result)if($result['trang_thai']==='trung_tuyen'){
                    run_sql('UPDATE ket_qua_xet_tuyen SET truong_trung_tuyen_id=?,thu_tu_trung_tuyen=?,trang_thai=?,ghi_chu=? WHERE ho_so_id=? AND dot_id=?',array($result['truong_trung_tuyen_id'],$result['thu_tu_trung_tuyen'],$result['trang_thai'],$result['ghi_chu'],$result['ho_so_id'],$dt['id']));$won[$result['ho_so_id']]=true;
                }
                run_sql('UPDATE dot_tuyen_sinh SET trang_thai=\'mo\' WHERE id=?',array($dt['id']));
                $_SESSION['notice']='Đã xét tuyển '.count($candidates).' hồ sơ, '.count($won).' thí sinh trúng tuyển.';
            }
        } else throw new Exception('Thao tác không được hỗ trợ.');
        if($transaction_open)$conn->commit();$transaction_open=false;
        if($action==='candidate_import_cancel'){header('Location: '.pr_url(array('profile_tab'=>'areas','area'=>null,'school'=>null,'registration'=>null,'q'=>null,'p'=>1)));exit;}
        if(isset($deleted_profiles)){header('Location: '.pr_url(array('p'=>1)));exit;}
        if(isset($seating_result)){header('Location: '.ss_url(array('dot_id'=>$seating_result['dot_id'],'dia_diem'=>$seating_result['place_id'],'room_id'=>$seating_result['room_id'])));exit;}
        if(isset($candidate_import_preview)){
            $_SESSION['candidate_import_pending']=$candidate_import_preview;
            $import_redirect=array('dot_id'=>(int)$candidate_import_preview['dot_id'],'candidate_import'=>'preview','p'=>1,'profile_tab'=>'areas','area'=>null,'school'=>null,'registration'=>null,'q'=>null);
            header('Location: '.pr_url($import_redirect));exit;
        }
        if(isset($candidate_import_result)){
            unset($_SESSION['candidate_import_pending']);
            $_SESSION['candidate_import_summary']=array('user_id'=>$account['id'],'result'=>$candidate_import_result);
            $_SESSION['notice']='Đã tạo '.$candidate_import_result['profiles'].' hồ sơ nháp và '.$candidate_import_result['accounts'].' tài khoản thí sinh. Giữ nguyên '.$candidate_import_result['existing'].' hồ sơ đã có; bổ sung khu vực cho '.$candidate_import_result['regions_updated'].' hồ sơ còn thiếu. Thí sinh đăng nhập bằng tài khoản được liệt kê để đăng ký nguyện vọng.';
            $import_redirect=array('dot_id'=>(int)$candidate_import_result['dot_id'],'candidate_import'=>'done','p'=>1,'profile_tab'=>'areas','area'=>null,'school'=>null,'registration'=>null,'q'=>null);
            header('Location: '.pr_url($import_redirect));exit;
        }
        if(!empty($admission_invalidated)&&isset($_SESSION['notice']))$_SESSION['notice'].=' Dữ liệu đã thay đổi; cần chạy lại xét tuyển trước khi công bố.';
        if(isset($room_result)){
            if(isset($room_preview_to_store))$_SESSION['room_previews'][$room_preview_to_store['place_id']]=$room_preview_to_store;
            if($action==='room_allocate')unset($_SESSION['room_previews'][(int)value('room_place_id')]);
            $room_return_panel=$action==='planning_delete'?(in_array($room_result['mode'],array('assignments','staff','marking_assignments'))?'phancong':'lichthi'):'phong';
            if(in_array(value('room_return'),array('lichthi','phancong','phancongcham'))&&in_array($action,array('room_schedule','room_staff','marking_schedule','marking_assign','marking_bag_save','marking_bag_delete'))){$room_return_panel=in_array($action,array('room_staff','marking_assign','marking_bag_save','marking_bag_delete'))?'phancong':'lichthi';$planning_modes=array('room_schedule'=>'schedule','room_staff'=>'assignments','marking_schedule'=>'marking_schedule','marking_assign'=>'marking_assignments','marking_bag_save'=>'marking_assignments','marking_bag_delete'=>'marking_assignments');$room_result['mode']=$planning_modes[$action];$room_result['room_id']=0;}
            header('Location: trangchucanbo.php?panel='.$room_return_panel.'&dot_id='.(int)$room_result['context']['period']['id'].'&dia_diem='.(int)$room_result['context']['place']['id'].($room_result['mode']!=='list'?'&room_action='.$room_result['mode']:'').($room_result['room_id']?'&room_id='.(int)$room_result['room_id']:'').(isset($room_result['bag_id'])?'&marking_bag_id='.(int)$room_result['bag_id'].'&bag_op=view':''));exit;
        }
        if(isset($staff_period_result)){header('Location: trangchucanbo.php');exit;}
        if(isset($approval_result)){header('Location: xt.php?dot_id='.(int)$approval_result['dot_id'].'&tab=3');exit;}
        if(isset($admission_preview_result)){$_SESSION['admission_run_previews'][$admission_preview_result['dot_id']]=$admission_preview_result;header('Location: xt.php?dot_id='.(int)$admission_preview_result['dot_id'].'&tab=2&run_open=1');exit;}
        if(isset($admission_preview_reset)){unset($_SESSION['admission_run_previews'][$admission_preview_reset]);header('Location: xt.php?dot_id='.(int)$admission_preview_reset.'&tab=2&run_open=1');exit;}
        if(isset($school_result)){header('Location: '.sh_url(array('school_level'=>$action==='school_save'?value('cap_hoc'):value('school_import_level'),'school_page'=>null)));exit;}
        if(isset($sbd_result)){header('Location: trangchucanbo.php?panel=sbd&dot_id='.(int)$sbd_result['dot_id']);exit;}
        if(isset($quota_dashboard_result)){header('Location: trangchucanbo.php?panel=chitieu&dot_id='.(int)$quota_dashboard_result);exit;}
        if(isset($location_roster_result)){header('Location: trangchucanbo.php?panel=diadiem&dot_id='.(int)$location_roster_result['dot_id'].'&location_action=candidates&location_id='.(int)$location_roster_result['id']);exit;}
        if(isset($location_info_result)){header('Location: trangchucanbo.php?panel=diadiem&dot_id='.(int)$location_info_result['dot_id']);exit;}
        if(isset($location_result)){header('Location: trangchucanbo.php?panel=diadiem&dot_id='.(int)$location_result['dot_id'].($action==='location_save'?'&saved_location='.(int)$location_result['id'].'#location-'.(int)$location_result['id']:''));exit;}
        if($action==='create_period'){header('Location: trangchucanbo.php?panel=dot');exit;}
        if(in_array($action,array('council_save','council_member','council_remove'))){header('Location: trangchucanbo.php?panel=hoidong&dot_id='.(int)value('council_dot').'&council_op='.($action==='council_save'?'view':'assign'));exit;}
        if($action==='save_nv'){header('Location: '.$_SERVER['SCRIPT_NAME'].'?panel=nguyenvong&ho_so_id='.(int)$hs['id'].'&dot_id='.(int)$dot['id']);exit;}
        if(isset($pending_to_store)) $_SESSION['pending_import']=$pending_to_store;
        if(isset($saved_preview_to_store)){$_SESSION['import_preview']=$saved_preview_to_store;unset($_SESSION['pending_import']);}
        if(isset($pending_to_store) || isset($saved_preview_to_store)){
            $upload_bag=isset($pending_to_store)?$pending_to_store:$pending;
            $redirect_query=array();if(!empty($_SERVER['QUERY_STRING']))parse_str($_SERVER['QUERY_STRING'],$redirect_query);
            $redirect_query['tui']=$upload_bag['bag_id'];$redirect_query['ky_thi']=$upload_bag['ky_thi_id'];
            if(in_array($page,array('trangchuthuky','hoidongchamthi'))){$redirect_query['tab']=3;$redirect_query['dot_id']=$_GET['dot_id'];}
            header('Location: '.$_SERVER['SCRIPT_NAME'].'?'.http_build_query($redirect_query));exit;
        }
        header('Location: '.$_SERVER['SCRIPT_NAME'].(!empty($_SERVER['QUERY_STRING'])?'?'.$_SERVER['QUERY_STRING']:'')); exit;
    } catch (Exception $e) {
        if(isset($room_result))unset($_SESSION['notice']);
        if (!empty($transaction_open)) {try{$conn->rollBack();}catch(Exception $rollback_error){error_log($rollback_error->getMessage());}}
        $error=$e instanceof PDOException ? 'Không thể lưu dữ liệu. Kiểm tra dữ liệu nhập và thử lại.' : $e->getMessage();
        if ($e instanceof PDOException && isset($action) && $action==='room_allocate')$error='Lưu không thành công. Bản dự kiến được giữ lại để bạn thử lưu lại.';
        if ($e instanceof PDOException) error_log($e->getMessage());
    }
}
