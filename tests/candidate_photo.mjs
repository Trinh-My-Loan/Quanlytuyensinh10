import {execFileSync} from 'node:child_process';
import assert from 'node:assert/strict';
import path from 'node:path';
const root=path.resolve(import.meta.dirname,'..');
function php(code){return execFileSync('php',['-r',`require 'db.php';if($dbname!=='ql_tuyensinh10_integration')exit(9);${code}`],{cwd:root,env:{...process.env,QL_DATABASE_NAME:'ql_tuyensinh10_integration'},encoding:'utf8'});}
const user=JSON.parse(php(`echo json_encode($conn->query("SELECT u.username,u.password,ts.id FROM users u JOIN thi_sinh ts ON ts.user_id=u.id WHERE u.username='thuytrang'")->fetch(PDO::FETCH_ASSOC));`));
function digest(){return php(`$s=$conn->query('SELECT SHA1(noi_dung) FROM thi_sinh_anh WHERE thi_sinh_id=${Number(user.id)}');echo json_encode($s->fetchColumn());`);}
const before=digest(),base='http://127.0.0.1:8101/HTML/';
const login=await fetch(base+'dangnhap.php',{method:'POST',body:new URLSearchParams(user),redirect:'manual'});assert.equal(login.status,302);const cookie=login.headers.getSetCookie().at(-1).split(';')[0];
const page='dangkynguyenvong.php?panel=hoso&section=personal&ho_so_id=1&dot_id=1';
const response=await fetch(base+page,{headers:{Cookie:cookie}});assert.equal(response.headers.get('x-test-database'),'ql_tuyensinh10_integration');const html=await response.text();assert(!html.includes('id="candidatePhoto"'));assert(!html.includes('id="candidatePhotoForm"'));assert(html.includes('candidate-photo-readonly'));
const csrf=html.match(/name="csrf" value="([^"]+)"/)[1];const body=new FormData();for(const [key,value] of Object.entries({csrf,action:'candidate_photo',ho_so_id:1,dot_id:1}))body.set(key,String(value));body.set('candidate_photo',new Blob([Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Wl6VYQAAAAASUVORK5CYII=','base64')],{type:'image/png'}),'forged.png');
const upload=await fetch(base+page,{method:'POST',body,headers:{Cookie:cookie},redirect:'manual'});assert.equal(upload.status,200);const error=await upload.text();assert(error.includes('Ảnh định danh chỉ do cán bộ tuyển sinh'));assert.equal(digest(),before);
console.log('PASS: identity photo read only, forged student upload rejected, database photo unchanged');