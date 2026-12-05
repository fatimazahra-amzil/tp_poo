<?php

class Voiture
{
    public function __construct(
        public string $couleur = "Blanche",
        public int $vitesse = 0
    ) {
    }

    public function afficher(): void
    {
        echo "Couleur : {$this->couleur} | Vitesse : {$this->vitesse} km/h" . PHP_EOL;
    }
}

$v1 = new Voiture();
$v2 = new Voiture("Rouge", 50);
$v3 = new Voiture("Noire");

$v1->afficher();
$v2->afficher();
$v3->afficher();

class Personne
{
    public string $nom;
    public string $prenom;

    public function __construct(string $nom = "", string $prenom = "")
    {
        $this->nom = $nom;
        $this->prenom = $prenom;
    }

    public function __destruct()
    {
        echo "Détruire " . __CLASS__ . PHP_EOL;
    }
}

$personne = new Personne("Hachimi", "Sara");
echo $personne->prenom . " " . $personne->nom . PHP_EOL;

unset($personne);
echo "Fin du script." . PHP_EOL;
