<x-app-layout>
    <div class="max-w-4xl mx-auto mt-10">
        <div class="mb-8">
            <a href="{{ route('obat.index') }}" class="text-blue-600 font-bold text-sm">← Batal Edit</a>
            <h2 class="text-3xl font-black text-[#2B3674] mt-4">Edit Data: {{ $obat->nama_obat }}</h2>
        </div>

        <div class="bg-white rounded-[2.5rem] shadow-sm border border-white p-10">
            @if ($errors->any())
                <div class="mb-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-xl">
                    <p class="font-bold uppercase text-xs tracking-widest mb-2">Terjadi Kesalahan:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('obat.update', $obat->id) }}" method="POST">
                @csrf 
                @method('PATCH')
                
                <div class="grid grid-cols-1 gap-8">
                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Kode Obat</label>
                        <input type="text" name="kode_obat" value="{{ old('kode_obat', $obat->kode_obat) }}" required
                               placeholder="Contoh: AMBA-001"
                               class="w-full mt-2 px-6 py-4 bg-[#F4F7FE] border-none rounded-2xl focus:ring-4 focus:ring-blue-100 transition-all font-bold text-[#2B3674]">
                    </div>

                    <div>
                        <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Nama Obat</label>
                        <input type="text" name="nama_obat" value="{{ old('nama_obat', $obat->nama_obat) }}" required
                               class="w-full mt-2 px-6 py-4 bg-[#F4F7FE] border-none rounded-2xl focus:ring-4 focus:ring-blue-100 transition-all font-bold text-[#2B3674]">
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Kategori</label>
                            <select name="kategori" required class="w-full mt-2 px-6 py-4 bg-[#F4F7FE] border-none rounded-2xl focus:ring-4 focus:ring-blue-100 font-bold text-[#2B3674]">
                                @php
                                    $categories = ['Analgetik', 'Antibiotik', 'Obat Batuk', 'Suplemen', 'Obat Lambung', 'Antihistamin'];
                                @endphp
                                @foreach($categories as $cat)
                                    <option value="{{ $cat }}" {{ (old('kategori', $obat->kategori) == $cat) ? 'selected' : '' }}>
                                        {{ $cat }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div>
                            <label class="text-[10px] font-black uppercase tracking-widest text-slate-400 ml-2">Jumlah Stok</label>
                            <input type="number" name="stok" value="{{ old('stok', $obat->stok) }}" required min="0"
                                   class="w-full mt-2 px-6 py-4 bg-[#F4F7FE] border-none rounded-2xl focus:ring-4 focus:ring-blue-100 font-bold text-[#2B3674]">
                        </div>
                    </div>
                </div>

                <button type="submit" class="w-full mt-10 py-4 bg-amber-500 text-white rounded-2xl font-black uppercase tracking-[0.2em] shadow-xl shadow-amber-100 hover:bg-amber-600 transition-all">
                    Update Data Obat
                </button>
            </form>
        </div>
    </div>
</x-app-layout>