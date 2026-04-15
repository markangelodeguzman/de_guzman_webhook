<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class WebhookController extends Controller
{
    public function handle(Request $request)
    {
        // Capture all incoming data
        $data = json_encode($request->all(), JSON_PRETTY_PRINT);

        // Save to the log file 
        file_put_contents(
            storage_path('logs/webhook.txt'),
            $data . PHP_EOL,
            FILE_APPEND
        );

        // Return the success message [cite: 5]
        return response()->json(['message' => 'Success']);
    }
}