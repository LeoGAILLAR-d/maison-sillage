<?php
namespace App\MaisonSillage\Modele\DataObject;

use DateTime;

class Commande extends AbstractDataObject
{
    public function __construct(
        private ?int     $id,
        private string   $loginUtilisateur,
        private DateTime $date,
        private array    $lignes = []
    ) {
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getLoginUtilisateur(): string { return $this->loginUtilisateur; }

    public function getDate(): DateTime { return $this->date; }

    public function getLignes(): array { return $this->lignes; }

    public function setLignes(array $lignes): void { $this->lignes = $lignes; }

    public function getTotal(): int
    {
        $total = 0;
        foreach ($this->lignes as $ligne) {
            $total += $ligne->getPrix();
        }
        return $total;
    }
}
