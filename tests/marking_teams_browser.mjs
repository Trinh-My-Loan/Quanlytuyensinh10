import {spawn} from 'node:child_process';
import {mkdirSync,writeFileSync} from 'node:fs';
import assert from 'node:assert/strict';
import path from 'node:path';
const out=path.resolve('tests/runtime/marking-teams');mkdirSync(out,{recursive:true});
const base='http://localhost:88/tuyensinh10/Quanlytuyensinh10/HTML/';
const chrome=spawn('C:/Program Files/Google/Chrome/Application/chrome.exe',['--headless=new','--disable-gpu','--remote-debugging-port=9241','--remote-allow-origins=*','--user-data-dir='+path.join(out,'chrome'),'about:blank'],{windowsHide:true,stdio:'ignore'});
let ws,seq=0;const pending=new Map(),sleep=ms=>new Promise(r=>setTimeout(r,ms));
function cdp(method,params={}){return new Promise((resolve,reject)=>{const id=++seq;pending.set(id,{resolve,reject});ws.send(JSON.stringify({id,method,params}));});}
async function evaluate(expression){const r=await cdp('Runtime.evaluate',{expression,returnByValue:true,awaitPromise:true});if(r.exceptionDetails)throw Error(JSON.stringify(r.exceptionDetails));return r.result.value;}
async function go(url){await cdp('Page.navigate',{url});await sleep(700);assert(!await evaluate('/Fatal error|Warning:/.test(document.body.innerText)'));}
try{
 let targets;for(let i=0;i<50;i++){try{targets=await(await fetch('http://127.0.0.1:9241/json/list')).json();break;}catch{await sleep(200);}}
 assert(targets);ws=new WebSocket(targets.find(t=>t.type==='page').webSocketDebuggerUrl);await new Promise((r,j)=>{ws.onopen=r;ws.onerror=j;});
 ws.onmessage=e=>{const m=JSON.parse(e.data),p=pending.get(m.id);if(p){pending.delete(m.id);m.error?p.reject(m.error):p.resolve(m.result);}};
 await cdp('Page.enable');await cdp('Emulation.setDeviceMetricsOverride',{width:1440,height:1000,deviceScaleFactor:1,mobile:false});
 await go(base+'dangnhap.php');await evaluate("fetch('dangnhap.php',{method:'POST',body:new URLSearchParams({username:'myloan',password:'123456'})}).then(r=>r.text())");
 await go(base+'trangchucanbo.php?panel=nhansu&staff_tab=3&dot_id=9103');
 if(await evaluate('document.querySelectorAll(".mt-tile").length')!==3)console.log(await evaluate('({url:location.href,title:document.title,text:document.body.innerText.slice(-1800)})'));
 assert.equal(await evaluate('document.querySelectorAll(".mt-tile").length'),3);
 const subjects=await evaluate('Array.from(document.querySelectorAll(".mt-tile")).map(a=>({url:a.href,name:a.querySelector("h2").textContent}))');
 for(const s of subjects){
  await go(s.url);assert(await evaluate('document.querySelectorAll(".mt-tile").length>=4'));
  const team=await evaluate('document.querySelector(".mt-tile").href');await go(team);
  assert.equal(await evaluate('document.querySelectorAll("#mtSave").length'),1);
  const names=await evaluate('Array.from(document.querySelectorAll("[data-mt-person] b")).map(b=>b.textContent)');assert(names.every(n=>n===s.name));
  assert.equal(await evaluate('document.getElementById("mtSave").disabled'),await evaluate('Array.from(document.getElementsByName("marker_ids[]")).filter(b=>b.checked).length!==8'));
 }
 for(const width of [1440,390]){
  await cdp('Emulation.setDeviceMetricsOverride',{width,height:1000,deviceScaleFactor:1,mobile:width===390});await sleep(200);
  assert(await evaluate('document.documentElement.scrollWidth<=innerWidth'),'Horizontal overflow');
  const shot=await cdp('Page.captureScreenshot',{format:'png'});writeFileSync(path.join(out,'teachers-'+width+'.png'),Buffer.from(shot.data,'base64'));
 }
 await evaluate('document.querySelector(".sw-tabs a:nth-child(3)").click()');await sleep(700);assert.equal(await evaluate('document.querySelectorAll(".mt-tile").length'),3);
 console.log('PASS: three subjects, site teams, specialization, exact-eight button state, tab reset, desktop/mobile (read only).');
}finally{if(ws)ws.close();chrome.kill();}
