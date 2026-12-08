<?php
namespace App\MaisonSillage\Lib;

use App\MaisonSillage\Modele\DataObject\Utilisateur;
use App\MaisonSillage\Modele\Repository\UtilisateurRepository;
use PDOException;

class VerificationEmail
{
    public static function envoiEmailValidation(Utilisateur $utilisateur): void
    {
        $loginURL = rawurlencode($utilisateur->getLogin());
        $nonceURL = rawurlencode($utilisateur->getNonce());
        $URLAbsolue = ConfigurationSite::getURLAbsolue();
        $lien = "$URLAbsolue?controleur=utilisateur&action=validerEmail&login=$loginURL&nonce=$nonceURL";

        $enTete = "MIME-Version: 1.0\r\nContent-type:text/html;charset=UTF-8\r\n";
        $corps = "<p>Bienvenue chez Maison Sillage !</p><p><a href=\"$lien\">Valider mon adresse email</a></p>";

        mail($utilisateur->getEmailAValider(), "Validation de votre adresse email", $corps, $enTete);

        if (ConfigurationSite::estEnModeDebug()) {
            MessageFlash::ajouter("info", "Mode debug – lien de validation : $lien");
        }
    }

    public static function traiterEmailValidation(string $login, string $nonce): bool
    {
        $repository = new UtilisateurRepository();
        $utilisateur = $repository->recupererParClePrimaire($login);

        if ($utilisateur === null || $utilisateur->getNonce() === null || $utilisateur->getNonce() !== $nonce) {
            return false;
        }
        $utilisateur->setEmail($utilisateur->getEmailAValider());
        $utilisateur->setEmailAValider(null);
        $utilisateur->setNonce(null);
        try {
            $repository->mettreAJour($utilisateur);
        } catch (PDOException) {
            return false;
        }
        return true;
    }

    public static function aValideEmail(Utilisateur $utilisateur): bool
    {
        return $utilisateur->getEmail() !== null;
    }

    public static function genererNonce(int $nbCaracteres = 32): string
    {
        $octetsAleatoires = random_bytes(ceil($nbCaracteres * 6 / 8));
        return substr(base64_encode($octetsAleatoires), 0, $nbCaracteres);
    }
}