<?php
namespace App;

use DateTime;

class ValidationDates
{
    public function verifier(string $dateDebut, string $dateFin)
    {
        $debut = $this->lireDate($dateDebut);
        $fin = $this->lireDate($dateFin);

        if ($debut === null || $fin === null) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }

        if ($fin < $debut) {
            return 'R2 : la date de fin ne peut pas être avant la date de début.';
        }

        if ($this->duree($dateDebut, $dateFin) > 5) {
            return 'R2 : la durée est d\'au plus 5 jours.';
        }

        return null;
    }

    public function duree(string $dateDebut, string $dateFin)
    {
        $a = new DateTime($dateDebut);
        $b = new DateTime($dateFin);

        return $a->diff($b)->days + 1;
    }

    private function lireDate(string $texte)
    {
        if (strlen($texte) !== 10 || $texte[4] !== '-' || $texte[7] !== '-') {
            return null;
        }

        $annee = substr($texte, 0, 4);
        $mois = substr($texte, 5, 2);
        $jour = substr($texte, 8, 2);

        if (!ctype_digit($annee) || !ctype_digit($mois) || !ctype_digit($jour)) {
            return null;
        }

        if (!checkdate((int) $mois, (int) $jour, (int) $annee)) {
            return null;
        }

        return new DateTime($texte);
    }
}