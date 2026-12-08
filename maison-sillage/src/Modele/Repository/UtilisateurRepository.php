<?php
namespace App\MaisonSillage\Modele\Repository;

use App\MaisonSillage\Modele\DataObject\AbstractDataObject;
use App\MaisonSillage\Modele\DataObject\Utilisateur;

class UtilisateurRepository extends AbstractRepository
{
    protected function getNomTable(): string
    {
        return "p_utilisateur";
    }

    protected function getNomClePrimaire(): string
    {
        return "login";
    }

    protected function getNomsColonnes(): array
    {
        return ["login", "nom", "prenom", "mdpHache", "estAdmin", "email", "emailAValider", "nonce"];
    }

    protected function construireDepuisTableauSQL(array $tab): Utilisateur
    {
        return new Utilisateur(
            $tab["login"], $tab["nom"], $tab["prenom"], $tab["mdpHache"],
            $tab["estAdmin"],
            $tab["email"], $tab["emailAValider"], $tab["nonce"]
        );
    }

    protected function formatTableauSQL(AbstractDataObject $utilisateur): array
    {
        return [
            "loginTag" => $utilisateur->getLogin(),
            "nomTag" => $utilisateur->getNom(),
            "prenomTag" => $utilisateur->getPrenom(),
            "mdpHacheTag" => $utilisateur->getMdpHache(),
            "estAdminTag" => $utilisateur->isEstAdmin() ? 1 : 0,
            "emailTag" => $utilisateur->getEmail(),
            "emailAValiderTag" => $utilisateur->getEmailAValider(),
            "nonceTag" => $utilisateur->getNonce(),
        ];
    }
}
