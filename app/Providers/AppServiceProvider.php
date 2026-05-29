<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\View;
use Carbon\Carbon;
use App\Models\Stagiaire;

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
        // Partager les alertes avec toutes les vues
        View::composer('*', function ($view) {
            $alertesHeader = $this->getHeaderAlertes();
            $view->with('alertesHeader', $alertesHeader);
        });
    }

    /**
     * Récupère les 4 premières alertes pour le header
     */
    private function getHeaderAlertes()
    {
        $aujourdhui = Carbon::now()->startOfDay();
        $dans30Jours = Carbon::now()->addDays(30)->endOfDay();

        // Récupérer les stagiaires actifs dont la date de fin est dépassée ou dans les 30 prochains jours
        $stagiaires = Stagiaire::active()
            ->with(['departement', 'encadreur'])
            ->where(function ($query) use ($aujourdhui, $dans30Jours) {
                $query->where('date_fin', '<', $aujourdhui)
                      ->orWhereBetween('date_fin', [$aujourdhui, $dans30Jours]);
            })
            ->orderBy('date_fin', 'asc')
            ->get();

        // Transformer en alertes
        $alertes = $stagiaires->map(function ($stagiaire) use ($aujourdhui) {
            $dateFin = Carbon::parse($stagiaire->date_fin);
            $joursRestants = (int) $aujourdhui->diffInDays($dateFin, false);

            // Déterminer le niveau et les couleurs
            if ($joursRestants < 0) {
                $niveau = 'danger';
                $couleur = 'amber';
                $icon = 'warning';
                $titre = 'Stage expiré';
                $message = "Le stage est terminé depuis le {$dateFin->format('d M Y')}.";
            } elseif ($joursRestants <= 7) {
                $niveau = 'critical';
                $couleur = 'red';
                $icon = 'urgent';
                $titre = 'Stage expire très bientôt';
                $message = "Expire dans {$joursRestants} jour(s).";
            } else {
                $niveau = 'warning';
                $couleur = 'blue';
                $icon = 'info';
                $titre = 'Stage expire bientôt';
                $message = "Expire dans {$joursRestants} jours.";
            }

            return [
                'id'              => $stagiaire->id,
                'stagiaire_id'    => $stagiaire->id,
                'stagiaire_nom'   => $stagiaire->nom,
                'departement'     => $stagiaire->departement->nom ?? 'N/A',
                'encadreur'       => $stagiaire->encadreur->nom ?? 'N/A',
                'date_fin'        => $dateFin->format('d M Y'),
                'jours_restants'  => $joursRestants,
                'message'         => $message,
                'titre_alerte'    => $titre,
                'niveau'          => $niveau,
                'couleur'         => $couleur,
                'icon'            => $icon,
            ];
        });

        // Retourner les 4 premières alertes
        return $alertes->take(4);
    }
}
