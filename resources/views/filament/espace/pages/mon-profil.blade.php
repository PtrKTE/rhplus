<x-filament-panels::page>
    @if($this->getEmploye())
        {{ $this->profilInfolist }}
    @else
        <div class="text-center py-12">
            <x-heroicon-o-exclamation-triangle class="mx-auto h-12 w-12 text-warning-500" />
            <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">Profil non lié</h3>
            <p class="mt-1 text-sm text-gray-500">Votre compte utilisateur n'est pas encore lié à un dossier employé. Contactez le service RH.</p>
        </div>
    @endif
</x-filament-panels::page>
