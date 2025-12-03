@extends('layouts.admin')

@section('title', 'Pricing - Admin Dashboard')

@section('content')
<div class="container">
    <!-- Add Price Form -->
    <div class="admin-card is-hidden" id="addFormWrapper">
        <h3>Add Price Plan</h3>
        <form id="storeForm" class="admin-form">
            @csrf
            <div class="form-group">
                <label class="form-label" for="name">Plan Name</label>
                <input id="name" name="name" type="text" class="admin-input" placeholder="Gold Plan" required />
            </div>
            <div class="form-group">
                <label class="form-label" for="description">Description</label>
                <textarea id="description" name="description" class="admin-input" rows="3" placeholder="Short description" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="deration">Duration</label>
                <input id="deration" name="deration" type="text" class="admin-input" placeholder="12 Weeks" required />
            </div>
            <div class="form-group">
                <label class="form-label" for="price">Price</label>
                <input id="price" name="price" type="number" min="0" step="0.01" class="admin-input" placeholder="499.00" required />
            </div>
            <div class="form-group">
                <label class="form-label" for="course_limit">Course Limit</label>
                <input id="course_limit" name="course_limit" type="number" min="0" class="admin-input" placeholder="10" required />
            </div>
            <div class="btn-row">
                <button type="submit" class="btn btn-primary admin-btn">Save</button>
                <button type="button" id="cancelAdd" class="btn btn-secondary admin-btn">Cancel</button>
            </div>
            <div id="storeMessage" class="mt-3 is-hidden"></div>
        </form>
    </div>

    <!-- Prices Table -->
    <div class="data-table">
        <div class="table-header">
            <div class="table-title">Price Plans</div>
            <button type="button" id="addBtn" class="btn btn-sm btn-primary">Add Plan</button>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Description</th>
                    <th>Duration</th>
                    <th>Price</th>
                    <th>Course Limit</th>
                    <th class="actions-col">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse(($price ?? collect()) as $plan)
                    <tr data-id="{{ $plan->id }}">
                        <td class="cell-name">{{ $plan->name }}</td>
                        <td class="cell-description">{{ \Illuminate\Support\Str::limit($plan->description, 100) }}</td>
                        <td class="cell-deration">{{ $plan->deration }}</td>
                        <td class="cell-price">${{ number_format($plan->price, 2) }}</td>
                        <td class="cell-limit">{{ $plan->course_limit }}</td>
                        <td>
                            <button type="button" class="btn btn-sm btn-outline-primary edit-btn"
                                    data-id="{{ $plan->id }}"
                                    data-name="{{ $plan->name }}"
                                    data-description="{{ $plan->description }}"
                                    data-deration="{{ $plan->deration }}"
                                    data-price="{{ $plan->price }}"
                                    data-course_limit="{{ $plan->course_limit }}">Edit</button>
                            <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-id="{{ $plan->id }}">Delete</button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">No price plans yet.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Edit Price Form -->
    <div class="admin-card is-hidden" id="updateFormWrapper">
        <h3>Edit Price Plan</h3>
        <form id="updateForm" class="admin-form">
            @csrf
            <input type="hidden" id="edit_id" name="id" />
            <div class="form-group">
                <label class="form-label" for="edit_name">Plan Name</label>
                <input id="edit_name" name="name" type="text" class="admin-input" required />
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_description">Description</label>
                <textarea id="edit_description" name="description" class="admin-input" rows="3" required></textarea>
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_deration">Duration</label>
                <input id="edit_deration" name="deration" type="text" class="admin-input" required />
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_price">Price</label>
                <input id="edit_price" name="price" type="number" min="0" step="0.01" class="admin-input" required />
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_course_limit">Course Limit</label>
                <input id="edit_course_limit" name="course_limit" type="number" min="0" class="admin-input" required />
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
.badge-price {
    background-color: #eef2ff;
    color: #1d4ed8;
    padding: 2px 8px;
    border-radius: 12px;
    font-size: 12px;
    font-weight: 600;
}
.currency {
    font-weight: 600;
    color: #0f172a;
}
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

addBtn.addEventListener('click', showAddForm);
cancelAdd.addEventListener('click', hideAddForm);
cancelEdit.addEventListener('click', hideEditForm);
storeForm.addEventListener('submit', handleStorePrice);
updateForm.addEventListener('submit', handleUpdatePrice);
tbody.addEventListener('click', handleTableActions);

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

function handleStorePrice(e) {
    e.preventDefault();
    const formData = new FormData(storeForm);

    fetch('/prices', {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: formData
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showMessage(storeMessage, data.success, 'success');
                if (data.price) {
                    addPriceRow(data.price);
                    hideAddForm();
                }
            } else {
                showMessage(storeMessage, formatPayloadToString(data.error || data.message || 'Error'), 'error');
            }
        })
        .catch(error => {
            console.error('Store error:', error);
            showMessage(storeMessage, 'Something went wrong: ' + error.message, 'error');
        });
}

function handleUpdatePrice(e) {
    e.preventDefault();
    const id = document.getElementById('edit_id').value;
    const formData = new FormData(updateForm);
    formData.append('_method', 'PUT');

    fetch(`/admin/prices/${id}`, {
        method: 'POST',
        headers: { 'X-CSRF-TOKEN': '{{ csrf_token() }}', 'Accept': 'application/json' },
        body: formData
    })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                showMessage(updateMessage, data.success, 'success');
                if (data.price) {
                    updatePriceRow(data.price);
                    hideEditForm();
                }
            } else {
                showMessage(updateMessage, formatPayloadToString(data.error || data.message || 'Error'), 'error');
            }
        })
        .catch(error => {
            console.error('Update error:', error);
            showMessage(updateMessage, 'Something went wrong: ' + error.message, 'error');
        });
}

function handleTableActions(e) {
    if (e.target.matches('.edit-btn')) {
        loadPlanToEditForm(e.target);
    }

    if (e.target.matches('.delete-btn')) {
        if (confirm('Are you sure you want to delete this price plan?')) {
            deletePrice(e.target.dataset.id);
        }
    }
}

function deletePrice(id) {
    fetch(`/admin/prices/${id}`, {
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
                showMessage(updateMessage, formatPayloadToString(data.error || data.message || 'Error'), 'error');
            }
        })
        .catch(error => {
            console.error('Delete error:', error);
            showMessage(updateMessage, 'Something went wrong: ' + error.message, 'error');
        });
}

function loadPlanToEditForm(btn) {
    document.getElementById('edit_id').value = btn.dataset.id;
    document.getElementById('edit_name').value = btn.dataset.name;
    document.getElementById('edit_description').value = btn.dataset.description;
    document.getElementById('edit_deration').value = btn.dataset.deration;
    document.getElementById('edit_price').value = btn.dataset.price;
    document.getElementById('edit_course_limit').value = btn.dataset.course_limit;

    updateFormWrapper.classList.remove('is-hidden');
    window.scrollTo({ top: updateFormWrapper.offsetTop - 20, behavior: 'smooth' });
}

function addPriceRow(plan) {
    const noDataRow = tbody.querySelector('td[colspan="6"]');
    if (noDataRow) {
        noDataRow.closest('tr').remove();
    }

    const row = createPriceRow(plan);
    tbody.appendChild(row);
}

function updatePriceRow(plan) {
    const row = document.querySelector(`tr[data-id="${plan.id}"]`);
    if (!row) return;
    row.querySelector('.cell-name').textContent = plan.name;
    row.querySelector('.cell-description').textContent = plan.description.substring(0, 100) + '...';
    row.querySelector('.cell-deration').textContent = plan.deration;
    row.querySelector('.cell-price').textContent = formatCurrency(plan.price);
    row.querySelector('.cell-limit').textContent = plan.course_limit;

    const editBtn = row.querySelector('.edit-btn');
    editBtn.dataset.name = plan.name;
    editBtn.dataset.description = plan.description;
    editBtn.dataset.deration = plan.deration;
    editBtn.dataset.price = plan.price;
    editBtn.dataset.course_limit = plan.course_limit;
}

function createPriceRow(plan) {
    const tr = document.createElement('tr');
    tr.dataset.id = plan.id;

    tr.appendChild(createTextCell(plan.name, 'cell-name'));
    tr.appendChild(createTextCell(plan.description.substring(0, 100) + '...', 'cell-description'));
    tr.appendChild(createTextCell(plan.deration, 'cell-deration'));
    tr.appendChild(createTextCell(formatCurrency(plan.price), 'cell-price'));
    tr.appendChild(createTextCell(plan.course_limit, 'cell-limit'));
    tr.appendChild(createActionsCell(plan));

    return tr;
}

function createTextCell(text, className) {
    const td = document.createElement('td');
    td.className = className;
    td.textContent = text;
    return td;
}

function createActionsCell(plan) {
    const td = document.createElement('td');

    const editBtn = createButton('Edit', 'btn btn-sm btn-outline-primary edit-btn', {
        id: plan.id,
        name: plan.name,
        description: plan.description,
        deration: plan.deration,
        price: plan.price,
        course_limit: plan.course_limit
    });

    const deleteBtn = createButton('Delete', 'btn btn-sm btn-outline-danger delete-btn', {
        id: plan.id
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

function formatCurrency(value) {
    const number = Number(value) || 0;
    return `$${number.toFixed(2)}`;
}

function showMessage(element, message, type) {
    if (!element) return;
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
</script>
@endsection
