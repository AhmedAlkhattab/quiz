<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\QuizController;
use App\Http\Controllers\QbankController;
use App\Http\Controllers\StudentQuizController;
use App\Http\Controllers\StudentHomeController;
use App\Http\Controllers\StudentResultController;
use App\Http\Controllers\SubjectController;
use App\Http\Controllers\GroupController;

Route::get('/', [LoginController::class, 'show'])->name('login.form');
Route::get('/login', [LoginController::class, 'show'])->name('login.form2');
Route::post('/login', [LoginController::class, 'login'])->name('login.do');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('savsoft.auth')->group(function () {



    Route::get('/student', [StudentHomeController::class, 'index'])->middleware('perm:quiz,List')->name('student.home');

    Route::get('/student/results', [StudentResultController::class, 'mine'])->middleware('perm:results,List')->name('student.results');

    Route::get('/take/{quid}', [StudentQuizController::class, 'start'])->middleware('perm:quiz,Attempt')->name('take.start');

    Route::get('/take/{quid}/q/{n}', [StudentQuizController::class, 'show']) ->middleware('perm:quiz,Attempt')->name('take.show');

    Route::post('/take/{quid}/q/{n}', [StudentQuizController::class, 'submit'])->middleware('perm:quiz,Attempt')->name('take.submit');

    Route::get('/take/{quid}/finish', [StudentQuizController::class, 'finish'])->middleware('perm:quiz,Attempt')->name('take.finish');

    Route::get('/take/result/{rid}', [StudentQuizController::class, 'review'])->middleware('perm:results,View')->name('take.review');


 

    Route::get('/dashboard', [DashboardController::class, 'index'])->middleware('perm:users,View')->name('dashboard');


    Route::get('/users', [UserController::class, 'index'])->middleware('perm:users,List') ->name('users.index');

    Route::get('/users/create', [UserController::class, 'create'])->middleware('perm:users,Add')->name('users.create');

    Route::post('/users', [UserController::class, 'store'])->middleware('perm:users,Add')->name('users.store');

    Route::get('/users/{uid}/edit', [UserController::class, 'edit']) ->middleware('perm:users,Edit') ->name('users.edit');

    Route::post('/users/{uid}', [UserController::class, 'update']) ->middleware('perm:users,Edit') ->name('users.update');

    Route::post('/users/{uid}/delete', [UserController::class, 'destroy'])->middleware('perm:users,Remove') ->name('users.destroy');


    // Qbank (questions)
    Route::get('/qbank', [QbankController::class, 'index'])->middleware('perm:questions,List')->name('qbank.index');

    Route::get('/qbank/create', [QbankController::class, 'create']) ->middleware('perm:questions,Add')->name('qbank.create');

    Route::post('/qbank', [QbankController::class, 'store']) ->middleware('perm:questions,Add')->name('qbank.store');

    Route::post('/qbank/{qid}/delete', [QbankController::class, 'destroy']) ->middleware('perm:questions,Remove')->name('qbank.destroy');

    Route::get('/quiz', [QuizController::class, 'index'])  ->middleware('perm:quiz,List') ->name('quiz.index');

    Route::get('/quiz/create', [QuizController::class, 'create'])->middleware('perm:quiz,Add') ->name('quiz.create');

    Route::post('/quiz', [QuizController::class, 'store'])->middleware('perm:quiz,Add') ->name('quiz.store');

    Route::get('/quiz/{quid}/edit', [QuizController::class, 'edit'])->middleware('perm:quiz,Edit')->name('quiz.edit');

    Route::post('/quiz/{quid}', [QuizController::class, 'update'])->middleware('perm:quiz,Edit')->name('quiz.update');

    Route::post('/quiz/{quid}/delete', [QuizController::class, 'destroy'])->middleware('perm:quiz,Remove')->name('quiz.destroy');

    Route::get('/quiz/{quid}/qcl', [QuizController::class, 'qcl'])->middleware('perm:quiz,Edit')->name('quiz.qcl');

    Route::post('/quiz/{quid}/qcl', [QuizController::class, 'saveQcl'])->middleware('perm:quiz,Edit')->name('quiz.qcl.save');

    Route::post('/quiz/{quid}/qcl/{qcl_id}/delete', [QuizController::class, 'deleteQcl'])->middleware('perm:quiz,Edit')->name('quiz.qcl.delete');

    Route::get('/admin/results', [StudentResultController::class, 'admin']) ->middleware('perm:results,List_all')->name('admin.results');

    // ---- المواد (Subjects) — أدمن + مدرب ----
    Route::get('/subjects',               [SubjectController::class, 'index'])  ->middleware('perm:questions,List')  ->name('subjects.index');
    Route::get('/subjects/create',        [SubjectController::class, 'create']) ->middleware('perm:questions,Add')   ->name('subjects.create');
    Route::post('/subjects',              [SubjectController::class, 'store'])  ->middleware('perm:questions,Add')   ->name('subjects.store');
    Route::get('/subjects/{cid}/edit',    [SubjectController::class, 'edit'])   ->middleware('perm:questions,Edit')  ->name('subjects.edit');
    Route::post('/subjects/{cid}',        [SubjectController::class, 'update']) ->middleware('perm:questions,Edit')  ->name('subjects.update');
    Route::post('/subjects/{cid}/delete', [SubjectController::class, 'destroy'])->middleware('perm:questions,Remove')->name('subjects.destroy');

    // ---- الشعب (Groups) — أدمن + مدرب ----
    Route::get('/groups',               [GroupController::class, 'index'])  ->middleware('perm:questions,List')  ->name('groups.index');
    Route::get('/groups/create',        [GroupController::class, 'create']) ->middleware('perm:questions,Add')   ->name('groups.create');
    Route::post('/groups',              [GroupController::class, 'store'])  ->middleware('perm:questions,Add')   ->name('groups.store');
    Route::get('/groups/{gid}/edit',    [GroupController::class, 'edit'])   ->middleware('perm:questions,Edit')  ->name('groups.edit');
    Route::post('/groups/{gid}',        [GroupController::class, 'update']) ->middleware('perm:questions,Edit')  ->name('groups.update');
    Route::post('/groups/{gid}/delete', [GroupController::class, 'destroy'])->middleware('perm:questions,Remove')->name('groups.destroy');
});
