<?php
namespace App\MaisonSillage\Modele\DataObject;

class Utilisateur extends AbstractDataObject
{
    public function __construct(
        private string  $login,
        private string  $nom,
        private string  $prenom,
        private string  $mdpHache,
        private bool    $estAdmin,
        private ?string $email,
        private ?string $emailAValider,
        private ?string $nonce
    ) {
    }

    public function getLogin(): string { return $this->login; }
    public function setLogin(string $login): void { $this->login = substr($login, 0, 64); }

    public function getNom(): string { return $this->nom; }
    public function setNom(string $nom): void { $this->nom = $nom; }

    public function getPrenom(): string { return $this->prenom; }
    public function setPrenom(string $prenom): void { $this->prenom = $prenom; }

    public function getMdpHache(): string { return $this->mdpHache; }
    public function setMdpHache(string $mdpHache): void { $this->mdpHache = $mdpHache; }

    public function isEstAdmin(): bool { return $this->estAdmin; }
    public function setEstAdmin(bool $estAdmin): void { $this->estAdmin = $estAdmin; }

    public function getEmail(): ?string { return $this->email; }
    public function setEmail(?string $email): void { $this->email = $email; }

    public function getEmailAValider(): ?string { return $this->emailAValider; }
    public function setEmailAValider(?string $e): void { $this->emailAValider = $e; }

    public function getNonce(): ?string { return $this->nonce; }
    public function setNonce(?string $nonce): void { $this->nonce = $nonce; }
}
