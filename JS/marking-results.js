(function(){
    var form=document.getElementById('mrFilters');if(!form)return;
    var location=document.getElementById('mrLocation'),subject=document.getElementById('mrSubject'),bag=document.getElementById('mrBag');
    location.addEventListener('change',function(){subject.value='';bag.value='';form.submit();});subject.addEventListener('change',function(){bag.value='';form.submit();});bag.addEventListener('change',function(){form.submit();});
    var rows=document.querySelectorAll('.mr-row'),matched=true,mask=document.getElementById('mrMask'),search=document.getElementById('mrSearch'),status=document.getElementById('mrStatus'),exportLink=document.getElementById('mrExport');
    function normalize(value){return value.toLocaleLowerCase('vi').normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/đ/g,'d');}
    function filter(){var count=0,query=normalize(search.value.trim());rows.forEach(function(row){row.hidden=(status.value==='matched'?row.dataset.matched!=='1':status.value==='unmatched'?row.dataset.matched==='1':status.value&&row.dataset.status!==status.value)||normalize(row.innerText).indexOf(query)===-1;if(!row.hidden)count++;});document.getElementById('mrRowCount').textContent=count+' / '+rows.length+' bài thi';document.getElementById('mrEmpty').hidden=count>0;}
    function display(){var reveal=matched&&!mask.checked;document.querySelectorAll('.mr-identity').forEach(function(cell){cell.textContent=reveal&&cell.closest('tr').dataset.matched==='1'?cell.dataset.value:'Đã che';});document.getElementById('mrPrivacy').textContent=reveal?'Đang hiển thị thông tin thí sinh sau đối chiếu':'Thông tin thí sinh đang được che';exportLink.href=exportLink.dataset.url+(reveal?'&reveal=1':'');filter();}
    mask.addEventListener('change',display);search.addEventListener('input',filter);status.addEventListener('change',filter);display();
})();
