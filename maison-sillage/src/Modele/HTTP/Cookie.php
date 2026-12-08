<?php
namespace App\MaisonSillage\Modele\HTTP;

class Cookie
{
    public static function enregistrer(string $cle, mixed $valeur, ?int $dureeExpiration = null): void
    {
        $expiration = $dureeExpiration === null ? 0 : time() + $dureeExpiration;
        setcookie($cle, serialize($valeur), $expiration);
    }

    public static function lire(string $cle): mixed
    {
        return unserialize($_COOKIE[$cle]);
    }

    public static function contient(string $cle): bool
    {
        return isset($_COOKIE[$cle]);
    }

    public static function supprimer(string $cle, string $path = ""): void
    {
        unset($_COOKIE[$cle]);
        setcookie($cle, "", ["expires" => 1, "path" => $path]);
    }
}
