<section class="carte">
    <h1>Comptes clients</h1>
    <p><a class="bouton" href="controleurFrontal.php?controleur=utilisateur&action=afficherFormulaireCreation">+ Créer un compte</a></p>
    <table class="tableau">
        <thead><tr><th>Login</th><th>Nom</th><th>Email</th><th>Rôle</th></tr></thead>
        <tbody>
        <?php foreach ($utilisateurs as $u): ?>
            <tr>
                <td><a href="controleurFrontal.php?controleur=utilisateur&action=afficherDetail&login=<?= rawurlencode($u->getLogin()) ?>"><?= htmlspecialchars($u->getLogin()) ?></a></td>
                <td><?= htmlspecialchars($u->getPrenom() . " " . $u->getNom()) ?></td>
                <td><?= htmlspecialchars($u->getEmail() ?? "non validé") ?></td>
                <td><?= $u->isEstAdmin() ? "Admin" : "Client" ?></td>
            </tr>
        <?php endforeach; ?>
        </tbody>
    </table>
</section>