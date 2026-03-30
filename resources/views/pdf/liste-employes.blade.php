<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
  body {
    font-family: DejaVu Sans, sans-serif;
    font-size: 9px;
    color: #333;
    margin: 0;
    padding: 15px 20px;
  }

  /* ── En-tête ── */
  .header {
    display: table;
    width: 100%;
    margin-bottom: 12px;
    border-bottom: 2px solid #1D4ED8;
    padding-bottom: 10px;
  }
  .header-left  { display: table-cell; width: 50%; vertical-align: middle; }
  .header-right { display: table-cell; width: 50%; text-align: right; vertical-align: middle; }

  .logo-text {
    font-size: 20px;
    font-weight: bold;
    color: #1D4ED8;
    letter-spacing: 3px;
  }
  .company-name { font-size: 11px; font-weight: bold; color: #1e3a5f; margin-top: 3px; }
  .header-meta  { font-size: 8px; color: #555; }

  .doc-title {
    font-size: 14px;
    font-weight: bold;
    text-align: center;
    color: #1D4ED8;
    text-transform: uppercase;
    letter-spacing: 2px;
    margin: 10px 0 14px 0;
  }

  /* ── Tableau ── */
  table {
    width: 100%;
    border-collapse: collapse;
    margin-top: 5px;
  }
  thead tr th {
    background-color: #1D4ED8;
    color: #ffffff;
    font-weight: bold;
    padding: 6px 7px;
    text-align: left;
    font-size: 8.5px;
    border: 1px solid #1a44c4;
  }
  tbody tr td {
    padding: 5px 7px;
    border: 1px solid #dde3f0;
    vertical-align: top;
  }
  tbody tr:nth-child(even) td {
    background-color: #f0f4ff;
  }
  tbody tr:nth-child(odd) td {
    background-color: #ffffff;
  }
  tbody tr:hover td {
    background-color: #e8eeff;
  }

  /* Badges statut */
  .badge {
    padding: 2px 6px;
    border-radius: 3px;
    font-size: 7.5px;
    font-weight: bold;
    display: inline-block;
  }
  .badge-actif    { background: #d1fae5; color: #065f46; }
  .badge-essai    { background: #dbeafe; color: #1e40af; }
  .badge-suspendu { background: #fef3c7; color: #92400e; }
  .badge-sorti    { background: #fee2e2; color: #991b1b; }
  .badge-stage    { background: #f3f4f6; color: #374151; }

  /* ── Footer ── */
  .footer {
    position: fixed;
    bottom: 10px;
    left: 0;
    right: 0;
    text-align: center;
    font-size: 7.5px;
    color: #888;
    border-top: 1px solid #ddd;
    padding-top: 5px;
  }

  .page-number:after {
    content: counter(page);
  }
  .page-total:after {
    content: counter(pages);
  }

  .summary {
    font-size: 8px;
    color: #555;
    margin-top: 4px;
    margin-bottom: 10px;
  }
  .summary strong { color: #1D4ED8; }
</style>
</head>
<body>

<div class="footer">
  RHPLUS — Liste des employés — Généré le {{ $genereLe }} &nbsp;|&nbsp;
  Page <span class="page-number"></span> / <span class="page-total"></span>
</div>

{{-- En-tête --}}
<div class="header">
  <div class="header-left">
    <div class="logo-text">RHPLUS</div>
    @if($entreprise)
      <div class="company-name">{{ $entreprise->raison_sociale }}</div>
      <div class="header-meta">{{ $entreprise->siege_social }}</div>
      @if($entreprise->telephone)
        <div class="header-meta">Tél : {{ $entreprise->telephone }}</div>
      @endif
    @endif
  </div>
  <div class="header-right">
    <div class="header-meta">Édité le : <strong>{{ $genereLe }}</strong></div>
    @if($entreprise)
      @if($entreprise->rccm)
        <div class="header-meta">RCCM : {{ $entreprise->rccm }}</div>
      @endif
      @if($entreprise->num_contribuable)
        <div class="header-meta">NCI : {{ $entreprise->num_contribuable }}</div>
      @endif
    @endif
  </div>
</div>

<div class="doc-title">Liste des Employés</div>

<div class="summary">
  Total : <strong>{{ $employes->count() }} employé(s)</strong>
  &nbsp;|&nbsp;
  Actifs : <strong>{{ $employes->where('statut.value', 'actif')->count() + $employes->filter(fn($e) => (string)$e->statut === 'actif')->count() }}</strong>
</div>

<table>
  <thead>
    <tr>
      <th style="width:9%">Matricule</th>
      <th style="width:18%">Nom complet</th>
      <th style="width:16%">Poste</th>
      <th style="width:14%">Direction</th>
      <th style="width:9%">Statut</th>
      <th style="width:11%">Date embauche</th>
      <th style="width:11%">Téléphone</th>
    </tr>
  </thead>
  <tbody>
    @forelse($employes as $employe)
      @php
        $statutVal = is_object($employe->statut) ? $employe->statut->value : (string)$employe->statut;
        $badgeClass = match($statutVal) {
            'actif'                     => 'badge-actif',
            'essai'                     => 'badge-essai',
            'suspendu'                  => 'badge-suspendu',
            'sorti'                     => 'badge-sorti',
            'stage_ecole', 'stage_pro'  => 'badge-stage',
            default                     => 'badge-stage',
        };
        $statutLabel = is_object($employe->statut) && method_exists($employe->statut, 'label')
            ? $employe->statut->label()
            : ucfirst($statutVal);
      @endphp
      <tr>
        <td>{{ $employe->matricule }}</td>
        <td><strong>{{ $employe->prenoms }} {{ $employe->nom }}</strong></td>
        <td>{{ $employe->poste?->intitule ?? '—' }}</td>
        <td>{{ $employe->direction?->libelle ?? '—' }}</td>
        <td><span class="badge {{ $badgeClass }}">{{ $statutLabel }}</span></td>
        <td>{{ $employe->date_embauche?->format('d/m/Y') ?? '—' }}</td>
        <td>{{ $employe->telephone ?? '—' }}</td>
      </tr>
    @empty
      <tr>
        <td colspan="7" style="text-align:center; color:#888; padding:20px;">
          Aucun employé trouvé.
        </td>
      </tr>
    @endforelse
  </tbody>
</table>

</body>
</html>
