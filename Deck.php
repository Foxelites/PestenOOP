<?php
require_once 'Kaart.php';

class Deck {
    public $Kaarten;
    private $waardes;
    private $tekens;
    
    function __construct() {
        $this->Kaarten = array();
        $this->waardes = array('2', '3', '4', '5', '6', '7', '8', '9', '10', 'J', 'Q', 'K', 'A');
        $this->tekens = array('H', 'S', 'R', 'K');
        
        $this->maakNieuwDeck();
        $this->Schudden();
    }
    
    private function maakNieuwDeck() {
        foreach ($this->tekens as $teken) {
            foreach ($this->waardes as $waarde) {
                array_push($this->Kaarten, new Kaart($waarde, $teken));
            }
        }
        array_push($this->Kaarten, new Kaart('X', 'J'));
        array_push($this->Kaarten, new Kaart('X', 'J'));
    }
    
    public function Schudden() {
        shuffle($this->Kaarten);
        shuffle($this->Kaarten);
    }
    
    public function Rapen() {
        return empty($this->Kaarten) ? null : array_shift($this->Kaarten);
    }
    
    public function ShowDeck() {
        echo "<deck onclick='window.location.href=\"index.php?Kaart=pakken\";'>";
        foreach ($this->Kaarten as $kaart) {
            echo "<kaart>";
            $kaart->ShowKaart();
            echo "</kaart>";
        }
        echo "</deck>";
    }
}
?>

