<section>
    <h2><?= esc($monumentos['monumento']) ?></h2>
    <p>Año de construccion: <?= esc($monumentos['anio_construccion']) ?></p>
    <p>Estilo arquitectonico: <?= esc($monumentos['estilo_arquitectonico']) ?></p>
    <div class="main">
        Distrito: <b><?= esc($monumentos['distrito'])?></b>
    </div>
    <p>Descripcion: <?= esc($monumentos['descripcion']) ?></p>
    <br><br>
    <p>
        <a href="<?= base_url('monumentos')?>">Volver Atras</a>&nbsp;
        
        <a href=<?= base_url('./monumentos/del/'.$monumentos['id'])?>>
            Eliminar Monumento
        </a>&nbsp;

        <a href="<?= base_url('./monumentos/update/'.$monumentos['id'])?>">
            Editar Monumento
        </a>&nbsp;
    </p>
</section>