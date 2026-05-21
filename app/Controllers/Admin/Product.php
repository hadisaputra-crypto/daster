<?php

namespace App\Controllers\Admin;

use App\Models\ProductModel;
use App\Models\ProductImageModel;
use App\Models\CategoryModel;

class Product extends \App\Controllers\BaseController
{
    protected $productModel;
    protected $productImageModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->productImageModel = new ProductImageModel();
        $this->categoryModel = new CategoryModel();
    }

    public function index()
    {
        $data = [
            'title'    => 'Manajemen Produk',
            'products' => $this->productModel->getProductsWithCategory()
        ];
        return view('admin/products/index', $data);
    }

    public function create()
    {
        $data = [
            'title'      => 'Tambah Produk',
            'categories' => $this->categoryModel->findAll()
        ];
        return view('admin/products/create', $data);
    }

    public function store()
    {
        $rules = $this->productModel->validationRules;
        $rules['image'] = 'uploaded[image]|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';
        $rules['image2'] = 'permit_empty|max_size[image2,2048]|is_image[image2]|mime_in[image2,image/jpg,image/jpeg,image/png,image/webp]';
        $rules['image3'] = 'permit_empty|max_size[image3,2048]|is_image[image3]|mime_in[image3,image/jpg,image/jpeg,image/png,image/webp]';

        if (!$this->validate($rules)) {
            return redirect()->to('/admin/products/create')->withInput()->with('errors', $this->validator->getErrors());
        }

        $fileImage = $this->request->getFile('image');
        $imageName = $fileImage->getRandomName();
        $fileImage->move('uploads/products', $imageName);

        $productId = $this->productModel->insert([
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'price'       => $this->request->getPost('price'),
            'discount'    => $this->request->getPost('discount') ?: 0,
            'stock'       => $this->request->getPost('stock') ?: 0,
            'sold'        => $this->request->getPost('sold') ?: 0,
            'description' => $this->request->getPost('description'),
            'image'       => $imageName,
        ]);

        $extraImages = ['image2', 'image3'];
        $sort = 1;
        foreach ($extraImages as $field) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $imgName = $file->getRandomName();
                $file->move('uploads/products', $imgName);
                $this->productImageModel->save([
                    'product_id' => $productId,
                    'image'      => $imgName,
                    'sort_order' => $sort++,
                ]);
            }
        }

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $data = [
            'title'         => 'Edit Produk',
            'product'       => $this->productModel->find($id),
            'categories'    => $this->categoryModel->findAll(),
            'extra_images'  => $this->productImageModel->getByProduct($id),
        ];

        if (empty($data['product'])) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan.');
        }

        return view('admin/products/edit', $data);
    }

    public function update($id)
    {
        $product = $this->productModel->find($id);
        if (empty($product)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan.');
        }

        $rules = $this->productModel->validationRules;
        $rules['image'] = 'permit_empty|max_size[image,2048]|is_image[image]|mime_in[image,image/jpg,image/jpeg,image/png,image/webp]';
        $rules['image2'] = 'permit_empty|max_size[image2,2048]|is_image[image2]|mime_in[image2,image/jpg,image/jpeg,image/png,image/webp]';
        $rules['image3'] = 'permit_empty|max_size[image3,2048]|is_image[image3]|mime_in[image3,image/jpg,image/jpeg,image/png,image/webp]';

        if (!$this->validate($rules)) {
            return redirect()->to("/admin/products/edit/$id")->withInput()->with('errors', $this->validator->getErrors());
        }

        $data = [
            'category_id' => $this->request->getPost('category_id'),
            'name'        => $this->request->getPost('name'),
            'price'       => $this->request->getPost('price'),
            'discount'    => $this->request->getPost('discount') ?: 0,
            'stock'       => $this->request->getPost('stock') ?: 0,
            'sold'        => $this->request->getPost('sold') ?: 0,
            'description' => $this->request->getPost('description'),
        ];

        $fileImage = $this->request->getFile('image');
        if ($fileImage && $fileImage->isValid() && !$fileImage->hasMoved()) {
            if (!empty($product['image']) && file_exists('uploads/products/' . $product['image'])) {
                unlink('uploads/products/' . $product['image']);
            }
            $imageName = $fileImage->getRandomName();
            $fileImage->move('uploads/products', $imageName);
            $data['image'] = $imageName;
        }

        $this->productModel->update($id, $data);

        $extraFields = ['image2' => 1, 'image3' => 2];
        foreach ($extraFields as $field => $sort) {
            $file = $this->request->getFile($field);
            if ($file && $file->isValid() && !$file->hasMoved()) {
                $imgName = $file->getRandomName();
                $file->move('uploads/products', $imgName);
                $existing = $this->productImageModel->where('product_id', $id)->where('sort_order', $sort)->first();
                if ($existing) {
                    if (file_exists('uploads/products/' . $existing['image'])) {
                        unlink('uploads/products/' . $existing['image']);
                    }
                    $this->productImageModel->update($existing['id'], ['image' => $imgName]);
                } else {
                    $this->productImageModel->save([
                        'product_id' => $id,
                        'image'      => $imgName,
                        'sort_order' => $sort,
                    ]);
                }
            }
        }

        return redirect()->to('/admin/products')->with('success', 'Produk berhasil diperbarui.');
    }

    public function delete($id)
    {
        $product = $this->productModel->find($id);
        if (empty($product)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan.');
        }

        if (!empty($product['image']) && file_exists('uploads/products/' . $product['image'])) {
            unlink('uploads/products/' . $product['image']);
        }

        $this->productImageModel->deleteByProduct($id);
        $this->productModel->delete($id);
        return redirect()->to('/admin/products')->with('success', 'Produk berhasil dihapus.');
    }
}
