<?php
class Autor {
    public $id;
    public $nom;
    public $nacionalidad;

    public function __construct(?int $id, $nom, $nac) {
        $this->id = $id;
        $this->nom = $nom;
        $this->nacionalidad = $nac;
    }

    public function toCard() {
        return "<h3>" . $this->nom. "</h3> <br> <p>" . $this->nacionalidad. "</p>";
    }
    
}