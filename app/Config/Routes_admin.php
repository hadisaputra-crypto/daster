<?php
// CONTOH KONFIGURASI ROUTING UNTUK PANEL ADMIN
// Tambahkan snippet ini ke dalam file app/Config/Routes.php

/*
 * --------------------------------------------------------------------
 * Admin Routes
 * --------------------------------------------------------------------
 */

$routes->group('admin', ['namespace' => 'App\Controllers\Admin'], static function ($routes) {
    // Autentikasi (Bisa diakses tanpa login)
    $routes->get('login', 'Auth::login');
    $routes->post('loginProcess', 'Auth::loginProcess');
    $routes->get('logout', 'Auth::logout');

    // Rute terproteksi (Harus login, menggunakan middleware filter 'auth')
    // Pastikan Anda mendaftarkan filter 'auth' di app/Config/Filters.php yang mengarah ke \App\Filters\AuthFilter::class
    $routes->group('', ['filter' => 'auth'], static function ($routes) {
        
        // Dashboard
        $routes->get('/', 'Dashboard::index');
        $routes->get('dashboard', 'Dashboard::index');
        
        // Kategori Produk (CRUD)
        $routes->get('categories', 'Category::index');
        $routes->get('categories/create', 'Category::create');
        $routes->post('categories/store', 'Category::store');
        $routes->get('categories/edit/(:num)', 'Category::edit/$1');
        $routes->post('categories/update/(:num)', 'Category::update/$1');
        $routes->get('categories/delete/(:num)', 'Category::delete/$1');
        
        // Manajemen Produk (CRUD)
        $routes->get('products', 'Product::index');
        $routes->get('products/create', 'Product::create');
        $routes->post('products/store', 'Product::store');
        $routes->get('products/edit/(:num)', 'Product::edit/$1');
        $routes->post('products/update/(:num)', 'Product::update/$1');
        $routes->get('products/delete/(:num)', 'Product::delete/$1');
        
        // Slider
        $routes->get('sliders', 'Slider::index');
        $routes->get('sliders/create', 'Slider::create');
        $routes->post('sliders/store', 'Slider::store');
        $routes->get('sliders/edit/(:num)', 'Slider::edit/$1');
        $routes->post('sliders/update/(:num)', 'Slider::update/$1');
        $routes->get('sliders/delete/(:num)', 'Slider::delete/$1');

        // Testimoni
        $routes->get('testimonials', 'Testimonial::index');
        $routes->get('testimonials/create', 'Testimonial::create');
        $routes->post('testimonials/store', 'Testimonial::store');
        $routes->get('testimonials/edit/(:num)', 'Testimonial::edit/$1');
        $routes->post('testimonials/update/(:num)', 'Testimonial::update/$1');
        $routes->get('testimonials/delete/(:num)', 'Testimonial::delete/$1');

        // Profil Admin
        $routes->get('profile', 'Profile::edit');
        $routes->post('profile/update', 'Profile::update');

        // Pengaturan Toko
        $routes->get('settings', 'Setting::index');
        $routes->post('settings/update', 'Setting::update');
    });
});
