import assert from 'node:assert/strict';
import {execFileSync} from 'node:child_process';
import path from 'node:path';
const root=path.resolve(import.meta.dirname,'../../..');
const base='http://127.0.0.1:8101/';
function php(code){return execFileSync('php',['-r',`require 'db.php';if($dbname!=='ql_tuyensinh10_integration')exit(9);${code}`],{cwd:root,env:{...process.env,QL_DATABASE_NAME:'ql_tuyensinh10_integration'},encoding:'utf8'});}
const users=JSON.parse(php(`echo json_encode($conn->query("SELECT username,password,role FROM users WHERE username IN ('myloan','thuytrang')")->fetchAll(PDO::FETCH_ASSOC));`));
const exam=Number(php(`echo $conn->query('SELECT id FROM ky_thi ORDER BY id LIMIT 1')->fetchColumn();`));
assert(exam>0);
let cookie='';
async function request(url,data){const r=await fetch(base+url,{method:data?'POST':'GET',redirect:'manual',body:data?new URLSearchParams(data):undefined,headers:{Cookie:cookie}});if(r.headers.getSetCookie().length)cookie=r.headers.getSetCookie().at(-1).split(';')[0];return r;}
async function login(role){cookie='';const user=users.find(u=>u.role===role);assert(user);assert.equal((await request('HTML/dangnhap.php',user)).status,302);}
const entry='examples/mvc/public/index.php?route=';
const marker='MVC_HTTP_'+Date.now();
try{
 const guest=await request(entry+'periods.index');assert.equal(guest.status,302);
 await login('thisinh');assert.equal((await request(entry+'periods.index')).status,403);
 await login('canbo');
 const list=await request(entry+'periods.index');assert.equal(list.status,200);assert(!/Warning|Fatal error/.test(await list.text()));
 assert.equal((await request(entry+'unknown')).status,404);
 assert.equal((await request(entry+'periods.store')).status,405);
 const form=await request(entry+'periods.create');assert.equal(form.status,200);const html=await form.text();assert(!/Warning|Fatal error/.test(html));
 const csrf=html.match(/name="csrf" value="([^"]+)"/)[1];
 const data={csrf,ten_dot:marker,ky_thi_id:String(exam),ngay_mo:'2026-11-30',ngay_dong:'2026-12-31',delta:'1.00'};
 assert.equal((await request(entry+'periods.store',{...data,csrf:'invalid'})).status,403);
 assert.equal((await request(entry+'periods.store',{...data,ngay_mo:'2026-02-30'})).status,422);
 assert.equal((await request(entry+'periods.store',{...data,ngay_dong:'2026-01-01'})).status,422);
 assert.equal((await request(entry+'periods.store',{...data,ky_thi_id:'999999999'})).status,422);
 const saved=await request(entry+'periods.store',data);assert.equal(saved.status,302);assert(saved.headers.get('location').endsWith('route=periods.index'));
 const rows=JSON.parse(php(`$s=$conn->prepare('SELECT ten_dot,trang_thai FROM dot_tuyen_sinh WHERE ten_dot=?');$s->execute(array('${marker}'));echo json_encode($s->fetchAll(PDO::FETCH_ASSOC));`));
 assert.deepEqual(rows,[{ten_dot:marker,trang_thai:'khoa'}]);
 const filtered=await(await request(entry+'periods.index&q='+marker)).text();assert(filtered.includes(marker));
 const xss=await(await request(entry+'periods.index&q='+encodeURIComponent('<script>alert(1)</script>'))).text();assert(!xss.includes('<script>alert(1)</script>'));
 console.log('PASS MVC HTTP: auth/roles, routes/methods, rendering, CSRF, dates/exam validation, create/redirect, database row, search and escaping');
}finally{
 php(`$s=$conn->prepare('DELETE FROM dot_tuyen_sinh WHERE ten_dot=?');$s->execute(array('${marker}'));`);
 console.log('MVC fixture removed; main database unchanged.');
}
