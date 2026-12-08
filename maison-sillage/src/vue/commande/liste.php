<section class="carte">
    <h1>Mes commandes</h1>
    <?php if (empty($commandes)): ?>
        <p>Vous n'avez encore passé aucune commande.</p>
    <?php else: ?>
        <table class="tableau">
            <thead><tr><th>Commande</th><th>Date</th><th>Parfums</th><th>Total</th></tr></thead>
            <tbody>
            <?php foreach ($commandes as $commande): ?>
                <tr>
                    <td><a href="controleurFrontal.php?controleur=commande&action=afficherDetail&id=<?= rawurlencode((string)$commande->getId()) ?>">n°<?= $commande->getId() ?></a></td>
                    <td><?= $commande->getDate()->format("d/m/Y à H:i") ?></td>
                    <td><?= count($commande->getLignes()) ?></td>
                    <td><?= $commande->getTotal() ?> €</td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php endif; ?>
</section>
