<?php

namespace App\Http\Controllers;

use App\Models\RecognitionLog;
use Illuminate\Support\Facades\Http;

class SecurityController extends Controller
{
    public function index()
    {
        $aiStatus = 'Offline';
        try {
            $response = Http::timeout(2)->get(config('services.ai_engine.url') . '/health');
            if ($response->successful()) {
                $aiStatus = 'Online';
            }
        } catch (\Exception $e) {
            $aiStatus = 'Offline';
        }

        $unknownLogs = RecognitionLog::where('recognition_status', 'unknown')->latest()->take(10)->get();

        return view('security.index', compact('aiStatus', 'unknownLogs'));
    }
}
