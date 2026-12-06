(function () {
    'use strict';
    var root = document.querySelector('.profile-dashboard');
    if (!root) return;
    var all = document.getElementById('pdSelectAll');
    var checkboxes = Array.prototype.slice.call(root.querySelectorAll('.pd-select:not(:disabled)'));
    var buttons = root.querySelectorAll('.pd-bulk');
    function selected() { return checkboxes.filter(function (box) { return box.checked; }); }
    function update() {
        var count = selected().length;
        document.getElementById('pdSelectedCount').textContent = count;
        all.disabled = checkboxes.length === 0;
        all.checked = count > 0 && count === checkboxes.length;
        all.indeterminate = count > 0 && count < checkboxes.length;
        Array.prototype.forEach.call(buttons, function (button) { button.disabled = count === 0; });
    }
    all.addEventListener('change', function () { checkboxes.forEach(function (box) { box.checked = all.checked; }); update(); });
    checkboxes.forEach(function (box) { box.addEventListener('change', update); });
    Array.prototype.forEach.call(buttons, function (button) {
        button.addEventListener('click', function () {
            var ids = selected();
            var label = button.getAttribute('data-status') === 'da_duyet' ? 'Duyệt' : 'Từ chối';
            if (!ids.length || !window.confirm(label + ' ' + ids.length + ' hồ sơ đã chọn?')) return;
            var form = document.getElementById('pdBulkForm');
            form.elements.review_status.value = button.getAttribute('data-status');
            var target = document.getElementById('pdBulkIds');
            target.textContent = '';
            ids.forEach(function (box) { var input = document.createElement('input'); input.type = 'hidden'; input.name = 'profile_ids[]'; input.value = box.value; target.appendChild(input); });
            form.submit();
        });
    });
    document.getElementById('pdPerPage').addEventListener('change', function () { this.form.submit(); });
    document.getElementById('pdGroupSearch').addEventListener('input', function () {
        var query = this.value.toLocaleLowerCase('vi');
        Array.prototype.forEach.call(document.querySelectorAll('.pd-group-link'), function (link) { link.hidden = link.textContent.toLocaleLowerCase('vi').indexOf(query) === -1; });
    });
    var dialog = document.getElementById('pdAutoDialog');
    document.getElementById('pdAuto').addEventListener('click', function () {
        dialog.showModal();
    });
    Array.prototype.forEach.call(root.querySelectorAll('[data-close-dialog]'), function (button) { button.addEventListener('click', function () { dialog.close(); }); });
    var printButton = document.getElementById('pdPrint');
    if (printButton) printButton.addEventListener('click', function () { window.print(); });
    document.addEventListener('keydown', function (event) { if (event.key === 'Escape') { var close = document.querySelector('.pd-detail-title a'); if (close) window.location.href = close.href; } });
    update();
}());
