<x-app-layout>
    <x-slot name="title">Tabungan</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Target & Progres Tabungan') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <livewire:tabungan.manajemen />
    </div>
</x-app-layout>
