<?php
namespace App\MaisonSillage\Modele\DataObject;

class LigneCommande extends AbstractDataObject
{
    public function __construct(
        private ?int   $id,
        private ?int   $idCommande,
        private ?int   $idProduit,
        private string $nomProduit,
        private int    $prix
    ) {
    }

    public function getId(): ?int { return $this->id; }
    public function getIdCommande(): ?int { return $this->idCommande; }
    public function setIdCommande(?int $id): void { $this->idCommande = $id; }
    public function getIdProduit(): ?int { return $this->idProduit; }
    public function getNomProduit(): string { return $this->nomProduit; }
    public function getPrix(): int { return $this->prix; }
}
