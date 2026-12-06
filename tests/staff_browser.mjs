import {spawn,execFileSync} from 'node:child_process';
import {mkdirSync,writeFileSync} from 'node:fs';
import path from 'node:path';
import os from 'node:os';
import assert from 'node:assert/strict';
const root=path.resolve(import.meta.dirname,'..'),out=path.join(root,'tests/runtime'),base='http://127.0.0.1:8101/HTML/';
mkdirSync(out,{recursive:true});
const env={...process.env,QL_DATABASE_NAME:'ql_tuyensinh10_integration'};
function php(code){return execFileSync('php',['-d','sys_temp_dir='+os.tmpdir(),'-d','session.save_path='+os.tmpdir()],{cwd:root,env,input:'<?php '+code,encoding:'utf8'});}
let cookie='',browser,ws,seq=0,pending=new Map();
async function request(page,options={}){const r=await fetch(base+page,{redirect:'manual',...options,headers:{Cookie:cookie,...options.headers}});const set=r.headers.get('set-cookie');if(set)cookie=set.split(';')[0];return r;}
async function login(username){cookie='';await request('dangnhap.php');const r=await request('dangnhap.php',{method:'POST',body:new URLSearchParams({username,password:'123456'})});assert.equal(r.status,302);}
function cdp(method,params={}){return new Promise((resolve,reject)=>{const id=++seq;const timer=setTimeout(()=>reject(new Error('CDP timeout '+method)),15000);pending.set(id,{resolve:v=>{clearTimeout(timer);resolve(v);},reject});ws.send(JSON.stringify({id,method,params}));});}
async function evaluate(expression){const r=await cdp('Runtime.evaluate',{expression,returnByValue:true,awaitPromise:true});if(r.exceptionDetails)throw new Error(JSON.stringify(r.exceptionDetails));return r.result.value;}
try{
 await login('myloan');
 for(const page of ['?panel=nhansu&staff_tab=1','?panel=nhansu&staff_tab=2','?panel=nhansu&staff_tab=3','?panel=nhansu&staff_tab=4','?panel=hoidong','?panel=matkhau']){
   const r=await request('trangchucanbo.php'+page);assert.equal(r.headers.get('x-test-database'),'ql_tuyensinh10_integration');const html=await r.text();assert.equal(r.status,200);assert(!/Fatal error|<b>Warning<\/b>/.test(html));assert(html.includes('sw-workspace'));assert(html.includes('Đổi mật khẩu'));console.log('HTTP PASS '+page);
 }
 const exportResponse=await request('trangchucanbo.php?panel=nhansu&staff_download=export');assert.equal(exportResponse.status,200);assert(exportResponse.headers.get('content-type').includes('spreadsheetml'));const bytes=Buffer.from(await exportResponse.arrayBuffer());assert.equal(bytes.subarray(0,2).toString(),'PK');const exportPath=path.join(out,'staff-export.xlsx');writeFileSync(exportPath,bytes);
 const parsed=php(`require 'db.php';function need($c,$m){if(!$c)throw new Exception($m);}require 'staff_excel.php';$r=staff_excel_parse(${JSON.stringify(exportPath.replaceAll('\\','/'))});echo count($r);`);assert(Number(parsed)>0);console.log('XLSX export round trip PASS');
 const workbook=(bad=false)=>Buffer.from(php(`
 require 'db.php';
 $school=$conn->query("SELECT id FROM truong WHERE cap_hoc='THPT' LIMIT 1")->fetchColumn();$mon=$conn->query('SELECT id FROM mon_thi LIMIT 1')->fetchColumn();
 $rows=array(array('MaCB','HoTen','TruongID','MonID','DiaChi','DienThoai','VaiTro','TrangThai','GioiHanCa'),array('SW_HTTP_IMPORT','Can bo Excel',$school,$mon,'01 Test street','0901234567','coi_thi,cham_thi','hoat_dong','3')${bad?",array('SW_HTTP_BAD','Bad row',$school,$mon,'Address','123','coi_thi','hoat_dong','3')":''});
 $xml='<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main"><sheetData>';foreach($rows as $i=>$row){$xml.='<row r="'.($i+1).'">';foreach($row as $c=>$v)$xml.='<c r="'.chr(65+$c).($i+1).'" t="inlineStr"><is><t>'.htmlspecialchars($v,ENT_QUOTES,'UTF-8').'</t></is></c>';$xml.='</row>';}$xml.='</sheetData></worksheet>';
 $p=tempnam(sys_get_temp_dir(),'swtest');$z=new ZipArchive();$z->open($p,ZipArchive::OVERWRITE);$z->addFromString('xl/worksheets/sheet1.xml',$xml);$z->close();echo base64_encode(file_get_contents($p));unlink($p);`),'base64');
 async function importFile(bad){const page=await(await request('trangchucanbo.php?panel=nhansu')).text();const csrf=page.match(/name="csrf" value="([^"]+)"/)[1];const form=new FormData();form.set('csrf',csrf);form.set('action','staff_import');form.set('staff_excel',new Blob([workbook(bad)]),'can-bo.xlsx');return request('trangchucanbo.php?panel=nhansu',{method:'POST',body:form});}
 let r=await importFile(true);let html=await r.text();assert(html.includes('Dòng 3'));assert.equal(php(`require 'db.php';echo $conn->query("SELECT COUNT(*) FROM can_bo_ho_so WHERE ma_can_bo='SW_HTTP_IMPORT'")->fetchColumn();`),'0');console.log('XLSX import rollback PASS');
 r=await importFile(false);assert.equal(r.status,302);assert.equal(php(`require 'db.php';echo $conn->query("SELECT dien_thoai FROM can_bo_ho_so WHERE ma_can_bo='SW_HTTP_IMPORT'")->fetchColumn();`),'0901234567');console.log('XLSX import leading zero PASS');
 await login('thuytrang');assert.equal((await request('trangchucanbo.php?staff_download=export')).status,403);console.log('Role access PASS');
 browser=spawn('C:/Program Files/Google/Chrome/Application/chrome.exe',['--headless=new','--disable-gpu','--no-first-run','--no-default-browser-check','--remote-debugging-port=9231','--remote-allow-origins=*','--user-data-dir='+path.join(out,'staff-chrome'),'about:blank'],{windowsHide:true,stdio:'ignore'});
 let targets;for(let i=0;i<50;i++){try{targets=await(await fetch('http://127.0.0.1:9231/json/list')).json();break;}catch{await new Promise(r=>setTimeout(r,200));}}assert(targets,'Chrome failed to start');ws=new WebSocket(targets.find(t=>t.type==='page').webSocketDebuggerUrl);await new Promise((resolve,reject)=>{ws.onopen=resolve;ws.onerror=reject;});ws.onmessage=e=>{const m=JSON.parse(e.data);if(m.id&&pending.has(m.id)){const p=pending.get(m.id);pending.delete(m.id);m.error?p.reject(m.error):p.resolve(m.result);}};
 await cdp('Page.enable');await cdp('Runtime.enable');await cdp('Emulation.setDeviceMetricsOverride',{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
 async function go(page){await cdp('Page.navigate',{url:base+page});for(let i=0;i<40;i++){await new Promise(r=>setTimeout(r,150));if(await evaluate('document.readyState')==='complete')break;}assert(!await evaluate('/Fatal error|<b>Warning<\\/b>/.test(document.body.innerHTML)'));}
 await go('dangnhap.php');await evaluate("fetch('dangnhap.php',{method:'POST',body:new URLSearchParams({username:'myloan',password:'123456'})}).then(r=>r.text())");
 for(const panel of ['nhansu&staff_tab=1','nhansu&staff_tab=2','nhansu&staff_tab=3','nhansu&staff_tab=4','hoidong','matkhau']){await go('trangchucanbo.php?panel='+panel);assert(await evaluate('!!document.querySelector(".sw-workspace")'));assert.equal(await evaluate('document.documentElement.scrollWidth<=innerWidth'),true);if(panel.startsWith('nhansu'))assert.equal(await evaluate('document.querySelectorAll(".sw-tabs a").length'),4);const shot=await cdp('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});writeFileSync(path.join(out,'staff-'+panel.replaceAll('&','-').replaceAll('=','-')+'.png'),Buffer.from(shot.data,'base64'));console.log('BROWSER PASS '+panel);}
 await cdp('Emulation.setDeviceMetricsOverride',{width:390,height:844,deviceScaleFactor:1,mobile:true});await go('trangchucanbo.php?panel=nhansu');assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));const shot=await cdp('Page.captureScreenshot',{format:'png'});writeFileSync(path.join(out,'staff-mobile.png'),Buffer.from(shot.data,'base64'));console.log('MOBILE PASS');
}finally{
 if(ws)ws.close();if(browser)browser.kill();
 php(`require 'db.php';$ids=$conn->query("SELECT user_id FROM can_bo_ho_so WHERE ma_can_bo IN ('SW_HTTP_IMPORT','SW_HTTP_BAD')")->fetchAll(PDO::FETCH_COLUMN);foreach($ids as $id){$s=$conn->prepare('DELETE FROM can_bo_ho_so WHERE user_id=?');$s->execute(array($id));$s=$conn->prepare('DELETE FROM users WHERE id=?');$s->execute(array($id));}`);
}
