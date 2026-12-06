import assert from 'node:assert/strict';
import {execFileSync} from 'node:child_process';
import {readFileSync,writeFileSync} from 'node:fs';
const root=new URL('../',import.meta.url),db='ql_tuyensinh10_integration';
const base='http://127.0.0.1:8099/Quanlytuyensinh10/HTML/';
const mysql='C:/wamp/bin/mysql/mysql5.0.51b/bin/mysql.exe';
function sql(q){return execFileSync(mysql,['-u','root','--default-character-set=utf8','-N','-B',db,'-e',q],{encoding:'utf8'}).trim();}
async function request(c,page,data){
 const headers={};if(c.cookie)headers.Cookie=c.cookie;
 if(data&&!(data instanceof FormData))headers['Content-Type']='application/x-www-form-urlencoded';
 const r=await fetch(base+page,{method:data?'POST':'GET',headers,body:data?(data instanceof FormData?data:new URLSearchParams(data)):undefined,redirect:'manual'});
 if(r.headers.get('set-cookie'))c.cookie=r.headers.get('set-cookie').split(';')[0];
 if(r.status===302){const url=new URL(r.headers.get('location'),base+page);return request(c,url.pathname.split('/').pop()+url.search);}
 if(!page.startsWith('dangnhap.php'))assert.equal(r.headers.get('X-Test-Database'),db);
 const body=await r.text();assert.equal(r.status,200);assert(!/(Fatal error|Parse error|<b>Warning)/.test(body));return body;
}
async function login(username){const c={};await request(c,'dangnhap.php',{username,password:'123456'});return c;}
async function action(c,page,action,fields){const body=await request(c,page);return request(c,page,{...fields,action,csrf:body.match(/name="csrf" value="([^"]+)"/)[1]});}
// Guard server database before importing fixtures.
const admin=await login('myloan');await request(admin,'xt.php');
const fixture=readFileSync(new URL('database/demo_nhom_4_chuc_nang.sql',root),'utf8').replaceAll('ql_tuyensinh10',db);
const fixturePath=new URL('tests/runtime/demo_nhom.sql',root);writeFileSync(fixturePath,fixture);
sql('source '+decodeURIComponent(fixturePath.pathname).replace(/^\//,''));
assert.equal(sql('SELECT COUNT(*) FROM ho_so WHERE ky_thi_id=9100'),'6');
const student=await login('demo_ts01'),clerk=await login('demo_thuky');
const saved=await action(student,'dangkynguyenvong.php','save_nv',{ho_so_id:9101,dot_id:9100,nv1:3,nv2:4,nv3:5,dien_thoai_1:'0988000001',dien_thoai_2:'',dien_thoai_3:'',email:'demo01@example.test',tinh_thanh:'TP. Hồ Chí Minh',phuong_xa:'Phường Bến Nghé',dia_chi:'Địa chỉ demo 1'});
assert(saved.includes('Đã lưu thông tin'));
await action(clerk,'demo_quan_ly_phach.php','issue',{tui_id:9101});
const old=sql('SELECT so_phach FROM bai_thi WHERE tui_id=9101 ORDER BY id');
assert.equal(old.split('\n').length,6);
await action(clerk,'demo_quan_ly_phach.php','cancel',{tui_id:9101,ly_do:'Demo cấp lại phách'});
await action(clerk,'demo_quan_ly_phach.php','issue',{tui_id:9101});
assert.notEqual(sql('SELECT so_phach FROM bai_thi WHERE tui_id=9101 ORDER BY id'),old);
for(const tui of [9102,9103])await action(clerk,'demo_quan_ly_phach.php','issue',{tui_id:tui});
assert.equal(sql('SELECT COUNT(*) FROM bai_thi WHERE tui_id BETWEEN 9101 AND 9103 AND so_phach IS NOT NULL'),'17');
execFileSync('php',[decodeURIComponent(new URL('database/tao_csv_demo_nhom.php',root).pathname).replace(/^\//,'')],{env:{...process.env,QL_DATABASE_NAME:db}});
for(const [tui,name] of [[9101,'81-TOAN'],[9102,'82-VAN'],[9103,'83-ANH']]){
 const page='trangchuthuky.php?tab=1&tui='+tui;
 const form=new FormData(),body=await request(clerk,page);
 form.set('csrf',body.match(/name="csrf" value="([^"]+)"/)[1]);form.set('action','import_scores');form.set('tui_id',tui);
 form.set('csv',new Blob([readFileSync(new URL('tests/runtime/demo_nhom/diem-TUI-DEMO-'+name+'.csv',root))]),'diem.csv');
 const before=sql('SELECT COUNT(*) FROM diem_thi d JOIN bai_thi b ON b.id=d.bai_thi_id WHERE b.tui_id='+tui);
 const checked=await request(clerk,page,form);assert(checked.includes('Kết quả kiểm tra'));
 assert.equal(sql('SELECT COUNT(*) FROM diem_thi d JOIN bai_thi b ON b.id=d.bai_thi_id WHERE b.tui_id='+tui),before);
 const token=checked.match(/name="import_token" value="([^"]+)"/)[1];
 const result=await action(clerk,page,'save_import_scores',{import_token:token});assert(result.includes('Danh sách điểm đã lưu thành công'));
}
assert.equal(sql('SELECT COUNT(*) FROM diem_thi d JOIN bai_thi b ON b.id=d.bai_thi_id WHERE b.tui_id BETWEEN 9101 AND 9103'),'16');
const source=await request(admin,'xt.php?dot_id=9100');assert(source.includes('88001006'));assert(source.includes('Chưa nhập'));
await action(admin,'xt.php?dot_id=9100','admit',{dot_id:9100});
assert.equal(sql('SELECT GROUP_CONCAT(thu_tu_trung_tuyen ORDER BY ho_so_id) FROM ket_qua_xet_tuyen WHERE dot_id=9100 AND trang_thai="trung_tuyen"'),'1,2,3');
assert.equal(sql('SELECT COUNT(*) FROM ket_qua_xet_tuyen WHERE dot_id=9100 AND trang_thai="khong_du_dieu_kien"'),'3');
await action(admin,'xt.php?dot_id=9100','publish',{dot_id:9100});
assert.equal(sql('SELECT SUM(da_cong_bo) FROM ket_qua_xet_tuyen WHERE dot_id=9100'),'6');
assert.equal(sql('SELECT trang_thai FROM dot_tuyen_sinh WHERE id=9100'),'mo');
console.log('PASS: demo group wishes, issue/cancel/reissue, real CSV preview/save, NV1/NV2/NV3, zero/absent/missing, publication. Main database unchanged.');
