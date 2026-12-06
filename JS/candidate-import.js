(function () {
    'use strict';
    var entry = document.querySelector('.ci-entry-actions');
    var actions = document.querySelector('.pac-heading-actions') || document.querySelector('.pd-heading-actions');
    if (entry && actions) actions.appendChild(entry);
    var upload = document.getElementById('ciImportDialog');
    var guide = document.getElementById('ciGuideDialog');
    if (!upload || !guide) return;
    document.getElementById('ciImportOpen').addEventListener('click', function () { upload.showModal(); });
    document.getElementById('ciGuideOpen').addEventListener('click', function () { guide.showModal(); });
    document.querySelectorAll('[data-ci-close]').forEach(function (button) { button.addEventListener('click', function () { button.closest('dialog').close(); }); });
    if (upload.getAttribute('data-open') === '1') upload.showModal();
}());
