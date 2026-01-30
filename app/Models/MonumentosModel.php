<?php

namespace App\Models;

use CodeIgniter\Model;

class MonumentosModel extends Model
{
    protected $table = 'monumentos';
    protected $allowedFields = ['monumento','anio_construccion','estilo_arquitectonico','id_distrito','descripcion'];
    /**
     * @param false|string $monumento
     *
     * @return array|null
     */
    public function getMonumentos($monumento = false)
    {
        if ($monumento === false) {
            $sql = $this->select('monumentos.*,distritos.distrito');
            $sql = $this->join('distritos','monumentos.id_distrito=distritos.id');
            $sql = $this->findAll();
            return $sql;
        }

        $sql = $this->select('monumentos.*,distritos.distrito');
        $sql = $this->join('distritos','monumentos.id_distrito=distritos.id');
        $sql = $this->where(['monumento' => $monumento]);
        $sql = $this->first();
        return $sql;
    }
}