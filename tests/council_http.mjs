import {execFileSync} from 'node:child_process';
import path from 'node:path';
import assert from 'node:assert/strict';
const root=path.resolve(import.meta.dirname,'..');
function php(code){return execFileSync('php',['-r',`require 'db.php';if($dbname!=='ql_tuyensinh10_integration')exit(9);${code}`],{cwd:root,env:{...process.env,QL_DATABASE_NAME:'ql_tuyensinh10_integration'},encoding:'utf8'});}
const fixture=JSON.parse(php(`$conn->beginTransaction();$u=$conn->query("SELECT id,username,password FROM users WHERE role='canbo' ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC);$exam=(int)$conn->query('SELECT MAX(id)+1000 FROM ky_thi')->fetchColumn();$dot=(int)$conn->query('SELECT MAX(id)+1000 FROM dot_tuyen_sinh')->fetchColumn();$conn->exec("INSERT INTO ky_thi (id,ma_ky_thi,ten_ky_thi,nam_hoc,ngay_thi,trang_thai) VALUES ($exam,'COUNCIL_HTTP_$exam','Council HTTP test','2026-2027','2027-06-01','nhan_ho_so')");$conn->exec("INSERT INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES ($dot,$exam,'Council HTTP test','2020-01-01','2030-12-31',1,'mo')");$conn->commit();echo json_encode(array('user'=>$u,'exam'=>$exam,'dot'=>$dot));`));
const base='http://127.0.0.1:8101/HTML/';let cookie='';
async function request(url,data){const r=await fetch(base+url,{method:data?'POST':'GET',redirect:'manual',body:data?new URLSearchParams(data):undefined,headers:{Cookie:cookie}});if(r.headers.getSetCookie().length)cookie=r.headers.getSetCookie().at(-1).split(';')[0];return r;}
const url='trangchucanbo.php?panel=hoidong&dot_id='+fixture.dot;
try{
 assert.equal((await request('dangnhap.php',fixture.user)).status,302);
 const create=await request(url+'&council_op=create');assert.equal(create.headers.get('x-test-database'),'ql_tuyensinh10_integration');const html=await create.text();assert(!/Fatal error|<b>Warning/.test(html));assert(html.includes('name="council_mode" value="create"'));
 const csrf=html.match(/name="csrf" value="([^"]+)"/)[1];
 const fields={csrf,action:'council_save',council_mode:'create',council_dot:fixture.dot,ten_hoi_dong:'Council HTTP fixture',quyet_dinh:'QD HTTP',ngay_bat_dau:'2020-01-01',ngay_ket_thuc:'2030-12-31'};
 const saved=await request(url+'&council_op=create',fields);assert.equal(saved.status,302);assert(saved.headers.get('location').includes('council_op=view'));
 const council=Number(php(`echo $conn->query('SELECT hoi_dong_id FROM hoi_dong_dot WHERE dot_id=${fixture.dot}')->fetchColumn();`));assert(council>0);
 const list=await(await request(url)).text();assert(list.includes('data-council-id="'+council+'"'));assert(list.includes('Council HTTP fixture'));
 assert.equal((await request(url,{...fields,ten_hoi_dong:'Cannot overwrite'})).status,200);
 const edit=await(await request(url+'&council_op=edit&council_id='+council)).text();assert(edit.includes('name="council_mode" value="edit"'));
 assert.equal((await request(url,{...fields,council_mode:'edit',council_id:council,ten_hoi_dong:'Council HTTP updated'})).status,302);
 const assign=await(await request(url+'&council_op=assign&council_id='+council)).text();assert(assign.includes('name="action" value="council_member"'));
 const member={csrf,action:'council_member',council_dot:fixture.dot,member_id:fixture.user.id,member_role:'Chủ tịch',member_status:'hoat_dong'};
 assert.equal((await request(url,member)).status,302);
 const refreshed=await(await request(url)).text();assert(refreshed.includes('Council HTTP updated'));assert(refreshed.includes('council-status hoat_dong'));
 const detail=await(await request(url+'&council_op=view&council_id='+council)).text();assert(detail.includes('Chủ tịch'));assert(!/Fatal error|<b>Warning/.test(detail));
 const empty=await(await request(url+'&council_q=NO_SUCH_COUNCIL')).text();assert(!empty.includes('data-council-id="'+council+'"'));
 assert.equal((await request(url,{...member,action:'council_remove',confirmed:'1'})).status,302);
 console.log('PASS council HTTP: create, list, duplicate protection, edit, assignment, active status, detail, search, removal and redirects');
}finally{
 php(`$conn->beginTransaction();$name=$conn->query('SELECT ma_ky_thi FROM ky_thi WHERE id=${fixture.exam}')->fetchColumn();if($name!=='COUNCIL_HTTP_${fixture.exam}')throw new Exception('Fixture identity mismatch');$ids=$conn->query('SELECT hoi_dong_id FROM hoi_dong_dot WHERE dot_id=${fixture.dot}')->fetchAll(PDO::FETCH_COLUMN);foreach($ids as $id){$conn->exec('DELETE FROM hoi_dong_thanh_vien WHERE hoi_dong_id='.(int)$id);$conn->exec('DELETE FROM phan_cong WHERE hoi_dong_id='.(int)$id);$conn->exec('DELETE FROM hoi_dong_dot WHERE hoi_dong_id='.(int)$id);$conn->exec('DELETE FROM hoi_dong WHERE id='.(int)$id);}$conn->exec('DELETE FROM dot_tuyen_sinh WHERE id=${fixture.dot}');$conn->exec('DELETE FROM ky_thi WHERE id=${fixture.exam}');$conn->commit();`);
 console.log('Council fixture removed; main database unchanged.');
}
