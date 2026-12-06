(function () {
    document.querySelectorAll('[data-home-dialog]').forEach(function (button) {
        button.addEventListener('click', function () {
            var dialog = document.getElementById(button.dataset.homeDialog);
            if (!dialog) return;
            dialog.showModal();
            if (button.dataset.homeNotice) {
                var notice = document.getElementById(button.dataset.homeNotice);
                if (notice) { notice.open = true; notice.scrollIntoView({block: 'nearest'}); }
            }
        });
    });
    document.querySelectorAll('[data-home-close]').forEach(function (button) {
        button.addEventListener('click', function () { button.closest('dialog').close(); });
    });
}());
