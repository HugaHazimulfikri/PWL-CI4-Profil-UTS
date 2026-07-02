<?php

namespace App\Controllers\Api;

use CodeIgniter\RESTful\ResourceController;

class ProductController extends ResourceController
{
    protected $modelName = 'App\Models\ProductModel';
    protected $format    = 'json';
    private $token;

    public function __construct()
    {
        $this->token = env('MY_API_KEY');
    }

    private function authenticate()
    {
        $header = $this->request->getHeaderLine('Authorization');
        if (empty($header)) {
            return false;
        }
        if (!preg_match('/Bearer\s+(.*)$/i', $header, $matches)) {
            return false;
        }
        $token = $matches[1];
        return $token === $this->token;
    }

    private function unauthorized()
    {
        return $this->failUnauthorized('Token tidak valid atau tidak disertakan');
    }

    public function index()
    {
        if (!$this->authenticate()) {
            return $this->unauthorized();
        }
        return $this->respond($this->model->findAll());
    }

    public function show($id = null)
    {
        if (!$this->authenticate()) {
            return $this->unauthorized();
        }
        $data = $this->model->find($id);
        if (!$data) {
            return $this->failNotFound('Produk tidak ditemukan');
        }
        return $this->respond($data);
    }

    public function create()
    {
        if (!$this->authenticate()) {
            return $this->unauthorized();
        }
        $rules = [
            'nama' => 'required',
            'harga' => 'required|numeric',
            'jumlah' => 'required|numeric'
        ];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }
        $data = $this->request->getJSON(true);
        $this->model->insert($data);
        return $this->respondCreated([
            'message' => 'Produk berhasil ditambahkan'
        ]);
    }

    public function update($id = null)
    {
        if (!$this->authenticate()) {
            return $this->unauthorized();
        }
        if (!$this->model->find($id)) {
            return $this->failNotFound('Produk tidak ditemukan');
        }
        $rules = [
            'nama' => 'permit_empty',
            'harga' => 'permit_empty|numeric',
            'jumlah' => 'permit_empty|numeric'
        ];
        if (!$this->validate($rules)) {
            return $this->failValidationErrors($this->validator->getErrors());
        }
        $data = $this->request->getJSON(true);
        $this->model->update($id, $data);
        return $this->respond([
            'message' => 'Produk berhasil diubah'
        ]);
    }

    public function delete($id = null)
    {
        if (!$this->authenticate()) {
            return $this->unauthorized();
        }
        if (!$this->model->find($id)) {
            return $this->failNotFound('Produk tidak ditemukan');
        }
        $this->model->delete($id);
        return $this->respondDeleted([
            'message' => 'Produk berhasil dihapus'
        ]);
    }
}
