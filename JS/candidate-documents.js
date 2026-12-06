(function () {
    document.querySelectorAll('.document-row-form').forEach(function (form) {
        var input = form.querySelector('input[type=file]');
        var message = form.querySelector('.document-row-message');
        var button = form.querySelector('button[type=submit]');
        input.addEventListener('change', function () {
            input.setCustomValidity(''); message.textContent = '';
            var file = input.files[0];
            if (!file) return;
            if (file.size > Number(form.dataset.limit)) {
                input.setCustomValidity('Tệp vượt quá dung lượng cho phép.');
                message.textContent = 'Tệp quá lớn. Vui lòng chọn lại.';
                input.reportValidity(); return;
            }
            message.textContent = 'Đã chọn: ' + file.name;
        });
        form.addEventListener('submit', function () { button.disabled = true; message.textContent = 'Đang tải lên đúng loại giấy tờ của dòng này…'; });
    });
}());
