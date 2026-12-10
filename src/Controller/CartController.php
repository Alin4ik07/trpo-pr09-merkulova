<?php

declare(strict_types=1);

namespace App\Controller;

use App\Core\BaseController;
use App\Service\CartService;

class CartController extends BaseController
{
    public function __construct(
        private CartService $cartService
    ) {
    }

    /**
     * Страница корзины (GET /cart)
     */
    public function index(): void
    {
        $items = $this->cartService->getDetailedItems();
        $totalAmount = $this->cartService->getTotalAmount();
        $totalCount = $this->cartService->getTotalCount();

        $this->render('cart', [
            'items'       => $items,
            'totalAmount' => $totalAmount,
            'totalCount'  => $totalCount,
        ], 'Корзина — Учебный магазин');
    }

    /**
     * Добавление товара в корзину (POST /cart/add)
     */
    public function add(): void
    {
        $productId = isset($_POST['product_id']) && is_numeric($_POST['product_id'])
            ? (int)$_POST['product_id']
            : 0;
        $quantity = isset($_POST['quantity']) && is_numeric($_POST['quantity'])
            ? (int)$_POST['quantity']
            : 1;

        if ($this->cartService->add($productId, $quantity)) {
            $this->cartService->addFlash('success', 'Товар добавлен в корзину.');
        } else {
            $this->cartService->addFlash('error', 'Не удалось добавить товар: неверный ID или количество.');
        }

        // Возвращаем пользователя туда, откуда он нажал «В корзину», или в /cart
        $redirectTo = $_POST['redirect_to'] ?? '/cart';
        if (!str_starts_with($redirectTo, '/') || str_starts_with($redirectTo, '//')) {
            $redirectTo = '/cart';
        }

        $this->redirect($redirectTo);
    }

    /**
     * Обновление количества позиции (POST /cart/update)
     */
    public function update(): void
    {
        $productId = isset($_POST['product_id']) && is_numeric($_POST['product_id'])
            ? (int)$_POST['product_id']
            : 0;
        $quantity = isset($_POST['quantity']) && is_numeric($_POST['quantity'])
            ? (int)$_POST['quantity']
            : 0;

        if ($this->cartService->updateQuantity($productId, $quantity)) {
            $msg = $quantity > 0 ? 'Количество товара обновлено.' : 'Товар удалён из корзины.';
            $this->cartService->addFlash('success', $msg);
        } else {
            $this->cartService->addFlash('error', 'Ошибка обновления позиции корзины.');
        }

        $this->redirect('/cart');
    }

    /**
     * Удаление конкретной позиции (POST /cart/remove)
     */
    public function remove(): void
    {
        $productId = isset($_POST['product_id']) && is_numeric($_POST['product_id'])
            ? (int)$_POST['product_id']
            : 0;

        $this->cartService->remove($productId);
        $this->cartService->addFlash('success', 'Товар удалён из корзины.');

        $this->redirect('/cart');
    }

    /**
     * Полная очистка корзины (POST /cart/clear)
     */
    public function clear(): void
    {
        $this->cartService->clear();
        $this->cartService->addFlash('success', 'Корзина полностью очищена.');

        $this->redirect('/cart');
    }
}
