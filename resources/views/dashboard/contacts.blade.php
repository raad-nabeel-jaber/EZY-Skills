@extends('layouts.admin')

@section('title', 'Contacts - Admin Dashboard')

@section('content')
<div class="container">
    <div class="data-table">
        <div class="table-header">
            <div class="table-title">Contact Messages</div>
        </div>
        <table>
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Issue Type</th>
                    <th>Date</th>
                    <th style="width:160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($contacts as $contact)
                <tr data-id="{{ $contact->id }}">
                    <td class="cell-name">{{ $contact->name }}</td>
                    <td class="cell-email">{{ $contact->email }}</td>
                    <td class="cell-issue">{{ $contact->issue_type }}</td>
                    <td class="cell-date">{{ $contact->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        @auth
                        <button type="button" class="btn btn-sm btn-outline-primary view-btn" data-id="{{ $contact->id }}">View</button>
                        <button type="button" class="btn btn-sm btn-outline-danger delete-btn" data-id="{{ $contact->id }}">Delete</button>
                        @else
                        <span class="muted">Restricted</span>
                        @endauth
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="text-center">No contact messages found</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="pagination-wrapper">
        {{ $contacts->links() }}
    </div>

    <!-- View Contact Modal -->
    <div class="admin-card is-hidden" id="viewContactWrapper">
        <h3>Contact Details</h3>
        <div class="contact-details" id="contactDetails">
            <div class="detail-group">
                <label>Name:</label>
                <p id="detail_name"></p>
            </div>
            <div class="detail-group">
                <label>Email:</label>
                <p id="detail_email"></p>
            </div>
            <div class="detail-group">
                <label>Phone:</label>
                <p id="detail_phone"></p>
            </div>
            <div class="detail-group">
                <label>Issue Type:</label>
                <p id="detail_issue_type"></p>
            </div>
            <div class="detail-group">
                <label>Message:</label>
                <p id="detail_message"></p>
            </div>
            <div class="detail-group">
                <label>Date:</label>
                <p id="detail_date"></p>
            </div>
        </div>
        <button type="button" class="btn btn-secondary" id="closeViewBtn">Close</button>
    </div>
</div>

<style>
.contact-details {
    margin: 20px 0;
}

.detail-group {
    margin-bottom: 15px;
}

.detail-group label {
    font-weight: bold;
    display: block;
    margin-bottom: 5px;
    color: #333;
}

.detail-group p {
    margin: 0;
    padding: 10px;
    background-color: #f5f5f5;
    border-radius: 4px;
    word-wrap: break-word;
}

.pagination-wrapper {
    margin-top: 20px;
    text-align: center;
}

.is-hidden {
    display: none;
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // تعريف المتغيرات
    const viewBtns = document.querySelectorAll('.view-btn');
    const deleteBtns = document.querySelectorAll('.delete-btn');
    const closeViewBtn = document.getElementById('closeViewBtn');
    const viewContactWrapper = document.getElementById('viewContactWrapper');

    // عرض تفاصيل الرسالة
    viewBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            const contactId = this.dataset.id;

            // التأكد من أن الطلب يتم بشكل صحيح
            fetch(`/dashboard/contacts/${contactId}`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Failed to fetch contact details');
                    }
                    return response.json();
                })
                .then(data => {
                    // تعبئة البيانات في النموذج
                    document.getElementById('detail_name').textContent = data.name;
                    document.getElementById('detail_email').textContent = data.email;
                    document.getElementById('detail_phone').textContent = data.phone || 'N/A';
                    document.getElementById('detail_issue_type').textContent = data.issue_type;
                    document.getElementById('detail_message').textContent = data.message;
                    document.getElementById('detail_date').textContent = new Date(data.created_at).toLocaleString();
                    viewContactWrapper.classList.remove('is-hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error loading contact details');
                });
        });
    });

    // إغلاق نافذة العرض
    closeViewBtn.addEventListener('click', function() {
        viewContactWrapper.classList.add('is-hidden');
    });

    // حذف الرسالة
    deleteBtns.forEach(btn => {
        btn.addEventListener('click', function() {
            if (confirm('Are you sure you want to delete this message?')) {
                const contactId = this.dataset.id;

                // التأكد من أن الطلب يتم بشكل صحيح
                fetch(`/dashboard/contacts/${contactId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Content-Type': 'application/json'
                    }
                })
                .then(response => {
                    if (response.ok) {
                        location.reload();
                    } else {
                        alert('Error deleting contact');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Error deleting contact');
                });
            }
        });
    });
});
</script>
@endsection
