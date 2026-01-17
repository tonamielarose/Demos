<?php
namespace App\Demos\Modele\DataObject;
class AssocierSectionProposition extends AbstractDataObject{
    private Section $section;
    private Proposition $proposition;

    public function __construct(Section $section, Proposition $proposition){
        $this->section = $section;
        $this->proposition = $proposition;
    }

    public function getSection(): Section
    {
        return $this->section;
    }

    public function setSection(Section $section): void
    {
        $this->section = $section;
    }

    public function getProposition(): Proposition
    {
        return $this->proposition;
    }

    public function setProposition(Proposition $proposition): void
    {
        $this->proposition = $proposition;
    }


}