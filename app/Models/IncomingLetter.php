<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomingLetter extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_surat',
        'judul_surat',
        'tanggal_surat',
        'pengirim',
        'maksud_surat',
        'berkas',
        'file_path',
        'approval_status', // Pastikan kolom ini ada di tabel database
    ];
}

