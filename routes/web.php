<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\CourseController;
use App\Http\Controllers\GroupController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\TeacherController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\WorkingProgramController;
use App\Http\Controllers\LessonController;
use App\Http\Controllers\EnrollmentController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\AssignmentSubmissionController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

Route::get('/courses', [CourseController::class, 'index'])->name('courses.index');
Route::get('/courses/create', [CourseController::class, 'create'])->name('courses.create');
Route::post('/courses', [CourseController::class, 'store'])->name('courses.store');
Route::get('/courses/{id}', [CourseController::class, 'show'])->name('courses.show');
Route::get('/courses/{id}/edit', [CourseController::class, 'edit'])->name('courses.edit');
Route::put('/courses/{id}', [CourseController::class, 'update'])->name('courses.update');

Route::get('/courses/{courseId}/groups/create', [GroupController::class, 'createForCourse'])->name('groups.createForCourse');
Route::post('/courses/{courseId}/groups', [GroupController::class, 'storeForCourse'])->name('groups.storeForCourse');
Route::get('/groups', [GroupController::class, 'index'])->name('groups.index');
Route::get('/groups/{id}', [GroupController::class, 'show'])->name('groups.show');

Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
Route::get('/applications/{id}', [ApplicationController::class, 'show'])->name('applications.show');

Route::get('/students', [StudentController::class, 'index'])->name('students.index');
Route::get('/students/{id}', [StudentController::class, 'show'])->name('students.show');

Route::get('/teachers', [TeacherController::class, 'index'])->name('teachers.index');
Route::get('/teachers/{id}', [TeacherController::class, 'show'])->name('teachers.show');

Route::get('/certificates', [CertificateController::class, 'index'])->name('certificates.index');
Route::get('/certificates/{id}', [CertificateController::class, 'show'])->name('certificates.show');

Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

Route::get('/courses/{courseId}/working-program', [WorkingProgramController::class, 'show'])->name('working-programs.show');
Route::post('/courses/{courseId}/working-program', [WorkingProgramController::class, 'store'])->name('working-programs.store');
Route::put('/courses/{courseId}/working-program', [WorkingProgramController::class, 'update'])->name('working-programs.update');
Route::post('/courses/{courseId}/working-program/topics', [WorkingProgramController::class, 'storeTopic'])->name('working-programs.topics.store');
Route::delete('/courses/{courseId}/working-program/topics/{topicId}', [WorkingProgramController::class, 'deleteTopic'])->name('working-programs.topics.delete');

Route::get('/groups/{groupId}/lessons/create', [LessonController::class, 'createForGroup'])->name('lessons.createForGroup');
Route::post('/groups/{groupId}/lessons', [LessonController::class, 'storeForGroup'])->name('lessons.storeForGroup');
Route::delete('/lessons/{lessonId}', [LessonController::class, 'destroy'])->name('lessons.destroy');


Route::post('/applications/bulk-enroll', [EnrollmentController::class, 'bulkAutoEnroll'])->name('enrollments.bulkAutoEnroll');
Route::post('/applications/bulk-status', [EnrollmentController::class, 'bulkUpdateStatus'])->name('applications.bulkUpdateStatus');

Route::get('/applications/{applicationId}/enroll', [EnrollmentController::class, 'createFromApplication'])->name('enrollments.createFromApplication');
Route::post('/applications/{applicationId}/enroll', [EnrollmentController::class, 'storeFromApplication'])->name('enrollments.storeFromApplication');

Route::get('/lessons/{lessonId}/attendance', [AttendanceController::class, 'show'])->name('attendance.show');
Route::post('/lessons/{lessonId}/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
Route::post('/lessons/{lessonId}/attendance/{enrollmentId}', [AttendanceController::class, 'saveOne'])->name('attendance.saveOne');

Route::get('/groups/{groupId}/assignments', [AssignmentController::class, 'index'])->name('assignments.index');
Route::get('/groups/{groupId}/assignments/create', [AssignmentController::class, 'create'])->name('assignments.create');
Route::post('/groups/{groupId}/assignments', [AssignmentController::class, 'store'])->name('assignments.store');

Route::get('/assignments/{assignmentId}', [AssignmentController::class, 'show'])->name('assignments.show');
Route::get('/assignments/{assignmentId}/edit', [AssignmentController::class, 'edit'])->name('assignments.edit');
Route::put('/assignments/{assignmentId}', [AssignmentController::class, 'update'])->name('assignments.update');
Route::delete('/assignments/{assignmentId}', [AssignmentController::class, 'destroy'])->name('assignments.destroy');

Route::get('/assignments/{assignmentId}/submissions', [AssignmentSubmissionController::class, 'index'])->name('assignment-submissions.index');
Route::post('/assignments/{assignmentId}/submissions', [AssignmentSubmissionController::class, 'store'])->name('assignment-submissions.store');