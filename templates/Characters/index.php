<?php
/**
 * @var \App\View\AppView $this
 * @var array<int, array<string, mixed>> $characters
 * @var array<string, mixed> $pagination
 * @var string|null $error
 */
?>
<div class="container py-4">
    <h1 class="mb-3">Personajes de Dragon Ball</h1>
    <?php if (!empty($error)): ?>
        <div class="alert alert-danger"><?= h($error) ?></div>
    <?php endif; ?>

    <div class="row row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-lg-4 g-3">
        <?php foreach ($characters as $c): ?>
            <div class="col">
                <div class="card h-100">
                    <?php if (!empty($c['image'])): ?>
                        <img src="<?= h($c['image']) ?>" class="card-img-top" alt="<?= h($c['name'] ?? 'Personaje') ?>">
                    <?php endif; ?>
                    <div class="card-body">
                        <h5 class="card-title"><?= h($c['name'] ?? 'Desconocido') ?></h5>
                        <p class="card-text small mb-2">
                            <strong>Raza:</strong> <?= h($c['race'] ?? 'N/D') ?><br>
                            <strong>Ki:</strong> <?= h($c['ki'] ?? 'N/D') ?>
                        </p>
                        <?php $id = (int)($c['id'] ?? 0); ?>
                        <?php if ($id): ?>
                            <?= $this->Html->link('Ver detalles', ['controller' => 'Characters', 'action' => 'view', $id], ['class' => 'btn btn-primary btn-sm']) ?>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>

    <nav class="mt-4" aria-label="Paginación">
        <?php
        $page = (int)($pagination['page'] ?? 1);
        $totalPages = (int)($pagination['totalPages'] ?? ($page ? $page : 1));
        $limit = (int)($pagination['limit'] ?? 12);
        ?>
        <ul class="pagination">
            <li class="page-item <?= $page <= 1 ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $this->Url->build(['?' => ['page' => max(1, $page-1), 'limit' => $limit]]) ?>">Anterior</a>
            </li>
            <li class="page-item disabled"><span class="page-link">Página <?= $page ?><?= $totalPages ? ' / ' . $totalPages : '' ?></span></li>
            <li class="page-item <?= ($totalPages && $page >= $totalPages) ? 'disabled' : '' ?>">
                <a class="page-link" href="<?= $this->Url->build(['?' => ['page' => $page+1, 'limit' => $limit]]) ?>">Siguiente</a>
            </li>
        </ul>
    </nav>
</div>


