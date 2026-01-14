<?php

namespace App\Http\Controllers;

use App\Models\Arsip;
use Illuminate\Http\Request;

class ArsipController extends Controller
{
    public function index()
    {
        $arsips = Arsip::all();
        return view('arsip.index', compact('arsips'));
    }

    public function create()
    {
        return view('arsip.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required',
            'deskripsi' => 'required',
            'file' => 'nullable|file|mimes:pdf,docx',
        ]);

        $arsip = new Arsip();
        $arsip->judul = $request->judul;
        $arsip->deskripsi = $request->deskripsi;
        if ($request->hasFile('file')) {
            $arsip->file = $request->file('file')->store('arsips');
        }
        $arsip->user_id = auth()->id();
        $arsip->save();

        return redirect()->route('arsip.index');
    }
}
