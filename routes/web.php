<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\GeneralController;
use App\Http\Controllers\Instructor\InstructorController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Visitor\VisitorController;
use App\Models\Student;
use Illuminate\Support\Facades\Route;
use League\CommonMark\Extension\SmartPunct\DashParser;
use Livewire\Volt\Volt;


Route::get('/', [GeneralController::class, 'index'])->name('home');

Route::get('/about', [GeneralController::class, 'about'])->name('about');
Route::get('/contact', [GeneralController::class, 'contact'])->name('contact');
Route::get('/courses', [GeneralController::class, 'courses'])->name('courses');
Route::get('/courses/visitor', [GeneralController::class, 'coursesVisitor'])->name('courses-visitor');
Route::get('/course-details/{course}', [GeneralController::class, 'courseDetails'])->name('course-details');


Route::prefix('visitor')->group(function () {
    Route::get('/', [VisitorController::class, 'home'])->name('visitor.home');
});

Volt::route('/login', 'pages.auth.login')->name('visitor.login');
Volt::route('/register', 'pages.auth.register')->name('visitor.register');
Volt::route('/forgot-password', 'pages.auth.forgot-password')->name('visitor.forgot-password');
Volt::route('/reset-password', 'pages.auth.reset-password')->name('visitor.reset-password');
Volt::route('/instructor-register', 'pages.auth.instructor-register')->name('visitor.instructor-register');

require __DIR__ . '/auth.php';


Route::prefix('admin')->middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/users', [DashboardController::class, 'users'])->name('admin.users');
    Route::get('/courses', [DashboardController::class, 'courses'])->name('admin.courses');
    Route::get('/enrollments', [DashboardController::class, 'enrollments'])->name('admin.enrollments');
    Route::delete('courses/{course}', [DashboardController::class, 'destroyCourse'])->name('admin.courses.destroy');
    Route::get('/admin/instructors/{id}', [DashboardController::class, 'showInstructor'])
        ->name('admin.instructor');
    Route::get('/admin/students/{id}', [DashboardController::class, 'showStudent'])
        ->name('admin.student');
});


Route::prefix('student')->middleware('auth')->group(function () {

    Route::get('/', [StudentController::class, 'home'])->name('student.home');
    Route::get('/my-courses', [StudentController::class, 'myCourses'])->name('student.my-courses');
    Route::get('/my-progress', [StudentController::class, 'myProgress'])->name('student.my-progress');
    Route::get('/profile', [StudentController::class, 'profile'])->name('student.profile');
    Route::post('/profile/update', [StudentController::class, 'updateProfile'])->name('student.profile.update');

    Route::get('/enrolled-course-details/{course}', [StudentController::class, 'enrolledCourseDetails'])
        ->name('student.enrolled-course-details');

    Route::get('/topic/{topic}', [StudentController::class, 'topic'])->name('student.topic');
    Route::get('/project/{project}', [StudentController::class, 'project'])->name('student.project');

    Route::post('/enroll/{id}', [StudentController::class, 'enroll'])->name('student.enroll');
    Route::post('/cart/add', [StudentController::class, 'addToCart'])
        ->name('cart.add');

    Route::get('/checkout', [CheckoutController::class, 'index'])
        ->name('student.checkout');

    Route::post('/checkout/paypal', [CheckoutController::class, 'paypal'])
        ->name('student.checkout.paypal');

    Route::get('/checkout/cancel/{order}', [CheckoutController::class, 'cancel'])
        ->name('student.checkout.cancel');

    Route::get('/checkout/success/{order}', [CheckoutController::class, 'success'])
        ->name('checkout.success');

    Route::delete('/student/cart/{cartItem}', [StudentController::class, 'remove'])
        ->name('student.cart.remove');
});

Route::prefix('instructor')->middleware('auth')->name('instructor.')->group(function () {

    Route::get('/', [InstructorController::class, 'home'])->name('home');

    Route::get('/generate-course', [InstructorController::class, 'generateCourse'])->name('generate-course');
    Route::post('/generate-course-submit', [InstructorController::class, 'generateCourseSubmit'])->name('generate-course-submit');

    Route::get('/edit-course', [InstructorController::class, 'editCourse'])->name('edit-course');
    Route::post('/store-course', [InstructorController::class, 'storeCourse'])->name('store-course');
    Route::put('/update-course/{id}', [InstructorController::class, 'updateCourse'])->name('update-course');
    Route::post('/courses/{id}/submit-for-review', [InstructorController::class, 'submitForReview'])
        ->name('submit-course-for-review');

    Route::post('/store-module', [InstructorController::class, 'storeModule'])->name('store-module');
    Route::put('/update-module/{id}', [InstructorController::class, 'updateModule'])->name('update-module');
    Route::delete('/delete-module/{id}', [InstructorController::class, 'deleteModule'])->name('delete-module');
    Route::delete('/delete-topic/{id}', [InstructorController::class, 'deleteTopic'])->name('delete-topic');

    Route::get('/my-course-details', [InstructorController::class, 'myCourseDetails'])->name('my-course-details');

    Route::get('/profile', [InstructorController::class, 'profile'])->name('profile');
    Route::post('/profile/update', [InstructorController::class, 'updateProfile'])->name('profile.update');

    Route::get('/edit-topic', [InstructorController::class, 'editTopic'])->name('edit-topic');
    Route::post('/save-topic', [InstructorController::class, 'saveTopic'])->name('save-topic');
    Route::get('/preview-topic', [InstructorController::class, 'previewTopic'])->name('preview-topic');

    Route::get('/edit-project', [InstructorController::class, 'editProject'])->name('edit-project');
    Route::post('/save-project', [InstructorController::class, 'saveProject'])->name('save-project');
    Route::get('/preview-project', [InstructorController::class, 'previewProject'])->name('preview-project');
});
