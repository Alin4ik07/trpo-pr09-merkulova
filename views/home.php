<section class="hero">
    <h1><?= $this->escape($storeName) ?></h1>
    <p class="tagline"><?= $this->escape($tagline) ?></p>
    <a href="/catalog" class="btn">Перейти в каталог</a>
</section>

<?php if (!empty($benefits)): ?>
    <section class="benefits">
        <h2>Преимущества проекта</h2>
        <div class="cards-grid">
            <?php foreach ($benefits as $benefit): ?>
                <div class="card">
                    <h3><?= $this->escape($benefit) ?></h3>
                </div>
            <?php endforeach; ?>
        </div>
    </section>
<?php endif; ?>