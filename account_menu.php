<?php
function account_menu(){
    global $account;
    if(!$account)return;
    static $assets=false;
    if(!$assets){echo '<link rel="stylesheet" href="../CSS/account-menu.css?v=20261205"><script src="../JS/account-menu.js?v=20261205" defer></script>';$assets=true;}
    $candidate=$account['role']==='thisinh';
    $profile=$candidate?'dangkynguyenvong.php?panel=hoso':'taikhoan.php';
    $password=$candidate?'dangkynguyenvong.php?panel=matkhau':'taikhoan.php?panel=matkhau';
    echo '<details class="account-menu"><summary aria-label="Menu tài khoản"><svg class="account-menu-avatar" viewBox="0 0 40 40" aria-hidden="true"><circle cx="20" cy="20" r="20" fill="currentColor"/><circle cx="20" cy="14" r="5" fill="#318ff3"/><path d="M9 32c0-12 22-12 22 0" fill="#318ff3"/></svg><span>'.h($account['hoten']).'</span><svg class="account-menu-chevron" viewBox="0 0 16 16" aria-hidden="true"><path d="m3 6 5 5 5-5" fill="none" stroke="currentColor" stroke-width="2"/></svg></summary><div class="account-menu-popup"><a href="'.h($profile).'">'.($candidate?'Hồ sơ thí sinh':'Thông tin cá nhân').'</a><a href="'.h($password).'">Đổi mật khẩu</a>';
    start_form('logout');echo '<button type="submit">Đăng xuất</button></form></div></details>';
}
