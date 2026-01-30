<?php
class Kaart {
    private $waarde;
    private $teken;
    
    function __construct($waarde, $teken) {
        $this->waarde = $waarde;
        $this->teken = $teken;
    }
    
    public function GetWaarde() {
        return $this->waarde;
    }
    
    public function GetTeken() {
        return $this->teken;
    }
    
    public function ShowKaart($Zichtbaar = false) {
        if ($Zichtbaar) {
            if ($this->waarde == 'X' || $this->teken == 'J') {
                echo "<img src='img/XX.svg' alt='Joker' />";
            } else {
                $imageName = $this->teken . $this->waarde . ".svg";
                echo "<img src='img/$imageName' alt='{$this->waarde} {$this->teken}' />";
            }
        } else {
            echo "<img src='img/rood.svg' alt='Achterkant' />";
        }
    }
}
?>

