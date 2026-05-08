<x-app-layout>
    <x-slot name="title">Stok Barang</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Manajemen Stok Rokok') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <livewire:stok.manajemen />
    </div>
</x-app-layout>
