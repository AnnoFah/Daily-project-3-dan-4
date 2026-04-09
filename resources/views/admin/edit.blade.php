<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-4">
            <a href="{{ route('admin.index') }}" class="p-2 bg-white rounded-xl shadow-sm hover:bg-slate-50 transition">
                <svg class="w-5 h-5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
            </a>
            <h2 class="font-black text-2xl text-slate-800 leading-tight italic uppercase tracking-tighter">
                {{ __('Update Tracer Study') }}
            </h2>
        </div>
    </x-slot>

    <div class="py-12 bg-slate-50 min-h-screen">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8">

            <form action="{{ route('admin.update', $alumni->nim) }}" method="POST" class="bg-white p-10 md:p-14 rounded-[3rem] shadow-xl shadow-slate-200/50 border border-slate-100">
                @csrf

                <div class="mb-12 flex items-center gap-6 p-8 bg-indigo-600 rounded-[2rem] text-white shadow-lg shadow-indigo-100">
                    <div class="w-16 h-16 bg-white/20 rounded-2xl flex items-center justify-center text-3xl font-black border border-white/30">
                        {{ substr($alumni->nama_lulusan, 0, 1) }}
                    </div>
                    <div>
                        <h3 class="text-2xl font-black uppercase leading-none mb-2">{{ $alumni->nama_lulusan }}</h3>
                        <p class="text-indigo-100 font-mono text-sm tracking-widest">{{ $alumni->nim }} | {{ $alumni->program_studi }}</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-12">

                    <div class="space-y-6">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center text-sm font-bold">01</span>
                            <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">Akun Sosial Media</h4>
                        </div>

                        <div class="space-y-4">
                            <div class="relative">
                                <label class="block text-[10px] font-black text-slate-400 mb-1 ml-1">LINKEDIN</label>
                                <input type="text" name="linkedin" value="{{ $alumni->detail->linkedin ?? '' }}" placeholder="linkedin.com/in/username" class="w-full rounded-2xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            </div>
                            <div class="relative">
                                <label class="block text-[10px] font-black text-slate-400 mb-1 ml-1">INSTAGRAM</label>
                                <input type="text" name="instagram" value="{{ $alumni->detail->instagram ?? '' }}" placeholder="@username_ig" class="w-full rounded-2xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            </div>
                            <div class="relative">
                                <label class="block text-[10px] font-black text-slate-400 mb-1 ml-1">FACEBOOK</label>
                                <input type="text" name="facebook" value="{{ $alumni->detail->facebook ?? '' }}" placeholder="Nama Profil Facebook" class="w-full rounded-2xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            </div>
                            <div class="relative">
                                <label class="block text-[10px] font-black text-slate-400 mb-1 ml-1">TIKTOK</label>
                                <input type="text" name="tiktok" value="{{ $alumni->detail->tiktok ?? '' }}" placeholder="@username_tiktok" class="w-full rounded-2xl border-slate-200 focus:border-indigo-500 focus:ring-indigo-500 text-sm">
                            </div>
                        </div>
                    </div>

                    <div class="space-y-6">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center text-sm font-bold">02</span>
                            <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">Kontak & Status</h4>
                        </div>

                        <div class="space-y-4">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 mb-1 ml-1">EMAIL PERSONAL</label>
                                <input type="email" name="email" value="{{ $alumni->detail->email ?? '' }}" placeholder="alumni@email.com" class="w-full rounded-2xl border-slate-200 text-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 mb-1 ml-1">NOMOR WHATSAPP</label>
                                <input type="text" name="no_hp" value="{{ $alumni->detail->no_hp ?? '' }}" placeholder="0812xxxx" class="w-full rounded-2xl border-slate-200 text-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 mb-1 ml-1 uppercase">Jenis Instansi Pekerjaan</label>
                                <select name="jenis_instansi" class="w-full rounded-2xl border-slate-200 text-sm font-bold text-slate-700">
                                    <option value="Swasta" {{ ($alumni->detail->jenis_instansi ?? '') == 'Swasta' ? 'selected' : '' }}>PERUSAHAAN SWASTA</option>
                                    <option value="PNS" {{ ($alumni->detail->jenis_instansi ?? '') == 'PNS' ? 'selected' : '' }}>PNS / ASN</option>
                                    <option value="Wirausaha" {{ ($alumni->detail->jenis_instansi ?? '') == 'Wirausaha' ? 'selected' : '' }}>WIRAUSAHA / MANDIRI</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="md:col-span-2 space-y-6 pt-6 border-t border-slate-100">
                        <div class="flex items-center gap-3 mb-2">
                            <span class="w-8 h-8 bg-indigo-50 text-indigo-600 rounded-lg flex items-center justify-center text-sm font-bold">03</span>
                            <h4 class="text-xs font-black text-slate-400 uppercase tracking-widest">Detail Karir Profesional</h4>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 mb-1 ml-1 uppercase">Tempat Bekerja / Perusahaan</label>
                                <input type="text" name="tempat_kerja" value="{{ $alumni->detail->tempat_kerja ?? '' }}" placeholder="Nama Instansi/Kantor" class="w-full rounded-2xl border-slate-200 text-sm">
                            </div>
                            <div>
                                <label class="block text-[10px] font-black text-slate-400 mb-1 ml-1 uppercase">Posisi / Jabatan</label>
                                <input type="text" name="posisi" value="{{ $alumni->detail->posisi ?? '' }}" placeholder="Contoh: Manager / Developer" class="w-full rounded-2xl border-slate-200 text-sm">
                            </div>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 mb-1 ml-1 uppercase">Alamat Kantor Lengkap</label>
                            <textarea name="alamat_kerja" rows="2" placeholder="Jl. Raya Nomor..." class="w-full rounded-2xl border-slate-200 text-sm">{{ $alumni->detail->alamat_kerja ?? '' }}</textarea>
                        </div>

                        <div>
                            <label class="block text-[10px] font-black text-slate-400 mb-1 ml-1 uppercase">Sosial Media / Website Tempat Kerja</label>
                            <input type="text" name="sosmed_kerja" value="{{ $alumni->detail->sosmed_kerja ?? '' }}" placeholder="IG Kantor atau Website Perusahaan" class="w-full rounded-2xl border-slate-200 text-sm">
                        </div>
                    </div>
                </div>

                <div class="mt-14 flex flex-col md:flex-row gap-4">
                    <button type="submit" class="flex-1 bg-indigo-600 text-white px-8 py-4 rounded-2xl font-black shadow-xl shadow-indigo-100 hover:bg-indigo-700 transition-all active:scale-95 text-center">
                        SIMPAN DATA PELACAKAN
                    </button>
                    <a href="{{ route('admin.index') }}" class="px-8 py-4 bg-slate-100 text-slate-500 rounded-2xl font-bold hover:bg-slate-200 transition-all text-center">
                        BATAL
                    </a>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
