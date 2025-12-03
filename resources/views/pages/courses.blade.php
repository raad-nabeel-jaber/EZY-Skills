@extends('layouts.pagenavbar')

@section('content')
        <!-- Header -->
        <div class="header">
            <h1>
                <span class="courses">Courses</span>
                <span class="list">List</span>
            </h1>
        </div>
 <div class="container">


        <!-- Search, Tabs, and Sort -->
        <div class="search-section">
            <div class="search-box">
                <span class="search-icon">🔍</span>
                <input type="text" id="courseSearchInput" value="{{ request('q') }}" placeholder="Search The Course Here">
            </div>
            
            <div class="tabs">
                <button class="tab">All</button>
                <button class="tab active">Opened</button>
                <button class="tab">Coming Soon</button>
                <button class="tab">Archived</button>
            </div>
            
            <div class="sort-dropdown">
                <span>Sort by</span>
                <select>
                    <option>Popular Class</option>
                    <option>Newest</option>
                    <option>Oldest</option>
                </select>
            </div>
        </div>

        <!-- Courses Grid -->
        <div class="courses-grid">
            @foreach ($courses as $course)
            <div class="course-card" data-id="{{ $course->id }}" data-status="{{ $course->status }}">
                <div class="course-header">
                    <img src="{{ asset('storage/' . $course->image) }}" alt="{{ $course->name }}" class="course-image">
                </div>
                <div class="course-body">
                    <h3 class="course-title">{{ $course->name }}</h3>
                    <p class="course-description">{{ $course->description }}</p>
                    <div class="course-actions">
                        <button class="btn-action">📄 Live Demo</button>
                        <button class="btn-action btn-enroll"
                                data-course-id="{{ $course->id }}"
                                data-course-name="{{ $course->name }}">
                            📧 Enroll Now
                        </button>
                    </div>
                    <div class="enroll-status text-muted" data-course-status="{{ $course->id }}"></div>
                    <button class="btn-download">
                        <span>☁️</span>
                        Download Curriculum
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>
@endsection

@section('script')
<script>
// DOM Elements
const tabs = document.querySelectorAll('.tab');
const searchInput = document.getElementById('courseSearchInput');
const sortSelect = document.querySelector('.sort-dropdown select');
let courseCards = document.querySelectorAll('.course-card');
const enrollButtons = document.querySelectorAll('.btn-enroll');
const csrfToken = '{{ csrf_token() }}';
const coursesGrid = document.querySelector('.courses-grid');

const style = document.createElement('style');
style.textContent = `
.enroll-status {
    min-height: 28px;
    margin: 10px 0;
    font-weight: 600;
    border-radius: 8px;
    padding: 6px 12px;
    transition: opacity 0.2s ease;
}
.enroll-status.is-success {
    background-color: #dcfce7;
    color: #166534;
}
.enroll-status.is-error {
    background-color: #fee2e2;
    color: #991b1b;
}
`;
document.head.appendChild(style);

// Filter courses by status
function filterCourses(status) {
    courseCards.forEach(card => {
        const courseStatus = card.dataset.status || 'opened';
        
        if (status === 'all' || courseStatus === status) {
            card.style.display = 'block';
        } else {
            card.style.display = 'none';
        }
    });
}

// Sort courses
function sortCourses(sortBy) {
    const container = document.querySelector('.courses-grid');
    const cards = Array.from(courseCards);
    
    cards.sort((a, b) => {
        switch(sortBy) {
            case 'Popular Class':
                // Sort by status priority: opened > coming_soon > archived
                const statusOrder = { 'opened': 3, 'coming_soon': 2, 'archived': 1 };
                return statusOrder[b.dataset.status] - statusOrder[a.dataset.status];
            case 'Newest':
                // Sort by ID (assuming newer courses have higher IDs)
                return parseInt(b.dataset.id) - parseInt(a.dataset.id);
            case 'Oldest':
                // Sort by ID (assuming older courses have lower IDs)
                return parseInt(a.dataset.id) - parseInt(b.dataset.id);
            default:
                return 0;
        }
    });
    
    // Re-append sorted cards
    cards.forEach(card => container.appendChild(card));
}

// Tab click handlers
tabs.forEach(tab => {
    tab.addEventListener('click', function() {
        // Remove active class from all tabs
        tabs.forEach(t => t.classList.remove('active'));
        
        // Add active class to clicked tab
        this.classList.add('active');
        
        // Filter courses
        const status = this.textContent.toLowerCase().replace(' ', '_');
        filterCourses(status);
    });
});

let searchDebounce;
searchInput?.addEventListener('input', function() {
    clearTimeout(searchDebounce);
    searchDebounce = setTimeout(() => {
        performSearch(this.value);
    }, 400);
});

// Sort dropdown handler
sortSelect.addEventListener('change', function() {
    sortCourses(this.value);
});

// Initialize with active tab
document.addEventListener('DOMContentLoaded', function() {
    initializeEnrollHandlers();
});

function initializeEnrollHandlers() {
    document.querySelectorAll('.btn-enroll').forEach(button => {
        button.addEventListener('click', function() {
            const courseId = this.dataset.courseId;
            handleEnroll(courseId, this);
        });
    });

    const activeTab = document.querySelector('.tab.active');
    if (activeTab) {
        const status = activeTab.textContent.toLowerCase().replace(' ', '_');
        filterCourses(status);
    }
}

function performSearch(query) {
    if (!coursesGrid) return;
    fetch(`{{ route('courses.search') }}?q=${encodeURIComponent(query || '')}`)
        .then(response => response.json())
        .then(data => {
            renderCourses(data.courses || []);
        })
        .catch(error => console.error('Search error:', error));
}

function renderCourses(courses) {
    if (!courses.length) {
        coursesGrid.innerHTML = '<div class="empty-state">No courses found.</div>';
        courseCards = document.querySelectorAll('.course-card');
        initializeEnrollHandlers();
        return;
    }

    coursesGrid.innerHTML = courses.map(course => courseCardTemplate(course)).join('');
    courseCards = document.querySelectorAll('.course-card');
    initializeEnrollHandlers();
}

function courseCardTemplate(course) {
    const imageMarkup = course.image_url
        ? `<img src="${course.image_url}" alt="${escapeHtml(course.name)}" class="course-image">`
        : '';

    return `
        <div class="course-card" data-id="${course.id}" data-status="${course.status}">
            <div class="course-header">
                ${imageMarkup}
            </div>
            <div class="course-body">
                <h3 class="course-title">${escapeHtml(course.name)}</h3>
                <p class="course-description">${escapeHtml(course.description)}</p>
                <div class="course-actions">
                    <button class="btn-action">📄 Live Demo</button>
                    <button class="btn-action btn-enroll" data-course-id="${course.id}" data-course-name="${escapeHtml(course.name)}">
                        📧 Enroll Now
                    </button>
                </div>
                <div class="enroll-status text-muted" data-course-status="${course.id}"></div>
                <button class="btn-download">
                    <span>☁️</span>
                    Download Curriculum
                </button>
            </div>
        </div>
    `;
}

function escapeHtml(str = '') {
    return str.replace(/[&<>'"]/g, char => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        "'": '&#39;',
        '"': '&quot;'
    }[char] || char));
}

function handleEnroll(courseId, button) {
    if (!courseId) return;
    const statusElement = document.querySelector(`[data-course-status="${courseId}"]`);
    button.disabled = true;
    fetch(`/courses/${courseId}/enroll`, {
        method: 'POST',
        headers: {
            'X-CSRF-TOKEN': csrfToken,
            'Accept': 'application/json',
            'Content-Type': 'application/json'
        }
    })
    .then(async response => {
        const data = await response.json().catch(() => ({}));
        if (!response.ok) {
            if (data.requires_plan && data.redirect) {
                window.location.href = data.redirect;
                return;
            }
            throw new Error(data.message || 'Unable to enroll');
        }
        return data;
    })
    .then(data => {
        showStatus(statusElement, data.message || 'Enrolled successfully!', 'success');
    })
    .catch(error => {
        if (error.message === 'Unauthorized') {
            window.location.href = '{{ route('login') }}';
            return;
        }
        showStatus(statusElement, error.message, 'error');
    })
    .finally(() => {
        button.disabled = false;
    });
}

function showStatus(target, message, type) {
    if (!target) return;
    target.textContent = message;
    target.classList.remove('text-muted', 'is-success', 'is-error');
    target.classList.add(type === 'success' ? 'is-success' : 'is-error');

    clearTimeout(target.dataset.timeoutId);
    const timeoutId = setTimeout(() => {
        target.textContent = '';
        target.classList.remove('is-success', 'is-error');
        target.classList.add('text-muted');
    }, 5000);
    target.dataset.timeoutId = timeoutId;
}
</script>
@endsection