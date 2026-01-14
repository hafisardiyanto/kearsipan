<?php

namespace App\Http\Controllers;

use App\Models\IncomingLetter;
use Illuminate\Http\Request;

class IncomingLetterController extends Controller
{
    // Menampilkan daftar surat masuk
    public function index(Request $request)
    {
        $query = IncomingLetter::query();

        if ($request->has('year') && $request->year) {
            $query->whereYear('sending_date', $request->year);
        }

        $letters = $query->paginate(10);

        return view('letters.index', compact('letters'));
    }

    // Menampilkan form untuk menambahkan surat masuk
    public function create()
    {
        return view('letters.create');
    }

    // Menyimpan surat masuk
    public function store(Request $request)
    {
        $request->validate([
            'No_Surat' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'Tanggal_Pengirim' => 'required|date',
            'Pengirim' => 'required|string|max:255',
            'Maksud_Surat' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        // Menangani file upload jika ada
        $filePath = null;
        $fileExtension = null;

        if ($request->file('file')) {
            $file = $request->file('file');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('letters', $fileName);
            $fileExtension = $file->getClientOriginalExtension();
        }

        // Menyimpan data surat masuk
        IncomingLetter::create([
            'no_surat' => $request->No_Surat,
            'judul_surat' => $request->title,
            'tanggal_surat' => $request->Tanggal_Pengirim,
            'pengirim' => $request->Pengirim,
            'maksud_surat' => $request->Maksud_Surat,
            'file_path' => $filePath,
            'file_extension' => $fileExtension,
        ]);

        return redirect()->route('letters.index')->with('success', 'Surat Masuk berhasil disimpan!');
    }

    // Menampilkan form untuk edit
    public function edit($id)
    {
        $letter = IncomingLetter::findOrFail($id);
        return view('letters.edit', compact('letter'));
    }

    // Memperbarui surat masuk
    public function update(Request $request, $id)
    {
        $request->validate([
            'No_Surat' => 'required|string|max:255',
            'title' => 'required|string|max:255',
            'Tanggal_Pengirim' => 'required|date',
            'Pengirim' => 'required|string|max:255',
            'Maksud_Surat' => 'required|string|max:255',
            'file' => 'nullable|file|mimes:pdf,doc,docx|max:10240',
        ]);

        $letter = IncomingLetter::findOrFail($id);

        // Update data surat masuk
        $letter->no_surat = $request->No_Surat;
        $letter->judul_surat = $request->title;
        $letter->tanggal_surat = $request->Tanggal_Pengirim;
        $letter->pengirim = $request->Pengirim;
        $letter->maksud_surat = $request->Maksud_Surat;

        // Jika ada file baru yang diunggah
        if ($request->file('file')) {
            // Hapus file lama jika ada
            if ($letter->file_path && \Storage::exists($letter->file_path)) {
                \Storage::delete($letter->file_path);
            }

            // Simpan file baru
            $file = $request->file('file');
            $fileName = uniqid() . '.' . $file->getClientOriginalExtension();
            $filePath = $file->storeAs('letters', $fileName);

            $letter->file_path = $filePath;
            $letter->file_extension = $file->getClientOriginalExtension();
        }

        $letter->save();

        return redirect()->route('letters.index')->with('success', 'Surat berhasil diperbarui!');
    }

    // Menghapus surat masuk
    public function destroy($id)
    {
        $letter = IncomingLetter::findOrFail($id);

        // Hapus file dari storage jika ada
        if ($letter->file_path && \Storage::exists($letter->file_path)) {
            \Storage::delete($letter->file_path);
        }

        $letter->delete();

        return redirect()->route('letters.index')->with('success', 'Surat berhasil dihapus!');
    }

    // Menyetujui surat
    public function approve($id)
    {
        $letter = IncomingLetter::findOrFail($id);
        $letter->approval_status = 'approved';
        $letter->save();

        return redirect()->back()->with('success', 'Surat berhasil disetujui.');
    }

    // Menolak surat
    public function reject($id)
    {
        $letter = IncomingLetter::findOrFail($id);
        $letter->approval_status = 'rejected';
        $letter->save();

        return redirect()->back()->with('success', 'Surat berhasil ditolak.');
    }
}
