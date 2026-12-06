$ErrorActionPreference = 'Stop'
$projectPath = Split-Path $PSScriptRoot -Parent
$runtimePath = Join-Path $PSScriptRoot 'runtime'
New-Item -ItemType Directory -Force -Path (Join-Path $runtimePath 'sessions') | Out-Null
$seedText = [System.IO.File]::ReadAllText((Join-Path $projectPath 'database/ql_tuyensinh10.sql')).Replace('ql_tuyensinh10','ql_tuyensinh10_integration')
$seedText += "`n" + [System.IO.File]::ReadAllText((Join-Path $projectPath 'database/doidang_phach.sql')).Replace('ql_tuyensinh10','ql_tuyensinh10_integration')
foreach ($migration in @('dot_cau_hinh.sql','quanly_diadiem.sql','quanly_phongthi.sql','lich_phancong_chamthi.sql','phancong_tui_chamthi.sql','canbo_hoidong.sql','ho_so_tiep_nhan.sql','hoso_chua_cap_sbd.sql','gioitinh_thisinh.sql','thi_sinh_anh.sql','don_phuc_khao.sql','ho_so_tai_lieu.sql','phong_thi_van_hanh.sql','dia_diem_thong_tin.sql','chi_tieu_dashboard.sql','sbd_lich_su.sql','truong_thong_tin.sql')) {
    $seedText += "`n" + [System.IO.File]::ReadAllText((Join-Path $projectPath ('database/' + $migration))).TrimStart([char]0xFEFF)
}
$seedPath = Join-Path $runtimePath 'seed.sql'
[System.IO.File]::WriteAllText($seedPath,$seedText,(New-Object System.Text.UTF8Encoding($false)))
& C:/wamp/bin/mysql/mysql5.0.51b/bin/mysql.exe -h 127.0.0.1 -u root --default-character-set=utf8 -e ('source ' + $seedPath.Replace('\','/'))
if ($LASTEXITCODE -ne 0) { throw 'Cannot prepare test database.' }
$env:QL_DATABASE_NAME='ql_tuyensinh10_integration'
try {
    & php (Join-Path $projectPath 'database/doidang_phach.php')
    if ($LASTEXITCODE -ne 0) { throw 'Cannot migrate test phach format.' }
} finally { Remove-Item Env:QL_DATABASE_NAME -ErrorAction SilentlyContinue }
Write-Output 'Test database: ql_tuyensinh10_integration. Main database unchanged.'
