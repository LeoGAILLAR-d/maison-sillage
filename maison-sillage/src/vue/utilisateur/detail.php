<?php
use App\MaisonSillage\Modele\DataObject\Utilisateur;

/** @var Utilisateur $utilisateur */

$loginURL = rawurlencode($utilisateur->getLogin());
?>
<section class="carte">
    <h1><?= htmlspecialchars($utilisateur->getPrenom()) ?> <?= htmlspecialchars($utilisateur->getNom()) ?></h1>
    <dl class="infos">
        <dt>Login</dt><dd><?= htmlspecialchars($utilisateur->getLogin()) ?></dd>
        <dt>Email</dt><dd><?= htmlspecialchars($utilisateur->getEmail() ?? "non validé") ?></dd>
        <?php if ($utilisateur->getEmailAValider() !== null): ?>
            <dt>En attente de validation</dt><dd><?= htmlspecialchars($utilisateur->getEmailAValider()) ?></dd>
        <?php endif; ?>
        <dt>Rôle</dt><dd><?= $utilisateur->isEstAdmin() ? "Administrateur" : "Client" ?></dd>
    </dl>
    <div class="admin">
        <a class="bouton secondaire" href="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireMiseAJour&login=<?= $loginURL ?>">Modifier</a>
        <form method="post" action="controleurFrontal.php" class="enligne">
            <input type="hidden" name="controleur" value="utilisateur">
            <input type="hidden" name="action" value="supprimer">
            <input type="hidden" name="login" value="<?= htmlspecialchars($utilisateur->getLogin()) ?>">
            <button class="bouton danger" type="submit">Supprimer le compte</button>
        </form>
    </div>
</section>