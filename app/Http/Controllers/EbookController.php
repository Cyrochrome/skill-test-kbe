<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;
use App\Models\Ebook;

class EbookController extends Controller
{
    public function __construct()
    {
        // Authentication check will be handled in routes or views
    }

    public function dashboard()
    {
        $ebooks = Ebook::all();
        return view('dashboard', compact('ebooks'));
    }

    public function viewPdf($id)
    {
        $ebook = Ebook::findOrFail($id);
        return view('pdf-viewer', compact('ebook'));
    }

    public function create()
    {
        return view('ebooks.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'pdf_file' => 'required|file|mimes:pdf|max:10240' // Max 10MB
        ]);

        // Handle file upload
        if ($request->hasFile('pdf_file')) {
            $file = $request->file('pdf_file');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->move(public_path('storage/ebooks'), $filename);
            $file_path = 'storage/ebooks/' . $filename;
        }

        Ebook::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $file_path
        ]);

        return redirect()->route('dashboard')->with('success', 'eBook berhasil ditambahkan!');
    }

    public function delete($id)
    {
        $ebook = Ebook::findOrFail($id);

        // Delete the PDF file if it exists
        if ($ebook->file_path && file_exists(public_path($ebook->file_path))) {
            unlink(public_path($ebook->file_path));
        }

        $ebook->delete();

        return redirect()->route('dashboard')->with('success', 'eBook berhasil dihapus!');
    }
}
