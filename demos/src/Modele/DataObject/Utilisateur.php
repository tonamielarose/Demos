<?php

namespace App\Demos\Modele\DataObject;

use DateTime;

class Utilisateur extends AbstractDataObject
{
    private string $login;
    private string $email;
    private string $mdpHache;
    private string $nom;
    private string $prenom;
    private DateTime $dateNaissance;
    private bool $estAdmin;

    /**
     * @param string $login
     * @param string $email
     * @param string $mdpHache
     * @param string $nom
     * @param string $prenom
     * @param DateTime $dateNaissance
     * @param bool $estAdmin
     */
    public function __construct(string $login, string $email, string $mdpHache, string $nom, string $prenom, DateTime $dateNaissance, bool $estAdmin)
    {
        $this->login = $login;
        $this->email = $email;
        $this->mdpHache = $mdpHache;
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
        $this->estAdmin = $estAdmin;
    }

    public function getLogin(): string
    {
        return $this->login;
    }

    public function setLogin(string $login): void
    {
        $this->login = $login;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): void
    {
        $this->email = $email;
    }

    public function getMdpHache(): string
    {
        return $this->mdpHache;
    }

    public function setMdpHache(string $mdpHache): void
    {
        $this->mdpHache = $mdpHache;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function getPrenom(): string
    {
        return $this->prenom;
    }

    public function setPrenom(string $prenom): void
    {
        $this->prenom = $prenom;
    }

    public function getDateNaissance(): DateTime
    {
        return $this->dateNaissance;
    }

    public function setDateNaissance(DateTime $dateNaissance): void
    {
        $this->dateNaissance = $dateNaissance;
    }

    public function isAdmin(): bool
    {
        return $this->estAdmin;
    }

    public function setIsAdmin(bool $estAdmin): void
    {
        $this->estAdmin = $estAdmin;
    }
}