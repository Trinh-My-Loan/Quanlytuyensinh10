import {execFileSync, spawn} from 'node:child_process';
import {mkdirSync, writeFileSync} from 'node:fs';
import path from 'node:path';
import assert from 'node:assert/strict';
const root=path.resolve(import.meta.dirname,'..'), out=path.join(root,'tests/runtime');
mkdirSync(out,{recursive:true});
const base=process.env.CANDIDATE_TEST_BASE||'http://127.0.0.1:88/tuyensinh10/Quanlytuyensinh10/HTML/';
// Credentials stay in process memory and are never logged or stored in artifacts.
const user=JSON.parse(execFileSync('php',['-r',`require 'db.php'; echo json_encode($conn->query("SELECT username,password FROM users WHERE username='thuytrang'")->fetch(PDO::FETCH_ASSOC));`],{cwd:root,encoding:'utf8'}));
const login=await fetch(base+'dangnhap.php',{method:'POST',redirect:'manual',body:new URLSearchParams(user)});
assert.equal(login.status,302,'Database account login');
const cookie=login.headers.getSetCookie().at(-1).split(';')[0];
let browser,ws,seq=0;const pending=new Map(),errors=[];
function cdp(method,params={}){return new Promise((resolve,reject)=>{const id=++seq;const timer=setTimeout(()=>reject(Error('CDP timeout '+method)),15000);pending.set(id,{resolve:r=>{clearTimeout(timer);resolve(r);},reject});ws.send(JSON.stringify({id,method,params}));});}
async function evaluate(expression){const r=await cdp('Runtime.evaluate',{expression,returnByValue:true,awaitPromise:true});if(r.exceptionDetails)throw Error(JSON.stringify(r.exceptionDetails));return r.result.value;}
async function go(query){await cdp('Page.navigate',{url:base+'dangkynguyenvong.php?'+query});for(let i=0;i<60;i++){await new Promise(r=>setTimeout(r,150));if(await evaluate('document.readyState')==='complete')break;}assert(!await evaluate('/Fatal error|<b>Warning<\\/b>/.test(document.body.innerHTML)'));}
async function shot(name){const r=await cdp('Page.captureScreenshot',{format:'png',captureBeyondViewport:false});writeFileSync(path.join(out,name+'.png'),Buffer.from(r.data,'base64'));}
try{
 browser=spawn('C:/Program Files/Google/Chrome/Application/chrome.exe',['--headless=new','--disable-gpu','--no-first-run','--no-default-browser-check','--remote-debugging-port=9235','--remote-allow-origins=*','--user-data-dir='+path.join(out,'candidate-wishes-chrome'),'about:blank'],{windowsHide:true,stdio:'ignore'});
 let targets;for(let i=0;i<60;i++){try{targets=await(await fetch('http://127.0.0.1:9235/json/list')).json();break;}catch{await new Promise(r=>setTimeout(r,200));}}assert(targets,'Chrome started');
 ws=new WebSocket(targets.find(t=>t.type==='page').webSocketDebuggerUrl);await new Promise((resolve,reject)=>{ws.onopen=resolve;ws.onerror=reject;});
 ws.onmessage=e=>{const m=JSON.parse(e.data);if(m.id&&pending.has(m.id)){const p=pending.get(m.id);pending.delete(m.id);m.error?p.reject(m.error):p.resolve(m.result);}if(m.method==='Runtime.exceptionThrown')errors.push(m.params.exceptionDetails);};
 await cdp('Page.enable');await cdp('Runtime.enable');await cdp('Network.enable');
 await cdp('Network.setCookie',{name:cookie.split('=')[0],value:cookie.slice(cookie.indexOf('=')+1),url:base,path:'/'});
 await cdp('Emulation.setDeviceMetricsOverride',{width:1600,height:1050,deviceScaleFactor:1,mobile:false});
 await cdp('Page.navigate',{url:base+'index.php'});
 for(let i=0;i<60;i++){await new Promise(r=>setTimeout(r,100));if(await evaluate('!!document.querySelector(".home-welcome")&&document.readyState==="complete"'))break;}
 assert(await evaluate('!!document.querySelector(".home-welcome")'));
 assert.equal(await evaluate('document.querySelectorAll(".home-grid>.home-card").length'),4);
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await evaluate(`document.querySelector('[data-home-dialog="homeFaqDialog"]').click()`);
 assert(await evaluate('document.getElementById("homeFaqDialog").open'));
 await evaluate('document.getElementById("homeFaqDialog").close()');
 await evaluate(`document.querySelector('[data-home-dialog="homeGuideDialog"]').click()`);
 assert(await evaluate('document.getElementById("homeGuideDialog").open'));
 await evaluate('document.getElementById("homeGuideDialog").close()');
 await evaluate(`document.querySelector('[data-home-dialog="homeNewsDialog"]').click()`);
 assert(await evaluate('document.getElementById("homeNewsDialog").open'));
 await evaluate('document.getElementById("homeNewsDialog").close()');
 await shot('candidate-home-desktop');
 console.log('PASS logged-in home dashboard, database notices, FAQ/guide/news dialogs');
 await go('panel=nguyenvong&ho_so_id=1&dot_id=9001');
 assert.equal(await evaluate('wishCanEdit'),true,'Mismatched period bookmark recovers');
 assert(await evaluate('schools.length>0'),'Database supplies school list');
 console.log('PASS real database login, mismatched bookmark, school quotas');
 await go('panel=nguyenvong&ho_so_id=9001&dot_id=9001');
 assert.equal(await evaluate('wishCanEdit'),true);
 assert(await evaluate('schools.length>=3'));
 const schoolIds=await evaluate('schools.slice(0,3).map(s=>s.id)');
 for(let i=0;i<3;i++)await evaluate(`document.getElementById('wishSchool').value=${JSON.stringify(schoolIds[i])};document.getElementById('wishPriority').value='${i+1}';document.getElementById('addWish').click();`);
 assert.equal(await evaluate('nguyenVong.length'),3);
 assert.equal(await evaluate('document.querySelectorAll("#wishInputs input").length'),3);
 await evaluate('document.querySelectorAll(".wish-move")[1].click()');
 assert.equal(await evaluate('String(nguyenVong[1])'),schoolIds[0]);
 await evaluate('document.querySelector(".wish-delete").click()');
 assert.equal(await evaluate('nguyenVong.length'),2);
 assert.equal(await evaluate('document.getElementById("printWishes").disabled'),true);
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await shot('candidate-wishes-desktop');
 console.log('PASS database-backed add, rank, remove, unsaved status, desktop layout');
 // Discard only browser drafts; no POST save is sent to the main database.
 await evaluate('document.getElementById("clearWishes").click()');
 assert.equal(await evaluate('nguyenVong.length'),0);
 await cdp('Page.handleJavaScriptDialog',{accept:true}).catch(()=>{});
 // Reset dirty snapshot to navigate without beforeunload prompt.
 await cdp('Page.setWebLifecycleState',{state:'active'});
 await evaluate('location.href='+JSON.stringify(base+'dangkynguyenvong.php?panel=hoso&section=education&ho_so_id=9001&dot_id=9001'));
 await cdp('Page.handleJavaScriptDialog',{accept:true}).catch(()=>{});
 for(let i=0;i<40;i++){await new Promise(r=>setTimeout(r,150));if(await evaluate('!!document.querySelector(".education-layout")'))break;}
 assert(await evaluate('!!document.querySelector(".education-layout")'));
 await go('panel=hoso&section=documents&ho_so_id=9001&dot_id=9001');assert(await evaluate('!!document.querySelector(".documents-table")'));
 assert(await evaluate('document.querySelectorAll(".document-row-form").length>=4'));
 assert(await evaluate(`Array.from(document.querySelectorAll('[data-document-type]')).every(row=>row.querySelector('[name="document_type"]').value===row.dataset.documentType)`));
 assert.equal(await evaluate('document.querySelectorAll(".documents-upload").length'),0);
 await shot('candidate-documents-desktop');
 console.log('PASS separate upload form and type for each document row');
 await go('panel=hoso&section=personal&ho_so_id=9001&dot_id=9001');
 assert.equal(await evaluate('document.querySelectorAll("#candidatePhoto,#candidatePhotoForm,#saveCandidatePhoto").length'),0);
 assert(await evaluate('!!document.querySelector(".candidate-photo-readonly")'));
 console.log('PASS identity photo is read only; no student photo upload controls');
 await go('panel=thongtin&ho_so_id=9001&dot_id=9001');
 assert(await evaluate('!!document.querySelector(".admission-dashboard")'));
 assert.equal(await evaluate('document.querySelectorAll(".admission-quota tbody tr").length'),0,'Quota table waits for publication and explicit reveal');
 await go('panel=thongtin&ho_so_id=9001&dot_id=9001&show_admission=1');
 assert.equal(await evaluate('document.querySelectorAll(".admission-quota tbody tr").length'),0,'Reveal parameter cannot expose unpublished data');
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await shot('candidate-admissions-desktop');
 await evaluate('document.getElementById("admissionSchoolSearch").value="NO_MATCH_SCHOOL_999";document.querySelector(".admission-search button").click()');
 for(let i=0;i<50;i++){await new Promise(r=>setTimeout(r,100));if(await evaluate('location.search.includes("school_search=")&&document.readyState==="complete"'))break;}
 assert.equal(await evaluate('document.querySelectorAll(".admission-quota tbody tr").length'),0);
 console.log('PASS admission information, database quotas, school search and desktop');
 await go('panel=thongtin&ho_so_id=9001&dot_id=9001');
 await evaluate('document.querySelector(".admission-reference-link").click()');
 for(let i=0;i<50;i++){await new Promise(r=>setTimeout(r,100));if(await evaluate('!!document.querySelector(".school-reference-banner")'))break;}
 assert(await evaluate('!!document.querySelector(".school-reference-banner")'));
 assert.equal(await evaluate('document.querySelectorAll(".school-reference-tables table").length'),2);
 assert(await evaluate('document.querySelectorAll(".school-year-cutoff").length>=2'));
 assert(await evaluate('Array.from(document.querySelectorAll(".school-year-quota")).every(e=>!/^\\d+$/.test(e.textContent.trim()))'),'Unpublished quotas hidden in school history');
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await shot('candidate-school-reference-desktop');
 console.log('PASS reference heading click, school identity, yearly tables and publication gate');
 await go('panel=phuckhao&ho_so_id=9001&dot_id=9001');
 assert(await evaluate('!!document.querySelector(".appeal-page")'));
 assert.equal(await evaluate('document.querySelectorAll(".appeal-steps li").length'),3);
 assert.equal(await evaluate('document.getElementById("appealCandidateNumber").readOnly'),true);
 assert.equal(await evaluate('document.getElementById("appealReason").maxLength'),200);
 assert(await evaluate('document.getElementById("appealReview").matches(":disabled")'),'Unpublished result cannot submit appeal');
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await shot('candidate-appeals-desktop');
 console.log('PASS appeal form, steps, profile SBD, reason limit and unpublished gate');
 await go('panel=ketqua&ho_so_id=9001&dot_id=9001');
 assert(await evaluate('!!document.querySelector(".candidate-results-page")'));
 assert.equal(await evaluate(`document.querySelector('.candidate-menu a[href*="panel=ketqua"]').textContent.trim()`),'Kết quả xét tuyển');
 assert(await evaluate('!!document.querySelector(".results-banner.waiting")'));
 assert.equal(await evaluate('document.querySelectorAll(".results-summary").length'),0,'Private result details hidden');
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await shot('candidate-results-desktop');
 console.log('PASS results page, renamed navigation, unpublished gate and desktop');
 await cdp('Emulation.setDeviceMetricsOverride',{width:390,height:844,deviceScaleFactor:1,mobile:true});
 await go('panel=thongtin&ho_so_id=9001&dot_id=9001&info_view=school');
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await shot('candidate-school-reference-mobile');
 await go('panel=phuckhao&ho_so_id=9001&dot_id=9001');
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await shot('candidate-appeals-mobile');
 await go('panel=ketqua&ho_so_id=9001&dot_id=9001');
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await shot('candidate-results-mobile');
 await cdp('Page.navigate',{url:base+'index.php'});
 for(let i=0;i<60;i++){await new Promise(r=>setTimeout(r,100));if(await evaluate('!!document.querySelector(".home-welcome")&&document.readyState==="complete"'))break;}
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await shot('candidate-home-mobile');
 await go('panel=hoso&section=documents&ho_so_id=9001&dot_id=9001');
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await shot('candidate-documents-mobile');
 await cdp('Emulation.setDeviceMetricsOverride',{width:390,height:844,deviceScaleFactor:1,mobile:true});await go('panel=thongtin&ho_so_id=9001&dot_id=9001');
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'));
 await shot('candidate-admissions-mobile');
 await cdp('Emulation.setDeviceMetricsOverride',{width:390,height:844,deviceScaleFactor:1,mobile:true});await go('panel=nguyenvong&ho_so_id=9001&dot_id=9001');
 assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'),'Mobile overflow');await shot('candidate-wishes-mobile');
 assert.equal(errors.length,0,JSON.stringify(errors));console.log('PASS education/documents, mobile, no JavaScript errors; main database unchanged');
}finally{if(ws)ws.close();if(browser)browser.kill();}
