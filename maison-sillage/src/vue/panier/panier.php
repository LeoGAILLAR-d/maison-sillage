<?php
use App\MaisonSillage\Lib\ConnexionUtilisateur;

$total = 0;
foreach ($produits as $produit) {
    $total += $produit->getPrix();
}
?>
<section class="carte">
    <h1>Mon coffret</h1>
    <?php if (empty($produits)): ?>
        <p>Votre coffret est vide.</p>
        <p><a class="bouton" href="controleurFrontal.php?controleur=produit&action=afficherListe">Découvrir la collection</a></p>
    <?php else: ?>
        <table class="tableau">
            <thead><tr><th>Parfum</th><th>Format</th><th>Prix</th><th></th></tr></thead>
            <tbody>
            <?php foreach ($produits as $produit): ?>
                <tr>
                    <td><a href="controleurFrontal.php?controleur=produit&action=afficherDetail&id=<?= rawurlencode((string)$produit->getId()) ?>"><?= htmlspecialchars($produit->getNom()) ?></a></td>
                    <td><?= htmlspecialchars($produit->getConcentration()) ?>, <?= $produit->getContenanceMl() ?> ml</td>
                    <td><?= $produit->getPrix() ?> €</td>
                    <td>
                        <form method="post" action="controleurFrontal.php">
                            <input type="hidden" name="controleur" value="panier">
                            <input type="hidden" name="action" value="retirer">
                            <input type="hidden" name="id" value="<?= htmlspecialchars((string)$produit->getId()) ?>">
                            <button class="lien" type="submit">Retirer</button>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
            <tfoot><tr><th colspan="2">Total</th><th colspan="2"><?= $total ?> €</th></tr></tfoot>
        </table>

        <form method="post" action="controleurFrontal.php" class="droite">
            <input type="hidden" name="controleur" value="panier">
            <input type="hidden" name="action" value="valider">
            <button class="bouton" type="submit">Valider ma commande</button>
        </form>
        <?php if (!ConnexionUtilisateur::estConnecte()): ?>
            <p class="droite note">Vous devrez vous connecter pour valider la commande.</p>
        <?php endif; ?>
    <?php endif; ?>
</section>
