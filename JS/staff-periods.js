(function () {
    'use strict';
    var rows = Array.from(document.querySelectorAll('.spl-card'));
    var all = document.getElementById('splSelectAll'), search = document.getElementById('splSearch');
    var remove = document.getElementById('splDeleteOpen'), edit = document.getElementById('splEditDialog');
    var deletion = document.getElementById('splDeleteDialog'), lockForm = document.getElementById('splLockForm');
    var lockSubmit = document.getElementById('splLockSubmit'), locking = false;
    function selected() { return rows.filter(function (row) { return row.querySelector('.spl-select').checked; }); }
    function eligible(row) { return !locking || row.dataset.periodState === 'mo'; }
    function sync() {
        var chosen = selected(), visible = rows.filter(function (row) { return !row.hidden && eligible(row); });
        document.getElementById('splSelection').textContent = chosen.length ? 'Đã chọn ' + chosen.length + ' đợt' : 'Chưa chọn đợt';
        remove.disabled = locking || chosen.length === 0;
        all.checked = visible.length > 0 && visible.every(function (row) { return row.querySelector('.spl-select').checked; });
        all.indeterminate = visible.some(function (row) { return row.querySelector('.spl-select').checked; }) && !all.checked;
        document.getElementById('splEmpty').hidden = rows.some(function (row) { return !row.hidden; });
        var ids = document.getElementById('splLockIds');
        ids.replaceChildren();
        if (locking) {
            chosen.forEach(function (row) {
                var input = document.createElement('input');
                input.type = 'hidden'; input.name = 'period_ids[]'; input.value = row.dataset.periodId;
                ids.appendChild(input);
            });
            lockSubmit.disabled = chosen.length === 0 || chosen.length > 50;
            document.getElementById('splLockPrompt').textContent = chosen.length > 50
                ? 'Mỗi lần chỉ khóa tối đa 50 đợt.'
                : chosen.length ? 'Đã chọn ' + chosen.length + ' đợt cần khóa.' : 'Vui lòng chọn các đợt cần khóa.';
        }
        rows.forEach(function (row) { row.classList.toggle('lock-selected', locking && row.querySelector('.spl-select').checked); });
    }
    function setLockMode(active, initialRow) {
        locking = active; lockForm.hidden = !active;
        rows.forEach(function (row) {
            var checkbox = row.querySelector('.spl-select'), available = row.dataset.periodState === 'mo';
            checkbox.disabled = active && !available;
            if (active && !available) checkbox.checked = false;
            row.classList.toggle('lock-selectable', active && available);
            row.classList.toggle('lock-unavailable', active && !available);
        });
        if (initialRow) initialRow.querySelector('.spl-select').checked = true;
        sync();
        if (active) { document.getElementById('splLockPrompt').focus(); lockForm.scrollIntoView({block:'nearest', behavior:'smooth'}); }
    }
    document.getElementById('splLockOpen').addEventListener('click', function () { setLockMode(true); });
    document.getElementById('splLockCancel').addEventListener('click', function () { setLockMode(false); });
    document.querySelectorAll('[data-spl-lock]').forEach(function (button) {
        button.addEventListener('click', function () { setLockMode(true, button.closest('.spl-card')); });
    });
    lockForm.addEventListener('submit', function (event) {
        if (!locking || selected().length === 0 || selected().length > 50) event.preventDefault();
    });
    rows.forEach(function (row) {
        row.querySelector('.spl-select').addEventListener('change', sync);
        row.addEventListener('click', function (event) {
            if (locking && !event.target.closest('button,input,form')) {
                event.preventDefault();
                if (eligible(row)) { var checkbox = row.querySelector('.spl-select'); checkbox.checked = !checkbox.checked; sync(); }
                return;
            }
            if (!locking && !event.target.closest('a,button,input,form')) {
                var entry = row.querySelector('.spl-enter');
                if (entry) location.href = entry.href;
            }
        });
    });
    all.addEventListener('change', function () {
        rows.forEach(function (row) { if (!row.hidden && eligible(row)) row.querySelector('.spl-select').checked = all.checked; });
        sync();
    });
    search.addEventListener('input', function () {
        var query = this.value.trim().toLocaleLowerCase('vi');
        rows.forEach(function (row) { row.hidden = !!query && !row.textContent.toLocaleLowerCase('vi').includes(query); });
        sync();
    });
    document.querySelectorAll('.spl-edit').forEach(function (button) {
        if (!button.dataset.period) return;
        button.addEventListener('click', function () {
            var period = JSON.parse(button.dataset.period), form = edit.querySelector('form');
            form.reset(); form.elements.period_id.value = period.id;
            ['ten_dot','ngay_mo','ngay_dong'].forEach(function (key) { form.elements[key].value = period[key]; });
            edit.showModal();
        });
    });
    function deleteScope() {
        var selectedRows = selected(), container = document.getElementById('splDeleteIds');
        container.replaceChildren();
        selectedRows.forEach(function (row) {
            var input = document.createElement('input');
            input.type = 'hidden'; input.name = 'period_ids[]'; input.value = row.dataset.periodId; container.appendChild(input);
        });
        document.getElementById('splDeleteSummary').textContent = 'Xóa ' + selectedRows.length + ' đợt: ' + selectedRows.map(function (row) { return row.querySelector('h2').textContent; }).join('; ');
    }
    remove.addEventListener('click', function () { deleteScope(); deletion.showModal(); });
    document.querySelectorAll('[data-spl-close]').forEach(function (button) { button.addEventListener('click', function () { button.closest('dialog').close(); }); });
    sync();
    [edit,deletion].forEach(function (dialog) { if (dialog.dataset.reopen === '1') { if (dialog === deletion) deleteScope(); dialog.showModal(); } });
    if (lockForm.dataset.reopen === '1') setLockMode(true);
})();
