(function () {
    'use strict';
    var button = document.getElementById('profileRegionOpen');
    var dialog = document.getElementById('profileRegionDialog');
    if (!button || !dialog) return;
    function open() {
        dialog.showModal();
        document.getElementById('profileRegionName').focus();
    }
    button.addEventListener('click', open);
    dialog.querySelectorAll('[data-region-close]').forEach(function (close) {
        close.addEventListener('click', function () { dialog.close(); });
    });
    if (dialog.getAttribute('data-open') === '1') open();
}());
