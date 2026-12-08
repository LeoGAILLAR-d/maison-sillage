<?php if ($produit->getImage() !== null): ?>
    <img class="visuel" src="../ressources/img/produits/<?= htmlspecialchars($produit->getImage()) ?>" alt="<?= htmlspecialchars($produit->getNom()) ?>">
<?php endif; ?>
