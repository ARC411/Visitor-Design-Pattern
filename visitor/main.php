<?php
require_once 'Game.php';
require_once 'GameVisitor.php';
require_once 'visitors/TaxVisitor.php';
require_once 'visitors/PromoVisitor.php'; // (Anggap file ini ada)

$catalog = [
    new PremiumGame("Resident Evil 9", 850000),
    new PremiumGame("Dynasty Warriors Origins", 700000),
    new GachaGame("Azur Lane", 50000000),
    new GachaGame("Genshin Impact", 10000000),
    new GameBajak("Elden Ring")
];

$taxCalculator = new TaxVisitor();
$promoEvent = new PromoVisitor();

echo "=== SIMULASI HITUNG PAJAK ===\n";
foreach ($catalog as $game) {
    // Platform tinggal menyuruh tiap game menerima "Petugas Pajak"
    $game->accept($taxCalculator);
}

echo "\n=== SIMULASI EVENT PROMO ===\n";
foreach ($catalog as $game) {
    // Platform tinggal menyuruh tiap game menerima "Petugas Promo"
    $game->accept($promoEvent);
}