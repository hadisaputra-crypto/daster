<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\ProductImageModel;
use App\Models\ProductCommentModel;

class Home extends BaseController
{
    protected $productModel;
    protected $productImageModel;
    protected $productCommentModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->productImageModel = new ProductImageModel();
        $this->productCommentModel = new ProductCommentModel();
    }

    public function detail($id = null)
    {
        if ($id === null) {
            return redirect()->to('/');
        }

        $product = $this->productModel->getProductsWithCategory($id);

        if (empty($product)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan.');
        }

        $data = [
            'title'             => $product['name'] . ' - Daster Cantik',
            'product'           => $product,
            'extra_images'      => $this->productImageModel->getByProduct($id),
            'comments'          => $this->productCommentModel->getByProduct($id),
            'bestProducts'      => $this->productModel->getBestSelling(),
            'discountProducts'  => $this->productModel->getDiscounted(),
        ];

        return view('frontend/detail', $data);
    }

    public function comment($id)
    {
        if ($id === null) {
            return redirect()->to('/');
        }

        $product = $this->productModel->find($id);
        if (empty($product)) {
            throw new \CodeIgniter\Exceptions\PageNotFoundException('Produk tidak ditemukan.');
        }

        $rules = [
            'name'    => 'required|min_length[2]|max_length[100]',
            'content' => 'required|min_length[5]',
        ];

        if (!$this->validate($rules)) {
            return redirect()->to("/produk/$id")->withInput()->with('errors', $this->validator->getErrors());
        }

        $this->productCommentModel->save([
            'product_id' => $id,
            'name'       => $this->request->getPost('name'),
            'content'    => $this->request->getPost('content'),
        ]);

        return redirect()->to("/produk/$id")->with('success', 'Komentar berhasil dikirim.');
    }
}
