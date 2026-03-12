<x-app-layout>
    <div class="flex justify-between items-center mb-8 mt-4 px-2">
        <div>
            <h2 class="text-3xl font-black text-[#2B3674]">Shipping Management</h2>
            <p class="text-gray-400 font-medium">Lacak dan kelola pengiriman stok AmbaCare</p>
        </div>
        <button class="px-8 py-3 bg-blue-600 text-white rounded-2xl text-xs font-black uppercase tracking-widest hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all">
            + Buat Pengiriman Baru
        </button>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-white flex items-center gap-5 transition-all hover:scale-105">
            <div class="w-14 h-14 bg-blue-50 rounded-2xl flex items-center justify-center text-2xl">🚚</div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">In Transit</p>
                <h4 class="text-2xl font-black text-[#2B3674]">12 <span class="text-xs font-medium text-slate-400">Paket</span></h4>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-white flex items-center gap-5 transition-all hover:scale-105">
            <div class="w-14 h-14 bg-green-50 rounded-2xl flex items-center justify-center text-2xl">📦</div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Delivered</p>
                <h4 class="text-2xl font-black text-[#2B3674]">145 <span class="text-xs font-medium text-slate-400">Selesai</span></h4>
            </div>
        </div>

        <div class="bg-white p-6 rounded-[2rem] shadow-sm border border-white flex items-center gap-5 transition-all hover:scale-105">
            <div class="w-14 h-14 bg-red-50 rounded-2xl flex items-center justify-center text-2xl">❗</div>
            <div>
                <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest">Delayed</p>
                <h4 class="text-2xl font-black text-[#2B3674]">2 <span class="text-xs font-medium text-slate-400">Kendala</span></h4>
            </div>
        </div>
    </div>

    <div class="bg-white rounded-[2.5rem] shadow-sm border border-white overflow-hidden p-8">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center mb-8 gap-4">
            <h3 class="text-xl font-black text-[#2B3674]">Log Pengiriman Terkini</h3>
            
            <div class="relative w-full md:w-72">
                <input type="text" placeholder="Cari Resi atau Penerima..." 
                       class="w-full pl-10 pr-4 py-2 bg-[#F4F7FE] border-none rounded-xl text-sm focus:ring-2 focus:ring-blue-500 transition-all">
                <span class="absolute left-3 top-2.5 text-gray-400">🔍</span>
            </div>
        </div>
        
        <table class="w-full text-left">
            <thead>
                <tr class="text-gray-400 text-[10px] font-black uppercase tracking-[0.2em] border-b border-gray-50">
                    <th class="pb-6 px-4">Tracking ID</th>
                    <th class="pb-6 px-4">Destination</th>
                    <th class="pb-6 px-4 text-center">Status</th>
                    <th class="pb-6 px-4 text-center">Date</th>
                    <th class="pb-6 px-4 text-right">Action</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-50">
                <tr class="group hover:bg-[#F4F7FE]/50 transition-all">
                    <td class="py-6 px-4">
                        <div class="font-bold text-[#2B3674] text-sm group-hover:text-blue-600">#ABC-99012</div>
                    </td>
                    <td class="py-6 px-4">
                        <span class="text-xs font-semibold text-gray-400 uppercase tracking-wider">RS. Permata Ibu</span>
                    </td>
                    <td class="py-6 px-4 text-center">
                        <span class="px-3 py-1 bg-blue-50 text-blue-500 text-[9px] font-black rounded-full uppercase tracking-tighter">On Delivery</span>
                    </td>
                    <td class="py-6 px-4 text-center text-xs font-bold text-slate-500">
                        11 Mar 2026
                    </td>
                    <td class="py-6 px-4 text-right">
                        <div class="flex justify-end gap-2">
                            <button class="p-2 bg-[#F4F7FE] text-blue-600 rounded-xl hover:bg-blue-600 hover:text-white transition-all">👁️</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="mt-8 pt-6 border-t border-gray-50 text-[10px] font-bold text-gray-400 uppercase tracking-widest text-center">
            AmbaCare Shipping Tracking System v1.0
        </div>
    </div>
</x-app-layout>