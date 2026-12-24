<div class="grid" id="grid" data-total="<?= (int) $total ?>" data-pages="<?= (int) $pages ?>" data-page="<?= (int) $page ?>">
<?php if (count($items) === 0): ?>
    <p class="no-products">No products match these filters.</p>
<?php else: ?>
<?php foreach ($items as $item): ?>
    <article class="card">
        <div class="card-image <?= ((int) $item["id"] % 3 === 0) ? "blue" : (((int) $item["id"] % 3 === 1) ? "cream" : "mint") ?>">
            <img src="<?= e($item["image"]) ?>" alt="<?= e($item["name"]) ?>">
        </div>
        <h3><?= e($item["name"]) ?></h3>
        <p><?= e($item["info"]) ?></p>
        <div class="card-bottom">
            <span class="price">Tk <?= number_format((int) $item["price"]) ?></span>
            <button class="add-btn" type="button" data-product-id="<?= (int) $item["id"] ?>">Add</button>
        </div>
    </article>
<?php endforeach; ?>
<?php endif; ?>
</div>
