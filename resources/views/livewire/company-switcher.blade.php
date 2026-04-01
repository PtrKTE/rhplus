<div x-data="{ open: false }" class="relative flex items-center mr-2">

    @php $active = $companies->firstWhere('id', $activeCompanyId); @endphp

    {{-- Bouton déclencheur --}}
    <button @click="open = !open"
            class="flex items-center gap-1.5 rounded-lg px-3 py-1.5 text-sm font-medium
                   bg-gray-100 hover:bg-gray-200 dark:bg-white/10 dark:hover:bg-white/20
                   text-gray-700 dark:text-gray-200 transition-colors duration-150">
        <x-heroicon-o-building-office class="w-4 h-4 shrink-0" />
        <span class="max-w-[120px] truncate">{{ $active?->sigle ?? $active?->raison_sociale ?? 'Entreprise' }}</span>
        <x-heroicon-m-chevron-down class="w-3 h-3 opacity-60 transition-transform duration-150"
                                   ::class="{ 'rotate-180': open }" />
    </button>

    {{-- Dropdown --}}
    <div x-show="open"
         @click.outside="open = false"
         x-transition:enter="transition ease-out duration-100"
         x-transition:enter-start="opacity-0 scale-95"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-75"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-95"
         class="absolute right-0 top-full mt-2 z-50 min-w-[180px]
                rounded-xl border border-gray-200 dark:border-white/10
                bg-white dark:bg-gray-900 shadow-xl py-1">

        @foreach ($companies as $company)
            <form method="POST"
                  action="{{ route('filament.switch-company', $company->id) }}">
                @csrf
                <button type="submit"
                        class="w-full text-left px-3 py-2 text-sm flex items-center gap-2.5
                               hover:bg-gray-50 dark:hover:bg-white/5 transition-colors
                               {{ $company->id === $activeCompanyId
                                    ? 'font-semibold text-primary-600 dark:text-primary-400'
                                    : 'text-gray-700 dark:text-gray-300' }}">

                    @if ($company->id === $activeCompanyId)
                        <x-heroicon-s-check-circle class="w-4 h-4 text-primary-500 shrink-0" />
                    @else
                        <span class="w-4 h-4 shrink-0"></span>
                    @endif

                    <span class="truncate">{{ $company->sigle ?: $company->raison_sociale }}</span>
                </button>
            </form>
        @endforeach
    </div>
</div>
