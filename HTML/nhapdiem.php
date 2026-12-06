<?php require_once dirname(__FILE__).'/../app.php'; require dirname(__FILE__).'/../ui.php'; ?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Phân hệ Nhập Điểm & Import Excel - Cán bộ Tuyển sinh</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; font-family: 'Plus Jakarta Sans', sans-serif; }
        body { background-color: var(--theme-surface-soft); color: #1e293b; display: flex; flex-direction: column; min-height: 100vh; }

        /* Top Header */
        .top-navbar {
            background: linear-gradient(135deg, var(--theme-primary), var(--theme-primary-light));
            color: white;
            padding: 12px 24px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .navbar-brand { display: flex; align-items: center; gap: 10px; font-size: 17px; font-weight: 700; }
        .user-badge { background: rgba(255,255,255,0.2); padding: 5px 12px; border-radius: 20px; font-size: 13px; font-weight: 600; }

        /* Main Layout 2 Cột: Trái (Import Excel), Phải (Nhập điểm thủ công) */
        .main-layout {
            padding: 24px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            flex: 1;
        }

        .panel-card {
            background: #ffffff;
            border-radius: 12px;
            border: 1px solid var(--theme-border);
            padding: 24px;
            box-shadow: 0 2px 6px rgba(0,0,0,0.02);
            height: fit-content;
        }

        .panel-title {
            font-size: 15px;
            font-weight: 700;
            color: var(--theme-primary);
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 8px;
            text-transform: uppercase;
        }

        /* Vùng kéo thả file Excel (Upload Box) */
        .upload-dropzone {
            border: 2px dashed var(--theme-input-border);
            border-radius: 12px;
            padding: 40px 20px;
            text-align: center;
            background: var(--theme-surface-soft);
            cursor: pointer;
            transition: all 0.2s;
            margin-bottom: 16px;
        }
        .upload-dropzone:hover {
            border-color: var(--theme-primary);
            background: var(--theme-accent-soft);
        }
        .upload-dropzone i {
            font-size: 40px;
            color: var(--theme-primary);
            margin-bottom: 12px;
        }
        .upload-dropzone p {
            font-size: 13.5px;
            color: #475569;
            margin-bottom: 6px;
        }
        .upload-dropzone span {
            font-size: 12px;
            color: #94a3b8;
        }

        /* Form Nhập điểm thủ công */
        .form-group {
            margin-bottom: 16px;
        }
        .form-label {
            display: block;
            font-size: 13px;
            font-weight: 600;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-control {
            width: 100%;
            height: 42px;
            padding: 0 14px;
            border: 1px solid var(--theme-input-border);
            border-radius: 8px;
            font-size: 13.5px;
            outline: none;
            background: var(--theme-surface-soft);
        }
        .form-control:focus {
            background: white;
            border-color: var(--theme-primary);
            box-shadow: 0 0 0 3px rgba(72, 121, 205, 0.1);
        }

        .scores-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }

        .btn-action {
            width: 100%;
            height: 44px;
            background: var(--theme-primary);
            color: white;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
            transition: background 0.2s;
            margin-top: 10px;
        }
        .btn-action:hover {
            background: var(--theme-primary-hover);
        }

        .btn-excel {
            background: #10b981;
        }
        .btn-excel:hover {
            background: #059669;
        }

        .note-text {
            font-size: 12px;
            color: #64748b;
            margin-top: 10px;
            line-height: 1.5;
        }
    </style>
<link rel="stylesheet" href="../CSS/chucnang.css?v=20261130-blue-5">
<link rel="stylesheet" href="../CSS/theme.css?v=20261203-blue-6">
</head>
<body class="theme-page-nhapdiem">

    <!-- Top Navigation -->
    <div class="top-navbar">
        <div class="navbar-brand">
            <i class="fa-solid fa-graduation-cap"></i> PHÂN HỆ CHẤM ĐIỂM & NHẬP ĐIỂM - CÁN BỘ TUYỂN SINH
        </div>
        <?php account_menu(); ?>
    </div>

<div style="padding:12px 30px 0"><?php ui_links();ui_messages(); ?></div>
    <!-- Main Layout -->
    <div class="main-layout">
        
        <!-- Cột Trái: Nhập điểm bằng File Excel -->
        <div class="panel-card">
            <div class="panel-title">
                <i class="fa-solid fa-file-excel" style="color: #10b981;"></i> Nhập Điểm Hàng Loạt Bằng File Excel
            </div>
            
            <form method="post" enctype="multipart/form-data"><?php csrf_field(); ?><input type="hidden" name="action" value="import_scores"><div class="upload-dropzone" onclick="document.getElementById('excelFile').click();">
                <i class="fa-solid fa-cloud-arrow-up"></i>
                <p><strong>Kéo thả file Excel vào đây</strong> hoặc bấm để chọn file</p>
                <span>CSV UTF-8 xuất từ Excel (tối đa 2 MB)</span>
                <input type="file" id="excelFile" name="csv" style="display: none;" accept=".csv" required>
            <p id="excelFileName" class="ui-status">Chưa chọn file</p></div>

            <div class="form-group">
                <label class="form-label">Chọn đợt thi / Kỳ thi áp dụng</label>
                <select class="form-control" id="kyThi" onchange="location.href='nhapdiem.php?ky_thi='+this.value"><?php ui_options(rows('SELECT id,ten_ky_thi AS ten FROM ky_thi'),$kid,false); ?></select></div><div class="form-group"><label class="form-label">Chọn túi bài thi</label><select class="form-control" name="tui_id" id="importBag" required><?php ui_options(rows('SELECT t.id,t.ma_tui AS ten FROM tui_bai_thi t JOIN phong_thi p ON p.id=t.phong_id JOIN dia_diem_thi dd ON dd.id=p.dia_diem_id WHERE dd.ky_thi_id=?',array($kid)),$bid); ?></select><a class="ui-status" href="#" onclick="var b=document.getElementById('importBag').value;if(b)location.href='nhapdiem.php?download=scores&tui='+b;return false;">Tải mẫu nhập điểm của túi (.CSV)</a>
            </div>

            <button class="btn-action btn-excel" type="submit">
                <i class="fa-solid fa-file-circle-check"></i> Kiểm tra file điểm
            </button>

            <div class="note-text">
                <i class="fa-solid fa-circle-info"></i> <strong>Lưu ý:</strong> Chọn túi, tải mẫu đã có sẵn <em>SoPhach</em>, chỉ điền cột <em>Diem</em> rồi upload lại đúng túi. Điểm từ 0–10, bước 0.25. Có thể chọn các túi <strong>TUI-DEMO-TOAN / VAN / ANH-01 / 02</strong> để thử, mỗi túi có 5 bài chưa nhập điểm.
            </div></form>
            <?php ui_import_preview(); ?>
        </div>

        <!-- Cột Phải: Nhập điểm thủ công trực tiếp -->
        <div class="panel-card">
            <div class="panel-title">
                <i class="fa-solid fa-pen-to-square" style="color: var(--theme-primary);"></i> Nhập Điểm Thí Sinh Trực Tiếp
            </div>

            <form method="post" id="candidateScores"><?php csrf_field(); ?><input type="hidden" name="action" value="save_candidate_scores"><input type="hidden" name="ky_thi_id" value="<?php echo h($kid); ?>">
                <div class="form-group">
                    <label class="form-label">Mã số thí sinh / Số CCCD</label>
                    <input type="text" class="form-control" id="candidateIdentifier" name="identifier" placeholder="Nhập mã thí sinh (VD: 01001001)..." required onchange="lookupCandidate()">
                </div>

                <div class="form-group">
                    <label class="form-label">Họ và tên thí sinh</label>
                    <input type="text" class="form-control" id="candidateName" placeholder="Họ tên tự động hiển thị..." readonly>
                </div>

                <div class="scores-grid">
                    <div class="form-group">
                        <label class="form-label">Điểm Toán</label>
                        <input id="score1" name="diem_1" type="number" step="0.25" min="0" max="10" class="form-control" placeholder="0.0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Điểm Ngữ Văn</label>
                        <input id="score2" name="diem_2" type="number" step="0.25" min="0" max="10" class="form-control" placeholder="0.0" required>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Điểm Ngoại Ngữ</label>
                        <input id="score3" name="diem_3" type="number" step="0.25" min="0" max="10" class="form-control" placeholder="0.0" required>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Ghi chú / Hội đồng chấm</label>
                    <input type="text" class="form-control" name="ghi_chu" placeholder="Nhập ghi chú nếu có (Phúc khảo, vắng...)...">
                </div>

                <button type="submit" class="btn-action">
                    <i class="fa-solid fa-floppy-disk"></i> Lưu & Cập Nhật Điểm Xét Tuyển
                </button>
            </form>
        </div>

    </div><div style="margin:0 30px 30px"><details class="panel-card"><summary style="cursor:pointer;color:var(--theme-primary);font-weight:700">Danh sách bài thi và điểm đã lưu</summary><?php ui_part('Danh sách bài thi và điểm'); ?></details></div>
<script>async function lookupCandidate(){var id=document.getElementById('candidateIdentifier').value;var r=await fetch('nhapdiem.php?lookup_scores='+encodeURIComponent(id)+'&ky_thi=<?php echo (int)$kid; ?>');if(!r.ok){alert('Không thể tra cứu thí sinh.');return;}var c=await r.json();document.getElementById('candidateName').value=c?c.ho_ten:'';for(var i=1;i<=3;i++){var input=document.getElementById('score'+i);input.value='';input.disabled=true;input.required=false;}if(!c){alert('Không tìm thấy thí sinh trong kỳ thi.');return;}c.bai_thi.forEach(function(b){var input=document.getElementById('score'+b.mon_id);if(!input)return;input.value=b.diem===null?'':b.diem;input.disabled=Number(b.vang_thi)===1||b.trang_thai_phach!=='da_cap';input.required=!input.disabled;input.placeholder=input.disabled?(Number(b.vang_thi)?'Vắng thi':'Chưa cấp phách'):'0.0';});}</script><?php ui_end(); ?>
</body>
</html>
