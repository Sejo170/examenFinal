<section>
    <h2><?= esc($title) ?></h2>

    <?= session()->getFlashdata('error') ?>
    <?= validation_list_errors() ?>

    <form method="post" action="<?= base_url('insert_monumentos')?>">
        <?= csrf_field() ?>

        <label for="monumento">Monumento: </label>
        <input type="input" name="monumento" value="<?= set_value('monumento') ?>">
        <br><br>

        <label for="anio_construccion">Año de construccion: </label>
        <input type="input" name="anio_construccion" value="<?= set_value('anio_construccion') ?>">
        <br><br>

        <label for="estilo_arquitectonico">Estilo arquitectonico: </label>
        <input type="input" name="estilo_arquitectonico" value="<?= set_value('estilo_arquitectonico') ?>">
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
        <textarea type="textarea" name="descripcion" value="<?= set_value('descripcion') ?>"></textarea>
        <br><br>
        <input type="submit" name="submit" value="Crear nuevo monumento">
    </form>
</section>