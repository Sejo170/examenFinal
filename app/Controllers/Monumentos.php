<?php
namespace App\Controllers;

use App\Models\MonumentosModel;
use App\Models\DistritosModel;
use CodeIgniter\Exceptions\PageNotFoundException;

class Monumentos extends BaseController {

    public function index()
    {
        $model = model(MonumentosModel::class);
        $data = [
            'monumentos_list' => $model->getMonumentos(),
            'title'     => 'Monumentos',
        ];

        return view('templates/header', $data)
            . view('monumentos/index')
            . view('templates/footer');
    }

    public function show(?string $monumento = null)
    {
        $model = model(MonumentosModel::class);
        $data['monumentos'] = $model->getMonumentos($monumento);
        if ($data['monumentos'] === null) {
            throw new PageNotFoundException('Cannot find the news item: ' . $monumento);
        }

        $data['monumento'] = $data['monumentos']['monumento'];

        return view('templates/header', $data)
            . view('monumentos/view')
            . view('templates/footer');
    }

    public function new() {

        helper('form');

        $model_dis = model(DistritosModel::class);
        if($data['distrito'] = $model_dis->findAll()){
            return view('templates/header', ['title' => 'Crear nuevo Monumento'])
            . view('monumentos/create', $data)
            . view('templates/footer');
        }
    }

    public function create(){
        helper('form');

        $data = $this->request->getPost(['monumento','anio_construccion','estilo_arquitectonico','id_distrito','descripcion']);

        // Checks whether the submitted data passed the validation rules.
        if (! $this->validateData($data, [
            'monumento' => 'required|max_length[255]',
            'anio_construccion'  => 'required|max_length[5000]|min_length[2]',
            'estilo_arquitectonico'  => 'required|max_length[5000]|min_length[2]',
            'id_distrito' => 'required',
            'descripcion'  => 'required|max_length[5000]|min_length[2]',
        ])) {
            // The validation fails, so returns the form.
            return $this->new();
        }

        // Gets the validated data.
        $post = $this->validator->getValidated();

        $model = model(MonumentosModel::class);

        $model->save([
            'monumento'  => url_title($post['monumento'], '-', true),
            'anio_construccion' => $post['anio_construccion'],
            'estilo_arquitectonico'  => $post['estilo_arquitectonico'],
            'id_distrito' => $post['id_distrito'],
            'descripcion'  => $post['descripcion'],
        ]);

        return redirect()->to(base_url(''));
    }

    public function delete($id) {
        if ($id == null) {
            throw new PageNotFoundException('Cannot delete the item');
        }


        $model = model(MonumentosModel::class);
        if ($model->where('id', $id)->find()) {
            $model->where('id', $id)->delete();
        } else {
            throw new PageNotFoundException('Selected item does not exist in database');
        }

        return view('templates/header', ['title' => 'Delete item'])
            . view('monumentos/success')
            . view('templates/footer');
    }

    public function update($id)
    {
        helper('form');
        $model = model(MonumentosModel::class);
        $DistritosModel = model(DistritosModel::class);
        if ($model->where('id', $id)->find()) {
            $data = [
                'monumentos' => $model->where('id', $id)->first(),
                'distrito' => $DistritosModel->findAll(),
                'title' => 'Update Item' 
            ];
        } else {
            throw new PageNotFoundException('Selected item does not exist in database');
        }
        return view('templates/header', $data)
        . view('monumentos/update')
        . view('templates/footer');    
    }

    public function updatedItem($id)
    {
        helper('form');
        $data_form = $this->request->getPost(['monumento','anio_construccion','estilo_arquitectonico','id_distrito','descripcion']);
        $distriosModel = model(DistritosModel::class);

        
        if (! $this->validateData($data_form, [
            'monumento' => 'required|max_length[255]',
            'anio_construccion'  => 'required|max_length[5000]|min_length[2]',
            'estilo_arquitectonico'  => 'required|max_length[5000]|min_length[2]',
            'id_distrito' => 'required',
            'descripcion'  => 'required|max_length[5000]|min_length[2]',
        ])) {
            // The validation fails, so returns the form.
            return $this->update($id);
        }
        $post = $this->validator->getValidated();
        
        $model = model(MonumentosModel::class);
        $model->save([
            'id'    => $id,
            'monumento'  => url_title($post['monumento'], '-', true),
            'anio_construccion' => $post['anio_construccion'],
            'estilo_arquitectonico'  => $post['estilo_arquitectonico'],
            'id_distrito' => $post['id_distrito'],
            'descripcion'  => $post['descripcion'],
        ]);
        return redirect() -> to(base_url(''));
    }
}
?>