<?php
use App\MaisonSillage\Lib\ConnexionUtilisateur;

?>
<section class="intro">
    <h1>La collection</h1>
    <p>Six sillages, six univers. Chaque parfum a son propre monde : entrez dans sa fiche pour le découvrir.</p>
    <?php if (ConnexionUtilisateur::estAdministrateur()): ?>
        <p><a class="bouton" href="controleurFrontal.php?controleur=produit&action=afficherFormulaireCreation">+ Nouveau parfum</a></p>
    <?php endif; ?>
</section>

<?php if (empty($produits)): ?>
    <p class="centre">La collection est vide pour le moment.</p>
<?php else: ?>
    <div class="grille">
        <?php foreach ($produits as $produit):
            $idURL = rawurlencode((string)$produit->getId()); ?>
            <article class="carte-produit theme-<?= htmlspecialchars($produit->getTheme()) ?>">
                <a href="controleurFrontal.php?controleur=produit&action=afficherDetail&id=<?= $idURL ?>">
                    <?php require __DIR__ . '/flacon.php'; ?>
                    <h2><?= htmlspecialchars($produit->getNom()) ?></h2>
                    <p class="famille"><?= htmlspecialchars($produit->getFamilleOlfactive()) ?></p>
                    <p class="prix"><?= $produit->getPrix() ?> € · <?= $produit->getContenanceMl() ?> ml</p>
                </a>
            </article>
        <?php endforeach; ?>
    </div>
<?php endif; ?>
