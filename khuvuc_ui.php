<?php
function region_settings($ky_id){
    if(!allowed(array('canbo','admin')))return;
    $areas=rows('SELECT id,ten_khu_vuc AS ten,diem_uu_tien FROM khu_vuc ORDER BY ten_khu_vuc');
    echo '<div class="data-content"><p>Điểm khu vực cộng vào tổng điểm xét tuyển theo hồ sơ thí sinh. Mức mặc định là 0; cán bộ nhập mức áp dụng. Không sửa được khi có đợt đã xét/công bố liên quan.</p>';
    foreach($areas as $a){start_form('save_region');echo '<input type="hidden" name="khu_vuc_id" value="'.(int)$a['id'].'">';field('Khu vực','ten_khu_vuc',$a['ten'],'text','required maxlength="100"');field('Điểm ưu tiên cộng thêm','diem_khu_vuc',$a['diem_uu_tien'],'number','required min="0" max="99.99" step="0.01"');echo '<button>Lưu khu vực</button></form><hr style="border:0;border-top:1px solid #edf1f5;margin:20px 0">';}
    echo '<details><summary>Thêm khu vực mới</summary>';start_form('save_region');field('Tên khu vực','ten_khu_vuc','','text','required maxlength="100"');field('Điểm ưu tiên','diem_khu_vuc','0','number','required min="0" max="99.99" step="0.01"');echo '<button>Thêm khu vực</button></form></details><h3>Gán khu vực cho trường</h3>';
    start_form('assign_school_region');select_rows('Trường THPT','truong_id',rows('SELECT id,ten_truong AS ten FROM truong WHERE cap_hoc=\'THPT\''),0);select_rows('Khu vực','khu_vuc_id',$areas,0);echo '<button>Cập nhật khu vực trường</button></form>';
    table_data(rows('SELECT t.ten_truong AS `Trường`,kv.ten_khu_vuc AS `Khu vực` FROM truong t LEFT JOIN khu_vuc kv ON kv.id=t.khu_vuc_id WHERE t.cap_hoc=\'THPT\''));
    echo '<h3>Khu vực ưu tiên theo hồ sơ</h3>';start_form('assign_profile_region');
    select_rows('Thí sinh','ho_so_id',rows('SELECT hs.id,CONCAT(hs.so_bao_danh,\' · \',ts.ho_ten) AS ten FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id WHERE hs.ky_thi_id=?',array($ky_id)),0);select_rows('Khu vực ưu tiên','khu_vuc_id',$areas,0);echo '<button>Cập nhật khu vực thí sinh</button></form>';
    table_data(rows('SELECT hs.so_bao_danh AS `SBD`,ts.ho_ten AS `Họ tên`,kv.ten_khu_vuc AS `Khu vực ưu tiên`,kv.diem_uu_tien AS `Điểm cộng` FROM ho_so hs JOIN thi_sinh ts ON ts.id=hs.thi_sinh_id LEFT JOIN khu_vuc kv ON kv.id=hs.khu_vuc_id WHERE hs.ky_thi_id=?',array($ky_id)));echo '</div>';
}
