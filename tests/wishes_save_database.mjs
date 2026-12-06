import {execFileSync} from 'node:child_process';
import path from 'node:path';
import assert from 'node:assert/strict';
const root=path.resolve(import.meta.dirname,'..');
const env={...process.env,QL_DATABASE_NAME:'ql_tuyensinh10_integration'};
function php(code){return execFileSync('php',['-r',`require 'db.php';if($dbname!=='ql_tuyensinh10_integration')exit(9);${code}`],{cwd:root,env,encoding:'utf8'});}
const fixture=JSON.parse(php(`
$conn->beginTransaction();
$ts=$conn->query("SELECT ts.*,u.username,u.password FROM thi_sinh ts JOIN users u ON u.id=ts.user_id WHERE u.username='thuytrang'")->fetch(PDO::FETCH_ASSOC);
if(!$ts)throw new Exception('Missing test student');
$exam=(int)$conn->query('SELECT MAX(id)+1000 FROM ky_thi')->fetchColumn();
$dot=(int)$conn->query('SELECT MAX(id)+1000 FROM dot_tuyen_sinh')->fetchColumn();
$profile=(int)$conn->query('SELECT MAX(id)+1000 FROM ho_so')->fetchColumn();
$conn->exec("INSERT INTO ky_thi (id,ma_ky_thi,ten_ky_thi,nam_hoc,ngay_thi,trang_thai) VALUES ($exam,'WISH_HTTP_$exam','Wish HTTP test','2026-2027','2027-06-01','nhan_ho_so')");
$conn->exec("INSERT INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES ($dot,$exam,'Wish HTTP test','2020-01-01','2030-12-31',1,'mo')");
$conn->exec("INSERT INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai) VALUES ($profile,".(int)$ts['id'].",$exam,'WISHHTTP$profile',0,'da_duyet')");
$schools=$conn->query("SELECT id FROM truong WHERE cap_hoc='THPT' ORDER BY id LIMIT 3")->fetchAll(PDO::FETCH_COLUMN);
if(count($schools)!==3)throw new Exception('Need three test schools');
foreach($schools as $school)$conn->exec("INSERT INTO chi_tieu (dot_id,truong_id,so_luong) VALUES ($dot,".(int)$school.",100)");
$conn->commit();echo json_encode(array('exam'=>$exam,'dot'=>$dot,'profile'=>$profile,'student'=>$ts,'schools'=>$schools));
`));
const base='http://127.0.0.1:8101/HTML/';let cookie='';
async function request(page,data){const r=await fetch(base+page,{redirect:'manual',method:data?'POST':'GET',body:data?new URLSearchParams(data):undefined,headers:{Cookie:cookie}});const cookies=r.headers.getSetCookie();if(cookies.length)cookie=cookies.at(-1).split(';')[0];return r;}
try{
 assert.equal((await request('dangnhap.php',{username:fixture.student.username,password:fixture.student.password})).status,302);
 const url='dangkynguyenvong.php?panel=nguyenvong&ho_so_id='+fixture.profile+'&dot_id='+fixture.dot;
 const page=await request(url);assert.equal(page.headers.get('x-test-database'),'ql_tuyensinh10_integration');const html=await page.text();
 assert(!/Fatal error|<b>Warning/.test(html));assert(html.includes('var wishCanEdit=true'));
 const csrf=html.match(/name="csrf" value="([^"]+)"/)[1];
 const fields={csrf,action:'save_nv',ho_so_id:fixture.profile,dot_id:fixture.dot};
 for(const key of ['dien_thoai_1','dien_thoai_2','dien_thoai_3','email','tinh_thanh','phuong_xa','dia_chi'])fields[key]=fixture.student[key]||'';
 fixture.schools.forEach((id,i)=>fields['nv'+(i+1)]=id);
 assert.equal((await request(url,fields)).status,302,'Save succeeds');
 let saved=JSON.parse(php(`echo json_encode($conn->query('SELECT truong_id FROM nguyen_vong WHERE ho_so_id=${fixture.profile} AND dot_id=${fixture.dot} ORDER BY thu_tu')->fetchAll(PDO::FETCH_COLUMN));`));
 assert.deepEqual(saved,fixture.schools,'All three choices persisted');
 const reload=await(await request(url)).text();assert(reload.includes('var wishHasSaved=true'));assert(reload.includes('var nguyenVong='+JSON.stringify(fixture.schools.map(Number))));
 const invalid=await request(url,{...fields,nv2:fields.nv1});assert.equal(invalid.status,200);assert((await invalid.text()).includes('Nguyện vọng phải liên tiếp và không trùng trường.'));
 saved=JSON.parse(php(`echo json_encode($conn->query('SELECT truong_id FROM nguyen_vong WHERE ho_so_id=${fixture.profile} AND dot_id=${fixture.dot} ORDER BY thu_tu')->fetchAll(PDO::FETCH_COLUMN));`));assert.deepEqual(saved,fixture.schools,'Rejected save preserves database choices');
 const reordered={...fields,nv1:fields.nv3,nv3:fields.nv1};assert.equal((await request(url,reordered)).status,302);
 saved=JSON.parse(php(`echo json_encode($conn->query('SELECT truong_id FROM nguyen_vong WHERE ho_so_id=${fixture.profile} AND dot_id=${fixture.dot} ORDER BY thu_tu')->fetchAll(PDO::FETCH_COLUMN));`));assert.deepEqual(saved,[...fixture.schools].reverse());
 const badCsrf=await request(url,{...fields,csrf:'invalid'});assert.equal(badCsrf.status,200);assert((await badCsrf.text()).includes('Phiên thao tác không hợp lệ'));
 console.log('PASS test database: real login, save NV1–NV3, reload, duplicate rejection, reorder persisted, CSRF rejection');
}finally{
 php(`$conn->beginTransaction();$check=$conn->query("SELECT ma_ky_thi FROM ky_thi WHERE id=${fixture.exam}")->fetchColumn();if($check!=='WISH_HTTP_${fixture.exam}')throw new Exception('Fixture identity mismatch');$conn->exec('DELETE FROM nguyen_vong WHERE ho_so_id=${fixture.profile}');$conn->exec('DELETE FROM ho_so WHERE id=${fixture.profile}');$conn->exec('DELETE FROM chi_tieu WHERE dot_id=${fixture.dot}');$conn->exec('DELETE FROM dot_tuyen_sinh WHERE id=${fixture.dot}');$conn->exec('DELETE FROM ky_thi WHERE id=${fixture.exam}');$conn->commit();`);
 console.log('Test fixtures removed; main database unchanged.');
}
