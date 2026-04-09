<?php

namespace App\Http\Controllers;

use App\Models\Alumni;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AlumniController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        // Mengambil data dengan pagination agar ringan (10 data per halaman)
        $alumni = Alumni::when($search, function ($query) use ($search) {
            // UPDATE: Menggunakan 'LIKE' dengan % di awal dan akhir
            // agar bisa mencari awalan (misal: 2023...) atau akhiran (misal: ...299)
            return $query->where('nim', 'LIKE', "%{$search}%")
                         ->orWhere('nama_lulusan', 'LIKE', "%{$search}%");
        })
        ->orderBy('id', 'desc')
        ->paginate(10);

        return view('welcome', compact('alumni', 'search'));
    }

    public function show($nim)
    {
        // 1. Ambil data lokal
        $alumni = Alumni::where('nim', $nim)->firstOrFail();

        // 2. Ambil data API PDDikti
        $apiData = null;
        try {
            // Request ke API PDDikti dengan batas waktu 5 detik
            $response = Http::timeout(5)->get("https://pddikti.rone.dev/pencarian/{$nim}");
            if ($response->successful()) {
                $apiData = $response->json()['data'][0] ?? null;
            }
        } catch (\Exception $e) {
            // Jika API timeout atau error, variabel $apiData tetap null
            // Halaman detail akan tetap tampil menggunakan data lokal
        }

        // Variabel dikirim ke view 'detail.blade.php' dengan nama 'alumni'
        return view('detail', compact('alumni', 'apiData'));
    }
}
