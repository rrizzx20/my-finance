<?php

use Livewire\Volt\Component;
use App\Models\Income;

new class extends Component {
    public $source = '';
    public $amount = 0;
    public $date = '';

    public function mount()
    {
        $this->date = date('Y-m-d');
    }

    public function with()
    {
        return [
            'incomes' => Income::latest()->get(),
            'totalMonth' => Income::whereMonth('date', date('m'))->sum('amount'),
        ];
    }

    public function save()
    {
        $this->validate([
            'source' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'date' => 'required|date',
        ]);

        Income::create([
            'source' => $this->source,
            'amount' => $this->amount,
            'date' => $this->date,
        ]);

        $this->reset(['source', 'amount']);
        $this->date = date('Y-m-d');
    }

    public function delete($id)
    {
        Income::find($id)->delete();
    }
}; ?>

<div class="space-y-6">
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-1 space-y-6">
            <div class="glass p-6 rounded-2xl space-y-4">
                <h3 class="font-bold text-emerald-600">Tambah Pemasukan</h3>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Sumber Pemasukan</label>
                    <input type="text" wire:model="source" placeholder="Freelance, Bonus, dll" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Total (Rp)</label>
                    <input type="number" wire:model="amount" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-gray-500 uppercase mb-1">Tanggal</label>
                    <input type="date" wire:model="date" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2.5 text-sm">
                </div>
                <button wire:click="save" class="w-full bg-emerald-600 text-white font-bold py-3 rounded-xl hover:bg-emerald-700 shadow-lg shadow-emerald-500/20 transition-all">Simpan Pemasukan</button>
            </div>
            
            <div class="glass p-6 rounded-2xl">
                <h4 class="text-sm font-bold mb-4">Total Pemasukan Bulan Ini</h4>
                <p class="text-3xl font-bold text-emerald-500">Rp {{ number_format($totalMonth, 0, ',', '.') }}</p>
            </div>
        </div>

        <div class="lg:col-span-2">
            <div class="glass rounded-2xl overflow-hidden">
                <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
                    <h3 class="font-bold">Daftar Pemasukan</h3>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left">
                        <thead class="bg-gray-50/50 dark:bg-gray-800/50 text-[10px] uppercase font-bold text-gray-500">
                            <tr>
                                <th class="px-6 py-4">Tanggal</th>
                                <th class="px-6 py-4">Sumber</th>
                                <th class="px-6 py-4">Total</th>
                                <th class="px-6 py-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100 dark:divide-gray-800">
                            @forelse($incomes as $item)
                            <tr class="text-sm">
                                <td class="px-6 py-4 text-gray-500">{{ $item->date }}</td>
                                <td class="px-6 py-4 font-semibold">{{ $item->source }}</td>
                                <td class="px-6 py-4 font-bold text-emerald-600">Rp {{ number_format($item->amount, 0, ',', '.') }}</td>
                                <td class="px-6 py-4 text-right">
                                    <button wire:click="delete({{ $item->id }})" class="text-rose-400 hover:text-rose-600">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" /></svg>
                                    </button>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="px-6 py-12 text-center text-gray-400 italic text-sm">Belum ada catatan pemasukan lain</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
