<?php
namespace App\Demos\Modele\DataObject;

class StructureProposition extends AbstractDataObject
{
    private ?int $id;
    private Question $question;
    private string $titreSection;
    private int $ordre;

    public function __construct(?int $id, Question $question, string $titreSection, int $ordre){
        $this->id = $id;
        $this->question = $question;
        $this->titreSection = $titreSection;
        $this->ordre = $ordre;
    }

    public function getQuestion(): Question
    {
        return $this->question;
    }

    public function setQuestion(Question $question): void
    {
        $this->question = $question;
    }

    public function getTitreSection(): string
    {
        return $this->titreSection;
    }

    public function setTitreSection(string $titreSection): void
    {
        $this->titreSection = $titreSection;
    }

    public function getOrdre(): int
    {
        return $this->ordre;
    }

    public function setOrdre(int $ordre): void
    {
        $this->ordre = $ordre;
    }

    public function getId(): ?int
    {
        return $this->id;
    }


}