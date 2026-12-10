<section class="page-block">
    <h1>О проекте «<?= $this->escape($storeName) ?>»</h1>
    <p><?= $this->escape($tagline) ?>.</p>
    <p>Приложение построено по паттерну <strong>MVC (Model–View–Controller)</strong> с единой точкой входа <code>public/index.php</code> и загрузкой маршрутов из CSV-файла.</p>

    <?php if (!empty($benefits)): ?>
        <h2>Ключевые особенности</h2>
        <ul class="styled-list">
            <?php foreach ($benefits as $benefit): ?>
                <li><?= $this->escape($benefit) ?></li>
            <?php endforeach; ?>
        </ul>
    <?php endif; ?>
</section>