<?php
namespace App\MaisonSillage\Controleur;

use App\MaisonSillage\Lib\ConfigurationSite;
use App\MaisonSillage\Lib\MessageFlash;

class ControleurGenerique
{
    protected static function afficherVue(string $cheminVue, array $parametres = []): void
    {
        extract($parametres);
        $messagesFlash = MessageFlash::lireTousMessages();
        $debug = ConfigurationSite::estEnModeDebug();
        require __DIR__ . "/../vue/$cheminVue";
    }

    protected static function afficherPage(string $titre, string $cheminCorpsVue, array $parametres = []): void
    {
        $parametres["titre"] = $titre;
        $parametres["cheminCorpsVue"] = $cheminCorpsVue;
        self::afficherVue('vueGenerale.php', $parametres);
    }

    public static function afficherErreur(string $messageErreur = ""): void
    {
        self::afficherPage("Erreur", "erreur.php", ["messageErreur" => $messageErreur]);
    }

    protected static function redirigerVersURL(string $url): never
    {
        header("Location: $url");
        exit();
    }

    protected static function rediriger(string $controleur = "", string $action = "", array $query = []): never
    {
        $parametres = [];
        if ($controleur !== "") {
            $parametres[] = "controleur=$controleur";
        }
        if ($action !== "") {
            $parametres[] = "action=$action";
        }
        foreach ($query as $cle => $valeur) {
            $parametres[] = "$cle=" . rawurlencode((string)$valeur);
        }
        $url = "controleurFrontal.php" . (empty($parametres) ? "" : "?" . join("&", $parametres));
        self::redirigerVersURL($url);
    }
}