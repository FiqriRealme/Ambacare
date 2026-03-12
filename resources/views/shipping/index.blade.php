<x-app-layout>
    <div class="p-8">
        {{-- Notifikasi Sukses --}}
        @if (session('success'))
            <div class="mb-6 p-4 bg-green-50 border-l-4 border-green-500 text-green-700 rounded-xl shadow-sm">
                <p class="font-bold">✨ Berhasil!</p>
                <p class="text-sm">{{ session('success') }}</p>
            </div>
        @endif

        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-black text-[#2B3674]">Shipping Management</h2>
            <a href="{{ route('shipping.create') }}" class="bg-blue-600 text-white px-6 py-3 rounded-xl font-bold text-sm shadow-lg hover:bg-blue-700 transition-all">
                + BUAT PENGIRIMAN BARU
            </a>
        </div>

        {{-- Tabel Log Pengiriman --}}
        <div class="bg-white rounded-[2.5rem] p-8 shadow-sm border border-gray-100">
            <h3 class="text-xl font-bold text-[#2B3674] mb-6">Log Pengiriman Terkini</h3>
            <table class="w-full text-left">
                <thead>
                    <tr class="text-[10px] font-black uppercase tracking-widest text-slate-400 border-b border-gray-100">
                        <th class="pb-4 px-4">Tracking ID</th>
                        <th class="pb-4">Destination</th>
                        <th class="pb-4">Status</th>
                        <th class="pb-4">Date</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($shippings as $ship)
                    <tr class="border-b border-gray-50 hover:bg-gray-50 transition-all">
                        <td class="py-5 px-4 font-bold text-[#2B3674]">{{ $ship->tracking_id }}</td>
                        <td class="py-5 font-bold text-slate-500">{{ $ship->destination }}</td>
                        <td class="py-5">
                            <span class="px-3 py-1 rounded-full text-[10px] font-black 
                                {{ $ship->status == 'DELIVERED' ? 'bg-green-100 text-green-600' : 'bg-blue-100 text-blue-600' }}">
                                {{ $ship->status }}
                            </span>
                        </td>
                        <td class="py-5 font-bold text-slate-400 text-sm">{{ $ship->date }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-app-layout>

@if (session('success'))
    <div style="padding: 20px; background: #d4edda; color: #155724; border-radius: 10px; margin-bottom: 20px;">
        ✨ {{ session('success') }}
    </div>
@endif