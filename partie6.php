<?php

class Animal
{
    public function manger(): void
    {
        echo "Je mange." . PHP_EOL;
    }
}

class Chien extends Animal
{
    public function aboyer(): void
    {
        echo "Wouf !" . PHP_EOL;
    }
}

class Chat extends Animal
{
    public function miauler(): void
    {
        echo "Miaou !" . PHP_EOL;
    }
}

class Personne
{
    public string $nom;
    public string $prenom;

    private string $dateNaissance;

    public function __construct(string $nom, string $prenom, string $dateNaissance)
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
        $this->dateNaissance = $dateNaissance;
    }

    protected function getAge(): int
    {
        $naissance = new DateTime($this->dateNaissance);
        $aujourdhui = new DateTime();

        return $naissance->diff($aujourdhui)->y;
    }

    public function __toString(): string
    {
        return $this->prenom . " " . $this->nom . " (" . $this->getAge() . " ans)";
    }
}

class Etudiant extends Personne
{
    private string $cne;

    public function __construct(string $nom, string $prenom, string $dateNaissance, string $cne)
    {
        parent::__construct($nom, $prenom, $dateNaissance);
        $this->cne = $cne;
    }

    public function getCne(): string
    {
        return $this->cne;
    }

    public function __toString(): string
    {
        return parent::__toString() . " - CNE : " . $this->cne;
    }
}

$etudiants = [];
$etudiants[] = new Etudiant("Amzil", "Fatima", "2004-03-10", "CNE001");
$etudiants[] = new Etudiant("Alami", "Sara", "2003-07-22", "CNE002");
$etudiants[] = new Etudiant("Hachimi", "Youssef", "2005-01-15", "CNE003");
$etudiants[] = new Etudiant("Bennani", "Lina", "2004-09-05", "CNE004");
$etudiants[] = new Etudiant("Idrissi", "Adam", "2003-12-18", "CNE005");

foreach ($etudiants as $etudiant) {
    echo $etudiant . PHP_EOL;
}
