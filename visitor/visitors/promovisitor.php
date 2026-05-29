<?php
class PromoVisitor implements GameVisitor {
    public function visitPremiumGame(PremiumGame $game): void {
        $discount = $game->getPrice() * 0.20; // Diskon 20%
        echo "[PROMO] Game Premium '{$game->getTitle()}' diskon sebesar Rp" . number_format($discount, 0, ',', '.') . "!\n";
    }

    public function visitGachaGame(GachaGame $game): void {
        echo "[PROMO] Player Game Gacha '{$game->getTitle()}' dapat 10x Free Pull!\n";
    }
    public function visitGameBajak(GameBajak $game): void {
        echo "[PROMO] Player Game Bajak '{$game->getTitle()}' Ew, Game Bajakan. Jauh Jauh Gih!\n";
    }
}
