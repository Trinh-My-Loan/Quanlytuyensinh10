(function () {
    var form = document.getElementById('appealForm');
    if (!form) return;
    var reason = document.getElementById('appealReason');
    var subject = document.getElementById('appealSubject');
    var confirmed = document.getElementById('appealConfirmed');
    var inputPanel = document.getElementById('appealInputPanel');
    var confirmPanel = document.getElementById('appealConfirmPanel');
    function count() { document.getElementById('appealReasonCount').textContent = Array.from(reason.value).length + '/200'; }
    function step(number) {
        document.querySelectorAll('[data-appeal-step]').forEach(function (el) { el.classList.toggle('active', Number(el.dataset.appealStep) === number); });
    }
    reason.addEventListener('input', count); count();
    document.getElementById('appealReview').onclick = function () {
        if (!form.reportValidity()) return;
        if (!reason.value.trim()) { reason.setCustomValidity('Vui lòng nhập lý do phúc khảo.'); reason.reportValidity(); return; }
        document.getElementById('appealConfirmSubject').textContent = subject.options[subject.selectedIndex].textContent;
        document.getElementById('appealConfirmReason').textContent = reason.value.trim();
        confirmed.value = '1'; inputPanel.hidden = true; confirmPanel.hidden = false; step(2); confirmPanel.focus();
    };
    reason.addEventListener('input', function () { reason.setCustomValidity(''); });
    document.getElementById('appealEdit').onclick = function () { confirmed.value = '0'; confirmPanel.hidden = true; inputPanel.hidden = false; step(1); reason.focus(); };
    form.addEventListener('submit', function (event) {
        if (confirmed.value !== '1') { event.preventDefault(); return; }
        var button = document.getElementById('appealSend'); button.disabled = true; button.textContent = 'Đang gửi...';
    });
}());
