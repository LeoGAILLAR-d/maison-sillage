<?php
namespace App\MaisonSillage\Modele\Repository;

use App\MaisonSillage\Modele\DataObject\AbstractDataObject;
use App\MaisonSillage\Modele\DataObject\Commande;
use App\MaisonSillage\Modele\DataObject\LigneCommande;
use DateTime;
use PDOException;

class CommandeRepository extends AbstractRepository
{
    protected function getNomTable(): string
    {
        return "p_commande";
    }

    protected function getNomClePrimaire(): string
    {
        return "id";
    }

    protected function getNomsColonnes(): array
    {
        return ["id", "loginUtilisateur", "dateCommande"];
    }

    protected function construireDepuisTableauSQL(array $tab): Commande
    {
        $commande = new Commande($tab["id"], $tab["loginUtilisateur"], new DateTime($tab["dateCommande"]));
        $commande->setLignes($this->recupererLignes($commande->getId()));
        return $commande;
    }

    protected function formatTableauSQL(AbstractDataObject $commande): array
    {
        return [
            "idTag" => $commande->getId(),
            "loginUtilisateurTag" => $commande->getLoginUtilisateur(),
            "dateCommandeTag" => $commande->getDate()->format("Y-m-d H:i:s"),
        ];
    }

    private function recupererLignes(int $idCommande): array
    {
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare(
            "SELECT * FROM p_ligne_commande WHERE idCommande = :idCommandeTag ORDER BY id"
        );
        $pdoStatement->execute(["idCommandeTag" => $idCommande]);
        $lignes = [];
        foreach ($pdoStatement as $l) {
            $lignes[] = new LigneCommande($l["id"], $l["idCommande"], $l["idProduit"], $l["nomProduit"], $l["prix"]);
        }
        return $lignes;
    }

    public function recupererParUtilisateur(string $login): array
    {
        $pdoStatement = ConnexionBaseDeDonnees::getPdo()->prepare(
            "SELECT * FROM p_commande WHERE loginUtilisateur = :loginTag ORDER BY dateCommande DESC, id DESC"
        );
        $pdoStatement->execute(["loginTag" => $login]);
        $commandes = [];
        foreach ($pdoStatement as $tab) {
            $commandes[] = $this->construireDepuisTableauSQL($tab);
        }
        return $commandes;
    }

    public function creerCommande(string $login, array $produits): int
    {
        $pdo = ConnexionBaseDeDonnees::getPdo();
        $pdo->beginTransaction();
        try {
            $pdo->prepare("INSERT INTO p_commande (loginUtilisateur, dateCommande) VALUES (:loginTag, :dateTag)")
                ->execute(["loginTag" => $login, "dateTag" => (new DateTime())->format("Y-m-d H:i:s")]);
            $idCommande = (int)$pdo->lastInsertId();

            $pdoStatement = $pdo->prepare(
                "INSERT INTO p_ligne_commande (idCommande, idProduit, nomProduit, prix)
                 VALUES (:idCommandeTag, :idProduitTag, :nomProduitTag, :prixTag)"
            );
            foreach ($produits as $produit) {
                $pdoStatement->execute([
                    "idCommandeTag" => $idCommande,
                    "idProduitTag" => $produit->getId(),
                    "nomProduitTag" => $produit->getNom(),
                    "prixTag" => $produit->getPrix(),
                ]);
            }
            $pdo->commit();
            return $idCommande;
        } catch (PDOException $e) {
            $pdo->rollBack();
            throw $e;
        }
    }
}