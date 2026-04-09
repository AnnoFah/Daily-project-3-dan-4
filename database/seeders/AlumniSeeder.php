<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Alumni;
use Illuminate\Support\Facades\DB;

class AlumniSeeder extends Seeder
{
    public function run(): void
    {
        // Tingkatkan limit memori untuk data besar
        ini_set('memory_limit', '512M');

        $file = storage_path('app/Alumni 2000-2025.xlsx - Sheet1.csv');
        $handle = fopen($file, 'r');
        fgetcsv($handle); // Skip header

        $data = [];
        $count = 0;

        $this->command->info("Memulai proses impor 142.293 data...");

        while (($row = fgetcsv($handle)) !== false) {
            if (isset($row[1]) && !empty($row[1])) {
                $data[] = [
                    'nama_lulusan'  => $row[0],
                    'nim'           => $row[1],
                    'tahun_masuk'   => $row[2],
                    'tanggal_lulus' => $row[3],
                    'fakultas'      => $row[4],
                    'program_studi' => $row[5],
                    'created_at'    => now(),
                    'updated_at'    => now(),
                ];
            }

            // Masukkan setiap 500 data agar tidak overload
            if (count($data) >= 500) {
                // insertOrIgnore akan skip data jika NIM sudah ada (mencegah error Duplicate Entry)
                DB::table('alumni')->insertOrIgnore($data);
                $data = [];
                $count += 500;
                $this->command->info("Telah mengimpor $count data...");
            }
        }

        // Masukkan sisa data
        if (count($data) > 0) {
            DB::table('alumni')->insertOrIgnore($data);
        }

        fclose($handle);
        $this->command->info("Selesai! Semua data berhasil diproses.");
    }
}
