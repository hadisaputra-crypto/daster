<?php
/*
 * --------------------------------------------------------------------
 * Frontend Routes
 * --------------------------------------------------------------------
 */

// Route untuk halaman beranda (landing page)
$routes->get('/', 'Pages::home');

// Route untuk halaman statis
$routes->get('produk', 'Pages::products');
$routes->get('testimoni', 'Pages::testimonials');
$routes->get('reseller', 'Pages::reseller');
$routes->get('kontak', 'Pages::contact');
$routes->get('cara-pembelian', 'Pages::caraPembelian');

// Route untuk detail produk
$routes->get('produk/(:num)', 'Home::detail/$1');

// Route untuk kirim komentar produk
$routes->post('produk/(:num)/komentar', 'Home::comment/$1');
