<?php
function portal_footer_base(){ $script=isset($_SERVER['SCRIPT_NAME'])?str_replace('\\','/',$_SERVER['SCRIPT_NAME']):'/HTML/index.php';$base=preg_replace('~/HTML/[^/]*$~i','',$script);return $base!==$script?$base:rtrim(str_replace('\\','/',dirname($script)),'/'); }
function portal_footer_html(){
    $base=portal_footer_base().'/HTML/';$home=htmlspecialchars($base.'index.php',ENT_QUOTES,'UTF-8');$login=htmlspecialchars($base.'dangnhap.php',ENT_QUOTES,'UTF-8');$wishes=htmlspecialchars($base.'dangkynguyenvong.php?panel=nguyenvong',ENT_QUOTES,'UTF-8');
    $logo='<svg viewBox="0 0 64 64" role="img" aria-label="Biểu tượng tuyển sinh"><path d="M8 49c10-5 17-4 24 0 8-4 15-5 24 0l-3-20c-8-2-14 0-21 5-7-5-14-7-21-5z" fill="#e8f2ff" stroke="#1763a5" stroke-width="2"/><path d="M12 43c8-3 14-2 20 2 6-4 13-5 20-2M32 34v11" fill="none" stroke="#f1a32c" stroke-width="3"/><path d="m6 20 26-12 26 12-26 12z" fill="#10457d"/><path d="M18 27v10c7 5 21 5 28 0V27l-14 7z" fill="#1763a5"/><path d="M55 22v14" stroke="#f1a32c" stroke-width="3"/></svg>';
    return '<footer class="portal-footer" aria-label="Thông tin cổng tuyển sinh"><div class="portal-footer-inner"><div class="portal-footer-grid"><div class="portal-footer-brand"><span class="portal-footer-logo">'.$logo.'</span><div><small>SỞ GIÁO DỤC VÀ ĐÀO TẠO</small><strong>TUYỂN SINH LỚP 10</strong><p>Cổng thông tin tuyển sinh lớp 10</p></div></div><nav aria-label="Thông tin tuyển sinh"><h2>Thông tin tuyển sinh</h2><a href="'.$home.'#lich">Lịch tuyển sinh</a><a href="'.$home.'#truong">Chỉ tiêu tuyển sinh</a><a href="'.$home.'#truong">Trường THPT</a></nav><nav aria-label="Tra cứu"><h2>Tra cứu</h2><a href="'.$home.'#tracuu">Kết quả thi</a><a href="'.$wishes.'">Nguyện vọng đã đăng ký</a><a href="'.$login.'">Đăng nhập</a></nav><nav aria-label="Hướng dẫn"><h2>Hướng dẫn</h2><a href="'.$home.'#huongdan">Hướng dẫn sử dụng</a><a href="'.$home.'">Trang chủ</a></nav></div><div class="portal-footer-bottom"><p>© '.date('Y').' Sở Giáo dục và Đào tạo. Cổng tuyển sinh lớp 10.</p><div><a href="'.$home.'#lich">Thông tin tuyển sinh</a><a href="'.$home.'#huongdan">Hướng dẫn</a><a href="'.$login.'">Đăng nhập</a></div></div></div></footer>';
}
function portal_footer_body_class($match){$tag=$match[0];if(preg_match('/\bclass=([\x22\x27])(.*?)\1/i',$tag))return preg_replace('/\bclass=([\x22\x27])(.*?)\1/i','class=$1$2 portal-footer-page$1',$tag,1);return substr($tag,0,-1).' class="portal-footer-page">';}
function portal_footer_output($html){
    if(isset($_SERVER['SCRIPT_NAME'])&&basename($_SERVER['SCRIPT_NAME'])==='dangnhap.php')return $html;
    foreach(headers_list() as $header){if(stripos($header,'Content-Disposition:')===0)return $html;if(stripos($header,'Content-Type:')===0&&stripos($header,'text/html')===false)return $html;}
    if(stripos($html,'<html')===false||stripos($html,'</body>')===false||strpos($html,'class="portal-footer"')!==false)return $html;
    $html=preg_replace('/<footer>©[^<]*<\/footer>/u','',$html);
    $html=preg_replace('/<div class="footer">\s*<p>©[^<]*<\/p>\s*<\/div>/u','',$html);
    $html=preg_replace_callback('/<body\b[^>]*>/i','portal_footer_body_class',$html,1);
    $css=htmlspecialchars(portal_footer_base().'/portal-footer.css?v=20261206-1',ENT_QUOTES,'UTF-8');$html=str_ireplace('</head>','<link rel="stylesheet" href="'.$css.'"></head>',$html);
    $end=strripos($html,'</body>');return substr($html,0,$end).portal_footer_html().substr($html,$end);
}
function portal_footer_bootstrap(){static $active=false;if(!$active&&PHP_SAPI!=='cli'){$active=true;ob_start('portal_footer_output');}}
