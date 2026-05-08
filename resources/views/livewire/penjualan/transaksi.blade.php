<?php

use Livewire\Volt\Component;
use App\Models\Product;
use App\Models\Sale;

new class extends Component {
    public $produkId = '';
    public $jumlah = 1;

    public function with()
    {
        $produks = Product::all();
        $pSelected = $produks->find($this->produkId);
        
        return [
            'produks' => $produks,
            'estimasiTotal' => $pSelected ? $pSelected->price_per_stick * $this->jumlah : 0,
            'riwayat' => Sale::with('product')->latest()->take(10)->get(),
            'totalHariIni' => Sale::whereDate('created_at', today())->sum('total_price'),
            'keuntunganHariIni' => Sale::whereDate('created_at', today())->sum('total_profit'),
        ];
    }

    public function increment()
    {
        $this->jumlah++;
    }

    public function decrement()
    {
        if ($this->jumlah > 1) {
            $this->jumlah--;
        }
    }

    public function tambahTransaksi()
    {
        if (!$this->produkId) return;

        $produk = Product::find($this->produkId);
        if (!$produk) return;

        $total = $produk->price_per_stick * $this->jumlah;
        $modal = $produk->cost_per_stick * $this->jumlah;
        $keuntungan = $total - $modal;

        Sale::create([
            'product_id' => $this->produkId,
            'sticks_count' => $this->jumlah,
            'total_price' => $total,
            'total_profit' => $keuntungan
        ]);

        // Reduce stock
        $produk->decrement('stock_sticks', $this->jumlah);

        // Reset fields
        $this->produkId = '';
        $this->jumlah = 1;

        $this->dispatch('refresh-stats');
    }
}; ?>

<div class="space-y-8">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Input Form -->
        <div class="lg:col-span-1">
            <div class="glass p-6 rounded-2xl shadow-sm space-y-6">
                <h3 class="text-lg font-bold">Input Penjualan</h3>
                
                <div class="space-y-4">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Pilih Rokok</label>
                        <select wire:model.live="produkId" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl py-3 text-sm focus:ring-2 focus:ring-indigo-500">
                            <option value="">-- Pilih Produk --</option>
                            @foreach($produks as $p)
                                <option value="{{ $p->id }}">{{ $p->name }} (Rp {{ number_format($p->price_per_stick, 0, ',', '.') }}/btg)</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-gray-500 uppercase mb-2">Jumlah Batang</label>
                        <div class="flex items-center gap-3">
                            <button wire:click="decrement" class="p-2.5 bg-gray-100 dark:bg-gray-800 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4" /></svg>
                            </button>
                            <input type="number" wire:model.live="jumlah" class="flex-1 text-center bg-gray-50 dark:bg-gray-800 border-none rounded-xl py-3 text-lg font-bold focus:ring-0">
                            <button wire:click="increment" class="p-2.5 bg-gray-100 dark:bg-gray-800 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-700 transition-colors">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" /></svg>
                            </button>
                        </div>
                    </div>

                    @if($produkId)
                        <div class="p-4 bg-indigo-50 dark:bg-indigo-900/30 rounded-xl border border-indigo-100 dark:border-indigo-800/50">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-indigo-600 dark:text-indigo-400 font-medium">Estimasi Total:</span>
                                <span class="text-lg font-bold text-indigo-700 dark:text-indigo-300">Rp {{ number_format($estimasiTotal, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    @endif

                    <button wire:click="tambahTransaksi" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-bold py-4 rounded-xl shadow-lg shadow-indigo-500/20 transition-all active:scale-95 disabled:opacity-50 disabled:cursor-not-allowed" {{ !$produkId ? 'disabled' : '' }}>
                        Simpan Transaksi
                    </button>
                </div>
            </div>

            <!-- Stats Summary -->
            <div class="mt-6 grid grid-cols-2 gap-4">
                <div class="glass p-5 rounded-2xl">
                    <p class="text-[10px] text-gray-500 uppercase font-bold mb-1">Total Hari Ini</p>
                    <p class="text-xl font-bold text-gray-900 dark:text-white">Rp {{ number_format($totalHariIni, 0, ',', '.') }}</p>
                </div>
                <div class="glass p-5 rounded-2xl">
                    <p class="text-[10px] text-emerald-500 uppercase font-bold mb-1">Keuntungan</p>
                    <p class="text-xl font-bold text-emerald-600 dark:text-emerald-400">Rp {{ number_format($keuntunganHariIni, 0, ',', '.') }}</p>
                </div>
            </div>
        </div>

        <!-- History Area -->
        <div class="lg:col-span-2">
            <div class="glass rounded-2xl overflow-hidden shadow-sm">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800 flex justify-between items-center">
                    <h3 class="font-bold text-lg">Riwayat Penjualan</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/50 dark:bg-gray-800/50 text-[10px] uppercase tracking-wider text-gray-500">
                            <tr>
                                <th class="px-6 py-3 font-bold">Waktu</th>
                                <th class="px-6 py-3 font-bold">Produk</th>
                                <th class="px-6 py-3 font-bold">Jumlah</th>
                                <th class="px-6 py-3 font-bold">Total</th>
                                <th class="px-6 py-3 font-bold text-emerald-600">Keuntungan</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse($riwayat as $item)
                            <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                                <td class="px-6 py-4 text-xs text-gray-500">{{ $item->created_at->format('H:i') }}</td>
                                <td class="px-6 py-4 text-sm font-semibold">{{ $item->product->name }}</td>
                                <td class="px-6 py-4 text-sm">{{ $item->sticks_count }} btg</td>
                                <td class="px-6 py-4 text-sm font-bold">Rp {{ number_format($item->total_price, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-sm font-bold text-emerald-600">Rp {{ number_format($item->total_profit, 0, ',', '.') }}</td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-400 italic text-sm">Belum ada transaksi hari ini</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
