<section>
    <a href="<?= base_url('monumentos')?>">Volver al listado de monumentos</a>
    <h2><?= esc($title) ?></h2>
    <br><br>

    <?= session()->getFlashdata('error') ?>
    <?= validation_list_errors() ?>

    <?php if (!empty($monumentos) && is_array($monumentos)): ?>
        <form method="post" action="<?= base_url('monumentos/update/updated/' .$monumentos['id'])?>">
            <?= csrf_field() ?>

            <label for="monumento">Monumento: </label>
            <input type="input" name="monumento" value="<?= $monumentos['monumento'] ?>">
            <br><br>

            <label for="anio_construccion">Año de construccion: </label>
            <input type="input" name="anio_construccion" value="<?= $monumentos['anio_construccion'] ?>">
            <br><br>

            <label for="estilo_arquitectonico">Estilo arquitectonico: </label>
            <input type="input" name="estilo_arquitectonico" value="<?= $monumentos['estilo_arquitectonico'] ?>">
            <br><br>

            <label for="distrito">Distrito: </label>
            <select name="id_distrito">
                <?php if (! empty($distrito) && is_array($distrito)):?>
                    <?php foreach ($distrito as $distrito_item):?>
                        <option value="<?= $distrito_item['id']?>">
                            <?= $distrito_item['distrito']?>
                        </option>
                    <?php endforeach ?>
                <?php endif ?>
            </select>
            <br><br>

            <label for="descripcion">Descripcion: </label>
            <textarea type="textarea" name="descripcion" value="<?= $monumentos['descripcion'] ?>"></textarea>
            <br><br>

            <input type="submit" name="submit" value="Update item">
        </form>
    <?php endif ?>
</section>