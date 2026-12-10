<?php


use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\ShowstudentController;
use App\Http\Controllers\ShowteacherController;
use App\Http\Controllers\Student\StudentController;
use App\Http\Controllers\Teacher\TeacherController;
use App\Http\Middleware\IsAdmin;
use App\Http\Middleware\IsStudent;
use App\Http\Middleware\IsTeacher;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    $user = auth()->user();

    if ($user->role === 'admin' || (method_exists($user, 'isAdmin') && $user->isAdmin())) {
        return redirect()->route('admin.dashboard');
    }

    if ($user->role === 'teacher' || (method_exists($user, 'isTeacher') && $user->isTeacher())) {
        return redirect()->route('teacher.dashboard');
    }

    if ($user->role === 'student' || (method_exists($user, 'isStudent') && $user->isStudent())) {
        return redirect()->route('student.dashboard');
    }

    return redirect('/');
})->middleware(['auth'])->name('dashboard');



////Only for User route
Route::middleware(['auth', IsStudent::class])->group(function(){
Route::get('/student/dashboard', [StudentController::class, 'StudentDashboard'])->name('student.dashboard');
});

////Only for Admin Route
Route::middleware(['auth', IsAdmin::class])->group(function(){
Route::get('/admin/dashboard', [AdminController::class, 'AdminDashboard'])
->name('admin.dashboard'); 
Route::get('/admin/schedules', [ScheduleController::class, 'index'])->name('admin.schedule.index');
Route::get('/admin/schedules.create', [ScheduleController::class, 'create'])->name('admin.schedule.create');
Route::post('/admin/schedules.store', [ScheduleController::class, 'store'])->name('admin.schedule.store');
Route::get('admin/student', [ShowstudentController::class, 'index'])->name('admin.student');
Route::get('/admin/teacher', [ShowteacherController::class, 'index'])->name('admin.teacher');
Route::get('/admin/schedules/{id}/edit', [ScheduleController::class, 'edit'])->name('admin.schedule.edit');
Route::put('/admin/schedules/{id}', [ScheduleController::class, 'update'])->name('admin.schedule.update');
Route::delete('/admin/schedules/{id}', [ScheduleController::class, 'destroy'])->name('admin.schedule.destroy');
});

////Only for Teacher Route
Route::middleware(['auth', IsTeacher::class])->group(function(){
Route::get('/teacher/dashboard', [TeacherController::class, 'TeacherDashboard'])
->name('teacher.dashboard');
});







Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
