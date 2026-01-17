<?php
namespace App\Demos\Modele\DataObject;
class TypeVote extends AbstractDataObject
{
    private string $codeType;
    private string $nomType;

    public function __construct(string $codeType, string $nomType)
    {
        $this->codeType = $codeType;
        $this->nomType = $nomType;
    }

    public function getCodeType(): string
    {
        return $this->codeType;
    }

    public function setCodeType(string $codeType): void
    {
        $this->codeType = $codeType;
    }

    public function getNomType(): string
    {
        return $this->nomType;
    }

    public function setNomType(string $nomType): void
    {
        $this->nomType = $nomType;
    }


}