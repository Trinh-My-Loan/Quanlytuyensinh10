const fs = require('fs');
const path = require('path');
const base = __dirname;
const sql = fs.readFileSync(path.join(base, 'schema.sql'), 'utf8');
const tables = [];
const esc = x => String(x).replace(/&/g,'&amp;').replace(/</g,'&lt;').replace(/>/g,'&gt;').replace(/"/g,'&quot;');
for (const m of sql.matchAll(/CREATE TABLE `([^`]+)`\s*\(([\s\S]*?)\) ENGINE/g)) {
 const body=m[2], cols=[];
 const pk=(body.match(/PRIMARY KEY\s*\(([^)]+)\)/)||[])[1]||'';
 const fks=[...body.matchAll(/FOREIGN KEY\s*\(([^)]+)\) REFERENCES `([^`]+)`\s*\(([^)]+)\)/g)].map(f=>({cols:[...f[1].matchAll(/`([^`]+)`/g)].map(x=>x[1]),target:f[2],refs:[...f[3].matchAll(/`([^`]+)`/g)].map(x=>x[1])}));
 for(const line of body.split('\n')) {
  const c=line.match(/^\s*`([^`]+)`\s+((?:enum|set)\([^\n]+?\)|\w+(?:\([^)]*\))?(?: unsigned)?)/i);
  if(c) cols.push({name:c[1],type:c[2],pk:pk.includes('`'+c[1]+'`'),fk:fks.some(f=>f.cols.includes(c[1])),nullable:!line.includes('NOT NULL')});
 }
 tables.push({name:m[1],cols,fks});
}
const groups=[
 ['ky_thi','dot_tuyen_sinh','dot_cau_hinh','mon_thi','ky_thi_mon','workflow_time_config','workflow_time_log','admission_publication'],
 ['khu_vuc','truong','truong_thong_tin','chi_tieu','chi_tieu_bo_sung','chi_tieu_lich_su','xet_tuyen_duyet_truong','xet_tuyen_duyet_dot','xet_tuyen_nhat_ky'],
 ['users','can_bo_ho_so','thong_bao','hoi_dong','hoi_dong_dot','phan_cong','hoi_dong_thanh_vien','cham_thi_phan_cong','cham_thi_to'],
 ['thi_sinh','thi_sinh_anh','ho_so','ho_so_tiep_nhan','ho_so_tai_lieu','ho_so_tai_lieu_phan','nguyen_vong','ket_qua_xet_tuyen','sbd_lich_su'],
 ['dia_diem_thi','dia_diem_dot','dia_diem_thong_tin','dia_diem_thcs','phong_thi','phong_thi_bo_sung','phong_thi_can_bo','phong_thi_van_hanh','phong_thi_nhat_ky','phan_phong'],
 ['tui_bai_thi','bai_thi','diem_thi','ghep_phach','nhat_ky_phach','don_phuc_khao','cham_thi_tui']
];
const lookup=Object.fromEntries(tables.map(t=>[t.name,t]));
groups[4].push('dia_diem_thi_sinh');
groups[5].push('cham_thi_to_diem');
const W=3900, bw=520, rh=29, positions={};
groups.forEach((g,c)=>{let y=210;g.forEach(n=>{const t=lookup[n];if(!t)return; const h=40+t.cols.length*rh;positions[n]={x:100+c*640,y,w:bw,h};y+=h+105;});});
if(Object.keys(positions).length!==tables.length)throw Error('Missing tables');
const H=Math.max(...Object.values(positions).map(p=>p.y+p.h))+140;
let svg=`<svg xmlns="http://www.w3.org/2000/svg" width="${W}" height="${H}" viewBox="0 0 ${W} ${H}"><rect width="100%" height="100%" fill="white"/><style>text{font-family:Arial,sans-serif;fill:#241c13} .field{font-size:18px}.type{font-size:16px}.title{font-size:23px;font-weight:bold}</style><text x="100" y="65" font-size="34" font-weight="bold">SƠ ĐỒ CƠ SỞ DỮ LIỆU — QUẢN LÝ TUYỂN SINH LỚP 10</text><text x="100" y="107" font-size="21">54 bảng · CSDL ql_tuyensinh10 trên máy · PK: khóa chính · FK: khóa ngoại · N: cho phép NULL</text><text x="100" y="145" font-size="19">Đường nét đứt: liên kết khóa ngoại từ bảng con (N) đến bảng cha (1). Kiểu ENUM/SET: xem định nghĩa đầy đủ trong tệp SQL.</text>`;
let edge=0;
for(const t of tables)for(const f of t.fks){
 const a=positions[t.name],b=positions[f.target];if(!b)continue;
 const idx=t.cols.findIndex(c=>c.name===f.cols[0]);
 const ay=a.y+40+idx*rh+rh/2;
 const same=a.x===b.x, right=b.x>a.x;
 const ax=same?a.x+a.w:(right?a.x+a.w:a.x);
 const bx=same?b.x+b.w:(right?b.x:b.x+b.w);
 const by=b.y+20;
 const lane=same?a.x+a.w+22+(edge%8)*8:(right?ax+24+(edge%8)*8:ax-24-(edge%8)*8);
 svg+=`<path d="M${ax},${ay} H${lane} V${by} H${bx}" fill="none" stroke="#38332d" stroke-width="1.5" stroke-dasharray="6 5" opacity="0.6"/><text x="${ax+(same||right?7:-17)}" y="${ay-5}" font-size="13">N</text><text x="${bx+(same||!right?7:-15)}" y="${by-6}" font-size="13">1</text>`;edge++;
}
for(const t of tables){const p=positions[t.name];
 svg+=`<rect x="${p.x}" y="${p.y}" width="${p.w}" height="${p.h}" rx="13" fill="#f3b873" stroke="#282217" stroke-width="2"/><path d="M${p.x},${p.y+40} H${p.x+p.w}" stroke="#34291d" stroke-width="2"/><text class="title" x="${p.x+p.w/2}" y="${p.y+28}" text-anchor="middle">${esc(t.name)}</text>`;
 t.cols.forEach((c,i)=>{const y=p.y+40+i*rh;const type=/^(enum|set)/i.test(c.type)?c.type.split('(')[0]+' (…)':c.type;
 svg+=`<path d="M${p.x+1},${y+rh} H${p.x+p.w-1}" stroke="#fff6df" stroke-width="1"/><text x="${p.x+10}" y="${y+20}" font-size="14" font-weight="bold" fill="${c.pk?'#8a6200':c.fk?'#126e4d':'#21669d'}">${c.pk?'PK':c.fk?'FK':'▪'}</text><text class="field" x="${p.x+43}" y="${y+21}">${esc(c.name)}</text><text class="type" x="${p.x+365}" y="${y+21}">${esc(type)}</text>${c.nullable?`<text x="${p.x+p.w-18}" y="${y+21}" font-size="14">N</text>`:''}`;
 });
}
svg+='</svg>';
fs.writeFileSync(path.join(base,'so_do_csdl.svg'),svg);
fs.writeFileSync(path.join(base,'so_do_csdl.html'),`<!doctype html><meta charset="utf-8"><title>Sơ đồ CSDL</title><style>body{margin:0;background:white}svg{display:block}</style>${svg}`);
fs.writeFileSync(path.join(base,'schema.sql'),sql);
console.log(JSON.stringify({tables:tables.length,relationships:edge,width:W,height:H}));
