<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/jobs', function () {
    return '<h1>Available Jobs</h1>';
})->name('jobs');

Route::get('/jobs/{id}', function ($id) {
    return "<h1>Job Details for Job ID: {$id}</h1>";
})->name('job.details');
