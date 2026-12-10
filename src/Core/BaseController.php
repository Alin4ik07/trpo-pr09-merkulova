<?php

declare(strict_types=1);

namespace App\Core;

abstract class BaseController
{
    protected function render(string $view, array $data = [], string $title = 'Учебный магазин'): void
    {
        $viewFile = BASE_PATH . '/views/' . $view . '.php';
        $layoutFile = BASE_PATH . '/views/layout.php';

        if (!file_exists($viewFile)) {
            throw new \RuntimeException("Шаблон представления не найден: {$viewFile}");
        }

        // Автоматически вытаскиваем количество товаров в корзине и flash-сообщения из сессии
        $cartItems = $_SESSION['cart'] ?? [];
        $cartCount = is_array($cartItems) ? array_sum($cartItems) : 0;

        $flashes = $_SESSION['flash_messages'] ?? [];
        unset($_SESSION['flash_messages']);

        extract($data, EXTR_SKIP);

        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        require $layoutFile;
    }

    protected function redirect(string $url): void
    {
        header('Location: ' . $url);
        exit;
    }

    protected function escape(string $value): string
    {
        return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }
}
