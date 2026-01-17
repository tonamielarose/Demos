<?php

namespace App\Demos\Modele\DataObject;

class Themes extends AbstractDataObject
{
    private string $nomTheme;

    public function __construct(string $nomTheme)
    {
        $this->nomTheme = $nomTheme;
    }

    public function getNomTheme(): string
    {
        return $this->nomTheme;
    }

    public function setNomTheme(string $nomTheme): void
    {
        $this->nomTheme = $nomTheme;
    }

}