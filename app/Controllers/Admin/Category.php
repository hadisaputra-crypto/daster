<?php

namespace App\Controllers\Admin;

use App\Models\CategoryModel;

class Category extends \App\Controllers\BaseController
{
    protected $categoryModel;

    public function __construct()
    {
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title'      => 'Manajemen Kategori',
            'categories' => $this->categoryModel->findAll()
        ];
        return view('admin/categories/index', $data);
    }

    public function create()
    {
        $data = [
            'title' => 'Tambah Kategori'
        ];
        return view('admin/categories/create', $data);
    }

    public function store()
    {
        // Validasi
        if (!$this->validate($this->categoryModel->validationRules)) {
            return redirect()->to('/admin/categories/create')->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->save([
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'    => 'Edit Kategori',
            'category' => $this->categoryModel->find($id)
        ];

        if (empty($data['category'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Kategori tidak ditemukan.');
        }

        return view('admin/categories/edit', $data);
    }

    public function update($id)
    {
        if (!$this->validate($this->categoryModel->validationRules)) {
            return redirect()->to("/admin/categories/edit/$id")->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->categoryModel->update($id, [
            'name' => $this->request->getPost('name')
        ]);

        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil diperbarui.');
    }

    public function delete($id)
    {
        $this->categoryModel->delete($id);
        return redirect()->to('/admin/categories')->with('success', 'Kategori berhasil dihapus.');
    }
}
