@extends('layouts.admin')

@section('title', 'Users - Admin Dashboard')

@section('content')
<div class="container">
    <div class="data-table">
        <div class="table-header">
            <div class="table-title">Users</div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Role</th>
                    <th style="width:160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($users as $user)
                <tr data-id="{{ $user->id }}">
                    <td class="cell-name">{{ $user->name }}</td>
                    <td class="cell-email">{{ $user->email }}</td>
                    <td class="cell-role">{{ $user->role ?? 'user' }}</td>
                    <td>
                        @auth
                        <button type="button" class="btn btn-sm btn-outline-primary edit-btn" data-id="{{ $user->id }}" data-name="{{ $user->name }}" data-email="{{ $user->email }}" data-role="{{ $user->role ?? 'user' }}">Edit</button>
                        <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-id="{{ $user->id }}">Delete</button>
                        @else
                        <span class="muted">Restricted</span>
                        @endauth
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    <div class="admin-card is-hidden" id="updateUserWrapper">
        <h3>Edit User</h3>
        <form id="userUpdateForm" class="admin-form">
            @csrf
            <input type="hidden" id="edit_user_id" name="id" />
            <div class="form-group">
                <label class="form-label" for="edit_user_name">Name</label>
                <input id="edit_user_name" name="name" type="text" class="admin-input" required />
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_user_email">Email</label>
                <input id="edit_user_email" name="email" type="email" class="admin-input" required />
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_user_role">Role</label>
                <select id="edit_user_role" name="role" class="admin-input">
                    <option value="user">User</option>
                    <option value="admin">Admin</option>
                    <option value="teacher">Teacher</option>
                </select>
            </div>
            <div class="form-group">
                <label class="form-label" for="edit_user_password">Password (leave blank to keep current)</label>
                <input id="edit_user_password" name="password" type="password" class="admin-input" placeholder="Optional" />
            </div>
            <div class="btn-row">
                <button type="submit" class="btn btn-primary admin-btn">Update</button>
                <button type="button" id="cancelUserEdit" class="btn btn-secondary admin-btn">Cancel</button>
            </div>
            <div id="userUpdateMessage" class="mt-3 is-hidden"></div>
        </form>
    </div>
</div>
@endsection

@section('script')
<script>
// Edit button click
document.addEventListener('click', function(e) {
    if (e.target.matches('.edit-btn')) {
        const btn = e.target;
        const id = btn.dataset.id;
        const name = btn.dataset.name;
        const email = btn.dataset.email;
        const role = btn.dataset.role;
        
        document.getElementById('edit_user_id').value = id;
        document.getElementById('edit_user_name').value = name;
        document.getElementById('edit_user_email').value = email;
        document.getElementById('edit_user_role').value = role;
        document.getElementById('updateUserWrapper').classList.remove('is-hidden');
        
        window.scrollTo({ top: document.getElementById('updateUserWrapper').offsetTop - 20, behavior: 'smooth' });
    }
    
    if (e.target.matches('.delete-btn')) {
        if (confirm('Are you sure you want to delete this user?')) {
            const id = e.target.dataset.id;
            const msgBox = document.getElementById('userUpdateMessage');
            
            fetch(`/admin/users/${id}`, {
                method: 'DELETE',
                headers: { 
                    'X-CSRF-TOKEN': '{{ csrf_token() }}', 
                    'Accept': 'application/json' 
                }
            })
            .then(res => res.json())
            .then(data => {
                if (data.success) {
                    showMessage(msgBox, data.success, 'success');
                    const row = document.querySelector(`tr[data-id="${data.id}"]`);
                    if (row) row.remove();
                } else {
                    showMessage(msgBox, data.error || 'Error', 'error');
                }
            })
            .catch(() => showMessage(msgBox, 'Something went wrong', 'error'));
        }
    }
});

// Update form submit
document.getElementById('userUpdateForm').addEventListener('submit', function(e) {
    e.preventDefault();
    const msgBox = document.getElementById('userUpdateMessage');
    const id = document.getElementById('edit_user_id').value;
    
    const formData = new FormData(this);
    formData.append('_method', 'PUT');
    
    fetch(`/admin/users/${id}`, {
        method: 'POST',
        headers: { 
            'X-CSRF-TOKEN': '{{ csrf_token() }}', 
            'Accept': 'application/json' 
        },
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            showMessage(msgBox, data.success, 'success');
            
            if (data.user) {
                const row = document.querySelector(`tr[data-id="${data.user.id}"]`);
                if (row) {
                    row.querySelector('.cell-name').textContent = data.user.name;
                    row.querySelector('.cell-email').textContent = data.user.email;
                    row.querySelector('.cell-role').textContent = data.user.role || 'user';
                    
                    // Update button data attributes
                    const editBtn = row.querySelector('.edit-btn');
                    editBtn.dataset.name = data.user.name;
                    editBtn.dataset.email = data.user.email;
                    editBtn.dataset.role = data.user.role || 'user';
                }
                
                document.getElementById('updateUserWrapper').classList.add('is-hidden');
                this.reset();
            }
        } else {
            showMessage(msgBox, data.error || 'Error', 'error');
        }
    })
    .catch(() => showMessage(msgBox, 'Something went wrong', 'error'));
});

// Cancel edit
document.getElementById('cancelUserEdit').addEventListener('click', function() {
    document.getElementById('updateUserWrapper').classList.add('is-hidden');
    document.getElementById('userUpdateForm').reset();
});

// Helper function to show messages
function showMessage(element, message, type) {
    element.textContent = message;
    element.className = `mt-3 alert alert-${type}`;
    element.classList.remove('is-hidden');
    
    setTimeout(() => {
        element.classList.add('is-hidden');
    }, 3000);
}
</script>
@endsection
