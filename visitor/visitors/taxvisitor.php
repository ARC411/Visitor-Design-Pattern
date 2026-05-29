<?php
class TaxVisitor implements GameVisitor {
    public function visitPremiumGame(PremiumGame $g): void {
        echo "Pajak Premium " . $g->getTitle() . ": Rp" . ($g->getPrice() * 0.11) . "\n";
    }
    public function visitGachaGame(GachaGame $g): void {
        echo "Pajak Gacha " . $g->getTitle() . ": Rp" . ($g->getRevenue() * 0.05) . "\n";
    }
    public function visitGameBajak(GameBajak $g): void {
        echo "Pajak Game Bajak " . $g->getTitle() . ": Rp0 (Ilegal)\n";
    }
}