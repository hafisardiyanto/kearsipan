<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Document;

class LaporanController extends Controller
{
    public function index()
    {
        $documents = Document::all();
        return view('documents.index', compact('documents'));
    }

    public function create()
    {
        return view('documents.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'file' => 'required|file|mimes:pdf,doc,docx',
        ]);

        $filePath = $request->file('file')->store('documents');

        Document::create([
            'title' => $request->title,
            'description' => $request->description,
            'file_path' => $filePath,
            'created_by' => auth()->id(),
        ]);

        return redirect()->route('documents.index')->with('success', 'Document uploaded successfully.');
    }
}
