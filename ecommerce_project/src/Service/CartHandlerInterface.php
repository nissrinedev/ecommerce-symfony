<?php

namespace App\Service;

interface CartHandlerInterface
{
    public function add(int $productId, int $quantity = 1): void;
    public function remove(int $productId): void;
    public function getCart(): array;
    public function getTotal(): float;
    public function clear(): void;
}
