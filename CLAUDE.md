# RHPLUS — Guide Claude Code

## Présentation

**RHPLUS** est un système de gestion RH multi-tenant développé pour **C2P SA** (Côte d'Ivoire).
Stack : Laravel 12 · Filament 3 · Livewire 3 · Spatie Permission (teams) · MySQL

---

## Workflow Git

| Branche   | Usage                                      |
|-----------|--------------------------------------------|
| `develop` | Développement quotidien — tous les commits |
| `main`    | Releases stables uniquement (tags v1.x.x)  |

```bash
# Développement quotidien
git checkout develop
# ... code, commits ...
git push

# Release stable
git checkout main
git merge develop
git push
git tag -a v1.2.0 -m "description"
git push origin v1.2.0
git checkout develop   # toujours revenir sur develop
```

---

## Démarrage du serveur

```bash
# Depuis /Applications/MAMP/htdocs/rhplus
/Applications/MAMP/bin/php/php8.4.18/bin/php artisan serve --port=8001
```

> MAMP doit être démarré (MySQL sur le port **8889**, socket `/Applications/MAMP/tmp/mysql/mysql.sock`)

---

## Accès & Identifiants

| Panneau        | URL                                    | Email                  | Mot de passe  | Rôle        |
|----------------|----------------------------------------|------------------------|---------------|-------------|
| **Admin**      | http://localhost:8001/admin            | admin@rhplus.ci        | Admin@2025!   | super_admin |
| **RH**         | http://localhost:8001/admin            | rh@rhplus.ci           | Rh@2025!      | rh          |
| **Direction**  | http://localhost:8001/direction        | direction@rhplus.ci    | Dir@2025!     | direction   |
| **Espace**     | http://localhost:8001/espace           | *(employé)*            | —             | employé     |
| **Superviseur**| http://localhost:8001/superviseur      | *(superviseur)*        | —             | superviseur |

---

## Architecture Multi-Panels Filament

```
app/Filament/
├── Resources/          # Resources partagées (Admin + RH)
│   ├── EmployeResource
│   ├── ContratResource
│   ├── CongeResource
│   ├── AbsenceResource
│   ├── BulletinPaieResource
│   ├── EvaluationResource
│   ├── FormationResource
│   └── ... (20 resources total)
├── Espace/             # Panel employé self-service
│   ├── MesAbsencesResource
│   ├── MesBulletinsResource
│   ├── MesCongesResource
│   └── MesContratsResource
├── Direction/          # Panel direction / reporting
│   ├── EffectifResource
│   ├── ContratDirectionResource
│   ├── ObjectifDirectionResource
│   └── RapportCongesResource
└── Superviseur/        # Panel chef d'équipe
    ├── MonEquipeResource
    ├── ValidationCongesResource
    ├── ValidationAbsencesResource
    └── ObjectifsEquipeResource

app/Providers/Filament/
├── AdminPanelProvider.php       → /admin
├── EspacePanelProvider.php      → /espace
├── DirectionPanelProvider.php   → /direction
└── SuperviseurPanelProvider.php → /superviseur
```

---

## Modèles principaux

```
app/Models/
├── Entreprise.php          # Entité multi-tenant (company_id)
├── Utilisateur.php         # Auth Filament (Spatie Permission)
├── Employe.php             # Fiche employé complète
├── Contrat.php             # CDI/CDD avec alertes
├── Absence.php             # Gestion absences
├── Conge.php               # Congés avec soldes
├── SoldeConge.php          # Compteur de soldes
├── BulletinPaie.php        # Bulletin de paie
├── Direction.php           # Organigramme
├── Service.php / Equipe.php / Poste.php
├── Evaluation.php / Formation.php
├── ObjectifCommercial.php
└── Document.php
```

Tous les modèles utilisent le trait `BelongsToCompany` (isolation par `company_id`).

---

## Services métier

```
app/Services/
├── PaieCalculator.php      # Calcul bulletins de paie
├── ContratGenerator.php    # Génération PDF contrats (DomPDF/PHPWord)
├── BulletinPdfService.php  # Export PDF bulletins
└── AlerteCDDService.php    # Alertes expiration CDD
```

---

## Base de données

- **DB** : `rhplus` · MySQL sur `127.0.0.1:8889` · user `root` / `root`
- **Socket** : `/Applications/MAMP/tmp/mysql/mysql.sock`
- 20 migrations custom + tables Spatie + Activity Log + Telescope
- Seeders : EntrepriseSeeder → PartenairesSeeder → DirectionSeeder → PostesSeeder → EquipesSeeder → TypesAbsenceSeeder → JoursFeriesSeeder → RolesPermissionsSeeder → UtilisateursSeeder

```bash
# Réinitialiser la base
php artisan migrate:fresh --seed
```

---

## Packages clés

| Package | Usage |
|---------|-------|
| `filament/filament ^3.0` | Interface admin |
| `spatie/laravel-permission ^6.0` | RBAC multi-tenant (teams) |
| `spatie/laravel-activitylog ^4.0` | Journal d'activité |
| `barryvdh/laravel-dompdf ^3.0` | Export PDF |
| `phpoffice/phpword ^1.0` | Génération Word |
| `maatwebsite/excel ^3.0` | Import/Export Excel |
| `laravel/horizon ^5.0` | Queue management |
| `livewire/livewire ^3.0` | Composants réactifs |

---

## Commandes utiles

```bash
# Lancer le serveur
php artisan serve --port=8001

# Lancer les queues
php artisan queue:work

# Horizon (dashboard queues)
php artisan horizon

# Vite (assets)
npm run dev

# Générer alertes CDD
php artisan app:check-cdd-alerts

# Tinker
php artisan tinker
```

---

## Company Switcher (v1.1.0)

Le `super_admin` peut basculer entre entreprises sans déconnexion via un dropdown dans la topbar.

**Fichiers clés :**
- `app/Http/Controllers/CompanySwitchController.php` — route POST, met à jour la session
- `app/Http/Middleware/SetActiveCompany.php` — skip l'écrasement si `session('company_switched') = true`
- `app/Livewire/CompanySwitcher.php` — composant topbar ; vérifie le rôle via requête directe `model_has_roles` (pas `hasRole()` de Spatie — sensible au cache de team)
- `resources/views/livewire/company-switcher.blade.php` — dropdown Alpine.js
- `routes/web.php` — route `filament.switch-company`

**Règle importante :** ne jamais utiliser `hasRole()` de Spatie dans le CompanySwitcher.
Toujours interroger directement `DB::table('model_has_roles')` avec `team_id = $user->company_id`.
Raison : après un switch, le cache Spatie est construit par le middleware avec le team de session (CPF),
et `hasRole('super_admin')` renvoie false même après `setPermissionsTeamId()`.

---

## Données de référence

| Entreprise | ID | Sigle  | Rôle admin           |
|------------|----|--------|----------------------|
| C2P SA     | 1  | C2P SA | admin@rhplus.ci      |
| CPF        | 2  | CPF    | (switcher depuis C2P)|

- **271 employés importés** : 202 C2P + 69 CPF (fichiers dans `Docs/`)
- Seeder dédié : `database/seeders/CpfFaesSeeder.php` (CPF + FAES + postes/directions)

---

## Conventions du projet

- **Multi-tenant** : toujours filtrer par `company_id` via le trait `BelongsToCompany`
- **Middleware** `SetActiveCompany` : injecté dans chaque panel Filament pour isoler les données
- **Rôles** : `super_admin`, `rh`, `direction`, `superviseur`, `employe`
- **Locale** : `fr` · Timezone : `Africa/Abidjan`
- **PHP** : 8.4 (chemin MAMP : `/Applications/MAMP/bin/php/php8.4.18/bin/php`)
- **Laravel 12** : disk `local` → root `storage/app/private/` (utiliser `Storage::disk('local')->path()`)
- **Import Excel** : champs nullable uniques (cni_numero, num_cnps, banque_compte) → convertir `''` en `null`
