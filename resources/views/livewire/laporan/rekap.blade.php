<?php

use Livewire\Volt\Component;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\Income;

new class extends Component {
    public $type = 'Bulanan'; // Harian, Mingguan, Bulanan

    public function with()
    {
        $sales = Sale::whereMonth('created_at', date('m'))->sum('total_price');
        $modal = Sale::whereMonth('created_at', date('m'))->sum(DB::raw('total_price - total_profit'));
        $profit = Sale::whereMonth('created_at', date('m'))->sum('total_profit');
        $expenses = Expense::whereMonth('date', date('m'))->sum('amount');
        $incomes = Income::whereMonth('date', date('m'))->sum('amount');
        
        $netProfit = ($profit + $incomes) - $expenses;

        return [
            'totalSales' => $sales,
            'totalModal' => $modal,
            'totalProfit' => $profit,
            'totalExpenses' => $expenses,
            'totalIncomes' => $incomes,
            'netProfit' => $netProfit,
        ];
    }
}; ?>

<div class="space-y-6">
    <!-- Filters -->
    <div class="glass p-4 rounded-2xl flex flex-wrap items-center gap-4">
        <div class="flex gap-2">
            <button wire:click="$set('type', 'Harian')" class="px-4 py-2 {{ $type == 'Harian' ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-gray-800' }} rounded-xl text-xs font-bold transition-all">Harian</button>
            <button wire:click="$set('type', 'Mingguan')" class="px-4 py-2 {{ $type == 'Mingguan' ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-gray-800' }} rounded-xl text-xs font-bold transition-all">Mingguan</button>
            <button wire:click="$set('type', 'Bulanan')" class="px-4 py-2 {{ $type == 'Bulanan' ? 'bg-indigo-600 text-white' : 'bg-gray-100 dark:bg-gray-800' }} rounded-xl text-xs font-bold transition-all">Bulanan</button>
        </div>
    </div>

    <!-- Report Summary -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <div class="glass p-6 rounded-2xl bg-gradient-to-br from-emerald-50 to-white dark:from-emerald-950/20 dark:to-gray-900">
            <p class="text-xs font-bold text-emerald-600 uppercase mb-2">Untung Jualan</p>
            <p class="text-3xl font-black text-emerald-700 dark:text-emerald-400">Rp {{ number_format($totalProfit, 0, ',', '.') }}</p>
        </div>
        <div class="glass p-6 rounded-2xl bg-gradient-to-br from-rose-50 to-white dark:from-rose-950/20 dark:to-gray-900">
            <p class="text-xs font-bold text-rose-600 uppercase mb-2">Total Pengeluaran</p>
            <p class="text-3xl font-black text-rose-700 dark:text-rose-400">Rp {{ number_format($totalExpenses, 0, ',', '.') }}</p>
        </div>
        <div class="glass p-6 rounded-2xl bg-gradient-to-br from-indigo-50 to-white dark:from-indigo-950/20 dark:to-gray-900">
            <p class="text-xs font-bold text-indigo-600 uppercase mb-2">Laba Bersih Akhir</p>
            <p class="text-3xl font-black text-indigo-700 dark:text-indigo-400">Rp {{ number_format($netProfit, 0, ',', '.') }}</p>
        </div>
    </div>

    <!-- Details -->
    <div class="glass rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 dark:border-gray-800">
            <h3 class="font-bold">Rincian Laporan ({{ $type }})</h3>
        </div>
        <div class="p-6 space-y-4">
            <div class="flex justify-between items-center py-2 border-b border-gray-50 dark:border-gray-800/50">
                <span class="text-sm">Total Omzet Penjualan</span>
                <span class="font-bold">Rp {{ number_format($totalSales, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-50 dark:border-gray-800/50">
                <span class="text-sm">Estimasi Modal Terjual</span>
                <span class="font-bold text-gray-500">Rp ({{ number_format($totalModal, 0, ',', '.') }})</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-50 dark:border-gray-800/50">
                <span class="text-sm">Pemasukan Lain-lain</span>
                <span class="font-bold text-emerald-600">Rp {{ number_format($totalIncomes, 0, ',', '.') }}</span>
            </div>
            <div class="flex justify-between items-center py-2 border-b border-gray-50 dark:border-gray-800/50">
                <span class="text-sm">Total Pengeluaran Operasional</span>
                <span class="font-bold text-rose-600">Rp ({{ number_format($totalExpenses, 0, ',', '.') }})</span>
            </div>
            <div class="flex justify-between items-center pt-4 text-lg font-black">
                <span>TOTAL LABA BERSIH</span>
                <span class="text-indigo-600">Rp {{ number_format($netProfit, 0, ',', '.') }}</span>
            </div>
        </div>
    </div>
</div>
