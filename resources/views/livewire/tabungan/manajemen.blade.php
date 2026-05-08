<?php

use Livewire\Volt\Component;
use App\Models\Saving;

new class extends Component {
    public $goal_name = '';
    public $target_amount = '';
    public $amount_to_add = '';

    public function with()
    {
        return [
            'savings' => Saving::all(),
        ];
    }

    public function saveGoal()
    {
        $this->validate([
            'goal_name' => 'required|string|max:50',
            'target_amount' => 'required|numeric|min:100',
        ]);

        Saving::create([
            'goal_name' => $this->goal_name,
            'target_amount' => $this->target_amount,
            'current_amount' => 0,
        ]);

        $this->reset(['goal_name', 'target_amount']);
        session()->flash('success', 'Target tabungan berhasil dibuat!');
    }

    public function addBalance($id)
    {
        $this->validate(['amount_to_add' => 'required|numeric|min:1']);
        
        $saving = Saving::find($id);
        if ($saving) {
            $saving->increment('current_amount', $this->amount_to_add);
            $this->reset('amount_to_add');
        }
    }

    public function delete($id)
    {
        Saving::find($id)->delete();
    }
}; ?>

<div class="space-y-8">
    @if (session()->has('success'))
        <div class="p-4 bg-emerald-100 text-emerald-700 rounded-2xl text-sm font-bold shadow-sm border border-emerald-200">
            {{ session('success') }}
        </div>
    @endif

    @forelse($savings as $s)
        <div class="glass p-8 rounded-3xl relative overflow-hidden border border-white/20">
            <div class="relative z-10 flex flex-col md:flex-row md:items-center justify-between gap-8">
                <div class="space-y-2">
                    <h3 class="text-xl font-bold">{{ $s->goal_name }}</h3>
                    <p class="text-sm text-gray-500">Target: Rp {{ number_format($s->target_amount, 0, ',', '.') }}</p>
                    <div class="flex items-baseline gap-2">
                        <span class="text-4xl font-black text-indigo-600">Rp {{ number_format($s->current_amount, 0, ',', '.') }}</span>
                        <span class="text-sm font-bold text-gray-400">/ terkumpul</span>
                    </div>
                </div>
                <div class="flex flex-col gap-3">
                    <div class="flex gap-2">
                        <input type="number" wire:model="amount_to_add" placeholder="Tambah Rp..." class="w-32 bg-gray-50 dark:bg-gray-800 border-none rounded-xl px-4 py-2 text-sm focus:ring-2 focus:ring-indigo-500">
                        <button wire:click="addBalance({{ $s->id }})" class="bg-indigo-600 text-white px-6 py-2 rounded-xl font-bold hover:bg-indigo-700 transition-all shadow-lg shadow-indigo-500/20">Simpan</button>
                    </div>
                    <button wire:click="delete({{ $s->id }})" class="text-rose-400 text-xs font-bold text-right hover:underline">Hapus Target</button>
                </div>
            </div>
            
            @php $percent = $s->target_amount > 0 ? min(100, ($s->current_amount / $s->target_amount) * 100) : 0; @endphp
            <div class="mt-8">
                <div class="flex justify-between text-xs font-bold mb-2">
                    <span>Progres: {{ number_format($percent, 1) }}%</span>
                    <span>Rp {{ number_format(max(0, $s->target_amount - $s->current_amount), 0, ',', '.') }} sisa</span>
                </div>
                <div class="w-full h-4 bg-gray-100 dark:bg-gray-800 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-indigo-600 to-indigo-400 rounded-full transition-all duration-700" style="width: {{ $percent }}%"></div>
                </div>
            </div>
        </div>
    @empty
        <div class="glass p-12 rounded-3xl text-center border-2 border-dashed border-gray-100 dark:border-gray-800">
            <div class="w-16 h-16 bg-gray-50 dark:bg-gray-800 rounded-full flex items-center justify-center text-gray-300 mx-auto mb-4">
                 <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
            </div>
            <p class="text-gray-400 italic text-sm">Belum ada target tabungan. Mulai buat target Anda di bawah!</p>
        </div>
    @endforelse

    <!-- Add New Goal -->
    <div class="glass p-8 rounded-3xl border-t-4 border-indigo-600 shadow-xl">
        <h3 class="font-bold text-lg mb-6">Buat Target Tabungan Baru</h3>
        <div class="grid grid-cols-1 md:grid-cols-12 gap-6 items-end">
            <div class="md:col-span-5">
                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-2">Nama Target</label>
                <input type="text" wire:model="goal_name" placeholder="Contoh: Beli Motor Baru" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-2xl px-5 py-4 text-sm focus:ring-2 focus:ring-indigo-500">
                @error('goal_name') <span class="text-[10px] text-rose-500 font-bold mt-1">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-4">
                <label class="block text-[10px] font-bold text-gray-500 uppercase mb-2">Nominal Target (Rp)</label>
                <input type="number" wire:model="target_amount" placeholder="0" class="w-full bg-gray-50 dark:bg-gray-800 border-none rounded-2xl px-5 py-4 text-sm font-bold focus:ring-2 focus:ring-indigo-500">
                @error('target_amount') <span class="text-[10px] text-rose-500 font-bold mt-1">{{ $message }}</span> @enderror
            </div>
            <div class="md:col-span-3">
                <button wire:click="saveGoal" class="w-full bg-gray-900 dark:bg-white dark:text-gray-900 text-white font-bold py-4 rounded-2xl hover:bg-indigo-600 hover:text-white transition-all shadow-lg active:scale-95">
                    Mulai Menabung
                </button>
            </div>
        </div>
    </div>
</div>
