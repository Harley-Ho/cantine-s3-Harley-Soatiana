<?php
namespace App;

use DateTime;

class ValidationDelai{
    public function verifier(string $dateJour,string $dateDebut){
        $jours=(int)(new DateTime($dateJour))->diff(new DateTime($dateDebut))->format('%r%a');
        if($jours<2) {
            return 'R3 : la réservation doit commencer au moins 2 jours après la date du jour.';
        }
        return null;
    }
}