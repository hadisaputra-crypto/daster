<?php

namespace App\Controllers\Admin;

use App\Models\SliderModel;
use App\Models\ProductModel;

class Slider extends \App\Controllers\BaseController
{
    protected $sliderModel;
    protected $productModel;

    public function __construct()
    {
        $this->sliderModel = new SliderModel();
        $this->productModel = new ProductModel();
    }

    public function index()
    {
        $data = [
            'title'   => 'Manajemen Slider',
            'sliders' => $this->sliderModel->getSlidersWithProduct(),
        ];
        return view('admin/sliders/index', $data);
    }

    public function create()
    {
        $data = [
            'title'    => 'Tambah Slider',
            'products' => $this->productModel->findAll(),
        ];
        return view('admin/sliders/create', $data);
    }

    public function store()
    {
        $rules = [
            'caption'    => 'required|min_length[3]|max_length[255]',
            'sort_order' => 'permit_empty|integer',
            'status'     => 'required|in_list[0,1]',
        ];

        $fileImage = $this->request->getFile('image');
        if ($fileImage && $fileImage->isValid() && !$fileImage->hasMoved()) {
            $rules['image'] = 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/sliders/create')->withInput()->with('errors', $this->validator->getErrors());
        }

        $imageName = null;
        if ($fileImage && $fileImage->isValid() && !$fileImage->hasMoved()) {
            $imageName = $fileImage->getRandomName();
            $fileImage->move('uploads/sliders', $imageName);
        }

        $this->sliderModel->save([
            'product_id' => $this->request->getPost('product_id') ?: null,
            'image'      => $imageName,
            'caption'    => $this->request->getPost('caption'),
            'subtitle'   => $this->request->getPost('subtitle'),
            'sort_order' => $this->request->getPost('sort_order') ?: 0,
            'status'     => $this->request->getPost('status'),
        ]);

        return redirect()->to('/admin/sliders')->with('success', 'Slider berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $slider = $this->sliderModel->find($id);
        if (empty($slider)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Slider tidak ditemukan.');
        }

        $data = [
            'title'    => 'Edit Slider',
            'slider'   => $slider,
            'products' => $this->productModel->findAll(),
        ];
        return view('admin/sliders/edit', $data);
    }

    public function update($id)
    {
        $slider = $this->sliderModel->find($id);
        if (empty($slider)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Slider tidak ditemukan.');
        }

        $rules = [
            'caption'    => 'required|min_length[3]|max_length[255]',
            'sort_order' => 'permit_empty|integer',
            'status'     => 'required|in_list[0,1]',
        ];

        $fileImage = $this->request->getFile('image');
        if ($fileImage && $fileImage->isValid() && !$fileImage->hasMoved()) {
            $rules['image'] = 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';
        }

        if (!$this->validate($rules)) {
            return redirect()->to("/admin/sliders/edit/$id")->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'product_id' => $this->request->getPost('product_id') ?: null,
            'caption'    => $this->request->getPost('caption'),
            'subtitle'   => $this->request->getPost('subtitle'),
            'sort_order' => $this->request->getPost('sort_order') ?: 0,
            'status'     => $this->request->getPost('status'),
        ];

        $fileImage = $this->request->getFile('image');
        if ($fileImage && $fileImage->isValid() && !$fileImage->hasMoved()) {
            if (!empty($slider['image']) && file_exists('uploads/sliders/' . $slider['image'])) {
                unlink('uploads/sliders/' . $slider['image']);
            }
            $imageName = $fileImage->getRandomName();
            $fileImage->move('uploads/sliders', $imageName);
            $data['image'] = $imageName;
        }

        $this->sliderModel->update($id, $data);

        return redirect()->to('/admin/sliders')->with('success', 'Slider berhasil diperbarui.');
    }

    public function delete($id)
    {
        $slider = $this->sliderModel->find($id);
        if (empty($slider)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Slider tidak ditemukan.');
        }

        if (!empty($slider['image']) && file_exists('uploads/sliders/' . $slider['image'])) {
            unlink('uploads/sliders/' . $slider['image']);
        }

        $this->sliderModel->delete($id);
        return redirect()->to('/admin/sliders')->with('success', 'Slider berhasil dihapus.');
    }
}
