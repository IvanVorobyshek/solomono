<?php

declare(strict_types=1);

namespace App\Models;

class Product
{
    public function __construct(
        public int $id,
        public string $name,
        public float $price,
        public string $createdAt,
    ) {}

    public function toArray(): array
    {
        return [
            'id'         => $this->id,
            'name'       => $this->name,
            'price'      => round($this->price, 2),
            'created_at' => $this->createdAt,
        ];
    }
}