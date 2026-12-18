<?php
namespace App;

use DateTime;
use PDO;

class ValidationDisponibilite{
    public function verifier(string $dateDebut,string $dateFin,string $couverts,PDO $pdo){
        $validationDates=new ValidationDates();
        $nbJours=$validationDates->duree($dateDebut, $dateFin);
        $requete=$pdo->prepare("SELECT SUM(couverts) FROM reservations WHERE statut='confirmee' AND date_debut<=? AND date_fin>=?");

        for($i=0;$i<$nbJours;$i++){
            $jour=(new DateTime($dateDebut.'+'.$i.' days'))->format('Y-m-d');
            $requete->execute([$jour, $jour]);
            $deja = (int) $requete->fetchColumn();

            if ($deja + (int) $couverts > 120) {
                return 'R4 : plus assez de places le ' . $jour . ' (' . $deja . ' couverts déjà réservés sur 120).';
            }
        }

        return null;
    }
}