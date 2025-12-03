<?php
namespace Felixe08\Rechtecke;
class Rechteck
{
    private $hoehe = 0.0;
    private $breite = 0.0;

    function __construct(float $hoehe, float $breite)
    {
        $this->hoehe = $hoehe;
        $this->breite = $breite;
    }

    function getFlaeche()
    {
        return $this->hoehe * $this->breite;
    }
}