<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class IncomingLetter extends Model
{
    use HasFactory;

    // Tentukan atribut yang dapat diisi (mass assignable)
    protected $fillable = [
        'letter_number', 
        'title', 
        'sending_date', 
        'sender', 
        'purpose', 
        'file_extension', 
        'file_path'
    ];
}
