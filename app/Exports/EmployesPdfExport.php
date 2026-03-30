<?php

namespace App\Exports;

use App\Models\Employe;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Response;

class EmployesPdfExport
{
    protected array $filters;

    public function __construct(array $filters = [])
    {
        $this->filters = $filters;
    }

    public function download(): Response|\Symfony\Component\HttpFoundation\StreamedResponse
    {
        $query = Employe::with(['poste', 'direction'])
            ->orderBy('nom')
            ->orderBy('prenoms');

        if (!empty($this->filters['statut'])) {
            $query->where('statut', $this->filters['statut']);
        }

        if (!empty($this->filters['direction_id'])) {
            $query->where('direction_id', $this->filters['direction_id']);
        }

        $employes = $query->get();

        $entreprise = \App\Models\Entreprise::withoutGlobalScopes()
            ->where('id', session('company_id', 1))
            ->first();

        $pdf = Pdf::loadView('pdf.liste-employes', [
            'employes'   => $employes,
            'entreprise' => $entreprise,
            'genereLe'   => now()->format('d/m/Y à H:i'),
        ])->setPaper('a4', 'landscape');

        return $pdf->download('liste-employes_' . now()->format('Y-m-d') . '.pdf');
    }
}
