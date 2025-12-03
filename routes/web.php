<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\PriceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\NotificationController;

Route::get('/welcome', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';

Route::get('/', function () {
    return view('pages.home');
})->name('home');

Route::get('/coursesselector', function () {
    return view('pages.CourseSelector');
})->name('coursesselector');

Route::get('/courses', [CourseController::class, 'publicIndex'])->name('courses');
Route::get('/courses/search', [CourseController::class, 'search'])->name('courses.search');

Route::get('/pricing', function () {
    return view('pages.pricing');
})->name('pricing');

Route::get('/chat', function () {
    return view('pages.chat');
})->name('chat');

Route::get('/faq', function () {
    return view('pages.faq');
})->name('faq');

Route::get('/contact', function () {
    return view('pages.contact');
})->name('contact');
Route::post('/contact', [ContactController::class, 'store'])->name('contact.store');

Route::get('/price', [PriceController::class, 'landing'])->name('price');
Route::post('/price/{price}/choose', [PriceController::class, 'choose'])->middleware('auth');
Route::post('/courses/{course}/enroll', [CourseController::class, 'enroll'])->middleware('auth');


//admin routes
Route::middleware(['auth', 'role:admin'])->group(function () {
Route::get('/dashboard/user', [UserController::class, 'index'])->name('user');
Route::put('/admin/users/{id}', [UserController::class, 'update']);
Route::delete('/admin/users/{id}', [UserController::class, 'destroy']);
    Route::get('/dashboard/course', [CourseController::class, 'index'])->name('course');
    Route::post('/courses', [CourseController::class, 'store']);
    Route::put('/admin/courses/{id}', [CourseController::class, 'update']);
    Route::delete('/admin/courses/{id}', [CourseController::class, 'destroy']);
    Route::get('/dashboard/price', [PriceController::class, 'index'])->name('price.dashboard');
    Route::post('/prices', [PriceController::class, 'store']);
    Route::put('/admin/prices/{id}', [PriceController::class, 'update']);
    Route::delete('/admin/prices/{id}', [PriceController::class, 'destroy']);
    Route::get('/dashboard/contacts', [ContactController::class, 'index'])->name('contacts.index');
    Route::get('/dashboard/contacts/{contact}', [ContactController::class, 'show'])->name('contacts.show');
    Route::delete('/dashboard/contacts/{contact}', [ContactController::class, 'destroy'])->name('contacts.destroy');
});
//teacher routes
Route::middleware(['auth', 'role:teacher'])->group(function () {
    Route::get('/dashboard/teacher', [CourseController::class, 'teacherDashboard'])->name('teacher.dashboard');
    Route::get('/dashboard/teacher/students', [CourseController::class, 'teacherStudents'])->name('teacher.students');
    Route::get('/dashboard/teacher/notifications', [CourseController::class, 'teacherNotifications'])->name('teacher.notifications');
    Route::delete('/dashboard/teacher/notifications/{notification}', [CourseController::class, 'deleteNotification'])->name('teacher.notifications.destroy');
    Route::post('/courses', [CourseController::class, 'store']);
    Route::put('/admin/courses/{id}', [CourseController::class, 'update']);
    Route::delete('/admin/courses/{id}', [CourseController::class, 'destroy']);
});

// Notification routes
Route::middleware('auth')->group(function () {
    Route::post('/notifications/send', [NotificationController::class, 'sendMessage'])->name('notifications.send');
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'delete'])->name('notifications.delete');
    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('notifications.unread-count');
});

require __DIR__.'/channels.php';

