<section class="carte formulaire">
    <h1>Créer un compte</h1>
    <form method="<?= $debug ? 'get' : 'post' ?>" action="controleurFrontal.php">
        <input type="hidden" name="controleur" value="utilisateur">
        <input type="hidden" name="action" value="creerDepuisFormulaire">

        <label for="login_id">Login</label>
        <input type="text" id="login_id" name="login" maxlength="64" autocomplete="username" required>

        <div class="deux-colonnes">
            <div>
                <label for="prenom_id">Prénom</label>
                <input type="text" id="prenom_id" name="prenom" maxlength="100" autocomplete="given-name" required>
            </div>
            <div>
                <label for="nom_id">Nom</label>
                <input type="text" id="nom_id" name="nom" maxlength="100" autocomplete="family-name" required>
            </div>
        </div>

        <label for="email_id">Email</label>
        <input type="email" id="email_id" name="email" maxlength="255" placeholder="prenom@yopmail.com" autocomplete="email" required>

        <div class="deux-colonnes">
            <div>
                <label for="mdp_id">Mot de passe</label>
                <input type="password" id="mdp_id" name="mdp" minlength="8" maxlength="255" autocomplete="new-password" required>
            </div>
            <div>
                <label for="mdp2_id">Vérification du mot de passe</label>
                <input type="password" id="mdp2_id" name="mdp2" minlength="8" maxlength="255" autocomplete="new-password" required>
            </div>
        </div>

        <?php if (!empty($estAdministrateur)): ?>
            <label class="case">
                <input type="checkbox" name="estAdmin" value="1"> Administrateur
            </label>
        <?php endif; ?>

        <button class="bouton" type="submit">Créer mon compte</button>
    </form>
</section>