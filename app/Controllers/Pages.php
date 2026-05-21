<?php

namespace App\Controllers;

use App\Models\ProductModel;
use App\Models\ProductImageModel;
use App\Models\ProductCommentModel;
use App\Models\SliderModel;
use App\Models\TestimonialModel;
use App\Models\CategoryModel;

class Pages extends BaseController
{
    protected $productModel;
    protected $productImageModel;
    protected $productCommentModel;
    protected $sliderModel;
    protected $testimonialModel;
    protected $categoryModel;

    public function __construct()
    {
        $this->productModel = new ProductModel();
        $this->productImageModel = new ProductImageModel();
        $this->productCommentModel = new ProductCommentModel();
        $this->sliderModel = new SliderModel();
        $this->testimonialModel = new TestimonialModel();
        $this->categoryModel = new CategoryModel();
    }

    public function home()
    {
        $data = [
            'title'       => 'Daster Cantik - Nyaman & Stylish untuk Sehari-hari',
            'sliders'     => $this->sliderModel->getSlidersWithProduct(),
            'bestProducts' => $this->productModel->getBestSelling(4),
            'discountProducts' => $this->productModel->getDiscounted(4),
        ];
        return view('frontend/home', $data);
    }

    public function products()
    {
        $data = [
            'title'      => 'Koleksi Produk - Daster Cantik',
            'products'   => $this->productModel->getProductsWithCategory(),
            'categories' => $this->categoryModel->findAll(),
        ];
        return view('frontend/products', $data);
    }

    public function testimonials()
    {
        $data = [
            'title'       => 'Testimoni - Daster Cantik',
            'testimonials' => $this->testimonialModel->getActiveTestimonials(),
        ];
        return view('frontend/testimonials', $data);
    }

    public function reseller()
    {
        $data = [
            'title' => 'Reseller - Daster Cantik',
        ];
        return view('frontend/reseller', $data);
    }

    public function contact()
    {
        $data = [
            'title' => 'Hubungi Kami - Daster Cantik',
        ];
        return view('frontend/contact', $data);
    }

    public function caraPembelian()
    {
        $data = [
            'title' => 'Cara Pembelian - Daster Cantik',
        ];
        return view('frontend/cara_pembelian', $data);
    }
}
