<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;800&display=swap" rel="stylesheet">
    <title>Alumni Portal | UMM</title>
    <style>body { font-family: 'Plus Jakarta Sans', sans-serif; }</style>
</head>
<body class="bg-slate-50 text-slate-900">

    <nav class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-200">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-indigo-600 rounded-xl flex items-center justify-center text-white font-black shadow-lg shadow-indigo-200">UMM</div>
                <span class="font-bold text-xl tracking-tight">ALUMNI<span class="text-indigo-600">CORE</span></span>
            </div>
            <a href="/login" class="bg-slate-900 text-white px-6 py-2.5 rounded-xl text-sm font-bold hover:bg-slate-800 transition shadow-lg shadow-slate-200">Portal Admin</a>
        </div>
    </nav>

    <header class="relative pt-20 pb-32 bg-white overflow-hidden">
        <div class="absolute top-0 right-0 -translate-y-1/2 translate-x-1/4 w-[500px] h-[500px] bg-indigo-50 rounded-full blur-3xl opacity-50"></div>
        <div class="absolute bottom-0 left-0 translate-y-1/2 -translate-x-1/4 w-[400px] h-[400px] bg-blue-50 rounded-full blur-3xl opacity-50"></div>

        <div class="max-w-7xl mx-auto px-6 text-center relative z-10">
            <span class="inline-block px-4 py-1.5 bg-indigo-50 text-indigo-600 rounded-full text-xs font-bold mb-6 uppercase tracking-widest border border-indigo-100 italic">Sistem Verifikasi Alumni v3.0</span>
            <h1 class="text-5xl md:text-7xl font-black leading-tight mb-6 tracking-tight">Lacak & Validasi <br><span class="text-indigo-600">142K+</span> Data Alumni.</h1>
            <p class="text-slate-500 text-lg mb-12 max-w-2xl mx-auto leading-relaxed">Platform cerdas terintegrasi untuk verifikasi lulusan Universitas Muhammadiyah Malang dengan sinkronisasi PDDikti secara real-time.</p>

            <div class="max-w-3xl mx-auto">
                <form action="{{ route('alumni.index') }}#search-section" method="GET" class="flex p-2 bg-white border-2 border-slate-100 shadow-2xl shadow-indigo-100/50 rounded-3xl">
                    <input type="text" name="search" value="{{ $search }}"
                           placeholder="Cari NIM (contoh: 2023... atau ...299) atau Nama..."
                           class="flex-1 px-6 py-4 outline-none font-medium text-slate-700 placeholder:text-slate-400">
                    <button class="bg-indigo-600 text-white px-10 py-4 rounded-2xl font-bold hover:bg-indigo-700 transition-all hover:scale-[1.02] active:scale-95 shadow-lg shadow-indigo-200">Cari Sekarang</button>
                </form>
                <div class="mt-4 flex flex-wrap justify-center gap-4">
                    <span class="text-xs font-bold text-slate-400 uppercase tracking-widest">Pencarian Cepat:</span>
                    <a href="/?search=2023#search-section" class="text-xs font-bold text-indigo-500 hover:underline">Angkatan 2023</a>
                    <span class="text-slate-300">•</span>
                    <a href="/?search=Informatika#search-section" class="text-xs font-bold text-indigo-500 hover:underline">Prodi Informatika</a>
                </div>
            </div>
        </div>
    </header>

    <section class="max-w-7xl mx-auto px-6 -mt-16 relative z-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 flex items-center gap-6">
                <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-2xl">📊</div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Total Record</p>
                    <p class="text-2xl font-black text-slate-900">142.293</p>
                </div>
            </div>
            <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 flex items-center gap-6 border-t-4 border-t-indigo-500">
                <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl">⚡</div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Status Verifikasi</p>
                    <p class="text-2xl font-black text-indigo-600">Real-time API</p>
                </div>
            </div>
            <div class="bg-white p-8 rounded-[2rem] border border-slate-100 shadow-xl shadow-slate-200/50 flex items-center gap-6">
                <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl">🎓</div>
                <div>
                    <p class="text-xs font-bold text-slate-400 uppercase tracking-widest">Angkatan Aktif</p>
                    <p class="text-2xl font-black text-slate-900">2000 - 2025</p>
                </div>
            </div>
        </div>
    </section>

    <section id="search-section" class="max-w-7xl mx-auto px-6 py-24">
        <div class="flex flex-col md:flex-row justify-between items-end mb-10 gap-4">
            <div>
                <h2 class="text-3xl font-black text-slate-900 mb-2">Pusat Data Alumni</h2>
                @if($search)
                    <p class="text-slate-500">Menampilkan hasil untuk: <span class="text-indigo-600 font-bold italic">"{{ $search }}"</span></p>
                @else
                    <p class="text-slate-500">Daftar alumni terbaru yang tercatat dalam sistem.</p>
                @endif
            </div>
            @if($search)
                <a href="{{ route('alumni.index') }}" class="text-sm font-bold text-slate-400 hover:text-red-500 transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    Bersihkan Pencarian
                </a>
            @endif
        </div>

        <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-slate-50/50 border-b border-slate-100 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">
                            <th class="px-8 py-6">Identitas Alumni</th>
                            <th class="px-8 py-6">Program Studi & Fakultas</th>
                            <th class="px-8 py-6">Status Sistem</th>
                            <th class="px-8 py-6 text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-50">
                        @forelse($alumni as $item)
                        <tr class="hover:bg-indigo-50/30 transition-all group">
                            <td class="px-8 py-6">
                                <div class="flex items-center gap-4">
                                    <div class="w-12 h-12 bg-white border border-slate-200 rounded-2xl flex items-center justify-center font-bold text-indigo-600 shadow-sm group-hover:bg-indigo-600 group-hover:text-white transition-all group-hover:rotate-6">
                                        {{ substr($item->nama_lulusan, 0, 1) }}
                                    </div>
                                    <div>
                                        <p class="font-bold text-slate-900 uppercase tracking-tight group-hover:text-indigo-600 transition-colors">{{ $item->nama_lulusan }}</p>
                                        <p class="text-xs text-slate-400 font-mono tracking-tighter">{{ $item->nim }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-8 py-6">
                                <p class="text-sm font-semibold text-slate-700">{{ $item->program_studi }}</p>
                                <p class="text-[10px] text-slate-400 font-bold uppercase tracking-wider">{{ $item->fakultas }}</p>
                            </td>
                            <td class="px-8 py-6">
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-[10px] font-black uppercase tracking-widest border border-emerald-100">
                                    <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                    Terdaftar
                                </span>
                            </td>
                            <td class="px-8 py-6 text-right">
                                <a href="{{ route('alumni.show', $item->nim) }}" class="inline-block bg-slate-900 text-white px-6 py-2.5 rounded-xl text-xs font-black hover:bg-indigo-600 transition-all hover:shadow-lg hover:shadow-indigo-200 active:scale-95">Detail Profil</a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="4" class="p-32 text-center">
                                <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center mx-auto mb-6 text-3xl">🔍</div>
                                <h3 class="text-xl font-bold text-slate-900 mb-2">Tidak ada hasil ditemukan</h3>
                                <p class="text-slate-400 max-w-xs mx-auto text-sm">Coba gunakan kata kunci lain atau periksa kembali penulisan NIM/Nama alumni.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="p-8 bg-slate-50/50 border-t border-slate-100">
                {{ $alumni->appends(['search' => $search])->links() }}
            </div>
        </div>
    </section>

    <footer class="bg-white border-t border-slate-200 py-12">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <p class="text-sm font-bold text-slate-400 uppercase tracking-widest mb-4">Universitas Muhammadiyah Malang</p>
            <p class="text-xs text-slate-300">Sistem Pelacakan Alumni © 2026 • Rekayasa Kebutuhan Daily Project</p>
        </div>
    </footer>

</body>
</html>
