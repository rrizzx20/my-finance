<?php

use Livewire\Volt\Component;
use App\Models\Product;

new class extends Component {
    public $product_id = '';
    public $bungkus = 0;
    public $modal_total = 0;
    public $tanggal = '';

    public function mount()
    {
        $this->tanggal = date('Y-m-d');
    }

    public function with()
    {
        return [
            'products' => Product::all(),
        ];
    }

    public function simpan()
    {
        $this->validate([
            'product_id' => 'required',
            'bungkus' => 'required|integer|min:1',
            'modal_total' => 'required|numeric|min:0',
        ]);

        $product = Product::find($this->product_id);
        if ($product) {
            // Assuming 1 bungkus = 12 sticks or 16 or 20. 
            // For simplicity, let's assume 20 sticks per bungkus or let user define.
            // Let's just use sticks as the unit for consistency.
            // I'll add a helper text saying "1 Bungkus = 20 Batang"
            $batang = $this->bungkus * 20;
            $product->increment('stock_sticks', $batang);
            
            // Update modal per stick based on this new purchase
            $new_modal = $this->modal_total / $batang;
            $product->update(['cost_per_stick' => $new_modal]);

            $this->reset(['product_id', 'bungkus', 'modal_total']);
            $this->tanggal = date('Y-m-d');
            
            session()->flash('success', 'Barang masuk berhasil dicatat dan stok diperbarui!');
        }
    }
}; ?>

<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Form Input -->
        <div class="lg:col-span-1">
            <div class="glass p-6 rounded-2xl space-y-4">
                <h3 class="font-bold">Tambah Barang Masuk</h3>
                @if (session()->has('success'))
                    <div class="p-3 bg-emerald-100 text-emerald-700 rounded-xl text-xs font-bold">
                        {{ session('success') }}
                    </div>
                @endif
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Pilih Produk</label>
                    <select wire:model="product_id" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm">
                        <option value="">-- Pilih Rokok --</option>
                        @foreach($products as $p)
                            <option value="{{ $p->id }}">{{ $p->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Jumlah (Bungkus)</label>
                    <input type="number" wire:model="bungkus" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm">
                    <p class="text-[9px] text-gray-400 mt-1 italic">* 1 Bungkus diasumsikan 20 Batang</p>
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Total Harga Modal (Rp)</label>
                    <input type="number" wire:model="modal_total" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Tanggal</label>
                    <input type="date" wire:model="tanggal" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm">
                </div>
                <button wire:click="simpan" class="w-full bg-indigo-600 text-white font-bold py-3 rounded-xl hover:bg-indigo-700 transition-all">Simpan Catatan</button>
            </div>
        </div>

        <!-- List -->
        <div class="lg:col-span-2">
            <div class="glass rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="font-bold">Log Barang Masuk (Mockup)</h3>
                </div>
                <table class="w-full text-left">
                    <thead class="bg-gray-50/50 dark:bg-gray-800/50 text-[10px] uppercase font-bold text-gray-500">
                        <tr>
                            <th class="px-6 py-4">Tanggal</th>
                            <th class="px-6 py-4">Produk</th>
                            <th class="px-6 py-4">Jumlah</th>
                            <th class="px-6 py-4">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic text-sm">Riwayat otomatis akan muncul di sini setelah integrasi log penuh</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
