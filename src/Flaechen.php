<?php

use Felixe08\Rechteck\Flaeche;

class Flaechen
{
    private array $flaechen = [];

    public function addFlaeche(Rechteck $r): void {
        $this->flaechen[] = $r;
    }
}