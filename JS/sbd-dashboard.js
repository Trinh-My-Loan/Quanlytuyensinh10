(function(){'use strict';
var filters=document.getElementById('sbFilters');if(!filters)return;
filters.querySelectorAll('select').forEach(function(select){select.addEventListener('change',function(){if(select.name==='dot_id'){filters.elements.sbd_room.value='';filters.elements.sbd_status.value='';}filters.submit();});});
filters.querySelectorAll('[data-status]').forEach(function(button){button.addEventListener('click',function(){filters.elements.sbd_status.value=button.dataset.status;});});
}());
