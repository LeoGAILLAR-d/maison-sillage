<?php
namespace App\MaisonSillage\Controleur;

use App\MaisonSillage\Lib\ConnexionUtilisateur;
use App\MaisonSillage\Lib\MessageFlash;
use App\MaisonSillage\Modele\DataObject\Produit;
use App\MaisonSillage\Modele\Repository\ProduitRepository;

class ControleurProduit extends ControleurGenerique
{
    private static array $themes = [
        "cuir-de-minuit" => "Cuir de Minuit (cuir, nuit, or)",
        "figue-nue" => "Figue Nue (vert, lait, figuier)",
        "brume-iris" => "Brume d'Iris (poudré, lilas)",
        "sel-mediterranee" => "Sel de Méditerranée (marin, bleu)",
        "encens-fume" => "Encens Fumé (fumée, braise)",
        "neroli-solaire" => "Néroli Solaire (agrumes, soleil)",
        "classique" => "Classique (sobre)",
    ];

    public static function afficherListe(): void
    {
        self::afficherPage("La collection", "produit/liste.php",
            ["produits" => (new ProduitRepository())->recuperer()]);
    }

    public static function afficherDetail(): void
    {
        if (!isset($_REQUEST['id'])) {
            MessageFlash::ajouter("danger", "Parfum manquant");
            self::rediriger("produit", "afficherListe");
        }
        $produit = (new ProduitRepository())->recupererParClePrimaire($_REQUEST['id']);
        if ($produit === null) {
            MessageFlash::ajouter("warning", "Ce parfum n'existe pas");
            self::rediriger("produit", "afficherListe");
        }
        self::afficherPage($produit->getNom(), "produit/detail.php",
            ["produit" => $produit, "themePage" => $produit->getTheme()]);
    }

    private static function verifierAdministrateur(): void
    {
        if (!ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter("danger", "Action réservée aux administrateurs");
            self::rediriger("produit", "afficherListe");
        }
    }

    public static function afficherFormulaireCreation(): void
    {
        self::verifierAdministrateur();
        self::afficherPage("Nouveau parfum", "produit/formulaire.php",
            ["produit" => null, "themes" => self::$themes]);
    }

    public static function creerDepuisFormulaire(): void
    {
        self::verifierAdministrateur();
        $produit = self::construireDepuisFormulaire($_REQUEST);
        if ($produit === null) {
            MessageFlash::ajouter("warning", "Données du formulaire manquantes ou invalides");
            self::rediriger("produit", "afficherFormulaireCreation");
        }
        if (!(new ProduitRepository())->ajouter($produit)) {
            MessageFlash::ajouter("warning", "Échec de l'enregistrement");
            self::rediriger("produit", "afficherFormulaireCreation");
        }
        MessageFlash::ajouter("success", "Le parfum a bien été créé");
        self::rediriger("produit", "afficherListe");
    }

    public static function afficherFormulaireMiseAJour(): void
    {
        self::verifierAdministrateur();
        $produit = isset($_REQUEST['id']) ? (new ProduitRepository())->recupererParClePrimaire($_REQUEST['id']) : null;
        if ($produit === null) {
            MessageFlash::ajouter("danger", "Parfum inexistant");
            self::rediriger("produit", "afficherListe");
        }
        self::afficherPage("Modifier " . $produit->getNom(), "produit/formulaire.php",
            ["produit" => $produit, "themes" => self::$themes]);
    }

    public static function mettreAJour(): void
    {
        self::verifierAdministrateur();
        $repository = new ProduitRepository();
        if (!isset($_REQUEST['id']) || $repository->recupererParClePrimaire($_REQUEST['id']) === null) {
            MessageFlash::ajouter("danger", "Parfum inexistant");
            self::rediriger("produit", "afficherListe");
        }
        $produit = self::construireDepuisFormulaire($_REQUEST);
        if ($produit === null) {
            MessageFlash::ajouter("warning", "Données du formulaire manquantes ou invalides");
            self::rediriger("produit", "afficherFormulaireMiseAJour", ["id" => $_REQUEST['id']]);
        }
        $repository->mettreAJour($produit);
        MessageFlash::ajouter("success", "Le parfum a bien été modifié");
        self::rediriger("produit", "afficherDetail", ["id" => $produit->getId()]);
    }

    public static function supprimer(): void
    {
        self::verifierAdministrateur();
        if (!isset($_REQUEST['id']) || !(new ProduitRepository())->supprimer($_REQUEST['id'])) {
            MessageFlash::ajouter("danger", "Parfum inexistant");
        } else {
            MessageFlash::ajouter("success", "Le parfum a bien été supprimé");
        }
        self::rediriger("produit", "afficherListe");
    }

    private static function construireDepuisFormulaire(array $tab): ?Produit
    {
        $champs = ["nom", "familleOlfactive", "concentration", "contenanceMl", "prix",
            "notesTete", "notesCoeur", "notesFond", "description", "theme"];
        foreach ($champs as $champ) {
            if (!isset($tab[$champ]) || trim($tab[$champ]) === "") {
                return null;
            }
        }
        if (!isset(self::$themes[$tab["theme"]])) {
            return null;
        }
        $image = basename(trim($tab["image"] ?? ""));
        return new Produit(
            isset($tab["id"]) && $tab["id"] !== "" ? (int)$tab["id"] : null,
            $tab["nom"], $tab["familleOlfactive"], $tab["concentration"], (int)$tab["contenanceMl"],
            (int)$tab["prix"], $tab["notesTete"], $tab["notesCoeur"], $tab["notesFond"],
            $tab["description"], $tab["theme"],
            $image === "" ? null : $image
        );
    }
}