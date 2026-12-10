<?php

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| NEET Model Examination Portal: static UI routes
|--------------------------------------------------------------------------
| Every page is a Blade view with sample data. Route::view() is used because
| there is no backend yet. Swap each line for a controller action when the
| module gets real functionality; the route names stay the same.
*/

// Public website
Route::view('/', 'pages.home')->name('home');
Route::view('/register', 'pages.register')->name('register');
Route::view('/login', 'pages.login')->name('login');
Route::view('/payment', 'pages.payment')->name('payment');
Route::view('/payment/success', 'pages.payment-success')->name('payment.success');
Route::view('/account/activate', 'pages.set-password')->name('account.activate');
Route::view('/forgot-password', 'pages.forgot-password')->name('password.request');
Route::view('/verify', 'pages.verify')->name('scorecard.verify');
Route::view('/invoice', 'pages.invoice')->name('invoice');
Route::view('/scorecard', 'pages.scorecard')->name('scorecard');

// Student dashboard
Route::prefix('student')->name('student.')->group(function () {
    Route::view('dashboard', 'student.dashboard')->name('dashboard');
    Route::view('exams', 'student.exams')->name('exams');
    Route::view('instructions', 'student.instructions')->name('instructions');
    Route::view('notifications', 'student.notifications')->name('notifications');
    Route::view('payments', 'student.payments')->name('payments');
    Route::view('profile', 'student.profile')->name('profile');
    Route::view('registration', 'student.registration')->name('registration');
    Route::view('results', 'student.results')->name('results');
});

// Live examination interface
Route::view('/exam/live', 'exam.live')->name('exam.live');

// Admin dashboard
Route::prefix('admin')->name('admin.')->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::view('batches', 'admin.batches')->name('batches');
    Route::view('categories', 'admin.categories')->name('categories');
    Route::view('dashboard', 'admin.dashboard')->name('dashboard');
    Route::view('emails', 'admin.emails')->name('emails');
    Route::view('exams', 'admin.exams')->name('exams');
    Route::view('live-control', 'admin.live-control')->name('live-control');
    Route::view('monitoring', 'admin.monitoring')->name('monitoring');
    Route::view('notifications', 'admin.notifications')->name('notifications');
    Route::view('payments', 'admin.payments')->name('payments');
    Route::view('questions', 'admin.questions')->name('questions');
    Route::view('registrations', 'admin.registrations')->name('registrations');
    Route::view('reports', 'admin.reports')->name('reports');
    Route::view('results', 'admin.results')->name('results');
    Route::view('scorecards', 'admin.scorecards')->name('scorecards');
    Route::view('settings', 'admin.settings')->name('settings');
    Route::view('students', 'admin.students')->name('students');
});
