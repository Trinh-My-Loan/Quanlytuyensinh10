import {spawn,execFileSync} from 'node:child_process';
import {mkdirSync,writeFileSync} from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';
const root=path.resolve(import.meta.dirname,'..'),out=path.join(root,'tests/runtime');mkdirSync(out,{recursive:true});
for(const page of ['trangchucanbo','trangchuthuky','nhapdiem','xt']){
 const original=execFileSync('git',['-c','safe.directory='+root,'show','HEAD:HTML/'+page+'.html'],{cwd:root,encoding:'utf8'}).replace(/\r\n/g,'\n');
 const current=(await import('node:fs')).readFileSync(path.join(root,'HTML',page+'.php'),'utf8').replace(/\r\n/g,'\n');
 assert.equal(current.match(/<style>([\s\S]*?)<\/style>/)[1],original.match(/<style>([\s\S]*?)<\/style>/)[1],'Original CSS changed: '+page);
}
const browser=spawn('C:/Program Files/Google/Chrome/Application/chrome.exe',['--headless=new','--disable-gpu','--no-first-run','--no-default-browser-check','--remote-debugging-port=9228','--remote-allow-origins=*','--user-data-dir='+path.join(out,'chrome'),'about:blank'],{windowsHide:true,stdio:'ignore'});
let ws,seq=0,pending=new Map(),errors=[];
try{
 let targets;
 for(let i=0;i<40;i++){try{targets=await(await fetch('http://127.0.0.1:9228/json/list')).json();break;}catch{await new Promise(r=>setTimeout(r,200));}}
 assert(targets,'Headless Chrome did not start');
 ws=new WebSocket(targets.find(t=>t.type==='page').webSocketDebuggerUrl);await new Promise((resolve,reject)=>{ws.onopen=resolve;ws.onerror=reject;});
 ws.onmessage=e=>{const m=JSON.parse(e.data);if(m.id&&pending.has(m.id)){const p=pending.get(m.id);pending.delete(m.id);m.error?p.reject(m.error):p.resolve(m.result);}if(m.method==='Runtime.exceptionThrown')errors.push(m.params.exceptionDetails.text+' '+JSON.stringify(m.params.exceptionDetails.exception));};
 ws.onclose=e=>{for(const p of pending.values())p.reject(new Error('CDP closed: '+e.code+' '+e.reason));pending.clear();};
 function cdp(method,params={}){return new Promise((resolve,reject)=>{const id=++seq;const timer=setTimeout(()=>reject(new Error('CDP timeout: '+method)),10000);pending.set(id,{resolve:r=>{clearTimeout(timer);resolve(r);},reject:e=>{clearTimeout(timer);reject(e);}});ws.send(JSON.stringify({id,method,params}));});}
 async function evaluate(expression){const r=await cdp('Runtime.evaluate',{expression,awaitPromise:true,returnByValue:true});if(r.exceptionDetails)throw new Error(JSON.stringify(r.exceptionDetails));return r.result.value;}
 await cdp('Page.enable');await cdp('Runtime.enable');await cdp('Emulation.setDeviceMetricsOverride',{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
 async function go(page){await cdp('Page.navigate',{url:'http://127.0.0.1:8099/Quanlytuyensinh10/HTML/'+page});for(let i=0;i<30;i++){if(await evaluate('document.readyState')==='complete')break;await new Promise(r=>setTimeout(r,100));}await new Promise(r=>setTimeout(r,300));assert(!await evaluate('/Fatal error|<b>Warning<\\/b>/.test(document.body.innerHTML)'));}
 async function screenshot(name){const shot=await cdp('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});writeFileSync(path.join(out,name+'.png'),Buffer.from(shot.data,'base64'));}
 async function login(name){await go('dangnhap.php');await evaluate(`fetch('dangnhap.php',{method:'POST',body:new URLSearchParams({username:${JSON.stringify(name)},password:'123456'})}).then(r=>r.text())`);}
 await go('index.php');await screenshot('index');assert(await evaluate('!!document.querySelector(".hero-banner .grid-container")'));
 assert.equal(await evaluate("fetch('index.php').then(r=>r.headers.get('X-Test-Database'))"),'ql_tuyensinh10_integration');
 execFileSync('C:/wamp/bin/mysql/mysql5.0.51b/bin/mysql.exe',['-h','127.0.0.1','-u','root','ql_tuyensinh10_integration','-e',"DELETE FROM nguyen_vong WHERE ho_so_id=1 AND dot_id=1; SET @nv=(SELECT COALESCE(MAX(id),0) FROM nguyen_vong); INSERT INTO nguyen_vong VALUES (@nv+1,1,1,6,1),(@nv+2,1,1,5,2),(@nv+3,1,1,7,3);"]);
 await login('thuytrang');await go('dangkynguyenvong.php');await screenshot('nguyenvong');assert.equal(await evaluate('document.querySelectorAll(".selected-item").length'),3);
 assert.equal(await evaluate('wishCanEdit'),true);
 await evaluate("var areaSelect=document.getElementById('schoolArea');areaSelect.value=Array.from(areaSelect.options).find(o=>o.textContent==='Phường Xuân Hòa').value;areaSelect.dispatchEvent(new Event('change'))");
 assert.equal(await evaluate('Array.from(document.querySelectorAll(".school-row")).filter(r=>!r.hidden).length'),2);assert.equal(await evaluate('nguyenVong.length'),3);
 await evaluate("document.getElementById('schoolArea').value='';document.getElementById('schoolArea').dispatchEvent(new Event('change'))");
 await evaluate("document.getElementById('searchSchool').value='nguyen thi minh khai';document.getElementById('searchSchool').dispatchEvent(new Event('input'))");
 assert.equal(await evaluate('Array.from(document.querySelectorAll(".school-row")).filter(r=>!r.hidden).length'),1);
 await evaluate("document.getElementById('searchSchool').value='khong-co-truong-nay';document.getElementById('searchSchool').dispatchEvent(new Event('input'))");assert.equal(await evaluate('document.getElementById("schoolEmpty").hidden'),false);
 await evaluate("document.getElementById('searchSchool').value='';document.getElementById('searchSchool').dispatchEvent(new Event('input'))");
 await evaluate('document.querySelector(".selected-item .delete-btn").click();Array.from(document.querySelectorAll("[data-school]")).find(b=>b.dataset.school==="6").click();document.querySelector(".selected-item:last-child button").click();');
 assert.equal(await evaluate('Array.from(document.querySelectorAll("#wishInputs input")).map(e=>e.value).join(",")'),'5,6,7');
 await evaluate('document.getElementById("wishForm").requestSubmit()');await new Promise(r=>setTimeout(r,500));await go('dangkynguyenvong.php');assert.equal(await evaluate('nguyenVong.join(",")'),'5,6,7');
 assert.equal(await evaluate('wishDirty()'),false);
 await cdp('Emulation.setDeviceMetricsOverride',{width:390,height:844,deviceScaleFactor:1,mobile:true});await screenshot('nguyenvong-mobile');assert(await evaluate('document.documentElement.scrollWidth<=window.innerWidth'));
 await cdp('Emulation.setDeviceMetricsOverride',{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
 execFileSync('C:/wamp/bin/mysql/mysql5.0.51b/bin/mysql.exe',['-h','127.0.0.1','-u','root','ql_tuyensinh10_integration','-e',"UPDATE dot_tuyen_sinh SET trang_thai='khoa' WHERE id=1"]);
 await go('dangkynguyenvong.php');assert.equal(await evaluate('wishCanEdit'),false);assert.equal(await evaluate('document.querySelector(".wish-fields").disabled'),true);await screenshot('nguyenvong-khoa');
 execFileSync('C:/wamp/bin/mysql/mysql5.0.51b/bin/mysql.exe',['-h','127.0.0.1','-u','root','ql_tuyensinh10_integration','-e',"UPDATE dot_tuyen_sinh SET trang_thai='mo' WHERE id=1"]);
 await login('ngocluong');
 for(const [page,name,selector]of [['trangchucanbo.php','canbo','sidebar .sidebar-menu'],['nhapdiem.php','nhapdiem','#candidateScores'],['trangchuthuky.php','thuky','#selectTui'],['xt.php','xettuyen','.tab-menu']]){await go(page);assert(await evaluate('!!document.querySelector('+JSON.stringify(selector)+')'));await screenshot(name);}
 assert(await evaluate('document.getElementById("admissionSource").textContent.includes("NV1")'));await evaluate('switchTab(2);document.getElementById("searchCandidate").value="Nguyễn Thùy Trang";document.getElementById("filterNV").value="nv2";filterCandidates()');assert.equal(await evaluate('Array.from(document.querySelectorAll("#tableThiSinh tr")).filter(r=>!r.hidden).length'),1);await screenshot('xettuyen-nguyenvong');
 await go('nhapdiem.php');await evaluate("document.getElementById('candidateIdentifier').value='01001001';lookupCandidate()");assert.equal(await evaluate('document.getElementById("candidateName").value'),'Nguyễn Thùy Trang');assert.equal(Number(await evaluate('document.getElementById("score1").value')),Number(execFileSync('C:/wamp/bin/mysql/mysql5.0.51b/bin/mysql.exe',['-h','127.0.0.1','-u','root','-N','ql_tuyensinh10_integration','-e','SELECT diem FROM diem_thi WHERE bai_thi_id=1'],{encoding:'utf8'}).trim()));
 await go('trangchuthuky.php');await evaluate('switchTab(3)');assert.equal(await evaluate('document.getElementById("secretary-3").hidden'),false);
 await go('xt.php?tab=1&survey_population=tat_ca&survey_threshold=20&survey_capacity=1');assert(await evaluate('!!document.getElementById("surveySource")'));assert(await evaluate('Array.from(document.querySelectorAll(".survey-bar")).some(b=>parseFloat(b.style.height)>50)'));await screenshot('khaosat-mophong');
 await evaluate("fetch('xt.php',{method:'POST',body:new URLSearchParams({csrf:document.querySelector('[name=csrf]').value,action:'admit',dot_id:'1'})}).then(r=>r.text())");
 await go('xt.php?dot_id=1&tab=3&admitted_school=5');assert(await evaluate('document.getElementById("schoolAdmittedResults").textContent.includes("Nguyễn Thùy Trang")'));await screenshot('truong-trungtuyen');
 await go('demo_quan_ly_phach.php?tui=5&tab=cancel');await screenshot('phach');await evaluate('document.getElementById("reason").value="Test giao diện";document.getElementById("openCancel").click()');assert(await evaluate('document.getElementById("overlay").classList.contains("show")'));await screenshot('xacnhanphach');
 assert.equal(errors.length,0,JSON.stringify(errors));
 console.log('PASS: original layout selectors, wishes add/remove/reorder/persist, score lookup, secretary tabs, phach confirmation; screenshots in tests/runtime.');
}finally{if(ws)ws.close();browser.kill();}
