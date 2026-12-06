var wishForm=document.getElementById('wishForm');
var wishSnapshot='',wishSubmitted=false;
function wishState(){return JSON.stringify({choices:nguyenVong,contact:Array.from(wishForm.querySelectorAll('.form-grid input')).map(function(input){return input.value;})});}
function wishDirty(){return wishCanEdit&&(wishPostFailed||wishState()!==wishSnapshot);}
function wishStatus(){var status=document.getElementById('wishSaveStatus');if(!status)return;status.textContent=!wishCanEdit?'Chỉ xem — không thể chỉnh sửa':(wishDirty()?'Bạn có thay đổi chưa lưu':(wishHasSaved?'Đang hiển thị nguyện vọng đã lưu':'Chưa đăng ký nguyện vọng'));status.classList.toggle('unsaved',wishDirty());}
function hienThongBao(text){var el=document.getElementById('message');el.className='message error';el.textContent=text;el.scrollIntoView({block:'nearest'});}
function hienThiNguyenVong(){
 var list=document.getElementById('selectedList'),inputs=document.getElementById('wishInputs');list.replaceChildren();inputs.replaceChildren();
 document.getElementById('countText').textContent='Đã chọn '+nguyenVong.length+'/'+wishMax+' nguyện vọng';
 if(!nguyenVong.length)list.innerHTML='<div class="empty-state"><i class="fa-regular fa-folder-open"></i><b>Chưa có nguyện vọng</b><span>Vui lòng chọn trường ở danh sách bên trái.</span></div>';
 nguyenVong.forEach(function(id,index){
   var school=schools.find(function(s){return Number(s.id)===id;});
   var row=document.createElement('div');row.className='selected-item';
   row.innerHTML='<div class="priority"></div><div class="selected-name"><b></b><small></small></div><div class="item-actions"></div>';
   row.querySelector('.priority').textContent=index+1;row.querySelector('b').textContent=school?school.ten:'Trường không còn trong danh sách tuyển sinh';row.querySelector('small').textContent='Nguyện vọng '+(index+1);
   [['Lên',-1,'fa-arrow-up'],['Xuống',1,'fa-arrow-down'],['Xóa',0,'fa-trash']].forEach(function(item){
     var b=document.createElement('button');b.type='button';b.title=item[0];b.setAttribute('aria-label',item[0]+' nguyện vọng '+(index+1));b.innerHTML='<i class="fa-solid '+item[2]+'"></i>';
     b.disabled=!wishCanEdit||item[1]===-1&&index===0||item[1]===1&&index===nguyenVong.length-1;if(!item[1])b.className='delete-btn';
     b.onclick=function(){if(!wishCanEdit)return;if(!item[1])nguyenVong.splice(index,1);else{var other=index+item[1],temp=nguyenVong[other];nguyenVong[other]=id;nguyenVong[index]=temp;}hienThiNguyenVong();};row.querySelector('.item-actions').appendChild(b);
   });list.appendChild(row);
   var input=document.createElement('input');input.type='hidden';input.name='nv'+(index+1);input.value=id;inputs.appendChild(input);
 });
 document.querySelectorAll('[data-school]').forEach(function(b){var chosen=nguyenVong.includes(Number(b.dataset.school));b.disabled=!wishCanEdit||chosen||nguyenVong.length>=wishMax;b.textContent=chosen?'Đã chọn':'Chọn +';b.setAttribute('aria-pressed',chosen?'true':'false');});
 wishStatus();
}
document.querySelectorAll('[data-school]').forEach(function(b){b.onclick=function(){if(!wishCanEdit)return;var id=Number(b.dataset.school);if(nguyenVong.includes(id))return hienThongBao('Trường này đã có trong danh sách nguyện vọng.');if(nguyenVong.length>=wishMax)return hienThongBao('Bạn chỉ được đăng ký tối đa '+wishMax+' nguyện vọng.');nguyenVong.push(id);hienThiNguyenVong();};});
function wishSearchText(s){return s.toLowerCase().normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/đ/g,'d').trim();}
function wishFilterSchools(){
 var q=wishSearchText(document.getElementById('searchSchool').value),area=document.getElementById('schoolArea').value,visible=0;
 document.querySelectorAll('.school-row').forEach(function(row){var school=schools.find(function(s){return Number(s.id)===Number(row.querySelector('[data-school]').dataset.school);});var match=(!area||school&&String(school.khu_vuc_id)===area)&&wishSearchText(row.dataset.name+' '+row.querySelector('small').textContent+' '+(school&&school.khu_vuc||'')).includes(q);row.hidden=!match;row.style.display=match?'flex':'none';if(match)visible++;});
 document.getElementById('schoolEmpty').hidden=visible>0;
}
document.getElementById('searchSchool').addEventListener('input',wishFilterSchools);
document.getElementById('schoolArea').addEventListener('change',wishFilterSchools);
wishForm.addEventListener('input',wishStatus);
wishForm.addEventListener('submit',function(e){
 if(!wishCanEdit){e.preventDefault();return;}
 if(!nguyenVong.length){e.preventDefault();hienThongBao('Bạn chưa chọn nguyện vọng nào.');return;}
 var phone=document.getElementById('phone');if(!/^0\d{9}$/.test(phone.value.trim())){e.preventDefault();hienThongBao('SĐT liên hệ 1 phải có 10 chữ số và bắt đầu bằng 0.');phone.focus();return;}
 if(!wishForm.checkValidity()){e.preventDefault();wishForm.reportValidity();return;}
 wishSubmitted=true;var b=document.getElementById('saveWishes');b.disabled=true;b.textContent='Đang lưu...';
});
window.addEventListener('beforeunload',function(e){if(!wishSubmitted&&wishDirty()){e.preventDefault();e.returnValue='';}});
wishSnapshot=wishState();hienThiNguyenVong();
