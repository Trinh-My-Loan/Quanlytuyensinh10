(function () {
    'use strict';
    var root = document.querySelector('.rd-workspace');
    if (!root) return;
    var body = document.body;
    body.classList.add('room-dashboard-page');
    var header = document.querySelector('.main-content > header');
    var sidebar = document.querySelector('.staff-sidebar');
    if (header && sidebar) {
        sidebar.id = 'rdStaffSidebar';
        var toggle = document.createElement('button');
        toggle.type = 'button'; toggle.className = 'rd-nav-toggle'; toggle.id = 'rdNavToggle';
        toggle.setAttribute('aria-label', 'Đóng / mở menu chức năng'); toggle.setAttribute('aria-controls', sidebar.id);
        toggle.innerHTML = '<i class="fa-solid fa-bars"></i>';
        var brand = document.createElement('div'); brand.className = 'rd-header-brand';
        brand.innerHTML = '<i class="fa-solid fa-graduation-cap"></i><div><strong>Hệ thống</strong><small>Tuyển sinh</small></div>';
        header.insertBefore(brand, header.firstChild); header.insertBefore(toggle, header.firstChild);
        function setExpanded() { toggle.setAttribute('aria-expanded', innerWidth <= 900 ? String(body.classList.contains('rd-nav-open')) : String(!body.classList.contains('rd-sidebar-collapsed'))); }
        toggle.addEventListener('click', function () { body.classList.toggle(innerWidth <= 900 ? 'rd-nav-open' : 'rd-sidebar-collapsed'); setExpanded(); });
        window.addEventListener('resize', setExpanded); setExpanded();
        document.addEventListener('keydown', function (event) { if (event.key === 'Escape') { body.classList.remove('rd-nav-open'); setExpanded(); } });
    }
    var form = document.getElementById('rdFilters');
    if (!form) return;
    document.getElementById('rdPeriod').addEventListener('change', function () { document.getElementById('rdPlace').value = '0'; form.submit(); });
    document.getElementById('rdPlace').addEventListener('change', function () { form.submit(); });
    document.getElementById('rdStatus').addEventListener('change', function () { form.submit(); });
    document.getElementById('rdPerPage').addEventListener('change', function () { this.form.submit(); });
    var create = document.getElementById('rdCreateDialog');
    var edit = document.getElementById('rdEditDialog');
    root.querySelectorAll('.rd-edit-trigger').forEach(function (link) {
        link.addEventListener('click', function (event) {
            event.preventDefault(); var fields = edit.querySelector('form').elements;
            fields.room_id.value = link.getAttribute('data-room-id');
            fields.room_place_id.value = link.getAttribute('data-room-place');
            fields.room_name.value = link.getAttribute('data-room-name');
            fields.room_capacity.value = link.getAttribute('data-room-capacity');
            fields.room_operating_status.value = link.getAttribute('data-room-state');
            edit.showModal();
        });
    });
    var allocate = document.getElementById('rdAllocateDialog');
    document.getElementById('rdCreateOpen').addEventListener('click', function () { create.showModal(); });
    document.getElementById('rdAllocateOpen').addEventListener('click', function () { allocate.showModal(); });
    root.querySelectorAll('[data-rd-close]').forEach(function (button) { button.addEventListener('click', function () { button.closest('dialog').close(); }); });
    document.getElementById('rdAllocatePlace').addEventListener('change', function () {
        ['rdAllocateLink', 'rdGenerateLink'].forEach(function (id) { var link = document.getElementById(id); var url = new URL(link.href); url.searchParams.set('dia_diem', this.value); link.href = url.href; }, this);
    });
    if (create.getAttribute('data-open') === '1') create.showModal();
    if (edit.getAttribute('data-open') === '1') edit.showModal();
}());
