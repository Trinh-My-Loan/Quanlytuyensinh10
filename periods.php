<?php
// Called inside the existing authenticated, CSRF-checked transaction.
function create_admission_period() {
    global $conn;
    need(preg_match('/^.{1,200}$/us',value('ten_dot')), 'Tên đợt phải có từ 1 đến 200 ký tự.');
    need(ctype_digit(value('ky_thi_id')), 'Chọn kỳ thi hợp lệ.');
    // Serialize manual primary-key allocation for the legacy schema.
    rows('SELECT id FROM ky_thi ORDER BY id FOR UPDATE');
    need(one('SELECT id FROM ky_thi WHERE id=?',array(value('ky_thi_id'))), 'Kỳ thi không tồn tại.');
    foreach(array('ngay_mo','ngay_dong') as $key){
        need(preg_match('/^\d{4}-\d{2}-\d{2}$/',value($key)), 'Ngày đăng ký không hợp lệ.');
        $parts=explode('-',value($key));
        need(checkdate((int)$parts[1],(int)$parts[2],(int)$parts[0]), 'Ngày không tồn tại.');
    }
    need(value('ngay_mo')<=value('ngay_dong'), 'Ngày kết thúc phải từ ngày bắt đầu trở đi.');
    need(in_array(value('trang_thai'),array('mo','khoa')), 'Trạng thái đợt không hợp lệ.');
    need(is_numeric(value('delta'))&&value('delta')>=0&&value('delta')<=10, 'Delta phải từ 0 đến 10.');
    $configuration=null;
    if(value('full_configuration')==='1'){require_once dirname(__FILE__).'/periods_config.php';$configuration=period_read_configuration();}
    $next=one('SELECT COALESCE(MAX(id),0)+1 AS id FROM dot_tuyen_sinh');
    run_sql('INSERT INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES (?,?,?,?,?,?,?)',array($next['id'],value('ky_thi_id'),value('ten_dot'),value('ngay_mo'),value('ngay_dong'),value('delta'),value('trang_thai')));
    if($configuration!==null)run_sql('INSERT INTO dot_cau_hinh (dot_id,cau_hinh) VALUES (?,?)',array($next['id'],json_encode($configuration)));
    return (int)$next['id'];
}
