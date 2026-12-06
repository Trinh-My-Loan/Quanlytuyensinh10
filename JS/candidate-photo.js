(function () {
    var input = document.getElementById('candidatePhoto');
    var button = document.getElementById('saveCandidatePhoto');
    var status = document.getElementById('candidatePhotoStatus');
    var avatar = document.querySelector('.identity-photo .profile-avatar');
    var previewUrl = null;
    input.addEventListener('change', function () {
        button.disabled = true;
        var file = input.files[0];
        if (!file) { status.textContent = ''; return; }
        if (!['image/jpeg', 'image/png'].includes(file.type) || file.size > 2 * 1024 * 1024) {
            status.textContent = 'Chọn ảnh JPG hoặc PNG tối đa 2 MB.';
            input.value = ''; return;
        }
        if (previewUrl) URL.revokeObjectURL(previewUrl);
        previewUrl = URL.createObjectURL(file);
        var image = document.createElement('img');
        image.className = 'candidate-avatar-image'; image.alt = 'Ảnh xem trước, chưa lưu'; image.src = previewUrl;
        avatar.replaceChildren(image);
        status.textContent = 'Ảnh xem trước. Bấm Lưu ảnh để cập nhật hồ sơ.';
        button.disabled = false;
    });
    document.getElementById('candidatePhotoForm').addEventListener('submit', function (event) {
        if (!input.files.length) { event.preventDefault(); return; }
        button.disabled = true; status.textContent = 'Đang tải ảnh lên…';
    });
}());
