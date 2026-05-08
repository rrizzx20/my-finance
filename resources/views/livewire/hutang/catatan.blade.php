<?php

use Livewire\Volt\Component;
use App\Models\Debt;

new class extends Component {
    public $debtor_name = '';
    public $description = '';
    public $total_amount = 0;
    public $paid_amount = 0;

    public function with()
    {
        return [
            'debts' => Debt::latest()->get(),
            'totalUnpaid' => Debt::where('status', 'Belum Lunas')->sum('total_amount') - Debt::where('status', 'Belum Lunas')->sum('paid_amount'),
        ];
    }

    public function save()
    {
        $this->validate([
            'debtor_name' => 'required|string',
            'total_amount' => 'required|numeric|min:1',
        ]);

        Debt::create([
            'debtor_name' => $this->debtor_name,
            'description' => $this->description,
            'total_amount' => $this->total_amount,
            'paid_amount' => 0,
            'status' => 'Belum Lunas',
        ]);

        $this->reset(['debtor_name', 'description', 'total_amount']);
    }

    public function pay($id, $amount)
    {
        $debt = Debt::find($id);
        if ($debt) {
            $debt->increment('paid_amount', $amount);
            if ($debt->paid_amount >= $debt->total_amount) {
                $debt->update(['status' => 'Lunas']);
            }
        }
    }

    public function delete($id)
    {
        Debt::find($id)->delete();
    }
}; ?>

<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-4 gap-6">
        <div class="glass p-6 rounded-2xl col-span-1">
            <p class="text-xs font-bold text-gray-500 uppercase mb-1">Total Piutang</p>
            <p class="text-3xl font-bold text-rose-600">Rp {{ number_format($totalUnpaid, 0, ',', '.') }}</p>
            <p class="text-[10px] text-gray-400 mt-2">Dari hutang yang belum lunas</p>
        </div>
        
        <!-- Quick Add -->
        <div class="lg:col-span-3 glass p-6 rounded-2xl flex flex-col md:flex-row items-end gap-4">
            <div class="flex-1 space-y-2 w-full">
                <label class="block text-[10px] font-bold text-gray-500 uppercase">Nama Pelanggan</label>
                <input type="text" wire:model="debtor_name" placeholder="Nama..." class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2 text-sm">
            </div>
            <div class="flex-1 space-y-2 w-full">
                <label class="block text-[10px] font-bold text-gray-500 uppercase">Barang / Keterangan</label>
                <input type="text" wire:model="description" placeholder="Contoh: 1 bks Sampoerna" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2 text-sm">
            </div>
            <div class="flex-1 space-y-2 w-full">
                <label class="block text-[10px] font-bold text-gray-500 uppercase">Total Hutang (Rp)</label>
                <input type="number" wire:model="total_amount" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2 text-sm">
            </div>
            <button wire:click="save" class="bg-indigo-600 text-white px-8 py-2 rounded-xl font-bold hover:bg-indigo-700 transition-all shrink-0">Catat</button>
        </div>
    </div>

    <!-- Debt List -->
    <div class="glass rounded-2xl overflow-hidden shadow-sm">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
            <h3 class="font-bold">Daftar Hutang & Kasbon</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead class="bg-gray-50/50 dark:bg-gray-800/50 text-[10px] uppercase font-bold text-gray-500">
                    <tr>
                        <th class="px-6 py-4">Nama Pelanggan</th>
                        <th class="px-6 py-4">Keterangan</th>
                        <th class="px-6 py-4">Total Hutang</th>
                        <th class="px-6 py-4">Sisa</th>
                        <th class="px-6 py-4">Status</th>
                        <th class="px-6 py-4 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                    @forelse($debts as $d)
                    <tr class="hover:bg-gray-50/50 dark:hover:bg-gray-800/30 transition-colors">
                        <td class="px-6 py-4">
                            <p class="text-sm font-bold">{{ $d->debtor_name }}</p>
                            <p class="text-[10px] text-gray-500">{{ $d->created_at->format('d M Y') }}</p>
                        </td>
                        <td class="px-6 py-4 text-sm text-gray-500">{{ $d->description ?: '-' }}</td>
                        <td class="px-6 py-4 text-sm font-bold">Rp {{ number_format($d->total_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4 text-sm font-bold text-rose-600">Rp {{ number_format($d->total_amount - $d->paid_amount, 0, ',', '.') }}</td>
                        <td class="px-6 py-4">
                            <span class="px-2 py-1 {{ $d->status == 'Lunas' ? 'bg-emerald-100 text-emerald-700' : 'bg-rose-100 text-rose-700' }} rounded-lg text-[10px] font-bold">
                                {{ strtoupper($d->status) }}
                            </span>
                        </td>
                        <td class="px-6 py-4 text-right space-x-2">
                            @if($d->status != 'Lunas')
                                <button x-data @click="let amt = prompt('Jumlah Bayar:'); if(amt) $wire.pay({{ $d->id }}, amt)" class="text-emerald-600 hover:underline text-xs font-bold">Bayar</button>
                            @endif
                            <button wire:click="delete({{ $d->id }})" class="text-rose-400 hover:text-rose-600">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 inline" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                            </button>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="6" class="px-6 py-12 text-center text-gray-400 italic text-sm">Belum ada catatan hutang</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
