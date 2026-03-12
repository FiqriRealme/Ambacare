<x-app-layout>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-8">
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-white flex items-center gap-5 transition-all hover:scale-105">
            <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-2xl">💊</div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Total Medicines</p>
                <h4 class="text-2xl font-black text-[#2B3674]">{{ $totalObat }}</h4>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-white flex items-center gap-5 transition-all hover:scale-105">
            <div class="w-14 h-14 bg-orange-50 rounded-2xl flex items-center justify-center text-2xl">⚠️</div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Low Stock</p>
                <h4 class="text-2xl font-black text-[#2B3674]">{{ $stokKritis }}</h4>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-white flex items-center gap-5 transition-all hover:scale-105">
            <div class="w-14 h-14 bg-purple-50 rounded-2xl flex items-center justify-center text-2xl">⌛</div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Expired Soon</p>
                <h4 class="text-2xl font-black text-[#2B3674]">{{ $obatExpired }}</h4>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-white flex items-center gap-5 transition-all hover:scale-105">
            <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-2xl">✅</div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">System Status</p>
                <h4 class="text-lg font-black text-green-500 uppercase">Optimal</h4>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-white p-8">
        <div class="flex justify-between items-center mb-8">
            <h3 class="text-xl font-black text-[#2B3674]">Inventory List</h3>
            <a href="/obat" class="px-5 py-2 bg-[#F4F7FE] text-blue-600 rounded-xl text-[10px] font-black uppercase tracking-widest hover:bg-blue-600 hover:text-white transition-all">Lihat Semua</a>
        </div>

        <table class="w-full text-left">
            <thead>
                <tr class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em] border-b border-gray-50">
                    <th class="pb-6 px-4">Medicine Name</th>
                    <th class="pb-6 px-4">Category</th>
                    <th class="pb-6 px-4 text-center">Stock</th>
                    <th class="pb-6 px-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                @foreach($recentObats as $item)
                <tr class="group hover:bg-[#F4F7FE]/50 transition-all">
                    <td class="py-6 px-4 font-bold text-[#2B3674] text-sm group-hover:text-blue-600 uppercase">{{ $item->nama_obat }}</td>
                    <td class="py-6 px-4 text-[10px] font-semibold text-gray-400 uppercase tracking-widest">{{ $item->kategori }}</td>
                    <td class="py-6 px-4 text-center font-black text-[#2B3674]">{{ $item->stok }}</td>
                    <td class="py-6 px-4 text-right">
                        <button class="text-[10px] font-black text-slate-300 uppercase hover:text-blue-600 transition-colors">Detail</button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</x-app-layout>