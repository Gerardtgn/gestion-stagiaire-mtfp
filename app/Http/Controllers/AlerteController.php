<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use \Carbon\Carbon;
use App\Models\Stagiaire;

class AlerteController extends Controller
{
    public function index()
    {
        $aujourdhui = Carbon::now()->startOfDay();
        $dans30Jours = Carbon::now()->addDays(30)->endOfDay();

        // Récupérer les stagiaires actifs (non archivés)
        // dont la date de fin est dépassée ou dans les 30 prochains jours
        $stagiaires = Stagiaire::active() // scope : whereNull('archived_at')
            ->with(['departement', 'encadreur'])
            ->where(function ($query) use ($aujourdhui, $dans30Jours) {
                // Stages expirés (date_fin < aujourd'hui)
                $query->where('date_fin', '<', $aujourdhui)
                      // OU stages qui expirent dans les 30 jours
                      ->orWhereBetween('date_fin', [$aujourdhui, $dans30Jours]);
            })
            ->orderBy('date_fin', 'asc')
            ->get();

        // Transformer les stagiaires en alertes
        $alertes = $stagiaires->map(function ($stagiaire) use ($aujourdhui) {
            $dateFin = Carbon::parse($stagiaire->date_fin);
            $joursRestants = (int) $aujourdhui->diffInDays($dateFin, false);
            
            // Déterminer le niveau d'alerte
            if ($joursRestants < 0) {
                $niveau = 'danger';   // Stage expiré
                $titreAlerte = 'Stage expiré';
                $message = "Le stage de {$stagiaire->nom} est terminé depuis le {$dateFin->format('d M Y')}.";
            } elseif ($joursRestants <= 7) {
                $niveau = 'critical'; // Moins de 7 jours
                $titreAlerte = 'Stage expirant bientôt';
                $message = "Le stage de {$stagiaire->nom} arrive à expiration dans {$joursRestants} jour(s).";
            } elseif ($joursRestants <= 30) {
                $niveau = 'warning';  // 8 à 30 jours
                $titreAlerte = 'Stage expirant bientôt';
                $message = "Le stage de {$stagiaire->nom} expire dans {$joursRestants} jours.";
            } else {
                $niveau = 'info';     // Plus de 30 jours (ne devrait pas arriver)
                $titreAlerte = 'Stage expirant bientôt';
                $message = "Le stage de {$stagiaire->nom} expire dans {$joursRestants} jours.";
            }

            return [
                'id'              => $stagiaire->id,
                'stagiaire_id'    => $stagiaire->id,
                'stagiaire_nom'   => $stagiaire->nom,
                'stagiaire_email' => $stagiaire->email,
                'departement'     => $stagiaire->departement->nom ?? 'N/A',
                'encadreur'       => $stagiaire->encadreur->nom ?? 'N/A',
                'date_fin'        => $dateFin->format('d M Y'),
                'jours_restants'  => $joursRestants,
                'message'         => $message,
                'titre_alerte'    => $titreAlerte,
                'niveau'          => $niveau,
            ];
        });

        // Statistiques
        $totalAlertes = $alertes->count();
        $alertesExpirees = $alertes->where('niveau', 'danger')->count();
        $alertesCritiques = $alertes->where('niveau', 'critical')->count();
        $alertesApproche = $alertes->where('niveau', 'warning')->count();

        return view('dashboard.alertes.index', compact(
            'alertes',
            'totalAlertes',
            'alertesExpirees',
            'alertesCritiques',
            'alertesApproche'
        ));
    }
}
