<?php
use App\MaisonSillage\Lib\ConnexionUtilisateur;
use App\MaisonSillage\Lib\Panier;

$idHTML = htmlspecialchars((string)$produit->getId());
$idURL = rawurlencode((string)$produit->getId());
?>
<article class="fiche theme-<?= htmlspecialchars($produit->getTheme()) ?>">
    <div class="fiche-visuel">
        <?php require __DIR__ . '/flacon.php'; ?>
    </div>
    <div class="fiche-texte">
        <p class="famille"><?= htmlspecialchars($produit->getFamilleOlfactive()) ?></p>
        <h1><?= htmlspecialchars($produit->getNom()) ?></h1>
        <p class="description"><?= htmlspecialchars($produit->getDescription()) ?></p>

        <div class="pyramide">
            <div class="etage tete"><span>Notes de tête</span><?= htmlspecialchars($produit->getNotesTete()) ?></div>
            <div class="etage coeur"><span>Notes de cœur</span><?= htmlspecialchars($produit->getNotesCoeur()) ?></div>
            <div class="etage fond"><span>Notes de fond</span><?= htmlspecialchars($produit->getNotesFond()) ?></div>
        </div>

        <p class="prix"><?= $produit->getPrix() ?> €
            <small><?= htmlspecialchars($produit->getConcentration()) ?> · <?= $produit->getContenanceMl() ?> ml</small></p>

        <?php if (Panier::contient($produit->getId())): ?>
            <p><a class="bouton secondaire" href="controleurFrontal.php?controleur=panier&action=afficher">Déjà dans votre coffret</a></p>
        <?php else: ?>
            <form method="post" action="controleurFrontal.php">
                <input type="hidden" name="controleur" value="panier">
                <input type="hidden" name="action" value="ajouter">
                <input type="hidden" name="id" value="<?= $idHTML ?>">
                <button class="bouton" type="submit">Ajouter au coffret</button>
            </form>
        <?php endif; ?>

        <?php if (ConnexionUtilisateur::estAdministrateur()): ?>
            <div class="admin">
                <a class="bouton secondaire" href="controleurFrontal.php?controleur=produit&action=afficherFormulaireMiseAJour&id=<?= $idURL ?>">Modifier</a>
                <form method="post" action="controleurFrontal.php" class="enligne">
                    <input type="hidden" name="controleur" value="produit">
                    <input type="hidden" name="action" value="supprimer">
                    <input type="hidden" name="id" value="<?= $idHTML ?>">
                    <button class="bouton danger" type="submit">Supprimer</button>
                </form>
            </div>
        <?php endif; ?>
    </div>
</article>
<p class="centre"><a href="controleurFrontal.php?controleur=produit&action=afficherListe">← Retour à la collection</a></p>