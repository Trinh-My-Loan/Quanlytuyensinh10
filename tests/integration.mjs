// Server test phải trỏ QL_DATABASE_NAME=ql_tuyensinh10_integration.
import assert from 'node:assert/strict';
import {execFileSync} from 'node:child_process';
const base='http://127.0.0.1:8099/Quanlytuyensinh10/HTML/';
const db='ql_tuyensinh10_integration';
function sql(query){return execFileSync('C:/wamp/bin/mysql/mysql5.0.51b/bin/mysql.exe',['-h','127.0.0.1','-u','root','--default-character-set=utf8','-N','-B',db,'-e',query],{encoding:'utf8'}).trim();}
function client(){return {cookie:''};}
async function request(c,page,data){
  const headers={};if(c.cookie)headers.Cookie=c.cookie;
  if(data && !(data instanceof FormData))headers['Content-Type']='application/x-www-form-urlencoded';
  const res=await fetch(base+page,{method:data?'POST':'GET',headers,body:data?(data instanceof FormData?data:new URLSearchParams(data)):undefined,redirect:'manual'});
  if(!page.startsWith('dangnhap.php') && res.status!==302 && res.status!==403)assert.equal(res.headers.get('X-Test-Database'),db,'Server phải dùng database test riêng');
  const cookie=res.headers.get('set-cookie');if(cookie)c.cookie=cookie.split(';')[0];
  if(res.status===302){const url=new URL(res.headers.get('location'),base+page);return request(c,url.pathname.split('/').pop()+url.search);}
  const body=await res.text();assert(!/(Fatal error|<b>Warning<\/b>|Parse error)/.test(body),body.slice(0,1000));
  return {status:res.status,body};
}
async function login(name){const c=client();const r=await request(c,'dangnhap.php',{username:name,password:'123456'});assert.equal(r.status,200);assert(r.body.includes('name="csrf"'));return c;}
async function action(c,page,name,fields={}){const r=await request(c,page);const token=r.body.match(/name="csrf" value="([^"]+)"/)[1];return request(c,page,{...fields,action:name,csrf:token});}
function includes(r,s){assert(r.body.includes(s),`Missing ${s}: ${r.body.slice(0,2200)}`);}
assert.equal(sql('SELECT DATABASE()'),db);
const anon=client();assert.equal((await request(anon,'index.php')).status,200);includes(await request(anon,'nhapdiem.php'),'name="username"');
// Chỉ đặt lại fixture của database test đã xác nhận qua HTTP ở trên.
sql("DELETE FROM diem_thi WHERE bai_thi_id=13; DELETE FROM nhat_ky_phach WHERE bai_thi_id=13; UPDATE bai_thi SET so_phach=NULL,trang_thai_phach='chua_cap' WHERE id=13; UPDATE tui_bai_thi SET trang_thai='chua_cap' WHERE id=4; UPDATE diem_thi SET diem=8.5 WHERE bai_thi_id=1; UPDATE ky_thi_mon SET he_so=1 WHERE ky_thi_id=1 AND mon_id=1; UPDATE khu_vuc SET diem_uu_tien=0");
const student=await login('thuytrang'), admin=await login('ngocluong'), clerk=await login('hieunghia'), staff=await login('myloan');
assert.equal((await request(student,'xt.php')).status,403);assert.equal((await request(clerk,'trangchucanbo.php')).status,403);
for(const page of ['index.php','demo_quan_ly_phach.php','demo_quan_ly_phach.php?tui=4','nhapdiem.php','trangchuthuky.php','trangchucanbo.php','xt.php'])assert.equal((await request(admin,page)).status,200,page);
const before=sql('SELECT COUNT(*) FROM nhat_ky_phach');includes(await request(admin,'demo_quan_ly_phach.php?tui=4',{action:'issue',tui_id:4}),'Phiên thao tác');assert.equal(sql('SELECT COUNT(*) FROM nhat_ky_phach'),before);
async function config(state='mo'){return action(admin,'xt.php','config',{dot_id:1,ten_dot:'Đợt kiểm thử',ngay_mo:'2026-01-01',ngay_dong:'2026-12-31',delta:1,trang_thai:state});}
includes(await config(),'Đã lưu cấu hình');
const nv={ho_so_id:1,dot_id:1,dien_thoai_1:'0900000001',email:'thuytrang@example.test',tinh_thanh:'TP. Hồ Chí Minh',phuong_xa:'Phường Bến Nghé',nv1:6,nv2:5,nv3:7};
includes(await action(student,'dangkynguyenvong.php','save_nv',{...nv,nv2:6}),'không trùng trường');
includes(await action(student,'dangkynguyenvong.php','save_nv',nv),'Đã lưu thông tin');
assert.equal(sql('SELECT GROUP_CONCAT(truong_id ORDER BY thu_tu) FROM nguyen_vong WHERE ho_so_id=1 AND dot_id=1'),'6,5,7');
// Đăng ký nguyện vọng: sai dữ liệu không được thay đổi hồ sơ/nguyện vọng.
const wishSnapshot=sql('SELECT * FROM nguyen_vong WHERE ho_so_id=1 ORDER BY dot_id,thu_tu');
const contactSnapshot=sql('SELECT dien_thoai_1,email,phuong_xa FROM thi_sinh WHERE id=1');
for(const [data,message] of [[{...nv,dien_thoai_1:'123'},'10 chữ số'],[{...nv,email:'wrong'},'Email không hợp lệ'],[{...nv,phuong_xa:''},'Nhập tỉnh/thành'],[{...nv,nv1:''},'nguyện vọng 1'],[{...nv,nv2:'',nv3:7},'liên tiếp'],[{...nv,nv1:1},'chỉ tiêu'],[{...nv,ho_so_id:2},'hồ sơ của bạn'],[{...nv,dia_chi:'x'.repeat(201)},'200 ký tự']]){
 includes(await action(student,'dangkynguyenvong.php','save_nv',data),message);
 assert.equal(sql('SELECT * FROM nguyen_vong WHERE ho_so_id=1 ORDER BY dot_id,thu_tu'),wishSnapshot);
 assert.equal(sql('SELECT dien_thoai_1,email,phuong_xa FROM thi_sinh WHERE id=1'),contactSnapshot);
}
includes(await action(student,'dangkynguyenvong.php','save_nv',{...nv,nv2:'',nv3:''}),'Đã lưu thông tin');
assert.equal(sql('SELECT COUNT(*) FROM nguyen_vong WHERE ho_so_id=1 AND dot_id=1'),'1');
includes(await action(student,'dangkynguyenvong.php','save_nv',nv),'Đã lưu thông tin');
includes(await action(admin,'xt.php','config',{dot_id:1,ten_dot:'Đợt hết hạn',ngay_mo:'2026-04-01',ngay_dong:'2026-05-15',delta:1,trang_thai:'mo'}),'Đã lưu cấu hình');
const closed=await request(student,'dangkynguyenvong.php');includes(closed,'Đã hết hạn đăng ký');assert(/class="wish-fields" disabled/.test(closed.body));
includes(await action(student,'dangkynguyenvong.php','save_nv',nv),'Đã hết hạn đăng ký');
includes(await config(),'Đã lưu cấu hình');
includes(await action(admin,'xt.php','review',{dot_id:1,ho_so_id:1,status:'da_khoa'}),'Đã cập nhật');
includes(await action(student,'dangkynguyenvong.php','save_nv',nv),'Hồ sơ đã khóa');
includes(await action(admin,'xt.php','review',{dot_id:1,ho_so_id:1,status:'da_duyet'}),'Đã cập nhật');
includes(await action(admin,'demo_quan_ly_phach.php?tui=4','issue',{tui_id:4}),'Đã cấp phách');
const issued=sql('SELECT so_phach FROM bai_thi WHERE id=13');assert(/^02[0-9]{2}$/.test(issued));
includes(await action(admin,'demo_quan_ly_phach.php?tui=4','cancel',{tui_id:4,ly_do:'Kiểm thử hủy'}),'Đã hủy phách');assert.equal(sql('SELECT so_phach IS NULL FROM bai_thi WHERE id=13'),'1');
includes(await action(admin,'demo_quan_ly_phach.php?tui=4','issue',{tui_id:4}),'Đã cấp phách');assert.notEqual(sql('SELECT so_phach FROM bai_thi WHERE id=13'),issued);
includes(await action(admin,'demo_quan_ly_phach.php?tui=1','cancel',{tui_id:1,ly_do:'Test khóa'}),'không thể thay đổi');
includes(await action(staff,'nhapdiem.php','save_score',{bai_thi_id:13,diem:'7.1'}),'bước 0.25');
includes(await action(staff,'nhapdiem.php','save_score',{bai_thi_id:13,diem:'7.25',ghi_chu:'Test lưu'}),'Đã lưu điểm');assert.equal(sql('SELECT diem FROM diem_thi WHERE bai_thi_id=13'),'7.25');
includes(await action(staff,'nhapdiem.php','save_score',{bai_thi_id:12,diem:5}),'Bài thi vắng');
const csv=await request(clerk,'trangchuthuky.php?download=scores&tui=4');includes(csv,'SoPhach,Diem');includes(csv,'7.25');
async function upload(text,bag=4,page='nhapdiem.php',save=true){
 const r=await request(clerk,page);const form=new FormData();form.set('csrf',r.body.match(/name="csrf" value="([^"]+)"/)[1]);form.set('action','import_scores');form.set('tui_id',String(bag));form.set('csv',new Blob([text],{type:'text/csv'}),'test.csv');
 const before=sql('SELECT * FROM diem_thi ORDER BY bai_thi_id'),bagsBefore=sql('SELECT id,trang_thai FROM tui_bai_thi ORDER BY id');
 const checked=await request(clerk,page,form);
 assert.equal(sql('SELECT * FROM diem_thi ORDER BY bai_thi_id'),before,'Checking a file must not save scores');assert.equal(sql('SELECT id,trang_thai FROM tui_bai_thi ORDER BY id'),bagsBefore);
 const token=checked.body.match(/name="import_token" value="([^"]+)"/);
 if(!save||!token)return checked;
 includes(checked,'Kết quả kiểm tra — chưa lưu điểm');
 return action(clerk,page,'save_import_scores',{import_token:token[1]});
}
const phach=sql('SELECT so_phach FROM bai_thi WHERE id=13');
const checkedOnly=await upload(`SoPhach,Diem\n${phach},8`,4,'nhapdiem.php',false);
includes(checkedOnly,'id="saveImportScores"');assert.equal(sql('SELECT diem FROM diem_thi WHERE bai_thi_id=13'),'7.25');
includes(await action(clerk,'nhapdiem.php','save_import_scores',{import_token:'invalid'}),'Vui lòng kiểm tra file lại');assert.equal(sql('SELECT diem FROM diem_thi WHERE bai_thi_id=13'),'7.25');
includes(await upload(`SoPhach,Diem,GhiChu\n${phach},8,OK\n9999,7,FAIL`),'Số phách không thuộc túi');assert.equal(sql('SELECT diem FROM diem_thi WHERE bai_thi_id=13'),'7.25');
includes(await upload(`SoPhach,Diem,GhiChu\n${phach},8,CSV`),'Đã nhập 1 điểm');assert.equal(sql('SELECT diem FROM diem_thi WHERE bai_thi_id=13'),'8.00');
// Excel có thể làm mất số 0 đầu: vẫn phải nhận đúng phách của túi.
const excelShortPhach=String(Number(phach));
const checkedShort=await upload(`SoPhach,Diem\n${excelShortPhach},8.25`,4,'nhapdiem.php',false);
includes(checkedShort,phach);assert.equal(sql('SELECT diem FROM diem_thi WHERE bai_thi_id=13'),'8.00');
const shortToken=checkedShort.body.match(/name="import_token" value="([^"]+)"/)[1];includes(await action(clerk,'nhapdiem.php','save_import_scores',{import_token:shortToken}),'Đã nhập 1 điểm');assert.equal(sql('SELECT diem FROM diem_thi WHERE bai_thi_id=13'),'8.25');
const lookup=JSON.parse((await request(staff,'nhapdiem.php?lookup_scores=01001001&ky_thi=1')).body);assert.equal(lookup.ho_ten,'Nguyễn Thùy Trang');assert.equal(lookup.bai_thi.length,3);
includes(await action(staff,'nhapdiem.php','save_candidate_scores',{identifier:'01001001',ky_thi_id:1,diem_1:8.25,diem_2:11,diem_3:9}),'bước 0.25');
assert.equal(sql('SELECT diem FROM diem_thi WHERE bai_thi_id=1'),'8.50');
includes(await action(staff,'nhapdiem.php','save_candidate_scores',{identifier:'01001001',ky_thi_id:1,diem_1:8.5,diem_2:8,diem_3:9}),'Đã lưu 3 điểm');
// Tải đúng mẫu rồi chỉ điền cột điểm: đủ 3 môn, 2 túi/môn, 5 phách/túi.
for(let bag=1001;bag<=1006;bag++){
 const template=await request(clerk,'trangchuthuky.php?download=scores&tui='+bag);
 assert.equal(template.status,200);const lines=template.body.replace(/^\uFEFF/,'').trim().split(/\r?\n/);
 assert.equal(lines[0],'SoPhach,Diem');assert.equal(lines.length,6);
 const phaches=lines.slice(1).map(l=>l.split(',')[0]);assert.equal(new Set(phaches).size,5);
 assert(phaches.every(p=>new RegExp('^'+(bag<=1003?'01':'02')+'[0-9]{2}$').test(p)));
 const filled='SoPhach,Diem\n'+phaches.map((p,i)=>p+','+(7+i*.25)).join('\n');
 const uploaded=await upload(filled,bag);includes(uploaded,'Đã nhập 5 điểm');
 const preview=uploaded.body.match(/id="importPreview"[\s\S]*?<\/table>/)[0];
 for(const label of ['Môn thi','Túi bài thi','Số phách','Điểm được nhập'])assert(preview.includes(label));
 assert.equal((preview.match(/<tr>/g)||[]).length,6);for(const p of phaches)assert(preview.includes(p));
 assert(preview.includes('7.00')&&preview.includes('8.00'));
 assert.equal(sql('SELECT COUNT(d.diem) FROM diem_thi d JOIN bai_thi b ON b.id=d.bai_thi_id WHERE b.tui_id='+bag),'5');
 assert.equal(sql('SELECT COUNT(*) FROM diem_thi d JOIN bai_thi b ON b.id=d.bai_thi_id WHERE b.tui_id='+bag+' AND d.diem BETWEEN 7 AND 8'),'5');
 if(bag===1001){const failed=await upload(filled,1002);includes(failed,'Số phách không thuộc túi');assert(!failed.body.includes('id="importPreview"'));}
 // Excel có thể dùng dấu chấm phẩy theo cài đặt vùng.
 if(bag===1006){
   includes(await upload('SoPhach;Diem\n'+phaches.map(p=>p+';7,25').join('\n'),bag),'Đã nhập 5 điểm');
   assert.equal(sql('SELECT COUNT(*) FROM diem_thi d JOIN bai_thi b ON b.id=d.bai_thi_id WHERE b.tui_id=1006 AND d.diem=7.25'),'5');
 }
}
const secretaryPhach=sql('SELECT so_phach FROM bai_thi WHERE tui_id=1001 ORDER BY id LIMIT 1');
const bagPhaches=sql('SELECT so_phach FROM bai_thi WHERE tui_id=1001 ORDER BY id').split(/\r?\n/);
const missingBefore=sql('SELECT diem FROM diem_thi WHERE bai_thi_id=10005');
const partialCsv='SoPhach,Diem\n'+bagPhaches.slice(0,4).map((p,i)=>p+','+(i===0?0:8)).join('\n');
const partial=await upload(partialCsv,1001,'nhapdiem.php',false);
includes(partial,'4/5 bài có điểm trong file');includes(partial,'Thiếu 1 bài trong file');includes(partial,bagPhaches[4]);includes(partial,'Chưa nhập điểm trong file');
assert.equal((partial.body.match(/id="importPreview"[\s\S]*?<\/table>/)[0].match(/<tr>/g)||[]).length,6);
const partialToken=partial.body.match(/name="import_token" value="([^"]+)"/)[1];
includes(await action(clerk,'nhapdiem.php','save_import_scores',{import_token:partialToken}),'Đã nhập 4 điểm');
assert.equal(sql('SELECT diem FROM diem_thi WHERE bai_thi_id=10005'),missingBefore);
includes(await upload(partialCsv+'\n'+bagPhaches[4]+',',1001,'nhapdiem.php',false),'Thiếu 1 bài trong file');
const secretaryUpload=await upload('SoPhach,Diem\n'+secretaryPhach+',8.5',1001,'trangchuthuky.php');
includes(secretaryUpload,'id="importPreview"');includes(secretaryUpload,'8.50');
const secretaryPreview=secretaryUpload.body.match(/id="importPreview"[\s\S]*?<\/table>/)[0];assert.equal((secretaryPreview.match(/<tr>/g)||[]).length,6);assert(secretaryPreview.includes('1/5 bài có điểm trong file'));
includes(await request(clerk,'trangchuthuky.php'),'id="importPreview"');
// Xét tuyển phải dùng điểm đã LƯU + NV đã đăng ký, không dùng bản chỉ kiểm tra.
const admissionFile='SoPhach,Diem\n'+sql('SELECT so_phach FROM bai_thi WHERE id=1')+',9.25';
const checkedAdmission=await upload(admissionFile,1,'trangchuthuky.php',false);
let sourceHtml=(await request(admin,'xt.php')).body.match(/id="admissionSource"[\s\S]*?<\/table>/)[0];
assert(sourceHtml.includes('25.50'));assert(sourceHtml.includes('THPT Nguyễn Thị Minh Khai'));assert(sourceHtml.includes('Chưa có điểm:')||sourceHtml.includes('Chưa đăng ký nguyện vọng'));
const admissionToken=checkedAdmission.body.match(/name="import_token" value="([^"]+)"/)[1];
includes(await action(clerk,'trangchuthuky.php','save_import_scores',{import_token:admissionToken}),'Đã nhập 1 điểm');
sourceHtml=(await request(admin,'xt.php')).body.match(/id="admissionSource"[\s\S]*?<\/table>/)[0];assert(sourceHtml.includes('26.25'));assert.equal(sql('SELECT diem FROM diem_thi WHERE bai_thi_id=1'),'9.25');
const regionId=sql('SELECT khu_vuc_id FROM ho_so WHERE id=1'),regionName=sql('SELECT ten_khu_vuc FROM khu_vuc WHERE id='+regionId);
includes(await action(admin,'xt.php','save_region',{khu_vuc_id:regionId,ten_khu_vuc:regionName,diem_khu_vuc:1.5}),'Đã lưu khu vực');
sourceHtml=(await request(admin,'xt.php')).body.match(/id="admissionSource"[\s\S]*?<\/table>/)[0];assert(sourceHtml.includes('27.75'));assert(sourceHtml.includes('Điểm ưu tiên KV'));
includes(await action(student,'dangkynguyenvong.php','save_region',{khu_vuc_id:regionId,ten_khu_vuc:regionName,diem_khu_vuc:99}),'Chỉ cán bộ/admin');assert.equal(sql('SELECT diem_uu_tien FROM khu_vuc WHERE id='+regionId),'1.50');
const otherRegion=sql('SELECT id FROM khu_vuc WHERE id<>'+regionId+' ORDER BY id LIMIT 1');
includes(await action(student,'dangkynguyenvong.php','save_nv',{...nv,khu_vuc_id:otherRegion}),'Đã lưu thông tin');assert.equal(sql('SELECT khu_vuc_id FROM ho_so WHERE id=1'),regionId);
includes(await action(admin,'xt.php','assign_profile_region',{ho_so_id:1,khu_vuc_id:otherRegion}),'Đã cập nhật khu vực ưu tiên');
assert.equal(sql('SELECT khu_vuc_id FROM ho_so WHERE id=1'),otherRegion);
includes(await action(admin,'xt.php','assign_profile_region',{ho_so_id:1,khu_vuc_id:regionId}),'Đã cập nhật khu vực ưu tiên');
assert.equal(sql('SELECT trang_thai FROM dot_tuyen_sinh WHERE id=1'),'mo');
includes(await action(admin,'xt.php','admit',{dot_id:1}),'Đã xét tuyển');assert.equal(sql('SELECT trang_thai FROM dot_tuyen_sinh WHERE id=1'),'mo');assert.equal(sql('SELECT diem_xet_tuyen FROM ket_qua_xet_tuyen WHERE ho_so_id=1 AND dot_id=1'),'27.75');
includes(await config(),'Đã lưu cấu hình');
includes(await action(admin,'xt.php','save_region',{khu_vuc_id:regionId,ten_khu_vuc:regionName,diem_khu_vuc:0}),'Đã lưu khu vực');
sql('UPDATE ky_thi_mon SET he_so=2 WHERE ky_thi_id=1 AND mon_id=1');
sourceHtml=(await request(admin,'xt.php')).body.match(/id="admissionSource"[\s\S]*?<\/table>/)[0];assert(sourceHtml.includes('35.50'));
sql('UPDATE ky_thi_mon SET he_so=1 WHERE ky_thi_id=1 AND mon_id=1');
includes(await config('khoa'),'Đã lưu cấu hình');includes(await action(admin,'xt.php','admit',{dot_id:1}),'Đã xét tuyển');
assert.equal(sql('SELECT diem_xet_tuyen FROM ket_qua_xet_tuyen WHERE ho_so_id=1 AND dot_id=1'),'26.25');
assert.equal(sql('SELECT thu_tu_trung_tuyen FROM ket_qua_xet_tuyen WHERE ho_so_id=1 AND dot_id=1'),'1');assert.equal(sql('SELECT thu_tu_trung_tuyen FROM ket_qua_xet_tuyen WHERE ho_so_id=2 AND dot_id=1'),'2');
// Sau khi xét, thí sinh vẫn được sửa NV; kết quả cũ phải bỏ để xét lại toàn đợt.
assert.equal(sql('SELECT trang_thai FROM dot_tuyen_sinh WHERE id=1'),'mo');
includes(await action(student,'dangkynguyenvong.php','save_nv',nv),'Đã lưu thông tin');assert.equal(sql('SELECT COUNT(*) FROM ket_qua_xet_tuyen WHERE dot_id=1'),'0');
includes(await action(admin,'xt.php','publish',{dot_id:1}),'Cần chạy xét tuyển');
includes(await action(admin,'xt.php','admit',{dot_id:1}),'Đã xét tuyển');
includes(await action(admin,'xt.php','publish',{dot_id:1}),'Đã công bố');assert.equal(sql('SELECT SUM(da_cong_bo) FROM ket_qua_xet_tuyen WHERE dot_id=1'),sql('SELECT COUNT(*) FROM ho_so WHERE ky_thi_id=1'));
// Bấm tên trường: đúng đợt, đúng người trúng tuyển, điểm giảm dần.
const sortedBackup=sql('SELECT ho_so_id,diem_xet_tuyen,truong_trung_tuyen_id,thu_tu_trung_tuyen,trang_thai FROM ket_qua_xet_tuyen WHERE dot_id=1 AND ho_so_id IN (1001,1002) ORDER BY ho_so_id').split(/\r?\n/).map(r=>r.split('\t'));
try{
 sql("UPDATE ket_qua_xet_tuyen SET trang_thai='trung_tuyen',truong_trung_tuyen_id=6,diem_xet_tuyen=30,thu_tu_trung_tuyen=2 WHERE dot_id=1 AND ho_so_id=1001; UPDATE ket_qua_xet_tuyen SET trang_thai='trung_tuyen',truong_trung_tuyen_id=6,diem_xet_tuyen=28,thu_tu_trung_tuyen=3 WHERE dot_id=1 AND ho_so_id=1002");
 const schoolDetail=await request(admin,'xt.php?dot_id=1&tab=3&admitted_school=6');includes(schoolDetail,'id="schoolAdmittedModal"');
 const schoolRows=schoolDetail.body.match(/id="schoolAdmittedResults"[\s\S]*?<\/table>/)[0];
 assert(schoolRows.indexOf('Nguyễn Minh Anh')<schoolRows.indexOf('Trần Gia Bảo'));assert(schoolRows.indexOf('Trần Gia Bảo')<schoolRows.indexOf('Nguyễn Thùy Trang'));assert(!schoolRows.includes('Nguyễn Văn An'));assert(schoolRows.includes('NV2')&&schoolRows.includes('NV3')&&schoolRows.includes('26.25'));
 includes(await request(admin,'xt.php?dot_id=1&tab=3&admitted_school=4'),'Trường chưa có thí sinh trúng tuyển');
 includes(await request(admin,'xt.php?dot_id=2&tab=3&admitted_school=6'),'Không tìm thấy trường trong đợt');
 assert.equal((await request(student,'xt.php?dot_id=1&admitted_school=6')).status,403);
}finally{for(const r of sortedBackup){const numeric=v=>v==='NULL'?'NULL':Number(v);sql('UPDATE ket_qua_xet_tuyen SET diem_xet_tuyen='+numeric(r[1])+',truong_trung_tuyen_id='+numeric(r[2])+',thu_tu_trung_tuyen='+numeric(r[3])+",trang_thai='"+r[4]+"' WHERE dot_id=1 AND ho_so_id="+Number(r[0]));}}
assert.equal(sql('SELECT trang_thai FROM dot_tuyen_sinh WHERE id=1'),'mo');

includes(await request(anon,'index.php?sbd=01001001&dinh_danh=000000000001'),'Nguyễn Thùy Trang');
includes(await action(staff,'nhapdiem.php','save_score',{bai_thi_id:13,diem:9}),'Đã lưu điểm');assert.equal(sql('SELECT COUNT(*) FROM ket_qua_xet_tuyen WHERE dot_id=1'),'0');
includes(await config(),'Đã lưu cấu hình');
assert.equal((await action(student,'dangkynguyenvong.php','logout')).status,200);includes(await request(student,'dangkynguyenvong.php'),'name="username"');
console.log('PASS: login, permissions, CSRF, wishes, issue/cancel, scores, CSV/rollback, admission, publication, logout.');
// Khảo sát lấy dữ liệu thật, bao gồm hồ sơ đủ điểm chưa có NV và không ghi kết quả.
const resultBeforeSurvey=sql('SELECT * FROM ket_qua_xet_tuyen ORDER BY ho_so_id,dot_id');
const survey=await request(admin,'xt.php?tab=1&survey_population=tat_ca&survey_threshold=20&survey_capacity=1');
includes(survey,'id="surveyPanel"');includes(survey,'Trung vị');includes(survey,'Độ lệch chuẩn');includes(survey,'Chưa đăng ký nguyện vọng');includes(survey,'Trong chỉ tiêu mô phỏng');includes(survey,'Ngoài chỉ tiêu mô phỏng');
const surveyedRows=survey.body.match(/id="surveySource"[\s\S]*?<\/table>/)[0];assert.equal((surveyedRows.match(/<tr>/g)||[]).length,Number(sql('SELECT COUNT(*) FROM ho_so WHERE ky_thi_id=1'))+1);
const noPass=await request(admin,'xt.php?tab=1&survey_threshold=999');includes(noPass,'0 hồ sơ đủ điều kiện đạt ngưỡng');
const badSimulation=await request(admin,'xt.php?tab=1&survey_capacity=-1');includes(badSimulation,'không hợp lệ');
assert.equal(sql('SELECT * FROM ket_qua_xet_tuyen ORDER BY ho_so_id,dot_id'),resultBeforeSurvey);
console.log('PASS: live score survey, statistics, threshold/capacity simulation, no database writes.');
