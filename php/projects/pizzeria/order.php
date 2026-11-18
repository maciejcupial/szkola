<?php
// Pizzeria: orders built from the PizzaOrder class. Steps 1-3 are in README.md.

class PizzaOrder {
    public $customerName = "";
    public $pizza = "";
    public $size = "";
    public $quantity = 0;

    public $sizeNames = ["small" => "mała", "medium" => "średnia", "large" => "duża"];

    public function __construct($customerName, $pizza, $size, $quantity) {
        // TU ZMIEŃ (krok 1): zapisz cztery parametry we właściwościach przez $this->
    }

    public function getSummary() {
        // TU ZMIEŃ (krok 1): zwróć tekst „Margherita, średnia, sztuk: 2”
        return "";
    }
}

$order1 = new PizzaOrder("Ola", "Margherita", "medium", 2);
$order2 = new PizzaOrder("Kuba", "Hawajska", "large", 1);
?>
<!DOCTYPE html>
<html lang="pl">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Zamówienia</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <!-- TU ZMIEŃ: nazwa Twojej pizzerii -->
  <h1>Pizzeria Pod Kogutem</h1>
  <p class="meta">Zamówienia</p>

  <div class="card">
    <h2><?= htmlspecialchars($order1->customerName) ?></h2>
    <p><?= htmlspecialchars($order1->getSummary()) ?></p>
  </div>

  <div class="card">
    <h2><?= htmlspecialchars($order2->customerName) ?></h2>
    <p><?= htmlspecialchars($order2->getSummary()) ?></p>
  </div>
</body>
</html>
