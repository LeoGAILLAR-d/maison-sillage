<section class="carte formulaire etroit">
    <h1>Connexion</h1>
    <form method="<?= $debug ? 'get' : 'post' ?>" action="controleurFrontal.php">
        <input type="hidden" name="controleur" value="utilisateur">
        <input type="hidden" name="action" value="connecter">
        <label for="login_id">Login</label>
        <input type="text" id="login_id" name="login" required>
        <label for="mdp_id">Mot de passe</label>
        <input type="password" id="mdp_id" name="mdp" required>
        <button class="bouton" type="submit">Se connecter</button>
    </form>
    <p class="note">Pas encore de compte ? <a href="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireCreation">Créer un compte</a></p>
</section>