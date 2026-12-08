<?php
namespace App\MaisonSillage\Lib;

use App\MaisonSillage\Modele\HTTP\Session;

class ConnexionUtilisateur
{
    private static string $cleConnexion = "_utilisateurConnecte";
    private static string $cleAdmin = "_estAdmin";

    public static function connecter(string $loginUtilisateur, bool $estAdmin = false): void
    {
        $session = Session::getInstance();

        session_regenerate_id(true);
        $session->enregistrer(self::$cleConnexion, $loginUtilisateur);
        $session->enregistrer(self::$cleAdmin, $estAdmin);
    }

    public static function estConnecte(): bool
    {
        return Session::getInstance()->contient(self::$cleConnexion);
    }

    public static function deconnecter(): void
    {
        $session = Session::getInstance();
        $session->supprimer(self::$cleConnexion);
        $session->supprimer(self::$cleAdmin);
    }

    public static function getLoginUtilisateurConnecte(): ?string
    {
        return self::estConnecte() ? Session::getInstance()->lire(self::$cleConnexion) : null;
    }

    public static function estUtilisateur(string $login): bool
    {
        return self::estConnecte() && self::getLoginUtilisateurConnecte() === $login;
    }

    public static function estAdministrateur(): bool
    {
        $session = Session::getInstance();
        return self::estConnecte()
            && $session->contient(self::$cleAdmin)
            && (bool)$session->lire(self::$cleAdmin);
    }
}