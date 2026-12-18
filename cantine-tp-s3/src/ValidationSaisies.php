<?php
namespace App;
use PDO;

class ValidationSaisies
{
    public function verifier(string $client, string $menu, string $couverts, PDO $pdo)
    {
        //1 à 40 caractères
        $longueur = strlen(trim($client));
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit compter de 1 à 40 caractères.';
        }

        // Couverts 1 à 50
        $couverts = trim($couverts);
        if (!ctype_digit($couverts) || (int) $couverts < 1|| (int) $couverts > 50) {
            return 'R1 : le nombre de couverts par jour doit être un entier de 1 à 50.';
        }

        // Menu existe dans la table menus
        $requete = $pdo->prepare('SELECT * FROM menus WHERE code = ?');
        $requete->execute([$menu]);
        if ($requete->fetchColumn() === false) {
            return 'R1 : ce menu n\'existe pas.';
        }

        return null;
    }
}