<?php
namespace Felixe08\Rechtecke;
class Flaechen
{
    private array $flaechen = [];

    public function addFlaeche(Rechteck $r): void {
        $this->flaechen[] = $r;
    }

    public function getFlaeche(): float {
        foreach ($this->flaechen as $flaeche) {
            $sum = $sum + $flaeche->getFlaeche();
        }

        return $sum;
    }
}