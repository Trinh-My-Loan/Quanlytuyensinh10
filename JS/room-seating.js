(function () {
    'use strict';
    var root = document.querySelector('.ss-workspace'); if (!root) return;
    var filters = document.getElementById('ssFilters');
    ['ssRoom', 'ssSubject'].forEach(function (id) { document.getElementById(id).addEventListener('change', function () { filters.submit(); }); });
    document.getElementById('ssPrint').addEventListener('click', function () { window.print(); });
    var auto = document.getElementById('ssAutoForm');
    auto.addEventListener('submit', function (event) { if (!window.confirm('Sắp xếp lại các thí sinh đã có trong phòng theo SBD? Chỗ ngồi áp dụng chung cho các môn và giữ nguyên SBD.')) event.preventDefault(); });
    var seats = Array.prototype.slice.call(root.querySelectorAll('.ss-seat'));
    var targetSeat = root.querySelector('.ss-target-profile');
    if (targetSeat) requestAnimationFrame(function () { targetSeat.scrollIntoView({block: 'center', behavior: 'smooth'}); targetSeat.focus({preventScroll: true}); });
    var search = document.getElementById('ssSearch');
    function highlight() { var query = search.value.trim().toLocaleLowerCase('vi'); var matches = 0; seats.forEach(function (seat) { var match = !!query && seat.getAttribute('data-search').toLocaleLowerCase('vi').indexOf(query) !== -1; seat.classList.toggle('is-match', match); seat.classList.toggle('is-dimmed', !!query && !match); if (match) matches++; }); var status = document.getElementById('ssSearchStatus'); if (status) status.textContent = query ? 'Tìm thấy ' + matches + ' thí sinh trên phần sơ đồ đang xem.' : ''; }
    search.addEventListener('input', highlight); highlight();
    var dialog = document.getElementById('ssDetail'); if (!dialog) return;
    var selected = null; var source = null; var editable = root.getAttribute('data-editable') === '1';
    function move(from, to) { if (!editable || !from || from === to) return; if (!window.confirm('Đổi chỗ bàn ' + from + ' và bàn ' + to + '? Số báo danh được giữ nguyên.')) return; var form = document.getElementById('ssMoveForm'); form.elements.seat_from.value = from; form.elements.seat_to.value = to; form.submit(); }
    seats.forEach(function (seat) {
        seat.addEventListener('click', function () {
            selected = seat; seats.forEach(function (other) { other.classList.remove('is-selected'); }); seat.classList.add('is-selected');
            var person = JSON.parse(seat.getAttribute('data-person')); var details = document.getElementById('ssDetails'); details.textContent = '';
            document.getElementById('ssDetailTitle').textContent = 'Bàn ' + seat.getAttribute('data-seat');
            var fields = person.name ? [['Họ tên', person.name], ['Số báo danh', person.sbd], ['Trường THCS', person.school], ['Giới tính', person.gender], ['Ngày sinh', person.birth]] : [['Trạng thái', 'Ghế trống']];
            fields.forEach(function (pair) { var box = document.createElement('div'); var term = document.createElement('dt'); term.textContent = pair[0]; var value = document.createElement('dd'); value.textContent = pair[1] || 'Chưa cập nhật'; box.appendChild(term); box.appendChild(value); details.appendChild(box); });
            document.getElementById('ssMoveChoose').hidden = !editable || !person.name;
            document.getElementById('ssMoveTarget').value = seat.getAttribute('data-seat'); dialog.showModal();
        });
        if (editable) {
            seat.addEventListener('dragstart', function (event) { if (!seat.classList.contains('occupied')) { event.preventDefault(); return; } source = seat.getAttribute('data-seat'); event.dataTransfer.setData('text/plain', source); event.dataTransfer.effectAllowed = 'move'; seat.classList.add('is-dragging'); });
            seat.addEventListener('dragend', function () { source = null; seat.classList.remove('is-dragging'); seats.forEach(function (other) { other.classList.remove('is-target'); }); });
            seat.addEventListener('dragover', function (event) { if (source) { event.preventDefault(); seat.classList.add('is-target'); } });
            seat.addEventListener('dragleave', function () { seat.classList.remove('is-target'); });
            seat.addEventListener('drop', function (event) { event.preventDefault(); seat.classList.remove('is-target'); var from = source; source = null; move(from, seat.getAttribute('data-seat')); });
        }
    });
    document.getElementById('ssDetailClose').addEventListener('click', function () { dialog.close(); });
    document.getElementById('ssMoveChoose').addEventListener('submit', function (event) { event.preventDefault(); if (selected) move(selected.getAttribute('data-seat'), document.getElementById('ssMoveTarget').value); });
}());
