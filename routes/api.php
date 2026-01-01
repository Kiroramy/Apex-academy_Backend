<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\MainController;
use App\Http\Controllers\ProfilesController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::post('/register',AuthController::class . '@register');

Route::post('/login',AuthController::class . '@login');

Route::post('/refresh',AuthController::class . '@refresh');

Route::post('/create-profile', ProfilesController::class . '@create_profile')->middleware('auth:api');

Route::get('/all-teachers', MainController::class . '@getAllTeachers');
Route::get('/teacher-profile/{id}', MainController::class . '@getTeacherProfile');
Route::get('/teacher-subjects/{id}', MainController::class . '@getTeacherSubjects');
Route::get('/all-levels', MainController::class . '@getAllLevels');
Route::get('/all-subjects', MainController::class . '@getAllSubjects');
Route::get('/all-users', AuthController::class . '@allUserData')->middleware('auth:api');
Route::get('/user-data', AuthController::class . '@onlyUserData')->middleware('auth:api');

Route::get('/all-lessons', MainController::class . '@getAllLessons');
Route::get('/lesson/{id}', MainController::class . '@getLesson');
Route::get('/lesson-level/{id}', MainController::class . '@getLessonByLevel');
Route::get('/lesson-subject/{id}', MainController::class . '@getLessonBySubject');
Route::get('/lesson-teacher/{id}', MainController::class . '@getLessonByTeacher');
Route::get('/lesson-level-subject/{level_id}/{subject_id}', MainController::class . '@getLessonByLevelAndSubject');
Route::get('/lesson-level-teacher/{level_id}/{teacher_id}', MainController::class . '@getLessonByLevelAndTeacher');
Route::get('/lesson/{id}', MainController::class . '@getLesson');

Route::post('/redeem-code', MainController::class . '@redeemCode')->middleware('auth:api');


Route::get('/lesson-status/{lesson_id}', MainController::class . '@getLessonStatus')->middleware('auth:api');


Route::post('/purchase-lesson/{lesson_id}', MainController::class . '@purchaseLesson')->middleware('auth:api');

Route::get('/user-lessons', MainController::class . '@getUserLessons')->middleware('auth:api');
Route::get('/lesson-data/{purchase_id}', MainController::class . '@getLessonData')->middleware('auth:api');
