<?php
namespace App\MaisonSillage\Controleur;

use App\MaisonSillage\Lib\ConnexionUtilisateur;
use App\MaisonSillage\Lib\MessageFlash;
use App\MaisonSillage\Lib\MotDePasse;
use App\MaisonSillage\Lib\VerificationEmail;
use App\MaisonSillage\Modele\DataObject\Utilisateur;
use App\MaisonSillage\Modele\Repository\UtilisateurRepository;

class ControleurUtilisateur extends ControleurGenerique
{
    public static function afficherListe(): void
    {
        if (!ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter("danger", "Page réservée aux administrateurs");
            self::rediriger();
        }
        self::afficherPage("Comptes clients", "utilisateur/liste.php",
            ["utilisateurs" => (new UtilisateurRepository())->recuperer()]);
    }

    public static function afficherDetail(): void
    {
        $login = $_REQUEST['login'] ?? ConnexionUtilisateur::getLoginUtilisateurConnecte();
        if ($login === null) {
            MessageFlash::ajouter("warning", "Connectez-vous pour voir votre compte");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire($login);
        if ($utilisateur === null
            || (!ConnexionUtilisateur::estUtilisateur($login) && !ConnexionUtilisateur::estAdministrateur())) {
            MessageFlash::ajouter("danger", "Compte inaccessible");
            self::rediriger();
        }
        self::afficherPage("Mon compte", "utilisateur/detail.php", ["utilisateur" => $utilisateur]);
    }

    public static function afficherFormulaireCreation(): void
    {
        self::afficherPage("Créer un compte", "utilisateur/formulaireCreation.php",
            ["estAdministrateur" => ConnexionUtilisateur::estAdministrateur()]);
    }

    public static function creerDepuisFormulaire(): void
    {
        foreach (["login", "nom", "prenom", "mdp", "mdp2", "email"] as $champ) {
            if (empty($_REQUEST[$champ])) {
                MessageFlash::ajouter("danger", "Données manquantes");
                self::rediriger("utilisateur", "afficherFormulaireCreation");
            }
        }
        if ($_REQUEST['mdp'] !== $_REQUEST['mdp2']) {
            MessageFlash::ajouter("warning", "Mots de passe distincts");
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
        if (filter_var($_REQUEST['email'], FILTER_VALIDATE_EMAIL) === false) {
            MessageFlash::ajouter("warning", "Adresse email invalide");
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
        $utilisateur = self::construireDepuisFormulaire($_REQUEST);
        if (!(new UtilisateurRepository())->ajouter($utilisateur)) {
            MessageFlash::ajouter("warning", "Échec de la sauvegarde (login déjà utilisé ?)");
            self::rediriger("utilisateur", "afficherFormulaireCreation");
        }
        VerificationEmail::envoiEmailValidation($utilisateur);
        MessageFlash::ajouter("success", "Compte créé ! Validez votre adresse email grâce au lien reçu, puis connectez-vous.");
        self::rediriger("produit", "afficherListe");
    }

    private static function construireDepuisFormulaire(array $tab): Utilisateur
    {
        $estAdmin = ConnexionUtilisateur::estAdministrateur() && isset($tab['estAdmin']);
        return new Utilisateur(
            $tab['login'], $tab['nom'], $tab['prenom'],
            MotDePasse::hacher($tab['mdp']),
            $estAdmin,
            null,
            $tab['email'],
            VerificationEmail::genererNonce()
        );
    }

    public static function validerEmail(): void
    {
        if (!isset($_REQUEST['login'], $_REQUEST['nonce'])) {
            MessageFlash::ajouter("danger", "Données manquantes");
            self::rediriger();
        }
        if (VerificationEmail::traiterEmailValidation($_REQUEST['login'], $_REQUEST['nonce'])) {
            MessageFlash::ajouter("success", "Adresse email validée, vous pouvez vous connecter");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        MessageFlash::ajouter("danger", "Erreur lors de la validation");
        self::rediriger();
    }

    public static function afficherFormulaireConnexion(): void
    {
        self::afficherPage("Connexion", "utilisateur/formulaireConnexion.php");
    }

    public static function connecter(): void
    {
        if (empty($_REQUEST['login']) || empty($_REQUEST['mdp'])) {
            MessageFlash::ajouter("danger", "Login et/ou mot de passe manquant");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire($_REQUEST['login']);

        if ($utilisateur === null || !MotDePasse::verifier($_REQUEST['mdp'], $utilisateur->getMdpHache())) {
            MessageFlash::ajouter("warning", "Login et/ou mot de passe incorrect");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }

        if (!VerificationEmail::aValideEmail($utilisateur)) {
            MessageFlash::ajouter("warning", "Votre adresse email n'est pas validée");
            self::rediriger("utilisateur", "afficherFormulaireConnexion");
        }
        ConnexionUtilisateur::connecter($utilisateur->getLogin(), $utilisateur->isEstAdmin());
        MessageFlash::ajouter("success", "Bienvenue, " . $utilisateur->getPrenom() . " !");
        self::rediriger("produit", "afficherListe");
    }

    public static function deconnecter(): void
    {
        ConnexionUtilisateur::deconnecter();
        MessageFlash::ajouter("success", "Vous êtes déconnecté");
        self::rediriger();
    }

    private static function recupererUtilisateurAutorise(string $messageRefus): Utilisateur
    {
        if (!isset($_REQUEST['login'])) {
            MessageFlash::ajouter("danger", "Login manquant");
            self::rediriger();
        }
        $utilisateur = (new UtilisateurRepository())->recupererParClePrimaire($_REQUEST['login']);
        if ($utilisateur === null) {
            MessageFlash::ajouter("danger", "Utilisateur inexistant");
            self::rediriger();
        }
        if (!ConnexionUtilisateur::estUtilisateur($utilisateur->getLogin()) && !ConnexionUtilisateur::estAdministrateur()) {
            MessageFlash::ajouter("danger", $messageRefus);
            self::rediriger();
        }
        return $utilisateur;
    }

    public static function afficherFormulaireMiseAJour(): void
    {
        $utilisateur = self::recupererUtilisateurAutorise("La mise à jour n'est possible que pour l'utilisateur connecté");
        self::afficherPage("Modifier mon compte", "utilisateur/formulaireMiseAJour.php", [
            "utilisateur" => $utilisateur,
            "estAdministrateur" => ConnexionUtilisateur::estAdministrateur(),
        ]);
    }

    public static function mettreAJour(): void
    {
        $utilisateur = self::recupererUtilisateurAutorise("La mise à jour n'est possible que pour l'utilisateur connecté");
        $estAdministrateur = ConnexionUtilisateur::estAdministrateur();
        $retour = ["login" => $utilisateur->getLogin()];

        foreach (["nom", "prenom", "email"] as $champ) {
            if (empty($_REQUEST[$champ])) {
                MessageFlash::ajouter("danger", "Données manquantes");
                self::rediriger("utilisateur", "afficherFormulaireMiseAJour", $retour);
            }
        }
        $nouveauMdp = $_REQUEST['mdp'] ?? "";
        if ($nouveauMdp !== "" && $nouveauMdp !== ($_REQUEST['mdp2'] ?? "")) {
            MessageFlash::ajouter("warning", "Mots de passe distincts");
            self::rediriger("utilisateur", "afficherFormulaireMiseAJour", $retour);
        }

        if (!$estAdministrateur && !MotDePasse::verifier($_REQUEST['mdpAncien'] ?? "", $utilisateur->getMdpHache())) {
            MessageFlash::ajouter("warning", "Ancien mot de passe erroné");
            self::rediriger("utilisateur", "afficherFormulaireMiseAJour", $retour);
        }
        if (filter_var($_REQUEST['email'], FILTER_VALIDATE_EMAIL) === false) {
            MessageFlash::ajouter("warning", "Adresse email invalide");
            self::rediriger("utilisateur", "afficherFormulaireMiseAJour", $retour);
        }

        $utilisateur->setNom($_REQUEST['nom']);
        $utilisateur->setPrenom($_REQUEST['prenom']);
        if ($nouveauMdp !== "") {
            $utilisateur->setMdpHache(MotDePasse::hacher($nouveauMdp));
        }
        if ($estAdministrateur) {
            $utilisateur->setEstAdmin(isset($_REQUEST['estAdmin']));
        }
        $emailChange = $_REQUEST['email'] !== $utilisateur->getEmail();
        if ($emailChange) {
            $utilisateur->setEmailAValider($_REQUEST['email']);
            $utilisateur->setNonce(VerificationEmail::genererNonce());
        }
        (new UtilisateurRepository())->mettreAJour($utilisateur);

        if (ConnexionUtilisateur::estUtilisateur($utilisateur->getLogin())) {
            ConnexionUtilisateur::connecter($utilisateur->getLogin(), $utilisateur->isEstAdmin());
        }
        if ($emailChange) {
            VerificationEmail::envoiEmailValidation($utilisateur);
            MessageFlash::ajouter("info", "Un lien de validation a été envoyé à votre nouvelle adresse");
        }
        MessageFlash::ajouter("success", "Le compte a bien été mis à jour");
        self::rediriger("utilisateur", "afficherDetail", $retour);
    }

    public static function supprimer(): void
    {
        $utilisateur = self::recupererUtilisateurAutorise("La suppression n'est possible que pour l'utilisateur connecté");
        $estLuiMeme = ConnexionUtilisateur::estUtilisateur($utilisateur->getLogin());
        (new UtilisateurRepository())->supprimer($utilisateur->getLogin());
        if ($estLuiMeme) {
            ConnexionUtilisateur::deconnecter();
        }
        MessageFlash::ajouter("success", "Le compte a bien été supprimé");
        $estLuiMeme ? self::rediriger() : self::rediriger("utilisateur", "afficherListe");
    }
}