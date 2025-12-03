<style>
.badge {
    padding: 4px 8px;
    border-radius: 4px;
    font-size: 12px;
    font-weight: 500;
    text-transform: capitalize;
}
.badge-opened { background-color: #28a745; color: white; }
.badge-coming_soon { background-color: #ffc107; color: #212529; }
.badge-archived { background-color: #6c757d; color: white; }

.img-thumb {
    max-width: 50px;
    max-height: 50px;
    object-fit: cover;
    border-radius: 4px;
}

.is-hidden { display: none !important; }
.text-center { text-align: center; }
</style>

<script>
const storeForm = document.getElementById('storeForm');
const updateForm = document.getElementById('updateForm');
const addBtn = document.getElementById('addBtn');
const cancelAdd = document.getElementById('cancelAdd');
const cancelEdit = document.getElementById('cancelEdit');
const addFormWrapper = document.getElementById('addFormWrapper');
const updateFormWrapper = document.getElementById('updateFormWrapper');
const storeMessage = document.getElementById('storeMessage');
const updateMessage = document.getElementById('updateMessage');
const tbody = document.querySelector('.data-table table tbody');

if (storeForm && updateForm) {
    addBtn?.addEventListener('click', showAddForm);
    cancelAdd?.addEventListener('click', hideAddForm);
    cancelEdit?.addEventListener('click', hideEditForm);
    storeForm.addEventListener('submit', handleStoreCourse);
    updateForm.addEventListener('submit', handleUpdateCourse);
    tbody?.addEventListener('click', handleTableActions);
}

function showAddForm() {
    addFormWrapper.classList.remove('is-hidden');
    window.scrollTo({ top: addFormWrapper.offsetTop - 20, behavior: 'smooth' });
}

function hideAddForm() {
    addFormWrapper.classList.add('is-hidden');
    storeForm.reset();
}

function hideEditForm() {
    updateFormWrapper.classList.add('is-hidden');
    updateForm.reset();
    const preview = document.getElementById('edit_image_preview');
    if (preview) preview.innerHTML = '';
}

function handleStoreCourse(e) {
    e.preventDefault();
    const formData = new FormData(storeForm);

    fetch('/courses', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showMessage(storeMessage, data.success, 'success');
            if (data.course) {
                addCourseToTable(data.course);
                hideAddForm();
            }
        } else {
            const errorText = formatPayloadToString(data.error || data.message || 'Error');
            showMessage(storeMessage, errorText, 'error');
        }
    })
    .catch(error => {
        console.error('Fetch error:', error);
        showMessage(storeMessage, 'Something went wrong: ' + error.message, 'error');
    });
}

function handleUpdateCourse(e) {
    e.preventDefault();
    const id = document.getElementById('edit_id').value;
    const formData = new FormData(updateForm);
    formData.append('_method', 'PUT');

    fetch(`/admin/courses/${id}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showMessage(updateMessage, data.success, 'success');
            if (data.course) {
                updateCourseInTable(data.course);
                hideEditForm();
            }
        } else {
            const errorText = formatPayloadToString(data.error || data.message || 'Error');
            showMessage(updateMessage, errorText, 'error');
        }
    })
    .catch(error => {
        console.error('Update error:', error);
        showMessage(updateMessage, 'Something went wrong: ' + error.message, 'error');
    });
}

function handleTableActions(e) {
    if (e.target.matches('.edit-btn')) {
        const btn = e.target;
        loadCourseToEditForm(btn);
    }

    if (e.target.matches('.delete-btn')) {
        if (confirm('Are you sure you want to delete this course?')) {
            const id = e.target.dataset.id;
            deleteCourse(id);
        }
    }
}

function deleteCourse(id) {
    fetch(`/admin/courses/${id}`, {
        method: 'DELETE',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' }
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showMessage(updateMessage, data.success, 'success');
            const row = document.querySelector(`tr[data-id="${id}"]`);
            if (row) row.remove();
        } else {
            const errorText = formatPayloadToString(data.error || data.message || 'Error');
            showMessage(updateMessage, errorText, 'error');
        }
    })
    .catch(error => {
        console.error('Delete error:', error);
        showMessage(updateMessage, 'Something went wrong: ' + error.message, 'error');
    });
}

function addCourseToTable(course) {
    const noCoursesRow = tbody.querySelector('td[colspan="5"]');
    if (noCoursesRow) {
        noCoursesRow.closest('tr').remove();
    }

    const newRow = createCourseRow(course);
    tbody.appendChild(newRow);
}

function updateCourseInTable(course) {
    const row = document.querySelector(`tr[data-id="${course.id}"]`);
    if (row) {
        updateCourseRow(row, course);
    }
}

function loadCourseToEditForm(btn) {
    const id = btn.dataset.id;
    const name = btn.dataset.name;
    const description = btn.dataset.description;
    const status = btn.dataset.status;
    const image = btn.dataset.image;

    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_status').value = status;

    const preview = document.getElementById('edit_image_preview');
    if (preview) {
        if (image && image !== '') {
            preview.innerHTML = `<img src="${image}" alt="Current image" class="img-preview" style="max-width: 200px; max-height: 150px;" />`;
        } else {
            preview.innerHTML = '';
        }
    }

    updateFormWrapper.classList.remove('is-hidden');
    window.scrollTo({ top: updateFormWrapper.offsetTop - 20, behavior: 'smooth' });
}

function createCourseRow(course) {
    const tr = document.createElement('tr');
    tr.dataset.id = course.id;

    const cells = [
        createImageCell(course),
        createTextCell(course.name, 'cell-name'),
        createTextCell(course.description.substring(0, 100) + '...', 'cell-description'),
        createStatusCell(course.status || 'opened'),
        createActionsCell(course)
    ];

    cells.forEach(cell => tr.appendChild(cell));
    return tr;
}

function createImageCell(course) {
    const td = document.createElement('td');
    if (course.image) {
        const img = document.createElement('img');
        img.src = '/storage/' + course.image;
        img.alt = course.name;
        img.className = 'img-thumb';
        td.appendChild(img);
    } else {
        td.textContent = '—';
    }
    return td;
}

function createTextCell(text, className) {
    const td = document.createElement('td');
    td.className = className;
    td.textContent = text;
    return td;
}

function createStatusCell(status) {
    const td = document.createElement('td');
    td.className = 'cell-status';

    const statusBadge = document.createElement('span');
    statusBadge.className = `badge badge-${status}`;
    statusBadge.textContent = ucfirst(status.replace('_', ' '));

    td.appendChild(statusBadge);
    return td;
}

function createActionsCell(course) {
    const td = document.createElement('td');

    const editBtn = createButton('Edit', 'btn btn-sm btn-outline-primary edit-btn', {
        id: course.id,
        name: course.name,
        description: course.description,
        status: course.status || 'opened',
        image: course.image ? '/storage/' + course.image : ''
    });

    const deleteBtn = createButton('Delete', 'btn btn-sm btn-outline-danger delete-btn', {
        id: course.id
    });

    td.appendChild(editBtn);
    td.appendChild(deleteBtn);
    return td;
}

function createButton(text, className, dataset) {
    const btn = document.createElement('button');
    btn.type = 'button';
    btn.className = className;
    btn.textContent = text;

    Object.entries(dataset).forEach(([key, value]) => {
        btn.dataset[key] = value;
    });

    return btn;
}

function updateCourseRow(row, course) {
    row.querySelector('.cell-name').textContent = course.name;
    row.querySelector('.cell-description').textContent = course.description.substring(0, 100) + '...';

    const statusCell = row.querySelector('.cell-status');
    statusCell.innerHTML = '';
    statusCell.appendChild(createStatusCell(course.status || 'opened').firstChild);

    if (course.image) {
        const imgCell = row.querySelector('td:first-child');
        imgCell.innerHTML = '';
        const img = document.createElement('img');
        img.src = '/storage/' + course.image;
        img.alt = course.name;
        img.className = 'img-thumb';
        imgCell.appendChild(img);
    }

    const editBtn = row.querySelector('.edit-btn');
    editBtn.dataset.name = course.name;
    editBtn.dataset.description = course.description;
    editBtn.dataset.status = course.status || 'opened';
    editBtn.dataset.image = course.image ? '/storage/' + course.image : '';
}

function showMessage(element, message, type) {
    if (!element) {
        console.error('Message element not found');
        return;
    }

    element.textContent = message;
    element.className = type === 'success' ? 'alert alert-success' : 'alert alert-error';
    element.classList.remove('is-hidden');
    setTimeout(() => element.classList.add('is-hidden'), 3000);
}

function formatPayloadToString(payload) {
    if (typeof payload === 'string') return payload;
    if (Array.isArray(payload)) return payload.join(', ');
    if (typeof payload === 'object') return Object.values(payload).join(', ');
    return 'Unexpected error';
}

function ucfirst(string) {
    return string.charAt(0).toUpperCase() + string.slice(1);
}
</script>
