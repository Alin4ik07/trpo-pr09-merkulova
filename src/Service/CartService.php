<?php

declare(strict_types=1);

namespace App\Service;

use App\Model\Product;
use App\Repository\ProductRepository;

class CartService
{
    private const SESSION_CART_KEY = 'cart';
    private const SESSION_FLASH_KEY = 'flash_messages';

    public function __construct(
        private ProductRepository $repository
    ) {
        if (!isset($_SESSION[self::SESSION_CART_KEY]) || !is_array($_SESSION[self::SESSION_CART_KEY])) {
            $_SESSION[self::SESSION_CART_KEY] = [];
        }
    }

    /**
     * Добавить товар в корзину (увеличить количество)
     */
    public function add(int $productId, int $quantity = 1): bool
    {
        if ($quantity <= 0) {
            return false;
        }

        $product = $this->repository->findById($productId);
        if ($product === null) {
            return false;
        }

        $currentQty = (int)($_SESSION[self::SESSION_CART_KEY][$productId] ?? 0);
        $_SESSION[self::SESSION_CART_KEY][$productId] = $currentQty + $quantity;

        return true;
    }

    /**
     * Установить точное количество товара (если <= 0 — удалить позицию)
     */
    public function updateQuantity(int $productId, int $quantity): bool
    {
        $product = $this->repository->findById($productId);
        if ($product === null) {
            unset($_SESSION[self::SESSION_CART_KEY][$productId]);
            return false;
        }

        if ($quantity <= 0) {
            $this->remove($productId);
            return true;
        }

        $_SESSION[self::SESSION_CART_KEY][$productId] = $quantity;
        return true;
    }

    /**
     * Удалить конкретный товар из корзины
     */
    public function remove(int $productId): void
    {
        unset($_SESSION[self::SESSION_CART_KEY][$productId]);
    }

    /**
     * Полностью очистить корзину
     */
    public function clear(): void
    {
        $_SESSION[self::SESSION_CART_KEY] = [];
    }

    /**
     * Сырой массив из сессии: [productId => quantity]
     * @return array<int, int>
     */
    public function getRawItems(): array
    {
        return $_SESSION[self::SESSION_CART_KEY];
    }

    /**
     * Подробные позиции корзины с актуальными моделями Product и подытогами
     * @return array<int, array{product: Product, quantity: int, subtotal: float}>
     */
    public function getDetailedItems(): array
    {
        $detailed = [];

        foreach ($_SESSION[self::SESSION_CART_KEY] as $productId => $quantity) {
            $product = $this->repository->findById((int)$productId);
            if ($product === null) {
                unset($_SESSION[self::SESSION_CART_KEY][$productId]);
                continue;
            }

            $qty = max(1, (int)$quantity);
            $detailed[] = [
                'product'  => $product,
                'quantity' => $qty,
                'subtotal' => $product->getPrice() * $qty,
            ];
        }

        return $detailed;
    }

    /**
     * Общее количество единиц товаров в корзине (для бейджа в шапке)
     */
    public function getTotalCount(): int
    {
        return array_sum($_SESSION[self::SESSION_CART_KEY]);
    }

    /**
     * Общая стоимость всех товаров в корзине
     */
    public function getTotalAmount(): float
    {
        $total = 0.0;
        foreach ($this->getDetailedItems() as $item) {
            $total += $item['subtotal'];
        }
        return $total;
    }

    /**
     * Записать одноразовое flash-сообщение в сессию
     */
    public function addFlash(string $type, string $message): void
    {
        $_SESSION[self::SESSION_FLASH_KEY][] = [
            'type'    => $type,
            'message' => $message,
        ];
    }

    /**
     * Прочитать и сразу удалить flash-сообщения из сессии
     * @return array<int, array{type: string, message: string}>
     */
    public function consumeFlashes(): array
    {
        $messages = $_SESSION[self::SESSION_FLASH_KEY] ?? [];
        unset($_SESSION[self::SESSION_FLASH_KEY]);
        return $messages;
    }
}
