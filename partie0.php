<?php

class Voiture
{
    public $marque;
    public $couleur;

    public function setMarque($marque)
    {
        $this->marque = $marque;
    }

    public function setCouleur($couleur)
    {
        $this->couleur = $couleur;
    }

    public function afficher()
    {
        echo "Marque : " . $this->marque . PHP_EOL;
        echo "Couleur : " . $this->couleur . PHP_EOL;
    }
}

$v1 = new Voiture();
$v1->setMarque("Toyota");
$v1->setCouleur("Noire");

$v2 = new Voiture();
$v2->setMarque("Renault");
$v2->setCouleur("Rouge");

echo "Voiture 1" . PHP_EOL;
$v1->afficher();

echo "Voiture 2" . PHP_EOL;
$v2->afficher();

// 0.3 Les objets ont leurs propres valeurs de proprietes.
// Modifier $v1 ne change pas $v2.
