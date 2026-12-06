// Read-only upload/preview flow against local demo data; never confirms import.
const assert = require('node:assert/strict');
const fs = require('node:fs');
const base = process.env.CANDIDATE_PREVIEW_URL || 'http://127.0.0.1:8098/HTML/';
let cookie = '';
async function request(path, body) {
    const response = await fetch(base + path, {
        redirect: 'manual', method: body ? 'POST' : 'GET',
        headers: cookie ? {Cookie: cookie} : {}, body
    });
    const nextCookies = response.headers.getSetCookie();
    if (nextCookies.length) cookie = nextCookies.map(value => value.split(';')[0]).join('; ');
    return response;
}
function token(html) { return html.match(/name="csrf" value="([^"]+)"/)[1]; }
(async () => {
    const login = await request('dangnhap.php', new URLSearchParams({username:'myloan', password:'123456'}));
    assert.equal(login.status,302);
    const csv = fs.readFileSync('outputs/ho_so_dot_9103/50_thi_sinh_Le_Quy_Don_9_cot.csv');
    for (const area of ['5', '']) {
        const path = 'trangchucanbo.php?panel=hoso&dot_id=9103&candidate_import=open' + (area ? '&area='+area : '');
        const upload = await request(path); const html = await upload.text();
        assert.equal(upload.status,200);
        const form = new FormData();form.set('csrf',token(html));form.set('action','candidate_import_preview');form.set('dot_id','9103');
        form.set('candidate_excel',new Blob([csv],{type:'text/csv'}),'50-thi-sinh.csv');
        const posted = await request(path,form);assert.equal(posted.status,302,await posted.text());
        const destination = posted.headers.get('location');
        assert.match(destination,/candidate_import=preview/);assert.equal(new URL(destination,base).searchParams.has('area'),false);
        const preview = await request(destination);const previewHtml = await preview.text();
        assert.equal(preview.status,200);assert.match(previewHtml,/Xem trước danh sách thí sinh/);assert.match(previewHtml,/id="ciImportDialog"[^>]*data-open="1"/);
        assert.match(previewHtml,/name="action" value="candidate_import_confirm"/);assert.match(previewHtml,/class="pac-grid"/);assert.doesNotMatch(previewHtml,/name="candidate_excel"/);
        assert.doesNotMatch(previewHtml,/<b>Warning|Fatal error|SQLSTATE/);
        const restored = await request('trangchucanbo.php?panel=hoso&dot_id=9103&candidate_import=preview');
        assert.match(await restored.text(),/Xem trước danh sách thí sinh/);
        await request(destination,new URLSearchParams({csrf:token(previewHtml),action:'candidate_import_cancel',dot_id:'9103'}));
        console.log('PASS upload -> preview modal, preserved area '+(area||'all')+', direct preview URL, cancel');
    }
})().catch(error => {console.error(error);process.exitCode=1;});
