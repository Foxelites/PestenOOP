<?php
require_once 'Deck.php';
require_once 'Hand.php';
require_once 'Aflegstapel.php';

class Spelleider {
    public $Deck;
    public $Aflegstapel;
    public $Spelers;
    private $beurt;
    private $LR;
    
    function __construct($SpelersAantal) {
        $this->Deck = new Deck();
        $this->Aflegstapel = new Aflegstapel();
        $this->Spelers = array();
        $this->LR = true;
        
        for ($i = 0; $i < $SpelersAantal; $i++) {
            $this->Spelers[$i] = new Hand($i);
        }
        
        for ($i = 0; $i < 7; $i++) {
            foreach ($this->Spelers as $speler) {
                $kaart = $this->Deck->Rapen();
                $speler->ToevoegenAanHand($kaart);
            }
        }
        
        $eersteKaart = $this->Deck->Rapen();
        if ($eersteKaart != null) {
            $this->Aflegstapel->PlaatsKaart($eersteKaart);
        }
        
        $this->beurt = rand(0, $SpelersAantal - 1);
    }
    
    function VolgendeSpeler() {
        if ($this->LR) {
            $this->beurt++;
        } else {
            $this->beurt--;
        }
        
        if ($this->beurt >= count($this->Spelers)) {
            $this->beurt = 0;
        }
        if ($this->beurt < 0) {
            $this->beurt = count($this->Spelers) - 1;
        }
    }
    
    private function winnen() {
        if (count($this->Spelers[$this->beurt]->Kaarten) == 1) {
            $laatsteKaart = $this->Spelers[$this->beurt]->Kaarten[0];
            $waarde = $laatsteKaart->GetWaarde();
            
            $pestKaarten = array('2', '8', '10', 'J', 'K', 'A', 'X');
            if (in_array($waarde, $pestKaarten)) {
                $this->Spelers[$this->beurt]->ToevoegenAanHand($this->Deck->Rapen());
                $this->Spelers[$this->beurt]->ToevoegenAanHand($this->Deck->Rapen());
            }
        }
    }
    
    private function speelKaart($kaartid) {
        $this->winnen();
        
        if (!isset($this->Spelers[$this->beurt]->Kaarten[$kaartid])) {
            return;
        }
        
        $kaart = $this->Spelers[$this->beurt]->Kaarten[$kaartid];
        $bovensteKaart = $this->Aflegstapel->GetBovensteKaart();
        
        $magSpelen = false;
        
        if ($bovensteKaart == null) {
            $magSpelen = true;
        } else {
            $kaartWaarde = $kaart->GetWaarde();
            $kaartTeken = $kaart->GetTeken();
            $bovensteWaarde = $bovensteKaart->GetWaarde();
            $bovensteTeken = $bovensteKaart->GetTeken();
            
            if ($bovensteWaarde == 'X' || $bovensteTeken == 'J') {
                $magSpelen = true;
            }
            else if ($kaartWaarde == 'X' || $kaartTeken == 'J') {
                $magSpelen = true;
            }
            else if ($kaartWaarde == 'J') {
                $magSpelen = true;
            }
            else if ($kaartWaarde == $bovensteWaarde || $kaartTeken == $bovensteTeken) {
                $magSpelen = true;
            }
        }
        
        if ($magSpelen) {
            $gespeeldeKaart = $this->Spelers[$this->beurt]->VerwijderVanHand($kaartid);
            
            if ($gespeeldeKaart != null) {
                $this->Aflegstapel->PlaatsKaart($gespeeldeKaart);
                
                $waarde = $gespeeldeKaart->GetWaarde();
                
                switch ($waarde) {
                    case '2':
                        $this->VolgendeSpeler();
                        $this->Spelers[$this->beurt]->ToevoegenAanHand($this->Deck->Rapen());
                        $this->Spelers[$this->beurt]->ToevoegenAanHand($this->Deck->Rapen());
                        $this->VolgendeSpeler();
                        break;
                        
                    case '8':
                        $this->VolgendeSpeler();
                        $this->VolgendeSpeler();
                        break;
                        
                    case '10':
                        $aantalSpelers = count($this->Spelers);
                        $doorgegevenKaarten = array();
                        
                        for ($i = 0; $i < $aantalSpelers; $i++) {
                            $spelerIndex = ($this->beurt + $i) % $aantalSpelers;
                            $aantalKaarten = count($this->Spelers[$spelerIndex]->Kaarten);
                            
                            if ($aantalKaarten > 0) {
                                $randomIndex = rand(0, $aantalKaarten - 1);
                                $kaart = $this->Spelers[$spelerIndex]->VerwijderVanHand($randomIndex);
                                $doorgegevenKaarten[$spelerIndex] = $kaart;
                            }
                        }
                        
                        for ($i = 0; $i < $aantalSpelers; $i++) {
                            $spelerIndex = ($this->beurt + $i) % $aantalSpelers;
                            $ontvangerIndex = ($spelerIndex + 1) % $aantalSpelers;
                            
                            if (isset($doorgegevenKaarten[$spelerIndex])) {
                                $this->Spelers[$ontvangerIndex]->ToevoegenAanHand($doorgegevenKaarten[$spelerIndex]);
                            }
                        }
                        
                        $this->VolgendeSpeler();
                        break;
                        
                    case 'J':
                        $this->VolgendeSpeler();
                        break;
                        
                    case 'K':
                        break;
                        
                    case 'A':
                        $this->LR = !$this->LR;
                        $this->VolgendeSpeler();
                        break;
                        
                    case 'X':
                        $this->VolgendeSpeler();
                        for ($i = 0; $i < 5; $i++) {
                            $this->Spelers[$this->beurt]->ToevoegenAanHand($this->Deck->Rapen());
                        }
                        $this->VolgendeSpeler();
                        break;
                        
                    default:
                        $this->VolgendeSpeler();
                        break;
                }
            }
        }
    }
    
    private function kaartPakken() {
        $this->Spelers[$this->beurt]->ToevoegenAanHand($this->Deck->Rapen());
        
        if (count($this->Deck->Kaarten) < 3) {
            $kaarten = $this->Aflegstapel->GeefAlleKaarten();
            foreach ($kaarten as $kaart) {
                array_push($this->Deck->Kaarten, $kaart);
            }
            $this->Deck->Schudden();
        }
    }
    
    public function GetBeurt() {
        return $this->beurt;
    }
    
    public function GetWinnaar() {
        for ($i = 0; $i < count($this->Spelers); $i++) {
            if (count($this->Spelers[$i]->Kaarten) == 0) {
                return $i;
            }
        }
        return -1;
    }
    
    public function IsKaartSpeelbaar($kaartid) {
        if (!isset($this->Spelers[$this->beurt]->Kaarten[$kaartid])) {
            return false;
        }
        
        $kaart = $this->Spelers[$this->beurt]->Kaarten[$kaartid];
        $bovensteKaart = $this->Aflegstapel->GetBovensteKaart();
        
        if ($bovensteKaart == null) {
            return true;
        }
        
        $kaartWaarde = $kaart->GetWaarde();
        $kaartTeken = $kaart->GetTeken();
        $bovensteWaarde = $bovensteKaart->GetWaarde();
        $bovensteTeken = $bovensteKaart->GetTeken();
        
        if ($bovensteWaarde == 'X' || $bovensteTeken == 'J') {
            return true;
        }
        if ($kaartWaarde == 'X' || $kaartTeken == 'J') {
            return true;
        }
        if ($kaartWaarde == 'J') {
            return true;
        }
        if ($kaartWaarde == $bovensteWaarde || $kaartTeken == $bovensteTeken) {
            return true;
        }
        
        return false;
    }
    
    public function Klik($waarde) {
        if ($waarde == "pakken") {
            $this->kaartPakken();
            $this->VolgendeSpeler();
        } else {
            $this->speelKaart($waarde);
            
            if (count($this->Deck->Kaarten) < 3) {
                $kaarten = $this->Aflegstapel->GeefAlleKaarten();
                foreach ($kaarten as $kaart) {
                    array_push($this->Deck->Kaarten, $kaart);
                }
                $this->Deck->Schudden();
            }
        }
    }
    
    public function Show() {
        for ($i = 0; $i < count($this->Spelers); $i++) {
            $this->Spelers[$i]->ShowHand($this->beurt, $this);
        }
        echo "<tafel>";
        $this->Deck->ShowDeck();
        $this->Aflegstapel->ShowAflegstapel();
        echo "</tafel>";
        
        echo "<div class='turn-indicator'>";
        echo "Speler " . ($this->beurt + 1) . " is aan de beurt";
        echo "</div>";
        
        $winnaar = $this->GetWinnaar();
        if ($winnaar >= 0) {
            echo "<div class='winner-message'>";
            echo "SPELER " . ($winnaar + 1) . " HEEFT GEWONNEN!";
            echo "</div>";
        }
    }
}
?>

