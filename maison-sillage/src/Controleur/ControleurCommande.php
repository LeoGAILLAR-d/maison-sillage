<?php
namespace App\MaisonSillage\Controleur;

use App\MaisonSillage\Lib\ConnexionUtilisateur;
use App\MaisonSillage\Lib\MessageFlash;
use App\MaisonSillage\Modele\Repository\CommandeRepository;

class ControleurCommande extends ControleurGenerique
{
    private static function verifierConnecte(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Connectez-vous pour voir vos commandes");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
    }

    public static function afficherListe(): void
    {
        self::verifierConnecte();
        $commandes = (new CommandeRepository())->recupererParUtilisateur(
            ConnexionUtilisateur::getLoginUtilisateurConnecte()
        );
        self::afficherPage("Mes commandes", "commande/liste.php", ["commandes" => $commandes]);
    }

    public static function afficherDetail(): void
    {
        self::verifierConnecte();
        $commande = isset($_REQUEST['id']) ? (new CommandeRepository())->recupererParClePrimaire($_REQUEST['id']) : null;

        if ($commande === null
            || (!ConnexionUtilisateur::estUtilisateur($commande->getLoginUtilisateur())
                && !ConnexionUtilisateur::estAdministrateur())) {
            MessageFlash::ajouter("danger", "Commande inexistante");
            self::rediriger("commande", "afficherListe");
        }
        self::afficherPage("Commande n°" . $commande->getId(), "commande/detail.php", ["commande" => $commande]);
    }
}
