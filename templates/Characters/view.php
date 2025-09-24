<?php
/**
 * @var \App\View\AppView $this
 * @var array<string, mixed> $character
 */
?>
<div class="container py-4">
    <p><?= $this->Html->link('← Volver al listado', ['action' => 'index'], ['class' => 'btn btn-link p-0']) ?></p>

    <div class="row g-4">
        <div class="col-md-4">
            <?php if (!empty($character['image'])): ?>
                <img src="<?= h($character['image']) ?>" class="img-fluid rounded" alt="<?= h($character['name'] ?? 'Personaje') ?>">
            <?php endif; ?>
        </div>
        <div class="col-md-8">
            <h1 class="mb-3"><?= h($character['name'] ?? 'Personaje') ?></h1>
            <dl class="row">
                <dt class="col-sm-3">Raza</dt><dd class="col-sm-9"><?= h($character['race'] ?? 'N/D') ?></dd>
                <dt class="col-sm-3">Género</dt><dd class="col-sm-9"><?= h($character['gender'] ?? 'N/D') ?></dd>
                <dt class="col-sm-3">Ki</dt><dd class="col-sm-9"><?= h($character['ki'] ?? 'N/D') ?></dd>
                <dt class="col-sm-3">Afiliación</dt><dd class="col-sm-9"><?= h($character['affiliation'] ?? 'N/D') ?></dd>
                <?php
                $planet = $character['originPlanet'] ?? ($character['planet'] ?? null);
                if (is_array($planet)) {
                    $planet = $planet['name'] ?? reset($planet) ?? 'N/D';
                }
                if (!is_string($planet)) {
                    $planet = 'N/D';
                }
                ?>
                <dt class="col-sm-3">Planeta</dt><dd class="col-sm-9"><?= h($planet) ?></dd>
            </dl>

            <?php if (!empty($character['transformations']) && is_array($character['transformations'])): ?>
                <h3 class="mt-4">Transformaciones</h3>
                <ul>
                    <?php foreach ($character['transformations'] as $t): ?>
                        <li><?= h(is_array($t) ? ($t['name'] ?? json_encode($t)) : (string)$t) ?></li>
                    <?php endforeach; ?>
                </ul>
            <?php endif; ?>
        </div>
    </div>
</div>


