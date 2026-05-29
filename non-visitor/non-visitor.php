<?php
namespace GameStoreNonVisitor;

// INTERFACE ELEMENT (Terpaksa bengkak setiap ada fitur baru)
interface Game {
    public function getTitle(): string;
    
    // Fitur baru terpaksa ditambahkan langsung ke kontrak utama
    public function calculateTax(): void;
    public function applyPromo(): void;
}

// CONCRETE ELEMENTS (Jadi kotor karena ngurusin Pajak & Promo)
class PremiumGame implements Game {
    public function __construct(private string $title, private float $price) {}
    
    public function getTitle(): string { return $this->title; }
    public function getPrice(): float { return $this->price; }

    // Logika pajak nyampur di dalam class game
    public function calculateTax(): void {
        $tax = $this->price * 0.11;
        echo "[PAJAK] Game Premium '{$this->title}': Rp" . number_format($tax, 0, ',', '.') . "\n";
    }

    // Logika promo juga nyampur di sini
    public function applyPromo(): void {
        $discount = $this->price * 0.20;
        echo "[PROMO] Game Premium '{$this->title}' diskon sebesar Rp" . number_format($discount, 0, ',', '.') . "!\n";
    }
}

class GachaGame implements Game {
    public function __construct(private string $title, private float $monthlyRevenue) {}
    
    public function getTitle(): string { return $this->title; }
    public function getMonthlyRevenue(): float { return $this->monthlyRevenue; }

    // Logika pajak gacha masuk sini
    public function calculateTax(): void {
        $tax = $this->monthlyRevenue * 0.05;
        echo "[PAJAK] Game Gacha '{$this->title}': Rp" . number_format($tax, 0, ',', '.') . "\n";
    }

    // Logika promo gacha masuk sini
    public function applyPromo(): void {
        echo "[PROMO] Player Game Gacha '{$this->title}' dapat 10x Free Pull!\n";
    }
}

// KODE EKSEKUSI (Client)

$catalog = [
    new PremiumGame("Resident Evil 9", 850000),
    new PremiumGame("Dynasty Warriors Origins", 700000),
    new GachaGame("Azur Lane", 50000000)
];

echo "=== SIMULASI HITUNG PAJAK ===\n";
foreach ($catalog as $game) {
    $game->calculateTax(); // Langsung dipanggil dari object gamenya
}

echo "\n=== SIMULASI EVENT PROMO ===\n";
foreach ($catalog as $game) {
    $game->applyPromo(); // Langsung dipanggil dari object gamenya
}