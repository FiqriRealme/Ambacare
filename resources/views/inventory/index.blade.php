<x-app-layout>

<div class="max-w-6xl mx-auto mt-10">

    <h2 class="text-3xl font-black text-[#2B3674] mb-6">
        Inventory Obat
    </h2>

    <a href="{{ route('obat.create') }}"
       class="bg-blue-600 text-white px-4 py-2 rounded-lg">
        + Tambah Obat
    </a>

    <table class="w-full mt-6 border">

        <thead>
            <tr class="bg-gray-100">
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Kadaluarsa</th>
            </tr>
        </thead>

        <tbody>
        @foreach($obats as $obat)

            <tr>
                <td>{{ $obat->kode_obat }}</td>
                <td>{{ $obat->nama_obat }}</td>
                <td>{{ $obat->kategori }}</td>
                <td>{{ $obat->stok }}</td>
                <td>{{ $obat->tgl_kadaluarsa }}</td>
            </tr>

        @endforeach
        </tbody>

    </table>

</div>

</x-app-layout>