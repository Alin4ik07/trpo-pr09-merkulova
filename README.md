# Практическая работа №9 — Сессионная корзина покупок и PRG-паттерн (PHP MVC)

Веб-приложение интернет-магазина на нативном PHP 8 с архитектурой **MVC + Repository + Service**, управлением корзиной через механизм `$_SESSION`, защитой от повторной отправки форм по паттерну **PRG (POST → Redirect → GET)** и одноразовыми flash-уведомлениями.

## Архитектура корзины и хранение данных в сессии

### 1. Структура хранения в `$_SESSION`
* **Корзина (`$_SESSION['cart']`):** хранится минимально необходимый словарь `[productId => quantity]` (например, `[1 => 2, 2 => 1]`). Названия и цены товаров в сессии не дублируются — они всегда подтягиваются из актуального каталога (`ProductRepository`).
* **Flash-уведомления (`$_SESSION['flash_messages']`):** массив одноразовых сообщений `[['type' => 'success|error', 'message' => '...']]`, который очищается сразу при первом рендере страницы после редиректа.

### 2. Где рассчитывается итоговая стоимость
Расчёт подытога каждой позиции (`subtotal = price * quantity`) и общей суммы корзины (`totalAmount`) выполняется исключительно на стороне сервера внутри сервиса **`App\Service\CartService`** (`getDetailedItems()` и `getTotalAmount()`). Передача цен из HTML-форм не используется.

### 3. Реализация паттерна PRG (POST → Redirect → GET)
Все операции, изменяющие состояние корзины (`/cart/add`, `/cart/update`, `/cart/remove`, `/cart/clear`), принимают только `POST`-запросы, обновляют данные через `CartService`, записывают flash-сообщение и выполняют HTTP-редирект `302 Found` (`header('Location: ...')`). Это исключает дублирование операций при обновлении страницы (`F5`).

## Структура проекта

```text
trpo-pr09-merkulova/
├── dataset/                # Данные и сценарии (products.json, cart_scenarios.json, routes.csv, pages.json)
├── public/                 # Публичная директория (корень веб-сервера)
│   ├── assets/             # Статические ресурсы (style.css, shop-logo.svg)
│   └── index.php           # Единая точка входа, session_start(), автозагрузка и сборка DI
├── src/
│   ├── Controller/         # HomeController, CatalogController, CartController, ErrorController
│   ├── Core/               # Router, BaseController
│   ├── Model/              # Product, Category
│   ├── Repository/         # ProductRepository
│   └── Service/            # CartService
└── views/                  # Шаблоны (layout, home, catalog, product, cart, about, 404)
```

## Запуск проекта локально

Из корневой директории проекта запустите встроенный веб-сервер PHP:

```bash
php -S localhost:8000 -t public
```

Приложение доступно в браузере по адресу: `http://localhost:8000/`

## Таблица маршрутов

| Метод | URL-путь | Контроллер и метод | Назначение |
| :--- | :--- | :--- | :--- |
| `GET` | `/` | `HomeController::index` | Главная страница магазина |
| `GET` | `/catalog` | `CatalogController::index` | Каталог товаров с кнопками добавления в корзину |
| `GET` | `/catalog/{id}` или `/product?id={id}` | `CatalogController::show` | Карточка товара с выбором количества |
| `GET` | `/cart` | `CartController::index` | Просмотр корзины (пустое состояние или таблица позиций) |
| `POST` | `/cart/add` | `CartController::add` | Добавление товара в сессию + PRG-редирект |
| `POST` | `/cart/update` | `CartController::update` | Изменение количества (при `<= 0` удаляет позицию) + PRG |
| `POST` | `/cart/remove` | `CartController::remove` | Удаление выбранного товара из корзины + PRG |
| `POST` | `/cart/clear` | `CartController::clear` | Полная очистка корзины + PRG |
| `GET` | `/about` | `HomeController::about` | Страница о проекте |
| `GET` | `/missing` | `ErrorController::notFound` | Страница ошибки `404 Not Found` |
