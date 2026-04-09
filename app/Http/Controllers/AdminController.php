<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use App\Models\AlumniDetail;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Konstruktor: Memastikan hanya admin yang sudah login bisa masuk.
     */
    public function __construct() {
        $this->middleware(['auth', 'verified']);
    }

    /**
     * Menampilkan daftar alumni untuk dikelola.
     * Menggunakan pagination agar tidak berat memuat 142rb data sekaligus.
     */
    public function index(Request $request) {
        $search = $request->input('search');

        // Eager load 'detail' agar kita bisa tahu siapa saja yang datanya sudah lengkap
        $alumni = Alumni::with('detail')
            ->when($search, function($q) use ($search) {
                return $q->where('nim', 'LIKE', "%$search%")
                         ->orWhere('nama_lulusan', 'LIKE', "%$search%");
            })
            ->orderBy('id', 'desc')
            ->paginate(15);

        return view('admin.index', compact('alumni', 'search'));
    }

    /**
     * Menampilkan form untuk mengisi/mengedit 8 poin data pelacakan.
     */
    public function edit($nim) {
        // Mencari data alumni beserta detailnya (sosmed & karir)
        $alumni = Alumni::where('nim', $nim)->with('detail')->firstOrFail();

        return view('admin.edit', compact('alumni'));
    }

    /**
     * Menyimpan atau memperbarui 8 poin data (Sosmed, Kontak, Karir).
     */
    public function update(Request $request, $nim) {
        // Validasi sederhana agar input tetap terjaga kualitasnya
        $request->validate([
            'email' => 'nullable|email',
            'no_hp' => 'nullable|string|max:20',
        ]);

        // Simpan atau Update 8 data tersebut ke tabel alumni_details
        AlumniDetail::updateOrCreate(
            ['nim' => $nim], // Cari berdasarkan NIM
            [
                'email'          => $request->email,
                'no_hp'          => $request->no_hp,
                'linkedin'       => $request->linkedin,
                'instagram'      => $request->instagram,
                'facebook'       => $request->facebook,
                'tiktok'         => $request->tiktok,
                'tempat_kerja'   => $request->tempat_kerja,
                'alamat_kerja'   => $request->alamat_kerja,
                'posisi'         => $request->posisi,
                'jenis_instansi' => $request->jenis_instansi,
                'sosmed_kerja'   => $request->sosmed_kerja,
            ]
        );

        // Redirect kembali ke daftar manajemen dengan notifikasi sukses
        return redirect()->route('admin.index')->with('success', "Data alumni dengan NIM $nim berhasil diperbarui!");
    }
}
