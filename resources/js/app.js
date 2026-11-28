const memberModal = document.querySelector('#memberModal');

if (memberModal) {
    const form = document.querySelector('#memberForm');
    const method = document.querySelector('#memberMethod');
    const editingMemberId = document.querySelector('#editingMemberId');
    const name = document.querySelector('#memberName');
    const nim = document.querySelector('#memberNim');
    const description = document.querySelector('#memberDescription');
    const title = document.querySelector('#memberModalLabel');
    const submit = document.querySelector('#memberSubmit');

    const configureMemberForm = (trigger, preserveValues = false) => {
        const isEditing = trigger.dataset.memberMode === 'edit';

        form.action = trigger.dataset.memberAction;
        method.value = isEditing ? 'PUT' : 'POST';
        editingMemberId.value = isEditing ? trigger.dataset.memberId : '';
        title.textContent = isEditing ? 'Edit anggota kelompok' : 'Tambah anggota kelompok';
        submit.textContent = isEditing ? 'Simpan perubahan' : 'Tambah';

        if (!preserveValues) {
            name.value = isEditing ? trigger.dataset.memberName : '';
            nim.value = isEditing ? trigger.dataset.memberNim : '';
            description.value = isEditing ? trigger.dataset.memberDescription : '';
        }
    };

    document.querySelectorAll('[data-member-trigger]').forEach((trigger) => {
        trigger.addEventListener('click', () => {
            configureMemberForm(trigger);
            bootstrap.Modal.getOrCreateInstance(memberModal).show();
        });
    });

    if (memberModal.dataset.validationErrors === 'true') {
        const editingId = memberModal.dataset.editingMemberId;
        const editTriggers = document.querySelectorAll('[data-member-mode="edit"]');
        const trigger = editingId
            ? [...editTriggers].find((item) => item.dataset.memberId === editingId)
            : document.querySelector('[data-member-mode="create"]');

        if (trigger) {
            configureMemberForm(trigger, true);
            bootstrap.Modal.getOrCreateInstance(memberModal).show();
        }
    }
}

document.querySelectorAll('[data-confirm-delete]').forEach((form) => {
    form.addEventListener('submit', (event) => {
        if (!window.confirm(`Hapus anggota ${form.dataset.memberName}?`)) {
            event.preventDefault();
        }
    });
});
