<section class="carte">
    <h1>Commande n°<?= $commande->getId() ?></h1>
    <p class="note">Passée le <?= $commande->getDate()->format("d/m/Y à H:i") ?></p>
    <table class="tableau">
        <thead><tr><th>Parfum</th><th>Prix payé</th></tr></thead>
        <tbody>
        <?php foreach ($commande->getLignes() as $ligne): ?>
            <tr>
                <td>
                    <?php if ($ligne->getIdProduit() !== null): ?>
                        <a href="controleurFrontal.php?controleur=produit&action=afficherDetail&id=<?= rawurlencode((string)$ligne->getIdProduit()) ?>"><?= htmlspecialchars($ligne->getNomProduit()) ?></a>
                    <?php else: ?>
                        <?= htmlspecialchars($ligne->getNomProduit()) ?> <small>(plus disponible)</small>
                    <?php endif; ?>
                </td>
                <td><?= $ligne->getPrix() ?> €</td>
            </tr>
        <?php endforeach; ?>
        </tbody>
        <tfoot><tr><th>Total</th><th><?= $commande->getTotal() ?> €</th></tr></tfoot>
    </table>
    <p><a href="controleurFrontal.php?controleur=commande&action=afficherListe">← Toutes mes commandes</a></p>
</section>
