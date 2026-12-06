(function(){
    var search=document.getElementById('scoreBagSearch');
    if(search){
        var cards=document.querySelectorAll('.score-bag'),count=document.getElementById('scoreBagCount'),empty=document.getElementById('scoreBagEmpty');
        function normalize(value){return value.toLocaleLowerCase('vi').normalize('NFD').replace(/[\u0300-\u036f]/g,'').replace(/đ/g,'d');}
        search.addEventListener('input',function(){var query=normalize(search.value.trim()),visible=0;cards.forEach(function(card){card.hidden=normalize(card.dataset.search).indexOf(query)===-1;if(!card.hidden)visible++;});count.textContent=visible+' / '+cards.length+' túi bài thi';empty.hidden=visible!==0;});
    }
    var zone=document.getElementById('scoreDropzone'),file=document.getElementById('fileExcel');
    if(zone&&file){
        function validate(){var selected=file.files[0];file.setCustomValidity(selected&&(!/\.csv$/i.test(selected.name)||selected.size>2097152)?'Chọn file CSV UTF-8 không quá 2 MB.':'');}
        file.addEventListener('change',validate);
        zone.addEventListener('dragover',function(event){event.preventDefault();zone.classList.add('dragging');});
        zone.addEventListener('dragleave',function(){zone.classList.remove('dragging');});
        zone.addEventListener('drop',function(event){event.preventDefault();zone.classList.remove('dragging');if(event.dataTransfer.files.length){file.files=event.dataTransfer.files;file.dispatchEvent(new Event('change',{bubbles:true}));file.reportValidity();}});
    }
})();
