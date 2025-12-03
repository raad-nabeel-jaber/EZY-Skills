@extends('layouts.teacher')

@section('title', 'Teacher Dashboard')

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
            <div class="table-title">My Courses</div>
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
@include('dashboard.partials.course-script')
@endsection
