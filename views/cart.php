<section class="page-block">
    <div class="cart-header">
        <h1>Корзина покупок</h1>
        <?php if (!empty($items)): ?>
            <form method="POST" action="/cart/clear">
                <button type="submit" class="btn btn-danger-outline">Очистить корзину</button>
            </form>
        <?php endif; ?>
    </div>

    <?php if (empty($items)): ?>
        <div class="empty-state">
            <h2>Ваша корзина пока пуста</h2>
            <p>Добавьте нужные товары из каталога, чтобы оформить заказ.</p>
            <a href="/catalog" class="btn">Перейти в каталог</a>
        </div>
    <?php else: ?>
        <div class="table-responsive">
            <table class="cart-table">
                <thead>
                    <tr>
                        <th>Товар</th>
                        <th>Цена</th>
                        <th>Количество</th>
                        <th>Сумма</th>
                        <th>Действие</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($items as $item): ?>
                        <?php $product = $item['product']; ?>
                        <tr>
                            <td>
                                <a href="/catalog/<?= $product->getId() ?>" class="product-link">
                                    <strong><?= $this->escape($product->getName()) ?></strong>
                                </a>
                            </td>
                            <td><?= $this->escape($product->getFormattedPrice()) ?></td>
                            <td>
                                <form method="POST" action="/cart/update" class="qty-form">
                                    <input type="hidden" name="product_id" value="<?= $product->getId() ?>">
                                    <input
                                        type="number"
                                        name="quantity"
                                        value="<?= (int)$item['quantity'] ?>"
                                        min="0"
                                        max="99"
                                        class="qty-input"
                                    >
                                    <button type="submit" class="btn btn-secondary btn-sm">Обновить</button>
                                </form>
                            </td>
                            <td><strong><?= number_format((float)$item['subtotal'], 0, ',', ' ') ?> ₽</strong></td>
                            <td>
                                <form method="POST" action="/cart/remove">
                                    <input type="hidden" name="product_id" value="<?= $product->getId() ?>">
                                    <button type="submit" class="btn btn-danger btn-sm">Удалить</button>
                                </form>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>

        <div class="cart-summary">
            <div class="summary-info">
                <p>Всего товаров: <strong><?= (int)$totalCount ?> шт.</strong></p>
                <p class="summary-total">Итого к оплате: <strong><?= number_format((float)$totalAmount, 0, ',', ' ') ?> ₽</strong></p>
            </div>
            <div class="summary-actions">
                <a href="/catalog" class="btn btn-secondary">Продолжить покупки</a>
            </div>
        </div>
    <?php endif; ?>
</section>
