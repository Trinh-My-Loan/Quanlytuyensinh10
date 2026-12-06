// Creates and removes one owned fixture in the integration database only.
const assert = require('node:assert/strict');
const {execFileSync} = require('node:child_process');
const base='http://127.0.0.1:8098/HTML/';
const database='ql_tuyensinh10_integration';
const client='C:/wamp/bin/mysql/mysql5.0.51b/bin/mysql.exe';
const name='REGION-TEST-'+Date.now();
let cookie='', createdId=0;
function sql(query){return execFileSync(client,['-h','127.0.0.1','-u','root','-N','-B',database,'-e',query],{encoding:'utf8'}).trim();}
async function request(path,values){
 const response=await fetch(new URL(path,base),{redirect:'manual',method:values?'POST':'GET',headers:cookie?{Cookie:cookie}:{},body:values?new URLSearchParams(values):undefined});
 const cookies=response.headers.getSetCookie();if(cookies.length)cookie=cookies.map(s=>s.split(';')[0]).join('; ');return response;
}
(async()=>{
 try{
  const login=await request('dangnhap.php',{username:'myloan',password:'123456'});assert.equal(login.status,302);
  const path='trangchucanbo.php?panel=hoso&dot_id=1&profile_tab=areas';
  const page=await request(path);assert.equal(page.headers.get('x-test-database'),database,'Wrong database; refusing mutations');
  const html=await page.text();assert.match(html,/id="profileRegionOpen"/);assert.match(html,/id="profileRegionDialog"/);
  const csrf=html.match(/name="csrf" value="([^"]+)"/)[1];
  const post={csrf,action:'save_region',region_origin:'profiles',khu_vuc_id:'',diem_khu_vuc:'0',ten_khu_vuc:''};
  const invalid=await request(path,post);assert.equal(invalid.status,200);assert.match(await invalid.text(),/id="profileRegionDialog"[^>]*data-open="1"/);
  post.ten_khu_vuc=name;const saved=await request(path,post);assert.equal(saved.status,302);
  createdId=Number(sql("SELECT id FROM khu_vuc WHERE ten_khu_vuc='"+name+"'"));assert.ok(Number.isSafeInteger(createdId)&&createdId>0);
  assert.equal(sql('SELECT diem_uu_tien FROM khu_vuc WHERE id='+createdId),'0.00');
  const updated=await request(saved.headers.get('location'));assert.match(await updated.text(),new RegExp(name));
  const duplicate=await request(path,post);assert.equal(duplicate.status,200);assert.match(await duplicate.text(),/id="profileRegionDialog"[^>]*data-open="1"/);
  assert.equal(sql("SELECT COUNT(*) FROM khu_vuc WHERE ten_khu_vuc='"+name+"'"),'1');
  console.log('PASS region button, dialog, validation, save, card refresh, duplicate rejection');
 }finally{
  if(createdId)sql("DELETE FROM khu_vuc WHERE id="+createdId+" AND ten_khu_vuc='"+name+"'");
 }
})().catch(error=>{console.error(error);process.exitCode=1;});
