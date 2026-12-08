<?php
namespace App\MaisonSillage\Controleur;

use App\MaisonSillage\Lib\ConnexionUtilisateur;
use App\MaisonSillage\Lib\MessageFlash;
use App\MaisonSillage\Lib\Panier;
use App\MaisonSillage\Modele\Repository\CommandeRepository;
use App\MaisonSillage\Modele\Repository\ProduitRepository;

class ControleurPanier extends ControleurGenerique
{
    public static function afficher(): void
    {
        $produits = (new ProduitRepository())->recupererParIdentifiants(Panier::lireIdentifiants());
        self::afficherPage("Mon coffret", "panier/panier.php", ["produits" => $produits]);
    }

    public static function ajouter(): void
    {
        $produit = isset($_REQUEST['id']) ? (new ProduitRepository())->recupererParClePrimaire($_REQUEST['id']) : null;
        if ($produit === null) {
            MessageFlash::ajouter("danger", "Parfum inexistant");
            self::rediriger("produit", "afficherListe");
        }
        if (Panier::contient($produit->getId())) {
            MessageFlash::ajouter("info", "Ce parfum est déjà dans votre coffret");
        } else {
            Panier::ajouter($produit->getId());
            MessageFlash::ajouter("success", "« " . $produit->getNom() . " » a été ajouté à votre coffret");
        }
        self::rediriger("panier", "afficher");
    }

    public static function retirer(): void
    {
        if (isset($_REQUEST['id'])) {
            Panier::retirer((int)$_REQUEST['id']);
            MessageFlash::ajouter("success", "Le parfum a été retiré de votre coffret");
        }
        self::rediriger("panier", "afficher");
    }

    public static function valider(): void
    {
        if (!ConnexionUtilisateur::estConnecte()) {
            MessageFlash::ajouter("warning", "Connectez-vous pour valider votre coffret");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        $produits = (new ProduitRepository())->recupererParIdentifiants(Panier::lireIdentifiants());
        if (empty($produits)) {
            MessageFlash::ajouter("warning", "Votre coffret est vide");
            self::rediriger("panier", "afficher");
        }
        $idCommande = (new CommandeRepository())->creerCommande(
            ConnexionUtilisateur::getLoginUtilisateurConnecte(), $produits
        );
        Panier::vider();
        MessageFlash::ajouter("success", "Merci ! Votre commande n°$idCommande est confirmée");
        self::rediriger("commande", "afficherDetail", ["id" => $idCommande]);
    }
}
