<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Laravel\Ai\Facades\Ai; // Memanggil package Laravel AI SDK

class NoteController extends Controller
{
    public function index()
    {
        return view('notes.index');
    }

    public function summary(Request $request)
    {
        $content = $request->input('content');
        
        // Prompt Agent sesuai panduan materi
        $prompt = "Kamu adalah asisten pembelajaran. Buat ringkasan yang mudah dipahami. Fokus pada poin penting. Gunakan bahasa sederhana. \n\nBerikut adalah catatannya: " . $content;

        // Mengembalikan response dalam bentuk stream (realtime)
        return response()->stream(function () use ($prompt) {
            $stream = Ai::stream($prompt); // Memanggil AI Provider (Gemini) secara streaming
            
            foreach ($stream as $chunk) {
                echo $chunk;
                ob_flush();
                flush();
            }
        }, 200, [
            'Cache-Control' => 'no-cache',
            'Connection' => 'keep-alive',
            'Content-Type' => 'text/event-stream',
            'X-Accel-Buffering' => 'no', // Mematikan buffering agar teks langsung muncul
        ]);
    }
}