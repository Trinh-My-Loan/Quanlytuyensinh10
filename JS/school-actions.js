(function(){'use strict';
var details=document.getElementById('shDetailsDialog'),remove=document.getElementById('shDeleteDialog');
document.querySelectorAll('[data-school-view]').forEach(function(button){button.addEventListener('click',function(){
 var school=JSON.parse(button.getAttribute('data-school-view')),content=document.getElementById('shDetailsContent');content.textContent='';
 [['ma_truong','Mã trường'],['ten_truong','Tên trường'],['cap_hoc','Cấp học'],['dia_chi','Địa chỉ'],['phuong_xa','Phường / Xã'],['tinh_thanh','Tỉnh / Thành phố'],['hieu_truong','Hiệu trưởng'],['quan_huyen','Quận / Huyện'],['operating_status','Trạng thái']].forEach(function(field){var dt=document.createElement('dt'),dd=document.createElement('dd');dt.textContent=field[1];dd.textContent=field[0]==='operating_status'?(school[field[0]]==='inactive'?'Dừng hoạt động':'Đang hoạt động'):(school[field[0]]||'Chưa cập nhật');content.appendChild(dt);content.appendChild(dd);});details.showModal();
});});
document.querySelectorAll('[data-school-delete]').forEach(function(button){button.addEventListener('click',function(){var school=JSON.parse(button.getAttribute('data-school-delete'));remove.querySelector('form').reset();remove.querySelector('[name=school_id]').value=school.id;document.getElementById('shDeleteName').textContent=school.ten_truong;remove.showModal();});});
})();
