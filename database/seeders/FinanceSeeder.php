<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FinanceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        \App\Models\Product::create([
            'name' => 'Sampoerna Mild',
            'stock_sticks' => 100,
            'cost_per_stick' => 2000,
            'price_per_stick' => 2500,
            'alert_threshold' => 20
        ]);

        \App\Models\Product::create([
            'name' => 'Gudang Garam Filter',
            'stock_sticks' => 80,
            'cost_per_stick' => 1600,
            'price_per_stick' => 2000,
            'alert_threshold' => 15
        ]);

        \App\Models\Product::create([
            'name' => 'Djarum Super',
            'stock_sticks' => 120,
            'cost_per_stick' => 1800,
            'price_per_stick' => 2200,
            'alert_threshold' => 20
        ]);

        \App\Models\Product::create([
            'name' => 'Marlboro Red',
            'stock_sticks' => 50,
            'cost_per_stick' => 2800,
            'price_per_stick' => 3500,
            'alert_threshold' => 10
        ]);
    }
}
