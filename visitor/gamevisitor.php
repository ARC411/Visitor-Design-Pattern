<?php
interface GameVisitor {
    public function visitPremiumGame(PremiumGame $game): void;
    public function visitGachaGame(GachaGame $game): void;
    public function visitGameBajak(GameBajak $game): void;
}