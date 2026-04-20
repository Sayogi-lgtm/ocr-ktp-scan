<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\KtpData;

class KtpController extends Controller
{
    // Menampilkan halaman form
    public function index()
    {
        return view('ktp');
    }

    // Menangani proses upload gambar
    public function upload(Request $request)
    {
        // 1. Validasi file
        $request->validate([
            'foto_ktp' => 'required|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // 2. Simpan file gambar ke folder public/uploads
        if ($request->hasFile('foto_ktp')) {
        $file = $request->file('foto_ktp');
        $nama_file = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads'), $nama_file);

        $fullPath = public_path('uploads/' . $nama_file);

        // --- BAGIAN SAKTI: MEMANGGIL PYTHON ---
        // Kita panggil skrip Python kamu dan kirim path gambarnya
        // Pastikan file AI.py kamu ada di folder C:\tugas\python\AI.py
        $pythonPath = "C:\\tugas\\python\\AI.py"; 
        $command = "python $pythonPath \"$fullPath\" 2>&1";
        // ... di dalam method upload ...

        $output = shell_exec($command);
        $hasil = explode('|', $output);

        $nik = isset($hasil[0]) ? preg_replace('/[^0-9]/', '', $hasil[0]) : '0000000000000000';
        // Membersihkan karakter aneh agar MariaDB tidak error
        $namaRaw = $hasil[1] ?? 'TIDAK TERDETEKSI';
        $namaBersih = mb_convert_encoding($namaRaw, 'UTF-8', 'UTF-8'); 
        $namaBersih = preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $namaBersih); // Buang karakter non-teks

        \App\Models\KtpData::create([
            'nik' => $nik,
            'nama' => trim($namaBersih),
            'provinsi' => 'JAWA BARAT',
            'file_path' => 'uploads/' . $nama_file,
        ]);

        return "Selamat Yogi! Data sedang diproses AI dan sudah masuk ke HeidiSQL.";
    }

    return back();
}
}