<?php

use Livewire\Volt\Component;
use App\Models\Product;

new class extends Component {
    public $name = '';
    public $stock_sticks = 0;
    public $cost_per_pack = 0;
    public $sticks_per_pack = 16;
    public $price_per_stick = 0;
    public $alert_threshold = 5;

    public function with()
    {
        return [
            'products' => Product::latest()->get(),
            'totalValue' => Product::sum(DB::raw('stock_sticks * cost_per_stick')),
            'lowStockCount' => Product::whereRaw('stock_sticks <= alert_threshold')->count(),
        ];
    }

    public function addProduct()
    {
        $this->validate([
            'name' => 'required|string|max:255',
            'cost_per_pack' => 'required|numeric|min:0',
            'sticks_per_pack' => 'required|integer|min:1',
            'price_per_stick' => 'required|numeric|min:0',
        ]);

        // Calculate cost per stick automatically
        $cost_per_stick = $this->cost_per_pack / $this->sticks_per_pack;

        Product::create([
            'name' => $this->name,
            'stock_sticks' => $this->stock_sticks,
            'cost_per_stick' => $cost_per_stick,
            'price_per_stick' => $this->price_per_stick,
            'alert_threshold' => $this->alert_threshold,
        ]);

        $this->reset(['name', 'stock_sticks', 'cost_per_pack', 'sticks_per_pack', 'price_per_stick', 'alert_threshold']);
        $this->sticks_per_pack = 16;
    }

    public function deleteProduct($id)
    {
        Product::find($id)->delete();
    }
}; ?>

<div class="space-y-6">
    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass p-6 rounded-2xl">
            <p class="text-xs font-bold text-gray-500 uppercase tracking-wider mb-2">Total Produk</p>
            <p class="text-3xl font-bold">{{ $products->count() }}</p>
        </div>
        <div class="glass p-6 rounded-2xl {{ $lowStockCount > 0 ? 'border-l-4 border-rose-500' : '' }}">
            <p class="text-xs font-bold text-rose-500 uppercase tracking-wider mb-2">Stok Menipis</p>
            <p class="text-3xl font-bold {{ $lowStockCount > 0 ? 'text-rose-600' : 'text-gray-300' }}">{{ $lowStockCount }}</p>
        </div>
        <div class="glass p-6 rounded-2xl">
            <p class="text-xs font-bold text-indigo-500 uppercase tracking-wider mb-2">Total Nilai Stok</p>
            <p class="text-3xl font-bold">Rp {{ number_format($totalValue, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Add Form -->
        <div class="lg:col-span-1">
            <div class="glass p-6 rounded-2xl space-y-4 border-t-4 border-indigo-600">
                <h3 class="font-bold text-lg text-gray-800 dark:text-white">Tambah Produk Baru</h3>
                <p class="text-xs text-gray-500">Sistem akan otomatis menghitung modal per batang.</p>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Nama Produk (Merek Rokok)</label>
                        <input type="text" wire:model="name" placeholder="Contoh: Surya 16" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm focus:ring-2 focus:ring-indigo-500">
                    </div>

                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Isi Per Bungkus</label>
                            <input type="number" wire:model="sticks_per_pack" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm">
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Stok Sekarang (Btg)</label>
                            <input type="number" wire:model="stock_sticks" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm">
                        </div>
                    </div>

                    <div class="p-4 bg-indigo-50 dark:bg-indigo-900/20 rounded-2xl space-y-3">
                        <div>
                            <label class="block text-[10px] font-bold text-indigo-600 dark:text-indigo-400 uppercase mb-1">Harga Modal 1 Bungkus (Rp)</label>
                            <input type="number" wire:model.live="cost_per_pack" placeholder="Contoh: 38000" class="w-full bg-white dark:bg-gray-900 border-none rounded-xl px-4 py-2.5 text-sm font-bold text-indigo-700">
                        </div>
                        
                        @if($cost_per_pack > 0 && $sticks_per_pack > 0)
                            <p class="text-[10px] text-indigo-500 font-bold">
                                ➔ Modal otomatis: Rp {{ number_format($cost_per_pack / $sticks_per_pack, 2, ',', '.') }} / batang
                            </p>
                        @endif
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Harga Jual Eceran (Per Batang)</label>
                        <input type="number" wire:model="price_per_stick" placeholder="Contoh: 2500" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm font-bold text-emerald-600">
                    </div>

                    <div>
                        <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Peringatan Stok Tipis (Btg)</label>
                        <input type="number" wire:model="alert_threshold" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm">
                    </div>

                    <button wire:click="addProduct" class="w-full bg-indigo-600 text-white font-bold py-4 rounded-xl hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/20 mt-2">
                        Simpan Produk
                    </button>
                </div>
            </div>
        </div>

        <!-- Table -->
        <div class="lg:col-span-2">
            <div class="glass rounded-2xl overflow-hidden shadow-sm border border-gray-100 dark:border-gray-800">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center bg-white/50 dark:bg-gray-900/50">
                    <h3 class="font-bold text-lg">Daftar Inventaris</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/80 dark:bg-gray-800/80 text-[10px] uppercase tracking-wider text-gray-500 font-bold">
                            <tr>
                                <th class="px-6 py-4">Nama Produk</th>
                                <th class="px-6 py-4 text-center">Stok</th>
                                <th class="px-6 py-4">Modal/Batang</th>
                                <th class="px-6 py-4">Jual/Batang</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse($products as $p)
                            <tr class="hover:bg-indigo-50/30 dark:hover:bg-indigo-900/10 transition-colors">
                                <td class="px-6 py-4">
                                    <p class="font-bold text-sm text-gray-800 dark:text-gray-200">{{ $p->name }}</p>
                                    @if($p->stock_sticks <= $p->alert_threshold)
                                        <span class="px-2 py-0.5 bg-rose-100 text-rose-600 dark:bg-rose-900/30 dark:text-rose-400 text-[9px] font-black rounded uppercase">Stok Menipis!</span>
                                    @endif
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <span class="text-sm font-black {{ $p->stock_sticks <= $p->alert_threshold ? 'text-rose-600' : 'text-gray-700 dark:text-gray-300' }}">
                                        {{ $p->stock_sticks }} <span class="text-[10px] font-normal text-gray-400">btg</span>
                                    </span>
                                </td>
                                <td class="px-6 py-4 text-sm text-gray-500">
                                    Rp {{ number_format($p->cost_per_stick, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-sm font-bold text-indigo-600">
                                    Rp {{ number_format($p->price_per_stick, 0, ',', '.') }}
                                </td>
                                <td class="px-6 py-4 text-right">
                                    <button wire:click="deleteProduct({{ $p->id }})" class="p-2 text-rose-400 hover:text-rose-600 hover:bg-rose-50 dark:hover:bg-rose-900/20 rounded-lg transition-colors">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-20 text-center">
                                    <div class="flex flex-col items-center justify-center space-y-3">
                                        <div class="w-16 h-16 bg-gray-50 dark:bg-gray-800 rounded-full flex items-center justify-center text-gray-300">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4" /></svg>
                                        </div>
                                        <p class="text-gray-400 italic text-sm">Belum ada data stok rokok</p>
                                    </div>
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
