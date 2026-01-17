<?php

namespace App\Demos\Modele\DataObject;

class Section extends AbstractDataObject
{

    private ?string $id;
    private StructureProposition $structure;
    private string $texteContenu;

    public function __construct(?string $id, StructureProposition $structure, string $texteContenu)
    {
        $this->id = $id;
        $this->structure = $structure;
        $this->texteContenu = $texteContenu;
    }

    public function getId(): ?string
    {
        return $this->id;
    }

    public function setId(?string $id): void
    {
        $this->id = $id;
    }

    public function setTexteContenu(string $texteContenu): void
    {
        $this->texteContenu = $texteContenu;
    }

    public function getStructure(): StructureProposition
    {
        return $this->structure;
    }

    public function getTexteContenu(): string
    {
        return $this->texteContenu;
    }

    public function equals(Section $section): bool
    {
        if ($this->id === null || $section->id === null){
            return $this->texteContenu === $section->texteContenu;
        }
        return $this->id === $section->id;
    }

}