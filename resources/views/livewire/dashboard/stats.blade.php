<?php

use Livewire\Volt\Component;
use App\Models\Product;
use App\Models\Sale;
use App\Models\Expense;
use App\Models\Income;
use App\Models\Saving;
use App\Models\Debt;

new class extends Component {
    public function with()
    {
        $sales = Sale::whereMonth('created_at', date('m'))->sum('total_price');
        $profits = Sale::whereMonth('created_at', date('m'))->sum('total_profit');
        $expenses = Expense::whereMonth('date', date('m'))->sum('amount');
        $incomes = Income::whereMonth('date', date('m'))->sum('amount');
        
        $totalBalance = ($sales + $incomes) - $expenses;
        
        $savings = Saving::sum('current_amount');
        $debts = Debt::where('status', 'Belum Lunas')->sum('total_amount') - Debt::where('status', 'Belum Lunas')->sum('paid_amount');

        // Mock data for graph
        $days = collect(range(6, 0))->map(fn($i) => now()->subDays($i)->format('D'));
        $data = collect(range(6, 0))->map(fn($i) => Sale::whereDate('created_at', now()->subDays($i))->sum('total_price'));

        return [
            'totalBalance' => $totalBalance,
            'monthlyIncome' => $sales + $incomes,
            'monthlyExpenses' => $expenses,
            'savingsTotal' => $savings,
            'unpaidDebts' => $debts,
            'recentActivity' => Sale::with('product')->latest()->take(5)->get(),
            'chartLabels' => $days,
            'chartData' => $data,
        ];
    }
}; ?>

<div class="space-y-6">
    <!-- Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <!-- Total Balance -->
        <div class="glass p-5 rounded-2xl shadow-sm border-t-2 border-indigo-500">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2.5 bg-indigo-100 dark:bg-indigo-900/50 text-indigo-600 dark:text-indigo-400 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
            <h3 class="text-gray-500 dark:text-gray-400 text-xs font-medium uppercase tracking-wider">Estimasi Saldo</h3>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Rp {{ number_format($totalBalance, 0, ',', '.') }}</p>
        </div>

        <!-- Monthly Income -->
        <div class="glass p-5 rounded-2xl shadow-sm border-t-2 border-emerald-500">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2.5 bg-emerald-100 dark:bg-emerald-900/50 text-emerald-600 dark:text-emerald-400 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 11l5-5m0 0l5 5m-5-5v12" /></svg>
                </div>
            </div>
            <h3 class="text-gray-500 dark:text-gray-400 text-xs font-medium uppercase tracking-wider">Pemasukan (Bulan Ini)</h3>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Rp {{ number_format($monthlyIncome, 0, ',', '.') }}</p>
        </div>

        <!-- Monthly Expenses -->
        <div class="glass p-5 rounded-2xl shadow-sm border-t-2 border-rose-500">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2.5 bg-rose-100 dark:bg-rose-900/50 text-rose-600 dark:text-rose-400 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6" /></svg>
                </div>
            </div>
            <h3 class="text-gray-500 dark:text-gray-400 text-xs font-medium uppercase tracking-wider">Pengeluaran (Bulan Ini)</h3>
            <p class="text-2xl font-bold text-gray-900 dark:text-white mt-1">Rp {{ number_format($monthlyExpenses, 0, ',', '.') }}</p>
        </div>

        <!-- Piutang (Kini jadi Card Kecil) -->
        <div class="glass p-5 rounded-2xl shadow-sm border-t-2 border-amber-500">
            <div class="flex items-center justify-between mb-4">
                <div class="p-2.5 bg-amber-100 dark:bg-amber-900/50 text-amber-600 dark:text-amber-400 rounded-xl">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                </div>
            </div>
            <h3 class="text-gray-500 dark:text-gray-400 text-xs font-medium uppercase tracking-wider">Piutang Aktif</h3>
            <p class="text-2xl font-bold text-rose-600 mt-1">Rp {{ number_format($unpaidDebts, 0, ',', '.') }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        <!-- Grafik Penjualan (Ganti Piutang Besar) -->
        <div class="lg:col-span-2 glass p-6 rounded-2xl shadow-sm">
             <div class="flex items-center justify-between mb-8">
                <div>
                    <h3 class="text-lg font-bold text-gray-900 dark:text-white">Grafik Penjualan 7 Hari Terakhir</h3>
                    <p class="text-xs text-gray-500">Memantau tren transaksi harian Anda</p>
                </div>
                <div class="p-2 bg-indigo-50 dark:bg-indigo-900/30 rounded-lg text-indigo-600 dark:text-indigo-400 font-bold text-[10px] uppercase">
                    Live Data
                </div>
             </div>

             <div class="h-64 flex items-end gap-3 px-2">
                @php $max = $chartData->max() ?: 1; @endphp
                @foreach($chartData as $index => $val)
                    <div class="flex-1 flex flex-col items-center group">
                        <div class="relative w-full">
                            <!-- Tooltip on hover -->
                            <div class="absolute -top-10 left-1/2 -translate-x-1/2 bg-gray-900 text-white text-[10px] px-2 py-1 rounded opacity-0 group-hover:opacity-100 transition-opacity whitespace-nowrap z-20">
                                Rp {{ number_format($val, 0, ',', '.') }}
                            </div>
                            <!-- Bar -->
                            <div 
                                class="w-full bg-indigo-500/20 group-hover:bg-indigo-500/50 transition-all duration-500 rounded-t-xl"
                                style="height: {{ ($val / $max) * 200 }}px"
                            >
                                <div class="h-full w-full bg-gradient-to-t from-indigo-600 to-indigo-400 rounded-t-xl {{ $val == $max ? 'opacity-100' : 'opacity-40' }} group-hover:opacity-100"></div>
                            </div>
                        </div>
                        <span class="text-[10px] text-gray-400 mt-3 font-bold uppercase">{{ $chartLabels[$index] }}</span>
                    </div>
                @endforeach
             </div>
        </div>

        <!-- Recent Activity -->
        <div class="glass p-6 rounded-2xl shadow-sm">
            <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-6">Aktivitas Terakhir</h3>
            <div class="space-y-4">
                @forelse($recentActivity as $act)
                    <div class="flex items-center gap-3 p-3 hover:bg-gray-50 dark:hover:bg-gray-800/50 rounded-xl transition-colors">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 dark:bg-indigo-900/20 flex items-center justify-center">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-indigo-500" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" /></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-sm font-bold truncate">{{ $act->product->name }}</p>
                            <p class="text-[10px] text-gray-500">{{ $act->created_at->diffForHumans() }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-sm font-bold text-gray-900 dark:text-white">Rp {{ number_format($act->total_price, 0, ',', '.') }}</p>
                            <p class="text-[9px] text-emerald-500 font-bold">+Rp {{ number_format($act->total_profit, 0, ',', '.') }}</p>
                        </div>
                    </div>
                @empty
                    <div class="flex flex-col items-center justify-center py-10 opacity-30">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-12 h-12 mb-2" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" /></svg>
                        <p class="text-sm italic">Belum ada aktivitas</p>
                    </div>
                @endforelse
            </div>
            <a href="/penjualan" class="block w-full mt-6 py-3 text-center text-xs font-bold text-indigo-600 dark:text-indigo-400 bg-indigo-50 dark:bg-indigo-900/20 rounded-xl hover:bg-indigo-100 transition-all uppercase tracking-widest">Mulai Jualan</a>
        </div>
    </div>
</div>
