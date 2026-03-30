<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
  body { font-family: DejaVu Sans, sans-serif; font-size: 10px; color: #333; margin: 0; padding: 20px; }
  .header { display: table; width: 100%; margin-bottom: 15px; border-bottom: 2px solid #1e3a5f; padding-bottom: 10px; }
  .header-left { display: table-cell; width: 60%; }
  .header-right { display: table-cell; width: 40%; text-align: right; }
  .company-name { font-size: 14px; font-weight: bold; color: #1e3a5f; }
  .bulletin-title { font-size: 16px; font-weight: bold; text-align: center; margin: 15px 0; color: #1e3a5f; text-transform: uppercase; letter-spacing: 2px; }
  .section { margin-bottom: 12px; }
  .section-title { background: #1e3a5f; color: white; padding: 4px 8px; font-weight: bold; font-size: 10px; margin-bottom: 5px; }
  table { width: 100%; border-collapse: collapse; }
  table td, table th { padding: 3px 6px; border: 1px solid #ddd; }
  table th { background: #f0f4f8; font-weight: bold; text-align: left; }
  .amount { text-align: right; font-weight: bold; }
  .total-row { background: #f0f4f8; font-weight: bold; }
  .net-row { background: #1e3a5f; color: white; font-size: 12px; }
  .footer { margin-top: 20px; border-top: 1px solid #ddd; padding-top: 10px; font-size: 8px; color: #777; text-align: center; }
  .info-grid { display: table; width: 100%; }
  .info-cell { display: table-cell; width: 50%; padding: 2px 0; }
  .label { color: #666; }
</style>
</head>
<body>

<div class="header">
  <div class="header-left">
    <div class="company-name">{{ $entreprise->raison_sociale }}</div>
    <div>{{ $entreprise->siege_social }}</div>
    <div>Tél : {{ $entreprise->telephone }}</div>
    <div>RCCM : {{ $entreprise->rccm }} | NCI : {{ $entreprise->num_contribuable }}</div>
  </div>
  <div class="header-right">
    <div><span class="label">Matricule :</span> <strong>{{ $employe->matricule }}</strong></div>
    <div><span class="label">Période :</span> <strong>{{ $moisLabel }} {{ $bulletin->periode_annee }}</strong></div>
    <div><span class="label">Poste :</span> {{ $employe->poste?->intitule }}</div>
    <div><span class="label">Direction :</span> {{ $employe->direction?->libelle }}</div>
  </div>
</div>

<div class="bulletin-title">Bulletin de Paie — {{ $moisLabel }} {{ $bulletin->periode_annee }}</div>

<div class="section">
  <div class="section-title">Informations Employé</div>
  <div class="info-grid">
    <div class="info-cell"><span class="label">Nom complet :</span> <strong>{{ $employe->prenoms }} {{ $employe->nom }}</strong></div>
    <div class="info-cell"><span class="label">Date d'embauche :</span> {{ $employe->date_embauche?->format('d/m/Y') }}</div>
    <div class="info-cell"><span class="label">N° CNPS :</span> {{ $employe->num_cnps }}</div>
    <div class="info-cell"><span class="label">N° CMU :</span> {{ $employe->num_cmu }}</div>
    <div class="info-cell"><span class="label">Situation familiale :</span> {{ $employe->situation_familiale }}</div>
    <div class="info-cell"><span class="label">Nb parts IGR :</span> {{ $employe->nb_parts_igr }}</div>
  </div>
</div>

<div class="section">
  <div class="section-title">Rémunération</div>
  <table>
    <tr><th>Libellé</th><th class="amount">Montant (FCFA)</th></tr>
    <tr><td>Salaire de base</td><td class="amount">{{ number_format($bulletin->salaire_base, 0, ',', ' ') }}</td></tr>
    @if($bulletin->anciennete > 0)
    <tr><td>Ancienneté</td><td class="amount">{{ number_format($bulletin->anciennete, 0, ',', ' ') }}</td></tr>
    @endif
    @if($bulletin->sursalaire > 0)
    <tr><td>Sursalaire</td><td class="amount">{{ number_format($bulletin->sursalaire, 0, ',', ' ') }}</td></tr>
    @endif
    @if($bulletin->primes > 0)
    <tr><td>Primes diverses</td><td class="amount">{{ number_format($bulletin->primes, 0, ',', ' ') }}</td></tr>
    @endif
    @if($bulletin->deduction_absence > 0)
    <tr><td>Déduction absences</td><td class="amount" style="color:red">- {{ number_format($bulletin->deduction_absence, 0, ',', ' ') }}</td></tr>
    @endif
    <tr class="total-row"><td>TOTAL BRUT</td><td class="amount">{{ number_format($bulletin->total_brut, 0, ',', ' ') }}</td></tr>
  </table>
</div>

<div class="section">
  <div class="section-title">Retenues</div>
  <table>
    <tr><th>Libellé</th><th class="amount">Montant (FCFA)</th></tr>
    <tr><td>ITS / CN</td><td class="amount">{{ number_format($bulletin->retenue_its, 0, ',', ' ') }}</td></tr>
    @if($bulletin->retenue_ricf > 0)
    <tr><td>RICF</td><td class="amount">{{ number_format($bulletin->retenue_ricf, 0, ',', ' ') }}</td></tr>
    @endif
    <tr><td>CNPS salarié (6,3%)</td><td class="amount">{{ number_format($bulletin->retenue_cr, 0, ',', ' ') }}</td></tr>
    <tr class="total-row"><td>TOTAL RETENUES</td><td class="amount">{{ number_format($bulletin->total_retenues, 0, ',', ' ') }}</td></tr>
  </table>
</div>

<div class="section">
  <table>
    <tr><td>Premier Net</td><td class="amount">{{ number_format($bulletin->premier_net, 0, ',', ' ') }}</td></tr>
    <tr><td>Indemnité de transport</td><td class="amount">{{ number_format($bulletin->indemnite_transport, 0, ',', ' ') }}</td></tr>
    <tr class="net-row"><td><strong>NET À PAYER</strong></td><td class="amount"><strong>{{ number_format($bulletin->salaire_net, 0, ',', ' ') }} FCFA</strong></td></tr>
  </table>
</div>

<div class="section" style="margin-top:15px">
  <div class="section-title">Cotisations Patronales (informatif)</div>
  <table>
    <tr><th>Libellé</th><th class="amount">Montant (FCFA)</th></tr>
    <tr><td>CNPS patronal (PF + AT + Retraite)</td><td class="amount">{{ number_format($bulletin->cnps_patronal, 0, ',', ' ') }}</td></tr>
  </table>
</div>

<div style="margin-top:20px; display:table; width:100%">
  <div style="display:table-cell; width:50%">
    <div class="label">Date de paiement :</div>
    <div style="border-bottom:1px solid #999; width:80%; margin-top:20px;"></div>
  </div>
  <div style="display:table-cell; width:50%; text-align:right">
    <div class="label">Signature employeur</div>
    <div style="border-bottom:1px solid #999; width:80%; margin-top:20px; margin-left:auto;"></div>
  </div>
</div>

<div class="footer">
  Document généré par RHPLUS — {{ now()->format('d/m/Y à H:i') }} — Confidentiel
</div>

</body>
</html>
