<?php

declare(strict_types=1);

namespace App\Repository;

use App\Model\Category;
use App\Model\Product;

class ProductRepository
{
    /** @var array<int, Category> */
    private array $categories = [];

    /** @var Product[] */
    private array $products = [];

    public function __construct(string $productsFile, string $categoriesFile)
    {
        $this->loadCategories($categoriesFile);
        $this->loadProducts($productsFile);
    }

    private function loadCategories(string $filePath): void
    {
        if (!file_exists($filePath)) {
            return;
        }

        $items = json_decode((string)file_get_contents($filePath), true) ?? [];
        foreach ($items as $item) {
            $category = Category::fromArray($item);
            $this->categories[$category->getId()] = $category;
        }
    }

    private function loadProducts(string $filePath): void
    {
        if (!file_exists($filePath)) {
            throw new \RuntimeException("Файл товаров не найден: {$filePath}");
        }

        $items = json_decode((string)file_get_contents($filePath), true) ?? [];
        foreach ($items as $item) {
            $catId = (int)($item['category_id'] ?? 0);
            $category = $this->categories[$catId] ?? null;
            $this->products[] = Product::fromArray($item, $category);
        }
    }

    /**
     * @return array<int, Category>
     */
    public function getAllCategories(): array
    {
        return $this->categories;
    }

    /**
     * @return Product[]
     */
    public function findAll(?int $categoryId = null, string $sort = 'name'): array
    {
        $result = $this->products;

        // 1. Фильтрация по категории (если передан валидный ID > 0)
        if ($categoryId !== null && $categoryId > 0) {
            $result = array_values(array_filter(
                $result,
                fn(Product $product): bool => $product->getCategoryId() === $categoryId
            ));
        }

        // 2. Сортировка (по цене или по названию)
        usort($result, function (Product $a, Product $b) use ($sort): int {
            return match ($sort) {
                'price'      => $a->getPrice() <=> $b->getPrice(),
                'price_desc' => $b->getPrice() <=> $a->getPrice(),
                default      => strnatcasecmp($a->getName(), $b->getName()),
            };
        });

        return $result;
    }

    public function findById(int $id): ?Product
    {
        foreach ($this->products as $product) {
            if ($product->getId() === $id) {
                return $product;
            }
        }

        return null;
    }
}
