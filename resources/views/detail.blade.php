<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <title>Profil | {{ $alumni->nama_lulusan }}</title>
</head>
<body class="bg-slate-50 p-6 md:p-12">
    <div class="max-w-5xl mx-auto">
        <a href="{{ route('alumni.index') }}" class="inline-block mb-8 font-bold text-slate-400 hover:text-indigo-600 transition">← KEMBALI KE PENCARIAN</a>

        <div class="flex flex-col md:flex-row gap-8">
            <div class="w-full md:w-1/3 space-y-6">
                <div class="bg-indigo-600 p-8 rounded-[2.5rem] text-white shadow-2xl shadow-indigo-200">
                    <div class="w-20 h-20 bg-white/20 rounded-2xl flex items-center justify-center text-3xl font-black mb-6">
                        {{ substr($alumni->nama_lulusan, 0, 1) }}
                    </div>
                    <h1 class="text-2xl font-black mb-1 uppercase leading-tight">{{ $alumni->nama_lulusan }}</h1>
                    <p class="text-indigo-200 font-mono text-sm">{{ $alumni->nim }}</p>
                </div>

                <div class="bg-white p-6 rounded-[2rem] border border-slate-200 shadow-sm">
                    <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-4">Status Verifikasi</p>
                    @if($apiData)
                        <div class="flex items-center gap-3 p-4 bg-green-50 rounded-2xl border border-green-100">
                            <div class="w-3 h-3 bg-green-500 rounded-full animate-pulse"></div>
                            <span class="text-green-700 font-bold text-sm uppercase">Tervalidasi PDDikti</span>
                        </div>
                    @else
                        <div class="flex items-center gap-3 p-4 bg-amber-50 rounded-2xl border border-amber-100">
                            <div class="w-3 h-3 bg-amber-500 rounded-full"></div>
                            <span class="text-amber-700 font-bold text-sm uppercase">Data Lokal</span>
                        </div>
                    @endif
                </div>
            </div>

            <div class="flex-1 space-y-6">
                <div class="bg-white p-10 rounded-[2.5rem] border border-slate-200 shadow-sm">
                    <h2 class="text-xl font-black mb-8 border-b pb-4 border-slate-100 italic">Informasi Akademik</h2>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Program Studi</p>
                            <p class="font-bold text-slate-800 text-lg">{{ $alumni->program_studi }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Fakultas</p>
                            <p class="font-bold text-slate-800 text-lg">{{ $alumni->fakultas }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Tahun Masuk</p>
                            <p class="font-bold text-slate-800 text-lg">{{ $alumni->tahun_masuk }}</p>
                        </div>
                        <div>
                            <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-1">Tanggal Lulus</p>
                            <p class="font-bold text-slate-800 text-lg">{{ $alumni->tanggal_lulus }}</p>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-900 p-8 rounded-[2.5rem] text-white flex justify-between items-center">
                    <div>
                        <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Institusi</p>
                        <p class="font-bold text-lg">Univ. Muhammadiyah Malang</p>
                    </div>
                    <button onclick="window.print()" class="bg-white/10 hover:bg-white/20 px-6 py-3 rounded-xl transition font-bold text-sm">
                        🖨️ Cetak Profil
                    </button>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
