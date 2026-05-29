<?php
interface Game {
    public function getTitle(): string;
    public function accept(GameVisitor $visitor): void;
}

class PremiumGame implements Game {
    public function __construct(private string $title, private float $price) {}
    public function getTitle(): string { return $this->title; }
    public function getPrice(): float { return $this->price; }
    public function accept(gamevisitor $v): void { $v->visitPremiumGame($this); }
}

class GachaGame implements Game {
    public function __construct(private string $title, private float $revenue) {}
    public function getTitle(): string { return $this->title; }
    public function getRevenue(): float { return $this->revenue; }
    public function accept(gamevisitor $v): void { $v->visitGachaGame($this); }
}

class GameBajak implements Game {
    public function __construct(private string $title) {}
    public function getTitle(): string { return $this->title; }
    public function accept(gamevisitor $v): void { $v->visitGameBajak($this); }
}