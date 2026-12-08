<?php
namespace App\MaisonSillage\Modele\DataObject;

class Produit extends AbstractDataObject
{
    public function __construct(
        private ?int    $id,
        private string  $nom,
        private string  $familleOlfactive,
        private string  $concentration,
        private int     $contenanceMl,
        private int   $prix,
        private string  $notesTete,
        private string  $notesCoeur,
        private string  $notesFond,
        private string  $description,
        private string  $theme,
        private ?string $image
    ) {
    }

    public function getId(): ?int { return $this->id; }
    public function setId(?int $id): void { $this->id = $id; }

    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): void { $this->nom = $nom; }

    public function getFamilleOlfactive(): string { return $this->familleOlfactive; }
    public function setFamilleOlfactive(string $f): void { $this->familleOlfactive = $f; }

    public function getConcentration(): string { return $this->concentration; }
    public function setConcentration(string $c): void { $this->concentration = $c; }

    public function getContenanceMl(): int { return $this->contenanceMl; }
    public function setContenanceMl(int $c): void { $this->contenanceMl = $c; }

    public function getPrix(): int { return $this->prix; }
    public function setPrix(int $prix): void { $this->prix = $prix; }

    public function getNotesTete(): string { return $this->notesTete; }
    public function setNotesTete(string $n): void { $this->notesTete = $n; }

    public function getNotesCoeur(): string { return $this->notesCoeur; }
    public function setNotesCoeur(string $n): void { $this->notesCoeur = $n; }

    public function getNotesFond(): string { return $this->notesFond; }
    public function setNotesFond(string $n): void { $this->notesFond = $n; }

    public function getDescription(): string { return $this->description; }
    public function setDescription(string $d): void { $this->description = $d; }

    public function getTheme(): string { return $this->theme; }
    public function setTheme(string $t): void { $this->theme = $t; }

    public function getImage(): ?string { return $this->image; }
    public function setImage(?string $image): void { $this->image = $image; }
}
