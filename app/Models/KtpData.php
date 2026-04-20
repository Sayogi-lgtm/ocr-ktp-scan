<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class KtpData extends Model
{
    use HasFactory;
    
    // Memberitahu Laravel nama tabel kita
    protected $table = 'ktp_datas';

    // Kolom apa saja yang boleh diisi
    protected $fillable = ['nik', 'nama', 'provinsi', 'file_path'];
}
