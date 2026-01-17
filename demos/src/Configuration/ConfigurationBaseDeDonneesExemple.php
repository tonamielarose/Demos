<?php
namespace App\Demos\Configuration;
class ConfigurationBaseDeDonneesExemple {

    static private array $configurationBaseDeDonneesExemple = array(
        'nomHote' => 'webinfo.iutmontp.univ-montp2.fr',
        'nomBaseDeDonnees' => 'SAE3_Q1D',
        'port' => '3316',
        'login' => '',
        'motDePasse' => ''
    );

    static public function getLogin() : string {
        return ConfigurationBaseDeDonneesExemple::$configurationBaseDeDonneesExemple['login'];
    }

    static public function getNomHote() : string {
        return ConfigurationBaseDeDonneesExemple::$configurationBaseDeDonneesExemple['nomHote'];
    }

    static public function getPort() : string {
        return ConfigurationBaseDeDonneesExemple::$configurationBaseDeDonneesExemple['port'];
    }

    static public function getNomBaseDeDonnees() : string {
        return ConfigurationBaseDeDonneesExemple::$configurationBaseDeDonneesExemple['nomBaseDeDonnees'];
    }

    static public function getMotDePasse() : string {
        return ConfigurationBaseDeDonneesExemple::$configurationBaseDeDonneesExemple['motDePasse'];
    }
}
