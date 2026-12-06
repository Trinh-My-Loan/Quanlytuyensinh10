<?php
if (!isset($page)) exit;
$titles=array('index'=>'Cổng thông tin tuyển sinh lớp 10','dangkynguyenvong'=>'Đăng ký nguyện vọng','demo_quan_ly_phach'=>'Quản lý phách bài thi','nhapdiem'=>'Nhập điểm thi','trangchuthuky'=>'Thư ký hội đồng chấm thi','trangchucanbo'=>'Quản lý tuyển sinh','xt'=>'Chỉ tiêu và xét tuyển');
$title=isset($titles[$page])?$titles[$page]:'Tuyển sinh lớp 10';
?>
<!doctype html><html lang="vi"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title><?php echo h($title); ?></title><link rel="stylesheet" href="../CSS/ungdung.css?v=20261130-blue-5"></head><body>
<header><div><strong>HỆ THỐNG TUYỂN SINH LỚP 10</strong><small>Sở Giáo dục và Đào tạo TP. Hồ Chí Minh</small></div><div><?php echo $account?h($account['hoten']):'Cổng thông tin'; ?></div></header>
<nav><a href="index.php">Trang chủ</a><?php
if (allowed(array('thisinh'))) echo '<a href="dangkynguyenvong.php">Đăng ký nguyện vọng</a>';
if (allowed($staff)) echo '<a href="trangchucanbo.php">Quản lý hồ sơ</a><a href="xt.php?tab=0">Chỉ tiêu & xét tuyển</a>';
if (allowed($markers)) echo '<a href="demo_quan_ly_phach.php">Quản lý phách</a><a href="nhapdiem.php">Nhập điểm</a><a href="trangchuthuky.php">Thư ký & thống kê</a>';
if ($account) { start_form('logout'); echo '<button>Đăng xuất</button></form>'; } else echo '<a href="dangnhap.php">Đăng nhập</a>';
?></nav><main><h1><?php echo h($title); ?></h1>
<?php if ($notice) echo '<p class="success" role="status">'.h($notice).'</p>'; if ($error) echo '<p class="error" role="alert">'.h($error).'</p>'; ?>
<?php
if ($page==='index') {
    echo '<section><h2>Tin tức và thông báo</h2>';
    foreach (rows('SELECT * FROM thong_bao ORDER BY ngay_dang DESC,id DESC') as $r) echo '<article><small>'.h($r['ngay_dang']).' · '.h($r['loai']).'</small><h3>'.h($r['tieu_de']).'</h3><p>'.nl2br(h($r['noi_dung'])).'</p></article>';
    echo '</section><section><h2>Trường THPT và chỉ tiêu</h2>';
    table_data(rows('SELECT t.ma_truong AS `Mã trường`,t.ten_truong AS `Trường`,dt.ten_dot AS `Đợt`,ct.so_luong AS `Chỉ tiêu` FROM chi_tieu ct JOIN truong t ON t.id=ct.truong_id JOIN dot_tuyen_sinh dt ON dt.id=ct.dot_id'));
    echo '</section><section><h2>Tra cứu kết quả đã công bố</h2><form method="get">';
    field('Số báo danh','sbd',isset($_GET['sbd'])?$_GET['sbd']:''); field('Số định danh cá nhân','dinh_danh','','text','required'); echo '<button>Tra cứu</button></form>';
    if (!empty($_GET['sbd']) && !empty($_GET['dinh_danh'])) table_data(rows('SELECT hs.so_bao_danh AS `SBD`,ts.ho_ten AS `Họ tên`,dt.ten_dot AS `Đợt`,k.diem_xet_tuyen AS `Điểm`,t.ten_truong AS `Trường trúng tuyển`,k.thu_tu_trung_tuyen AS `NV`,k.trang_thai AS `Kết quả` FROM ket_qua_xet_tuyen k JOIN ho_so hs ON hs.id=k.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN dot_tuyen_sinh dt ON dt.id=k.dot_id LEFT JOIN truong t ON t.id=k.truong_trung_tuyen_id WHERE k.da_cong_bo=1 AND hs.so_bao_danh=? AND ts.so_dinh_danh=?',array($_GET['sbd'],$_GET['dinh_danh'])));
    echo '</section>';
} elseif ($page==='dangkynguyenvong') {
    $profiles=rows('SELECT hs.id,CONCAT(kt.ten_ky_thi,\' · SBD \',COALESCE(NULLIF(hs.so_bao_danh,\'\'),\'Chưa cấp\')) AS ten FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN ky_thi kt ON kt.id=hs.ky_thi_id WHERE ts.user_id=? ORDER BY CASE WHEN hs.so_bao_danh=? THEN 0 ELSE 1 END,hs.id DESC',array($account['id'],$account['username']));
    if (!$profiles) echo '<p>Chưa có hồ sơ tuyển sinh liên kết tài khoản. Liên hệ cán bộ.</p>';
    else {
        $candidate_default=candidate_default_profile($account['id']);
        if($_SERVER['REQUEST_METHOD']!=='POST'&&!isset($_GET['ho_so_id'])&&$candidate_default)$profiles_default=$candidate_default['id'];
        $hid=isset($_POST['ho_so_id'])?value('ho_so_id'):(isset($_GET['ho_so_id'])?$_GET['ho_so_id']:(isset($profiles_default)?$profiles_default:$profiles[0]['id']));
        // Old bookmarks may refer to a profile outside the current account.
        // Only GET navigation falls back; POST ownership checks stay unchanged.
        if($_SERVER['REQUEST_METHOD']!=='POST'){
            $owned_profile_ids=array();foreach($profiles as $owned_profile)$owned_profile_ids[]=(string)$owned_profile['id'];
            if(!is_scalar($hid)||!in_array((string)$hid,$owned_profile_ids,true))$hid=$profiles[0]['id'];
        }
        $profile=one('SELECT ts.*,hs.id AS ho_so_id,hs.ky_thi_id,hs.so_bao_danh,hs.trang_thai AS trang_thai_ho_so,t.ten_truong,t.ma_truong,hs.khu_vuc_id,kv.ten_khu_vuc,COALESCE(kv.diem_uu_tien,0) AS diem_khu_vuc FROM thi_sinh ts JOIN ho_so hs ON hs.thi_sinh_id=ts.id JOIN truong t ON t.id=ts.truong_thcs_id LEFT JOIN khu_vuc kv ON kv.id=hs.khu_vuc_id WHERE ts.user_id=? AND hs.id=?',array($account['id'],$hid));
        echo '<form method="get" class="filters">'; select_rows('Hồ sơ','ho_so_id',$profiles,$hid,false); echo '<button>Xem hồ sơ</button></form>';
        if ($profile) {
            $dots=rows('SELECT id,ten_dot AS ten FROM dot_tuyen_sinh WHERE ky_thi_id=? ORDER BY CASE WHEN trang_thai=\'mo\' AND CURDATE() BETWEEN ngay_mo AND ngay_dong THEN 0 WHEN trang_thai=\'mo\' THEN 1 ELSE 2 END,ngay_mo DESC,id DESC',array($profile['ky_thi_id']));
            $did=isset($_POST['dot_id'])?value('dot_id'):(isset($_GET['dot_id'])?$_GET['dot_id']:($dots?$dots[0]['id']:0));
            if($_SERVER['REQUEST_METHOD']!=='POST'){
                $profile_dot_ids=array();foreach($dots as $profile_dot)$profile_dot_ids[]=(string)$profile_dot['id'];
                if(!is_scalar($did)||!in_array((string)$did,$profile_dot_ids,true))$did=$dots?$dots[0]['id']:0;
            }
            $dot=one('SELECT * FROM dot_tuyen_sinh WHERE id=? AND ky_thi_id=?',array($did,$profile['ky_thi_id']));
            echo '<section><h2>Thông tin thí sinh</h2>'; table_data(array(array('Họ tên'=>$profile['ho_ten'],'Ngày sinh'=>$profile['ngay_sinh'],'Số định danh'=>$profile['so_dinh_danh'],'Lớp'=>$profile['lop'],'Trường THCS'=>$profile['ten_truong'],'SBD'=>$profile['so_bao_danh'],'Trạng thái'=>$profile['trang_thai_ho_so']))); echo '</section>';
            echo '<form method="get" class="filters"><input type="hidden" name="ho_so_id" value="'.h($hid).'">';select_rows('Đợt tuyển sinh','dot_id',$dots,$did,false);echo '<button>Xem đợt</button></form>';
            if ($dot) {
                echo '<section><h2>Thông tin liên hệ và nguyện vọng</h2><p>Thời gian: '.h($dot['ngay_mo']).' đến '.h($dot['ngay_dong']).' · Trạng thái: '.h($dot['trang_thai']).'</p>';
                if (date('Y-m-d')<$dot['ngay_mo'] || date('Y-m-d')>$dot['ngay_dong']) echo '<p class="error">Ngoài thời gian đăng ký. Cán bộ có thể điều chỉnh lịch trong phần cấu hình đợt để kiểm thử.</p>';
                start_form('save_nv');echo '<input type="hidden" name="ho_so_id" value="'.h($hid).'"><input type="hidden" name="dot_id" value="'.h($did).'"><div class="grid">';
                $fields=array('dien_thoai_1'=>'SĐT liên hệ 1 *','dien_thoai_2'=>'SĐT liên hệ 2','dien_thoai_3'=>'SĐT liên hệ 3','email'=>'Email *','tinh_thanh'=>'Tỉnh / Thành *','phuong_xa'=>'Phường / Xã *','dia_chi'=>'Số nhà, đường');
                foreach ($fields as $k=>$label) field($label,$k,isset($_POST[$k])?value($k):$profile[$k],$k==='email'?'email':'text',in_array($k,array('dien_thoai_1','email','tinh_thanh','phuong_xa'))?'required':'');
                echo '</div><p>Chọn tối đa 3 trường khác nhau, theo thứ tự ưu tiên.</p>';
                $schools=candidate_wish_schools($did);
                $nv=rows('SELECT thu_tu,truong_id FROM nguyen_vong WHERE ho_so_id=? AND dot_id=?',array($hid,$did)); $selected=array(); foreach ($nv as $n) $selected[$n['thu_tu']]=$n['truong_id'];
                for ($i=1;$i<=3;$i++) select_rows('Nguyện vọng '.$i,'nv'.$i,$schools,isset($_POST['nv'.$i])?value('nv'.$i):(isset($selected[$i])?$selected[$i]:''));
                echo '<button>Lưu nguyện vọng</button></form></section>';
            }
            echo '<section><h2>Kết quả đã công bố</h2>';table_data(rows('SELECT dt.ten_dot AS `Đợt`,k.diem_xet_tuyen AS `Điểm`,t.ten_truong AS `Trường`,k.thu_tu_trung_tuyen AS `NV`,k.trang_thai AS `Kết quả` FROM ket_qua_xet_tuyen k JOIN dot_tuyen_sinh dt ON dt.id=k.dot_id LEFT JOIN truong t ON t.id=k.truong_trung_tuyen_id WHERE k.ho_so_id=? AND k.da_cong_bo=1',array($hid))); echo '</section>';
        }
    }
} elseif ($page==='demo_quan_ly_phach') {
    $dd=isset($_GET['dia_diem'])?$_GET['dia_diem']:''; $room=isset($_GET['phong'])?$_GET['phong']:''; $subject=isset($_GET['mon'])?$_GET['mon']:''; $bagid=isset($_GET['tui'])?$_GET['tui']:'';
    echo '<section><form method="get" class="filters">';
    select_rows('Địa điểm thi','dia_diem',rows('SELECT id,ten_dia_diem AS ten FROM dia_diem_thi'),$dd);
    select_rows('Phòng thi','phong',rows('SELECT p.id,CONCAT(dd.ma_dia_diem,\' / \',p.ten_phong) AS ten FROM phong_thi p JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id WHERE (?=\'\' OR p.dia_diem_id=?)',array($dd,$dd)),$room);
    select_rows('Môn thi','mon',rows('SELECT id,ten_mon AS ten FROM mon_thi'),$subject);
    $bags=rows('SELECT t.id,t.ma_tui AS ten FROM tui_bai_thi t JOIN phong_thi p ON p.id=t.phong_id WHERE (?=\'\' OR p.dia_diem_id=?) AND (?=\'\' OR p.id=?) AND (?=\'\' OR t.mon_id=?)',array($dd,$dd,$room,$room,$subject,$subject));
    select_rows('Túi bài thi','tui',$bags,$bagid); echo '<button>Lọc / xem danh sách</button><a href="demo_quan_ly_phach.php">Đặt lại bộ lọc</a></form></section>';
    $bag=false; foreach ($bags as $b) if ($b['id']==$bagid) $bag=one('SELECT * FROM tui_bai_thi WHERE id=?',array($bagid));
    if ($bag) {
        echo '<section><h2>'.h($bag['ma_tui']).'</h2><p>Trạng thái: '.h($bag['trang_thai']).'</p>';
        table_data(rows('SELECT b.ma_bai_thi AS `Mã bài thi`,hs.so_bao_danh AS `SBD`,b.so_phach AS `Số phách`,b.trang_thai_phach AS `Trạng thái`,b.vang_thi AS `Vắng thi`,d.diem AS `Điểm` FROM bai_thi b JOIN ho_so hs ON hs.id=b.ho_so_id LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE b.tui_id=? ORDER BY b.id',array($bagid)));
        echo '<div class="grid">';start_form('issue'); echo '<h3>Cấp phách tự động</h3><input type="hidden" name="tui_id" value="'.h($bagid).'"><p>Cấp cho bài chưa có phách, bỏ qua bài vắng.</p><button data-confirm="Xác nhận cấp phách và lưu vào database?">Xác nhận cấp phách</button></form>';
        start_form('cancel');echo '<h3>Hủy phách</h3><input type="hidden" name="tui_id" value="'.h($bagid).'">';field('Lý do hủy *','ly_do','','text','required maxlength="255"');echo '<button class="danger" data-confirm="Hủy số phách của các bài trong túi này?">Xác nhận hủy phách</button></form></div><p class="muted">Không thể thay đổi phách khi túi đang/đã chấm hoặc đã có bản ghi điểm.</p></section><section><h2>Lịch sử cấp / hủy</h2>';
        table_data(rows('SELECT b.ma_bai_thi AS `Bài thi`,n.thao_tac AS `Thao tác`,n.so_phach AS `Phách`,n.ly_do AS `Lý do`,u.hoten AS `Người thực hiện`,n.thoi_gian AS `Thời gian` FROM nhat_ky_phach n JOIN bai_thi b ON b.id=n.bai_thi_id JOIN users u ON u.id=n.nguoi_thuc_hien WHERE b.tui_id=? ORDER BY n.id DESC',array($bagid)));echo '</section>';
    } else echo '<p>Chọn bộ lọc và túi bài thi rồi bấm xem danh sách.</p>';
} elseif ($page==='nhapdiem' || $page==='trangchuthuky') {
    $kid=isset($_GET['ky_thi'])?$_GET['ky_thi']:1; $search=isset($_GET['q'])?trim($_GET['q']):''; $bid=isset($_GET['tui'])?$_GET['tui']:'';
    echo '<section><form method="get" class="filters">';select_rows('Kỳ thi','ky_thi',rows('SELECT id,ten_ky_thi AS ten FROM ky_thi'),$kid,false);
    field('Tìm SBD, mã học sinh, họ tên hoặc số phách','q',$search);
    select_rows('Túi bài thi','tui',rows('SELECT id,ma_tui AS ten FROM tui_bai_thi'),$bid);echo '<button>Tra cứu</button></form></section>';
    $exams=rows('SELECT b.id,CONCAT(hs.so_bao_danh,\' · \',ts.ho_ten,\' · \',m.ten_mon,\' · Phách \',b.so_phach) AS ten FROM bai_thi b JOIN ho_so hs ON hs.id=b.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN mon_thi m ON m.id=b.mon_id WHERE hs.ky_thi_id=? AND b.vang_thi=0 AND b.trang_thai_phach=\'da_cap\' AND (?=\'\' OR b.tui_id=?) ORDER BY hs.so_bao_danh,m.id',array($kid,$bid,$bid));
    $edit=isset($_GET['bai'])?$_GET['bai']:'';
    $current=one('SELECT b.id,d.diem,d.ghi_chu FROM bai_thi b LEFT JOIN diem_thi d ON d.bai_thi_id=b.id JOIN ho_so hs ON hs.id=b.ho_so_id WHERE b.id=? AND hs.ky_thi_id=?',array($edit,$kid));
    echo '<section><h2>Nhập / cập nhật điểm</h2>';start_form('save_score');select_rows('Bài thi đã cấp phách','bai_thi_id',$exams,$edit);field('Điểm (0–10, bước 0.25)','diem',$current?$current['diem']:'','number','required min="0" max="10" step="0.25"');field('Ghi chú','ghi_chu',$current?$current['ghi_chu']:'','text','maxlength="255"');echo '<button>Lưu điểm</button></form><p class="muted">Bài vắng giữ điểm trống. Đợt đã xét hoặc công bố phải mở lại trước khi sửa điểm.</p></section>';
    echo '<section><h2>Danh sách bài thi và điểm</h2>';
    $data=rows('SELECT b.id AS `ID bài`,hs.so_bao_danh AS `SBD`,ts.ho_ten AS `Họ tên`,m.ten_mon AS `Môn`,t.ma_tui AS `Túi`,b.so_phach AS `Phách`,b.vang_thi AS `Vắng`,d.diem AS `Điểm`,d.ghi_chu AS `Ghi chú` FROM bai_thi b JOIN ho_so hs ON hs.id=b.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id JOIN mon_thi m ON m.id=b.mon_id JOIN tui_bai_thi t ON t.id=b.tui_id LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE hs.ky_thi_id=? AND (?=\'\' OR b.tui_id=?) AND (hs.so_bao_danh LIKE ? OR ts.ho_ten LIKE ? OR ts.ma_hoc_sinh LIKE ? OR b.so_phach LIKE ?) ORDER BY hs.so_bao_danh,m.id',array($kid,$bid,$bid,'%'.$search.'%','%'.$search.'%','%'.$search.'%','%'.$search.'%'));
    table_data($data);echo '<p>Chọn bài để nạp điểm hiện tại:</p><div class="links">';foreach ($data as $r) echo '<a href="'.h($page).'.php?ky_thi='.h($kid).'&amp;bai='.h($r['ID bài']).'">'.h($r['SBD'].' · '.$r['Môn']).'</a>';echo '</div></section>';
    echo '<section><h2>Nhập điểm hàng loạt từ Excel qua CSV</h2><p>Tải mẫu CSV UTF-8 gồm SoPhach đã điền sẵn và Diem. Chỉ điền điểm rồi upload lại đúng túi; có thể thêm cột GhiChu nếu cần. Dòng chưa có điểm được bỏ qua. Nếu có dòng lỗi, toàn bộ lần nhập sẽ không được lưu.</p>';
    if ($bid) echo '<p><a href="'.h($page).'.php?download=scores&amp;tui='.h($bid).'">Tải mẫu CSV của túi đang lọc</a></p>';
    echo '<form method="post" enctype="multipart/form-data">';csrf_field();echo '<input type="hidden" name="action" value="import_scores">';select_rows('Túi nhận điểm','tui_id',rows('SELECT id,ma_tui AS ten FROM tui_bai_thi'),$bid);echo '<label>File CSV UTF-8 (tối đa 2 MB)<input type="file" name="csv" accept=".csv" required></label><button>Kiểm tra và nhập điểm</button></form></section>';
    echo '<section><h2>Thống kê chấm thi</h2>';table_data(rows('SELECT m.ten_mon AS `Môn`,COUNT(b.id) AS `Số bài`,SUM(b.vang_thi) AS `Vắng`,COUNT(d.diem) AS `Đã có điểm`,ROUND(AVG(d.diem),2) AS `Điểm TB` FROM bai_thi b JOIN ho_so hs ON hs.id=b.ho_so_id JOIN mon_thi m ON m.id=b.mon_id LEFT JOIN diem_thi d ON d.bai_thi_id=b.id WHERE hs.ky_thi_id=? GROUP BY m.id,m.ten_mon',array($kid)));echo '</section>';
} elseif ($page==='xt' || $page==='trangchucanbo') {
    $did=isset($_GET['dot_id'])?$_GET['dot_id']:1;
    echo '<form method="get" class="filters">';select_rows('Đợt tuyển sinh','dot_id',rows('SELECT id,ten_dot AS ten FROM dot_tuyen_sinh'),$did,false);echo '<button>Xem đợt</button></form>';
    $dt=one('SELECT * FROM dot_tuyen_sinh WHERE id=?',array($did));
    if ($dt) {
        echo '<section><h2>Cấu hình đợt</h2><p>Trạng thái hiện tại: <strong>'.h($dt['trang_thai']).'</strong></p>';start_form('config');echo '<input type="hidden" name="dot_id" value="'.h($did).'"><div class="grid">';field('Tên đợt','ten_dot',$dt['ten_dot'],'text','required');field('Ngày mở','ngay_mo',$dt['ngay_mo'],'date','required');field('Ngày đóng','ngay_dong',$dt['ngay_dong'],'date','required');field('Delta','delta',$dt['delta'],'number','min="0" max="10" step="0.1" required');select_rows('Trạng thái mới','trang_thai',array(array('id'=>'mo','ten'=>'Mở nhận hồ sơ'),array('id'=>'khoa','ten'=>'Khóa để xét tuyển')),$dt['trang_thai'],false);echo '</div><button data-confirm="Lưu cấu hình sẽ xóa kết quả xét tuyển cũ của đợt. Tiếp tục?">Lưu cấu hình</button></form><p class="muted">Để test đăng ký, đặt khoảng ngày bao gồm hôm nay và mở đợt. Lưu cấu hình sẽ gỡ công bố và xóa kết quả cũ.</p></section>';
        echo '<section><h2>Hồ sơ thí sinh</h2><form method="get" class="filters"><input type="hidden" name="dot_id" value="'.h($did).'">';field('Tìm họ tên hoặc SBD','q',isset($_GET['q'])?$_GET['q']:'');echo '<button>Tìm</button></form>';
        $q=isset($_GET['q'])?'%'.$_GET['q'].'%':'%';
        $profile_panel=isset($_GET['panel'])?$_GET['panel']:'';
        $profile_filter=$profile_panel==='hosodaduyet'?" AND hs.trang_thai='da_duyet'":($profile_panel==='duyethoso'?" AND hs.trang_thai='da_nop'":'');
        table_data(rows('SELECT hs.id AS `ID`,hs.so_bao_danh AS `SBD`,ts.ho_ten AS `Họ tên`,hs.trang_thai AS `Trạng thái`,ts.dien_thoai_1 AS `SĐT`,ts.email AS `Email` FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE hs.ky_thi_id=?'.$profile_filter.' AND (hs.so_bao_danh LIKE ? OR ts.ho_ten LIKE ?)',array($dt['ky_thi_id'],$q,$q)));
        if($page!=='trangchucanbo'||$profile_panel==='duyethoso'){start_form('review');echo '<input type="hidden" name="dot_id" value="'.h($did).'">';select_rows('Hồ sơ','ho_so_id',rows('SELECT hs.id,CONCAT(hs.so_bao_danh,\' · \',ts.ho_ten) AS ten FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE hs.ky_thi_id=?',array($dt['ky_thi_id'])),0);select_rows('Trạng thái','status',array(array('id'=>'da_duyet','ten'=>'Đã duyệt'),array('id'=>'tu_choi','ten'=>'Từ chối'),array('id'=>'da_khoa','ten'=>'Đã khóa')),0,false);echo '<button>Cập nhật hồ sơ</button></form>';}echo '</section>';
        echo '<section><h2>Chỉ tiêu và điểm chuẩn</h2>';table_data(rows('SELECT t.ma_truong AS `Mã`,t.ten_truong AS `Trường`,c.so_luong AS `Chỉ tiêu`,c.diem_chuan_nv1 AS `Điểm NV1`,c.diem_chuan_nv2 AS `Điểm NV2`,c.diem_chuan_nv3 AS `Điểm NV3`,(SELECT COUNT(*) FROM nguyen_vong nv WHERE nv.dot_id=c.dot_id AND nv.truong_id=c.truong_id AND nv.thu_tu=1) AS `Đăng ký NV1` FROM chi_tieu c JOIN truong t ON t.id=c.truong_id WHERE c.dot_id=?',array($did)));
        start_form('quota');echo '<input type="hidden" name="dot_id" value="'.h($did).'">';select_rows('Trường THPT','truong_id',rows('SELECT id,ten_truong AS ten FROM truong WHERE cap_hoc=\'THPT\''),0);field('Chỉ tiêu','so_luong','','number','min="1" required');for($i=1;$i<=3;$i++)field('Điểm chuẩn NV'.$i,'dc'.$i,'','number','min="0" max="99" step="0.25" required');echo '<button>Lưu chỉ tiêu / điểm chuẩn</button></form></section>';
        echo '<section><h2>Xét tuyển và công bố</h2><p>Xét lần lượt NV1 → NV2 → NV3, điểm cao trước; bằng điểm ưu tiên ID hồ sơ nhỏ hơn. Chỉ xét hồ sơ đã duyệt/khóa, đủ môn, không vắng và mọi điểm lớn hơn 0. Điểm chuẩn lấy từ cấu hình từng trường; Delta được dùng khi điểm chuẩn NV2/NV3 để trống trong dữ liệu.</p><div class="grid">';
        start_form('admit');echo '<input type="hidden" name="dot_id" value="'.h($did).'"><button data-confirm="Chạy lại xét tuyển sẽ thay thế kết quả cũ. Tiếp tục?">Chạy xét tuyển toàn đợt</button></form>';
        start_form('publish');echo '<input type="hidden" name="dot_id" value="'.h($did).'"><button data-confirm="Công bố kết quả cho thí sinh tra cứu?">Công bố kết quả</button></form></div>';
        table_data(rows('SELECT hs.so_bao_danh AS `SBD`,ts.ho_ten AS `Họ tên`,k.diem_xet_tuyen AS `Điểm XT`,t.ten_truong AS `Trường`,k.thu_tu_trung_tuyen AS `NV`,k.trang_thai AS `Kết quả`,k.da_cong_bo AS `Công bố`,k.ghi_chu AS `Ghi chú` FROM ket_qua_xet_tuyen k JOIN ho_so hs ON hs.id=k.ho_so_id JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id LEFT JOIN truong t ON t.id=k.truong_trung_tuyen_id WHERE k.dot_id=? ORDER BY k.diem_xet_tuyen DESC',array($did)));echo '</section>';
        echo '<section><h2>Địa điểm và phòng thi</h2>';table_data(rows('SELECT dd.ten_dia_diem AS `Điểm thi`,p.ten_phong AS `Phòng`,p.suc_chua AS `Sức chứa`,COUNT(pp.ho_so_id) AS `Đã xếp` FROM phong_thi p JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id LEFT JOIN phan_phong pp ON pp.phong_id=p.id WHERE dd.ky_thi_id=? GROUP BY p.id,dd.ten_dia_diem,p.ten_phong,p.suc_chua',array($dt['ky_thi_id'])));echo '</section><section><h2>Hội đồng và phân công</h2>';table_data(rows('SELECT hd.ten_hoi_dong AS `Hội đồng`,u.hoten AS `Họ tên`,pc.nhiem_vu AS `Nhiệm vụ` FROM phan_cong pc JOIN hoi_dong hd ON hd.id=pc.hoi_dong_id JOIN users u ON u.id=pc.user_id WHERE hd.ky_thi_id=?',array($dt['ky_thi_id'])));echo '</section>';
    } else echo '<p>Không tìm thấy đợt tuyển sinh.</p>';
}
?>
</main><footer>Hệ thống tuyển sinh lớp 10 · Dữ liệu được đọc và lưu trong MySQL</footer><script>document.querySelectorAll('[data-confirm]').forEach(function(b){b.addEventListener('click',function(e){if(!confirm(b.getAttribute('data-confirm')))e.preventDefault();});});</script></body></html>
