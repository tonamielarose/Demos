<?php

namespace App\Demos\Lib;

/**
 * Conteneur de dépendances
 * 
 * Cette classe implémente un conteneur simple pour gérer l'instanciation et
 * le stockage des services de l'application (repositories, contrôleurs, etc.).
 */
class Conteneur
{
    /**
     * Instance unique du conteneur
     * 
     * @var Conteneur|null
     */
    private static ?Conteneur $instance = null;

    /**
     * Liste des services enregistrés
     * 
     * @var array<string, mixed>
     */
    private array $dependances = [];

    /**
     * Constructeur privé pour empêcher l'instanciation directe
     */
    private function __construct()
    {
    }

    /**
     * Récupère l'instance unique du conteneur
     * 
     * @return Conteneur L'instance du conteneur
     */
    public static function getInstance(): Conteneur
    {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Enregistre un service dans le conteneur
     * 
     * @param string $nom Le nom du service (clé)
     * @param mixed $service L'instance du service ou une closure pour le créer
     * 
     * @return void
     */
    public function enregistrerService(string $nom, mixed $service): void
    {
        if (!isset($this->dependances[$nom])) {
            $this->dependances[$nom] = $service;
        }
    }

    /**
     * Récupère un service depuis le conteneur
     * 
     * @param string $nom Le nom du service à récupérer
     * 
     * @return mixed L'instance du service
     */
    public function recupererService(string $nom): mixed
    {
        return $this->dependances[$nom] ?? null;
    }
}
