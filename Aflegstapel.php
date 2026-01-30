<?php
require_once 'Kaart.php';

class Aflegstapel {
    public $Kaarten;
    
    function __construct() {
        $this->Kaarten = array();
    }
    
    function PlaatsKaart($kaart) {
        if ($kaart != null) {
            array_push($this->Kaarten, $kaart);
        }
    }
    
    function GeefAlleKaarten() {
        $aantal = count($this->Kaarten);
        
        if ($aantal > 1) {
            $alleKaarten = array_slice($this->Kaarten, 0, -1);
            $this->Kaarten = array($this->Kaarten[$aantal - 1]);
            return $alleKaarten;
        }
        
        return array();
    }
    
    function ShowAflegstapel() {
        echo "<aflegstapel>";
        foreach ($this->Kaarten as $kaart) {
            echo "<kaart>";
            $kaart->ShowKaart(true);
            echo "</kaart>";
        }
        echo "</aflegstapel>";
    }
    
    function GetBovensteKaart() {
        return empty($this->Kaarten) ? null : end($this->Kaarten);
    }
}
?>

