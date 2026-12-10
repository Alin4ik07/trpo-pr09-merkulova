<section class="page-block product-detail">
    <nav class="breadcrumbs">
        <a href="/catalog">&larr; Назад в каталог</a>
    </nav>

    <div class="product-detail-card">
        <?php if ($product->getCategory() !== null): ?>
            <span class="badge"><?= $this->escape($product->getCategoryName()) ?></span>
        <?php endif; ?>
        <h1><?= $this->escape($product->getName()) ?></h1>

        <p class="detail-price"><?= $this->escape($product->getFormattedPrice()) ?></p>

        <div class="detail-meta">
            <p><strong>Артикул (ID):</strong> #<?= $product->getId() ?></p>
            <?php if ($product->getCategory() !== null): ?>
                <p><strong>Категория:</strong> <?= $this->escape($product->getCategoryName()) ?></p>
            <?php endif; ?>
        </div>

        <form method="POST" action="/cart/add" class="detail-add-form">
            <input type="hidden" name="product_id" value="<?= $product->getId() ?>">
            <input type="hidden" name="redirect_to" value="/catalog/<?= $product->getId() ?>">
            <label for="detail-qty">Количество:</label>
            <input type="number" id="detail-qty" name="quantity" value="1" min="1" max="99" class="qty-input">
            <button type="submit" class="btn">Добавить в корзину</button>
        </form>
    </div>
</section>
