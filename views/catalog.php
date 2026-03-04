<?php
$data = $initialData;
?>
<!DOCTYPE html>
<html lang="uk">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Каталог</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<div class="container-fluid py-4">
    <div class="row">
        <aside class="col-md-3">
            <h5>Категорії</h5>
            <ul class="list-group" id="categories">
                <?php foreach ($data['categories'] as $c): ?>
                <li class="list-group-item list-group-item-action d-flex justify-content-between align-items-center"
                    data-category-id="<?= (int)$c['id'] ?>">
                    <?= htmlspecialchars($c['name']) ?>
                    <span class="badge bg-primary"><?= (int)$c['products_count'] ?></span>
                </li>
                <?php endforeach; ?>
            </ul>
        </aside>
        <main class="col-md-9">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h5>Товари</h5>
                <select class="form-select w-auto" id="sort">
                    <?php foreach ($labels as $value => $label): ?>
                    <option value="<?= htmlspecialchars($value) ?>" <?= $data['sort'] === $value ? 'selected' : '' ?>><?= htmlspecialchars($label) ?></option>
                    <?php endforeach; ?>
                </select>
            </div>
            <div id="products" class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-3">
                <?php foreach ($data['products'] as $p): ?>
                <div class="col">
                    <div class="card h-100">
                        <div class="card-body">
                            <h6 class="card-title"><?= htmlspecialchars($p['name']) ?></h6>
                            <p class="card-text"><?= number_format((float)$p['price'], 2) ?> грн</p>
                            <button type="button" class="btn btn-primary btn-sm btn-buy" data-product='<?= json_encode($p) ?>'>Купити</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </main>
    </div>
</div>

<div class="modal fade" id="productModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="productModalTitle">Товар</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="productModalBody"></div>
        </div>
    </div>
</div>

<script>
window.INITIAL_DATA = <?= json_encode($data) ?>;
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="/js/catalog.js"></script>
</body>
</html>