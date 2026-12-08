<?php
use App\MaisonSillage\Modele\DataObject\Produit;

/** @var Produit|null $produit */
/** @var array<string, string> $themes */

$creation = $produit === null;
?>
<section class="carte formulaire">
    <h1><?= $creation ? "Nouveau parfum" : "Modifier « " . htmlspecialchars($produit->getNom()) . " »" ?></h1>
    <form method="<?= $debug ? 'get' : 'post' ?>" action="controleurFrontal.php">
        <input type="hidden" name="controleur" value="produit">
        <input type="hidden" name="action" value="<?= $creation ? 'creerDepuisFormulaire' : 'mettreAJour' ?>">
        <?php if (!$creation): ?>
            <input type="hidden" name="id" value="<?= $produit->getId() ?>">
        <?php endif; ?>

        <label for="nom_id">Nom</label>
        <input type="text" id="nom_id" name="nom" maxlength="64" required value="<?= $creation ? "" : htmlspecialchars($produit->getNom()) ?>">

        <label for="famille_id">Famille olfactive</label>
        <input type="text" id="famille_id" name="familleOlfactive" maxlength="64" required placeholder="Cuir, Floral poudré…" value="<?= $creation ? "" : htmlspecialchars($produit->getFamilleOlfactive()) ?>">

        <div class="deux-colonnes">
            <div>
                <label for="concentration_id">Concentration</label>
                <select id="concentration_id" name="concentration">
                    <?php foreach (["Eau de toilette", "Eau de parfum", "Extrait de parfum"] as $c): ?>
                        <option value="<?= $c ?>" <?= !$creation && $produit->getConcentration() === $c ? "selected" : "" ?>><?= $c ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="contenance_id">Contenance (ml)</label>
                <input type="number" id="contenance_id" name="contenanceMl" min="1" required value="<?= $creation ? "50" : $produit->getContenanceMl() ?>">
            </div>
            <div>
                <label for="prix_id">Prix (€)</label>
                <input type="number" id="prix_id" name="prix" min="0" step="1" required value="<?= $creation ? "" : $produit->getPrix() ?>">
            </div>
        </div>

        <label for="tete_id">Notes de tête</label>
        <input type="text" id="tete_id" name="notesTete" required value="<?= $creation ? "" : htmlspecialchars($produit->getNotesTete()) ?>">
        <label for="coeur_id">Notes de cœur</label>
        <input type="text" id="coeur_id" name="notesCoeur" required value="<?= $creation ? "" : htmlspecialchars($produit->getNotesCoeur()) ?>">
        <label for="fond_id">Notes de fond</label>
        <input type="text" id="fond_id" name="notesFond" required value="<?= $creation ? "" : htmlspecialchars($produit->getNotesFond()) ?>">

        <label for="description_id">Description</label>
        <textarea id="description_id" name="description" rows="4" required><?= $creation ? "" : htmlspecialchars($produit->getDescription()) ?></textarea>

        <div class="deux-colonnes">
            <div>
                <label for="theme_id">Style de la fiche</label>
                <select id="theme_id" name="theme">
                    <?php foreach ($themes as $cle => $libelle): ?>
                        <option value="<?= $cle ?>" <?= !$creation && $produit->getTheme() === $cle ? "selected" : "" ?>><?= htmlspecialchars($libelle) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div>
                <label for="image_id">Image (fichier dans ressources/img/produits)</label>
                <input type="text" id="image_id" name="image" placeholder="cuir-de-minuit.jpg" value="<?= $creation ? "" : htmlspecialchars((string)$produit->getImage()) ?>">
            </div>
        </div>

        <button class="bouton" type="submit"><?= $creation ? "Créer" : "Enregistrer" ?></button>
    </form>
</section>