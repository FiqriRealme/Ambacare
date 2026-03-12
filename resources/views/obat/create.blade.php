<x-app-layout>
    <div class="max-w-4xl mx-auto mt-10">
        <div class="mb-8">
            <a href="{{ route('obat.index') }}" class="text-blue-600 font-bold text-sm">← Kembali ke Inventory</a>
            <h2 class="text-3xl font-black text-[#2B3674] mt-4">Tambah Stok AmbaCare</h2>
            
            {{-- BLOK NOTIFIKASI --}}
            @if (session('success'))
                <div class="mt-4 p-4 text-sm text-green-800 rounded-2xl bg-green-50 border border-green-200 font-bold shadow-sm animate-bounce">
                    ✨ {{ session('success') }}
                </div>
            @endif

            @if (session('error') || $errors->any())
                <div class="mt-4 p-4 text-sm text-red-800 rounded-2xl bg-red-50 border border-red-200 font-bold shadow-sm">
                    ⚠️ {{ session('error') ?? 'Ada kesalahan pada input. Periksa kembali data Anda.' }}
                    @if($errors->any())
                        <ul class="mt-2 list-disc list-inside text-xs">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endif
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-white p-10">
            <form action="{{ route('obat.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 gap-8">
                    
                    {{-- KODE OBAT --}}
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Kode Obat</label>
                        <input type="text"
                               name="kode_obat"
                               value="{{ old('kode_obat') }}"
                               required
                               placeholder="Contoh: AMBA-001"
                               class="w-full mt-2 px-6 py-4 bg-[#F4F7FE] border-none rounded-2xl focus:ring-4 focus:ring-blue-100 transition-all font-bold text-[#2B3674]">
                    </div>

                    {{-- NAMA OBAT --}}
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Nama Obat</label>
                        <input type="text"
                               name="nama_obat"
                               value="{{ old('nama_obat') }}"
                               required
                               placeholder="Contoh: Paracetamol 500mg"
                               class="w-full mt-2 px-6 py-4 bg-[#F4F7FE] border-none rounded-2xl focus:ring-4 focus:ring-blue-100 transition-all font-bold text-[#2B3674]">
                    </div>

                    {{-- BARIS DATA --}}
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                        {{-- KATEGORI --}}
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Kategori</label>
                            <select name="kategori"
                                    required
                                    class="w-full mt-2 px-6 py-4 bg-[#F4F7FE] border-none rounded-2xl focus:ring-4 focus:ring-blue-100 transition-all font-bold text-[#2B3674]">
                                <option value="">-- Pilih Kategori --</option>
                                <option value="Analgetik" {{ old('kategori') == 'Analgetik' ? 'selected' : '' }}>Analgetik</option>
                                <option value="Antibiotik" {{ old('kategori') == 'Antibiotik' ? 'selected' : '' }}>Antibiotik</option>
                                <option value="Obat Batuk" {{ old('kategori') == 'Obat Batuk' ? 'selected' : '' }}>Obat Batuk</option>
                                <option value="Suplemen" {{ old('kategori') == 'Suplemen' ? 'selected' : '' }}>Suplemen</option>
                            </select>
                        </div>

                        {{-- STOK --}}
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Jumlah Stok</label>
                            <input type="number"
                                   name="stok"
                                   value="{{ old('stok',0) }}"
                                   required
                                   min="0"
                                   placeholder="0"
                                   class="w-full mt-2 px-6 py-4 bg-[#F4F7FE] border-none rounded-2xl focus:ring-4 focus:ring-blue-100 transition-all font-bold text-[#2B3674]">
                        </div>

                        {{-- TANGGAL KADALUARSA (UPGRADE) --}}
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">
                                Tanggal Kadaluarsa
                            </label>

                            <input
                                type="date"
                                name="tgl_kadaluarsa"
                                value="{{ old('tgl_kadaluarsa') }}"
                                required
                                min="{{ date('Y-m-d') }}"
                                class="w-full mt-2 px-6 py-4 bg-[#F4F7FE] border-none rounded-2xl focus:ring-4 focus:ring-red-100 transition-all font-bold text-[#2B3674]"
                            >

                            <p class="text-xs text-gray-400 mt-2">
                                Pilih tanggal kadaluarsa obat.
                            </p>
                        </div>

                    </div>
                </div>

                {{-- BUTTON --}}
                <button
                    type="submit"
                    class="w-full mt-10 py-4 bg-blue-600 text-white rounded-2xl font-black uppercase tracking-[0.2em] shadow-xl shadow-blue-200 hover:bg-blue-700 transition-all">
                    Simpan ke Gudang
                </button>

            </form>
        </div>
    </div>
</x-app-layout>