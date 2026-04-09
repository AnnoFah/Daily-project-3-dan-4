    <x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col md:flex-row justify-between items-center gap-4">
            <h2 class="font-black text-2xl text-slate-800 leading-tight italic uppercase tracking-tighter">
                {{ __('Database Management Alumni') }}
            </h2>

            <form action="{{ route('admin.index') }}" method="GET" class="w-full md:w-auto">
                <div class="relative flex items-center">
                    <input type="text" name="search" value="{{ $search }}"
                        placeholder="Cari Nama atau NIM..."
                        class="w-full md:w-80 rounded-2xl border-slate-200 text-sm focus:border-indigo-500 focus:ring-indigo-500 shadow-sm pl-10">
                    <div class="absolute left-3 text-slate-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path></svg>
                    </div>
                    <button type="submit" class="hidden">Cari</button>
                </div>
            </form>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-6 p-4 bg-emerald-50 border border-emerald-200 text-emerald-700 rounded-2xl flex items-center gap-3 animate-bounce">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path></svg>
                    <span class="font-bold text-sm">{{ session('success') }}</span>
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-xl shadow-slate-200/50 sm:rounded-[2.5rem] border border-slate-100">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-slate-50/50 border-b border-slate-100">
                                <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Data Mahasiswa</th>
                                <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Program Studi</th>
                                <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em]">Status Tracer</th>
                                <th class="px-8 py-5 text-[11px] font-black text-slate-400 uppercase tracking-[0.2em] text-right">Manajemen</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-slate-50">
                            @forelse($alumni as $item)
                            <tr class="hover:bg-indigo-50/30 transition-all group">
                                <td class="px-8 py-6">
                                    <div class="flex items-center gap-4">
                                        <div class="w-10 h-10 bg-slate-100 rounded-xl flex items-center justify-center font-bold text-slate-500 group-hover:bg-indigo-600 group-hover:text-white transition-colors">
                                            {{ substr($item->nama_lulusan, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="font-bold text-slate-900 uppercase tracking-tight">{{ $item->nama_lulusan }}</p>
                                            <p class="text-xs text-slate-400 font-mono">{{ $item->nim }}</p>
                                        </div>
                                    </div>
                                </td>
                                <td class="px-8 py-6">
                                    <p class="text-sm font-semibold text-slate-700">{{ $item->program_studi }}</p>
                                    <p class="text-[10px] text-slate-400 font-bold uppercase">{{ $item->fakultas }}</p>
                                </td>
                                <td class="px-8 py-6">
                                    @if($item->detail)
                                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-emerald-50 text-emerald-600 rounded-full text-[10px] font-black uppercase border border-emerald-100">
                                            <span class="w-1 h-1 bg-emerald-500 rounded-full"></span>
                                            Data Lengkap
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-1 px-3 py-1 bg-slate-50 text-slate-400 rounded-full text-[10px] font-black uppercase border border-slate-100">
                                            Belum Terisi
                                        </span>
                                    @endif
                                </td>
                                <td class="px-8 py-6 text-right">
                                    <a href="{{ route('admin.edit', $item->nim) }}"
                                       class="inline-flex items-center gap-2 bg-slate-900 text-white px-4 py-2 rounded-xl text-xs font-black hover:bg-indigo-600 transition-all active:scale-95 shadow-lg shadow-slate-200 hover:shadow-indigo-100">
                                        <span>Lengkapi Data</span>
                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="p-20 text-center">
                                    <div class="text-4xl mb-4">🔍</div>
                                    <p class="text-slate-400 font-bold">Tidak ada alumni yang ditemukan dengan NIM/Nama tersebut.</p>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                <div class="p-8 bg-slate-50/30 border-t border-slate-50">
                    {{ $alumni->appends(['search' => $search])->links() }}
                </div>
            </div>

            <div class="mt-8 text-center">
                <p class="text-xs text-slate-400 font-bold uppercase tracking-widest">Total Record Terindeks: 142.293 Alumni</p>
            </div>
        </div>
    </div>
</x-app-layout>
