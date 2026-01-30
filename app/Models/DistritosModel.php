<?php

namespace App\Models;

use CodeIgniter\Model;

class DistritosModel extends Model
{
    // Nombre de la Tabla
    protected $table = 'distritos';

    // Clave Primaria de la Tabala
    protected $primaryKey = 'id';

    // Columnas de la Tabla
    protected $allowedFields = ['distrito', 'caracteristicas'];

    public function getDistritos($id = false)
    {
        if ($id === false) {
            $sql = $this->select('distritos.*');
            $sql = $this->findAll();
            return $sql;
        }

        $sql = $this->select('distritos.*');
        $sql = $this->where(['id' => $id]);
        $sql = $this->first();
        return $sql;
    }
}
?>