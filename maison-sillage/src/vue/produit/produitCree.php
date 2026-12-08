<?php
use App\MaisonSillage\Modele\DataObject\Produit;

/** @var Produit $produit */
?>
<section class="carte centre">
    <h1>Parfum créé</h1>
    <p>Le parfum « <?= htmlspecialchars($produit->getNom()) ?> » a bien été ajouté à la collection.</p>
    <p><a class="bouton" href="controleurFrontal.php?controleur=produit&action=afficherListe">Retour à la collection</a></p>
</section>
