<?php
session_start();
require_once 'Kaart.php';
require_once 'Deck.php';
require_once 'Hand.php';
require_once 'Aflegstapel.php';
require_once 'Spelleider.php';

$aantalSpelers = 2;

if (isset($_GET['reset'])) {
    session_destroy();
    header("location:index.php");
    exit;
}

if (isset($_SESSION['Game'])) {
    $Game = unserialize($_SESSION['Game']);
    if (!($Game instanceof Spelleider)) {
        $Game = new Spelleider($aantalSpelers);
    }
} else {
    $Game = new Spelleider($aantalSpelers);
}

if (isset($_GET['Kaart'])) {
    $Game->Klik($_GET['Kaart']);
}

$_SESSION['Game'] = serialize($Game);
$winnaar = $Game->GetWinnaar();
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pesten - Kaartspel</title>
    <style>
        body {
            background: #667eea;
            margin: 0;
            padding: 0;
            font-family: Arial, sans-serif;
        }
        
        kaart img {
            height: 120px;
            width: auto;
            display: block;
        }
        
        hand {
            width: 600px;
            height: 150px;
            display: block;
            position: absolute;
            padding: 10px;
            background: rgba(255,255,255,0.1);
            border: 2px solid #1e90ff;
        }
        
        .P0 {
            left: 50px;
            bottom: 30px;
        }
        
        .P1 {
            right: 50px;
            bottom: 30px;
        }
        
        .active-turn {
            border-color: yellow;
        }
        
        hand kaart {
            display: inline-block;
            cursor: pointer;
            margin: 0 5px;
        }
        
        hand kaart.speelbaar {
            border: 2px solid yellow;
        }
        
        tafel {
            width: 400px;
            left: 50%;
            top: 40%;
            transform: translate(-50%, -50%);
            position: absolute;
            background: rgba(255,255,255,0.2);
            padding: 20px;
            text-align: center;
        }
        
        deck, aflegstapel {
            width: 100px;
            height: 140px;
            display: inline-block;
            cursor: pointer;
            margin: 0 20px;
            position: relative;
        }
        
        deck kaart, aflegstapel kaart {
            position: absolute;
            left: 0;
            top: 0;
        }
        
        .reset-link {
            position: absolute;
            top: 10px;
            right: 10px;
            background: white;
            padding: 10px 20px;
            border: 2px solid #1e90ff;
            text-decoration: none;
            color: #1e90ff;
        }
        
        .turn-indicator {
            position: absolute;
            top: 10px;
            left: 50%;
            transform: translateX(-50%);
            background: #1e90ff;
            color: white;
            padding: 10px 20px;
            font-weight: bold;
        }
        
        .winner-message {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
            background: #f5576c;
            color: white;
            padding: 20px 40px;
            font-size: 24px;
            font-weight: bold;
            z-index: 300;
        }
    </style>
    <?php if ($winnaar >= 0) { ?>
    <script>
        setTimeout(function() {
            window.location.href = 'index.php?reset=1';
        }, 2000);
    </script>
    <?php } ?>
</head>
<body>
    <a href="index.php?reset=1" class="reset-link">Reset</a>
    <?php $Game->Show(); ?>
</body>
</html>

