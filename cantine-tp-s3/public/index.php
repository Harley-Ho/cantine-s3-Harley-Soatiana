<?php

require __DIR__ . '/../vendor/autoload.php';

use App\Database;
use App\ValidationDates;
use App\ValidationDelai;
use App\ValidationDisponibilite;
use App\ValidationSaisies;

Flight::set('flight.views.path', __DIR__ . '/../views');

// Page d'accueil : formulaire de réservation et liste des réservations.
Flight::route('GET /', function(){
    afficherAccueil(null,'',[],'2026-03-02');
});

function afficherAccueil(?string $message, string $type, array $saisie, string $dateJour): void
{
    $pdo=Database::connexion();
    Flight::render('accueil', [
        'reservations'=>$pdo->query('SELECT * FROM reservations ORDER BY date_debut, id')->fetchAll(),
        'menus'=>$pdo->query('SELECT code, libelle, prix FROM menus ORDER BY prix')->fetchAll(),
        'message'=>$message,
        'type'=>$type,
        'saisie'=>$saisie,
        'dateJour'=>$dateJour,
    ]);
}

Flight::route('POST /reserver',function () {
    $post=Flight::request()->data;

    $client=(string)($post['client']??'');
    $menu=(string)($post['menu']??'');
    $couverts=(string)($post['couverts']??'');
    $dateDebut=(string)($post['date_debut']??'');
    $dateFin=(string)($post['date_fin']??'');
    $dateJour=(string)($post['date_jour']??'');

    $saisie=[
        'client'=>$client,
        'menu'=>$menu,
        'couverts'=>$couverts,
        'date_debut'=>$dateDebut,
        'date_fin'=>$dateFin,
    ];

    $pdo=Database::connexion();

    $validationSaisies=new ValidationSaisies();
    $validationDates=new ValidationDates();
    $validationDelai=new ValidationDelai();
    $validationDisponibilite=new ValidationDisponibilite();

    $erreur=$validationSaisies->verifier($client,$menu,$couverts,$pdo);
    if($erreur!==null) {
        afficherAccueil($erreur,'erreur',$saisie,$dateJour);
        return;
    }

    $erreur=$validationDates->verifier($dateDebut,$dateFin);
    if($erreur!==null){
        afficherAccueil($erreur,'erreur',$saisie,$dateJour);
        return;
    }

    $erreur=$validationDelai->verifier($dateJour,$dateDebut);
    if($erreur!==null){
        afficherAccueil($erreur,'erreur',$saisie,$dateJour);
        return;
    }

    $erreur=$validationDisponibilite->verifier($dateDebut,$dateFin,$couverts,$pdo);
    if($erreur!==null){
        afficherAccueil($erreur,'erreur',$saisie,$dateJour);
        return;
    }

    $requete=$pdo->prepare('INSERT INTO reservations(client,menu,couverts,date_debut,date_fin,montant,statut,date_reservation)VALUES (?,?,?,?,?,0,\'confirmee\',?)');
    $requete->execute([
        trim($client),
        $menu,
        (int) $couverts,
        $dateDebut,
        $dateFin,
        $dateJour,
    ]);
    afficherAccueil('Réservation n°'.$pdo->lastInsertId().' enregistrée.','succes',[],$dateJour);
});

// Vos routes sont à ajouter ici, avant Flight::start() (voir ENONCE.md).
Flight::set('flight.debug',true);
Flight::set('flight.log_errors',true);
Flight::start();