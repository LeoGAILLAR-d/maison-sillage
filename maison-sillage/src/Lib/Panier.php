<?php
namespace App\MaisonSillage\Lib;

use App\MaisonSillage\Modele\HTTP\Session;

class Panier
{
    private static string $clePanier = "_panier";

    public static function lireIdentifiants(): array
    {
        $session = Session::getInstance();
        return $session->contient(self::$clePanier) ? $session->lire(self::$clePanier) : [];
    }

    public static function contient(int $idProduit): bool
    {
        return in_array($idProduit, self::lireIdentifiants(), true);
    }

    public static function ajouter(int $idProduit): void
    {
        $ids = self::lireIdentifiants();
        if (!in_array($idProduit, $ids, true)) {
            $ids[] = $idProduit;
            Session::getInstance()->enregistrer(self::$clePanier, $ids);
        }
    }

    public static function retirer(int $idProduit): void
    {
        $ids = [];
        foreach (self::lireIdentifiants() as $id) {
            if ($id !== $idProduit) {
                $ids[] = $id;
            }
        }
        Session::getInstance()->enregistrer(self::$clePanier, $ids);
    }

    public static function vider(): void
    {
        Session::getInstance()->supprimer(self::$clePanier);
    }

    public static function nombreArticles(): int
    {
        return count(self::lireIdentifiants());
    }
}
