import {execFileSync} from 'node:child_process';
import path from 'node:path';
import assert from 'node:assert/strict';
const root=path.resolve(import.meta.dirname,'..');
function php(code){return execFileSync('php',['-r',`require 'db.php';if($dbname!=='ql_tuyensinh10_integration')exit(9);${code}`],{cwd:root,env:{...process.env,QL_DATABASE_NAME:'ql_tuyensinh10_integration'},encoding:'utf8'});}
const fixture=JSON.parse(php(`
$conn->beginTransaction();
$student=$conn->query("SELECT ts.id,u.username,u.password FROM thi_sinh ts JOIN users u ON u.id=ts.user_id WHERE u.username='thuytrang'")->fetch(PDO::FETCH_ASSOC);
$other=$conn->query("SELECT username,password FROM users WHERE role='thisinh' AND username<>'thuytrang' ORDER BY id LIMIT 1")->fetch(PDO::FETCH_ASSOC);
$exam=(int)$conn->query('SELECT MAX(id)+1000 FROM ky_thi')->fetchColumn();$dot=(int)$conn->query('SELECT MAX(id)+1000 FROM dot_tuyen_sinh')->fetchColumn();$profile=(int)$conn->query('SELECT MAX(id)+1000 FROM ho_so')->fetchColumn();
$conn->exec("INSERT INTO ky_thi (id,ma_ky_thi,ten_ky_thi,nam_hoc,ngay_thi,trang_thai) VALUES ($exam,'DOC_HTTP_$exam','Document HTTP test','2026-2027','2027-06-01','nhan_ho_so')");
$conn->exec("INSERT INTO dot_tuyen_sinh (id,ky_thi_id,ten_dot,ngay_mo,ngay_dong,delta,trang_thai) VALUES ($dot,$exam,'Document HTTP test','2020-01-01','2030-12-31',1,'mo')");
$conn->exec("INSERT INTO ho_so (id,thi_sinh_id,ky_thi_id,so_bao_danh,diem_uu_tien,trang_thai) VALUES ($profile,".(int)$student['id'].",$exam,'DOC$profile',0,'da_duyet')");
$conn->commit();echo json_encode(array('student'=>$student,'other'=>$other,'exam'=>$exam,'dot'=>$dot,'profile'=>$profile));`));
const base='http://127.0.0.1:8101/HTML/';let cookie='';
async function request(page,body){const r=await fetch(base+page,{method:body?'POST':'GET',body,redirect:'manual',headers:{Cookie:cookie}});if(r.headers.getSetCookie().length)cookie=r.headers.getSetCookie().at(-1).split(';')[0];return r;}
const page='dangkynguyenvong.php?panel=hoso&section=documents&ho_so_id='+fixture.profile+'&dot_id='+fixture.dot;
const pdf=Buffer.from('%PDF-1.4\n1 0 obj << /Type /Catalog >> endobj\ntrailer << /Root 1 0 R >>\n%%EOF\n');
const png=Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Wl6VYQAAAAASUVORK5CYII=','base64');
try{
 assert.equal((await request('dangnhap.php',new URLSearchParams(fixture.student))).status,302);
 const response=await request(page);assert.equal(response.headers.get('x-test-database'),'ql_tuyensinh10_integration');const html=await response.text();
 assert.equal((html.match(/class="document-row-form"/g)||[]).length,4);
 const csrf=html.match(/name="csrf" value="([^"]+)"/)[1];
 async function upload(type,bytes=pdf,{token=csrf,profile=fixture.profile,dot=fixture.dot}={}){const body=new FormData();for(const [k,v] of Object.entries({csrf:token,action:'candidate_document',ho_so_id:profile,dot_id:dot,document_type:type}))body.set(k,String(v));body.set('document_file',new Blob([bytes],{type:bytes===pdf?'application/pdf':'image/png'}),type+(bytes===pdf?'.pdf':'.png'));return request(page,body);}
 assert.equal((await upload('hoc_ba')).status,302);
 assert.equal((await upload('khai_sinh')).status,302);
 function stored(){return JSON.parse(php(`echo json_encode($conn->query('SELECT id,loai,trang_thai,dung_luong FROM ho_so_tai_lieu WHERE ho_so_id=${fixture.profile} AND dot_id=${fixture.dot} ORDER BY loai')->fetchAll(PDO::FETCH_ASSOC));`));}
 let docs=stored();assert.deepEqual(docs.map(d=>d.loai),['hoc_ba','khai_sinh']);
 let hocba=docs.find(d=>d.loai==='hoc_ba');
 const downloaded=await request('taigiayto.php?id='+hocba.id+'&download=1');assert.equal(downloaded.status,200);assert(downloaded.headers.get('content-disposition').startsWith('attachment'));assert.deepEqual(Buffer.from(await downloaded.arrayBuffer()),pdf);
 php(`$conn->exec("UPDATE ho_so_tai_lieu SET trang_thai='hop_le' WHERE id=${Number(hocba.id)}");`);
 const largePng=Buffer.concat([png,Buffer.alloc(1300000,0)]);
 assert.equal((await upload('hoc_ba',largePng)).status,302,'Upload above legacy packet size');
 docs=stored();assert.equal(docs.length,2,'Replace only same category');hocba=docs.find(d=>d.loai==='hoc_ba');assert.equal(hocba.trang_thai,'cho_tiep_nhan');assert.equal(Number(hocba.dung_luong),largePng.length);
 const large=await request('taigiayto.php?id='+hocba.id);assert.deepEqual(Buffer.from(await large.arrayBuffer()),largePng,'Chunked content preserved');
 assert.equal((await upload('fake_type')).status,200);
 assert.equal((await upload('anh',pdf)).status,200,'Photo cannot accept PDF');
 assert.equal((await upload('hoc_ba',Buffer.from('<?php invalid ?>'))).status,200,'Executable rejected');
 assert.equal((await upload('hoc_ba',pdf,{token:'wrong'})).status,200);
 assert.equal((await upload('hoc_ba',pdf,{profile:999999999})).status,200);
 assert.equal((await upload('hoc_ba',pdf,{dot:999999999})).status,200);
 docs=stored();assert.equal(Number(docs.find(d=>d.loai==='hoc_ba').dung_luong),largePng.length,'Rejected replacement preserves previous file');
 php(`$conn->exec("UPDATE dot_tuyen_sinh SET trang_thai='khoa' WHERE id=${fixture.dot}");`);assert.equal((await upload('hoc_ba')).status,200,'Closed period blocked');
 cookie='';assert.equal((await request('dangnhap.php',new URLSearchParams(fixture.other))).status,302);assert.equal((await request('taigiayto.php?id='+hocba.id)).status,404,'Other student cannot read file');
 console.log('PASS: per-row forms, file classification, replacement isolation, status reset, large-file chunks, downloads, invalid types/content, CSRF, ownership and closed period');
}finally{
 php(`$conn->beginTransaction();$name=$conn->query('SELECT ma_ky_thi FROM ky_thi WHERE id=${fixture.exam}')->fetchColumn();if($name!=='DOC_HTTP_${fixture.exam}')throw new Exception('Fixture mismatch');$conn->exec('DELETE FROM ho_so_tai_lieu WHERE ho_so_id=${fixture.profile}');$conn->exec('DELETE FROM ho_so WHERE id=${fixture.profile}');$conn->exec('DELETE FROM dot_tuyen_sinh WHERE id=${fixture.dot}');$conn->exec('DELETE FROM ky_thi WHERE id=${fixture.exam}');$conn->commit();`);
 console.log('Document test fixture removed; real student files unchanged.');
}
