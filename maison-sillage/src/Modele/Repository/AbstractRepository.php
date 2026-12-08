<?php
namespace App\MaisonSillage\Modele\Repository;

use App\MaisonSillage\Modele\DataObject\AbstractDataObject;
use PDOException;

abstract class AbstractRepository
{
    protected abstract function getNomTable(): string;

    protected abstract function getNomClePrimaire(): string;

    protected abstract function getNomsColonnes(): array;

    protected abstract function construireDepuisTableauSQL(array $objetFormatTableau): AbstractDataObject;

    protected abstract function formatTableauSQL(AbstractDataObject $objet): array;

    public function recuperer(): array
    {
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->query(
            "SELECT * FROM " . $this->getNomTable() . " ORDER BY " . $this->getNomClePrimaire()
        );
        $objets = [];
        foreach ($pdoStatement as $objetFormatTableau) {
            $objets[] = $this->construireDepuisTableauSQL($objetFormatTableau);
        }
        return $objets;
    }

    public function recupererParClePrimaire(string $valeurClePrimaire): ?AbstractDataObject
    {
        $sql = "SELECT * FROM " . $this->getNomTable()
            . " WHERE " . $this->getNomClePrimaire() . " = :clePrimaireTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(["clePrimaireTag" => $valeurClePrimaire]);

        $objetFormatTableau = $pdoStatement->fetch();
        return $objetFormatTableau === false ? null : $this->construireDepuisTableauSQL($objetFormatTableau);
    }

    public function supprimer(string $valeurClePrimaire): bool
    {
        $sql = "DELETE FROM " . $this->getNomTable()
            . " WHERE " . $this->getNomClePrimaire() . " = :clePrimaireTag";
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare($sql);
        $pdoStatement->execute(["clePrimaireTag" => $valeurClePrimaire]);
        return $pdoStatement->rowCount() > 0;
    }

    public function ajouter(AbstractDataObject $objet): bool
    {
        $colonnes = $this->getNomsColonnes();
        $tags = array_map(fn(string $colonne) => ":{$colonne}Tag", $colonnes);
        $sql = "INSERT INTO " . $this->getNomTable()
            . " (" . join(", ", $colonnes) . ") VALUES (" . join(", ", $tags) . ")";
        try {
            ConnexionBaseDeDonnees::getPdo()->prepare($sql)->execute($this->formatTableauSQL($objet));
            return true;
        } catch (PDOException) {
            return false;
        }
    }

    public function mettreAJour(AbstractDataObject $objet): void
    {
        $nomClePrimaire = $this->getNomClePrimaire();
        $affectations = array_map(fn(string $c) => "$c = :{$c}Tag", $this->getNomsColonnes());
        $sql = "UPDATE " . $this->getNomTable()
            . " SET " . join(", ", $affectations)
            . " WHERE $nomClePrimaire = :{$nomClePrimaire}Tag";
        ConnexionBaseDeDonnees::getPdo()->prepare($sql)->execute($this->formatTableauSQL($objet));
    }
}
