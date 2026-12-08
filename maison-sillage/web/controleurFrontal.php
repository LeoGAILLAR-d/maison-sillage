<?php
use App\MaisonSillage\Controleur\ControleurGenerique;

require_once __DIR__ . '/../src/Lib/Psr4AutoloaderClass.php';

$chargeurDeClasse = new App\MaisonSillage\Lib\Psr4AutoloaderClass(false);
$chargeurDeClasse->register();
$chargeurDeClasse->addNamespace('App\MaisonSillage', __DIR__ . '/../src');

$controleur = $_REQUEST['controleur'] ?? 'produit';
$action = $_REQUEST['action'] ?? 'afficherListe';

$nomDeClasseControleur = 'App\MaisonSillage\Controleur\Controleur' . ucfirst($controleur);

if (!class_exists($nomDeClasseControleur)) {
    ControleurGenerique::afficherErreur("Cette page n'existe pas");
} elseif (!in_array($action, get_class_methods($nomDeClasseControleur))) {
    ControleurGenerique::afficherErreur("Cette action n'existe pas");
} else {
    $nomDeClasseControleur::$action();
}
