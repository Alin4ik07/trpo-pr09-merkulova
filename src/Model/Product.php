<?php

declare(strict_types=1);

namespace App\Model;

class Product
{
    public function __construct(
        private int $id,
        private string $name,
        private float $price,
        private int $categoryId,
        private int $stock,
        private ?Category $category = null
    ) {
    }

    public static function fromArray(array $data, ?Category $category = null): self
    {
        return new self(
            (int)($data['id'] ?? 0),
            (string)($data['name'] ?? ''),
            (float)($data['price'] ?? 0),
            (int)($data['category_id'] ?? 0),
            isset($data['stock']) ? (int)$data['stock'] : 10,
            $category
        );
    }

    public function getId(): int
    {
        return $this->id;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function getPrice(): float
    {
        return $this->price;
    }

    public function getCategoryId(): int
    {
        return $this->categoryId;
    }

    public function getStock(): int
    {
        return $this->stock;
    }

    public function getCategory(): ?Category
    {
        return $this->category;
    }

    public function getCategoryName(): string
    {
        return $this->category?->getName() ?? 'Без категории';
    }

    public function isInStock(): bool
    {
        return $this->stock > 0;
    }

    public function getFormattedPrice(): string
    {
        return number_format($this->price, 0, ',', ' ') . ' ₽';
    }
}
