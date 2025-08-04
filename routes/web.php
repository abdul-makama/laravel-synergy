<?php

use Illuminate\Support\Facades\Route;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/test-python/{id}', function ($id) {
    // Windows-compatible process setup
    $process = new Process([
        'python', // or full path like 'C:\Python39\python.exe'
        base_path('scripts/get_user_details.py'),
        $id  // The user ID to pass
    ]);
    
    try {
        $process->mustRun(); // Automatically throws on failure
        return $process->getOutput();
    } catch (ProcessFailedException $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'details' => $process->getErrorOutput()
        ], 500);
    }
});

Route::get('/search', function () {
    return view('user-search');
});