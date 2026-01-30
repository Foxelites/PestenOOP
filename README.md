# Pesten - Kaartspel OOP

## Hoe het spel te openen

### Optie 1: PHP Built-in Server (Aanbevolen)

1. **Installeer PHP** (als je het nog niet hebt):
   - Download PHP van https://windows.php.net/download/
   - Of installeer XAMPP (bevat PHP + Apache): https://www.apachefriends.org/

2. **Open een terminal/command prompt** in deze map (PestenOOP)

3. **Start de PHP server**:
   ```
   php -S localhost:8000
   ```

4. **Open je browser** en ga naar:
   ```
   http://localhost:8000/index.php
   ```

### Optie 2: XAMPP/WAMP

1. **Installeer XAMPP** van https://www.apachefriends.org/

2. **Kopieer de PestenOOP map** naar:
   - XAMPP: `C:\xampp\htdocs\PestenOOP`
   - WAMP: `C:\wamp\www\PestenOOP`

3. **Start Apache** via XAMPP/WAMP Control Panel

4. **Open je browser** en ga naar:
   ```
   http://localhost/PestenOOP/index.php
   ```

## Spelregels

- Klik op een kaart in je hand om deze te spelen
- Klik op het deck om een kaart te pakken
- Speciale kaarten:
  - **2**: Volgende speler pakt 2 kaarten
  - **8**: Volgende speler slaat beurt over
  - **10**: Iedereen geeft een willekeurige kaart door naar rechts
  - **J (Boer)**: Kan overal op gespeeld worden
  - **K**: Huidige speler moet nog een kaart spelen
  - **A**: Draait speelrichting om
  - **X (Joker)**: Volgende speler pakt 5 kaarten

## Configuratie

Het aantal spelers kan aangepast worden in `index.php` op regel 7:
```php
$aantalSpelers = 2; // Verander naar 2-6 spelers
```
