<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Log;
use App\Models\Ebook;

class PdfController extends Controller
{
    public function show($id)
    {
        // Validate session
        if (!Session::has('user_id')) {
            Log::warning('Unauthorized PDF access attempt', [
                'ip' => request()->ip(),
                'user_agent' => request()->userAgent(),
                'ebook_id' => $id
            ]);
            abort(403, 'Unauthorized access');
        }

        // Get eBook
        $ebook = Ebook::findOrFail($id);

        // Log access
        Log::info('PDF accessed', [
            'user_id' => Session::get('user_id'),
            'user_name' => Session::get('user_name'),
            'ebook_id' => $ebook->id,
            'ebook_title' => $ebook->title,
            'ip' => request()->ip(),
            'timestamp' => now()
        ]);

        // Check if file exists
        $filePath = public_path($ebook->file_path);
        if (!file_exists($filePath)) {
            Log::error('PDF file not found', [
                'ebook_id' => $ebook->id,
                'file_path' => $ebook->file_path,
                'user_id' => Session::get('user_id')
            ]);
            abort(404, 'PDF file not found');
        }

        // Serve PDF with security headers
        return response()->file($filePath, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $ebook->title . '.pdf"',
            'Cache-Control' => 'no-cache, no-store, must-revalidate',
            'Pragma' => 'no-cache',
            'Expires' => '0',
            'X-Protected-PDF' => 'true',
            'X-Session-User' => Session::get('user_id')
        ]);
    }
}
