<section>
    <h2><?= esc($title) ?></h2>

    <a href="<?= base_url('monumentos/new') ?>" class="btn btn-primary">
        <span class="btn-icon">➕</span>
        Nuevo Monumento
    </a>

    <?php if ($monumentos_list !== []): ?>

        <?php foreach ($monumentos_list as $monumentos_item): ?>
            <h3>
                <a href="<?= base_url('monumentos/'.$monumentos_item['monumento'])?>">
                    <?= esc($monumentos_item['monumento']) ?>
                </a>&nbsp;
            </h3>

        <?php endforeach ?>

    <?php else: ?>

        <h3>No News</h3>

        <p>Unable to find any news for you.</p>

    <?php endif ?>
</section>