<?php
use App\MaisonSillage\Lib\ConnexionUtilisateur;
use App\MaisonSillage\Lib\Panier;

$classeTheme = isset($themePage) ? "theme-" . htmlspecialchars($themePage, ENT_QUOTES, 'UTF-8') : "theme-maison";
$titrePage = htmlspecialchars($titre ?? 'Maison Sillage', ENT_QUOTES, 'UTF-8');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $titrePage ?> · Maison Sillage</title>
    <link rel="stylesheet" href="../ressources/css/site.css">
    <link rel="stylesheet" href="../ressources/css/themes.css">
</head>
<body class="<?= $classeTheme ?>">
<header class="entete">
    <a class="marque" href="controleurFrontal.php">Maison <span>Sillage</span></a>
    <nav>
        <ul>
            <li><a href="controleurFrontal.php?controleur=produit&action=afficherListe">Collection</a></li>
            <li><a href="controleurFrontal.php?controleur=panier&action=afficher">Coffret (<?= Panier::nombreArticles() ?>)</a></li>
            <?php if (ConnexionUtilisateur::estConnecte()): ?>
                <li><a href="controleurFrontal.php?controleur=commande&action=afficherListe">Mes commandes</a></li>
                <li><a href="controleurFrontal.php?controleur=utilisateur&action=afficherDetail">Mon compte</a></li>
                <?php if (ConnexionUtilisateur::estAdministrateur()): ?>
                    <li><a href="controleurFrontal.php?controleur=utilisateur&action=afficherListe">Clients</a></li>
                <?php endif; ?>
                <li><a href="controleurFrontal.php?controleur=utilisateur&action=deconnecter">Déconnexion</a></li>
            <?php else: ?>
                <li><a href="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireConnexion">Connexion</a></li>
                <li><a href="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireCreation">Créer un compte</a></li>
            <?php endif; ?>
        </ul>
    </nav>
</header>

<?php if (!empty($messagesFlash)): ?>
    <div class="messages">
        <?php foreach ($messagesFlash as $type => $messages): ?>
            <?php foreach ($messages as $message): ?>
                <div class="alerte alerte-<?= htmlspecialchars($type, ENT_QUOTES, 'UTF-8') ?>">
                    <?= htmlspecialchars($message, ENT_QUOTES, 'UTF-8') ?>
                </div>
            <?php endforeach; ?>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<main>
    <?php
    if (isset($cheminCorpsVue) && file_exists(__DIR__ . "/{$cheminCorpsVue}")) {
        require __DIR__ . "/{$cheminCorpsVue}";
    }
    ?>
</main>

<footer class="pied">
    <p>Maison Sillage · parfumerie de niche fictive · projet R3.01, IUT Montpellier-Sète</p>
</footer>
</body>
</html>