<x-app-layout>
    <x-slot name="header">
        <h2 class="font-black text-2xl text-slate-800 leading-tight italic uppercase tracking-tighter">
            {{ __('Admin Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-[2.5rem] border border-slate-100 mb-8">
                <div class="p-10 flex flex-col md:flex-row items-center justify-between gap-6">
                    <div>
                        <h3 class="text-3xl font-black text-slate-900 mb-2">Halo, {{ Auth::user()->name }}! 👋</h3>
                        <p class="text-slate-500 font-medium">Sistem Pelacakan Alumni siap digunakan. Mari lengkapi data tracer hari ini.</p>
                    </div>
                    <a href="{{ route('admin.index') }}" class="bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black text-sm hover:bg-indigo-700 transition-all shadow-xl shadow-indigo-100 active:scale-95">
                        KELOLA DATA ALUMNI →
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-8">
                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm group hover:border-indigo-500 transition-all">
                    <div class="w-14 h-14 bg-indigo-50 text-indigo-600 rounded-2xl flex items-center justify-center text-2xl mb-6 group-hover:bg-indigo-600 group-hover:text-white transition-all">
                        🎓
                    </div>
                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Total Database</p>
                    <p class="text-3xl font-black text-slate-900">142.293 <span class="text-sm font-medium text-slate-400">Record</span></p>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm group hover:border-emerald-500 transition-all">
                    <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-2xl mb-6 group-hover:bg-emerald-600 group-hover:text-white transition-all">
                        📊
                    </div>
                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Status Tracer</p>
                    <p class="text-3xl font-black text-slate-900">Real-time <span class="text-sm font-medium text-emerald-500 italic">API Active</span></p>
                </div>

                <div class="bg-white p-8 rounded-[2.5rem] border border-slate-100 shadow-sm group hover:border-amber-500 transition-all">
                    <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-2xl mb-6 group-hover:bg-amber-600 group-hover:text-white transition-all">
                        ✨
                    </div>
                    <p class="text-xs font-black text-slate-400 uppercase tracking-widest mb-1">Tahun Lulus</p>
                    <p class="text-3xl font-black text-slate-900">2000 - 2025 <span class="text-sm font-medium text-slate-400">Periode</span></p>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
                <div class="bg-slate-900 p-10 rounded-[2.5rem] text-white shadow-2xl shadow-slate-200">
                    <h4 class="text-xl font-black mb-6 flex items-center gap-3">
                        <span class="w-2 h-8 bg-indigo-500 rounded-full"></span>
                        Panduan Cepat Admin
                    </h4>
                    <ul class="space-y-4 text-slate-400 text-sm">
                        <li class="flex items-start gap-3">
                            <span class="bg-indigo-500/20 text-indigo-400 w-6 h-6 rounded-lg flex items-center justify-center text-[10px] font-bold shrink-0">1</span>
                            Buka menu <strong class="text-white underline">Manajemen Alumni</strong> untuk melihat daftar lengkap.
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="bg-indigo-500/20 text-indigo-400 w-6 h-6 rounded-lg flex items-center justify-center text-[10px] font-bold shrink-0">2</span>
                            Gunakan fitur <strong class="text-white underline">Filter</strong> di pojok kanan atas untuk mencari NIM atau Nama.
                        </li>
                        <li class="flex items-start gap-3">
                            <span class="bg-indigo-500/20 text-indigo-400 w-6 h-6 rounded-lg flex items-center justify-center text-[10px] font-bold shrink-0">3</span>
                            Klik tombol <strong class="text-white underline">Lengkapi Data</strong> untuk mengisi 8 poin informasi pelacakan (Sosmed & Karir).
                        </li>
                    </ul>
                </div>

                <div class="bg-white p-10 rounded-[2.5rem] border border-slate-200 flex flex-col justify-center items-center text-center">
                    <div class="w-20 h-20 bg-slate-50 rounded-full flex items-center justify-center text-4xl mb-6">🚀</div>
                    <h4 class="text-xl font-black text-slate-800 mb-2">Ingin Melihat Tampilan Publik?</h4>
                    <p class="text-slate-500 text-sm mb-6">Cek hasil pencarian dan profil alumni yang dilihat oleh pengunjung umum.</p>
                    <a href="{{ route('alumni.index') }}" target="_blank" class="text-indigo-600 font-bold hover:underline">
                        Lihat Website Utama →
                    </a>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
