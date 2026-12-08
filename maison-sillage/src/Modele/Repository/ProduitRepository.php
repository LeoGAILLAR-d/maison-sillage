<?php
namespace App\MaisonSillage\Modele\Repository;

use App\MaisonSillage\Modele\DataObject\AbstractDataObject;
use App\MaisonSillage\Modele\DataObject\Produit;

class ProduitRepository extends AbstractRepository
{
    protected function getNomTable(): string
    {
        return "p_produit";
    }

    protected function getNomClePrimaire(): string
    {
        return "id";
    }

    protected function getNomsColonnes(): array
    {
        return ["id", "nom", "familleOlfactive", "concentration", "contenanceMl", "prix",
            "notesTete", "notesCoeur", "notesFond", "description", "theme", "image"];
    }

    protected function construireDepuisTableauSQL(array $tab): Produit
    {
        return new Produit(
            $tab["id"], $tab["nom"], $tab["familleOlfactive"], $tab["concentration"],
            $tab["contenanceMl"], $tab["prix"], $tab["notesTete"], $tab["notesCoeur"],
            $tab["notesFond"], $tab["description"], $tab["theme"], $tab["image"]
        );
    }

    protected function formatTableauSQL(AbstractDataObject $produit): array
    {
        return [
            "idTag" => $produit->getId(),
            "nomTag" => $produit->getNom(),
            "familleOlfactiveTag" => $produit->getFamilleOlfactive(),
            "concentrationTag" => $produit->getConcentration(),
            "contenanceMlTag" => $produit->getContenanceMl(),
            "prixTag" => $produit->getPrix(),
            "notesTeteTag" => $produit->getNotesTete(),
            "notesCoeurTag" => $produit->getNotesCoeur(),
            "notesFondTag" => $produit->getNotesFond(),
            "descriptionTag" => $produit->getDescription(),
            "themeTag" => $produit->getTheme(),
            "imageTag" => $produit->getImage(),
        ];
    }

    public function recupererParIdentifiants(array $ids): array
    {
        $produits = [];
        foreach ($ids as $id) {
            $produit = $this->recupererParClePrimaire((string)$id);
            if ($produit !== null) {
                $produits[] = $produit;
            }
        }
        return $produits;
    }
}
