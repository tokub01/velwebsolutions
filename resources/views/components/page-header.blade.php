@php
    $mainLinks = [
        ['path' => 'leistungen', 'label' => 'Leistungen', 'icon' => 'code'],
        ['path' => 'ueber-mich', 'label' => 'Über mich', 'icon' => 'user'],
    ];
    $dropdownLinks = [
        ['path' => 'technologien', 'label' => 'Technologien', 'icon' => 'zap'],
        ['path' => 'faq', 'label' => 'FAQ', 'icon' => 'help-circle'],
    ];

    // Breadcrumb label, matched by path fragment like the former site did.
    $currentPathName = match (true) {
        request()->is('*leistungen*') => 'Leistungen',
        request()->is('*ueber-mich*') => 'Über mich',
        request()->is('*kontakt*') => 'Kontakt',
        request()->is('*faq*') => 'Hilfe',
        default => 'Willkommen',
    };
@endphp

<div class="fixed top-0 left-0 w-full z-[1000]" x-data="{ mobileMenuOpen: false, showDropdown: false }">
    <header class="relative z-[2000] bg-white/95 backdrop-blur-xl border-b border-gray-100">
        <div class="max-w-7xl mx-auto flex justify-between items-center px-4 sm:px-6 lg:px-10 py-3 sm:py-4">

            <a href="/" class="flex items-center gap-2 group shrink-0">
                <div class="bg-red-600 p-2 rounded-xl group-hover:rotate-12 transition-transform duration-300 shadow-lg shadow-red-200">
                    <x-icon name="laptop" class="h-5 w-5 sm:h-6 text-white" />
                </div>
                <div class="flex flex-col">
                    <span class="text-sm sm:text-lg font-black text-gray-900 uppercase tracking-tighter italic leading-none">
                        VelWeb<span class="text-red-600">Solutions</span>
                    </span>
                    <span class="text-[8px] font-bold text-gray-400 uppercase tracking-[0.2em] leading-none mt-1 hidden xs:block">Tobias Kubina</span>
                </div>
            </a>

            <nav class="hidden lg:flex items-center space-x-8">
                @foreach ($mainLinks as $link)
                    <a
                        href="/{{ $link['path'] }}"
                        @class([
                            'nav-link text-[11px] font-black uppercase tracking-widest italic text-gray-500 hover:text-red-600 transition-all relative py-2',
                            'text-red-600 is-active' => request()->is($link['path'].'*'),
                        ])
                    >
                        {{ $link['label'] }}
                    </a>
                @endforeach

                <div class="relative py-2" @mouseenter="showDropdown = true" @mouseleave="showDropdown = false">
                    <button class="flex items-center gap-2 text-[11px] font-black uppercase tracking-widest italic text-gray-500 hover:text-red-600 transition-all">
                        Info <x-icon name="chevron-down" class="h-3.5 w-3.5 transition-transform" x-bind:class="{ 'rotate-180': showDropdown }" />
                    </button>
                    <div
                        x-show="showDropdown"
                        x-cloak
                        x-transition:enter="transition-all duration-200 ease-out"
                        x-transition:enter-start="opacity-0 translate-y-2"
                        x-transition:enter-end="opacity-100 translate-y-0"
                        x-transition:leave="transition-all duration-200 ease-out"
                        x-transition:leave-start="opacity-100 translate-y-0"
                        x-transition:leave-end="opacity-0 translate-y-2"
                        class="absolute top-full right-0 mt-1 w-56 bg-white rounded-3xl shadow-[0_25px_50px_-12px_rgba(0,0,0,0.15)] border border-gray-100 py-4 z-[3000]"
                    >
                        @foreach ($dropdownLinks as $sub)
                            <a
                                href="/{{ $sub['path'] }}"
                                class="block px-8 py-3 text-[10px] font-black uppercase tracking-widest text-gray-400 hover:bg-red-50 hover:text-red-600 transition-all italic border-l-4 border-transparent hover:border-red-600"
                            >
                                {{ $sub['label'] }}
                            </a>
                        @endforeach
                    </div>
                </div>
            </nav>

            <div class="flex items-center gap-3">
                <a
                    href="/kontakt"
                    class="relative flex items-center gap-2 bg-gray-900 text-white px-4 py-2.5 sm:px-6 rounded-xl font-black text-[10px] uppercase tracking-widest hover:bg-red-600 transition-all shadow-lg italic"
                >
                    <span class="hidden sm:inline">ANFRAGEN</span>
                    <x-icon name="send" class="h-3.5 w-3.5 text-red-500" />
                </a>

                <button
                    @click="mobileMenuOpen = !mobileMenuOpen"
                    class="lg:hidden p-3 bg-gray-100 rounded-xl text-gray-900 active:scale-95 transition-transform"
                    aria-label="Menü öffnen"
                >
                    <x-icon name="menu" class="h-6 w-6" x-show="!mobileMenuOpen" />
                    <x-icon name="x" class="h-6 w-6 text-red-600" x-show="mobileMenuOpen" x-cloak />
                </button>
            </div>
        </div>
    </header>

    <div class="relative z-[10] bg-gray-50/80 backdrop-blur-md border-b border-gray-100 py-2 px-4 sm:px-10">
        <div class="max-w-7xl mx-auto">
            <nav aria-label="Breadcrumb">
                <ol class="flex items-center space-x-2 text-[9px] font-bold uppercase tracking-widest italic text-gray-400">
                    <li class="flex items-center gap-1.5"><x-icon name="home" class="w-3 h-3 text-red-600" /> <span class="hidden xs:inline">START</span></li>
                    <li>/</li>
                    <li class="text-gray-900 truncate">{{ $currentPathName }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div
        x-show="mobileMenuOpen"
        x-cloak
        x-transition:enter="transition-all duration-400 ease-[cubic-bezier(0.16,1,0.3,1)]"
        x-transition:enter-start="opacity-0 -translate-y-2.5"
        x-transition:enter-end="opacity-100 translate-y-0"
        x-transition:leave="transition-all duration-400 ease-[cubic-bezier(0.16,1,0.3,1)]"
        x-transition:leave-start="opacity-100 translate-y-0"
        x-transition:leave-end="opacity-0 translate-y-2.5"
        class="lg:hidden fixed inset-0 top-[60px] bg-white z-[4000] overflow-y-auto"
    >
        <div class="p-6 flex flex-col space-y-4">
            <p class="text-[10px] font-black text-red-600 uppercase tracking-[0.3em] mb-2 px-4">Navigation</p>

            @foreach ([...$mainLinks, ...$dropdownLinks] as $link)
                <a
                    href="/{{ $link['path'] }}"
                    @click="mobileMenuOpen = false"
                    class="w-full px-6 py-5 rounded-2xl flex items-center justify-between bg-gray-50 border border-gray-100 active:bg-red-50 active:border-red-200 transition-all group"
                >
                    <div class="flex items-center gap-4">
                        <x-icon :name="$link['icon']" class="h-5 w-5 text-gray-400 group-active:text-red-600" />
                        <span class="text-lg font-black uppercase tracking-tighter italic text-gray-800 group-active:text-red-600">
                            {{ $link['label'] }}
                        </span>
                    </div>
                    <x-icon name="chevron-down" class="h-5 w-5 -rotate-90 text-gray-300" />
                </a>
            @endforeach

            <div class="pt-10 px-6 border-t border-gray-100 mt-auto">
                <div class="flex flex-col gap-1">
                    <span class="text-[10px] font-bold text-gray-400 uppercase tracking-widest">Verfügbarkeit</span>
                    <span class="text-sm font-black italic uppercase text-gray-900 flex items-center gap-2">
                        <span class="w-2 h-2 bg-green-500 rounded-full animate-pulse"></span> Remote verfügbar
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>
