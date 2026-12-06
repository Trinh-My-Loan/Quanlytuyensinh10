(function () {
    'use strict';
    var form = document.getElementById('wishForm');
    var schoolSelect = document.getElementById('wishSchool');
    var prioritySelect = document.getElementById('wishPriority');
    var submitted = false;
    function state() {
        return JSON.stringify({choices: nguyenVong, contact: Array.from(form.querySelectorAll('.form-grid input')).map(function (input) { return input.value; })});
    }
    var snapshot = state();
    function dirty() { return wishCanEdit && (wishPostFailed || state() !== snapshot); }
    function message(text) {
        var el = document.getElementById('message');
        el.className = 'message error';
        el.textContent = text;
        el.style.display = 'block';
        el.scrollIntoView({block: 'nearest'});
    }
    function status() {
        var changed = dirty();
        var badge = document.getElementById('registrationBadge');
        badge.textContent = changed ? 'Chưa lưu thay đổi' : (wishHasSaved ? 'Đã đăng ký' : 'Chưa đăng ký');
        badge.classList.toggle('saved', wishHasSaved && !changed);
        document.getElementById('registrationDescription').textContent = !wishCanEdit ? 'Bạn có thể xem thông tin. Đăng ký và chỉnh sửa hiện không khả dụng.' : (changed ? 'Danh sách đang chỉnh sửa. Vui lòng kiểm tra và xác nhận đăng ký để lưu.' : (wishHasSaved ? 'Nguyện vọng đã được lưu. Bạn có thể điều chỉnh trong thời gian mở đăng ký.' : 'Bạn chưa đăng ký nguyện vọng. Vui lòng chọn trường, thêm nguyện vọng và xác nhận đăng ký.'));
        var text = document.getElementById('wishSaveStatus');
        text.textContent = changed ? 'Bạn có thay đổi chưa lưu.' : (wishHasSaved ? 'Đang hiển thị nguyện vọng đã lưu.' : 'Chưa có nguyện vọng được lưu.');
        text.classList.toggle('unsaved', changed);
        document.getElementById('printWishes').disabled = !wishHasSaved || changed;
        document.getElementById('saveWishes').disabled = !wishCanEdit || !nguyenVong.length;
    }
    function cell(row, text, className) {
        var td = document.createElement('td');
        if (className) td.className = className;
        td.textContent = text;
        row.appendChild(td);
        return td;
    }
    function render() {
        var list = document.getElementById('selectedList');
        var inputs = document.getElementById('wishInputs');
        list.replaceChildren();
        inputs.replaceChildren();
        document.getElementById('countText').textContent = '(' + nguyenVong.length + '/' + wishMax + ')';
        if (!nguyenVong.length) {
            var empty = document.createElement('tr');
            var emptyCell = cell(empty, '', 'wish-empty');
            emptyCell.colSpan = 4;
            var emptyIcon = document.createElement('i');
            emptyIcon.className = 'fa-solid fa-file-circle-question';
            emptyIcon.setAttribute('aria-hidden', 'true');
            var emptyText = document.createElement('p');
            emptyText.textContent = 'Chưa có nguyện vọng nào được đăng ký';
            emptyCell.appendChild(emptyIcon);
            emptyCell.appendChild(emptyText);
            list.appendChild(empty);
        }
        nguyenVong.forEach(function (id, index) {
            var school = schools.find(function (s) { return Number(s.id) === id; });
            var row = document.createElement('tr');
            var priority = cell(row, '');
            var number = document.createElement('span');
            number.className = 'wish-order'; number.textContent = index + 1; priority.appendChild(number);
            var type = cell(row, '');
            var label = document.createElement('span');
            label.className = 'wish-type-badge'; label.textContent = 'Thường'; type.appendChild(label);
            cell(row, school ? school.ten : 'Trường không còn trong danh sách tuyển sinh');

            var actions = cell(row, '', 'wish-row-actions');
            [['Lên', -1, 'fa-arrow-up'], ['Xuống', 1, 'fa-arrow-down'], ['Xóa', 0, 'fa-trash-can']].forEach(function (item) {
                var button = document.createElement('button');
                button.type = 'button'; button.title = item[0];
                button.setAttribute('aria-label', item[0] + ' nguyện vọng ' + (index + 1));
                button.className = item[1] ? 'wish-move' : 'wish-delete';
                button.innerHTML = '<i class="fa-solid ' + item[2] + '"></i>';
                button.disabled = !wishCanEdit || (item[1] === -1 && index === 0) || (item[1] === 1 && index === nguyenVong.length - 1);
                button.onclick = function () {
                    if (!wishCanEdit) return;
                    if (!item[1]) nguyenVong.splice(index, 1);
                    else { var other = index + item[1]; nguyenVong[index] = nguyenVong[other]; nguyenVong[other] = id; }
                    render();
                };
                actions.appendChild(button);
            });
            list.appendChild(row);
            var input = document.createElement('input');
            input.type = 'hidden'; input.name = 'nv' + (index + 1); input.value = id; inputs.appendChild(input);
        });
        Array.from(schoolSelect.options).forEach(function (option) { option.disabled = nguyenVong.includes(Number(option.value)); });
        Array.from(prioritySelect.options).forEach(function (option) { option.disabled = Number(option.value) > nguyenVong.length + 1; });
        if (prioritySelect.selectedOptions[0] && prioritySelect.selectedOptions[0].disabled) prioritySelect.value = '';
        document.getElementById('addWish').disabled = !wishCanEdit || nguyenVong.length >= wishMax;
        document.getElementById('clearWishes').disabled = !wishCanEdit || !nguyenVong.length;
        status();
    }
    document.getElementById('addWish').onclick = function () {
        if (!wishCanEdit) return;
        var id = Number(schoolSelect.value), priority = Number(prioritySelect.value);
        if (!id || !schools.some(function (s) { return Number(s.id) === id; })) return message('Vui lòng chọn trường THPT.');
        if (nguyenVong.includes(id)) return message('Trường này đã có trong danh sách nguyện vọng.');
        if (nguyenVong.length >= wishMax) return message('Bạn chỉ được đăng ký tối đa ' + wishMax + ' nguyện vọng.');
        if (!priority || priority > nguyenVong.length + 1) return message('Vui lòng chọn thứ tự nguyện vọng liên tiếp.');
        nguyenVong.splice(priority - 1, 0, id);
        schoolSelect.value = ''; prioritySelect.value = '';
        document.getElementById('message').style.display = 'none';
        render();
    };
    document.getElementById('clearWishes').onclick = function () { if (wishCanEdit) { nguyenVong.length = 0; render(); } };
    document.getElementById('printWishes').onclick = function () { if (wishHasSaved && !dirty()) window.print(); };
    form.addEventListener('input', status);
    // Reveal invalid contact fields before native validation tries to focus them.
    form.addEventListener('invalid', function (e) { if (e.target.closest('.wish-contact-details')) document.querySelector('.wish-contact-details').open = true; }, true);
    form.addEventListener('submit', function (e) {
        if (!wishCanEdit || !nguyenVong.length) { e.preventDefault(); return message('Vui lòng chọn ít nhất một nguyện vọng.'); }
        if (!form.checkValidity()) { e.preventDefault(); document.querySelector('.wish-contact-details').open = true; form.reportValidity(); return; }
        submitted = true;
        var button = document.getElementById('saveWishes'); button.disabled = true; button.textContent = 'Đang lưu...';
    });
    window.addEventListener('beforeunload', function (e) { if (!submitted && dirty()) { e.preventDefault(); e.returnValue = ''; } });
    render();
}());
