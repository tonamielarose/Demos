<?php

namespace App\Demos\Modele\DataObject;

class AssocierTheme extends AbstractDataObject
{
    private Question $question;
    private Themes $theme;

    public function __construct(Question $question, Themes $theme)
    {
        $this->question = $question;
        $this->theme = $theme;
    }

    public function getQuestion(): Question
    {
        return $this->question;
    }

    public function getTheme(): Themes
    {
        return $this->theme;
    }

    public function setQuestion(Question $question): void
    {
        $this->question = $question;
    }

    public function setTheme(Themes $theme): void
    {
        $this->theme = $theme;
    }

}