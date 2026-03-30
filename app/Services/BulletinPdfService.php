<?php
namespace App\Services;

use App\Models\BulletinPaie;
use Barryvdh\DomPDF\Facade\Pdf;

class BulletinPdfService
{
    protected array $moisLabels = [
        1=>'Janvier',2=>'Février',3=>'Mars',4=>'Avril',5=>'Mai',6=>'Juin',
        7=>'Juillet',8=>'Août',9=>'Septembre',10=>'Octobre',11=>'Novembre',12=>'Décembre',
    ];

    public function generer(BulletinPaie $bulletin): \Barryvdh\DomPDF\PDF
    {
        $bulletin->load(['employe.poste','employe.direction','employe.service','contrat']);
        $employe   = $bulletin->employe;
        $entreprise = \App\Models\Entreprise::find($bulletin->company_id);

        $pdf = Pdf::loadView('pdf.bulletin-paie', [
            'bulletin'   => $bulletin,
            'employe'    => $employe,
            'entreprise' => $entreprise,
            'moisLabel'  => $this->moisLabels[$bulletin->periode_mois] ?? $bulletin->periode_mois,
        ])->setPaper('a4', 'portrait');

        return $pdf;
    }

    public function sauvegarder(BulletinPaie $bulletin): string
    {
        $pdf  = $this->generer($bulletin);
        $path = "bulletins/{$bulletin->employe->matricule}_{$bulletin->periode_annee}_{$bulletin->periode_mois}.pdf";
        $fullPath = storage_path("app/public/{$path}");

        if (!is_dir(dirname($fullPath))) {
            mkdir(dirname($fullPath), 0755, true);
        }

        $pdf->save($fullPath);

        $bulletin->update(['pdf_path' => $path]);

        return $path;
    }
}
