<?php

namespace App\Controllers\Admin;

use App\Models\ProductModel;
use App\Models\CategoryModel;

class Dashboard extends \App\Controllers\BaseController
{
    public function index()
    {
        $productModel = new ProductModel();
        $categoryModel = new CategoryModel();
        
        // Data statistik sederhana
        $data = [
            'title' => 'Dashboard',
            'total_products' => $productModel->countAllResults(),
            'total_categories' => $categoryModel->countAllResults(),
            'total_orders' => 124, // Data dummy karena belum ada modul pemesanan
            'monthly_revenue' => 15000000 // Data dummy
        ];
        
        return view('admin/dashboard', $data);
    }
}
