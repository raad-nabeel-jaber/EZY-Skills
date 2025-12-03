@extends('layouts.admin')

@section('title', 'Courses - Admin Dashboard')

@section('content')
<div class="container">
    <!-- Add Course Form -->
    <div class="admin-card is-hidden" id="addFormWrapper">
        <h3>Add Course</h3>
        <form id="storeForm" class="admin-form" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label class="form-label" for="name">Course Name</label>
                <input id="name" name="name" type="text" class="admin-input" placeholder="Course name" required />
            </div>
            <div class="form-group">
                <label class="form-label" for="description">Description</label>
                <textarea id="description" name="description" class="admin-input" rows="4" placeholder="Course description" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="image">Course Image</label>
                <input id="image" name="image" type="file" class="admin-input" accept="image/*" required />
            </div>
            <div class="form-group">
                <label class="form-label" for="status">Status</label>
                <select id="status" name="status" class="admin-input" required>
                    <option value="opened">Opened</option>
                    <option value="coming_soon">Coming Soon</option>
                    <option value="archived">Archived</option>
                </select>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn btn-primary admin-btn">Save</button>
                <button type="button" id="cancelAdd" class="btn btn-secondary admin-btn">Cancel</button>
            </div>
            <div id="storeMessage" class="mt-3 is-hidden"></div>
        </form>
    </div>

    <!-- Courses Table -->
    <div class="data-table">
        <div class="table-header">
            <div class="table-title">Courses</div>
            <button type="button" id="addBtn" class="btn btn-sm btn-primary">Add Course</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Status</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse(($courses ?? collect()) as $course)
                    <tr data-id="{{ $course->id }}">
                        <td>
                            @if($course->image)
                                <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}" class="img-thumb" />
                            @else
                                —
                            @endif
                        </td>
                        <td class="cell-name">{{ $course->name }}</td>
                        <td class="cell-description">{{ \Illuminate\Support\Str::limit($course->description, 100) }}</td>
                        <td class="cell-status">
                            <span class="badge badge-{{ $course->status }}">
                                {{ ucfirst(str_replace('_', ' ', $course->status ?? 'opened')) }}
                            </span>
                        </td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary edit-btn" 
                                    data-id="{{ $course->id }}" 
                                    data-name="{{ $course->name }}" 
                                    data-description="{{ $course->description }}" 
                                    data-status="{{ $course->status }}"
                                    data-image="{{ $course->image ? asset('storage/' . $course->image) : '' }}">Edit</button>
                            <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-id="{{ $course->id }}">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">No courses yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Edit Course Form -->
    <div class="admin-card is-hidden" id="updateFormWrapper">
        <h3>Edit Course</h3>
        <form id="updateForm" class="admin-form" enctype="multipart/form-data">
            @csrf
            <input type="hidden" id="edit_id" name="id" />
            <div class="form-group">
                <label class="form-label" for="edit_name">Course Name</label>
                <input id="edit_name" name="name" type="text" class="admin-input" required />
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_description">Description</label>
                <textarea id="edit_description" name="description" class="admin-input" rows="4" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_image">Course Image</label>
                <input id="edit_image" name="image" type="file" class="admin-input" accept="image/*" />
                <div class="mt-2">
                    <small class="text-muted">Leave empty to keep current image</small>
                    <div id="edit_image_preview" class="mt-2"></div>
                </div>
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_status">Status</label>
                <select id="edit_status" name="status" class="admin-input" required>
                    <option value="opened">Opened</option>
                    <option value="coming_soon">Coming Soon</option>
                    <option value="archived">Archived</option>
                </select>
            </div>
            <div class="btn-row">
                <button type="submit" class="btn btn-primary admin-btn">Update</button>
                <button type="button" id="cancelEdit" class="btn btn-secondary admin-btn">Cancel</button>
            </div>
            <div id="updateMessage" class="mt-3 is-hidden"></div>
        </form>
    </div>
</div>
@endsection

@section('script')
<style>
/* Status Badges */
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

/* Images */
.img-thumb {
    max-width: 50px;
    max-height: 50px;
    object-fit: cover;
    border-radius: 4px;
}

/* Alert Messages */
.alert {
    padding: 12px 16px;
    border-radius: 4px;
    margin-bottom: 16px;
    border: 1px solid transparent;
}
.alert-success {
    background-color: #d4edda;
    border-color: #c3e6cb;
    color: #155724;
}
.alert-error {
    background-color: #f8d7da;
    border-color: #f5c6cb;
    color: #721c24;
}

/* Utility Classes */
.is-hidden { display: none !important; }
.text-center { text-align: center; }
</style>

<script>
// ==================== DOM ELEMENTS ====================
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

// ==================== EVENT LISTENERS ====================
addBtn.addEventListener('click', showAddForm);
cancelAdd.addEventListener('click', hideAddForm);
cancelEdit.addEventListener('click', hideEditForm);
storeForm.addEventListener('submit', handleStoreCourse);
updateForm.addEventListener('submit', handleUpdateCourse);
tbody.addEventListener('click', handleTableActions);

// ==================== FORM CONTROLS ====================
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
}

// ==================== CRUD OPERATIONS ====================
function handleStoreCourse(e) {
    e.preventDefault();
    const formData = new FormData(storeForm);
    
    fetch("/courses", {
        method: "POST",
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: formData
    })
    .then(res => {
        console.log('Response status:', res.status);
        return res.json();
    })
    .then(data => {
        console.log('Response data:', data);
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
        method: "POST",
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
    // Edit button
    if (e.target.matches('.edit-btn')) {
        const btn = e.target;
        loadCourseToEditForm(btn);
    }
    
    // Delete button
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

// ==================== TABLE OPERATIONS ====================
function addCourseToTable(course) {
    // Remove "No courses yet" row if exists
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
    
    // Populate form
    document.getElementById('edit_id').value = id;
    document.getElementById('edit_name').value = name;
    document.getElementById('edit_description').value = description;
    document.getElementById('edit_status').value = status;
    
    // Show image preview
    const preview = document.getElementById('edit_image_preview');
    if (image && image !== '') {
        preview.innerHTML = `<img src="${image}" alt="Current image" class="img-preview" style="max-width: 200px; max-height: 150px;" />`;
    } else {
        preview.innerHTML = '';
    }
    
    // Show form
    updateFormWrapper.classList.remove('is-hidden');
    window.scrollTo({ top: updateFormWrapper.offsetTop - 20, behavior: 'smooth' });
}

// ==================== DOM CREATION ====================
function createCourseRow(course) {
    const tr = document.createElement('tr');
    tr.dataset.id = course.id;
    
    // Create cells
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
    // Update text cells
    row.querySelector('.cell-name').textContent = course.name;
    row.querySelector('.cell-description').textContent = course.description.substring(0, 100) + '...';
    
    // Update status
    const statusCell = row.querySelector('.cell-status');
    statusCell.innerHTML = '';
    statusCell.appendChild(createStatusCell(course.status || 'opened').firstChild);
    
    // Update image if changed
    if (course.image) {
        const imgCell = row.querySelector('td:first-child');
        imgCell.innerHTML = '';
        const img = document.createElement('img');
        img.src = '/storage/' + course.image;
        img.alt = course.name;
        img.className = 'img-thumb';
        imgCell.appendChild(img);
    }
    
    // Update button data
    const editBtn = row.querySelector('.edit-btn');
    editBtn.dataset.name = course.name;
    editBtn.dataset.description = course.description;
    editBtn.dataset.status = course.status || 'opened';
    editBtn.dataset.image = course.image ? '/storage/' + course.image : '';
}

// ==================== UTILITY FUNCTIONS ====================
function showMessage(element, message, type) {
    if (!element) {
        console.error('Message element not found');
        return;
    }
    
    element.textContent = message;
    element.className = `mt-3 alert alert-${type}`;
    element.classList.remove('is-hidden');
    element.style.display = 'block';
    
    console.log(`Showing ${type} message:`, message);
    
    setTimeout(() => {
        element.classList.add('is-hidden');
        element.style.display = 'none';
    }, 5000);
}

function formatPayloadToString(payload) {
    if (!payload) return '';
    if (typeof payload === 'string') return payload;
    if (payload.errors) payload = payload.errors;
    
    const items = [];
    if (Array.isArray(payload)) {
        payload.forEach(p => items.push(p));
    } else {
        for (const k in payload) {
            if (Array.isArray(payload[k])) {
                payload[k].forEach(v => items.push(v));
            } else {
                items.push(String(payload[k]));
            }
        }
    }
    return items.join('<br/>');
}

function ucfirst(str) {
    return str.charAt(0).toUpperCase() + str.slice(1);
}
</script>
@endsection
