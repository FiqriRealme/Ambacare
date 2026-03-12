<x-app-layout>
<div class="max-w-4xl mx-auto mt-10">

    {{-- HEADER --}}
    <div class="mb-8">
        <a href="{{ route('obat.index') }}" class="text-blue-600 font-bold text-sm">
            ← Kembali ke Inventory
        </a>

        <h2 class="text-3xl font-black text-[#2B3674] mt-4">
            Tambah Stok AmbaCare
        </h2>
    </div>

    {{-- ERROR VALIDATION --}}
    @if ($errors->any())
    <div class="mb-6 p-4 bg-red-50 border border-red-200 rounded-xl text-red-700">
        <b>Terjadi kesalahan:</b>
        <ul class="list-disc list-inside text-sm mt-2">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    {{-- FORM --}}
    <div class="bg-white rounded-[2rem] shadow-sm border p-10">

        <form action="{{ route('obat.store') }}" method="POST">
            @csrf

            <div class="grid gap-6">

                {{-- KODE OBAT --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase">
                        Kode Obat
                    </label>

                    <input
                        type="text"
                        name="kode_obat"
                        value="{{ old('kode_obat') }}"
                        required
                        placeholder="Contoh: AMBA-001"
                        class="w-full mt-2 px-5 py-3 bg-gray-100 rounded-xl focus:ring-2 focus:ring-blue-200"
                    >
                </div>

                {{-- NAMA OBAT --}}
                <div>
                    <label class="text-xs font-bold text-gray-500 uppercase">
                        Nama Obat
                    </label>

                    <input
                        type="text"
                        name="nama_obat"
                        value="{{ old('nama_obat') }}"
                        required
                        placeholder="Contoh: Paracetamol 500mg"
                        class="w-full mt-2 px-5 py-3 bg-gray-100 rounded-xl focus:ring-2 focus:ring-blue-200"
                    >
                </div>

                {{-- ROW --}}
                <div class="grid md:grid-cols-3 gap-6">

                    {{-- KATEGORI --}}
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase">
                            Kategori
                        </label>

                        <select
                            name="kategori"
                            required
                            class="w-full mt-2 px-5 py-3 bg-gray-100 rounded-xl focus:ring-2 focus:ring-blue-200"
                        >
                            <option value="">Pilih Kategori</option>
                            <option value="Analgetik">Analgetik</option>
                            <option value="Antibiotik">Antibiotik</option>
                            <option value="Obat Batuk">Obat Batuk</option>
                            <option value="Suplemen">Suplemen</option>
                        </select>
                    </div>

                    {{-- STOK --}}
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase">
                            Jumlah Stok
                        </label>

                        <input
                            type="number"
                            name="stok"
                            value="{{ old('stok',0) }}"
                            min="0"
                            required
                            class="w-full mt-2 px-5 py-3 bg-gray-100 rounded-xl focus:ring-2 focus:ring-blue-200"
                        >
                    </div>

                    {{-- TANGGAL EXPIRED --}}
                    <div>
                        <label class="text-xs font-bold text-gray-500 uppercase">
                            Tanggal Kadaluarsa
                        </label>

                        <input
                            type="date"
                            name="tgl_kadaluarsa"
                            value="{{ old('tgl_kadaluarsa') }}"
                            required
                            min="{{ date('Y-m-d') }}"
                            class="w-full mt-2 px-5 py-3 bg-gray-100 rounded-xl focus:ring-2 focus:ring-red-200"
                        >

                        <p class="text-xs text-gray-400 mt-1">
                            Pilih tanggal kadaluarsa obat
                        </p>
                    </div>

                </div>

                {{-- BUTTON --}}
                <button
                    type="submit"
                    class="mt-6 bg-blue-600 hover:bg-blue-700 text-white font-bold py-3 rounded-xl transition"
                >
                    Simpan ke Gudang
                </button>

            </div>

        </form>

    </div>

</div>
</x-app-layout>