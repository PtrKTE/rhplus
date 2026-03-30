<?php

namespace App\Providers;

use App\Models\Absence;
use App\Models\Avenant;
use App\Models\BulletinPaie;
use App\Models\Conge;
use App\Models\Contrat;
use App\Models\Employe;
use App\Models\ObjectifCommercial;
use App\Models\Utilisateur;
use App\Observers\AbsenceObserver;
use App\Observers\AvenantObserver;
use App\Observers\CongeObserver;
use App\Observers\ContratObserver;
use App\Policies\BulletinPaiePolicy;
use App\Policies\CongePolicy;
use App\Policies\ContratPolicy;
use App\Policies\EmployePolicy;
use App\Policies\ObjectifCommercialPolicy;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Contrat::observe(ContratObserver::class);
        Conge::observe(CongeObserver::class);
        Absence::observe(AbsenceObserver::class);
        Avenant::observe(AvenantObserver::class);

        // Bypass all policy checks for super_admin
        Gate::before(function (Utilisateur $user, string $ability) {
            if ($user->hasRole('super_admin')) {
                return true;
            }
        });

        // Register model policies
        Gate::policy(Employe::class, EmployePolicy::class);
        Gate::policy(Contrat::class, ContratPolicy::class);
        Gate::policy(Conge::class, CongePolicy::class);
        Gate::policy(BulletinPaie::class, BulletinPaiePolicy::class);
        Gate::policy(ObjectifCommercial::class, ObjectifCommercialPolicy::class);
    }
}
