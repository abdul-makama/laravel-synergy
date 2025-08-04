<?php

namespace App\Http\Controllers;

use App\Models\RequestLog;
use Illuminate\Http\Request;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class UserController extends Controller
{
    public function getUser(Request $request)
    {
        // Validate request
        $request->validate([
            'user_id' => 'required'
        ]);

        $process = new Process([
            'python',
            base_path('scripts/get_user_details.py'),
            $request->user_id
        ]);
        
        $process->run();
        
        if (!$process->isSuccessful()) {
            throw new ProcessFailedException($process);
        }
        
        // Get the Python script response
        $response = json_decode($process->getOutput(), true);
        
        // Store in request_logs table
        RequestLog::create([
            'user_id' => $request->user_id,
            'response' => json_encode($response)  // Store the full response
        ]);
        
        return response()->json($response);
    }
}