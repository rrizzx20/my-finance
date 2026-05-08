@props(['active' => false])

<a {{ $attributes->merge(['class' => 'flex items-center gap-4 px-3 py-2.5 rounded-xl transition-all duration-200 ' . ($active ? 'nav-link-active' : 'nav-link-hover')]) }}>
    <div class="shrink-0">
        {{ $icon }}
    </div>
    <span x-show="sidebarOpen" x-transition.opacity class="font-medium whitespace-nowrap">
        {{ $slot }}
    </span>
    <template x-if="active && sidebarOpen">
        <div class="ml-auto w-1.5 h-1.5 rounded-full bg-indigo-600"></div>
    </template>
</a>
