<?php

use App\Models\Product;
use App\Models\User;

it('renders the public home with catalog details but without ordering controls', function () {
    $product = Product::factory()->create([
        'name_produk' => 'Buket Mawar',
        'deskripsi_produk' => 'Buket untuk hadiah istimewa.',
        'harga_produk' => 125000,
        'stock_produk' => 3,
    ]);

    $this->get('/')
        ->assertOk()
        ->assertViewIs('pages.user.home')
        ->assertSee('Kategori Bunga')
        ->assertSee('Buket Mawar')
        ->assertSee(route('user.catalog.show', $product), false)
        ->assertDontSee('Pesan')
        ->assertDontSee('Tambah ke keranjang')
        ->assertDontSee(route('user.cart.store', $product), false);
});

it('shows public product details without ordering controls to guests', function () {
    $product = Product::factory()->create([
        'name_produk' => 'Buket Tulip',
        'deskripsi_produk' => 'Buket tulip warna lembut.',
        'harga_produk' => 175000,
        'stock_produk' => 2,
    ]);

    $this->get(route('user.catalog.show', $product))
        ->assertOk()
        ->assertSee('Buket Tulip')
        ->assertSee('Buket tulip warna lembut.')
        ->assertDontSee('Masuk untuk memesan')
        ->assertDontSee('Tambah ke keranjang')
        ->assertDontSee(route('user.cart.store', $product), false);
});

it('redirects guests to login before they can add a product to the cart', function () {
    $product = Product::factory()->create();

    $this->post(route('user.cart.store', $product))
        ->assertRedirect(route('login', absolute: false));
});

it('redirects signed-in customers from the landing page to their dashboard', function () {
    $customer = User::factory()->create();

    $this->actingAs($customer)
        ->get('/')
        ->assertRedirect(route('dashboard', absolute: false));
});
