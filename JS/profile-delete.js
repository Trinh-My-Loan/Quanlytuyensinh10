(function () {
    'use strict';
    var entry=document.querySelector('.profile-delete-entry');
    var actions=document.querySelector('.pd-heading-actions')||document.querySelector('.pac-heading-actions');
    if(entry&&actions)actions.appendChild(entry);
    var dialog=document.getElementById('profileDeleteDialog');if(!dialog)return;
    dialog.querySelectorAll('[data-profile-delete-close]').forEach(function(button){button.addEventListener('click',function(){dialog.close();});});
    var checks=Array.from(dialog.querySelectorAll('[name="delete_ids[]"]:not(:disabled)'));
    var all=document.getElementById('profileDeleteAll'),submit=document.getElementById('profileDeleteSubmit');
    function sync(){var count=checks.filter(function(c){return c.checked;}).length;document.getElementById('profileDeleteCount').textContent=count?'Đã chọn '+count+' hồ sơ':'Chưa chọn hồ sơ';submit.disabled=count===0;all.checked=checks.length>0&&count===checks.length;all.indeterminate=count>0&&count<checks.length;}
    if(all){all.addEventListener('change',function(){checks.forEach(function(c){c.checked=all.checked;});sync();});checks.forEach(function(c){c.addEventListener('change',sync);});sync();}
    if(dialog.getAttribute('data-open')==='1'){dialog.showModal();document.getElementById('profileDeleteSearch').focus();}
}());
