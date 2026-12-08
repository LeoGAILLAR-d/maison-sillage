<section class="carte formulaire">
    <h1>Modifier le compte « <?= htmlspecialchars($utilisateur->getLogin()) ?> »</h1>
    <form method="<?= $debug ? 'get' : 'post' ?>" action="controleurFrontal.php">
        <input type="hidden" name="controleur" value="utilisateur">
        <input type="hidden" name="action" value="mettreAJour">
        <input type="hidden" name="login" value="<?= htmlspecialchars($utilisateur->getLogin()) ?>">

        <div class="deux-colonnes">
            <div><label for="prenom_id">Prénom</label><input type="text" id="prenom_id" name="prenom" required value="<?= htmlspecialchars($utilisateur->getPrenom()) ?>"></div>
            <div><label for="nom_id">Nom</label><input type="text" id="nom_id" name="nom" required value="<?= htmlspecialchars($utilisateur->getNom()) ?>"></div>
        </div>
        <label for="email_id">Email</label>
        <input type="email" id="email_id" name="email" required value="<?= htmlspecialchars($utilisateur->getEmail() ?? $utilisateur->getEmailAValider() ?? "") ?>">

        <label for="mdpAncien_id">Ancien mot de passe<?= !empty($estAdministrateur) ? " (non requis pour un administrateur)" : "" ?></label>
        <input type="password" id="mdpAncien_id" name="mdpAncien" <?= !empty($estAdministrateur) ? "" : "required" ?>>
        <div class="deux-colonnes">
            <div><label for="mdp_id">Nouveau mot de passe (facultatif)</label><input type="password" id="mdp_id" name="mdp"></div>
            <div><label for="mdp2_id">Vérification</label><input type="password" id="mdp2_id" name="mdp2"></div>
        </div>
        <?php if (!empty($estAdministrateur)): ?>
            <label class="case"><input type="checkbox" name="estAdmin" <?= $utilisateur->isEstAdmin() ? "checked" : "" ?>> Administrateur</label>
        <?php endif; ?>
        <button class="bouton" type="submit">Enregistrer</button>
    </form>
</section>