<?php

class Compte
{
    private float $montant;
    private float $interet;

    public function __construct(float $montantInitial, float $interet)
    {
        $this->montant = $montantInitial;
        $this->interet = $interet;
    }

    public function unAn(): void
    {
        $this->montant = $this->montant * (1 + $this->interet / 100);
    }

    public function getMontant(): float
    {
        return $this->montant;
    }
}

$c1 = new Compte(400, 10);
$c2 = new Compte(2500, 5);

for ($annee = 1; $annee <= 10; $annee++) {
    $c1->unAn();
    $c2->unAn();
}

$montant1 = $c1->getMontant();
$montant2 = $c2->getMontant();

echo "<p>Valeur du compte : " . number_format($montant1, 2, ',', ' ') . " dirhams</p>";
echo "<p>Valeur du compte : " . number_format($montant2, 2, ',', ' ') . " dirhams</p>";
