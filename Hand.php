<?php
require_once 'Kaart.php';

class Hand {
    public $Kaarten;
    private $spelerNr;
    
    function __construct($spelerNr) {
        $this->Kaarten = array();
        $this->spelerNr = $spelerNr;
    }
    
    public function ToevoegenAanHand($kaart) {
        if ($kaart != null) {
            array_push($this->Kaarten, $kaart);
        }
    }
    
    public function VerwijderVanHand($id) {
        if (isset($this->Kaarten[$id])) {
            $kaart = $this->Kaarten[$id];
            unset($this->Kaarten[$id]);
            $this->herschikHand();
            return $kaart;
        }
        return null;
    }
    
    private function herschikHand() {
        $this->Kaarten = array_values($this->Kaarten);
    }
    
    public function ShowHand($beurt, $spelleider = null) {
        $isAanBeurt = ($this->spelerNr == $beurt);
        $activeClass = $isAanBeurt ? ' active-turn' : '';
        echo "<hand class='P" . $this->spelerNr . $activeClass . "'>";
        foreach ($this->Kaarten as $key => $kaart) {
            $isSpeelbaar = ($isAanBeurt && $spelleider != null) ? $spelleider->IsKaartSpeelbaar($key) : false;
            $speelbaarClass = $isSpeelbaar ? ' speelbaar' : '';
            echo "<kaart class='kaart" . $speelbaarClass . "' onclick='window.location.href=\"index.php?Kaart=" . $key . "\";'>";
            $kaart->ShowKaart($isAanBeurt);
            echo "</kaart>";
        }
        echo "</hand>";
    }
}
?>

