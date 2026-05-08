<x-app-layout>
    <x-slot name="title">Hutang / Ngbon</x-slot>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ __('Catatan Hutang & Kasbon') }}
        </h2>
    </x-slot>

    <div class="space-y-6">
        <livewire:hutang.catatan />
    </div>
</x-app-layout>
