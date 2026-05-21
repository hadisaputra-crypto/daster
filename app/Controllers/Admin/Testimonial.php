<?php

namespace App\Controllers\Admin;

use App\Models\TestimonialModel;

class Testimonial extends \App\Controllers\BaseController
{
    protected $testimonialModel;

    public function __construct()
    {
        $this->testimonialModel = new TestimonialModel();
    }

    public function index()
    {
        $data = [
            'title'       => 'Manajemen Testimoni',
            'testimonials' => $this->testimonialModel->orderBy('created_at', 'DESC')->findAll(),
        ];
        return view('admin/testimonials/index', $data);
    }

    public function create()
    {
        $data = ['title' => 'Tambah Testimoni'];
        return view('admin/testimonials/create', $data);
    }

    public function store()
    {
        $rules = $this->testimonialModel->validationRules;
        $fileImage = $this->request->getFile('image');
        if ($fileImage && $fileImage->isValid() && !$fileImage->hasMoved()) {
            $rules['image'] = 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';
        }
        if (!$this->validate($rules)) {
            return redirect()->to('/admin/testimonials/create')->withInput()->with('errors', $this->validator->getErrors());
        }
        $imageName = null;
        if ($fileImage && $fileImage->isValid() && !$fileImage->hasMoved()) {
            $imageName = $fileImage->getRandomName();
            $fileImage->move('uploads/testimonials', $imageName);
        }
        $this->testimonialModel->save([
            'name'    => $this->request->getPost('name'),
            'role'    => $this->request->getPost('role'),
            'content' => $this->request->getPost('content'),
            'rating'  => $this->request->getPost('rating'),
            'image'   => $imageName,
            'status'  => $this->request->getPost('status'),
        ]);
        return redirect()->to('/admin/testimonials')->with('success', 'Testimoni berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $testimonial = $this->testimonialModel->find($id);
        if (empty($testimonial)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Testimoni tidak ditemukan.');
        }
        $data = [
            'title'      => 'Edit Testimoni',
            'testimonial' => $testimonial,
        ];
        return view('admin/testimonials/edit', $data);
    }

    public function update($id)
    {
        $testimonial = $this->testimonialModel->find($id);
        if (empty($testimonial)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Testimoni tidak ditemukan.');
        }
        $rules = $this->testimonialModel->validationRules;
        $fileImage = $this->request->getFile('image');
        if ($fileImage && $fileImage->isValid() && !$fileImage->hasMoved()) {
            $rules['image'] = 'max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';
        }
        if (!$this->validate($rules)) {
            return redirect()->to("/admin/testimonials/edit/$id")->withInput()->with('errors', $this->validator->getErrors());
        }
        $data = [
            'name'    => $this->request->getPost('name'),
            'role'    => $this->request->getPost('role'),
            'content' => $this->request->getPost('content'),
            'rating'  => $this->request->getPost('rating'),
            'status'  => $this->request->getPost('status'),
        ];
        if ($fileImage && $fileImage->isValid() && !$fileImage->hasMoved()) {
            if (!empty($testimonial['image']) && file_exists('uploads/testimonials/' . $testimonial['image'])) {
                unlink('uploads/testimonials/' . $testimonial['image']);
            }
            $imageName = $fileImage->getRandomName();
            $fileImage->move('uploads/testimonials', $imageName);
            $data['image'] = $imageName;
        }
        $this->testimonialModel->update($id, $data);
        return redirect()->to('/admin/testimonials')->with('success', 'Testimoni berhasil diperbarui.');
    }

    public function delete($id)
    {
        $testimonial = $this->testimonialModel->find($id);
        if (empty($testimonial)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Testimoni tidak ditemukan.');
        }
        if (!empty($testimonial['image']) && file_exists('uploads/testimonials/' . $testimonial['image'])) {
            unlink('uploads/testimonials/' . $testimonial['image']);
        }
        $this->testimonialModel->delete($id);
        return redirect()->to('/admin/testimonials')->with('success', 'Testimoni berhasil dihapus.');
    }
}
