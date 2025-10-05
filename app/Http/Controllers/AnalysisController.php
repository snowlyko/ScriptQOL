<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;

class AnalysisController extends Controller
{
    /**
     * Show the main analysis form.
     */
    public function show()
    {
        return view('analysis');
    }

    /**
     * Handle the script submission, call the Python API, and return results.
     */
    public function analyze(Request $request)
    {
        // 1. Validate that the user actually entered some text.
        $request->validate([
            'script_text' => 'required|string|min:20',
        ]);

        $scriptText = $request->input('script_text');

        // 2. A basic parser to convert the raw text into the JSON node structure
        // that the Python API expects.
        $nodes = collect(preg_split("/\r\n|\n|\r/", $scriptText))
            ->filter(fn($line) => trim($line) !== '') // Remove empty lines
            ->map(function ($line) {
                $trimmedLine = trim($line);
                $type = 'action'; // Default to 'action'

                // Simple rule to detect scene headings
                if (Str::startsWith($trimmedLine, ['INT.', 'EXT.', 'EST.', 'INT./EXT.'])) {
                    $type = 'sceneHeading';
                }

                // Add more rules here if you want to detect characters, dialogue, etc.

                return [
                    'type' => $type,
                    'attrs' => new \stdClass(), // API expects an empty object for attrs
                    'content' => [['type' => 'text', 'text' => $trimmedLine]]
                ];
            })->values();

        // 3. Define the API URL.
        // IMPORTANT: Make sure your Python/Uvicorn server is running on this address!
        $api_url = 'http://127.0.0.1:8000/analyze-scene/';

        // 4. Call the API
        $response = Http::timeout(160) // Set a 60-second timeout for the API call
            ->withHeaders(['Content-Type' => 'application/json', 'Accept' => 'application/json'])
            ->post($api_url, ['nodes' => $nodes]);

        // 5. Handle a failed API connection
        if ($response->failed()) {
            return back()
                ->withInput()
                ->withErrors(['api_error' => 'The analysis service is currently unavailable. Please ensure the Python server is running and accessible.']);
        }

        // 6. On success, redirect back to the form with the results flashed to the session.
        // We also flash the original script text so the textarea remains filled.
        return redirect()->route('analysis.show')
            ->with('results', $response->json())
            ->with('script_text', $scriptText);
    }
}
